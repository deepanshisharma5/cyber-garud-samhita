<?php

class DatabaseSeeder {
    public static function run(PDO $pdo): void {
        $now = date('Y-m-d H:i:s');

        // 1. ROLES
        $roles = [
            ['administrator', 'System Administrator with full access'],
            ['investigation_manager', 'Manages digital forensics cases, evidence custody and reports'],
            ['analyst', 'Technical analyst performing threat intelligence and evidence analysis'],
            ['content_manager', 'Manages GYAAN academy content, courses, and verified cyber resources'],
            ['registered_user', 'Standard user with access to academy, tools, and personal investigations']
        ];
        $roleStmt = $pdo->prepare("INSERT OR IGNORE INTO roles (name, description) VALUES (?, ?)");
        foreach ($roles as $r) {
            $roleStmt->execute($r);
        }

        // 2. USERS
        $users = [
            [
                'usr_' . bin2hex(random_bytes(8)),
                'Garud Administrator',
                'admin@cybergarud.gov.in',
                password_hash('Admin@CyberGarud2026!', PASSWORD_BCRYPT),
                $now,
                'active',
                'administrator'
            ],
            [
                'usr_' . bin2hex(random_bytes(8)),
                'Forensic Lead Analyst',
                'analyst@cybergarud.gov.in',
                password_hash('Analyst@CyberGarud2026!', PASSWORD_BCRYPT),
                $now,
                'active',
                'analyst'
            ],
            [
                'usr_' . bin2hex(random_bytes(8)),
                'Aditya Sharma',
                'citizen@example.com',
                password_hash('User@CyberGarud2026!', PASSWORD_BCRYPT),
                $now,
                'active',
                'registered_user'
            ]
        ];

        $userStmt = $pdo->prepare("INSERT OR IGNORE INTO users (public_id, name, email, password_hash, email_verified_at, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $userRoleStmt = $pdo->prepare("INSERT OR IGNORE INTO user_roles (user_id, role_id, assigned_at) VALUES (?, (SELECT id FROM roles WHERE name = ?), ?)");
        $prefStmt = $pdo->prepare("INSERT OR IGNORE INTO user_preferences (user_id, language, theme, timezone) VALUES (?, 'en', 'light', 'Asia/Kolkata')");

        foreach ($users as $u) {
            $userStmt->execute([$u[0], $u[1], $u[2], $u[3], $u[4], $u[5], $now, $now]);
            $userId = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM users WHERE email = '{$u[2]}'")->fetchColumn();
            if ($userId) {
                $userRoleStmt->execute([$userId, $u[6], $now]);
                $prefStmt->execute([$userId]);
            }
        }

        // 3. GYAAN - LEARNING MODULES
        $modules = [
            [
                'fundamentals',
                'Level 1: Cybersecurity Fundamentals (ज्ञान आधार)',
                1,
                'Core principles of digital security, internet protocols, confidentiality, integrity, availability, and essential cyber hygiene.',
                'General Citizens, Students, Beginners',
                $now
            ],
            [
                'common-threats',
                'Level 2: Common Cyber Threats (डिजिटल खतरे)',
                2,
                'Understanding phishing, UPI fraud, banking scams, ransomware, QR code traps, and social engineering mechanisms.',
                'Banking Users, Smartphone Users, Online Shoppers',
                $now
            ],
            [
                'advanced-security',
                'Level 3: Advanced Cybersecurity & Forensics (उन्नत सुरक्षा)',
                3,
                'Network security analysis, email header examination, digital evidence preservation, hashing integrity, and incident triage.',
                'Cybersecurity Students, IT Professionals, Law Enforcement Aspirants',
                $now
            ],
            [
                'special-awareness',
                'Level 4: Special Cyber Awareness Pathways (विशिष्ट सुरक्षा)',
                4,
                'Targeted safety modules for women, children, senior citizens, and students facing modern digital challenges.',
                'Women, Children, Senior Citizens, Parents',
                $now
            ]
        ];

        $modStmt = $pdo->prepare("INSERT OR IGNORE INTO learning_modules (slug, title, level, description, target_audience, status, published_at, created_at) VALUES (?, ?, ?, ?, ?, 'published', ?, ?)");
        foreach ($modules as $m) {
            $modStmt->execute([$m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $now]);
        }

        // 4. GYAAN - LESSONS
        $lessons = [
            // Level 1: Fundamentals
            [
                1,
                'Introduction to Cybersecurity & The CIA Triad',
                'Understand how confidentiality, integrity, and availability protect digital assets across personal and enterprise systems.',
                '### What is Cybersecurity?
Cybersecurity is the practice of protecting systems, networks, programs, devices and data from cyberattacks. In an era where banking, education, healthcare and government services are digitized, understanding cyber safety is as essential as physical safety.

### The CIA Triad: The Cornerstone of Information Security
Every security control, policy and encryption mechanism is built around three core pillars:

1. **Confidentiality (गोपनीयता)**: Ensuring that sensitive information is accessible only to authorized personnel. Examples include password protection, data encryption at rest and in transit, and access controls.
2. **Integrity (अखंडता)**: Guaranteeing that data is accurate, complete, and protected against unauthorized modification or deletion. Cryptographic hashes (such as SHA-256) verify that an email, transaction record, or forensic file has not been altered.
3. **Availability (उपलब्धता)**: Ensuring that information systems and services are readily operational and accessible to authorized users when needed, safeguarding against Distributed Denial of Service (DDoS) and ransomware.',
                12,
                'https://www.youtube-nocookie.com/embed/okmuA99CXrc',
                'DO: Use unique passwords and enable 2-Factor Authentication.|DON\'T: Write passwords on paper or share OTPs over telephone calls.|DO: Check the lock icon and domain name before entering credentials.|DON\'T: Disable automatic security updates on your devices.',
                '1. Verify device operating system updates are current.|2. Check if browser security shields are enabled.|3. Inspect connected accounts for unrecognized logins.',
                1
            ],
            [
                1,
                'Password Security, Passphrases & Two-Factor Authentication',
                'Learn how attackers crack weak credentials and how to engineer uncrackable passphrases backed by hardware or app 2FA.',
                '### The Anatomy of Password Cracking
Attackers utilize automated brute-force tools, dictionary attacks and leaked database credential stuffing to break into accounts within milliseconds. Simple 8-character passwords containing names or birthdays can be cracked in less than a second using modern GPU clusters.

### The Passphrase Revolution
Instead of complex short passwords like `P@$$w0rd!`, security standards (NIST SP 800-63B) recommend long **passphrases** composed of 4 or 5 random words, e.g., `garud-river-secure-sunshine-78`.

### Two-Factor Authentication (2FA / MFA)
Two-Factor Authentication requires two distinct evidence types before granting access:
* **Something you know** (Password or PIN)
* **Something you have** (Authenticator App like Google/Microsoft Authenticator, Hardware Token, or SIM OTP)
* **Something you are** (Biometrics like Fingerprint or Face ID)

Authenticator apps based on Time-Based One-Time Password (TOTP) are vastly superior to SMS OTPs because they are immune to SIM-swap fraud.',
                15,
                'https://www.youtube-nocookie.com/embed/0mvCeNsTa1g',
                'DO: Use an Authenticator App (TOTP) instead of SMS OTP where available.|DO: Create passphrases with at least 15+ characters.|DON\'T: Reuse the same password across multiple platforms.|DON\'T: Share verification prompts or OTPs with anyone, even bank staff.',
                '1. Audit primary email account for active 2FA.|2. Store emergency recovery codes in a secure offline vault.|3. Remove unused remembered devices.',
                2
            ],
            // Level 2: Common Threats
            [
                2,
                'Phishing, Smishing & Spoofed Communication',
                'Deep dive into identifying fake emails, SMS delivery scams, deceptive hyperlinks, and domain spoofing tactics.',
                '### How Phishing Operates
Phishing is a social engineering attack where malicious actors impersonate trusted organizations (banks, income tax department, parcel delivery services, police) to trick victims into revealing credentials, downloading malware, or sending money.

### Critical Phishing Indicators
1. **Urgency & Coercion**: "Your bank account will be blocked within 2 hours unless you update your KYC."
2. **Display Name vs. Sender Domain**: The name says "State Bank of India", but the sender email is `kyc-update@secure-bank-verify.top`.
3. **Mismatched Links**: The visible link text displays `https://onlinesbi.sbi`, but hovering over it reveals `http://192.168.1.50/sbi-login.php`.
4. **Generic Salutations**: "Dear Customer" instead of your actual registered name.
5. **Suspicious Attachments**: Files ending in `.html`, `.exe`, `.scr`, `.zip`, or macros in `.docm`.',
                18,
                'https://www.youtube-nocookie.com/embed/XBkzBrXlle0',
                'DO: Inspect the sender address domain carefully before opening attachments.|DO: Navigate to official portals manually by typing the URL into your browser.|DON\'T: Click links in unsolicited SMS or WhatsApp messages claiming urgent action.|DON\'T: Download APK files sent over WhatsApp or Telegram for banking or electricity bill updates.',
                '1. Check domain extensions (.gov.in, .nic.in, or verified corporate domains).|2. Validate SPF, DKIM, and DMARC status using DRISHTI.|3. Report phishing links to National Cybercrime Reporting Portal 1930.',
                1
            ],
            [
                2,
                'UPI & Online Banking Frauds (यूपीआई एवं बैंकिंग सुरक्षा)',
                'Essential defense guidelines against QR code payment traps, fake refund scams, remote screen sharing apps, and fraudulent UPI IDs.',
                '### The Golden Rule of UPI
**"YOU NEVER NEED TO ENTER YOUR UPI PIN TO RECEIVE MONEY."**
If someone asks you to scan a QR code or enter your 4-digit/6-digit UPI PIN to receive a prize, lottery, refund, or marketplace payment, IT IS 100% A FRAUD.

### Common Banking Scam Patterns
1. **The QR Code Scam**: Scammers on OLX or Quikr claim to pay in advance, send a QR code, and ask you to scan it. Entering your UPI PIN debits money from your account instantly.
2. **Remote Access Trojan (RAT) Scams**: Scammers pose as customer care and persuade victims to install apps like AnyDesk, TeamViewer QuickSupport, or RustDesk, allowing them to view your screen and record banking credentials.
3. **Fake UPI Handles & Collect Requests**: Scammers initiate a UPI "Collect Request" disguised as a refund payment.
4. **Instant Action (Golden Hour Protocol)**: If money is fraudulently debited, immediately dial **1930** (Indian Citizen Financial Cyber Fraud Helpline) within the golden hour to freeze funds in transit.',
                20,
                'https://www.youtube-nocookie.com/embed/oZOyqXAwZdo',
                'DO: Remember: UPI PIN is ONLY entered to deduct money from your account.|DO: Dial 1930 immediately if fraudulent debit occurs.|DON\'T: Install AnyDesk, TeamViewer or unknown APKs on stranger instructions.|DON\'T: Search for customer care numbers on Google Search ads or maps without verifying official apps.',
                '1. Verify official bank customer care number from the back of your debit card.|2. Set daily transaction limits on your UPI app.|3. Keep SMS alerts activated for all account debits.',
                2
            ],
            // Level 3: Advanced Cybersecurity & Forensics
            [
                3,
                'Digital Forensics Fundamentals & Chain of Custody (अन्वेषण)',
                'Techniques for evidence acquisition, cryptographic SHA-256 verification, metadata preservation, and legal integrity under the Bharatiya Sakshya Adhiniyam.',
                '### What is Digital Forensics?
Digital forensics is the discipline of identifying, acquiring, preserving, analyzing, and documenting electronic evidence in a manner that preserves its admissibility and integrity for legal or investigative proceedings.

### The Immutable Rule of Evidence
**Never analyze or modify the original evidence.**
Upon acquiring digital evidence (an email file, memory dump, hard disk image, or smartphone backup):
1. Immediately compute its cryptographic hash (SHA-256).
2. Store the original evidence in read-only, access-controlled private storage.
3. Create a bit-stream working copy and verify that its hash matches the original.
4. Conduct all investigative tests, header extractions, and decompilations on the working copy.

### Chain of Custody (हिरासत की श्रृंखला)
A chronological log documenting every individual who accessed, transferred, analyzed, or stored the evidence. Under Section 61–63 of the Bharatiya Sakshya Adhiniyam, 2023, establishing complete chain of custody and demonstrating hash integrity is fundamental to proving electronic evidence has not been tampered with.',
                25,
                'https://www.youtube-nocookie.com/embed/uBMPHXbgOgA',
                'DO: Calculate and record SHA-256 hash immediately upon evidence intake.|DO: Maintain an append-only chain of custody record for every single inspection.|DON\'T: Open original .eml or disk files in standard user editors that alter metadata timestamps.|DON\'T: Make public URLs to raw forensic evidence files.',
                '1. Verify cryptographic hash match using ANVESHAN hash verifier.|2. Log handler identity, timestamp, timezone, and reason.|3. Generate signed forensic summary report.',
                1
            ],
            // Level 4: Special Awareness
            [
                4,
                'Women Digital Safety: Combating Harassment, Stalking & Sextortion',
                'Protective strategies, legal rights under IT Act & BNS, preserving digital evidence, and rapid recourse via cybercrime.gov.in and Women Helpline 1090/112.',
                '### Digital Threats Impacting Women
Online harassment, non-consensual image sharing, cyberstalking, fake matrimonial profiles, and video call blackmail (sextortion) require informed, immediate and strategic responses.

### Emergency Response Protocols
1. **Do NOT Pay Blackmailers**: Paying money never stops extortion; it signals that you are compliant and triggers higher demands.
2. **Preserve the Evidence**:
   * Take full screenshots including caller IDs, phone numbers, profile URLs, dates, and chat messages.
   * Do not delete the chat before taking screenshots and exporting the chat log.
3. **Block & Report**: Block the perpetrator across all platforms and set your profiles to private.
4. **Report to Authorities**:
   * File an anonymous or formal complaint at **cybercrime.gov.in** under the specialized "Report Crime Against Women & Children" portal.
   * Call National Cyber Helpline **1930** or National Emergency **112** / UP Women Powerline **1090**.
   * Utilize legal provisions under Section 67 & 67A of the IT Act and Bharatiya Nyaya Sanhita (BNS) for online harassment and voyeurism.',
                20,
                'https://www.youtube-nocookie.com/embed/WD70rDoJRlM',
                'DO: Take comprehensive screenshots showing timestamps, handles, and URLs.|DO: Report immediately to cybercrime.gov.in and Women Powerline 1090.|DON\'T: Pay ransom or financial demands to online extortionists.|DON\'T: Suffer in silence; connect with trusted family, counselors, and cyber cells.',
                '1. Review social media privacy settings and restrict profile visibility to friends.|2. Turn off location sharing on cameras and messaging apps.|3. Save 1930 and 112 on speed dial.',
                1
            ],
            [
                4,
                'Child Online Safety: Gaming Traps, Grooming & Cyberbullying',
                'Guidance for students, children, and parents to protect against predatory behavior, malicious game mods, and toxic online environments.',
                '### Navigating the Digital Playground
Children and young students spend significant hours on online multiplayer games, educational platforms, and social media. Understanding the boundaries between healthy digital interaction and predatory exploitation is essential.

### Major Risks for Young Learners
1. **In-Game Phishing & Malware Mods**: Attackers offer "Free Robux", "Free Fire Diamonds", or "Minecraft cheats" via sketchy links that install infostealers or hijack webcam access.
2. **Online Grooming & Identity Manipulation**: Strangers befriending minors in game chats, building emotional intimacy, and gradually coercing them into sharing private photos or family financial details.
3. **Cyberbullying & Digital Exclusion**: Harassment on group chats, anonymous confession pages, or meme pages causing mental trauma.',
                18,
                'https://www.youtube-nocookie.com/embed/asTti6y39xI',
                'DO: Talk to your parents or teachers immediately if anyone online makes you feel uncomfortable.|DO: Keep your webcam covered when not in use.|DON\'T: Share your home address, school name, phone number, or family photos with online friends.|DON\'T: Download third-party cheat engines, modded APKs, or cracked software.',
                '1. Enable parental supervision and screen time controls.|2. Configure game chat to friends-only mode.|3. Bookmark Child Helpline 1098.',
                2
            ],
            [
                4,
                'Senior Citizens Digital Shield: Combatting Pension & Impersonation Scams',
                'Specialized awareness for elders navigating digital banking, WhatsApp fake announcements, digital arrest frauds, and customer care traps.',
                '### Why Seniors are Targeted
Senior citizens are often targeted due to their hard-earned retirement savings, unfamiliarity with rapid smartphone interface changes, and high trust in perceived authority figures.

### Critical Threat: "Digital Arrest" Scams
Criminals call via WhatsApp video wearing fake police or CBI uniforms, claiming that a courier containing illegal contraband was booked in your name, or that your bank account is implicated in money laundering. They intimidate victims into staying on camera for hours ("Digital Arrest") and coerce them into transferring money into "safe government RBI verification accounts".

**FACT**: Law enforcement agencies NEVER conduct arrests, trials, or verifications via Skype or WhatsApp video calls. Government agencies NEVER ask citizens to transfer money to verify innocence.',
                20,
                'https://www.youtube-nocookie.com/embed/YHyfnwbfxc4',
                'DO: Disconnect suspicious video calls immediately and call your local police station or 112.|DO: Involve your children or trusted younger relatives before any major online transaction.|DON\'T: Panic when callers use legal terms like CBI, ED, Police, or Court Warrant over phone.|DON\'T: Allow anyone remote access to your phone or computer.',
                '1. Save 1930 and 112 in large fonts on senior smartphones.|2. Disable international incoming calls if not required.|3. Visit the local bank branch in person for KYC updates.',
                3
            ]
        ];

        $lessonStmt = $pdo->prepare("INSERT OR IGNORE INTO learning_lessons (module_id, title, introduction, content, estimated_duration, video_url, dos_donts, safety_checklist, sort_order, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', ?)");
        foreach ($lessons as $l) {
            $lessonStmt->execute([$l[0], $l[1], $l[2], $l[3], $l[4], $l[5], $l[6], $l[7], $l[8], $now]);
        }

        // 5. QUIZZES
        $quizzes = [
            [1, 'Cybersecurity Fundamentals Assessment', 'Validate your knowledge on the CIA Triad, Passwords, and Authentication mechanisms.', 70],
            [2, 'Phishing & UPI Threat Intelligence Quiz', 'Test your ability to spot deceptive messages, malicious links, and financial traps.', 70],
            [3, 'Digital Forensics & Chain of Custody Exam', 'Assess your understanding of electronic evidence, hashing, and investigation integrity.', 80],
            [4, 'Digital Safety & Citizen Protection Check', 'Practical scenarios evaluating emergency response to cyber harassment, fraud, and senior safety.', 70]
        ];

        $qStmt = $pdo->prepare("INSERT OR IGNORE INTO quizzes (module_id, title, description, passing_score, status) VALUES (?, ?, ?, ?, 'published')");
        foreach ($quizzes as $qz) {
            $qStmt->execute($qz);
        }

        // 6. QUIZ QUESTIONS
        $questions = [
            // Quiz 1
            [
                1,
                'Which pillar of the CIA Triad ensures that a file or transaction has not been secretly tampered with?',
                json_encode(['A' => 'Confidentiality', 'B' => 'Integrity', 'C' => 'Availability', 'D' => 'Authorization']),
                'B',
                'Integrity ensures that data remains accurate, complete, and unadulterated throughout its lifecycle, typically verified using cryptographic hashes.',
                10
            ],
            [
                1,
                'Why is an Authenticator App (TOTP) safer than SMS-based OTP for Two-Factor Authentication?',
                json_encode([
                    'A' => 'Because SMS is encrypted while apps are not',
                    'B' => 'Because Authenticator Apps are immune to SIM-swap fraud and SMS interception',
                    'C' => 'Because SMS passwords never expire',
                    'D' => 'Because apps do not require a smartphone'
                ]),
                'B',
                'SMS OTPs can be intercepted via SIM-swapping or SS7 cellular vulnerabilities. TOTP apps generate codes locally on device without network transmission.',
                10
            ],
            // Quiz 2
            [
                2,
                'When does a citizen need to enter their UPI PIN on an app like PhonePe, Google Pay, or Paytm?',
                json_encode([
                    'A' => 'When receiving a refund from a merchant',
                    'B' => 'When receiving a cash prize or cashback',
                    'C' => 'ONLY when paying or transferring money out of their own bank account',
                    'D' => 'When accepting an incoming money transfer from OLX buyer'
                ]),
                'C',
                'You NEVER enter your UPI PIN to receive money. Entering your PIN always results in money being debited from your bank account.',
                10
            ],
            [
                2,
                'What is the first telephone number you should dial in India if money is fraudulently debited from your bank account?',
                json_encode([
                    'A' => '100',
                    'B' => '1930',
                    'C' => '1090',
                    'D' => '139'
                ]),
                'B',
                '1930 is the Citizen Financial Cyber Fraud Helpline operated by the Indian Cyber Crime Coordination Centre (I4C) under the Ministry of Home Affairs.',
                10
            ],
            // Quiz 3
            [
                3,
                'What is the primary purpose of calculating an initial SHA-256 hash immediately upon acquiring digital evidence?',
                json_encode([
                    'A' => 'To compress the file so it takes less disk space',
                    'B' => 'To prove who originally wrote the file',
                    'C' => 'To create a cryptographic baseline to verify that evidence integrity remains untampered',
                    'D' => 'To decrypt hidden malware signatures'
                ]),
                'C',
                'A cryptographic hash creates a deterministic digest. If even a single bit of the file changes later, the hash will change, proving tampering or modification.',
                10
            ]
        ];

        $qqStmt = $pdo->prepare("INSERT OR IGNORE INTO quiz_questions (quiz_id, question_text, options_json, correct_option, explanation, points) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($questions as $qq) {
            $qqStmt->execute($qq);
        }

        // 7. BADGES
        $badges = [
            ['cyber_beginner', 'Cyber Beginner (ज्ञान प्रारंभ)', 'Completed the first cybersecurity fundamentals lesson.', 'bi-shield-check', 50],
            ['phishing_detective', 'Phishing Detective (दृष्टि अन्वेषक)', 'Analyzed suspicious emails and identified phishing markers.', 'bi-eye', 100],
            ['digital_guardian', 'Digital Guardian (रक्षा संरक्षक)', 'Completed RAKSHA cyber safety training and emergency helpline review.', 'bi-shield-lock-fill', 150],
            ['threat_investigator', 'Threat Investigator (अन्वेषण विशेषज्ञ)', 'Successfully created a case, verified file hash and generated forensic report.', 'bi-cpu-fill', 200],
            ['cyber_champion', 'Cyber Samhita Champion (संहिता शिरोमणि)', 'Passed all 4 levels of GYAAN academy with distinction.', 'bi-trophy-fill', 500]
        ];

        $bStmt = $pdo->prepare("INSERT OR IGNORE INTO badges (code, name, description, icon, points) VALUES (?, ?, ?, ?, ?)");
        foreach ($badges as $b) {
            $bStmt->execute($b);
        }

        // 8. RAKSHA - CYBERCRIME CATEGORIES
        $categories = [
            [
                'upi_fraud',
                'UPI & Digital Wallet Fraud (यूपीआई धोखाधड़ी)',
                'Unauthorized debits, fake QR codes, fraudulent collect requests, and payment link deceptions.',
                'critical',
                '1. Dial 1930 immediately within the golden hour to freeze funds in transit.|2. Call your bank helpline to block your UPI ID and debit card.|3. Note the 12-digit UTR/Transaction ID.|4. File an official complaint on cybercrime.gov.in.'
            ],
            [
                'online_banking',
                'Internet Banking & Card Scams (नेट बैंकिंग फ्रॉड)',
                'Account takeover, SIM-swap fraud, OTP interception, and cloned debit/credit card transactions.',
                'critical',
                '1. Immediately block internet banking via official banking app or branch hotline.|2. Change login and transaction passwords from a clean, secure device.|3. Contact bank grievance officer and obtain dispute acknowledgement number.|4. Lodge complaint on 1930 & cybercrime.gov.in.'
            ],
            [
                'phishing_impersonation',
                'Phishing, Smishing & Impersonation (फ़िशिंग एवं प्रतिरूपण)',
                'Fake SMS, WhatsApp messages, deceptive bank KYC warnings, and counterfeit official websites.',
                'high',
                '1. Do NOT click any further links or download attached files.|2. If credentials were entered, immediately change passwords on the genuine portal.|3. Report the fraudulent SMS/WhatsApp number to Chakshu portal (sancharsaathi.gov.in).'
            ],
            [
                'social_media_hack',
                'Social Media Account Hacking & Cloning (सोशल मीडिया हैक)',
                'Compromised Instagram, Facebook, or WhatsApp accounts, profile cloning, and unauthorized friend requests soliciting money.',
                'high',
                '1. Use official recovery mechanisms (Instagram.com/hacked, Facebook.com/hacked).|2. Alert friends and contacts on other channels that your profile has been cloned.|3. Report the imposter account on the platform with your official ID.'
            ],
            [
                'sextortion_blackmail',
                'Sextortion & Video Call Blackmail (ऑनलाइन ब्लैकमेल)',
                'WhatsApp video call traps, morphed photographs, threats of public exposure, and extortion demands.',
                'critical',
                '1. DO NOT PAY ANY MONEY. Paying will only escalate demands.|2. Immediately take screenshots showing the caller number and messages.|3. Block the contact across all apps.|4. File an urgent complaint on cybercrime.gov.in under Women/Child safety or dial 1930 / 112.'
            ],
            [
                'cyberstalking_harassment',
                'Cyberstalking & Online Harassment (साइबर स्टॉकिंग)',
                'Persistent unwanted messaging, abusive comments, doxxing, and intimidation across digital platforms.',
                'high',
                '1. Document and screenshot every incident with visible timestamps and handles.|2. Do not engage or argue with the stalker.|3. Report directly to the platform and National Cybercrime Portal.'
            ],
            [
                'investment_job_scams',
                'Fake Part-Time Job & Investment Scams (नौकरी एवं निवेश घोटाला)',
                'Telegram rating tasks, fake stock trading apps, crypto doubling scams, and fraudulent work-from-home offers.',
                'high',
                '1. Stop sending any further deposit or tax release funds.|2. Preserve transaction receipts, Telegram group handles, and bank account details.|3. Report immediately on 1930 to freeze intermediary mule accounts.'
            ],
            [
                'digital_arrest',
                'Digital Arrest & Fake Police Extortion (डिजिटल अरेस्ट फ्रॉड)',
                'Scammers posing as CBI, Mumbai Police, Customs or ED on Skype/WhatsApp video calls claiming illegal parcels.',
                'critical',
                '1. REMEMBER: Digital arrest DOES NOT EXIST under Indian law. Real police never interrogate on video calls.|2. Disconnect the call immediately.|3. Dial 1930 or 112 to inform law enforcement of the impersonation.'
            ]
        ];

        $catStmt = $pdo->prepare("INSERT OR IGNORE INTO cybercrime_categories (slug, name, description, severity, urgency_guidance, status) VALUES (?, ?, ?, ?, ?, 'published')");
        foreach ($categories as $c) {
            $catStmt->execute($c);
        }

        // 9. COUNTRIES & STATES
        $pdo->exec("INSERT OR IGNORE INTO countries (id, country_name, country_code) VALUES (1, 'India', 'IN')");
        
        $states = [
            [1, 'Uttar Pradesh', 'UP'],
            [1, 'Delhi', 'DL'],
            [1, 'Maharashtra', 'MH'],
            [1, 'Karnataka', 'KA'],
            [1, 'Rajasthan', 'RJ'],
            [1, 'Madhya Pradesh', 'MP'],
            [1, 'Haryana', 'HR'],
            [1, 'Uttarakhand', 'UK']
        ];
        $stStmt = $pdo->prepare("INSERT OR IGNORE INTO states (country_id, state_name, state_code) VALUES (?, ?, ?)");
        foreach ($states as $s) {
            $stStmt->execute($s);
        }

        // 10. CYBER CELLS (UP, Agra, Delhi, etc.)
        $cells = [
            [
                1, 1, 'Agra', 'Agra Police Commissionerate',
                'Cyber Crime Police Station Agra (साइबर थाना आगरा)',
                'https://agra.nic.in',
                '1930 / 0562-2260100',
                'cyberpolice-agra@up.gov.in',
                'Police Lines, Commissionerate Agra, Uttar Pradesh - 282001',
                'https://uppolice.gov.in',
                $now
            ],
            [
                1, 1, 'Lucknow', 'Uttar Pradesh Police Headquarters',
                'State Cyber Crime Police Station Lucknow (राज्य साइबर थाना लखनऊ)',
                'https://uppolice.gov.in',
                '1930 / 0522-2214444',
                'sp-cyber.lu@up.gov.in',
                'UP Police Headquarters, Signature Building, Gomti Nagar Extension, Lucknow - 226010',
                'https://uppolice.gov.in',
                $now
            ],
            [
                1, 1, 'Gautam Buddha Nagar', 'Noida Commissionerate',
                'Cyber Crime Police Station Noida (साइबर थाना नोएडा)',
                'https://noidapolice.com',
                '1930 / 0120-2975001',
                'cyberps.gbn@up.gov.in',
                'Sector 36, Noida, Gautam Buddha Nagar, Uttar Pradesh - 201301',
                'https://uppolice.gov.in',
                $now
            ],
            [
                1, 2, 'New Delhi', 'Delhi Police Special Cell',
                'IFSO - Intelligence Fusion & Strategic Operations (आईएफएसओ दिल्ली)',
                'https://delhipolice.gov.in',
                '1930 / 011-20892621',
                'dcp-cybercell-dl@delhipolice.gov.in',
                'Special Cell, Sector 16-C, Dwarka, New Delhi - 110078',
                'https://delhipolice.gov.in',
                $now
            ],
            [
                1, 3, 'Mumbai', 'Maharashtra Cyber Police',
                'Maharashtra State Cyber Headquarters (महाराष्ट्र साइबर सेल मुंबई)',
                'https://cybercrime.maharashtra.gov.in',
                '1930 / 022-22160080',
                'sp.caw-mah@gov.in',
                'World Trade Centre, Cuffe Parade, Colaba, Mumbai, Maharashtra - 400005',
                'https://cybercrime.maharashtra.gov.in',
                $now
            ]
        ];

        $cellStmt = $pdo->prepare("INSERT OR IGNORE INTO cyber_cells (country_id, state_id, district, department, name, official_website, contact_number, email, address, source_url, last_verified_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'verified')");
        foreach ($cells as $cl) {
            $cellStmt->execute($cl);
        }

        // 11. NATIONAL OFFICIAL CYBERCRIME RESOURCES
        $govResources = [
            [
                1, 'India',
                'National Cyber Crime Reporting Portal (राष्ट्रीय साइबर अपराध पोर्टल)',
                'Official central portal operated by the Indian Cyber Crime Coordination Centre (I4C), Ministry of Home Affairs, Government of India for reporting all categories of cybercrimes.',
                'https://cybercrime.gov.in',
                '1930',
                'I4C / Ministry of Home Affairs',
                $now
            ],
            [
                1, 'India',
                'Citizen Financial Cyber Fraud Helpline (नागरिक वित्तीय धोखाधड़ी हेल्पलाइन 1930)',
                'Dedicated 24x7 toll-free helpline for rapid reporting of online financial, banking and UPI frauds to freeze compromised funds in real-time.',
                'https://cybercrime.gov.in',
                '1930',
                'Indian Cyber Crime Coordination Centre (I4C)',
                $now
            ],
            [
                3, 'India',
                'CERT-In National Incident Response & Advisories (सीईआरटी-इन)',
                'National nodal agency under MeitY for responding to computer security incidents, publishing vulnerability advisories and coordinating cyber crisis management.',
                'https://www.cert-in.org.in',
                '1800-11-4949',
                'Ministry of Electronics & IT (MeitY)',
                $now
            ],
            [
                2, 'India',
                'Cyber Swachhta Kendra - Botnet Cleaning & Malware Analysis',
                'Free digital security tools, botnet removal utilities and USB device immunization provided under the Digital India initiative.',
                'https://www.csk.gov.in',
                '1800-11-4949',
                'CERT-In / Government of India',
                $now
            ],
            [
                3, 'India',
                'Sanchar Saathi Portal & Chakshu Fraud Reporting (संचार साथी)',
                'Department of Telecommunications platform to track lost/stolen mobile phones (CEIR), verify connections in your name (TAFCOP), and report suspected spam/fraud calls and SMS.',
                'https://sancharsaathi.gov.in',
                '1961',
                'Department of Telecommunications (DoT)',
                $now
            ]
        ];

        $resStmt = $pdo->prepare("INSERT OR IGNORE INTO cybercrime_resources (category_id, jurisdiction, title, description, official_url, helpline_number, source_name, last_verified_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'verified')");
        foreach ($govResources as $gr) {
            $resStmt->execute($gr);
        }

        // 12. COURSE PROVIDERS & CERTIFICATIONS
        $providers = [
            ['ISEA - Information Security Education and Awareness', 'https://infosecawareness.in', 'India', 'Ministry of Electronics & Information Technology public cyber safety education initiative.'],
            ['C-DAC (Centre for Development of Advanced Computing)', 'https://cdac.in', 'India', 'Premier R&D organization of MeitY conducting advanced cybersecurity training.'],
            ['Cisco Networking Academy', 'https://www.netacad.com', 'International', 'Global IT and cybersecurity education program.'],
            ['Google Career Certificates', 'https://grow.google/certificates/cybersecurity', 'International', 'Industry-recognized entry-level cybersecurity professional program.'],
            ['IBM SkillsBuild', 'https://skillsbuild.org', 'International', 'Free technology and digital security skills education for students and job seekers.'],
            ['CompTIA', 'https://www.comptia.org', 'International', 'Vendor-neutral leading provider of professional IT and security credentials.']
        ];

        $provStmt = $pdo->prepare("INSERT OR IGNORE INTO course_providers (provider_name, official_website, country, description, verification_date) VALUES (?, ?, ?, ?, ?)");
        foreach ($providers as $p) {
            $provStmt->execute([$p[0], $p[1], $p[2], $p[3], $now]);
        }

        $courses = [
            [
                1, 'Cyber Hygiene & Security Fundamentals', 'Fundamentals', 'Beginner',
                '4 Weeks', 'Free', 1, 'https://infosecawareness.in', 'None', $now
            ],
            [
                3, 'Introduction to Cybersecurity (Cisco NetAcad)', 'Security Operations', 'Beginner',
                '15 Hours', 'Free', 1, 'https://www.netacad.com/courses/cybersecurity/introduction-cybersecurity', 'None', $now
            ],
            [
                4, 'Google Cybersecurity Professional Certificate', 'Career Certificate', 'Intermediate',
                '6 Months (Self-Paced)', 'Free Audit / Financial Aid', 1, 'https://www.coursera.org/professional-certificates/google-cybersecurity', 'Basic Computer Knowledge', $now
            ],
            [
                5, 'IBM Cybersecurity Practitioner Pathway', 'Enterprise Security', 'Beginner',
                '20 Hours', 'Free', 1, 'https://skillsbuild.org', 'None', $now
            ],
            [
                6, 'CompTIA Security+ (SY0-701)', 'Professional Certification', 'Intermediate to Advanced',
                'Self-Paced / Exam', 'Paid Exam Voucher', 1, 'https://www.comptia.org/certifications/security', 'CompTIA Network+ recommended', $now
            ]
        ];

        $cStmt = $pdo->prepare("INSERT OR IGNORE INTO courses (provider_id, title, category, skill_level, duration, cost_information, certification_available, official_url, prerequisites, verified_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'published')");
        foreach ($courses as $cs) {
            $cStmt->execute($cs);
        }

        // 13. SECURITY ALERTS
        $alerts = [
            [
                'CRITICAL: Wave of Fake WhatsApp Video "Digital Arrest" Scams Impersonating Police & CBI',
                'Fraudulent networks are impersonating law enforcement officers on WhatsApp video calls with forged arrest warrants. Citizens are reminded that Indian law does not permit digital arrests or video interrogation.',
                'Critical',
                'Fraud Warning',
                'I4C / Ministry of Home Affairs',
                'https://cybercrime.gov.in',
                'official',
                $now,
                $now
            ],
            [
                'HIGH: Malicious Android APKs Masquerading as Electricity Bill & Traffic E-Challan Updates',
                'Attackers are circulating SMS messages containing links to malicious APK files (e.g. `UPPCL_Bill.apk`, `eChallan_Parivahan.apk`). When installed, these steal SMS OTPs and drain bank accounts.',
                'High',
                'Malware Alert',
                'CERT-In Advisory CIAD-2026-0042',
                'https://www.cert-in.org.in',
                'official',
                $now,
                $now
            ],
            [
                'HIGH: Urgent Alert on Compromised UPI Handles & Phishing Collect Requests',
                'Fraudsters are initiating deceptive payment collect requests with messages like "Refund Pending - Enter PIN to credit INR 5,000". Never enter your UPI PIN to receive funds.',
                'High',
                'Banking Alert',
                'Cyber Swachhta Kendra',
                'https://www.csk.gov.in',
                'official',
                $now,
                $now
            ],
            [
                'MEDIUM: Global Phishing Campaigns Exploiting Tax Season & IT Return Forms',
                'Deceptive emails claiming tax refunds from the Income Tax Department link to clone websites capturing PAN, Aadhaar, and net banking credentials.',
                'Medium',
                'Advisory',
                'CERT-In / Income Tax Department',
                'https://www.cert-in.org.in',
                'official',
                $now,
                $now
            ]
        ];

        $alStmt = $pdo->prepare("INSERT OR IGNORE INTO security_alerts (title, body, severity, category, source_name, source_url, alert_type, published_at, verified_at, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published')");
        foreach ($alerts as $a) {
            $alStmt->execute($a);
        }

        // 14. SEED SAMPLE INVESTIGATION FOR DEMO
        $citizenId = $pdo->query("SELECT id FROM users WHERE email = 'citizen@example.com'")->fetchColumn();
        if ($citizenId) {
            $invPublicId = 'INV-2026-' . strtoupper(bin2hex(random_bytes(3)));
            $pdo->prepare("INSERT OR IGNORE INTO investigations (public_id, owner_user_id, title, description, investigation_type, status, created_at, updated_at) VALUES (?, ?, ?, ?, 'email', 'open', ?, ?)")
                ->execute([$invPublicId, $citizenId, 'Suspicious KYC Suspension Notice Email', 'Received urgent email claiming SBI net banking blocked unless APK installed.', $now, $now]);
            
            $invId = $pdo->lastInsertId() ?: $pdo->query("SELECT id FROM investigations WHERE public_id = '{$invPublicId}'")->fetchColumn();
            
            if ($invId) {
                $evPublicId = 'EVD-' . strtoupper(bin2hex(random_bytes(4)));
                $mockSampleHash = hash('sha256', "From: alert@sbi-secure-update.top\nTo: citizen@example.com\nSubject: URGENT: KYC Suspended\nDate: 03 Nov 2026\n\nPlease update immediately.");
                
                $pdo->prepare("INSERT OR IGNORE INTO evidence_records (investigation_id, evidence_public_id, source_description, acquisition_method, original_filename, mime_detected, size_bytes, acquired_at, acquired_by, status, created_at) VALUES (?, ?, ?, 'upload', ?, 'message/rfc822', 1420, ?, ?, 'registered', ?)")
                    ->execute([$invId, $evPublicId, 'Uploaded suspicious email message file (.eml)', 'sbi_kyc_alert.eml', $now, $citizenId, $now]);
                
                $evId = $pdo->lastInsertId();
                if ($evId) {
                    $pdo->prepare("INSERT OR IGNORE INTO evidence_objects (evidence_id, object_role, object_key, mime_detected, size_bytes, purpose, created_by, created_at, immutable, status) VALUES (?, 'original', ?, 'message/rfc822', 1420, 'Original acquisition', ?, ?, 1, 'available')")
                        ->execute([$evId, 'evidence/INV-001/original/sbi_kyc_alert.eml', $citizenId, $now]);
                    
                    $objId = $pdo->lastInsertId();
                    if ($objId) {
                        $pdo->prepare("INSERT OR IGNORE INTO evidence_hashes (evidence_object_id, algorithm, digest, tool_name, tool_version, actor_user_id, purpose, calculated_at) VALUES (?, 'SHA-256', ?, 'CyberGarud-Hasher', '1.0', ?, 'acquisition', ?)")
                            ->execute([$objId, $mockSampleHash, $citizenId, $now]);
                        
                        $pdo->prepare("INSERT OR IGNORE INTO chain_of_custody_events (evidence_id, evidence_object_id, handler_id, action, reason, occurred_at, timezone, previous_hash, current_hash, storage_location, authorisation_ref, tool_version, event_hash) VALUES (?, ?, ?, 'acquired', 'Initial evidence submission by citizen', ?, 'Asia/Kolkata', NULL, ?, 'storage/app/private/evidence/sbi_kyc_alert.eml', 'USER-CONSENT-2026', '1.0', ?)")
                            ->execute([$evId, $objId, $citizenId, $now, $mockSampleHash, hash('sha256', $evId . $now . $mockSampleHash)]);
                    }
                }
            }
        }
    }
}
