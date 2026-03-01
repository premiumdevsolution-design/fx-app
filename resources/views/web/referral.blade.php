@extends('web.layout')
@section('title','Invite')
@section('content')
    <div class="badge">Invite</div>
    <div class="hero" style="margin-top:10px;">
        <h1>Invite</h1>
        <p>Invite those who are suitable for FX Academy training, and get a secret gift.</p>
    </div>
    <div class="card" style="margin-top:16px;">
        <div>Active invitations: <strong>0/10</strong></div>
        <div style="display:flex;gap:8px;margin-top:10px;">
            <input style="flex:1" value="{{ $link }}" readonly>
            <button class="btn" onclick="navigator.clipboard.writeText('{{ $link }}')">Copy</button>
        </div>
        <div style="margin-top:10px;">
            <a class="btn" href="{{ $link }}">Share link</a>
        </div>
    </div>
@endsection
