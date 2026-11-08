<?php
namespace App\Services\Forensics;

use App\Database\Database;
use Exception;
use PDO;

class EvidenceService {
    public static function registerEvidence(int $investigationId, int $userId, array $fileUpload, string $sourceDescription = 'Digital evidence upload', string $authRef = 'CASE-INTAKE-2026'): array {
        $db = Database::getConnection();

        $originalName = basename($fileUpload['name']);
        $tempPath = $fileUpload['tmp_name'];
        $fileSize = filesize($tempPath);

        // Security check on size (max 25MB)
        if ($fileSize > 25 * 1024 * 1024) {
            throw new Exception("Evidence file size exceeds 25MB maximum threshold.");
        }

        $fileBytes = file_get_contents($tempPath);
        $sha256 = hash('sha256', $fileBytes);
        $mime = mime_content_type($tempPath) ?: 'application/octet-stream';
        $now = date('Y-m-d H:i:s');
        $evidencePublicId = 'EVD-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));

        // Create storage paths
        $basePrivateDir = __DIR__ . "/../../../storage/app/private/evidence/INV-{$investigationId}";
        $origDir = "{$basePrivateDir}/original";
        $workDir = "{$basePrivateDir}/working";

        if (!is_dir($origDir)) mkdir($origDir, 0750, true);
        if (!is_dir($workDir)) mkdir($workDir, 0750, true);

        $safeFileExt = pathinfo($originalName, PATHINFO_EXTENSION);
        $safeFileName = bin2hex(random_bytes(8)) . ($safeFileExt ? '.' . $safeFileExt : '');
        
        $origPath = "{$origDir}/{$safeFileName}";
        $workPath = "{$workDir}/{$safeFileName}";

        // Save original and working copy
        file_put_contents($origPath, $fileBytes);
        file_put_contents($workPath, $fileBytes);

        // Store records inside a database transaction
        $db->beginTransaction();
        try {
            // 1. Evidence Record
            $stmt = $db->prepare("INSERT INTO evidence_records 
                (investigation_id, evidence_public_id, source_description, acquisition_method, original_filename, mime_detected, size_bytes, acquired_at, acquired_by, status, created_at)
                VALUES (?, ?, ?, 'upload', ?, ?, ?, ?, ?, 'registered', ?)");
            $stmt->execute([$investigationId, $evidencePublicId, $sourceDescription, $originalName, $mime, $fileSize, $now, $userId, $now]);
            $evidenceId = $db->lastInsertId();

            // 2. Evidence Object - Original
            $origStmt = $db->prepare("INSERT INTO evidence_objects
                (evidence_id, object_role, object_key, mime_detected, size_bytes, purpose, created_by, created_at, immutable, status)
                VALUES (?, 'original', ?, ?, ?, 'Original Acquisition Baseline', ?, ?, 1, 'available')");
            $origStmt->execute([$evidenceId, $origPath, $mime, $fileSize, $userId, $now]);
            $origObjId = $db->lastInsertId();

            // 3. Evidence Object - Working Copy
            $workStmt = $db->prepare("INSERT INTO evidence_objects
                (evidence_id, object_role, parent_object_id, object_key, mime_detected, size_bytes, purpose, created_by, created_at, immutable, status)
                VALUES (?, 'working', ?, ?, ?, ?, 'Working Copy for Inspection', ?, ?, 0, 'available')");
            $workStmt->execute([$evidenceId, $origObjId, $workPath, $mime, $fileSize, $userId, $now]);
            $workObjId = $db->lastInsertId();

            // 4. Evidence Hashes
            $hashStmt = $db->prepare("INSERT INTO evidence_hashes 
                (evidence_object_id, algorithm, digest, tool_name, tool_version, actor_user_id, purpose, calculated_at)
                VALUES (?, 'SHA-256', ?, 'CyberGarud-ForensicEngine', '1.0', ?, 'acquisition', ?)");
            $hashStmt->execute([$origObjId, $sha256, $userId, $now]);
            $hashStmt->execute([$workObjId, $sha256, $userId, $now]);

            // 5. Chain of Custody Initial Log
            $eventHash = hash('sha256', $evidenceId . $now . $sha256 . $userId);
            $custodyStmt = $db->prepare("INSERT INTO chain_of_custody_events
                (evidence_id, evidence_object_id, handler_id, action, reason, occurred_at, timezone, previous_hash, current_hash, storage_location, authorisation_ref, tool_version, event_hash)
                VALUES (?, ?, ?, 'acquired', 'Evidence securely registered and hashed', ?, 'Asia/Kolkata', NULL, ?, ?, ?, '1.0', ?)");
            $custodyStmt->execute([$evidenceId, $origObjId, $userId, $now, $sha256, $origPath, $authRef, $eventHash]);

            // 6. Case event
            $db->prepare("INSERT INTO investigation_events (investigation_id, actor_id, event_type, details_json, occurred_at) VALUES (?, ?, 'evidence_added', ?, ?)")
                ->execute([$investigationId, $userId, json_encode(['evidence_id' => $evidenceId, 'filename' => $originalName, 'sha256' => $sha256]), $now]);

            $db->commit();

            return [
                'evidence_id' => $evidenceId,
                'evidence_public_id' => $evidencePublicId,
                'filename' => $originalName,
                'sha256' => $sha256,
                'size_bytes' => $fileSize,
                'status' => 'registered'
            ];
        } catch (Exception $e) {
            $db->rollBack();
            if (file_exists($origPath)) unlink($origPath);
            if (file_exists($workPath)) unlink($workPath);
            throw $e;
        }
    }

    public static function verifyIntegrity(int $evidenceId, int $actorUserId): array {
        $db = Database::getConnection();

        $stmt = $db->prepare("SELECT eo.*, eh.digest as recorded_hash, er.original_filename, er.investigation_id 
            FROM evidence_objects eo
            JOIN evidence_records er ON eo.evidence_id = er.id
            JOIN evidence_hashes eh ON eo.id = eh.evidence_object_id
            WHERE eo.evidence_id = ? AND eo.object_role = 'original'
            ORDER BY eh.id DESC LIMIT 1");
        $stmt->execute([$evidenceId]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$record) {
            throw new Exception("Original evidence record not found.");
        }

        $filePath = $record['object_key'];
        if (!file_exists($filePath)) {
            throw new Exception("Evidence file missing from secure storage.");
        }

        $currentHash = hash_file('sha256', $filePath);
        $matches = hash_equals($record['recorded_hash'], $currentHash);
        $now = date('Y-m-d H:i:s');

        // Log custody verification check
        $eventHash = hash('sha256', $evidenceId . $now . $currentHash . ($matches ? 'MATCH' : 'MISMATCH'));
        $db->prepare("INSERT INTO chain_of_custody_events
            (evidence_id, evidence_object_id, handler_id, action, reason, occurred_at, timezone, previous_hash, current_hash, storage_location, authorisation_ref, tool_version, event_hash)
            VALUES (?, ?, ?, 'verified', ?, ?, 'Asia/Kolkata', ?, ?, ?, 'INTEGRITY-AUDIT', '1.0', ?)")
            ->execute([
                $evidenceId,
                $record['id'],
                $actorUserId,
                $matches ? "SHA-256 integrity re-verified: Untampered baseline confirmed" : "INTEGRITY TAMPER ALERT: Hash mismatch detected",
                $now,
                $record['recorded_hash'],
                $currentHash,
                $filePath,
                $eventHash
            ]);

        return [
            'evidence_id' => $evidenceId,
            'filename' => $record['original_filename'],
            'recorded_hash' => $record['recorded_hash'],
            'current_hash' => $currentHash,
            'is_intact' => $matches,
            'verified_at' => $now,
            'algorithm' => 'SHA-256'
        ];
    }
}
