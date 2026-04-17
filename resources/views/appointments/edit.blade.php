@extends('layouts.app')
@section('topbar-title','Edit Appointment')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">Edit Booking</div>
        <h1 class="page-title-lg">Appointment #{{ $appointment->id }}</h1>
        <p class="page-desc">Update service details, time slot, or booking status.</p>
    </div>
    <a href="{{ route('appointments.show',$appointment) }}" class="btn-secondary-custom">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<form action="{{ route('appointments.update',$appointment) }}" method="POST">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8 fade-up fade-up-1">
            <div class="card">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:20px;">Booking Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Pet *</label>
                            <select name="pet_id" class="form-control-custom" required>
                                @foreach($pets as $pet)
                                    <option value="{{ $pet->id }}" @selected(old('pet_id',$appointment->pet_id)==$pet->id)>
                                        {{ $pet->name }} ({{ ucfirst($pet->type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Service Type *</label>
                            <select name="service_type" class="form-control-custom" required>
                                <option value="grooming" @selected(old('service_type',$appointment->service_type)==='grooming')>✂️ Grooming</option>
                                <option value="bath"     @selected(old('service_type',$appointment->service_type)==='bath')>🛁 Bath</option>
                                <option value="haircut"  @selected(old('service_type',$appointment->service_type)==='haircut')>💇 Haircut</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Date *</label>
                            <input type="date" name="appointment_date" class="form-control-custom" value="{{ old('appointment_date', optional($appointment->appointment_date)->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Time *</label>
                            <input type="time" name="appointment_time" class="form-control-custom" value="{{ old('appointment_time',$appointment->appointment_time) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Assigned Staff</label>
                            <select name="staff_id" class="form-control-custom">
                                <option value="">No staff assigned</option>
                                @foreach($staff as $s)
                                    <option value="{{ $s->id }}" @selected(old('staff_id',$appointment->staff_id)==$s->id)>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Status *</label>
                            <select name="status" class="form-control-custom" required>
                                @foreach(['pending','confirmed','completed','cancelled'] as $st)
                                    <option value="{{ $st }}" @selected(old('status',$appointment->status)===$st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Special Instructions</label>
                            <textarea name="special_instructions" class="form-control-custom" rows="4">{{ old('special_instructions',$appointment->special_instructions) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 fade-up fade-up-2">
            <div class="card">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:16px;">Status Guide</div>
                    @foreach(['pending'=>'Awaiting confirmation from staff.','confirmed'=>'Scheduled and ready to proceed.','completed'=>'Service has been finished.','cancelled'=>'Booking has been closed.'] as $st => $desc)
                        <div style="margin-bottom:12px;">
                            <span class="badge-custom badge-{{ $st }}">{{ ucfirst($st) }}</span>
                            <div style="font-size:12px;color:var(--muted);margin-top:4px;margin-left:2px;">{{ $desc }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;margin-top:20px;" class="fade-up fade-up-3">
        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Save Changes</button>
        <a href="{{ route('appointments.show',$appointment) }}" class="btn-secondary-custom">Cancel</a>
    </div>
</form>
@endsection
