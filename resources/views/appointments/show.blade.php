@extends('layouts.app')
@section('topbar-title','Appointment #' . $appointment->id)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">Appointment Record</div>
        <h1 class="page-title-lg">Booking #{{ $appointment->id }}</h1>
        <p class="page-desc">Full details, service status, and printable booking code.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('appointments.generate-pdf',$appointment) }}" class="btn-primary-custom">
            <i class="bi bi-file-earmark-pdf"></i> Download PDF
        </a>
        <a href="{{ route('appointments.edit',$appointment) }}" class="btn-secondary-custom">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('appointments.index') }}" class="btn-secondary-custom">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Info -->
    <div class="col-lg-7">
        <div class="row g-3 mb-4">
            @foreach(['Service'=>[ucfirst($appointment->service_type), 'bi-scissors'],'Status'=>[ucfirst($appointment->status),'bi-circle-fill'],'Date'=>[$appointment->appointment_date->format('M d, Y'),'bi-calendar3'],'Time'=>[$appointment->formatted_appointment_time,'bi-clock']] as $label=>$data)
                <div class="col-sm-6 fade-up fade-up-{{ $loop->iteration }}">
                    <div class="stat-card sage">
                        <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:8px;">{{ $label }}</div>
                        @if($label === 'Status')
                            <span class="badge-custom badge-{{ $appointment->status }}" style="font-size:14px;padding:6px 14px;">{{ $data[0] }}</span>
                        @else
                            <div style="font-family:'Instrument Serif',serif;font-size:24px;color:var(--ink);">{{ $data[0] }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card fade-up fade-up-3">
            <div class="card-body-custom">
                <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:18px;">Details</div>
                <div style="display:flex;flex-direction:column;gap:14px;">
                    @foreach(['Pet'=>$appointment->pet->name,'Owner'=>$appointment->user->name,'Breed'=>ucfirst($appointment->pet->type).' · '.$appointment->pet->breed,'Staff'=>$appointment->staff->name??'Not assigned','Instructions'=>$appointment->special_instructions?:'No special instructions.'] as $label=>$val)
                        <div style="display:flex;gap:12px;padding-bottom:14px;border-bottom:1px solid var(--line);" class="{{ $loop->last ? '' : '' }}">
                            <span style="font-size:13px;font-weight:600;color:var(--muted);min-width:90px;">{{ $label }}</span>
                            <span style="font-size:14px;color:var(--ink);">{{ $val }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code -->
    <div class="col-lg-5 fade-up fade-up-3">
        <div class="card h-100 text-center">
            <div class="card-body-custom d-flex flex-column align-items-center justify-content-center" style="min-height:320px;">

                <div style="font-family:'Instrument Serif',serif;font-size:22px;color:var(--ink);margin-bottom:24px;">Appointment QR Code</div>
                @if($appointment->qr_code)
                    <div style="background:white;border-radius:var(--radius-md);padding:16px;border:1px solid var(--line);display:inline-block;margin-bottom:16px;">
                        <img src="data:image/svg+xml;base64,{{ $appointment->qr_code }}" alt="QR Code" style="width:220px;height:220px;display:block;">
                    </div>
                    <p style="font-size:13px;color:var(--muted);max-width:260px;">Scan to retrieve full appointment payload and verify booking details.</p>
                @else
                    <div class="empty-icon" style="margin:0 auto 12px;">📲</div>
                    <p style="font-size:13px;color:var(--muted);">QR code not generated yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
