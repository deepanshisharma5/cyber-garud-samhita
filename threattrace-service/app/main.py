from fastapi import FastAPI, UploadFile, File
from fastapi.responses import FileResponse
from fastapi.staticfiles import StaticFiles
from pydantic import BaseModel
from pathlib import Path
from email import policy
from email.parser import BytesParser
from email.utils import parseaddr
from urllib.parse import urlparse, unquote
from datetime import datetime, timezone
import hashlib, ipaddress, re, json, socket, urllib.request, urllib.parse

BASE = Path(__file__).resolve().parent
STATIC = BASE / "static"
DATA = BASE / "data"
DATA.mkdir(exist_ok=True)
LEDGER = DATA / "evidence_ledger.json"

app = FastAPI(title="ThreatTrace Advanced Investigation Platform", version="4.0")
app.mount("/static", StaticFiles(directory=STATIC), name="static")

SAMPLES = {
    "TT-2026-001": {
        "id":"TT-2026-001","name":"Payroll Portal Credential Theft","severity":"HIGH","status":"Open","category":"Credential Phishing",
        "subject":"URGENT: Payroll account verification required","from":"payroll@acme-payroll-support.com","return_path":"bounce@mailer.acme-payroll-support.com","reply_to":"security@acme-payroll-support.com",
        "message_id":"<demo-001@acme-payroll-support.com>","source_ip":"185.199.110.42","country":"United States","asn":"AS54113 (GitHub, Inc.)",
        "score":91,"attribution_confidence":72,"tags":["Credential Theft","Spoofing","Suspicious URL"],
        "evidence":["DMARC alignment failed","Reply-To differs from From domain","Urgent credential-verification language","Look-alike payroll domain","External IP linked to hosting infrastructure"],
        "auth":{"spf":"PASS","dkim":"FAIL","dmarc":"FAIL"},
        "relays":[{"hop":1,"ip":"10.10.0.15","host":"mail.internal","location":"Internal"},{"hop":2,"ip":"172.16.2.8","host":"gateway.acme.local","location":"Organization Gateway"},{"hop":3,"ip":"185.199.110.42","host":"unknown","location":"United States"}],
        "iocs":{"ips":["185.199.110.42"],"domains":["acme-payroll-support.com"],"urls":["https://acme-payroll-support.com/verify"],"attachments":[]},
        "url_analysis":[{"url":"https://acme-payroll-support.com/verify","risk":"HIGH","reasons":["Look-alike domain context"]}],
        "mitre":[["T1566.002","Phishing: Spearphishing Link"],["T1078","Valid Accounts"]],
        "infrastructure":{"vpn":"UNKNOWN","tor":"UNKNOWN","proxy":"UNKNOWN","open_relay":"UNKNOWN","botnet":"UNKNOWN","hosting":"Demo context","dns":"Demo context","mx":"Not queried","rdap":"Demo context","registrar":"Not queried","domain_age":"Not queried"},
        "evidence_hash":"demo-sha256-001","collected":"24 Sep 2026 11:20:42 IST","chain":["Email ingested","Headers parsed","Indicators extracted","Risk assessed","Forensic evidence hash generated"]
    },
    "TT-2026-002": {
        "id":"TT-2026-002","name":"Executive Invoice Impersonation","severity":"MEDIUM","status":"Under Review","category":"BEC / Impersonation",
        "subject":"Updated vendor banking details — immediate action","from":"ceo@acme-enterprise.co","return_path":"bounce@acme-enterprise.co","reply_to":"ceo@acme-enterprise.co","message_id":"<demo-002@acme-enterprise.co>",
        "source_ip":"45.77.21.19","country":"Singapore","asn":"AS20473 (Vultr Holdings)","score":68,"attribution_confidence":64,"tags":["BEC","Executive Impersonation","Financial Fraud"],
        "evidence":["Executive-display-name mismatch","New banking instruction","External relay outside expected mail path","Suspicious finance language"],"auth":{"spf":"PASS","dkim":"PASS","dmarc":"PASS"},
        "relays":[{"hop":1,"ip":"10.20.0.12","host":"mail.internal","location":"Internal"},{"hop":2,"ip":"45.77.21.19","host":"mail.external","location":"Singapore"}],
        "iocs":{"ips":["45.77.21.19"],"domains":["acme-enterprise.co"],"urls":[],"attachments":[{"filename":"invoice_update.docx","size":18422,"sha256":"demo-attachment-hash-002"}]},
        "url_analysis":[],"mitre":[["T1566.001","Phishing: Spearphishing Attachment"],["T1199","Trusted Relationship"]],
        "infrastructure":{"vpn":"UNKNOWN","tor":"UNKNOWN","proxy":"UNKNOWN","open_relay":"UNKNOWN","botnet":"UNKNOWN","hosting":"Demo context","dns":"Demo context","mx":"Not queried","rdap":"Demo context","registrar":"Not queried","domain_age":"Not queried"},
        "evidence_hash":"demo-sha256-002","collected":"24 Sep 2026 11:21:18 IST","chain":["Email ingested","Headers parsed","Indicators extracted","Risk assessed","Forensic evidence hash generated"]
    },
    "TT-2026-003": {
        "id":"TT-2026-003","name":"Malicious Attachment — HR Document","severity":"HIGH","status":"Contained","category":"Malware Delivery",
        "subject":"Employee benefits — revised document","from":"hr@acme-people-team.net","return_path":"bounce@acme-people-team.net","reply_to":"hr@acme-people-team.net","message_id":"<demo-003@acme-people-team.net>",
        "source_ip":"91.108.12.77","country":"Germany","asn":"AS9009 (M247)","score":84,"attribution_confidence":70,"tags":["Malicious Attachment","Macro","Payload Delivery"],
        "evidence":["Office document attachment","Untrusted sender domain","Attachment hash requires sandbox detonation","Unexpected HR document delivery"],"auth":{"spf":"FAIL","dkim":"FAIL","dmarc":"FAIL"},
        "relays":[{"hop":1,"ip":"10.30.0.7","host":"mail.internal","location":"Internal"},{"hop":2,"ip":"91.108.12.77","host":"unknown","location":"Germany"}],
        "iocs":{"ips":["91.108.12.77"],"domains":["acme-people-team.net"],"urls":[],"attachments":[{"filename":"benefits_2026.docm","size":27120,"sha256":"9e8f1c-demo"}]},
        "url_analysis":[],"mitre":[["T1566.001","Phishing: Spearphishing Attachment"],["T1204.002","User Execution: Malicious File"]],
        "infrastructure":{"vpn":"UNKNOWN","tor":"UNKNOWN","proxy":"UNKNOWN","open_relay":"UNKNOWN","botnet":"UNKNOWN","hosting":"Demo context","dns":"Demo context","mx":"Not queried","rdap":"Demo context","registrar":"Not queried","domain_age":"Not queried"},
        "evidence_hash":"demo-sha256-003","collected":"24 Sep 2026 11:22:04 IST","chain":["Email ingested","Headers parsed","Indicators extracted","Risk assessed","Forensic evidence hash generated"]
    }
}

