# ThreatTrace — SIH 2026 Advanced Prototype v4

Problem Statement: **SIH26106 — AI-Powered Email Threat Detection, GeoLocation and Forensic Intelligence Platform**

## Run

```bash
cd ThreatTrace_Prototype/app
python -m uvicorn main:app --reload
```

Open `http://127.0.0.1:8000`

## What v4 demonstrates

- Three preloaded forensic cases.
- **EML Forensic Lab**: upload a real `.eml` or paste raw RFC-style message content.
- Header forensics: From, Return-Path, Reply-To, Message-ID, Authentication-Results and Received headers.
- SPF / DKIM / DMARC parsing.
- Relay-hop reconstruction.
- IOC extraction: IPs, domains, URLs and attachments.
- URL-obfuscation checks: encoding, raw-IP URLs, Punycode patterns, shorteners, user-info URLs and long paths.
- Attachment extraction, MIME/type detection and SHA-256 hashing.
- Threat-type and 0–100 heuristic risk assessment.
- Attribution-support confidence (infrastructure correlation, not attacker identification).
- Pre-interaction **alert/quarantine policy simulation** for high-risk messages.
- Case queue with search/filtering and simple IOC-based campaign correlation.
- Investigation relationship graph.
- Geo-trace visualization using observed infrastructure locations.
- Optional **live** public DNS/RDAP/IP geolocation enrichment. It is opt-in because external services receive the queried public IP/domain.
- Tamper-evident local evidence ledger: evidence hash + case ID + timestamp + previous block hash + current block hash.
- Copy-ready forensic summary and structured forensic report.

## Important honesty boundary

This prototype deliberately does **not** claim that it has a validated production ML model, live threat-intelligence reputation feeds, VPN/TOR/proxy/botnet classification, or a deployed permissioned blockchain network.

The local evidence ledger is a **blockchain-ready hash chain**, not a blockchain deployment. The risk score is a deterministic/heuristic demonstration score, not an ML probability. Live enrichment is informational and does not prove attacker identity or physical origin.

## SIH alignment

The implementation focuses on the highest-impact gaps identified in the supplied SIH26106 gap analysis: EML ingestion, Return-Path analysis, attachment hashing, URL obfuscation, case management/correlation, investigation graph, geolocation visualization, evidence integrity, audit events and alert workflow.

Remaining production-grade work includes a validated labelled-data ML classifier, richer threat-intelligence feeds, robust VPN/TOR/proxy/open-relay/botnet correlation, campaign analytics at scale, RBAC/privacy/retention controls and deployment of the evidence hash layer to an actual permissioned ledger.


## Custom EML Analysis Page
Open **EML Forensic Lab** from the sidebar. This is a separate workflow from the three preloaded cases. Upload any `.eml` file or click **Load Included Demo .EML** to analyze the bundled `samples/Custom_Demo_Email.eml`. The demo email is intentionally different from the three preloaded cases and creates a new analysis result without modifying the three seeded case definitions.
