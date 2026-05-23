<x-guest-layout>
  <div style="margin-bottom:2rem;">
    <h2 style="font-size:1.6rem;font-weight:800;color:#fff;letter-spacing:-0.02em;margin:0 0 0.4rem;">Welcome back</h2>
    <p style="font-size:0.875rem;color:#64748b;margin:0;">Sign in to your PlanSmart account</p>
  </div>

  @if(session('status'))
  <div style="margin-bottom:1rem;padding:0.875rem 1rem;border-radius:0.75rem;background:rgba(52,211,153,0.1);border:1px solid rgba(52,211,153,0.25);color:#34d399;font-size:0.875rem;">
    {{ session('status') }}
  </div>
  @endif

  @if($errors->any())
  <div style="margin-bottom:1.25rem;padding:0.875rem 1rem;border-radius:0.75rem;background:rgba(251,113,133,0.1);border:1px solid rgba(251,113,133,0.25);color:#fb7185;font-size:0.875rem;">
    @foreach($errors->all() as $e)<p style="margin:0.125rem 0;">{{ $e }}</p>@endforeach
  </div>
  @endif

  <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:1.25rem;">
    @csrf

    <div>
      <label for="email" style="display:block;font-size:12px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.5rem;">Email Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}"
             required autofocus autocomplete="username"
             placeholder="you@company.com"
             style="width:100%;padding:0.75rem 1rem;border-radius:0.75rem;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#fff;font-size:0.9rem;outline:none;transition:border-color 0.2s;box-sizing:border-box;font-family:inherit;"
             onfocus="this.style.borderColor='rgba(45,212,191,0.5)';this.style.boxShadow='0 0 0 3px rgba(45,212,191,0.1)'"
             onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'">
    </div>

    <div>
      <label for="password" style="display:block;font-size:12px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.5rem;">Password</label>
      <input id="password" type="password" name="password"
             required autocomplete="current-password"
             placeholder="••••••••"
             style="width:100%;padding:0.75rem 1rem;border-radius:0.75rem;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#fff;font-size:0.9rem;outline:none;transition:border-color 0.2s;box-sizing:border-box;font-family:inherit;"
             onfocus="this.style.borderColor='rgba(45,212,191,0.5)';this.style.boxShadow='0 0 0 3px rgba(45,212,191,0.1)'"
             onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'">
    </div>

    <div style="display:flex;align-items:center;justify-content:space-between;">
      <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
        <input type="checkbox" name="remember" style="accent-color:#2dd4bf;width:14px;height:14px;">
        <span style="font-size:0.875rem;color:#64748b;">Remember me</span>
      </label>
      @if(Route::has('password.request'))
      <a href="{{ route('password.request') }}" style="font-size:0.875rem;color:#2dd4bf;text-decoration:none;font-weight:600;"
         onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#2dd4bf'">Forgot password?</a>
      @endif
    </div>

    <button type="submit"
            style="width:100%;padding:0.875rem;border-radius:0.875rem;border:none;cursor:pointer;font-size:0.9rem;font-weight:700;color:#0f172a;background:linear-gradient(135deg,#2dd4bf,#0d9488);box-shadow:0 8px 24px rgba(45,212,191,0.3);transition:all 0.2s;font-family:inherit;"
            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 12px 32px rgba(45,212,191,0.4)'"
            onmouseout="this.style.transform='none';this.style.boxShadow='0 8px 24px rgba(45,212,191,0.3)'">
      Sign In to PlanSmart
    </button>

    <p style="text-align:center;font-size:0.875rem;color:#475569;margin:0;">
      Don't have an account?
      <a href="{{ route('register') }}" style="color:#2dd4bf;font-weight:700;text-decoration:none;"
         onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#2dd4bf'">Create one →</a>
    </p>
  </form>

  {{-- Demo Credentials --}}
  <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,0.07);">
    <p style="font-size:10px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.15em;text-align:center;margin:0 0 0.875rem;">Quick Access — Demo Accounts</p>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.5rem;">
      @php
      $demos = [
        ['role'=>'Admin',    'email'=>'admin@plansmart.com',    'color'=>'#2dd4bf'],
        ['role'=>'Manager',  'email'=>'manager@plansmart.com',  'color'=>'#a78bfa'],
        ['role'=>'Operator', 'email'=>'operator@plansmart.com', 'color'=>'#fbbf24'],
      ];
      @endphp
      @foreach($demos as $d)
      <button type="button"
              onclick="document.getElementById('email').value='{{ $d['email'] }}';document.getElementById('password').value='password';"
              style="padding:0.75rem;border-radius:0.75rem;border:1px solid rgba(255,255,255,0.07);background:rgba(255,255,255,0.03);cursor:pointer;text-align:left;transition:all 0.2s;font-family:inherit;"
              onmouseover="this.style.borderColor='{{ $d['color'] }}40';this.style.background='rgba(255,255,255,0.06)'"
              onmouseout="this.style.borderColor='rgba(255,255,255,0.07)';this.style.background='rgba(255,255,255,0.03)'">
        <p style="font-size:11px;font-weight:700;color:{{ $d['color'] }};margin:0 0 0.15rem;">{{ $d['role'] }}</p>
        <p style="font-size:10px;color:#475569;margin:0;">password</p>
      </button>
      @endforeach
    </div>
  </div>
</x-guest-layout>