class AnalyzeRequest(BaseModel):
    raw: str
    live_enrichment: bool = False

class EnrichRequest(BaseModel):
    live: bool = True

def unique(items): return list(dict.fromkeys([x for x in items if x]))

def ip_info(ip):
    try:
        obj=ipaddress.ip_address(ip)
        if obj.is_private: return {"ip":ip,"scope":"PRIVATE","location":"Internal network","confidence":100,"asn":"Internal","provider":"Organization network"}
    except Exception: pass
    table={"185.199.110.42":("United States","AS54113","GitHub, Inc."),"45.77.21.19":("Singapore","AS20473","Vultr Holdings"),"91.108.12.77":("Germany","AS9009","M247")}
    loc,asn,provider=table.get(ip,("Unknown","Not enriched","Not enriched"))
    return {"ip":ip,"scope":"PUBLIC","location":loc,"asn":asn,"provider":provider,"confidence":82 if ip in table else 40}

def classify_url(url):
    reasons=[]; risk="LOW"
    try:
        p=urlparse(url); host=p.hostname or ""; path=p.path or ""
        if p.scheme not in ("http","https"): reasons.append("Non-web URL scheme")
        if re.search(r'%[0-9a-fA-F]{2}', url): reasons.append("Percent/URL encoding detected")
        if host and re.fullmatch(r'(?:\d{1,3}\.){3}\d{1,3}', host): reasons.append("Raw IP URL")
        if host.startswith("xn--") or ".xn--" in host: reasons.append("Punycode/homograph domain pattern")
        if len(host.split('.')) >= 5: reasons.append("Excessive subdomains")
        if host.lower() in {"bit.ly","tinyurl.com","t.co","is.gd","cutt.ly"}: reasons.append("URL shortener")
        if "@" in p.netloc: reasons.append("Misleading user-info URL")
        if len(path) > 90: reasons.append("Long/obfuscated path")
        decoded=unquote(url)
        if decoded != url: reasons.append("Decoded URL differs from original")
        if reasons: risk="HIGH" if len(reasons)>=2 or any(x in ' '.join(reasons) for x in ["Raw IP","Punycode","Misleading"]) else "MEDIUM"
    except Exception: reasons.append("URL parsing error"); risk="MEDIUM"
    return {"url":url,"risk":risk,"reasons":unique(reasons) or ["No local obfuscation pattern detected"]}

