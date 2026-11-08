<?php
$pageTitle = "1930 Financial Cyber Fraud Helpline Guide | RAKSHA";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/raksha">RAKSHA</a></li>
                <li class="breadcrumb-item active">1930 Helpline Guide</li>
            </ol>
        </nav>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-9">
                <div class="cgs-card p-4 p-md-5 mb-4">
                    <div class="text-center mb-4 pb-3 border-bottom">
                        <span class="badge bg-danger px-3 py-2 fs-6 mb-2"><i class="bi bi-telephone-fill me-1"></i> Helpline 1930 Protocol</span>
                        <h2 class="fw-bold mb-1">Citizen Financial Cyber Fraud Reporting System (CFCFRMS)</h2>
                        <p class="text-muted small">Indian Cyber Crime Coordination Centre (I4C) • Ministry of Home Affairs</p>
                    </div>

                    <div class="p-3 rounded-3 mb-4 border-start border-4 border-danger" style="background-color: var(--cgs-bg);">
                        <h5 class="fw-bold text-danger mb-2">What is the "Golden Hour" in Financial Cyber Fraud?</h5>
                        <p class="small text-muted mb-0">
                            When money is debited fraudulently, fraudsters immediately attempt to route funds across multiple mule accounts, wallet gateways, and ATM withdrawals. If you report the fraud within the <strong>first 2 to 3 hours (the Golden Hour)</strong>, the 1930 system communicates in real-time with nodal bank officers to block and freeze the funds in transit before cash-out.
                        </p>
                    </div>

                    <h5 class="fw-bold mb-3"><i class="bi bi-1-circle-fill text-primary me-2"></i> What Happens When You Dial 1930?</h5>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <strong>1. Police Call Center Attendant Logs Your Details</strong>
                        <p class="small text-muted mb-0">The police operator notes your name, mobile number, bank name, account number, date/time of incident, and the 12-digit UTR/transaction reference ID.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <strong>2. Real-Time Ticket Dispatched via CFCFRMS</strong>
                        <p class="small text-muted mb-0">A ticket is automatically pushed into the CFCFRMS dashboard of the concerned Victim Bank and Beneficiary Bank/Wallet (Paytm, PhonePe, Razorpay, etc.).</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <strong>3. Fund Hold & Freeze Triggered</strong>
                        <p class="small text-muted mb-0">If funds are still in the intermediary or beneficiary bank, the bank's fraud control unit puts a temporary lien/freeze on that amount.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <strong>4. SMS with Acknowledgement Number Received</strong>
                        <p class="small text-muted mb-0">You receive an SMS acknowledging your complaint and instructing you to complete detailed formal reporting on <code>cybercrime.gov.in</code> within 24 hours.</p>
                    </div>

                    <h5 class="fw-bold mt-4 mb-3"><i class="bi bi-journal-check text-success me-2"></i> Information You Must Keep Ready Before Calling</h5>
                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Bank Account Number & IFSC
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> 12-Digit UPI Transaction Reference (UTR)
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Suspect Phone Number or UPI Handle
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                <i class="bi bi-check-circle-fill text-success me-1"></i> Exact Timestamp of Debit SMS
                            </div>
                        </div>
                    </div>

                    <div class="text-center pt-3 border-top">
                        <a href="https://cybercrime.gov.in" target="_blank" class="btn btn-cgs-primary px-4">
                            Proceed to cybercrime.gov.in <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
