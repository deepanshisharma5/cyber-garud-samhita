"""
ThreatTrace Service - FastAPI Standalone Microservice
Cyber Garud Samhita Threat Intelligence & Forensic Analysis Engine
"""
import sys
import os
from typing import Optional
from fastapi import FastAPI, UploadFile, File, Form, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel

# Ensure local imports work
sys.path.insert(0, os.path.dirname(__file__))

from parsers.email_parser import EmailParser
from analysis.threat_analyzer import ThreatAnalyzer
from forensics.hasher import ForensicHasher

app = FastAPI(
    title="ThreatTrace Forensic & Threat Intelligence Engine",
    description="Specialized Email Dissection, IOC Extraction & Cryptographic Integrity Microservice for Cyber Garud Samhita",
    version="1.0.0"
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

class UrlRequest(BaseModel):
    url: str

class IpRequest(BaseModel):
    ip_address: str

class TextAnalysisRequest(BaseModel):
    content: str
    subject: Optional[str] = ""

@app.get("/health")
def health_check():
    return {
        "status": "healthy",
        "service": "ThreatTrace Engine",
        "version": "1.0.0",
        "capabilities": [
            "rfc822_eml_dissection",
            "spf_dkim_dmarc_analysis",
            "ioc_extraction",
            "risk_scoring",
            "sha256_cryptographic_verification"
        ]
    }

@app.post("/internal/v1/email/analyse")
async def analyze_email_upload(file: UploadFile = File(...)):
    if not file.filename.lower().endswith(('.eml', '.msg', '.txt')):
        raise HTTPException(status_code=400, detail="Only .eml, .msg, or text-format email files are supported.")
    
    file_bytes = await file.read()
    if len(file_bytes) > 25 * 1024 * 1024:
        raise HTTPException(status_code=413, detail="File size exceeds maximum 25MB limit.")

    # 1. Forensic Hash of the file
    hashes = ForensicHasher.calculate_hashes(file_bytes)

    # 2. Parse RFC 822 Email
    parsed = EmailParser.parse_eml_bytes(file_bytes)

    # 3. Analyze Threats & IOCs
    analysis = ThreatAnalyzer.analyze_email(parsed)

    return {
        "success": True,
        "engine": "ThreatTrace-v1.0",
        "file_info": {
            "filename": file.filename,
            "hashes": hashes
        },
        "parsed_headers": parsed.get("metadata", {}),
        "authentication": parsed.get("authentication", {}),
        "route_hops": parsed.get("route_hops", []),
        "analysis": analysis
    }

@app.post("/internal/v1/email/analyse-raw")
def analyze_raw_email(req: TextAnalysisRequest):
    raw_bytes = req.content.encode('utf-8', errors='ignore')
    hashes = ForensicHasher.calculate_hashes(raw_bytes)
    parsed = EmailParser.parse_eml_bytes(raw_bytes)
    if req.subject and not parsed["metadata"]["subject"]:
        parsed["metadata"]["subject"] = req.subject
    analysis = ThreatAnalyzer.analyze_email(parsed)
    return {
        "success": True,
        "engine": "ThreatTrace-v1.0",
        "file_info": {
            "filename": "raw_message_text.eml",
            "hashes": hashes
        },
        "parsed_headers": parsed.get("metadata", {}),
        "authentication": parsed.get("authentication", {}),
        "route_hops": parsed.get("route_hops", []),
        "analysis": analysis
    }

@app.post("/internal/v1/url/analyse")
def analyze_url_endpoint(req: UrlRequest):
    return {
        "success": True,
        "engine": "ThreatTrace-v1.0",
        "data": ThreatAnalyzer.analyze_url(req.url)
    }

@app.post("/internal/v1/ip/analyse")
def analyze_ip_endpoint(req: IpRequest):
    return {
        "success": True,
        "engine": "ThreatTrace-v1.0",
        "data": ThreatAnalyzer.analyze_ip(req.ip_address)
    }

@app.post("/internal/v1/file/hash")
async def compute_hash(file: UploadFile = File(...)):
    file_bytes = await file.read()
    return {
        "success": True,
        "data": ForensicHasher.inspect_metadata(file.filename, file_bytes)
    }

if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main:app", host="127.0.0.1", port=8001, reload=False)
