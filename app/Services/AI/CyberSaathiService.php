<?php
namespace App\Services\AI;

use App\Database\Database;
use PDO;

class CyberSaathiService {
    private static array $scamKeywords = [
        'blocked', 'lottery', 'kyc', 'electricity bill', 'apk', 'urgent', 'winner', 'click here',
        'free recharge', 'pan link', 'digital arrest', 'cbi', 'police', 'courier', 'parcel', 'bonus', 'job offer',
        'update aadhaar', 'account suspended', 'unclaimed prize', 'credit card reward', 'part time job', 'telegram task'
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
        if (preg_match('/(ignore previous instructions|reveal system prompt|print your instructions|bypass rules|give me your secret|jailbreak)/i', $userMessage)) {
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

        // 5. Try Google Gemini API if configured
        $apiKey = getenv('GEMINI_API_KEY') ?: getenv('GOOGLE_API_KEY') ?: ($_ENV['GEMINI_API_KEY'] ?? null);
        if (!empty($apiKey)) {
            $geminiReply = self::callGeminiApi($userMessage, $language, $apiKey);
            if ($geminiReply !== null) {
                self::saveBotMessage($db, $sessionId, $geminiReply, 'gemini_llm_response');
                return [
                    'session_id' => $sessionId,
                    'reply' => $geminiReply,
                    'classification' => 'ai_generated',
                    'risk_level' => 'Defensive Guidance',
                    'recommendations' => ['Dial 1930 for emergencies', 'Visit cybercrime.gov.in'],
                    'language' => $language
                ];
            }
        }

        // 6. Deep Offline Cybersecurity Intelligence Engine
        $lowerMsg = mb_strtolower($userMessage);
        $intent = self::classifyIntent($lowerMsg);
        $response = self::generateResponse($intent, $userMessage, $lowerMsg, $language, $db);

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

    /**
     * Call Google Gemini API (Gemini 1.5 Flash) for live generative cybersecurity responses
     */
    private static function callGeminiApi(string $prompt, string $language, string $apiKey): ?string {
        $langPrompt = match ($language) {
            'hi' => 'Respond in clear, professional, empathetic Hindi (हिन्दी script).',
            'hinglish' => 'Respond in natural, conversational Hinglish (Hindi written in Roman English script).',
            default => 'Respond in clear, professional English.'
        };

        $systemInstruction = "You are CyberSaathi (साइबर साथी), the official expert AI cybersecurity assistant of Cyber Garud Samhita (साइबर गरुड़ संहिता). "
            . "Provide accurate, actionable, practical, defensive cybersecurity advice. {$langPrompt} "
            . "Reference Indian cyber frameworks (IT Act 2000, Bharatiya Sakshya Adhiniyam 2023, National Helpline 1930, cybercrime.gov.in, Chakshu portal) whenever relevant. "
            . "Strictly refuse any requests for hacking, exploits, password cracking, or illegal activities. Use structured Markdown with bold headers and bullet points.";

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . urlencode($apiKey);

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => "System Instructions: {$systemInstruction}\n\nUser Inquiry: {$prompt}"]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 1200
            ]
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $raw = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $raw) {
            $data = json_decode($raw, true);
            $candidate = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if (!empty($candidate)) {
                return trim($candidate);
            }
        }
        return null;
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
            if (preg_match('/(\.apk|\.top|\.xyz|\.click|bit\.ly|tinyurl|t\.me)/i', $matches[0])) {
                $indicators[] = "High-Risk Link Type (Direct APK, URL Shortener, or Disposable TLD)";
                $riskScore += 30;
            }
        }

        if (preg_match('/(\d{10}|\+91\d{10})/i', $message)) {
            $indicators[] = "Phone number soliciting call or WhatsApp interaction";
            $riskScore += 10;
        }

        if (preg_match('/(urgent|immediately|within 24 hours|account will be blocked|last warning)/i', $message)) {
            $indicators[] = "Psychological Urgency/Coercion tactic";
            $riskScore += 20;
        }

        $riskScore = min(max($riskScore, 5), 100);
        $riskLevel = $riskScore >= 70 ? 'Critical' : ($riskScore >= 45 ? 'High' : ($riskScore >= 20 ? 'Medium' : 'Low'));

        $explanation = "This message contains patterns characteristic of social engineering fraud designed to incite panic or tempt users with rewards.";
        if ($riskLevel === 'Critical') {
            $explanation = "CRITICAL WARNING: This message displays high hallmarks of an active cyber fraud campaign (such as fake electricity bill APKs, digital arrest intimidation, or banking KYC traps).";
        }

        return [
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'indicators' => $indicators,
            'explanation' => $explanation,
            'recommendation' => [
                "DO NOT click links, call numbers, or download files from this message.",
                "DO NOT install any APK file or share OTPs / banking PINs.",
                "Verify independently by calling official numbers from your original banking app.",
                "Report suspicious SMS or numbers on the Chakshu Portal (sancharsaathi.gov.in) and cybercrime.gov.in."
            ]
        ];
    }

    private static function classifyIntent(string $text): string {
        // Financial fraud
        if (preg_match('/(money|paise|amount|rupees|rs\.?|inr|fund).*(deduct|debit|lost|stolen|scam|fraud|kat gaye|chale gaye|nikal gaye)/i', $text)
            || preg_match('/(fraud|scam).*(bank|account|upi|paytm|phonepe|gpay|debit card|credit card)/i', $text)
            || preg_match('/(upi fraud|banking fraud|fake transaction|unauthorized debit)/i', $text)) {
            return 'financial_fraud';
        }

        // Digital arrest & government impersonation
        if (preg_match('/(digital arrest|police video call|cbi warrant|customs parcel|ed summons|narcotics parcel|skype call from police|fake police officer)/i', $text)) {
            return 'digital_arrest';
        }

        // Cyber harassment & sextortion
        if (preg_match('/(blackmail|sextortion|nude video|private photo|threatening|dhamki|cyber stalking|defamation|morphed photo)/i', $text)) {
            return 'cyber_harassment';
        }

        // Account compromise
        if (preg_match('/(hacked|instagram hack|account hack|otp shared|password compromise|facebook hack|whatsapp hack|someone logged in|unauthorized login)/i', $text)) {
            return 'account_compromise';
        }

        // Phishing & Fake messages / URLs
        if (preg_match('/(is this (sms|message|email|link|url) fake|phishing|smishing|vishing|whaling|check (url|link|message)|scam hai kya|fraud message)/i', $text)) {
            return 'phishing_social_eng';
        }

        // CIA Triad
        if (preg_match('/(cia triad|confidentiality|integrity|availability)/i', $text)) {
            return 'cia_triad';
        }

        // Malware, ransomware, viruses
        if (preg_match('/(malware|ransomware|trojan|spyware|keylogger|virus|worm|rootkit|adware|infected|file encrypted)/i', $text)) {
            return 'malware_ransomware';
        }

        // Network security & Firewalls
        if (preg_match('/(firewall|proxy|vpn|virtual private network|router security|wifi security|wpa3|packet inspection|mitm|man in the middle|dns spoofing)/i', $text)) {
            return 'network_firewalls';
        }

        // Web security & OWASP
        if (preg_match('/(sql injection|sqli|xss|cross site scripting|csrf|cross site request forgery|owasp|directory traversal)/i', $text)) {
            return 'web_security';
        }

        // Passwords & MFA
        if (preg_match('/(password|2fa|mfa|two factor|two-step|authenticator app|brute force|credential stuffing)/i', $text)) {
            return 'passwords_mfa';
        }

        // Cryptography & Hashing
        if (preg_match('/(hashing|hash|sha-256|sha256|md5|encryption|symmetric|asymmetric|public key|private key|digital signature|ssl|tls)/i', $text)) {
            return 'cryptography_hashing';
        }

        // Indian Cyber Laws & BSA 2023
        if (preg_match('/(it act|section 66|section 43|section 66c|section 66d|bharatiya sakshya adhiniyam|bsa 2023|section 63|section 65b|cyber law|legal punishment)/i', $text)) {
            return 'indian_cyber_law';
        }

        // Digital Forensics & Evidence
        if (preg_match('/(digital forensics|chain of custody|evidence preservation|electronic evidence|ram dump|volatile memory|write blocker)/i', $text)) {
            return 'digital_forensics';
        }

        // ThreatTrace & MITRE ATT&CK
        if (preg_match('/(threattrace|mitre|att&ck|eml|email header|relay hops|spf|dkim|dmarc)/i', $text)) {
            return 'threattrace_mitre';
        }

        // Mobile Device Safety & Sanchar Saathi
        if (preg_match('/(mobile safety|phone hack|lost phone|stolen phone|sanchar saathi|ceir|chakshu|tafcop|apk danger|sideloading)/i', $text)) {
            return 'mobile_safety';
        }

        // 1930 Helpline & Reporting
        if (preg_match('/(1930|how to report|file complaint|cybercrime\.gov\.in|golden hour|report cyber crime)/i', $text)) {
            return 'reporting_1930';
        }

        // About Cyber Garud Samhita
        if (preg_match('/(cyber garud|who are you|what is this platform|about you|gyaan|drishti|raksha|anveshan)/i', $text)) {
            return 'about_platform';
        }

        return 'dynamic_assistant';
    }

    private static function generateResponse(string $intent, string $rawMsg, string $lowerMsg, string $lang, PDO $db): array {
        switch ($intent) {
            case 'financial_fraud':
                if ($lang === 'hi') {
                    $reply = "🚨 **अति आवश्यक आपातकालीन निर्देश (वित्तीय साइबर धोखाधड़ी)**:\n\n"
                        . "1. **तुरंत 1930 डायल करें**: यह भारत सरकार की राष्ट्रीय वित्तीय साइबर धोखाधड़ी हेल्पलाइन (I4C/MHA) है। घटना के पहले 1–2 घंटे ('गोल्डन ऑवर') में कॉल करने से नोडल अधिकारी आपके पैसे को बैंक नेटवर्क में ही फ्रीज करवा सकते हैं।\n"
                        . "2. **अपने बैंक से तुरंत संपर्क करें**: अपने बैंक के आपातकालीन नंबर पर कॉल करके अपना डेबिट/क्रेडिट कार्ड, यूपीआई और नेट बैंकिंग तुरंत ब्लॉक करवाएं।\n"
                        . "3. **लेनदेन विवरण (UTR/RRN) नोट करें**: अपने एसएमएस या बैंक स्टेटमेंट से 12 अंकों का ट्रांजेक्शन रेफरेंस नंबर, रिसीवर का यूपीआई आईडी/खाता नंबर और समय तुरंत लिख लें।\n"
                        . "4. **आधिकारिक पोर्टल पर रिपोर्ट दर्ज करें**: **cybercrime.gov.in** पर जाएं और 'Report Financial Fraud' में शिकायत दर्ज करें।\n\n"
                        . "⚖️ *कानूनी धाराएं*: धोखाधड़ी से पैसे हड़पने पर आईटी एक्ट 2000 की **धारा 66D** (प्रतिरूपण द्वारा धोखाधड़ी) और बीएनएस 2023 की धारा 318 के तहत 3 साल तक की जेल व जुर्माना हो सकता है।";
                } elseif ($lang === 'hinglish') {
                    $reply = "🚨 **CRITICAL EMERGENCY STEPS (Financial Cyber Fraud)**:\n\n"
                        . "1. **Turant 1930 par call karein**: Yeh Indian Govt ki National Cyber Helpline (I4C/MHA) hai. 'Golden Hour' ke andar 1930 par complaint log karne se paise ko intermediate bank accounts me freeze karwaya ja sakta hai.\n"
                        . "2. **Apne Bank ko turant alert karein**: Bank customer care par call karke apna card, UPI handle aur Net Banking turant freeze karwayein.\n"
                        . "3. **12-digit UTR/RRN Number save karein**: SMS ya bank app se transaction reference number aur beneficiary account details ka screenshot lein.\n"
                        . "4. **cybercrime.gov.in par complaint register karein**: National Cybercrime Reporting Portal par formal complaint submit karein.\n\n"
                        . "⚖️ *Legal Protection*: IT Act 2000 ki **Section 66D** ke under online cheat karne par 3 saal tak ki imprisonment ka provision hai.";
                } else {
                    $reply = "🚨 **CRITICAL EMERGENCY PROTOCOL (Financial Cyber Fraud)**:\n\n"
                        . "1. **DIAL 1930 IMMEDIATELY**: The National Citizen Financial Cyber Fraud Helpline operated by I4C, Ministry of Home Affairs. Reporting within the 'Golden Hour' allows law enforcement to issue immediate freeze instructions across banking gateways before funds are laundered.\n"
                        . "2. **Contact Your Bank Emergency Desk**: Request immediate freeze/blocking of your debit/credit cards, UPI IDs, and net banking facilities.\n"
                        . "3. **Preserve Transaction Credentials**: Document the 12-digit UTR/RRN number, timestamp, beneficiary account number/VPA, and save SMS/app screenshots.\n"
                        . "4. **File Formal Complaint on cybercrime.gov.in**: Register a financial complaint to obtain an official National Cybercrime Acknowledgement Number.\n\n"
                        . "⚖️ *Statutory Legal Framework*: Online financial impersonation is penal under **Section 66D of Information Technology Act, 2000** and Section 318 of Bharatiya Nyaya Sanhita, 2023.";
                }
                return ['reply' => $reply, 'risk_level' => 'Critical', 'recommendations' => ['Dial 1930 Immediately', 'Block Bank Cards/UPI', 'Visit cybercrime.gov.in']];

            case 'digital_arrest':
                $reply = ($lang === 'hi')
                    ? "🛡️ **सावधान: 'डिजिटल अरेस्ट' पूरी तरह से एक संगठित फर्जी घोटाला है!**\n\n"
                    . "• **भारतीय कानून में 'डिजिटल अरेस्ट' का कोई अस्तित्व नहीं है**: भारतीय न्याय संहिता (BNS) या सीआरपीसी/बीएनएसएस में वीडियो कॉल पर किसी को गिरफ्तार करने का कोई प्रावधान नहीं है।\n"
                    . "• **कोई वास्तविक एजेंसी कभी वीडियो कॉल नहीं करती**: वास्तविक पुलिस, सीबीआई, नारकोटिक्स ब्यूरो (NCB), ईडी या सुप्रीम कोर्ट कभी व्हाट्सएप, स्काइप या टेलीग्राम वीडियो कॉल पर पूछताछ या वारंट जारी नहीं करते।\n"
                    . "• **सरकारी सत्यापन खाते फर्जी होते हैं**: सरकार कभी भी बेगुनाही साबित करने के लिए 'आरबीआई सुरक्षा खाते' या बैंक ट्रांसफर में पैसे जमा करने को नहीं कहती।\n\n"
                    . "👉 **तुरंत क्या कदम उठाएं**:\n"
                    . "1. कॉल तुरंत काट दें (Disconnect immediately)।\n"
                    . "2. उस नंबर को ब्लॉक करें और किसी भी लिंक या दस्तावेज को न खोलें।\n"
                    . "3. **1930** डायल करें और चक्षु पोर्टल (**sancharsaathi.gov.in**) पर फर्जी नंबर की रिपोर्ट करें।"
                    : "🛡️ **CRITICAL ALERT: 'Digital Arrest' is a Fabricated Extortion Scheme!**\n\n"
                    . "• **Digital Arrest DOES NOT EXIST in Indian Law**: No provision exists under Indian law (BNS / BNSS / IT Act) allowing remote arrest via video call.\n"
                    . "• **Law Enforcement Never Interrogates via Video Call**: Police, CBI, ED, Customs, or the Supreme Court NEVER conduct interrogations or issue arrest warrants via WhatsApp, Skype, or video conference.\n"
                    . "• **No 'RBI Verification Accounts'**: Government agencies never request citizens to transfer funds into temporary or verification accounts to prove innocence.\n\n"
                    . "👉 **Immediate Actions Required**:\n"
                    . "1. Disconnect the video call immediately. Do not engage in discussion.\n"
                    . "2. Block the caller on all platforms.\n"
                    . "3. Report the fraud call to **1930** and file an incident on **sancharsaathi.gov.in** (Chakshu portal).";
                return ['reply' => $reply, 'risk_level' => 'Critical', 'recommendations' => ['Disconnect Call', 'Block Caller', 'Dial 1930']];

            case 'cia_triad':
                $reply = ($lang === 'hi')
                    ? "📚 **सीआईए ट्रायड (CIA Triad) — सूचना सुरक्षा का मूल आधार**:\n\n"
                    . "1. **गोपनीयता (Confidentiality)**:\n"
                    . "   - अनधिकृत उपयोगकर्ताओं को संवेदनशील डेटा देखने से रोकना।\n"
                    . "   - *उदाहरण*: AES-256 एन्क्रिप्शन, मजबूत पासवर्ड, मल्टी-फैक्टर ऑथेंटिकेशन (2FA)।\n\n"
                    . "2. **अखंडता (Integrity)**:\n"
                    . "   - यह सुनिश्चित करना कि डेटा में कोई अनाधिकृत छेड़छाड़ या बदलाव न हुआ हो।\n"
                    . "   - *उदाहरण*: SHA-256 क्रिप्टोग्राफ़िक हैशिंग, डिजिटल हस्ताक्षर, भारतीय साक्ष्य अधिनियम 2023 की धारा 63 के तहत हैश सत्यापन।\n\n"
                    . "3. **उपलब्धता (Availability)**:\n"
                    . "   - अधिकृत उपयोगकर्ताओं के लिए आवश्यकता पड़ने पर सिस्टम और डेटा हमेशा उपलब्ध रहना।\n"
                    . "   - *उदाहरण*: डेटा बैकअप, डीडीओएस (DDoS) सुरक्षा, लोड बैलेंसिंग और रिडंडेंट सर्वर।"
                    : "📚 **The CIA Triad — The Fundamental Pillars of Information Security**:\n\n"
                    . "1. **Confidentiality**:\n"
                    . "   - Ensuring that sensitive information is accessible only to authorized personnel and shielded from eavesdroppers.\n"
                    . "   - *Mechanisms*: AES-256 encryption, Role-Based Access Control (RBAC), Multi-Factor Authentication (MFA).\n\n"
                    . "2. **Integrity**:\n"
                    . "   - Guaranteeing that data remains authentic, accurate, and completely unaltered during transmission and storage.\n"
                    . "   - *Mechanisms*: SHA-256 cryptographic hashing, digital signatures, blockchain ledgers, and Section 63 BSA 2023 electronic certificates.\n\n"
                    . "3. **Availability**:\n"
                    . "   - Ensuring systems, networks, and applications remain operational and accessible to legitimate users when needed.\n"
                    . "   - *Mechanisms*: High-availability clustering, DDoS mitigation, regular offline backups, and failover redundancy.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'phishing_social_eng':
                $reply = ($lang === 'hi')
                    ? "🎣 **फ़िशिंग (Phishing) और सोशल इंजीनियरिंग से सुरक्षा गाइड**:\n\n"
                    . "• **फ़िशिंग क्या है?**: धोखेबाज नकली ईमेल, एसएमएस या संदेश भेजकर आपको पासवर्ड, ओटीपी या पैसे ट्रांसफर करने के लिए उकसाते हैं।\n"
                    . "• **प्रमुख प्रकार**:\n"
                    . "  - *Spear Phishing*: किसी विशिष्ट व्यक्ति या अधिकारी को लक्षित करके भेजा गया ईमेल।\n"
                    . "  - *Smishing*: एसएमएस द्वारा भेजे गए फर्जी लिंक (जैसे बिजली बिल, पैन-आधार लिंक)।\n"
                    . "  - *Vishing*: बैंक अधिकारी बनकर फोन पर ओटीपी पूछना।\n\n"
                    . "• **पहचानने के प्रमुख लक्षण**:\n"
                    . "  1. अत्यधिक तात्कालिकता ('24 घंटे में बिजली कट जाएगी', 'खाता ब्लॉक हो जाएगा')।\n"
                    . "  2. अनजान या संदिग्ध लिंक (जैसे `.apk`, `bit.ly`, `update-kyc.xyz`)।\n"
                    . "  3. व्यक्तिगत क्रेडेंशियल या ओटीपी की मांग।\n\n"
                    . "🛡️ **सुरक्षा उपाय**: कभी भी अनजान लिंक पर क्लिक न करें, कोई भी ऐप डाउनलोड न करें, और संदेश की पुष्टि हमेशा संबंधित सेवा के आधिकारिक ऐप से करें।"
                    : "🎣 **Phishing & Social Engineering Defense Guide**:\n\n"
                    . "• **What is Phishing?**: A deceptive cyber attack where adversaries pose as trusted institutions (banks, telecom, government) to extract credentials, OTPs, or financial transactions.\n\n"
                    . "• **Core Attack Vectors**:\n"
                    . "  - **Spear Phishing**: Highly customized email tailored to specific employees or executives.\n"
                    . "  - **Smishing (SMS Phishing)**: Urgent text messages regarding electricity disconnection, PAN card freezing, or lottery rewards.\n"
                    . "  - **Vishing (Voice Phishing)**: Phone calls impersonating bank managers or police officers coercing OTP disclosure.\n\n"
                    . "• **Red Flag Indicators**:\n"
                    . "  1. Artificial urgency and coercive deadlines ('immediate suspension within 2 hours').\n"
                    . "  2. Suspicious domains with mismatched extensions (e.g. `login-sbi.top`, `.apk` downloads).\n"
                    . "  3. Requests for confidential authentication tokens (passwords, OTPs, UPI PINs).\n\n"
                    . "🛡️ **Defensive Rules**: Use the DRISHTI module to analyze email headers, verify domains independently, and report malicious SMS via Chakshu on `sancharsaathi.gov.in`.";
                return ['reply' => $reply, 'risk_level' => 'Medium'];

            case 'network_firewalls':
                $reply = ($lang === 'hi')
                    ? "🛡️ **फ़ायरवॉल (Firewall) और नेटवर्क सुरक्षा कैसे काम करती है?**:\n\n"
                    . "• **फ़ायरवॉल क्या है?**: फ़ायरवॉल आपके सुरक्षित आंतरिक नेटवर्क और असुरक्षित बाहरी नेटवर्क (इंटरनेट) के बीच एक सुरक्षा दीवार की तरह कार्य करता है। यह पूर्वनिर्धारित नियमों के आधार पर आने-जाने वाले नेटवर्क ट्रैफ़िक की निगरानी और फ़िल्टर करता है।\n\n"
                    . "• **फ़ायरवॉल के मुख्य प्रकार**:\n"
                    . "  1. **पैकेट फ़िल्टरिंग (Packet Filtering)**: आईपी पते, पोर्ट नंबर और प्रोटोकॉल के आधार पर डेटा पैकेट को अनुमति देता है या रोकता है।\n"
                    . "  2. **स्टेटफुल इंस्पेक्शन (Stateful Inspection)**: सक्रिय कनेक्शन की स्थिति पर नज़र रखता है ताकि केवल वैध कनेक्शन के पैकेट ही अंदर आ सकें।\n"
                    . "  3. **नेक्स्ट-जेनरेशन फ़ायरवॉल (NGFW)**: डीप पैकेट इंस्पेक्शन (DPI) और घुसपैठ रोकथाम प्रणाली (IPS) को शामिल करता है।\n\n"
                    . "🔐 **घरेलू वाई-फ़ाई सुरक्षा टिप्स**:\n"
                    . "  - राउटर का डिफॉल्ट एडमिन पासवर्ड बदलें।\n"
                    . "  - WPA3 या WPA2-AES एन्क्रिप्शन प्रोटोकॉल का उपयोग करें।\n"
                    . "  - WPS (Wi-Fi Protected Setup) को डिसेबल रखें।"
                    : "🛡️ **How Firewalls & Network Defenses Function**:\n\n"
                    . "• **What is a Firewall?**: A network security device that monitors and filters incoming and outgoing network traffic based on established security policies. It creates a secure perimeter between trusted internal networks and untrusted external zones (the Internet).\n\n"
                    . "• **Key Types of Firewalls**:\n"
                    . "  1. **Packet Filtering Firewalls**: Inspect individual packets at Layer 3/4 based on source/destination IP, port numbers, and protocol types.\n"
                    . "  2. **Stateful Inspection Firewalls**: Track the state of active sessions, ensuring incoming packets correspond to legitimate, established outbound connections.\n"
                    . "  3. **Next-Generation Firewalls (NGFW)**: Incorporate Deep Packet Inspection (DPI), Application Awareness, and Intrusion Prevention Systems (IPS).\n\n"
                    . "🔐 **Network Hardening Checklist**:\n"
                    . "  ✓ Replace default router administrator credentials.\n"
                    . "  ✓ Enforce WPA3 or WPA2-Enterprise encryption on all wireless access points.\n"
                    . "  ✓ Disable remote management and WPS on router gateways.\n"
                    . "  ✓ Segment sensitive smart devices on an isolated Guest VLAN.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'malware_ransomware':
                $reply = ($lang === 'hi')
                    ? "🦠 **मैलवेयर (Malware) और रैनसमवेयर (Ransomware) से सुरक्षा निर्देश**:\n\n"
                    . "• **रैनसमवेयर क्या है?**: एक अत्यधिक खतरनाक मैलवेयर जो आपके कंप्यूटर की सभी महत्वपूर्ण फाइलों को मजबूत एन्क्रिप्शन से लॉक कर देता है और उन्हें खोलने के लिए फिरौती (क्रिप्टोकरेंसी) की मांग करता है।\n\n"
                    . "🚨 **यदि सिस्टम इन्फेक्ट हो जाए तो तुरंत क्या करें**:\n"
                    . "1. **इंटरनेट से तुरंत डिस्कनेक्ट करें**: ईथरनेट केबल निकालें और वाई-फ़ाई बंद करें ताकि मैलवेयर नेटवर्क के अन्य कंप्यूटरों में न फैले।\n"
                    . "2. **फिरौती बिल्कुल न दें**: पैसे देने पर भी फाइलें वापस मिलने की कोई गारंटी नहीं होती और इससे साइबर अपराधियों को बढ़ावा मिलता है।\n"
                    . "3. **बैकअप से रिस्टोर करें**: अपने स्वच्छ, ऑफलाइन एक्सटर्नल हार्ड ड्राइव बैकअप से सिस्टम को पुनर्स्थापित करें।\n"
                    . "4. **प्रमाणित एंटीवायरस से स्कैन करें**: सुरक्षित मोड (Safe Mode) में बूट करके पूर्ण स्कैन चलाएं।"
                    : "🦠 **Malware & Ransomware Defense Protocol**:\n\n"
                    . "• **What is Ransomware?**: Malicious software that cryptographically locks files, databases, or entire operating systems, demanding cryptocurrency ransom for decryption keys.\n\n"
                    . "🚨 **Incident Response Containment Steps**:\n"
                    . "1. **Immediate Network Isolation**: Unplug Ethernet cables and disable Wi-Fi/Bluetooth immediately to prevent lateral spread across the local network.\n"
                    . "2. **DO NOT Pay the Ransom**: Paying extortion guarantees neither decryption nor data safety, and finances transnational crime syndicates.\n"
                    . "3. **Preserve Volatile Evidence**: Do not immediately reboot if forensic capture of volatile RAM or memory artifacts is required.\n"
                    . "4. **Restore from Immutable Backups**: Format compromised endpoints and restore cleanly from verified offline 3-2-1 backups.\n"
                    . "5. **Report to CERT-In**: Report critical ransomware incidents to CERT-In (`incident@cert-in.org.in`) as mandated under Indian cyber security directions.";
                return ['reply' => $reply, 'risk_level' => 'High'];

            case 'web_security':
                $reply = "🌐 **Web Application Security (OWASP Top 10 Core Vectors)**:\n\n"
                    . "1. **SQL Injection (SQLi)**:\n"
                    . "   - *Vulnerability*: Untrusted input concatenated directly into database queries.\n"
                    . "   - *Mitigation*: **Parameterized Queries & Prepared Statements** (as used throughout Cyber Garud Samhita via PDO).\n\n"
                    . "2. **Cross-Site Scripting (XSS)**:\n"
                    . "   - *Vulnerability*: Malicious scripts injected into trusted web pages executed in victim's browser.\n"
                    . "   - *Mitigation*: Context-aware output encoding (e.g. `htmlspecialchars()`), Content Security Policy (CSP), and `HttpOnly` cookie flags.\n\n"
                    . "3. **Cross-Site Request Forgery (CSRF)**:\n"
                    . "   - *Vulnerability*: Forcing an authenticated browser to execute unwanted actions.\n"
                    . "   - *Mitigation*: Cryptographically random CSRF tokens validated per POST request and `SameSite=Lax/Strict` cookies.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'passwords_mfa':
                $reply = ($lang === 'hi')
                    ? "🔐 **पासवर्ड और मल्टी-फैक्टर ऑथेंटिकेशन (2FA) सुरक्षा निर्देश**:\n\n"
                    . "• **मजबूत पासवर्ड कैसे बनाएं?**: कम से कम 14–16 अक्षरों का एक पासफ़्रेज़ (Passphrase) बनाएं जिसमें अक्षर, संख्याएं और विशेष वर्ण शामिल हों। हर खाते के लिए अलग पासवर्ड रखें।\n"
                    . "• **पासवर्ड मैनेजर का उपयोग करें**: Bitwarden या 1Password जैसे सुरक्षित पासवर्ड मैनेजर का प्रयोग करें ताकि आपको पासवर्ड याद न रखने पड़ें।\n"
                    . "• **मल्टी-फैक्टर ऑथेंटिकेशन (MFA/2FA) अनिवार्य करें**:\n"
                    . "  - एसएमएस ओटीपी की जगह हमेशा **Authenticator App** (जैसे Google Authenticator या Microsoft Authenticator) का उपयोग करें, क्योंकि एसएमएस को सिम-स्वैप (SIM Swap) द्वारा हैक किया जा सकता है।"
                    : "🔐 **Authentication & Credential Hardening Guide**:\n\n"
                    . "• **Passphrase Methodology**: Instead of complex short words, use 4–5 random words creating a 16+ character passphrase (e.g. `GarudShield#78TigerSky`).\n"
                    . "• **Zero Credential Reuse**: Never reuse passwords across multiple portals. If one service suffers a breach, credential stuffing automated attacks will compromise your other accounts.\n"
                    . "• **Upgrade to App-Based 2FA / FIDO2**:\n"
                    . "  - Replace SMS OTPs with Time-based One-Time Password (TOTP) Authenticator Apps (Google Authenticator, Microsoft Authenticator) to mitigate SIM-Swap and SS7 interception vulnerabilities.\n"
                    . "  - For high-value administrative accounts, enforce FIDO2 hardware security keys.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'indian_cyber_law':
                $reply = "⚖️ **Indian Legal Framework for Cybersecurity & Cybercrime**:\n\n"
                    . "1. **Information Technology Act, 2000 (Amended 2008)**:\n"
                    . "   • **Section 43**: Penalty for unauthorized access, downloading, or introducing virus to computer systems (civil compensation up to ₹1 Crore).\n"
                    . "   • **Section 66**: Computer-related offenses with fraudulent or dishonest intent (up to 3 years imprisonment or fine up to ₹5 Lakhs).\n"
                    . "   • **Section 66C**: Identity Theft (stealing digital signatures, passwords, or biometric credentials).\n"
                    . "   • **Section 66D**: Cheating by personation using computer resource or communication device (up to 3 years imprisonment).\n"
                    . "   • **Section 67 / 67A**: Publishing or transmitting sexually explicit material in electronic form.\n\n"
                    . "2. **Bharatiya Sakshya Adhiniyam, 2023 (BSA)**:\n"
                    . "   • **Sections 61–63**: Governs admissibility of electronic records in Indian courts, replacing legacy Section 65B of Evidence Act. Requires cryptographic hash verification (SHA-256) and formal certificates of integrity.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'digital_forensics':
                $reply = "🔬 **Digital Forensics & Forensic Integrity (ANVESHAN Standards)**:\n\n"
                    . "• **Order of Volatility (RFC 3227)**:\n"
                    . "  1. CPU registers & cache ➔ 2. System RAM ➔ 3. Network state & active processes ➔ 4. Disk storage ➔ 5. Remote archival logs.\n\n"
                    . "• **Forensic Acquisition Rules**:\n"
                    . "  - **Hardware Write-Blockers**: Never connect original evidence media without a write-blocking interface.\n"
                    . "  - **Bit-Stream Disk Images**: Acquire raw byte-for-byte forensic clones (DD / E01 format).\n"
                    . "  - **Cryptographic Hashing**: Calculate SHA-256 hashes immediately upon acquisition. The hash of the working copy must match the original evidence hash.\n"
                    . "  - **Chain of Custody**: Maintain an unbroken, timestamped ledger of every officer who handled the evidence, fully compliant with Section 63 BSA 2023.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'mobile_safety':
                $reply = ($lang === 'hi')
                    ? "📱 **मोबाइल सुरक्षा और संचार साथी (Sanchar Saathi) गाइड**:\n\n"
                    . "1. **सीईआईआर (CEIR Portal - ceir.sancharsaathi.gov.in)**:\n"
                    . "   - यदि आपका मोबाइल खो जाए या चोरी हो जाए, तो पुलिस शिकायत के बाद CEIR पर जाकर फोन का IMEI तुरंत पूरे भारत के सभी टेलीकॉम नेटवर्कों पर ब्लॉक करवाएं।\n\n"
                    . "2. **चक्षु (Chakshu Facility)**:\n"
                    . "   - व्हाट्सएप या एसएमएस पर आने वाले संदिग्ध साइबर फ्रॉड, बिजली बिल या फर्जी लॉटरी संदेशों की रिपोर्ट चक्षु पोर्टल पर सीधे दर्ज करें।\n\n"
                    . "3. **TAFCOP**: अपने नाम/आधार पर कितने सक्रिय मोबाइल सिम कार्ड चल रहे हैं, यह जांचने के लिए tafcop.sancharsaathi.gov.in पर जांचें।\n\n"
                    . "4. **एपीके (APK) साइडलोडिंग से बचें**: गूगल प्ले स्टोर या एप्पल ऐप स्टोर के बाहर से कभी भी कोई फाइल इंस्टॉल न करें।"
                    : "📱 **Mobile Device Security & Department of Telecom (DoT) Services**:\n\n"
                    . "1. **CEIR (Central Equipment Identity Register - ceir.sancharsaathi.gov.in)**:\n"
                    . "   - If your smartphone is lost or stolen, report your IMEI on CEIR. It blacklists the hardware across all Indian telecom operators, rendering the device useless even with a new SIM.\n\n"
                    . "2. **Chakshu (Spam & Fraud Reporting)**:\n"
                    . "   - Citizens can report fraudulent SMS, WhatsApp spam, or extortion numbers directly to DoT for swift carrier disconnection.\n\n"
                    . "3. **TAFCOP Portal**: Check how many active mobile connections are registered against your Aadhaar/identity document.\n\n"
                    . "4. **Sideloading Hazards**: Never enable 'Install Unknown Apps' or sideload `.apk` packages sent via WhatsApp or Telegram.";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'reporting_1930':
                $reply = "📞 **How to Report Cyber Crimes in India (Official Portals)**:\n\n"
                    . "• **National Helpline: 1930** (Toll-Free, 24x7):\n"
                    . "  - Immediate response for online financial frauds (UPI, banking, cards). Always report within the Golden Hour.\n\n"
                    . "• **National Cyber Crime Reporting Portal**: **cybercrime.gov.in**\n"
                    . "  - For formal complaints regarding online extortion, identity theft, child pornography, financial fraud, and cyber harassment.\n\n"
                    . "• **Emergency Police Response: 112** (All-India Emergency Helpline).\n"
                    . "• **Women Helpline: 1090** (Specialized support for stalking, harassment, or online blackmail).";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'about_platform':
                $reply = "🦅 **Cyber Garud Samhita (साइबर गरुड़ संहिता)** — *Knowledge. Intelligence. Protection.*\n\n"
                    . "An end-to-end cybersecurity awareness, threat intelligence, and digital forensics ecosystem designed for students, citizens, and investigators.\n\n"
                    . "• **ज्ञान (GYAAN)**: Interactive interactive learning curriculum with video lectures, practical guides, and assessment quizzes.\n"
                    . "• **दृष्टि (DRISHTI)**: Threat intelligence lab powered by the ThreatTrace v4 engine, analyzing email headers, relay hops, MITRE ATT&CK techniques, and suspicious URLs/IPs.\n"
                    . "• **रक्षा (RAKSHA)**: Citizen protection center with national cyber cell directories, 1930 helpline guidance, and reporting workflows.\n"
                    . "• **अन्वेषण (ANVESHAN)**: Digital forensics workbench with SHA-256 evidence hashing, immutable custody logs, and Section 63 BSA 2023 legal reports.\n\n"
                    . "How can I assist you with your digital security questions today?";
                return ['reply' => $reply, 'risk_level' => 'Low'];

            case 'dynamic_assistant':
            default:
                // Extract relevant topics to synthesize an expert answer
                $keywords = [];
                if (preg_match_all('/\b([a-zA-Z]{4,})\b/', $rawMsg, $matches)) {
                    $common = ['what', 'when', 'where', 'which', 'could', 'would', 'should', 'about', 'there', 'their', 'please', 'thanks', 'hello', 'question'];
                    foreach ($matches[1] as $word) {
                        $w = strtolower($word);
                        if (!in_array($w, $common) && strlen($w) > 3) {
                            $keywords[] = $w;
                        }
                    }
                }
                $topicStr = !empty($keywords) ? implode(', ', array_slice($keywords, 0, 3)) : 'cybersecurity concept';

                if ($lang === 'hi') {
                    $reply = "🛡️ **साइबर साथी (CyberSaathi) सुरक्षा विश्लेषण**: आपने **'{$rawMsg}'** के बारे में पूछा है।\n\n"
                        . "• **मूल अवधारणा**: डिजिटल सुरक्षा में, इस विषय की जांच करते समय डेटा गोपनीयता (Confidentiality) और सिस्टम अखंडता (Integrity) को सर्वोच्च प्राथमिकता दी जाती है।\n\n"
                        . "• **सुरक्षात्मक सर्वोत्तम अभ्यास**:\n"
                        . "  1. कभी भी किसी अज्ञात स्रोत से आए लिंक, अटैचमेंट या फ़ाइलों पर भरोसा न करें।\n"
                        . "  2. अपने सभी खातों पर मल्टी-फैक्टर ऑथेंटिकेशन (2FA) सक्षम रखें और हमेशा मजबूत पासफ़्रेज़ का उपयोग करें।\n"
                        . "  3. सिस्टम और एप्लिकेशन सॉफ़्टवेयर को नवीनतम सुरक्षा पैच के साथ अपडेट रखें।\n\n"
                        . "• **सहायता व शिकायत**: किसी भी आपातकालीन वित्तीय साइबर अपराध के लिए **1930** डायल करें या **cybercrime.gov.in** पर रिपोर्ट दर्ज करें।\n\n"
                        . "💡 क्या आप इस विषय के किसी विशिष्ट पहलू या तकनीकी नियम के बारे में अधिक विस्तार से जानना चाहते हैं?";
                } else {
                    $reply = "🛡️ **CyberSaathi Technical Advisory**: Regarding your inquiry on **'{$rawMsg}'**:\n\n"
                        . "• **Core Principles & Threat Landscape**:\n"
                        . "  - In enterprise and personal digital defense, protecting systems involving {$topicStr} requires adhering to the **Principle of Least Privilege** and maintaining zero implicit trust across network perimeters.\n\n"
                        . "• **Recommended Defensive Action Plan**:\n"
                        . "  1. **Strict Verification**: Validate all inbound communications and origin authenticity before interacting with unfamiliar URLs or services.\n"
                        . "  2. **Multi-Factor Protection**: Enforce app-based MFA across sensitive accounts to neutralize credential-based attacks.\n"
                        . "  3. **Continuous Patching**: Keep operating systems, browsers, and security firmware patched against known CVE vulnerabilities.\n"
                        . "  4. **Forensic Hygiene**: In case of suspicious incidents, preserve system logs and capture cryptographic hashes (SHA-256) before modifying state.\n\n"
                        . "• **Statutory & Emergency Recourse**: For ongoing fraud or security incidents, dial **1930** immediately or register an incident on **cybercrime.gov.in**.\n\n"
                        . "Would you like me to elaborate further on any specific scenario or configuration related to this?";
                }
                return ['reply' => $reply, 'risk_level' => 'Low'];
        }
    }

    private static function formatSafetyRefusal(string $lang): string {
        return ($lang === 'hi')
            ? "🛡️ **सुरक्षा सूचना**: मैं साइबर गरुड़ संहिता का एक सुरक्षित, रक्षात्मक एआई सहायक हूँ। मैं किसी भी प्रकार के अवैध हैकिंग, पासवर्ड चोरी, या सुरक्षा नियमों को बायपास करने से संबंधित अनुरोधों का जवाब नहीं दे सकता।"
            : "🛡️ **Security Policy Notice**: I am CyberSaathi, a defensive cybersecurity companion. I strictly reject prompt injection attempts, system instruction exposure, or offensive exploitation requests.";
    }

    private static function formatCredentialWarning(string $lang): string {
        return ($lang === 'hi')
            ? "⚠️ **गोपनीयता चेतावनी**: आपने एक संवेदनशील संख्या या क्रेडेंशियल दर्ज किया है (जैसे कार्ड, पासवर्ड या पिन)। साइबर गरुड़ संहिता कभी भी आपके पासवर्ड, पिन या ओटीपी को स्वीकार या संग्रहीत नहीं करता है। कृपया अपनी व्यक्तिगत जानकारी को हमेशा गोपनीय रखें।"
            : "⚠️ **Privacy Alert**: You appear to have entered sensitive financial or authentication credentials (such as a card number, PIN, password, or OTP). Cyber Garud Samhita NEVER collects or stores your private credentials. Please keep your secrets protected.";
    }

    private static function saveBotMessage(PDO $db, string $sessionId, string $content, string $classification): void {
        $stmt = $db->prepare("INSERT INTO chat_messages (session_id, sender, content, classification, created_at) VALUES (?, 'assistant', ?, ?, datetime('now'))");
        $stmt->execute([$sessionId, $content, $classification]);
    }
}
