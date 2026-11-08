<?php
namespace App\Services\Security;

class UrlScannerService {
    private static array $suspiciousTlds = ['.top', '.xyz', '.click', '.buzz', '.work', '.stream', '.tk', '.gq', '.icu', '.rest', '.loan', '.fit'];

    public static function scanUrl(string $url): array {
        $cleanUrl = trim($url);
        $parsed = parse_url($cleanUrl);

        if (!$parsed || !isset($parsed['host']) || !isset($parsed['scheme'])) {
            return [
                'valid' => false,
                'error' => 'Malformed URL structure. Ensure it begins with http:// or https://'
            ];
        }

        $scheme = strtolower($parsed['scheme']);
        $host = strtolower($parsed['host']);

        if (!in_array($scheme, ['http', 'https'], true)) {
            return [
                'valid' => false,
                'error' => 'Unsupported protocol. Only HTTP and HTTPS are permitted.'
            ];
        }

        // SSRF Prevention: Reject localhost, loopback and private subnets
        if (self::isPrivateOrLoopback($host)) {
            return [
                'valid' => false,
                'error' => 'Access to loopback, private RFC1918 subnets, and local addresses is strictly prohibited.'
            ];
        }

        $indicators = [];
        $riskScore = 0;

        if ($scheme !== 'https') {
            $riskScore += 20;
            $indicators[] = [
                'type' => 'Protocol',
                'severity' => 'Medium',
                'detail' => 'Site uses unencrypted HTTP communication.'
            ];
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $riskScore += 45;
            $indicators[] = [
                'type' => 'Host',
                'severity' => 'Critical',
                'detail' => "URL resolves to numerical IP address ($host) rather than a verified domain name."
            ];
        }

        foreach (self::$suspiciousTlds as $tld) {
            if (str_ends_with($host, $tld)) {
                $riskScore += 30;
                $indicators[] = [
                    'type' => 'TLD',
                    'severity' => 'High',
                    'detail' => "Domain ends with '$tld', commonly associated with disposable phishing campaigns."
                ];
                break;
            }
        }

        if (strlen($cleanUrl) > 120) {
            $riskScore += 10;
            $indicators[] = [
                'type' => 'Length',
                'severity' => 'Low',
                'detail' => 'URL is unusually long with complex parameters.'
            ];
        }

        $riskScore = min($riskScore, 100);
        $riskLevel = $riskScore >= 70 ? 'Critical' : ($riskScore >= 45 ? 'High' : ($riskScore >= 20 ? 'Medium' : 'Low'));

        return [
            'valid' => true,
            'url' => htmlspecialchars($cleanUrl),
            'scheme' => $scheme,
            'host' => htmlspecialchars($host),
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'indicators' => $indicators,
            'recommendation' => $riskScore >= 45 ? 'Do not enter passwords or financial information on this website.' : 'Verify domain identity before logging in.'
        ];
    }

    private static function isPrivateOrLoopback(string $host): bool {
        if ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1') {
            return true;
        }

        $ip = gethostbyname($host);
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP)) {
            $flags = FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
            return !filter_var($ip, FILTER_VALIDATE_IP, $flags);
        }

        return false;
    }
}