def parse_received(received):
    hops=[]
    for idx,value in enumerate(received or [],1):
        text=str(value).replace('\n',' ').replace('\r',' ')
        ips=re.findall(r'(?<![\d.])(?:\d{1,3}\.){3}\d{1,3}(?![\d.])',text)
        ip=ips[-1] if ips else "Unknown"; info=ip_info(ip) if ip!="Unknown" else {"location":"Unknown"}
        hops.append({"hop":idx,"ip":ip,"host":"received-hop","location":info.get("location","Unknown"),"raw":text[:300]})
    return hops

def threat_signals(text):
    combined=text.lower()
    return {"urgency":sum(w in combined for w in ["urgent","immediately","asap","act now"]),"credential_harvesting":sum(w in combined for w in ["password","verify","login","credential","account suspended","sign in"]),"financial_fraud":sum(w in combined for w in ["invoice","payment","wire transfer","banking details","vendor"]),"impersonation":sum(w in combined for w in ["ceo","director","president","executive","hr","payroll"]),"malware_delivery":sum(w in combined for w in ["enable macros","macro","document","attachment","invoice.exe",".docm",".xlsm"])}

def append_ledger(case_id,evidence_hash,filename):
    try: ledger=json.loads(LEDGER.read_text()) if LEDGER.exists() else []
    except Exception: ledger=[]
    previous=ledger[-1]["block_hash"] if ledger else "GENESIS"
    payload={"index":len(ledger)+1,"case_id":case_id,"evidence_hash":evidence_hash,"filename":filename or "Pasted email","timestamp":datetime.now(timezone.utc).isoformat(),"previous_hash":previous}
    payload["block_hash"]=hashlib.sha256(json.dumps(payload,sort_keys=True).encode()).hexdigest()
    ledger.append(payload)
    try:
        LEDGER.write_text(json.dumps(ledger,indent=2))
    except OSError:
        pass
    return payload

