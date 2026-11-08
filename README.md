# Cyber Garud Samhita (साइबर गरुड़ संहिता)
> **Knowledge. Intelligence. Protection.**  
> *An AI-Powered Cybersecurity Awareness, Threat Intelligence, Digital Forensics and Learning Ecosystem*  
> **Final Master Technical Specification Baseline: Version 4.1**

---

## 🛡️ Project Overview & Identity

**Cyber Garud Samhita** is a unified, India-first cybersecurity ecosystem bringing together digital literacy, threat analysis, official victim response, and forensic evidence preservation under one connected platform.

### The Four Foundational Pillars

| Pillar | Meaning | Primary Function & Responsibility |
| :--- | :--- | :--- |
| **GYAAN (ज्ञान)** | Knowledge | Cybersecurity Academy: 4 learning levels, interactive lessons, official video resources, and knowledge assessments. |
| **DRISHTI (दृष्टि)** | Vision | Threat Intelligence: Dissects suspicious emails (`.eml`), checks SPF/DKIM/DMARC headers, extracts IOCs, and maps network routes. |
| **RAKSHA (रक्षा)** | Protection | India Cyber Help Desk: Emergency financial fraud guidance, 1930 helpline triage, official `cybercrime.gov.in` redirection, and State-wise Cyber Cell directory. |
| **ANVESHAN (अन्वेषण)** | Investigation | Digital Forensics: Secure evidence intake, immutable SHA-256 integrity hashing, append-only chain of custody logs, and forensic report generation under Bharatiya Sakshya Adhiniyam, 2023. |

### Specialized Engines
* **CyberSaathi (साइबर साथी)**: Defensive AI cybersecurity companion supporting **English**, **Hindi (हिन्दी)**, and **Hinglish**. Equipped with prompt-injection defense, secret redaction, and instant financial fraud triage.
* **ThreatTrace**: Independent technical analysis engine for email header extraction, delivery route reconstruction, and threat heuristics.

---

## 🚀 Instant Launch & Running the Project

### Option A: One-Click Windows Launcher (Recommended)
Double-click:
```cmd
START_CYBER_GARUD.bat
```
* Automatically initializes the SQLite database with all 40 relational tables and seed data.
* Launches the **ThreatTrace Python FastAPI Engine** on port `8001`.
* Launches the **Cyber Garud Samhita Web Portal** on port `8765`.
* Automatically launches your web browser to `http://127.0.0.1:8765`.

### Option B: PowerShell Launcher
```powershell
.\start_cyber_garud.ps1
```

### Option C: Manual Command Line
1. **Start ThreatTrace Microservice**:
   ```powershell
   & "C:\Users\hp\AppData\Local\Programs\Python\Python312\python.exe" threattrace-service/main.py
   ```
2. **Start PHP Web Portal**:
   ```powershell
   & "D:\xampp\php\php.exe" -S 127.0.0.1:8765 -t public
   ```
3. Open `http://127.0.0.1:8765` in your browser.

---

## 🔑 Pre-Seeded Demo Credentials

| Role | Email Address | Password | Permissions & Scope |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@cybergarud.gov.in` | `Admin@CyberGarud2026!` | Full administrative access, role assignment, lesson publisher, audit logs. |
| **Lead Analyst** | `analyst@cybergarud.gov.in` | `Analyst@CyberGarud2026!` | Forensic case inspection, threat intelligence triage, report sign-off. |
| **Citizen User** | `citizen@example.com` | `User@CyberGarud2026!` | Standard citizen profile, learning progress, personal cases, toolkit. |

*(Or click **"Get Started"** on the portal to register a new account anytime).*

---

## 🏛️ System Architecture

```text
                           Cyber Garud Samhita
                                    |
                     +--------------+--------------+
                     |                             |
             WEB PORTAL (Blade/HTML)         REST API v1 (/api/v1/...)
                     |                             |
                     +--------------+--------------+
                                    |
                        CENTRAL APPLICATION LAYER
                           (PHP 8.3 / MVC)
                                    |
            +-------------+---------+---------+-------------+
            |             |                   |             |
          GYAAN        DRISHTI             RAKSHA        ANVESHAN
        (Academy)   (Threat Intel)      (Help Desk)     (Forensics)
                          |                                 |
                          v                                 v
                 ThreatTrace Engine               Private Evidence Store
               (Python FastAPI :8001)         (SHA-256 Integrity + Custody)
                          |                                 |
            +-------------+---------------------------------+
            |
            v
     CYBERSAATHI AI
 (Multilingual Assistant)
            |
            v
     RELATIONAL DATA LAYER
 (SQLite / MySQL Compatible Schema)
