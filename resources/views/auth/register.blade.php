@extends('layouts.auth')
@section('title','Create Account — PawCare')

@section('auth-content')
<div class="auth-card-header">
    <div class="auth-card-eyebrow">New here?</div>
    <div class="auth-card-title">Create your account</div>
    <p class="auth-card-desc">Join PawCare and start managing grooming visits.</p>
</div>

@if($errors->any())
    <div class="auth-alert auth-alert-error" data-auto-dismiss="5000">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

<form action="{{ route('register.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label class="form-label">Full name</label>
        <input type="text" name="name" class="form-input" value="{{ old('name') }}" placeholder="Jane Doe" required autofocus>
    </div>
    <div class="form-group">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="you@example.com" required>
    </div>
    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" placeholder="At least 8 characters" required>
    </div>
    <div class="form-group">
        <label class="form-label">Confirm password</label>
        <input type="password" name="password_confirmation" class="form-input" placeholder="Repeat password" required>
    </div>
    <button type="submit" class="btn-submit">Create account</button>
</form>

<p class="auth-link">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