def analyze_email(raw,filename=None,live_enrichment=False):
    raw_bytes=raw.encode(errors="ignore"); msg=BytesParser(policy=policy.default).parsebytes(raw_bytes)
    subject=str(msg.get("subject","(no subject)")); sender=str(msg.get("from","")); reply=str(msg.get("reply-to","")); return_path=str(msg.get("return-path","")); message_id=str(msg.get("message-id",""))
    auth_header=' | '.join(str(x) for x in (msg.get_all("authentication-results",[]) or []))
    urls=unique(re.findall(r'https?://[^\s<>"\']+',raw)); ips=unique(re.findall(r'(?<![\d.])(?:\d{1,3}\.){3}\d{1,3}(?![\d.])',raw))
    domains=[]
    for u in urls:
        try: domains.append(urlparse(u).hostname)
        except Exception: pass
    domains=unique(domains); received=msg.get_all("received",[]) or []; relays=parse_received(received)
    if not relays and ips: relays=[{"hop":i+1,"ip":ip,"host":"header-observed","location":ip_info(ip)["location"]} for i,ip in enumerate(ips)]
    attachments=[]
    for part in msg.walk():
        if part.get_content_disposition()=="attachment" or part.get_filename():
            payload=part.get_payload(decode=True) or b""; name=part.get_filename() or "unnamed"; ext=Path(name).suffix.lower(); macro=ext in {".docm",".xlsm",".pptm",".xlam",".js",".vbs",".hta"}
            attachments.append({"filename":name,"size":len(payload),"mime":part.get_content_type(),"sha256":hashlib.sha256(payload).hexdigest(),"macro_or_script":macro})
    body=msg.get_body(preferencelist=("plain","html")); text=body.get_content() if body else ""; combined=subject+" "+text; signals=threat_signals(combined)
    score=min(100,10+signals["urgency"]*6+signals["credential_harvesting"]*7+signals["financial_fraud"]*6+signals["impersonation"]*4+signals["malware_delivery"]*7+len(urls)*10+len(attachments)*18)
    low=raw.lower(); auth={k:("PASS" if re.search(rf'\b{k}\s*=\s*pass\b',low) else "FAIL" if re.search(rf'\b{k}\s*=\s*fail\b',low) else "UNKNOWN") for k in ("spf","dkim","dmarc")}
    sender_domain=parseaddr(sender)[1].split('@')[-1].lower() if '@' in sender else ""; reply_domain=parseaddr(reply)[1].split('@')[-1].lower() if '@' in reply else ""; return_domain=parseaddr(return_path)[1].split('@')[-1].lower() if '@' in return_path else ""
    evidence=[]
    if reply_domain and sender_domain and reply_domain!=sender_domain: evidence.append("Reply-To domain differs from From domain")
    if return_domain and sender_domain and return_domain!=sender_domain: evidence.append("Return-Path domain differs from From domain")
    if auth["dmarc"]=='FAIL': evidence.append("DMARC validation failed")
    if auth["dkim"]=='FAIL': evidence.append("DKIM validation failed")
    if auth["spf"]=='FAIL': evidence.append("SPF validation failed")
    if urls: evidence.append(f"{len(urls)} URL indicator(s) extracted")
    if attachments: evidence.append(f"{len(attachments)} attachment(s) extracted and SHA-256 hashed")
    if signals["financial_fraud"] and signals["impersonation"]: threat_type="Business Email Compromise / Impersonation"
    elif signals["credential_harvesting"]: threat_type="Credential Phishing"
    elif attachments: threat_type="Malware Delivery / Suspicious Attachment"
    elif urls: threat_type="Phishing / Suspicious Link"
    elif signals["impersonation"]: threat_type="Executive / Sender Impersonation"
    else: threat_type="Legitimate/Unclassified"
    severity="HIGH" if score>=71 else "MEDIUM" if score>=31 else "LOW"
    infra=ip_info(relays[-1]["ip"]) if relays and relays[-1]["ip"]!="Unknown" else {"location":"Unknown","asn":"Not enriched","provider":"Not enriched","confidence":30}
    attribution=min(95,35+(20 if sender_domain else 0)+(15 if relays else 0)+(15 if len(domains)+len(ips)>0 else 0)+(15 if auth["dmarc"]=='FAIL' or auth["dkim"]=='FAIL' else 0))
    evidence_hash=hashlib.sha256(raw_bytes).hexdigest(); collected=datetime.now(timezone.utc).astimezone().strftime("%d %b %Y %H:%M:%S %Z"); case_id="TT-"+datetime.now(timezone.utc).strftime("%Y%m%d-%H%M%S-%f")[:17]
    ledger=append_ledger(case_id,evidence_hash,filename)
    return {"id":case_id,"name":subject[:64],"severity":severity,"status":"New","category":threat_type,"subject":subject,"from":sender,"return_path":return_path,"reply_to":reply,"message_id":message_id,"authentication_results":auth_header,"score":score,"attribution_confidence":attribution,"tags":unique([threat_type]+[k.replace('_',' ').title() for k,v in signals.items() if v]),"evidence":evidence or ["No high-confidence local anomaly signal found"],"auth":auth,"relays":relays,"iocs":{"ips":ips,"domains":domains,"urls":urls,"attachments":attachments},"url_analysis":[classify_url(u) for u in urls],"mitre":([["T1566.001","Phishing: Spearphishing Attachment"]] if attachments else [["T1566","Phishing"]]) if (urls or attachments) else [],"infrastructure":{"vpn":"NOT CHECKED","tor":"NOT CHECKED","proxy":"NOT CHECKED","open_relay":"NOT CHECKED","botnet":"NOT CHECKED","hosting":infra.get("provider","Not enriched"),"dns":"NOT QUERIED","mx":"NOT QUERIED","rdap":"NOT QUERIED","registrar":"NOT QUERIED","domain_age":"NOT QUERIED","asn":infra.get("asn","Not enriched"),"location":infra.get("location","Unknown"),"provider":infra.get("provider","Not enriched")},"evidence_hash":evidence_hash,"collected":collected,"chain":["Email ingested","Headers parsed","Indicators extracted","Risk assessed","Evidence SHA-256 generated",f"Evidence ledger block #{ledger['index']} created"],"ledger":ledger,"alert":{"decision":"QUARANTINE + SOC ALERT" if score>=71 else "DELIVER WITH ANALYST REVIEW" if score>=31 else "DELIVER","triggered":score>=71,"reason":"Prototype gateway policy simulation; not connected to a live mail gateway."},"live_enrichment_requested":live_enrichment}

