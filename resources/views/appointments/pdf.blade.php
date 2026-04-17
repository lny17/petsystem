<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Appointment #{{ $appointment->id }}</title>
<style>
    body { font-family: DejaVu Sans, sans-serif; color: #2c2418; font-size: 13px; margin: 0; padding: 0; }
    .page { padding: 40px; }
    .header { border-bottom: 2px solid #8faa8c; padding-bottom: 24px; margin-bottom: 28px; display: flex; justify-content: space-between; align-items: flex-start; }
    .brand { font-size: 26px; font-weight: 700; color: #4a6647; margin-bottom: 4px; }
    .brand-sub { font-size: 11px; color: #7a6e61; text-transform: uppercase; letter-spacing: .08em; }
    .apt-id { font-size: 13px; color: #7a6e61; text-align: right; }
    .apt-id strong { display: block; font-size: 22px; color: #2c2418; }
    .section-title { font-size: 10px; font-weight: 700; letter-spacing: .10em; text-transform: uppercase; color: #8faa8c; margin-bottom: 12px; }
    .grid { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
    .grid td { padding: 10px 14px; border-bottom: 1px solid #f0ebe2; font-size: 13px; }
    .grid .label { width: 35%; background: #f0ebe2; font-weight: 600; color: #4a6647; border-radius: 0; }
    .grid tr:last-child td { border-bottom: none; }
    .status-pill { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .status-pending  { background: #fef3c7; color: #7c5e08; }
    .status-confirmed{ background: #d1fae5; color: #065f46; }
    .status-completed{ background: #dbeafe; color: #1e3a8a; }
    .status-cancelled{ background: #fee2e2; color: #7f1d1d; }
    .qr-section { text-align: center; margin-top: 28px; padding-top: 24px; border-top: 1px solid #e8dfd0; }
    .qr-label { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #8faa8c; margin-bottom: 12px; }
    .footer { margin-top: 40px; padding-top: 16px; border-top: 1px solid #e8dfd0; font-size: 11px; color: #7a6e61; text-align: center; }
    .two-col { display: flex; gap: 24px; margin-bottom: 28px; }
    .col-half { flex: 1; }
    .info-box { background: #f0ebe2; border-radius: 10px; padding: 16px; }
    .info-box .val { font-size: 20px; font-weight: 700; color: #2c2418; margin-top: 4px; }
</style>
</head>
<body>
<div class="page">
    <!-- Header -->
    <div class="header">
        <div>
            <div class="brand">🐾 PawCare</div>
            <div class="brand-sub">Pet Grooming Appointment System</div>
        </div>
        <div class="apt-id">
            Appointment Record<br>
            <strong>#{{ $appointment->id }}</strong>
            Generated {{ now()->format('M d, Y') }}
        </div>
    </div>

    <!-- Quick stats -->
    <div class="two-col">
        <div class="col-half">
            <div class="info-box">
                <div style="font-size:10px;font-weight:700;color:#8faa8c;text-transform:uppercase;letter-spacing:.08em;">Service</div>
                <div class="val">{{ ucfirst($appointment->service_type) }}</div>
            </div>
        </div>
        <div class="col-half">
            <div class="info-box">
                <div style="font-size:10px;font-weight:700;color:#8faa8c;text-transform:uppercase;letter-spacing:.08em;">Status</div>
                <div style="margin-top:8px;"><span class="status-pill status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></div>
            </div>
        </div>
        <div class="col-half">
            <div class="info-box">
                <div style="font-size:10px;font-weight:700;color:#8faa8c;text-transform:uppercase;letter-spacing:.08em;">Date</div>
                <div class="val">{{ $appointment->appointment_date->format('M d, Y') }}</div>
            </div>
        </div>
        <div class="col-half">
            <div class="info-box">
                <div style="font-size:10px;font-weight:700;color:#8faa8c;text-transform:uppercase;letter-spacing:.08em;">Time</div>
                <div class="val">{{ $appointment->formatted_appointment_time }}</div>
            </div>
        </div>
    </div>

    <!-- Appointment details -->
    <div class="section-title">Appointment Details</div>
    <table class="grid">
        <tr><td class="label">Pet Name</td><td>{{ $appointment->pet->name }}</td></tr>
        <tr><td class="label">Pet Type / Breed</td><td>{{ ucfirst($appointment->pet->type) }} — {{ $appointment->pet->breed }}</td></tr>
        <tr><td class="label">Owner</td><td>{{ $appointment->user->name }}</td></tr>
        <tr><td class="label">Assigned Staff</td><td>{{ $appointment->staff->name ?? 'Not assigned' }}</td></tr>
        <tr><td class="label">Special Instructions</td><td>{{ $appointment->special_instructions ?: 'None' }}</td></tr>
    </table>

    <!-- QR Code -->
    @if($appointment->qr_code)
        <div class="qr-section">
            <div class="qr-label">Appointment QR Code — Scan to Verify</div>
            <img src="data:image/svg+xml;base64,{{ $appointment->qr_code }}" style="width:180px;height:180px;" alt="QR Code">
        </div>
    @endif

    <div class="footer">PawCare Pet Grooming System · This document is auto-generated and valid without signature.</div>
</div>
</body>
</html>
