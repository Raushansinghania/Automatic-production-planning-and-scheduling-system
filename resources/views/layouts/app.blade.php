<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>PlanSmart — @yield('title', 'Dashboard')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body style="background-image:url('/images/bg-app.png');background-size:cover;background-position:center;background-attachment:fixed;">

  {{-- ===== SIDEBAR ===== --}}
  <aside class="sidebar">

    {{-- Brand --}}
    <div class="brand-logo">
      <div class="brand-icon">
        <svg class="w-5 h-5 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
      </div>
      <div>
        <div class="text-base font-bold text-white leading-tight">PlanSmart</div>
        <div class="text-[10px] text-teal font-semibold uppercase tracking-[0.2em] mt-0.5">Pro Suite</div>
      </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1">
      <div class="nav-section-label">Operations</div>

      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Dashboard
      </a>

      @if(auth()->user()->isManager())
      <a href="{{ route('employees.index') }}" class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11c2.21 0 4-1.79 4-4S14.21 3 12 3 8 4.79 8 7s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v3h16v-3c0-2.66-5.33-4-8-4z"/>
        </svg>
        Employees
      </a>
      <a href="{{ route('attendances.index') }}" class="nav-item {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h8v2H8V7zm0 4h8v6H8v-6z"/>
        </svg>
        Attendances
      </a>
      <a href="{{ route('tasks.index') }}" class="nav-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6M9 16h6M12 8h.01"/></svg>
        Tasks
      </a>
      @endif

      <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
        </svg>
        Production Orders
      </a>

      <a href="{{ route('attendance.scan') }}" class="nav-item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h10M7 11h10M7 15h6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
        </svg>
        Smart QR Attendance
      </a>

      <a href="{{ route('schedules.index') }}" class="nav-item {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Timeline
      </a>

      <div class="nav-section-label">Resources</div>

      <a href="{{ route('machines.index') }}" class="nav-item {{ request()->routeIs('machines.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
        </svg>
        Asset Fleet
      </a>

      <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        Products
      </a>

      <a href="{{ route('materials.index') }}" class="nav-item {{ request()->routeIs('materials.*') ? 'active' : '' }}">
        <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
        </svg>
        Inventory
      </a>
    </nav>

    {{-- User footer --}}
    <div class="sidebar-footer">
      <div class="user-card">
        <div class="flex items-center gap-3 mb-3">
          <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-slate-950 flex-shrink-0" style="background:linear-gradient(135deg,#2dd4bf,#a78bfa)">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          <div class="min-w-0 flex-1">
            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
            <div class="text-[10px] text-slate-500 uppercase tracking-wide">{{ auth()->user()->role }}</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-xs text-slate-500 hover:text-rose-400 transition-colors w-full text-left">Sign out</button>
        </form>
      </div>
    </div>

  </aside>

  {{-- ===== MAIN ===== --}}
  <main class="page-main">

    {{-- Sticky Header --}}
    <header class="page-header">
      <div>
        <div class="text-[11px] font-semibold text-teal uppercase tracking-widest mb-1">@yield('page-subtitle', 'Production Intelligence')</div>
        <h1 class="text-2xl font-bold text-white leading-tight">@yield('page-title', 'Dashboard')</h1>
      </div>
      <div class="flex items-center gap-4">
        @yield('header-actions')
        <button id="theme-toggle" type="button" class="btn-icon" aria-label="Toggle dark/light theme">
          <span id="theme-icon" class="text-lg">🌗</span>
        </button>
      </div>
    </header>

    {{-- Flash --}}
    @if(session('success'))
    <div class="mx-8 mt-6 px-5 py-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium flex items-center gap-3">
      <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
      {{ session('success') }}
    </div>
    @endif

    {{-- Content --}}
    <div class="page-body fade-up">
      @yield('content')
    </div>

  </main>

  @stack('scripts')
</body>
</html>