def rdap_domain(domain):
    try:
        req=urllib.request.Request("https://rdap.org/domain/"+urllib.parse.quote(domain),headers={"User-Agent":"ThreatTrace/4.0"})
        with urllib.request.urlopen(req,timeout=5) as r: data=json.loads(r.read().decode())
        events={e.get("eventAction"):e.get("eventDate") for e in data.get("events",[]) if e.get("eventAction")}
        entities=data.get("entities",[]); registrar="Unknown"
        for e in entities:
            if "registrar" in [str(x).lower() for x in e.get("roles",[])]: registrar=(e.get("vcardArray",[[],[]])[1][1] if len(e.get("vcardArray",[[],[]]))>1 and e.get("vcardArray")[1] else "Unknown")
        return {"domain":domain,"registrar":registrar,"created":events.get("registration"),"updated":events.get("last changed"),"status":data.get("status",[])}
    except Exception as e: return {"domain":domain,"error":str(e)}

def dns_enrich(domain):
    out={"domain":domain,"a":[],"mx":[],"ns":[]}
    try: out["a"]=sorted(set(socket.gethostbyname_ex(domain)[2]))
    except Exception: pass
    # DNS-over-HTTPS for MX/NS. Explicitly used only when live enrichment is requested.
    for typ,key in [("MX","mx"),("NS","ns")]:
        try:
            q=urllib.parse.quote(domain); req=urllib.request.Request(f"https://cloudflare-dns.com/dns-query?name={q}&type={typ}",headers={"accept":"application/dns-json","User-Agent":"ThreatTrace/4.0"})
            with urllib.request.urlopen(req,timeout=5) as r: data=json.loads(r.read().decode())
            out[key]=[x.get("data") for x in data.get("Answer",[]) if x.get("data")]
        except Exception: pass
    return out

