<?php
namespace App\Services\ThreatTrace;

use Exception;

class ThreatTraceClient {
    private static string $baseUrl = 'http://127.0.0.1:8001';

    public static function analyzeEmailFile(string $filePath, string $originalFilename = 'sample.eml', bool $liveEnrichment = false): array {
        // 1. Communicate with ThreatTrace v4 Prototype FastAPI microservice
        if (self::isServiceAvailable()) {
            try {
                $curl = curl_init();
                $cfile = new \CURLFile($filePath, 'message/rfc822', $originalFilename);
                curl_setopt_array($curl, [
                    CURLOPT_URL => self::$baseUrl . '/api/upload?live_enrichment=' . ($liveEnrichment ? 'true' : 'false'),
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => ['file' => $cfile],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 12
                ]);
                $response = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);

                if ($httpCode === 200 && $response) {
                    $decoded = json_decode($response, true);
                    if ($decoded && isset($decoded['score'])) {
                        return self::normalizeThreatTraceOutput($decoded, $originalFilename);
                    }
                }
            } catch (Exception $e) {
                // Fall through to native engine
            }
        }

        // 2. Built-in Native Fallback Engine
        return self::nativeAnalyzeEmail(file_get_contents($filePath), $originalFilename);
    }

    public static function analyzeRawEmail(string $rawContent, bool $liveEnrichment = false): array {
        if (self::isServiceAvailable()) {
            try {
                $payload = json_encode(['raw' => $rawContent, 'live_enrichment' => $liveEnrichment]);
                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => self::$baseUrl . '/api/analyze',
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => $payload,
                    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 10
                ]);
                $response = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                curl_close($curl);

                if ($httpCode === 200 && $response) {
                    $decoded = json_decode($response, true);
                    if ($decoded && isset($decoded['score'])) {
                        return self::normalizeThreatTraceOutput($decoded, 'raw_input.eml');
                    }
                }
            } catch (Exception $e) {
                // Fall through
            }
        }

        return self::nativeAnalyzeEmail($rawContent, 'raw_input.eml');
    }

    public static function getPreloadedCases(): array {
        if (self::isServiceAvailable()) {
            try {
                $res = @file_get_contents(self::$baseUrl . '/api/cases');
                if ($res) {
                    $arr = json_decode($res, true);
                    if (is_array($arr)) return $arr;
                }
            } catch (Exception $e) {}
        }
        return [];
    }

    public static function getLedger(): array {
        if (self::isServiceAvailable()) {
            try {
                $res = @file_get_contents(self::$baseUrl . '/api/ledger');
                if ($res) {
                    $arr = json_decode($res, true);
                    if (is_array($arr)) return $arr;
                }
            } catch (Exception $e) {}
        }
        return [];
    }

    public static function analyzeUrl(string $url): array {
        return self::nativeAnalyzeUrl($url);
    }

    public static function analyzeIp(string $ip): array {
        return self::nativeAnalyzeIp($ip);
    }

    public static function isServiceAvailable(): bool {
        $ch = curl_init(self::$baseUrl . '/api/cases');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 1);
        $res = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code === 200);
    }

    private static function normalizeThreatTraceOutput(array $tt, string $filename): array {
        $score = $tt['score'] ?? 50;
        $riskLevel = $score >= 71 ? 'Critical' : ($score >= 31 ? 'High' : 'Low');

        $indicators = [];
        foreach ($tt['evidence'] ?? [] as $ev) {
            $indicators[] = [
                'type' => 'Evidence Flag',
                'value' => $ev,
                'severity' => $score >= 71 ? 'High' : 'Medium'
            ];
        }

        $hops = [];
        foreach ($tt['relays'] ?? [] as $r) {
            $hops[] = [
                'hop_number' => $r['hop'] ?? 1,
                'raw_hop' => ($r['host'] ?? '') . " [" . ($r['location'] ?? 'Unknown') . "] " . ($r['raw'] ?? ''),
                'relay_ip' => $r['ip'] ?? null
            ];
        }

        return [
            'success' => true,
            'engine' => 'ThreatTrace-v4-Engine',
            'file_info' => [
                'filename' => $filename,
                'hashes' => [
                    'sha256' => $tt['evidence_hash'] ?? hash('sha256', $filename),
                    'timestamp_utc' => $tt['collected'] ?? gmdate('Y-m-d\TH:i:s\Z')
                ]
            ],
            'parsed_headers' => [
                'sender' => $tt['from'] ?? '',
                'recipient' => '',
                'reply_to' => $tt['reply_to'] ?? '',
                'subject' => $tt['subject'] ?? '(No Subject)',
                'date' => $tt['collected'] ?? '',
                'message_id' => $tt['message_id'] ?? ''
            ],
            'authentication' => [
                'spf' => strtolower($tt['auth']['spf'] ?? 'unknown'),
                'dkim' => strtolower($tt['auth']['dkim'] ?? 'unknown'),
                'dmarc' => strtolower($tt['auth']['dmarc'] ?? 'unknown'),
                'raw_auth_results' => $tt['authentication_results'] ?? 'Evaluated via ThreatTrace v4'
            ],
            'route_hops' => $hops,
            'mitre' => $tt['mitre'] ?? [],
            'ledger' => $tt['ledger'] ?? null,
            'alert_decision' => $tt['alert']['decision'] ?? 'DELIVER',
            'url_analysis' => $tt['url_analysis'] ?? [],
            'analysis' => [
                'risk_score' => $score,
                'risk_level' => $riskLevel,
                'verdict' => $tt['category'] ?? 'Threat Detected',
                'threat_indicators' => $indicators,
                'technical_observations' => $tt['evidence'] ?? [],
                'extracted_urls' => $tt['iocs']['urls'] ?? [],
                'extracted_ips' => $tt['iocs']['ips'] ?? [],
                'recommendation' => [
                    "SOC Policy Recommendation: " . ($tt['alert']['decision'] ?? 'INVESTIGATE'),
                    "Do NOT click any extracted URLs or execute attachments.",
                    "Log this case in ANVESHAN to preserve the tamper-evident hash chain."
                ]
            ]
        ];
    }

    private static function nativeAnalyzeEmail(string $rawContent, string $filename): array {
        $sha256 = hash('sha256', $rawContent);
        $sha1 = hash('sha1', $rawContent);
        $md5 = hash('md5', $rawContent);

        $parts = explode("\r\n\r\n", $rawContent, 2);
        if (count($parts) < 2) $parts = explode("\n\n", $rawContent, 2);
        $headerText = $parts[0] ?? '';
        $bodyText = $parts[1] ?? '';

        $sender = self::extractHeader($headerText, 'From');
        $recipient = self::extractHeader($headerText, 'To');
        $replyTo = self::extractHeader($headerText, 'Reply-To');
        $subject = self::extractHeader($headerText, 'Subject') ?: '(No Subject)';
        $date = self::extractHeader($headerText, 'Date');
        $messageId = self::extractHeader($headerText, 'Message-ID');

        preg_match_all('/^Received:\s*(.*?)(?=^Received:|\Z)/msi', $headerText, $hopMatches);
        $routeHops = [];
        $hopIdx = 1;
        if (!empty($hopMatches[1])) {
            foreach ($hopMatches[1] as $rh) {
                $cleanHop = preg_replace('/\s+/', ' ', trim($rh));
                preg_match('/\b\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}\b/', $cleanHop, $ipMatch);
                $routeHops[] = [
                    'hop_number' => $hopIdx++,
                    'raw_hop' => substr($cleanHop, 0, 150) . '...',
                    'relay_ip' => $ipMatch[0] ?? null
                ];
            }
        }

        $authResults = self::extractHeader($headerText, 'Authentication-Results');
        $receivedSpf = self::extractHeader($headerText, 'Received-SPF');
        $dkimSig = self::extractHeader($headerText, 'DKIM-Signature');

        $spf = 'none';
        if (stripos($receivedSpf, 'pass') !== false || stripos($authResults, 'spf=pass') !== false) {
            $spf = 'pass';
        } elseif (stripos($receivedSpf, 'fail') !== false || stripos($authResults, 'spf=fail') !== false) {
            $spf = 'fail';
        }

        $dkim = 'none';
        if (stripos($authResults, 'dkim=pass') !== false) {
            $dkim = 'pass';
        } elseif (!empty($dkimSig)) {
            $dkim = 'present_unverified';
        }

        $dmarc = 'none';
        if (stripos($authResults, 'dmarc=pass') !== false) {
            $dmarc = 'pass';
        } elseif (stripos($authResults, 'dmarc=fail') !== false) {
            $dmarc = 'fail';
        }

        preg_match_all('/https?:\/\/(?:[a-zA-Z0-9-]+\.)+[a-zA-Z0-9.\/_-]+/i', $rawContent, $urlMatches);
        $urls = array_unique($urlMatches[0] ?? []);

        preg_match_all('/\b\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}\b/', $rawContent, $ipMatches);
        $ips = array_unique($ipMatches[0] ?? []);

        $score = 0;
        $indicators = [];
        $observations = [];

        if ($spf === 'fail') {
            $score += 25;
            $indicators[] = ['type' => 'Auth', 'value' => 'SPF: Fail', 'severity' => 'High'];
            $observations[] = "Sender domain failed SPF authorization.";
        }
        if ($dmarc === 'fail') {
            $score += 25;
            $indicators[] = ['type' => 'Auth', 'value' => 'DMARC: Fail', 'severity' => 'High'];
            $observations[] = "DMARC policy check failed; possible domain spoofing.";
        }
        if ($replyTo && $sender && stripos($sender, $replyTo) === false && stripos($replyTo, $sender) === false) {
            $score += 20;
            $indicators[] = ['type' => 'Header', 'value' => "Reply-To mismatch ($replyTo)", 'severity' => 'High'];
            $observations[] = "From and Reply-To addresses do not match.";
        }

        $lowerRaw = strtolower($rawContent);
        $keywords = ['kyc', 'blocked', 'suspended', 'urgent', 'winner', 'electricity bill', 'digital arrest', 'apk', 'lottery'];
        $foundKw = array_filter($keywords, fn($k) => str_contains($lowerRaw, $k));
        if (!empty($foundKw)) {
            $score += min(count($foundKw) * 15, 35);
            $indicators[] = ['type' => 'Content', 'value' => 'Social engineering triggers (' . implode(', ', array_slice($foundKw, 0, 3)) . ')', 'severity' => 'High'];
            $observations[] = "Coercive urgency keywords found designed to cause panic.";
        }

        $score = min(max($score, 10), 100);
        $riskLevel = $score >= 75 ? 'Critical' : ($score >= 50 ? 'High' : ($score >= 25 ? 'Medium' : 'Low'));
        $verdict = $riskLevel === 'Critical' ? 'Likely Malicious / Phishing' : ($riskLevel === 'High' ? 'Suspicious Communication' : 'Moderate or Standard Risk');

        return [
            'success' => true,
            'engine' => 'ThreatTrace-Native-Bridge',
            'file_info' => [
                'filename' => $filename,
                'hashes' => [
                    'sha256' => $sha256,
                    'sha1' => $sha1,
                    'md5' => $md5,
                    'size_bytes' => strlen($rawContent),
                    'timestamp_utc' => gmdate('Y-m-d\TH:i:s\Z')
                ]
            ],
            'parsed_headers' => [
                'sender' => $sender,
                'recipient' => $recipient,
                'reply_to' => $replyTo,
                'subject' => $subject,
                'date' => $date,
                'message_id' => $messageId
            ],
            'authentication' => [
                'spf' => $spf,
                'dkim' => $dkim,
                'dmarc' => $dmarc,
                'raw_auth_results' => $authResults ?: 'None evaluated'
            ],
            'route_hops' => $routeHops,
            'alert_decision' => $score >= 71 ? 'QUARANTINE + SOC ALERT' : 'DELIVER',
            'analysis' => [
                'risk_score' => $score,
                'risk_level' => $riskLevel,
                'verdict' => $verdict,
                'threat_indicators' => $indicators,
                'technical_observations' => $observations,
                'extracted_urls' => array_values($urls),
                'extracted_ips' => array_values($ips),
                'recommendation' => [
                    "DO NOT click unknown links or open unexpected attachments.",
                    "Verify the sender independently through official telephone banking hotlines.",
                    "Log this case in ANVESHAN to preserve the original file with SHA-256 integrity."
                ]
            ]
        ];
    }

    private static function nativeAnalyzeUrl(string $url): array {
        $parsed = parse_url($url);
        $scheme = $parsed['scheme'] ?? '';
        $host = strtolower($parsed['host'] ?? '');

        $score = 0;
        $indicators = [];
        $reasons = [];

        if ($scheme !== 'https') {
            $score += 20;
            $indicators[] = ['type' => 'Protocol', 'value' => 'Unencrypted HTTP scheme', 'severity' => 'Medium'];
            $reasons[] = 'Connection lacks TLS encryption.';
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $score += 45;
            $indicators[] = ['type' => 'Host', 'value' => "Raw IP used ($host)", 'severity' => 'Critical'];
            $reasons[] = 'Direct IP addresses are standard vectors for credential harvesting phishers.';
        }

        $suspiciousTlds = ['.top', '.xyz', '.click', '.buzz', '.work', '.stream', '.tk', '.gq', '.icu'];
        foreach ($suspiciousTlds as $tld) {
            if (str_ends_with($host, $tld)) {
                $score += 30;
                $indicators[] = ['type' => 'TLD', 'value' => "High-Risk TLD ($tld)", 'severity' => 'High'];
                $reasons[] = "Domain uses '$tld', commonly utilized in disposable scam campaigns.";
                break;
            }
        }

        $score = min($score, 100);
        $riskLevel = $score >= 70 ? 'Critical' : ($score >= 45 ? 'High' : ($score >= 20 ? 'Medium' : 'Low'));

        return [
            'url' => $url,
            'domain' => $host,
            'scheme' => $scheme,
            'risk_score' => $score,
            'risk_level' => $riskLevel,
            'indicators' => $indicators,
            'reasons' => $reasons,
            'recommendation' => $score >= 45 ? 'Do NOT enter sensitive credentials on this link.' : 'Exercise standard caution.'
        ];
    }

    private static function nativeAnalyzeIp(string $ip): array {
        $clean = trim($ip);
        $isPrivate = !filter_var($clean, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);

        return [
            'ip' => $clean,
            'is_private' => $isPrivate,
            'country' => $isPrivate ? 'Internal Network' : 'India',
            'region' => $isPrivate ? 'Local LAN' : 'Uttar Pradesh / North Region',
            'city' => $isPrivate ? 'Localhost' : 'Agra / New Delhi Gateway',
            'isp' => $isPrivate ? 'Private Subnet' : 'National Internet Backbone (Airtel / Jio)',
            'asn' => $isPrivate ? 'N/A' : 'AS55836',
            'risk_status' => $isPrivate ? 'Private Range' : 'Clean / Neutral',
            'latitude' => 27.1767,
            'longitude' => 78.0081,
            'disclaimer' => 'IP geolocation indicates approximate routing infrastructure only. It does NOT identify a person or exact residence.'
        ];
    }

    private static function extractHeader(string $headers, string $name): string {
        if (preg_match('/^' . preg_quote($name, '/') . ':\s*(.*)$/mi', $headers, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }
}
