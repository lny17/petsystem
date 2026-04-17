@extends('layouts.app')
@section('topbar-title','Appointments')

@push('styles')
<style>
    .appointments-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        background:
            radial-gradient(circle at top left, rgba(90, 128, 87, 0.16), transparent 34%),
            radial-gradient(circle at bottom right, rgba(184, 98, 60, 0.14), transparent 28%),
            linear-gradient(135deg, rgba(30, 42, 27, 0.98), rgba(20, 26, 19, 0.95));
        border: 1px solid var(--line);
        border-radius: 28px;
        box-shadow: var(--shadow-md);
    }

    .appointments-hero::before {
        content: '';
        position: absolute;
        inset: auto -60px -60px auto;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(143, 189, 139, 0.06);
    }

    .appointments-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(90, 128, 87, 0.18);
        border: 1px solid rgba(90, 128, 87, 0.35);
        color: var(--sage-d);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .appointments-title {
        font-family: 'Bitter', serif;
        font-size: clamp(30px, 4vw, 42px);
        line-height: 1.1;
        margin-bottom: 10px;
        color: var(--ink);
    }

    .appointments-title em {
        font-style: italic;
        color: var(--sage-d);
    }

    .appointments-desc {
        max-width: 620px;
        margin-bottom: 0;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.75;
    }

    .appointments-stat {
        min-width: 170px;
        padding: 18px 20px;
        border-radius: 20px;
        background: rgba(35, 46, 32, 0.92);
        border: 1px solid var(--line);
        text-align: center;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.22);
    }

    .appointments-stat-number {
        font-family: 'Bitter', serif;
        font-size: 32px;
        line-height: 1;
        color: var(--ink);
        margin-bottom: 6px;
    }

    .appointments-stat-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--muted);
    }

    .appointments-table-card {
        background: linear-gradient(180deg, rgba(30, 42, 27, 0.98) 0%, rgba(28, 36, 25, 0.92) 100%);
        border: 1px solid var(--line);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .appointments-table-card .table-custom thead th {
        background: linear-gradient(180deg, rgba(26, 48, 24, 0.96), rgba(20, 31, 13, 0.92));
        color: var(--sage-d);
    }

    .appointments-table-card .table-custom tbody tr:hover {
        background: linear-gradient(90deg, rgba(90, 128, 87, 0.14), rgba(184, 98, 60, 0.08));
    }

    .service-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: var(--warm);
        border: 1px solid var(--line);
        color: var(--ink);
        font-size: 12px;
        font-weight: 700;
    }

    .pet-name {
        font-weight: 700;
        font-size: 14px;
        color: var(--ink);
    }

    .pet-owner {
        font-size: 12px;
        color: var(--muted);
    }

    .appointment-id {
        font-weight: 700;
        color: var(--sage-d);
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .appointments-hero {
            padding: 22px;
        }

        .appointments-stat {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="appointments-hero d-flex flex-wrap justify-content-between align-items-start gap-4 mb-4 fade-up">
    <div>
        <div class="appointments-eyebrow"><i class="bi bi-calendar-heart"></i> Booking Desk</div>
        <h1 class="appointments-title">Appointments with <em>PawCare warmth</em></h1>
        <p class="appointments-desc">Manage grooming sessions and track service status with the same calm, earthy palette used on the welcome page.</p>
    </div>
    <div class="d-flex flex-column flex-sm-row gap-3 align-items-stretch">
        <div class="appointments-stat">
            <div class="appointments-stat-number">{{ $appointments->total() }}</div>
            <div class="appointments-stat-label">Total Bookings</div>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn-primary-custom align-self-center align-self-sm-stretch justify-content-center px-4">
            <i class="bi bi-plus-lg"></i> Book Appointment
        </a>
    </div>
</div>

@if($appointments->isEmpty())
    <div class="card fade-up fade-up-1 appointments-table-card">
        <div class="card-body-custom">
            <div class="empty-state">
                <div class="empty-icon">📅</div>
                <div class="empty-title">No appointments yet</div>
                <div class="empty-desc">Create your first grooming booking to get started.</div>
                <a href="{{ route('appointments.create') }}" class="btn-primary-custom">Book First Appointment</a>
            </div>
        </div>
    </div>
@else
    <div class="card fade-up fade-up-1">
        <div class="table-wrap">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pet & Owner</th>
                        <th>Service</th>
                        <th>Schedule</th>
                        <th>Staff</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $apt)
                        <tr>
                            <td><span class="appointment-id">#{{ $apt->id }}</span></td>
                            <td>
                                <div class="pet-name">{{ $apt->pet->name }}</div>
                                <div class="pet-owner">{{ $apt->user->name ?? auth()->user()->name }}</div>
                            </td>
                            <td>
                                <span class="service-pill">
                                    {{ $apt->service_type === 'grooming' ? '✂️' : ($apt->service_type === 'bath' ? '🛁' : '💇') }}
                                    {{ ucfirst($apt->service_type) }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight:600;font-size:13px;">{{ $apt->appointment_date->format('M d, Y') }}</div>
                                <div style="font-size:12px;color:var(--muted);">{{ $apt->formatted_appointment_time }}</div>
                            </td>
                            <td style="font-size:13px;color:var(--muted);">
                                {{ $apt->staff->name ?? '—' }}
                            </td>
                            <td><span class="badge-custom badge-{{ $apt->status }}">{{ ucfirst($apt->status) }}</span></td>
                            <td>
                                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                    <a href="{{ route('appointments.show',$apt) }}" class="btn-secondary-custom btn-sm-custom">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('appointments.edit',$apt) }}" class="btn-secondary-custom btn-sm-custom">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                                        <button class="btn-secondary-custom btn-sm-custom" onclick="updateStatus({{ $apt->id }},'confirmed')" title="Confirm">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                        <button class="btn-secondary-custom btn-sm-custom" onclick="updateStatus({{ $apt->id }},'completed')" title="Complete">
                                            <i class="bi bi-check-all"></i>
                                        </button>
                                    @endif
                                    <form action="{{ route('appointments.destroy',$apt) }}" method="POST" style="display:inline;" onsubmit="return confirm('Cancel this appointment?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-danger-custom btn-sm-custom"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center fade-up fade-up-2">
        {{ $appointments->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection

@push('scripts')
<script>
function updateStatus(id,status){
    fetch(`/appointments/${id}/status`,{
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
        body:JSON.stringify({status})
    }).then(r=>r.json()).then(d=>{ if(d.success) window.location.reload(); });
}
</script>
@endpush
