"""
ThreatTrace Email Parser & RFC 822 Dissector
"""
import re
import email
from email import policy
from email.parser import BytesParser
from typing import Dict, Any, List

class EmailParser:
    URL_REGEX = re.compile(
        r'https?://(?:(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}|\d{1,3}(?:\.\d{1,3}){3})(?::\d+)?(?:/[^\s<>"\'{}|\\^`\[\]]*)?',
        re.IGNORECASE
    )
    IP_REGEX = re.compile(r'\b(?:[0-9]{1,3}\.){3}[0-9]{1,3}\b')

    @classmethod
    def parse_eml_bytes(cls, eml_bytes: bytes) -> Dict[str, Any]:
        msg = BytesParser(policy=policy.default).parsebytes(eml_bytes)
        
        headers = {}
        for k in msg.keys():
            headers[k] = msg.get(k, '')

        # Basic fields
        sender = msg.get('From', '')
        to_addr = msg.get('To', '')
        reply_to = msg.get('Reply-To', '')
        subject = msg.get('Subject', '(No Subject)')
        date_str = msg.get('Date', '')
        message_id = msg.get('Message-ID', '')
        return_path = msg.get('Return-Path', '')

        # Received Chain (Delivery Route Reconstruction)
        received_headers = msg.get_all('Received', [])
        route_hops: List[Dict[str, Any]] = []
        hop_idx = 1
        for r in received_headers:
            raw_hop = str(r).replace('\n', ' ').strip()
            # extract ips in hop
            found_ips = cls.IP_REGEX.findall(raw_hop)
            clean_ips = [ip for ip in found_ips if not ip.startswith(('127.', '10.', '192.168.'))]
            route_hops.append({
                "hop_number": hop_idx,
                "raw_hop": raw_hop,
                "extracted_ips": clean_ips,
                "relay_ip": clean_ips[0] if clean_ips else None
            })
            hop_idx += 1

        # Body extraction
        body_text = ""
        body_html = ""
        attachments = []

        if msg.is_multipart():
            for part in msg.walk():
                content_type = part.get_content_type()
                content_disposition = str(part.get_content_disposition() or '')
                filename = part.get_filename()

                if "attachment" in content_disposition or filename:
                    payload = part.get_payload(decode=True) or b""
                    attachments.append({
                        "filename": filename or "unknown_attachment",
                        "content_type": content_type,
                        "size_bytes": len(payload)
                    })
                elif content_type == "text/plain":
                    try:
                        body_text += part.get_content()
                    except Exception:
                        pass
                elif content_type == "text/html":
                    try:
                        body_html += part.get_content()
                    except Exception:
                        pass
        else:
            try:
                body_text = msg.get_content()
            except Exception:
                body_text = str(msg.get_payload() or '')

        combined_content = f"{subject}\n{body_text}\n{body_html}"

        # Extract URLs
        extracted_urls = list(set(cls.URL_REGEX.findall(combined_content)))
        
        # Extract IPs from content and headers
        extracted_ips = list(set(cls.IP_REGEX.findall(combined_content)))

        # Email Authentication evaluation
        auth_results = msg.get('Authentication-Results', '')
        received_spf = msg.get('Received-SPF', '')
        dkim_signature = msg.get('DKIM-Signature', '')

        spf_status = "none"
        if "pass" in received_spf.lower() or "spf=pass" in auth_results.lower():
            spf_status = "pass"
        elif "fail" in received_spf.lower() or "spf=fail" in auth_results.lower():
            spf_status = "fail"
        elif "softfail" in received_spf.lower():
            spf_status = "softfail"

        dkim_status = "none"
        if "dkim=pass" in auth_results.lower():
            dkim_status = "pass"
        elif dkim_signature:
            dkim_status = "present_unverified"
        if "dkim=fail" in auth_results.lower():
            dkim_status = "fail"

        dmarc_status = "none"
        if "dmarc=pass" in auth_results.lower():
            dmarc_status = "pass"
        elif "dmarc=fail" in auth_results.lower():
            dmarc_status = "fail"

        return {
            "metadata": {
                "sender": sender,
                "recipient": to_addr,
                "reply_to": reply_to,
                "subject": subject,
                "date": date_str,
                "message_id": message_id,
                "return_path": return_path
            },
            "authentication": {
                "spf": spf_status,
                "dkim": dkim_status,
                "dmarc": dmarc_status,
                "raw_auth_results": auth_results or received_spf or "No Authentication-Results header"
            },
            "route_hops": route_hops,
            "extracted_urls": extracted_urls,
            "extracted_ips": extracted_ips,
            "attachments": attachments,
            "body_snippet": body_text[:400] if body_text else (body_html[:400] if body_html else "")
        }
