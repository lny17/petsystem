@extends('layouts.app')
@section('topbar-title','Edit Pet')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 fade-up">
    <div class="page-header" style="margin-bottom:0;">
        <div class="page-eyebrow">Update Profile</div>
        <h1 class="page-title-lg">Edit {{ $pet->name }}</h1>
        <p class="page-desc">Keep profile details and medical notes accurate.</p>
    </div>
    <a href="{{ route('pets.show',$pet) }}" class="btn-secondary-custom"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form action="{{ route('pets.update',$pet) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8 fade-up fade-up-1">
            <div class="card">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:20px;">Pet Information</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-custom">Pet Name *</label>
                            <input type="text" name="name" class="form-control-custom" value="{{ old('name',$pet->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Pet Type *</label>
                            <select name="type" class="form-control-custom" required>
                                @foreach(['dog'=>'🐶 Dog','cat'=>'🐱 Cat','bird'=>'🐦 Bird','other'=>'🐾 Other'] as $val=>$label)
                                    <option value="{{ $val }}" @selected(old('type',$pet->type)===$val)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Breed *</label>
                            <input type="text" name="breed" class="form-control-custom" value="{{ old('breed',$pet->breed) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-custom">Age (years) *</label>
                            <input type="number" name="age" class="form-control-custom" value="{{ old('age',$pet->age) }}" min="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Medical Conditions</label>
                            <textarea name="medical_conditions" class="form-control-custom" rows="4">{{ old('medical_conditions',$pet->medical_conditions) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 fade-up fade-up-2">
            <div class="card h-100">
                <div class="card-body-custom">
                    <div style="font-family:'Instrument Serif',serif;font-size:18px;color:var(--ink);margin-bottom:16px;">Replace Photo</div>
                    <input type="file" name="image" id="imageInput" class="form-control-custom" accept="image/jpeg,image/png,image/jpg" style="margin-bottom:12px;">
                    <div id="imagePreview" style="width:100%;aspect-ratio:1;border-radius:var(--radius-md);overflow:hidden;border:1px solid var(--line);background:var(--stone);">
                        @if($pet->image)
                            <img src="{{ asset($pet->image) }}" alt="{{ $pet->name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--muted);font-size:40px;">🐾</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:10px;margin-top:20px;" class="fade-up fade-up-3">
        <button type="submit" class="btn-primary-custom"><i class="bi bi-check-lg"></i> Save Changes</button>
        <a href="{{ route('pets.index') }}" class="btn-secondary-custom">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('imageInput').addEventListener('change',function(){
    const file = this.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