```

---

## 📂 Project Directory Structure

```text
cyber-garud-samhita/
├── app/
│   ├── Controllers/             # MVC Controllers for all 10 modules & API
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── GyaanController.php
│   │   ├── DrishtiController.php
│   │   ├── RakshaController.php
│   │   ├── AnveshanController.php
│   │   ├── CyberSaathiController.php
│   │   ├── CertificationsController.php
│   │   ├── ToolkitController.php
│   │   ├── GamificationController.php
│   │   ├── AlertsController.php
│   │   ├── AdminController.php
│   │   ├── SearchController.php
│   │   └── ApiController.php
│   ├── Services/
│   │   ├── AI/CyberSaathiService.php          # Defensive prompts, intent triage, fraud alerts
│   │   ├── ThreatTrace/ThreatTraceClient.php  # Microservice bridge & native fallback
│   │   ├── Forensics/EvidenceService.php      # SHA-256 calculation & chain of custody
│   │   ├── Forensics/ReportService.php        # Formal investigation report compiler
│   │   └── Security/UrlScannerService.php     # SSRF-safe URL syntax & TLD scanner
├── database/
│   ├── Database.php             # Relational PDO connection & schema manager
│   └── seeders/DatabaseSeeder.php # Seeds roles, modules, lessons, UP/Agra cyber cells
├── docs/
│   └── openapi/openapi.yaml     # OpenAPI 3.1 specification for all REST endpoints
├── public/
│   ├── index.php                # Front Controller & central routing
│   └── assets/                  # CSS design system (Light/Dark themes), JS & icons
├── resources/
│   └── views/                   # Server-rendered layouts and module workspaces
│       ├── layouts/             # Header, navbar, responsive sidebar, footer
│       ├── gyaan/               # Academy levels, lesson reader, quiz
│       ├── drishti/             # Email (.eml) dissector, URL & IP intelligence
│       ├── raksha/              # Help desk, 1930 protocol, State & Agra directory
│       ├── anveshan/            # Case management, live hash verifier, reports
│       ├── cybersaathi/         # Multilingual interactive AI chat
│       ├── certifications/      # Curated Indian & International directory
│       ├── toolkit/             # Password meter, hash tool, phishing practice
│       ├── gamification/        # Badges, streak, and completion certificate
│       └── admin/               # Role management, lesson editor, audit logs
├── storage/
│   ├── app/private/evidence/    # Protected evidence objects (never web accessible)
│   ├── app/private/reports/     # Generated forensic investigation reports
│   └── database/cyber_garud.sqlite # Relational SQLite database
├── threattrace-service/         # Independent Python FastAPI engine
│   ├── parsers/email_parser.py  # RFC 822 email dissection & hop extraction
│   ├── analysis/threat_analyzer.py # SPF/DKIM/DMARC checks & IOC heuristics
│   ├── forensics/hasher.py      # Cryptographic SHA-256/SHA-1/MD5 extraction
│   ├── main.py                  # FastAPI application entry point
│   └── requirements.txt
├── START_CYBER_GARUD.bat        # Windows double-click launcher
├── start_cyber_garud.ps1        # PowerShell launcher
└── README.md
```

---

## 📜 Legal & Compliance Framework

1. **Bharatiya Sakshya Adhiniyam, 2023 (Sections 61–63)**:
   * Electronic records integrity requires proof of unadulterated preservation. ANVESHAN computes SHA-256 digests immediately upon acquisition, stores originals in write-protected storage, analyzes only working copies, and records every interaction in an append-only chain of custody log.
2. **Citizen Financial Cyber Fraud Reporting System (CFCFRMS)**:
   * Direct guidance for the **1930 Helpline** operating under the Indian Cyber Crime Coordination Centre (I4C), Ministry of Home Affairs.
3. **Digital Personal Data Protection (DPDP) Act, 2023 & Rules 2025**:
   * Privacy-by-design architecture: Zero storage of passwords, OTPs, or banking PINs; user-managed chat session retention; private evidence isolation.

---

## 🎓 Viva & Demonstration Walkthrough

When presenting this project for evaluation or viva:
1. **Introduction**: Open the homepage at `http://127.0.0.1:8765` showcasing the clean, professional identity (avoiding stereotypical neon-green hacking aesthetics).
2. **GYAAN**: Navigate to GYAAN Academy, open a lesson (e.g. *Introduction to Cybersecurity & The CIA Triad*), show embedded educational video, review Do's & Don'ts, and take the module assessment quiz.
3. **DRISHTI**: Open the Email Threat Analyser, load the pre-configured sample phishing email (or upload an `.eml`), demonstrate SPF/DKIM/DMARC evaluation, threat indicator flags, and route hop reconstruction.
4. **RAKSHA**: Demonstrate emergency financial fraud reporting, explain the "Golden Hour" protocol for **1930**, and browse the State Cyber Cell Directory (including Agra Police Commissionerate and UP State Cyber Cell).
5. **ANVESHAN**: Open Case `INV-2026-CD1B61`, demonstrate the evidence records with SHA-256 digests, click **"Verify Hash Integrity"** to show live cryptographic comparison, inspect the chain of custody log, and generate a printable forensic report.
6. **CyberSaathi**: Ask questions in English, Hindi (*"UPI fraud ho gaya kya karein?"*), or test a scam SMS in the Quick Triage tool.
7. **Gamification & Certificate**: Open Quizzes & Gamification, view unlocked badges, and generate a verified **Certificate of Completion** with its unique verification hash.
8. **Admin Panel**: Sign in as `admin@cybergarud.gov.in`, demonstrate user role assignment, draft/publish lesson workflows, and inspect the security audit trail.
