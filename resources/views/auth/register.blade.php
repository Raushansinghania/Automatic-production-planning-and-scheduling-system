<x-guest-layout>
  <div style="margin-bottom:2rem;">
    <h2 style="font-size:1.6rem;font-weight:800;color:#fff;letter-spacing:-0.02em;margin:0 0 0.4rem;">Create your account</h2>
    <p style="font-size:0.875rem;color:#64748b;margin:0;">Join PlanSmart and start optimizing production</p>
  </div>

  @if($errors->any())
  <div style="margin-bottom:1.25rem;padding:0.875rem 1rem;border-radius:0.75rem;background:rgba(251,113,133,0.1);border:1px solid rgba(251,113,133,0.25);color:#fb7185;font-size:0.875rem;">
    @foreach($errors->all() as $e)<p style="margin:0.125rem 0;">{{ $e }}</p>@endforeach
  </div>
  @endif

  <form method="POST" action="{{ route('register') }}" style="display:flex;flex-direction:column;gap:1.1rem;">
    @csrf

    @php
    $inputStyle = "width:100%;padding:0.75rem 1rem;border-radius:0.75rem;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:#fff;font-size:0.9rem;outline:none;transition:border-color 0.2s;box-sizing:border-box;font-family:inherit;";
    $labelStyle = "display:block;font-size:12px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.4rem;";
    @endphp

    <div>
      <label for="name" style="{{ $labelStyle }}">Full Name</label>
      <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
             placeholder="John Smith" style="{{ $inputStyle }}"
             onfocus="this.style.borderColor='rgba(45,212,191,0.5)';this.style.boxShadow='0 0 0 3px rgba(45,212,191,0.1)'"
             onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'">
    </div>

    <div>
      <label for="email" style="{{ $labelStyle }}">Email Address</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required
             placeholder="you@company.com" style="{{ $inputStyle }}"
             onfocus="this.style.borderColor='rgba(45,212,191,0.5)';this.style.boxShadow='0 0 0 3px rgba(45,212,191,0.1)'"
             onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'">
    </div>

    <div>
      <label for="password" style="{{ $labelStyle }}">Password</label>
      <input id="password" type="password" name="password" required
             placeholder="Min. 8 characters" style="{{ $inputStyle }}"
             onfocus="this.style.borderColor='rgba(45,212,191,0.5)';this.style.boxShadow='0 0 0 3px rgba(45,212,191,0.1)'"
             onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'">
    </div>

    <div>
      <label for="password_confirmation" style="{{ $labelStyle }}">Confirm Password</label>
      <input id="password_confirmation" type="password" name="password_confirmation" required
             placeholder="Repeat password" style="{{ $inputStyle }}"
             onfocus="this.style.borderColor='rgba(45,212,191,0.5)';this.style.boxShadow='0 0 0 3px rgba(45,212,191,0.1)'"
             onblur="this.style.borderColor='rgba(255,255,255,0.1)';this.style.boxShadow='none'">
    </div>

    <button type="submit"
            style="width:100%;padding:0.875rem;border-radius:0.875rem;border:none;cursor:pointer;font-size:0.9rem;font-weight:700;color:#0f172a;background:linear-gradient(135deg,#2dd4bf,#0d9488);box-shadow:0 8px 24px rgba(45,212,191,0.3);transition:all 0.2s;font-family:inherit;margin-top:0.25rem;"
            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 12px 32px rgba(45,212,191,0.45)'"
            onmouseout="this.style.transform='none';this.style.boxShadow='0 8px 24px rgba(45,212,191,0.3)'">
      Create Account
    </button>

    <p style="text-align:center;font-size:0.875rem;color:#475569;margin:0;">
      Already have an account?
      <a href="{{ route('login') }}" style="color:#2dd4bf;font-weight:700;text-decoration:none;"
         onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#2dd4bf'">Sign in →</a>
    </p>
  </form>
</x-guest-layout>
