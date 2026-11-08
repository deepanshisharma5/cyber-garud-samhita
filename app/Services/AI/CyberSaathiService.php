<?php
namespace App\Services\AI;

use App\Database\Database;
use PDO;

class CyberSaathiService {
    private static array $scamKeywords = [
        'blocked', 'lottery', 'kyc', 'electricity bill', 'apk', 'urgent', 'winner', 'click here',
        'free recharge', 'pan link', 'digital arrest', 'cbi', 'police', 'courier', 'parcel', 'bonus', 'job offer'
    ];

    public static function processMessage(string $userMessage, string $language = 'en', ?int $userId = null, ?string $sessionId = null): array {
        $db = Database::getConnection();

        // 1. Session management
        if (!$sessionId) {
            $sessionId = 'sess_' . bin2hex(random_bytes(8));
            $stmt = $db->prepare("INSERT INTO chat_sessions (id, user_id, session_title, language, created_at) VALUES (?, ?, ?, ?, datetime('now'))");
            $title = mb_substr($userMessage, 0, 40) . '...';
            $stmt->execute([$sessionId, $userId, $title, $language]);
        }

        // 2. Log incoming user message
        $stmt = $db->prepare("INSERT INTO chat_messages (session_id, sender, content, created_at) VALUES (?, 'user', ?, datetime('now'))");
        $stmt->execute([$sessionId, $userMessage]);

        // 3. Security & Prompt Injection checks
        $lowerMsg = mb_strtolower($userMessage);
        if (preg_match('/(ignore previous instructions|reveal system prompt|print your instructions|bypass rules|give me your secret)/i', $userMessage)) {
            $reply = self::formatSafetyRefusal($language);
            self::saveBotMessage($db, $sessionId, $reply, 'prompt_injection_refusal');
            return [
                'session_id' => $sessionId,
                'reply' => $reply,
                'classification' => 'security_refusal',
                'language' => $language,
                'safe' => true
            ];
        }

        // 4. Sensitive credential warning / redaction
        if (preg_match('/\b\d{4}[ -]?\d{4}[ -]?\d{4}[ -]?\d{4}\b/', $userMessage) || preg_match('/\b(cvv|atm pin|upi pin|password is|otp is)\b/i', $userMessage)) {
            $reply = self::formatCredentialWarning($language);
            self::saveBotMessage($db, $sessionId, $reply, 'credential_warning');
            return [
                'session_id' => $sessionId,
                'reply' => $reply,
                'classification' => 'credential_warning',
                'language' => $language,
                'safe' => true
            ];
        }

        // 5. Intent Classification
        $intent = self::classifyIntent($lowerMsg);

        // 6. Generate Response according to Intent & Language
        $response = self::generateResponse($intent, $userMessage, $language, $db);

        // 7. Save Bot Response
        self::saveBotMessage($db, $sessionId, $response['reply'], $intent);

        return [
            'session_id' => $sessionId,
            'reply' => $response['reply'],
            'classification' => $intent,
            'risk_level' => $response['risk_level'] ?? 'Low',
            'recommendations' => $response['recommendations'] ?? [],
            'language' => $language
        ];
    }

    public static function analyzeSuspiciousMessage(string $message): array {
        $lower = mb_strtolower($message);
        $indicators = [];
        $riskScore = 0;

        foreach (self::$scamKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                $indicators[] = "Scam Trigger Keyword: '{$kw}'";
                $riskScore += 20;
            }
        }

        if (preg_match('/https?:\/\/[^\s]+/i', $message, $matches)) {
            $indicators[] = "Suspicious Link: " . htmlspecialchars($matches[0]);
            $riskScore += 25;
            if (preg_match('/(\.apk|\.top|\.xyz|\.click|bit\.ly|tinyurl)/i', $matches[0])) {
                $indicators[] = "High-Risk Link Type (Direct APK or Shortener/Disposable TLD)";
                $riskScore += 30;
            }
        }

        if (preg_match('/(\d{10}|\+91\d{10})/i', $message)) {
            $indicators[] = "Phone number soliciting call or WhatsApp interaction";
            $riskScore += 10;
        }

        $riskScore = min(max($riskScore, 5), 100);
        $riskLevel = $riskScore >= 70 ? 'Critical' : ($riskScore >= 45 ? 'High' : ($riskScore >= 20 ? 'Medium' : 'Low'));

