@extends('layouts.app')

@push('styles')
<style>
    .dashboard-section-title {
        font-family: 'Bitter', serif;
        font-size: 20px;
        color: var(--ink);
    }

    .recent-appointments-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .recent-appointment-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        background: linear-gradient(135deg, rgba(41, 55, 37, 0.96), rgba(28, 36, 25, 0.94));
        border: 1px solid var(--line);
        border-radius: var(--radius-md);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .recent-appointment-card:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
        border-color: rgba(143, 189, 139, 0.28);
    }

    .recent-appointment-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(143, 189, 139, 0.28), rgba(90, 128, 87, 0.95));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .recent-appointment-name {
        font-weight: 700;
        font-size: 14px;
        color: var(--ink);
    }

    .recent-appointment-meta {
        font-size: 12px;
        color: #c8d2c5;
        line-height: 1.5;
    }
</style>
@endpush

@section('content')
<div class="page-header fade-up">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="page-eyebrow">Overview</div>
            <h1 class="page-title-lg">{{ $isManagement ? 'Operations' : 'My Dashboard' }}</h1>
            <p class="page-desc">
                {{ $isManagement ? 'Monitor bookings, service flow, and grooming operations.' : 'Track your pets and appointments in one place.' }}
            </p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn-primary-custom">
            <i class="bi bi-plus-lg"></i> New Booking
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    @php
        $icons = ['pets'=>'bi-heart','appointments'=>'bi-calendar3','pending'=>'bi-hourglass-split','completed'=>'bi-check-circle','customers'=>'bi-people','reports'=>'bi-file-earmark-text'];
        $colors = ['pets'=>'sage','appointments'=>'clay','pending'=>'warm','completed'=>'sage','customers'=>'ink','reports'=>'clay'];
    @endphp
    @foreach($stats as $key => $val)
        @php $col = count($stats) >= 5 ? 'col-sm-6 col-md-4 col-xl-2' : 'col-sm-6 col-xl-3'; @endphp
        <div class="{{ $col }} fade-up fade-up-{{ $loop->iteration }}">
            <div class="stat-card {{ $colors[$key] ?? 'sage' }}">
                <div class="stat-icon {{ $colors[$key] ?? 'sage' }}">
                    <i class="bi {{ $icons[$key] ?? 'bi-circle' }}"></i>
                </div>
                <div class="stat-value">{{ $val }}</div>
                <div class="stat-label">{{ ucwords(str_replace('_',' ',$key)) }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <!-- Recent appointments -->
    <div class="col-lg-7 fade-up fade-up-3">
        <div class="card h-100">
            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--sage-d);margin-bottom:4px;">Latest activity</div>
                        <div class="dashboard-section-title">Recent Appointments</div>
                    </div>
                    <a href="{{ route('appointments.index') }}" class="btn-secondary-custom btn-sm-custom">View all</a>
                </div>

                @if($recentAppointments->isEmpty())
                    <div class="empty-state" style="padding:30px 0;">
                        <div class="empty-icon">📅</div>
                        <div class="empty-title">No appointments yet</div>
                        <div class="empty-desc">Bookings will appear here once created.</div>
                    </div>
                @else
                    <div class="recent-appointments-list">
                        @foreach($recentAppointments as $apt)
                            <div class="recent-appointment-card">
                                <div class="recent-appointment-icon">
                                    {{ $apt->pet->type === 'cat' ? '🐱' : ($apt->pet->type === 'bird' ? '🐦' : '🐶') }}
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="recent-appointment-name">{{ $apt->pet->name }}</div>
                                    <div class="recent-appointment-meta">{{ ucfirst($apt->service_type) }} · {{ $apt->appointment_date->format('M d, Y') }} at {{ $apt->formatted_appointment_time }}</div>
                                </div>
                                <span class="badge-custom badge-{{ $apt->status }}">{{ ucfirst($apt->status) }}</span>
                                <a href="{{ route('appointments.show',$apt) }}" class="btn-icon" title="View">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Monthly performance -->
    <div class="col-lg-5 fade-up fade-up-4">
        <div class="card h-100">
            <div class="card-body-custom">
                <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--sage-d);margin-bottom:4px;">Trendline</div>
                <div class="dashboard-section-title" style="margin-bottom:24px;">Monthly Performance</div>

                @if($monthlyPerformance->isEmpty())
                    <div class="empty-state" style="padding:30px 0;">
                        <div class="empty-icon">📊</div>
                        <div class="empty-desc">Not enough data to show trends yet.</div>
                    </div>
                @else
                    <div style="display:flex;flex-direction:column;gap:18px;">
                        @foreach($monthlyPerformance as $row)
                            @php $pct = $row->total ? round(($row->completed / $row->total)*100) : 0; @endphp
                            <div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                    <span style="font-size:13px;font-weight:600;color:var(--ink);">{{ $row->period }}</span>
                                    <span style="font-size:12px;color:var(--muted);">{{ $row->completed }}/{{ $row->total }} <span style="color:var(--sage-d);font-weight:600;">{{ $pct }}%</span></span>
                                </div>
                                <div style="height:8px;background:linear-gradient(90deg, rgba(239,232,220,0.95), rgba(234,218,204,0.9));border-radius:999px;overflow:hidden;">
                                    <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg, #a8d5be, var(--sage-d));border-radius:999px;transition:width .6s ease;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick actions -->
<div class="row g-3 mt-2 fade-up fade-up-4">
    <div class="col-12">
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('appointments.create') }}" class="btn-secondary-custom">
                <i class="bi bi-plus-lg"></i> Book Appointment
            </a>
            <a href="{{ route('pets.create') }}" class="btn-secondary-custom">
                <i class="bi bi-plus-lg"></i> Add Pet
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('reports.create') }}" class="btn-secondary-custom">
                    <i class="bi bi-file-earmark-plus"></i> Generate Report
                </a>
                <a href="{{ route('appointments.statistics') }}" class="btn-secondary-custom">
                    <i class="bi bi-bar-chart-line"></i> View Analytics
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
