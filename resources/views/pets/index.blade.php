@extends('layouts.app')
@section('topbar-title','Pets')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">Pet Records</div>
        <h1 class="page-title-lg">Pet Profiles</h1>
        <p class="page-desc">Patient information, grooming history, and uploaded photos.</p>
    </div>
    <a href="{{ route('pets.create') }}" class="btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Add Pet
    </a>
</div>

@if($pets->isEmpty())
    <div class="card fade-up fade-up-1">
        <div class="card-body-custom">
            <div class="empty-state">
                <div class="empty-icon">🐾</div>
                <div class="empty-title">No pets yet</div>
                <div class="empty-desc">Add your first pet profile to start booking appointments.</div>
                <a href="{{ route('pets.create') }}" class="btn-primary-custom">Add First Pet</a>
            </div>
        </div>
    </div>
@else
    <!-- Card grid view -->
    <div class="row g-3 mb-4 fade-up fade-up-1">
        @foreach($pets as $pet)
            <div class="col-sm-6 col-md-4 col-xl-3">
                <div class="card" style="height:100%;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div style="height:160px;overflow:hidden;border-radius:var(--radius-lg) var(--radius-lg) 0 0;background:linear-gradient(135deg,var(--sage-l),var(--warm));">
                        @if($pet->image)
                            <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:52px;">
                                {{ $pet->type==='cat'?'🐱':($pet->type==='bird'?'🐦':($pet->type==='other'?'🐾':'🐶')) }}
                            </div>
                        @endif
                    </div>
                    <div style="padding:16px;">
                        <div style="font-weight:700;font-size:16px;color:var(--ink);margin-bottom:2px;">{{ $pet->name }}</div>
                        <div style="font-size:12px;color:var(--muted);margin-bottom:10px;">{{ ucfirst($pet->type) }} · {{ $pet->breed }} · {{ $pet->age }} yr{{ $pet->age!=1?'s':'' }}</div>
                        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                            <div style="font-size:11px;color:var(--sage-d);font-weight:600;margin-bottom:10px;">👤 {{ $pet->user->name ?? 'Unknown' }}</div>
                        @endif
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="{{ route('pets.show',$pet) }}" class="btn-secondary-custom btn-sm-custom"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('pets.edit',$pet) }}" class="btn-secondary-custom btn-sm-custom"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('pets.destroy',$pet) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete {{ $pet->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger-custom btn-sm-custom"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center fade-up fade-up-2">
        {{ $pets->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