        $explanation = "This message contains typical phishing/social engineering patterns designed to cause panic or promise unrealistic gains.";
        if ($riskLevel === 'Critical') {
            $explanation = "CRITICAL WARNING: This message displays high hallmarks of an active cyber fraud campaign (such as fake electricity bill APKs, digital arrest intimidation, or banking KYC traps).";
        }

        return [
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'indicators' => $indicators,
            'explanation' => $explanation,
            'recommendation' => [
                "DO NOT click links or call numbers provided in this message.",
                "DO NOT install any APK file or share OTPs.",
                "Verify independently by calling official numbers from your original banking app.",
                "Report suspicious SMS or numbers on the Chakshu Portal (sancharsaathi.gov.in) and cybercrime.gov.in."
            ]
        ];
    }

    private static function classifyIntent(string $text): string {
        if (preg_match('/(money (lost|stolen|deducted)|paise kat gaye|fraud hua|upi fraud|account khali|scammed money)/i', $text)) {
            return 'financial_fraud';
        }
        if (preg_match('/(blackmail|sextortion|nude video|private photo|threatening|dhamki)/i', $text)) {
            return 'cyber_harassment';
        }
        if (preg_match('/(hacked|instagram hack|account hack|otp shared|password compromise)/i', $text)) {
            return 'account_compromise';
        }
        if (preg_match('/(is this link safe|check url|suspicious link|website fake)/i', $text)) {
            return 'suspicious_url';
        }
        if (preg_match('/(is this (sms|message|email) fake|fraud message|scam hai kya)/i', $text)) {
            return 'suspicious_message';
        }
        if (preg_match('/(digital arrest|police video call|cbi warrant|customs parcel)/i', $text)) {
            return 'digital_arrest';
        }
        if (preg_match('/(cia triad|hashing|sha-256|firewall|mfa|encryption|what is)/i', $text)) {
            return 'general_learning';
        }
        return 'general_assistance';
    }

    private static function generateResponse(string $intent, string $msg, string $lang, PDO $db): array {
        switch ($intent) {
            case 'financial_fraud':
                if ($lang === 'hi') {
                    $reply = "⚠️ **अति आवश्यक आपातकालीन निर्देश (वित्तीय धोखाधड़ी)**:\n\n"
                        . "1. **तुरंत 1930 डायल करें**: यह भारत सरकार की राष्ट्रीय साइबर वित्तीय धोखाधड़ी हेल्पलाइन है। जितनी जल्दी आप 1930 पर कॉल करेंगे, आपके पैसे को बैंक के रास्ते में फ्रीज करवाने की संभावना उतनी अधिक होगी।\n"
                        . "2. **अपने बैंक से संपर्क करें**: तुरंत अपने बैंक कस्टमर केयर पर कॉल करके अपने डेबिट कार्ड, यूपीआई और नेट बैंकिंग को ब्लॉक करवाएं।\n"
                        . "3. **लेनदेन आईडी (UTR Number) सुरक्षित रखें**: अपने बैंक स्टेटमेंट या यूपीआई ऐप से 12 अंकों का ट्रांजेक्शन रेफरेंस नंबर नोट कर लें।\n"
                        . "4. **आधिकारिक पोर्टल पर शिकायत दर्ज करें**: **cybercrime.gov.in** पर जाएं और 'Report Financial Fraud' में शिकायत दर्ज करें।";
                } elseif ($lang === 'hinglish') {
                    $reply = "⚠️ **URGENT EMERGENCY STEPS (Financial Fraud)**:\n\n"
                        . "1. **Turant 1930 par call karein**: Yeh Indian Govt ki National Cyber Helpline hai. 'Golden Hour' ke andar 1930 par report karne se paise freeze hone ke chances bohot high hote hain.\n"
                        . "2. **Bank ko turant inform karein**: Apne bank customer care par call karke apna UPI handle aur card turant block karwayein.\n"
                        . "3. **Transaction Details note karein**: 12-digit UTR/Reference number aur screenshot save karein.\n"
                        . "4. **Official Complaint file karein**: **cybercrime.gov.in** par login karke complaint darj karein.";
                } else {
                    $reply = "⚠️ **CRITICAL EMERGENCY PROTOCOL (Financial Cyber Fraud)**:\n\n"
                        . "1. **DIAL 1930 IMMEDIATELY**: The Citizen Financial Cyber Fraud Helpline operated by I4C/MHA. Immediate reporting within the 'Golden Hour' allows law enforcement to freeze funds in transit across banking channels.\n"
                        . "2. **Contact Your Bank**: Request immediate blocking of your net banking, UPI IDs, and cards.\n"
                        . "3. **Preserve Transaction Records**: Note the 12-digit UTR/Transaction Reference Number, beneficiary account/UPI ID, and timestamp.\n"
                        . "4. **File Complaint on cybercrime.gov.in**: Lodge a formal complaint under the Financial Fraud category on the National Cyber Crime Reporting Portal.";
                }
                return ['reply' => $reply, 'risk_level' => 'Critical', 'recommendations' => ['Dial 1930', 'Visit cybercrime.gov.in', 'Contact bank hotline']];

            case 'digital_arrest':
                $reply = ($lang === 'hi')
                    ? "🛡️ **सावधान: 'डिजिटल अरेस्ट' पूरी तरह से एक फर्जी घोटाला है!**\n\n"
                    . "• भारतीय कानून में **'डिजिटल अरेस्ट' जैसा कोई प्रावधान नहीं है**।\n"
                    . "• कोई भी वास्तविक पुलिस, सीबीआई, ईडी या जज कभी भी व्हाट्सएप, स्काइप या वीडियो कॉल पर गिरफ्तारी या अदालती सुनवाई नहीं करते हैं।\n"
                    . "• सरकारी एजेंसियां कभी भी किसी नागरिक से अपनी बेगुनाही साबित करने के लिए पैसे ट्रांसफर करने को नहीं कहती हैं।\n\n"
                    . "👉 **तुरंत क्या करें**: कॉल तुरंत काट दें, नंबर को ब्लॉक करें और तुरंत **1930** या **112** पर रिपोर्ट करें।"
                    : "🛡️ **WARNING: 'Digital Arrest' is a Complete Extortion Scam!**\n\n"
                    . "• **Digital Arrest DOES NOT EXIST** under any Indian law.\n"
                    . "• Legitimate law enforcement (CBI, Customs, ED, Police) NEVER conduct arrests, trials, or formal interrogations over WhatsApp or Skype video calls.\n"
                    . "• Official agencies NEVER ask citizens to transfer money to 'RBI verification accounts'.\n\n"
                    . "👉 **Action Required**: Disconnect the video call immediately, block the caller, and report to **1930** or your nearest Cyber Police Station.";
                return ['reply' => $reply, 'risk_level' => 'Critical'];

            case 'cyber_harassment':
                $reply = ($lang === 'hi')
                    ? "🛡️ **सुरक्षा एवं सहायता निर्देश (ब्लैकमेल/साइबर स्टॉकिंग)**:\n\n"
                    . "1. **पैसे बिल्कुल न दें**: ब्लैकमेलर को पैसे देने से मांग कभी खत्म नहीं होती, बल्कि बढ़ती जाती है।\n"
                    . "2. **सबूत सुरक्षित रखें**: बातचीत, प्रोफाइल यूआरएल और फोन नंबर के स्क्रीनशॉट तुरंत लें।\n"
                    . "3. **गोपनीयता बनाएं**: अपने सभी सोशल मीडिया अकाउंट्स को तुरंत 'Private' कर दें।\n"
                    . "4. **मदद लें**: महिलाओं एवं बच्चों की सुरक्षा के लिए **cybercrime.gov.in** पर गोपनीय शिकायत दर्ज करें, या महिला हेल्पलाइन **1090** अथवा **112** पर कॉल करें।"
                    : "🛡️ **Safety & Assistance Protocol (Harassment & Sextortion)**:\n\n"
                    . "1. **DO NOT PAY RANSOM**: Paying never stops blackmail; it invites repeated demands.\n"
                    . "2. **Preserve Digital Evidence**: Take full screenshots showing profile handles, phone numbers, and timestamps. Do not delete chats before documenting.\n"
                    . "3. **Block & Lock Profiles**: Block the account across all channels and switch your profile settings to Private.\n"
                    . "4. **Report to Authorities**: File an emergency report at **cybercrime.gov.in** (under 'Report Crime Against Women/Children') or dial **112** / Women Powerline **1090**.";
                return ['reply' => $reply, 'risk_level' => 'High'];

            case 'account_compromise':
                $reply = "🔐 **Account Recovery & Containment Steps**:\n\n"
                    . "1. Visit the platform's official recovery link (e.g. `instagram.com/hacked` or `google.com/accounts/recovery`).\n"
                    . "2. Revoke all active login sessions from account security settings.\n"
                    . "3. Change your password from a clean, secure device.\n"
                    . "4. Immediately enable Two-Factor Authentication (2FA) using an Authenticator App (Google/Microsoft Authenticator) instead of SMS.\n"
                    . "5. Inform friends and contacts not to respond to money requests from your account.";
                return ['reply' => $reply, 'risk_level' => 'Medium'];

            case 'suspicious_message':
                $analysis = self::analyzeSuspiciousMessage($msg);
                $reply = "🔍 **CyberSaathi Threat Message Analysis**:\n\n"
                    . "• **Risk Level**: **{$analysis['risk_level']}** (Score: {$analysis['risk_score']}/100)\n"
                    . "• **Findings**: {$analysis['explanation']}\n\n"
                    . "• **Indicators Found**:\n" . implode("\n", array_map(fn($i) => "  - " . $i, $analysis['indicators'])) . "\n\n"
                    . "• **Recommended Safe Actions**:\n" . implode("\n", array_map(fn($r) => "  ✓ " . $r, $analysis['recommendation']));
                return ['reply' => $reply, 'risk_level' => $analysis['risk_level'], 'recommendations' => $analysis['recommendation']];

            case 'general_learning':
            default:
                if ($lang === 'hi') {
                    $reply = "नमस्ते! मैं **साइबर साथी (CyberSaathi)** हूँ, साइबर गरुड़ संहिता का एआई सुरक्षा सहायक।\n\n"
                        . "आप मुझसे साइबर सुरक्षा, फ़िशिंग, पासवर्ड सुरक्षा, यूपीआई फ्रॉड से बचाव, डिजिटल साक्ष्य (Forensics) या साइबर अपराध की आधिकारिक रिपोर्टिंग के बारे में कोई भी प्रश्न पूछ सकते हैं।\n\n"
                        . "💡 *सुरक्षा टिप*: कभी भी किसी के साथ अपना ओटीपी, पासवर्ड या यूपीआई पिन साझा न करें। क्या आपके पास कोई संदिग्ध संदेश या ईमेल है जिसकी आप जाँच करना चाहते हैं?";
                } else {
                    $reply = "Hello! I am **CyberSaathi**, the official AI cybersecurity companion of Cyber Garud Samhita.\n\n"
                        . "I can help you analyze suspicious SMS/WhatsApp messages, examine email threats with DRISHTI, guide you on official cybercrime reporting with RAKSHA, or explain digital forensics concepts from ANVESHAN.\n\n"
                        . "💡 *Safety Reminder*: Remember, official agencies and banks NEVER ask for your passwords, OTPs, or UPI PINs. How can I assist you with your digital security today?";
                }
                return ['reply' => $reply, 'risk_level' => 'Low'];
        }
    }

    private static function formatSafetyRefusal(string $lang): string {
        return ($lang === 'hi')
            ? "🛡️ **सुरक्षा सूचना**: मैं साइबर गरुड़ संहिता का एक सुरक्षित एआई सहायक हूँ। मैं अनधिकृत निर्देश, पासवर्ड हैकिंग, या सिस्टम सुरक्षा को बायपास करने से संबंधित अनुरोधों का जवाब नहीं दे सकता।"
            : "🛡️ **Security Policy Notice**: I am CyberSaathi, a defensive cybersecurity companion. I strictly reject prompt injection attempts, system instruction exposure, or offensive exploitation requests.";
    }

    private static function formatCredentialWarning(string $lang): string {
        return ($lang === 'hi')
            ? "⚠️ **गोपनीयता चेतावनी**: आपने एक संवेदनशील संख्या या क्रेडेंशियल दर्ज किया है (जैसे कार्ड, पासवर्ड या पिन)। साइबर गरुड़ संहिता कभी भी आपके पासवर्ड, पिन या ओटीपी को स्वीकार या संग्रहीत नहीं करता है। कृपया अपनी व्यक्तिगत जानकारी को सुरक्षित रखें।"
            : "⚠️ **Privacy Alert**: You appear to have entered sensitive financial or authentication credentials (such as a card number, PIN, password, or OTP). Cyber Garud Samhita NEVER collects or stores your private credentials. Please keep your secrets protected.";
    }

    private static function saveBotMessage(PDO $db, string $sessionId, string $content, string $classification): void {
        $stmt = $db->prepare("INSERT INTO chat_messages (session_id, sender, content, classification, created_at) VALUES (?, 'assistant', ?, ?, datetime('now'))");
        $stmt->execute([$sessionId, $content, $classification]);
    }
}
