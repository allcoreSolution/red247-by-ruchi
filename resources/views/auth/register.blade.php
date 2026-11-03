@extends('layouts.app')

@section('title', 'Register - red247.online')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, #09192f 0%, #153965 100%);">
                    <div class="d-inline-flex p-3 rounded-circle bg-white bg-opacity-10 mb-2">
                        <i class="fa-solid fa-user-plus text-info fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Create Account</h4>
                    <p class="text-white-50 small mb-0">Join red247.online & start playing online</p>
                </div>

                <div class="card-body p-4 bg-white">
                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nameInput" class="form-label fw-bold small text-muted">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-id-card"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 py-2 @error('name') is-invalid @enderror" id="nameInput" name="name" value="{{ old('name') }}" placeholder="Your name" required autofocus>
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phoneInput" class="form-label fw-bold small text-muted">10-Digit Mobile Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-phone"></i></span>
                                <input type="tel" class="form-control bg-light border-start-0 py-2 @error('phone') is-invalid @enderror" id="phoneInput" name="phone" value="{{ old('phone') }}" placeholder="9876543210" pattern="[0-9]{10}" maxlength="10" required>
                            </div>
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="passInput" class="form-label fw-bold small text-muted">Password (min 6 characters)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-key"></i></span>
                                <input type="password" class="form-control bg-light border-start-0 py-2 @error('password') is-invalid @enderror" id="passInput" name="password" placeholder="••••••••" required>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="confirmPassInput" class="form-label fw-bold small text-muted">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-shield-halved"></i></span>
                                <input type="password" class="form-control bg-light border-start-0 py-2" id="confirmPassInput" name="password_confirmation" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="referralCodeInput" class="form-label fw-bold small text-muted d-flex justify-content-between">
                                <span><i class="fa-solid fa-gift text-warning me-1"></i> Referral Code</span>
                                <span class="text-muted fw-normal" style="font-size: 0.75rem;">(Optional)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-users text-primary"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 py-2 text-uppercase font-monospace @error('referral_code') is-invalid @enderror" id="referralCodeInput" name="referral_code" value="{{ old('referral_code', $referralCode ?? '') }}" placeholder="e.g. REF123456" maxlength="20">
                            </div>
                            @error('referral_code')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            @if(!empty($referralCode ?? ''))
                                <div class="text-success small mt-1"><i class="fa-solid fa-circle-check me-1"></i> Referral code applied from invite link!</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 rounded-pill fw-bold shadow-sm" style="background: #10b981; border: none;">
                            <i class="fa-solid fa-user-check me-2"></i> Register & Play
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top">
                        <span class="text-muted small">Already have an account?</span>
                        <a href="{{ route('login') }}" class="text-decoration-none fw-bold small text-primary ms-1">Login Here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
