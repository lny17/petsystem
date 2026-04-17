@extends('layouts.app')
@section('topbar-title','Generate Report')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">PDF Generator</div>
        <h1 class="page-title-lg">Generate a Report</h1>
        <p class="page-desc">Export appointments, pet registrations, or revenue summaries as PDF.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form action="{{ route('reports.generate') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8 fade-up fade-up-1">
            <div class="card">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:20px;">Report Configuration</div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-custom">Report Type *</label>
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:4px;">
                                @foreach(['appointment'=>['📅','Appointment','Service activity in a date range'],'pet'=>['🐾','Pet','Registrations & owner distribution'],'revenue'=>['💰','Revenue','Completed services & estimated income']] as $val=>$data)
                                    <label style="cursor:pointer;">
                                        <input type="radio" name="type" value="{{ $val }}" style="display:none;" {{ old('type','appointment')===$val?'checked':'' }} onchange="toggleDates(this.value)">
                                        <div class="report-type-card {{ old('type','appointment')===$val?'selected':'' }}" data-type="{{ $val }}"
                                            style="border:2px solid {{ old('type','appointment')===$val?'var(--sage-d)':'var(--line)' }};border-radius:var(--radius-md);padding:16px;text-align:center;transition:all .18s;background:{{ old('type','appointment')===$val?'rgba(143,170,140,0.10)':'var(--stone)' }};">
                                            <div style="font-size:28px;margin-bottom:8px;">{{ $data[0] }}</div>
                                            <div style="font-weight:700;font-size:14px;color:var(--ink);margin-bottom:4px;">{{ $data[1] }}</div>
                                            <div style="font-size:11px;color:var(--muted);">{{ $data[2] }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div id="dateFields" style="{{ old('type','appointment')==='pet'?'display:none;':'display:flex;' }}gap:12px;flex-wrap:wrap;">
                            <div style="flex:1;min-width:180px;">
                                <label class="form-label-custom">Start Date</label>
                                <input type="date" name="start_date" class="form-control-custom" value="{{ old('start_date') }}">
                            </div>
                            <div style="flex:1;min-width:180px;">
                                <label class="form-label-custom">End Date</label>
                                <input type="date" name="end_date" class="form-control-custom" value="{{ old('end_date') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 fade-up fade-up-2">
            <div class="card h-100">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:16px;">What's Included</div>
                    @foreach(['Appointment'=>'Service activity, status breakdown, and pet/owner details for the chosen range.','Pet'=>'Total pets, registrations by type, owner distribution, and recent additions.','Revenue'=>'Completed services, per-service count, and estimated revenue totals.'] as $type=>$desc)
                        <div style="margin-bottom:16px;">
                            <div style="font-weight:600;font-size:13px;color:var(--ink);margin-bottom:4px;">{{ $type }}</div>
                            <div style="font-size:12px;color:var(--muted);line-height:1.6;">{{ $desc }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;margin-top:20px;" class="fade-up fade-up-3">
        <button type="submit" class="btn-primary-custom"><i class="bi bi-file-earmark-pdf"></i> Generate PDF</button>
        <a href="{{ route('reports.index') }}" class="btn-secondary-custom">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
function toggleDates(type){
    document.getElementById('dateFields').style.display = type==='pet' ? 'none' : 'flex';
    document.querySelectorAll('.report-type-card').forEach(card=>{
        const isSelected = card.dataset.type===type;
        card.style.border = isSelected ? '2px solid var(--sage-d)' : '2px solid var(--line)';
        card.style.background = isSelected ? 'rgba(143,170,140,0.10)' : 'var(--stone)';
    });
}
</script>
@endpush
