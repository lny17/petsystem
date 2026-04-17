@extends('layouts.app')
@section('topbar-title', $pet->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">Pet Profile</div>
        <h1 class="page-title-lg">{{ $pet->name }}</h1>
        <p class="page-desc">Full grooming profile, history notes, and photo.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('pets.edit',$pet) }}" class="btn-primary-custom"><i class="bi bi-pencil"></i> Edit</a>
        <a href="{{ route('pets.index') }}" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4 fade-up fade-up-1">
        <div class="card">
            <div style="height:280px;overflow:hidden;border-radius:var(--radius-lg) var(--radius-lg) 0 0;background:linear-gradient(135deg,var(--sage-l),var(--warm));">
                @if($pet->image)
                    <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:80px;">
                        {{ $pet->type==='cat'?'🐱':($pet->type==='bird'?'🐦':($pet->type==='other'?'🐾':'🐶')) }}
                    </div>
                @endif
            </div>
            <div style="padding:20px;">
                <div style="font-family:'Instrument Serif',serif;font-size:22px;color:var(--ink);margin-bottom:4px;">{{ $pet->name }}</div>
                <div style="font-size:13px;color:var(--muted);">Registered {{ $pet->created_at->format('M Y') }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-3 mb-3">
            @foreach(['Type'=>ucfirst($pet->type),'Breed'=>$pet->breed,'Age'=>$pet->age.' yr'.($pet->age!=1?'s':''),'Owner'=>$pet->user->name??auth()->user()->name] as $label=>$val)
                <div class="col-sm-6 fade-up fade-up-{{ $loop->iteration }}">
                    <div class="stat-card sage">
                        <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">{{ $label }}</div>
                        <div style="font-family:'Instrument Serif',serif;font-size:22px;color:var(--ink);">{{ $val }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card fade-up fade-up-3">
            <div class="card-body-custom">
                <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:14px;">Medical Conditions</div>
                <p style="font-size:14px;color:{{ $pet->medical_conditions ? 'var(--ink)' : 'var(--muted)' }};line-height:1.7;margin:0;">
                    {{ $pet->medical_conditions ?: 'No medical conditions recorded.' }}
                </p>
            </div>
        </div>

        <div class="card mt-3 fade-up fade-up-4">
            <div class="card-body-custom">
                <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:14px;">Recent Appointments</div>
                @php $recentApts = $pet->appointments()->with('staff')->latest()->take(3)->get(); @endphp
                @if($recentApts->isEmpty())
                    <p style="font-size:14px;color:var(--muted);">No appointments booked for {{ $pet->name }} yet.</p>
                @else
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($recentApts as $apt)
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:var(--stone);border-radius:var(--radius-sm);">
                                <div>
                                    <div style="font-weight:600;font-size:13px;">{{ ucfirst($apt->service_type) }}</div>
                                    <div style="font-size:12px;color:var(--muted);">{{ $apt->appointment_date->format('M d, Y') }}</div>
                                </div>
                                <span class="badge-custom badge-{{ $apt->status }}">{{ ucfirst($apt->status) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div style="margin-top:14px;">
                    <a href="{{ route('appointments.create') }}?pet={{ $pet->id }}" class="btn-primary-custom btn-sm-custom">
                        <i class="bi bi-plus-lg"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
