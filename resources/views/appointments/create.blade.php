@extends('layouts.app')
@section('topbar-title','Book Appointment')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">New Booking</div>
        <h1 class="page-title-lg">Book a Grooming Visit</h1>
        <p class="page-desc">Choose a pet, pick a service, and lock in a time slot.</p>
    </div>
    <a href="{{ route('appointments.index') }}" class="btn-secondary-custom">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if($pets->isEmpty())
    <div class="card fade-up fade-up-1">
        <div class="card-body-custom">
            <div class="empty-state">
                <div class="empty-icon">🐾</div>
                <div class="empty-title">No pets yet</div>
                <div class="empty-desc">You need at least one pet profile before booking.</div>
                <a href="{{ route('pets.create') }}" class="btn-primary-custom">Add a Pet First</a>
            </div>
        </div>
    </div>
@else
<form action="{{ route('appointments.store') }}" method="POST">
    @csrf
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
                                    <option value="{{ $pet->id }}" @selected(old('pet_id')==$pet->id)>
                                        {{ $pet->name }} ({{ ucfirst($pet->type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Service Type *</label>
                            <select name="service_type" class="form-control-custom" required>
                                <option value="grooming" @selected(old('service_type')==='grooming')>✂️ Grooming — ₱500</option>
                                <option value="bath"     @selected(old('service_type')==='bath')>🛁 Bath — ₱250</option>
                                <option value="haircut"  @selected(old('service_type')==='haircut')>💇 Haircut — ₱400</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Date *</label>
                            <input type="date" name="appointment_date" class="form-control-custom" value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Time *</label>
                            <input type="time" name="appointment_time" class="form-control-custom" value="{{ old('appointment_time') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Preferred Staff</label>
                            <select name="staff_id" class="form-control-custom">
                                <option value="">Any available staff</option>
                                @foreach($staff as $s)
                                    <option value="{{ $s->id }}" @selected(old('staff_id')==$s->id)>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Special Instructions</label>
                            <textarea name="special_instructions" class="form-control-custom" rows="4" placeholder="Coat type, allergies, sensitive areas...">{{ old('special_instructions') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 fade-up fade-up-2">
            <div class="card">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:16px;">Booking Tips</div>
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        @foreach(['Choose a future date','Add coat or allergy notes in instructions','Confirmation email is sent after booking'] as $tip)
                            <div style="display:flex;gap:10px;font-size:13px;color:var(--muted);">
                                <i class="bi bi-lightbulb-fill" style="color:var(--sage-d);margin-top:2px;flex-shrink:0;"></i>
                                <span>{{ $tip }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;margin-top:20px;" class="fade-up fade-up-3">
        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Confirm Booking</button>
        <a href="{{ route('appointments.index') }}" class="btn-secondary-custom">Cancel</a>
    </div>
</form>
@endif
@endsection
