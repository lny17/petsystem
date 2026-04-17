@extends('layouts.auth')
@section('title','Sign in — PawCare')

@section('auth-content')
<div class="auth-card-header">
    <div class="auth-card-eyebrow">Welcome back</div>
    <div class="auth-card-title">Sign in to PawCare</div>
    <p class="auth-card-desc">Access your grooming dashboard, review today's appointments, and keep every pet visit running smoothly.</p>
</div>

@if($errors->any())
    <div class="auth-alert auth-alert-error" data-auto-dismiss="5000">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

<form action="{{ route('login.attempt') }}" method="POST">
    @csrf
    <div class="form-group">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
    </div>
    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-submit">Sign in</button>
</form>

<p class="auth-link">Don't have an account? <a href="{{ route('register') }}">Create one</a></p>
@endsection
