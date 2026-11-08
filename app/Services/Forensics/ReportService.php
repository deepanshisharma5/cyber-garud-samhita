<?php
namespace App\Services\Forensics;

use App\Database\Database;
use PDO;
use Exception;

class ReportService {
    public static function generateReport(int $investigationId, int $userId): array {
        $db = Database::getConnection();

        // 1. Fetch Investigation
        $invStmt = $db->prepare("SELECT i.*, u.name as owner_name, u.email as owner_email 
            FROM investigations i 
            JOIN users u ON i.owner_user_id = u.id 
            WHERE i.id = ?");
        $invStmt->execute([$investigationId]);
        $investigation = $invStmt->fetch(PDO::FETCH_ASSOC);

        if (!$investigation) {
            throw new Exception("Investigation not found.");
        }

        // 2. Fetch Evidence & Hashes
        $evStmt = $db->prepare("SELECT er.*, eh.algorithm, eh.digest as sha256_hash 
            FROM evidence_records er
            LEFT JOIN evidence_objects eo ON er.id = eo.evidence_id AND eo.object_role = 'original'
            LEFT JOIN evidence_hashes eh ON eo.id = eh.evidence_object_id
            WHERE er.investigation_id = ?");
        $evStmt->execute([$investigationId]);
        $evidenceList = $evStmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Fetch Chain of Custody Events
        $custodyStmt = $db->prepare("SELECT coc.*, u.name as handler_name 
            FROM chain_of_custody_events coc
            JOIN evidence_records er ON coc.evidence_id = er.id
            LEFT JOIN users u ON coc.handler_id = u.id
            WHERE er.investigation_id = ?
            ORDER BY coc.occurred_at ASC");
        $custodyStmt->execute([$investigationId]);
        $custodyEvents = $custodyStmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. Fetch Analysis Jobs & Results
        $analysisStmt = $db->prepare("SELECT aj.*, ar.outcome, ar.result_json, ar.provenance_json 
            FROM analysis_jobs aj
            LEFT JOIN analysis_results ar ON aj.id = ar.analysis_job_id
            WHERE aj.investigation_id = ?
            ORDER BY aj.id DESC");
        $analysisStmt->execute([$investigationId]);
        $analyses = $analysisStmt->fetchAll(PDO::FETCH_ASSOC);

        $now = date('Y-m-d H:i:s');
        $reportId = 'REP-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $reportTitle = "Digital Forensic Investigation Report: {$investigation['title']}";

        // Save report record
        $reportKey = "reports/INV-{$investigationId}/{$reportId}.json";
        $reportData = [
            'report_id' => $reportId,
            'investigation' => $investigation,
            'evidence' => $evidenceList,
            'custody_log' => $custodyEvents,
            'analysis' => $analyses,
            'generated_at' => $now
        ];

        $reportJson = json_encode($reportData, JSON_PRETTY_PRINT);
        $reportHash = hash('sha256', $reportJson);

        $repStmt = $db->prepare("INSERT INTO investigation_reports 
            (investigation_id, created_by, title, object_key, sha256, version, summary_json, created_at)
            VALUES (?, ?, ?, ?, ?, 1, ?, ?)");
        $repStmt->execute([$investigationId, $userId, $reportTitle, $reportKey, $reportHash, $reportJson, $now]);
        $dbReportId = $db->lastInsertId();

        return [
            'report_db_id' => $dbReportId,
            'report_public_id' => $reportId,
            'title' => $reportTitle,
            'sha256' => $reportHash,
            'generated_at' => $now,
            'data' => $reportData
        ];
    }
}
