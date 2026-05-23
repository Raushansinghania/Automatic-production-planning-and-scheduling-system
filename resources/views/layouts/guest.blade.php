<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'PlanSmart') }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow-y: auto;
  background-color: #080b14;
  background-image: url('/images/bg-app.png');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
  padding: 2rem 1rem;
">

  {{-- Overlay --}}
  <div style="position:fixed;inset:0;z-index:0;
    background:
      radial-gradient(ellipse 80% 60% at 10% 0%,  rgba(45,212,191,0.12) 0%, transparent 60%),
      radial-gradient(ellipse 70% 50% at 90% 100%, rgba(167,139,250,0.12) 0%, transparent 60%),
      rgba(8,11,20,0.55);
    pointer-events:none;">
  </div>

  <div style="position:relative;z-index:1;width:100%;max-width:460px;">

    {{-- Logo --}}
    <a href="/" style="display:flex;align-items:center;gap:0.875rem;margin-bottom:2.5rem;text-decoration:none;">
      <div style="width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#2dd4bf,#0d9488);display:flex;align-items:center;justify-content:center;box-shadow:0 0 24px rgba(45,212,191,0.35);">
        <svg style="width:22px;height:22px;" fill="none" viewBox="0 0 24 24" stroke="white">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
      </div>
      <div>
        <div style="font-size:1.2rem;font-weight:800;color:#fff;line-height:1.1;letter-spacing:-0.02em;">PlanSmart</div>
        <div style="font-size:9px;font-weight:700;color:#2dd4bf;text-transform:uppercase;letter-spacing:0.25em;">Pro Suite</div>
      </div>
    </a>

    {{-- Card --}}
    <div style="
      background: rgba(14, 21, 37, 0.85);
      border: 1px solid rgba(255,255,255,0.09);
      border-radius: 1.5rem;
      padding: 2.5rem;
      backdrop-filter: blur(24px);
      -webkit-backdrop-filter: blur(24px);
      box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(45,212,191,0.05);
    ">
      {{ $slot }}
    </div>

    {{-- Footer link --}}
    <p style="text-align:center;margin-top:1.5rem;font-size:12px;color:#475569;">
      © {{ date('Y') }} PlanSmart Systems
    </p>
  </div>

</body>
</html>
