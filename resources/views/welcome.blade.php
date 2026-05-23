<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PlanSmart — Production Scheduling</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="overflow-y:auto; display:block; background-color:#080b14; background-image:url('/images/bg-app.png'); background-size:cover; background-position:center; background-attachment:fixed; color:#e2e8f0; font-family:'Plus Jakarta Sans',system-ui,sans-serif;">

  {{-- Dark overlay so all text is readable --}}
  <div style="position:fixed;inset:0;z-index:0;
    background:
      radial-gradient(ellipse 70% 50% at 10% 5%,  rgba(45,212,191,0.20) 0%, transparent 55%),
      radial-gradient(ellipse 60% 50% at 90% 95%, rgba(167,139,250,0.18) 0%, transparent 55%),
      rgba(5,8,18,0.55);
    pointer-events:none;">
  </div>

  {{-- Content wrapper above overlay --}}
  <div style="position:relative;z-index:1;">

  {{-- NAV --}}
  <nav style="position:fixed;top:0;left:0;right:0;z-index:100;backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);background:rgba(8,11,20,0.9);border-bottom:1px solid rgba(255,255,255,0.07);padding:1rem 3rem;display:flex;align-items:center;justify-content:space-between;">
    <div style="display:flex;align-items:center;gap:0.875rem;">
      <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#2dd4bf,#0d9488);display:flex;align-items:center;justify-content:center;box-shadow:0 0 20px rgba(45,212,191,0.35);">
        <svg style="width:20px;height:20px;color:#0f172a;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
      </div>
      <div>
        <div style="font-size:1.1rem;font-weight:700;color:#fff;line-height:1.1;">PlanSmart</div>
        <div style="font-size:9px;font-weight:600;color:#2dd4bf;letter-spacing:0.2em;text-transform:uppercase;">Pro Suite</div>
      </div>
    </div>
    <div style="display:flex;align-items:center;gap:2.5rem;">
      <a href="#features" style="font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#2dd4bf'" onmouseout="this.style.color='#94a3b8'">Features</a>
      <a href="#stats"    style="font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.1em;text-decoration:none;" onmouseover="this.style.color='#2dd4bf'" onmouseout="this.style.color='#94a3b8'">Results</a>
      @auth
        <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard →</a>
      @else
        <a href="{{ route('login') }}"    style="font-size:12px;font-weight:600;color:#94a3b8;text-decoration:none;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#94a3b8'">Login</a>
        <a href="{{ route('register') }}" class="btn-primary">Get Started</a>
      @endauth
    </div>
  </nav>

  {{-- HERO --}}
  <section style="min-height:100vh;display:flex;align-items:center;padding:8rem 3rem 5rem;position:relative;overflow:hidden;">
    <div style="position:absolute;inset:0;pointer-events:none;">
      <div style="position:absolute;top:10%;right:5%;width:500px;height:500px;border-radius:50%;background:rgba(45,212,191,0.08);filter:blur(100px);"></div>
      <div style="position:absolute;bottom:10%;left:5%;width:400px;height:400px;border-radius:50%;background:rgba(167,139,250,0.08);filter:blur(100px);"></div>
    </div>
    <div style="max-width:1200px;margin:0 auto;width:100%;display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;position:relative;">
      {{-- Left --}}
      <div>
        <div style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.35rem 1rem;border-radius:999px;background:rgba(45,212,191,0.1);border:1px solid rgba(45,212,191,0.25);margin-bottom:2rem;">
          <span style="width:7px;height:7px;border-radius:50%;background:#2dd4bf;animation:pulse 2s infinite;display:inline-block;box-shadow:0 0 8px #2dd4bf;"></span>
          <span style="font-size:10px;font-weight:700;color:#2dd4bf;text-transform:uppercase;letter-spacing:0.2em;">Live Production Intelligence</span>
        </div>
        <h1 style="font-size:clamp(2.8rem,6vw,4.5rem);font-weight:800;line-height:1.08;letter-spacing:-0.03em;color:#fff;margin:0 0 1.5rem;">
          Orchestrate<br>
          <span style="background:linear-gradient(135deg,#2dd4bf,#a78bfa);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Production</span><br>
          with Precision.
        </h1>
        <p style="font-size:1.05rem;color:#94a3b8;line-height:1.7;margin:0 0 2.5rem;max-width:480px;">PlanSmart automates the complex puzzle of factory scheduling. Maximize machine uptime and meet every deadline with intelligent resource allocation.</p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="{{ route('register') }}" class="btn-primary" style="font-size:0.9rem;padding:0.875rem 2rem;">Start Free Trial</a>
          <a href="#features" style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.875rem 2rem;border-radius:0.75rem;border:1px solid rgba(255,255,255,0.1);color:#94a3b8;font-size:0.9rem;font-weight:600;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.color='#fff';this.style.borderColor='rgba(255,255,255,0.25)'" onmouseout="this.style.color='#94a3b8';this.style.borderColor='rgba(255,255,255,0.1)'">See how it works ↓</a>
        </div>
        {{-- Metrics --}}
        <div style="display:flex;gap:2.5rem;margin-top:3.5rem;padding-top:2.5rem;border-top:1px solid rgba(255,255,255,0.07);">
          @foreach([['99%','On-time Delivery'],['2.4x','Faster Planning'],['35%','Less Downtime']] as $m)
          <div>
            <div style="font-size:1.8rem;font-weight:800;color:#fff;line-height:1;">{{ $m[0] }}</div>
            <div style="font-size:10px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.1em;margin-top:0.25rem;">{{ $m[1] }}</div>
          </div>
          @endforeach
        </div>
      </div>
      {{-- Right — UI Mockup --}}
      <div style="position:relative;">
        <div style="border-radius:1.5rem;border:1px solid rgba(255,255,255,0.08);background:rgba(14,21,37,0.8);backdrop-filter:blur(20px);overflow:hidden;box-shadow:0 40px 80px rgba(0,0,0,0.5);">
          {{-- Mockup header --}}
          <div style="padding:1rem 1.25rem;border-bottom:1px solid rgba(255,255,255,0.06);display:flex;align-items:center;gap:0.5rem;">
            <span style="width:10px;height:10px;border-radius:50%;background:#fb7185;display:inline-block;"></span>
            <span style="width:10px;height:10px;border-radius:50%;background:#fbbf24;display:inline-block;"></span>
            <span style="width:10px;height:10px;border-radius:50%;background:#34d399;display:inline-block;"></span>
            <div style="margin-left:0.75rem;height:22px;width:160px;border-radius:6px;background:rgba(255,255,255,0.05);"></div>
          </div>
          <div style="display:flex;min-height:320px;">
            {{-- Sidebar mock --}}
            <div style="width:64px;border-right:1px solid rgba(255,255,255,0.05);padding:1rem 0.75rem;display:flex;flex-direction:column;gap:0.75rem;">
              @for($i=0;$i<5;$i++)<div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,{{ $i===0?'0.1':'0.03' }});"></div>@endfor
            </div>
            {{-- Content mock --}}
            <div style="flex:1;padding:1.25rem;">
              <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:0.75rem;margin-bottom:1rem;">
                @foreach(['rgba(45,212,191,0.15)','rgba(167,139,250,0.15)','rgba(251,191,36,0.15)'] as $c)
                <div style="height:64px;border-radius:10px;background:{{ $c }};border:1px solid rgba(255,255,255,0.06);"></div>
                @endforeach
              </div>
              <div style="height:120px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.06);margin-bottom:0.75rem;padding:0.75rem;">
                <div style="height:8px;width:40%;background:rgba(45,212,191,0.3);border-radius:4px;margin-bottom:0.5rem;"></div>
                <div style="height:60px;background:linear-gradient(to top,rgba(45,212,191,0.1),transparent);border-radius:6px;"></div>
              </div>
              @for($i=0;$i<3;$i++)<div style="height:28px;border-radius:6px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.05);margin-bottom:0.4rem;"></div>@endfor
            </div>
          </div>
        </div>
        {{-- Floating badge --}}
        <div style="position:absolute;top:1.5rem;right:-1.5rem;padding:0.875rem 1.25rem;border-radius:1rem;background:rgba(14,21,37,0.95);border:1px solid rgba(45,212,191,0.25);backdrop-filter:blur(20px);box-shadow:0 0 30px rgba(45,212,191,0.15);">
          <div style="font-size:9px;font-weight:700;color:#2dd4bf;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.25rem;">Efficiency</div>
          <div style="font-size:1.6rem;font-weight:800;color:#fff;line-height:1;">+42%</div>
        </div>
        <div style="position:absolute;bottom:2rem;left:-1.5rem;padding:0.875rem 1.25rem;border-radius:1rem;background:rgba(14,21,37,0.95);border:1px solid rgba(167,139,250,0.25);backdrop-filter:blur(20px);box-shadow:0 0 30px rgba(167,139,250,0.15);">
          <div style="font-size:9px;font-weight:700;color:#a78bfa;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.25rem;">Downtime</div>
          <div style="font-size:1.6rem;font-weight:800;color:#fff;line-height:1;">-35%</div>
        </div>
      </div>
    </div>
  </section>

  {{-- FEATURES --}}
  <section id="features" style="padding:6rem 3rem;">
    <div style="max-width:1200px;margin:0 auto;">
      <div style="text-align:center;margin-bottom:4rem;">
        <div style="font-size:10px;font-weight:700;color:#2dd4bf;text-transform:uppercase;letter-spacing:0.3em;margin-bottom:0.75rem;">Core Capabilities</div>
        <h2 style="font-size:clamp(2rem,4vw,2.8rem);font-weight:800;color:#fff;letter-spacing:-0.03em;margin:0 0 1rem;">Everything Your Floor Needs</h2>
        <p style="font-size:1rem;color:#64748b;max-width:500px;margin:0 auto;line-height:1.7;">Built for real production environments — not spreadsheets.</p>
      </div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;">
        @php
        $features = [
          ['#2dd4bf','M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','Smart Scheduling','Auto-assign orders to machines based on capacity, priority, and real-time availability.'],
          ['#a78bfa','M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z','Asset Management','Track every machine\'s health score, maintenance logs, and operational status live.'],
          ['#fbbf24','M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z','Gantt Timeline','Visualize your entire production timeline. Drag, filter, and plan weeks ahead.'],
          ['#34d399','M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4','Inventory Control','Monitor raw material stock levels. Get alerts before shortages disrupt production.'],
          ['#fb7185','M13 10V3L4 14h7v7l9-11h-7z','Priority Queue','Urgency-based order ranking ensures critical deadlines are always met first.'],
          ['#38bdf8','M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z','Live Analytics','Real-time dashboards with production flux charts and KPI snapshots.'],
        ];
        @endphp
        @foreach($features as $f)
        <div style="border-radius:1.25rem;border:1px solid rgba(255,255,255,0.07);background:rgba(14,21,37,0.6);backdrop-filter:blur(16px);padding:2rem;transition:all 0.3s;" onmouseover="this.style.borderColor='{{ $f[0] }}40';this.style.transform='translateY(-4px)';this.style.boxShadow='0 20px 40px rgba(0,0,0,0.3)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.07)';this.style.transform='none';this.style.boxShadow='none'">
          <div style="width:44px;height:44px;border-radius:12px;background:{{ $f[0] }}20;border:1px solid {{ $f[0] }}30;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem;">
            <svg style="width:22px;height:22px;color:{{ $f[0] }};" fill="none" viewBox="0 0 24 24" stroke="{{ $f[0] }}"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $f[1] }}"/></svg>
          </div>
          <h3 style="font-size:1rem;font-weight:700;color:#fff;margin:0 0 0.5rem;">{{ $f[2] }}</h3>
          <p style="font-size:0.875rem;color:#64748b;line-height:1.6;margin:0;">{{ $f[3] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- STATS --}}
  <section id="stats" style="padding:6rem 3rem;background:linear-gradient(135deg,rgba(45,212,191,0.05),rgba(167,139,250,0.05));border-top:1px solid rgba(255,255,255,0.05);border-bottom:1px solid rgba(255,255,255,0.05);">
    <div style="max-width:1200px;margin:0 auto;text-align:center;">
      <div style="font-size:10px;font-weight:700;color:#a78bfa;text-transform:uppercase;letter-spacing:0.3em;margin-bottom:0.75rem;">Proven Results</div>
      <h2 style="font-size:clamp(2rem,4vw,2.8rem);font-weight:800;color:#fff;letter-spacing:-0.03em;margin:0 0 4rem;">Numbers That Speak</h2>
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;">
        @foreach([['99%','On-time Delivery','#2dd4bf'],['2.4x','Faster Planning','#a78bfa'],['35%','Downtime Reduction','#fbbf24'],['<30min','Time to Schedule','#34d399']] as $s)
        <div style="padding:2.5rem;border-radius:1.25rem;border:1px solid rgba(255,255,255,0.07);background:rgba(14,21,37,0.5);">
          <div style="font-size:2.8rem;font-weight:800;color:{{ $s[2] }};line-height:1;margin-bottom:0.75rem;text-shadow:0 0 30px {{ $s[2] }}50;">{{ $s[0] }}</div>
          <div style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.1em;">{{ $s[1] }}</div>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- CTA --}}
  <section style="padding:7rem 3rem;text-align:center;">
    <div style="max-width:600px;margin:0 auto;">
      <h2 style="font-size:clamp(2rem,4vw,3rem);font-weight:800;color:#fff;letter-spacing:-0.03em;margin:0 0 1rem;">Ready to Transform<br>Your Factory Floor?</h2>
      <p style="font-size:1rem;color:#64748b;line-height:1.7;margin:0 0 2.5rem;">Join production managers who've already made the switch.</p>
      <div style="display:flex;gap:1rem;justify-content:center;">
        <a href="{{ route('register') }}" class="btn-primary" style="font-size:0.95rem;padding:0.9rem 2.5rem;">Create Free Account</a>
        <a href="{{ route('login') }}" style="display:inline-flex;align-items:center;padding:0.9rem 2.5rem;border-radius:0.75rem;border:1px solid rgba(255,255,255,0.1);color:#94a3b8;font-size:0.95rem;font-weight:600;text-decoration:none;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#94a3b8'">Log In</a>
      </div>
    </div>
  </section>

  {{-- FOOTER --}}
  <footer style="border-top:1px solid rgba(255,255,255,0.06);padding:2rem 3rem;">
    <div style="max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;">
      <span style="font-size:1rem;font-weight:700;color:#fff;">PlanSmart</span>
      <span style="font-size:11px;color:#475569;">© {{ date('Y') }} PlanSmart Systems. All rights reserved.</span>
    </div>
  </footer>

  </div>{{-- end content wrapper --}}

</body>
</html>
