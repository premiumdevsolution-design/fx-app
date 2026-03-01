@extends('web.layout')
@section('title','FX Academy')
@section('content')
    <div class="badge">FX Academy • Premium</div>
    <div class="hero" style="margin-top:10px;">
        <h1>A structured approach to Forex trading decisions</h1>
        <p>Analysis, risk management and practical execution examples</p>
        <div style="margin-top:16px;">
            <a class="btn" href="{{ route('education.index') }}">Start Learning</a>
        </div>
    </div>

    <div style="margin-top:16px;" class="card">
        <div class="pill">
            <span style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;border-radius:999px;background:#1e293b;">★</span>
            <div>
                <strong>Unified Workspace</strong>
                <div class="muted">Analytics, training, AI trade examples and progress — in one interface</div>
            </div>
        </div>
    </div>

    <h3 style="margin:18px 0 10px;">First Steps to Activate FX Academy</h3>
    <div class="step-card">
        <div class="muted">Step 1</div>
        <h4 class="step-title">Opening a Trading Account</h4>
        <div class="muted">Create a trading account with our partner broker for real market conditions</div>
    </div>
    <div class="step-card" style="margin-top:12px;">
        <div class="muted">Step 2</div>
        <h4 class="step-title">Determining Working Capital</h4>
        <div class="muted">Choose a comfortable capital amount considering risk and learning goals</div>
    </div>
    <div class="step-card" style="margin-top:12px; margin-bottom:70px;">
        <div class="muted">Step 3</div>
        <h4 class="step-title">Access to Platform and Learning Plan</h4>
        <div class="muted">Get access to all platform features and a personal learning plan with a curator</div>
    </div>
@endsection
