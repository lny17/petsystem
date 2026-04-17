@extends('layouts.app')
@section('topbar-title','Analytics')

@section('content')
<div class="page-header fade-up">
    <div class="page-eyebrow">Complex Queries</div>
    <h1 class="page-title-lg">Appointment Analytics</h1>
    <p class="page-desc">Monthly service performance and category-level appointment outcomes.</p>
</div>

<div class="row g-4">
    <div class="col-lg-8 fade-up fade-up-1">
        <div class="card">
            <div class="card-body-custom">
                <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:20px;">Monthly Breakdown</div>
                <div class="table-wrap">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Year</th><th>Month</th><th>Service</th>
                                <th>Total</th><th>Completed</th><th>Cancelled</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($statistics as $row)
                                <tr>
                                    <td style="font-weight:600;">{{ $row->year }}</td>
                                    <td>{{ $row->month }}</td>
                                    <td>
                                        <span style="display:inline-flex;align-items:center;gap:5px;background:var(--stone);padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;">
                                            {{ $row->service_type === 'grooming' ? '✂️' : ($row->service_type === 'bath' ? '🛁' : '💇') }}
                                            {{ ucfirst($row->service_type) }}
                                        </span>
                                    </td>
                                    <td style="font-weight:700;">{{ $row->total_appointments }}</td>
                                    <td><span class="badge-custom badge-completed">{{ $row->completed }}</span></td>
                                    <td><span class="badge-custom badge-cancelled">{{ $row->cancelled }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:32px;">No data available yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 fade-up fade-up-2">
        <div class="card h-100">
            <div class="card-body-custom">
                <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:20px;">Service Breakdown</div>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    @forelse($serviceBreakdown as $svc)
                        @php $pct = $svc->total ? round(($svc->completed/$svc->total)*100) : 0; @endphp
                        <div style="padding:16px;background:var(--stone);border-radius:var(--radius-md);">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                                <div>
                                    <div style="font-weight:700;font-size:14px;color:var(--ink);">
                                        {{ $svc->service_type === 'grooming' ? '✂️' : ($svc->service_type === 'bath' ? '🛁' : '💇') }}
                                        {{ ucfirst($svc->service_type) }}
                                    </div>
                                    <div style="font-size:12px;color:var(--muted);">{{ $svc->completed }} completed</div>
                                </div>
                                <div style="font-family:'Instrument Serif',serif;font-size:22px;color:var(--ink);">{{ $svc->total }}</div>
                            </div>
                            <div style="height:6px;background:var(--warm);border-radius:999px;overflow:hidden;">
                                <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,var(--sage-l),var(--sage-d));border-radius:999px;"></div>
                            </div>
                            <div style="font-size:11px;color:var(--muted);margin-top:4px;">{{ $pct }}% completion rate</div>
                        </div>
                    @empty
                        <div style="text-align:center;color:var(--muted);font-size:14px;padding:20px;">No service data yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
