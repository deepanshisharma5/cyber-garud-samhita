"""
ThreatTrace Forensic Hashing & Metadata Extraction Module
"""
import hashlib
import os
import mimetypes
from datetime import datetime

class ForensicHasher:
    @staticmethod
    def calculate_hashes(file_bytes: bytes) -> dict:
        sha256 = hashlib.sha256(file_bytes).hexdigest()
        sha1 = hashlib.sha1(file_bytes).hexdigest()
        md5 = hashlib.md5(file_bytes).hexdigest()
        return {
            "sha256": sha256,
            "sha1": sha1,
            "md5": md5,
            "size_bytes": len(file_bytes),
            "timestamp_utc": datetime.utcnow().isoformat() + "Z"
        }

    @staticmethod
    def inspect_metadata(filename: str, file_bytes: bytes) -> dict:
        mime, _ = mimetypes.guess_type(filename)
        return {
            "filename": filename,
            "size_bytes": len(file_bytes),
            "detected_mime": mime or "application/octet-stream",
            "is_executable": filename.lower().endswith(('.exe', '.bat', '.scr', '.vbs', '.apk', '.dll', '.msi')),
            "hashes": ForensicHasher.calculate_hashes(file_bytes)
        }