def ip_live(ip):
    if not ip or ipaddress.ip_address(ip).is_private: return {"ip":ip,"note":"Private/internal address; no public enrichment performed."}
    try:
        req=urllib.request.Request("https://ipwho.is/"+ip,headers={"User-Agent":"ThreatTrace/4.0"})
        with urllib.request.urlopen(req,timeout=5) as r: d=json.loads(r.read().decode())
        return {"ip":ip,"success":d.get("success"),"country":d.get("country"),"region":d.get("region"),"city":d.get("city"),"latitude":d.get("latitude"),"longitude":d.get("longitude"),"isp":(d.get("connection") or {}).get("isp"),"asn":(d.get("connection") or {}).get("asn"),"org":(d.get("connection") or {}).get("org"),"timezone":(d.get("timezone") or {}).get("id")}
    except Exception as e: return {"ip":ip,"error":str(e)}

def enrich_case(c):
    domains=unique((c.get("iocs") or {}).get("domains",[])); ips=unique((c.get("iocs") or {}).get("ips",[])); rdap=[rdap_domain(d) for d in domains]; dns=[dns_enrich(d) for d in domains]; ipd=[ip_live(i) for i in ips if not ipaddress.ip_address(i).is_private]
    c=dict(c); c["live_intelligence"]={"queried_at":datetime.now(timezone.utc).isoformat(),"rdap":rdap,"dns":dns,"ip_geolocation":ipd,"disclaimer":"Live enrichment is informational and does not prove attacker identity or physical origin."}
    if ipd:
        first=ipd[0]; c.setdefault("infrastructure",{}).update({"location":", ".join([x for x in [first.get("city"),first.get("region"),first.get("country")] if x]) or c.get("infrastructure",{}).get("location","Unknown"),"provider":first.get("isp") or first.get("org") or c.get("infrastructure",{}).get("provider","Unknown"),"asn":first.get("asn") or c.get("infrastructure",{}).get("asn","Unknown")})
    return c

@app.get("/")
def index(): return FileResponse(STATIC/"index.html")
@app.get("/api/demo-email")
def demo_email():
    demo = BASE / "samples" / "Custom_Demo_Email.eml"
    return FileResponse(demo, media_type="message/rfc822", filename="Custom_Demo_Email.eml")
@app.get("/api/cases")
def cases(): return list(SAMPLES.values())
@app.get("/api/cases/{case_id}")
def case(case_id): return SAMPLES.get(case_id, {"error":"Case not found"})
@app.post("/api/analyze")
def analyze(req: AnalyzeRequest): return analyze_email(req.raw,live_enrichment=req.live_enrichment)
@app.post("/api/upload")
async def upload(file: UploadFile=File(...), live_enrichment: bool=False):
    raw=(await file.read()).decode(errors="ignore"); return analyze_email(raw,file.filename,live_enrichment)
@app.post("/api/enrich-upload")
def enrich_upload(c: dict):
    return enrich_case(c)

@app.post("/api/enrich")
def enrich(req: EnrichRequest, case_id: str):
    allcases={**SAMPLES}
    if case_id not in allcases: return {"error":"Only preloaded cases can be enriched from this endpoint."}
    return enrich_case(allcases[case_id]) if req.live else allcases[case_id]
@app.get("/api/ledger")
def ledger():
    try: return json.loads(LEDGER.read_text()) if LEDGER.exists() else []
    except Exception: return []
@app.get("/api/stats")
def stats():
    cs=list(SAMPLES.values()); return {"total":len(cs),"open":1,"high":2,"medium":1,"iocs":sum(len(x["iocs"]["ips"])+len(x["iocs"]["domains"])+len(x["iocs"]["urls"])+len(x["iocs"]["attachments"]) for x in cs)}
