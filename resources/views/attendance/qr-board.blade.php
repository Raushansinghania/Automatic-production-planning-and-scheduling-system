@extends('layouts.app')
@section('title', 'Live QR Terminal')
@section('page-title', 'QR Attendance Terminal')
@section('page-subtitle', 'Dynamic QR codes refresh every 30 seconds for secure clock-in')

@section('header-actions')
    <a href="{{ route('attendance.dashboard') }}" class="btn-secondary">Back to Analytics</a>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.28em] text-slate-500">Secure attendance kiosk</p>
                <h2 class="text-2xl font-semibold text-white">Live QR session</h2>
            </div>
            <button id="refreshSession" class="btn-primary">Refresh QR</button>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_0.9fr] items-center">
            <div class="rounded-[2rem] bg-slate-900/85 p-6 border border-slate-800 shadow-xl shadow-cyan-500/10 text-center">
                <div id="qrRenderer" class="mx-auto w-full max-w-[300px] text-white">
                    {!! QrCode::size(280)->generate($session->token) !!}
                </div>
                <div class="mt-5 text-slate-400">Scan this code with the employee mobile app or webcam scanner.</div>
            </div>
            <div class="rounded-[2rem] bg-slate-900/85 p-6 border border-slate-800 shadow-xl shadow-fuchsia-500/10">
                <div class="text-sm uppercase tracking-[0.24em] text-slate-500">Session token</div>
                <div id="tokenValue" class="mt-4 break-all rounded-3xl bg-slate-950/90 p-4 text-sm text-emerald-300 font-semibold">{{ $session->token }}</div>
                <div class="mt-6 grid gap-3">
                    <div class="rounded-3xl bg-slate-950/80 p-4 border border-slate-800">
                        <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Expires in</div>
                        <div id="countdown" class="text-3xl font-semibold text-sky-300">30s</div>
                    </div>
                    <div class="rounded-3xl bg-slate-950/80 p-4 border border-slate-800">
                        <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Status</div>
                        <div class="mt-2 text-white">Active and secure</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-3xl border border-white/10 bg-slate-950/80 p-6 shadow-[0_30px_80px_rgba(15,23,42,0.35)] backdrop-blur-xl">
        <div class="text-sm uppercase tracking-[0.28em] text-slate-500 mb-4">Terminal instructions</div>
        <div class="space-y-4 text-slate-400">
            <p>1. Keep this page open in your factory kiosk or terminal.</p>
            <p>2. The QR token regenerates automatically every 30 seconds.</p>
            <p>3. Employees scan the code with the mobile camera or desktop scanner.</p>
            <p>4. Duplicate scans are blocked and old tokens expire immediately.</p>
        </div>
        <div class="mt-6 rounded-3xl bg-slate-900/80 p-5 border border-slate-800">
            <div class="text-xs uppercase tracking-[0.24em] text-slate-500">Current QR session</div>
            <div id="sessionNotes" class="mt-3 text-slate-300">Generated at {{ now()->format('H:i:s') }} — expires in 30 seconds.</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let expiresAt = new Date('{{ $session->expires_at->toIso8601String() }}');
    const timer = document.getElementById('countdown');
    const tokenValue = document.getElementById('tokenValue');
    const qrRenderer = document.getElementById('qrRenderer');
    const sessionNotes = document.getElementById('sessionNotes');

    function updateTimer() {
        const now = new Date();
        const remaining = Math.max(0, Math.floor((expiresAt - now) / 1000));
        timer.textContent = remaining + 's';
        if (remaining <= 0) {
            refreshSession();
        }
    }

    async function refreshSession() {
        const response = await fetch('{{ route('attendance.qr-session') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        });
        if (! response.ok) {
            return;
        }
        const payload = await response.json();
        qrRenderer.innerHTML = payload.svg;
        tokenValue.textContent = payload.token;
        expiresAt = new Date(payload.expires_at);
        sessionNotes.textContent = 'Updated at ' + new Date().toLocaleTimeString() + ' — expires in 30 seconds.';
    }

    document.getElementById('refreshSession').addEventListener('click', refreshSession);
    setInterval(updateTimer, 1000);
</script>
@endpush
