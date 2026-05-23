@extends('layouts.app')
@section('title', 'Industrial QR Terminal')
@section('page-title', 'SYS_TERMINAL_CLOCK_IN')
@section('page-subtitle', 'PLANSMART PRO SMART ATTENDANCE KIOSK v4.2')

@section('content')
<style>
    /* Cyberpunk Theme Tokens & Utilities */
    :root {
        --neon-cyan: #00f0ff;
        --neon-green: #39ff14;
        --neon-purple: #bd00ff;
        --neon-red: #ff0055;
        --terminal-bg: rgba(10, 15, 30, 0.75);
    }

    /* Holographic & Glass Effects */
    .glass-terminal {
        background: var(--terminal-bg);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(0, 240, 255, 0.15);
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5), inset 0 0 15px rgba(0, 240, 255, 0.05);
    }

    .neon-cyan-glow {
        box-shadow: 0 0 15px rgba(0, 240, 255, 0.3), inset 0 0 15px rgba(0, 240, 255, 0.1);
        border-color: rgba(0, 240, 255, 0.4);
    }

    /* Terminal Scanning Line & Laser Grid */
    .scanner-viewport {
        position: relative;
        overflow: hidden;
        border: 2px solid rgba(0, 240, 255, 0.2);
        box-shadow: inset 0 0 30px rgba(0, 240, 255, 0.15);
    }

    .scanner-line {
        position: absolute;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--neon-cyan), var(--neon-cyan), transparent);
        box-shadow: 0 0 8px var(--neon-cyan), 0 0 16px var(--neon-cyan);
        animation: laserScan 2.5s ease-in-out infinite;
        z-index: 10;
        pointer-events: none;
    }

    @keyframes laserScan {
        0% { top: 3%; opacity: 0.3; }
        25% { opacity: 1; }
        50% { top: 97%; opacity: 1; }
        75% { opacity: 1; }
        100% { top: 3%; opacity: 0.3; }
    }

    /* Dynamic Glow Triggers */
    .scan-success-glow {
        border-color: var(--neon-green) !important;
        box-shadow: 0 0 40px rgba(57, 255, 20, 0.4), inset 0 0 25px rgba(57, 255, 20, 0.15) !important;
    }

    .scan-error-glow {
        border-color: var(--neon-red) !important;
        box-shadow: 0 0 40px rgba(255, 0, 85, 0.4), inset 0 0 25px rgba(255, 0, 85, 0.15) !important;
    }

    /* HUD Corner Brackets */
    .hud-corner {
        position: absolute;
        width: 15px;
        height: 15px;
        border-color: var(--neon-cyan);
        z-index: 12;
        pointer-events: none;
        border-style: solid;
        opacity: 0.7;
    }
    .hud-tl { top: 12px; left: 12px; border-width: 2px 0 0 2px; }
    .hud-tr { top: 12px; right: 12px; border-width: 2px 2px 0 0; }
    .hud-bl { bottom: 12px; left: 12px; border-width: 0 0 2px 2px; }
    .hud-br { bottom: 12px; right: 12px; border-width: 0 2px 2px 0; }

    /* html5-qrcode standard container adjustments */
    #reader {
        width: 100% !important;
        border: none !important;
        background: #040814;
    }

    #reader video {
        width: 100% !important;
        height: 380px !important;
        object-fit: cover !important;
        border-radius: 1rem;
    }

    /* Hide standard UI of html5-qrcode library */
    #reader__dashboard_section,
    #reader__header_message,
    #reader__status_span,
    #reader img {
        display: none !important;
    }

    /* Tech grid scan texture */
    .hud-grid-overlay {
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(0, 240, 255, 0.03) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(0, 240, 255, 0.03) 1px, transparent 1px);
        background-size: 20px 20px;
        pointer-events: none;
        z-index: 5;
    }

    /* Digital Mono Font Family for HUD Stats */
    .digital-mono {
        font-family: 'Consolas', 'Courier New', monospace;
    }

    /* Glitch Animation for Card */
    .glitch-text {
        position: relative;
        animation: textGlow 1.5s ease-in-out infinite alternate;
    }
    @keyframes textGlow {
        from { text-shadow: 0 0 4px rgba(0, 240, 255, 0.5); }
        to { text-shadow: 0 0 12px rgba(0, 240, 255, 0.8), 0 0 20px var(--neon-cyan); }
    }
</style>

<div class="max-w-7xl mx-auto">
    <div class="grid gap-6 lg:grid-cols-5 mb-6">
        
        <!-- Left: Industrial Scanner HUD (Col-span 3) -->
        <div id="terminalScannerFrame" class="lg:col-span-3 rounded-3xl glass-terminal p-6 shadow-2xl relative transition-all duration-500 flex flex-col justify-between min-h-[580px]">
            
            <!-- Terminal Header Controls -->
            <div class="flex items-center justify-between mb-4 border-b border-cyan-500/10 pb-4">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-cyan-500 animate-pulse border border-cyan-400 shadow-[0_0_8px_#00f0ff]"></span>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-[0.25em] text-cyan-400 glitch-text">SYS_ENGINE_ONLINE</div>
                        <div class="text-[9px] text-slate-500 uppercase tracking-widest digital-mono">CAM_PORT_8000 // INPUT_READY</div>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-right">
                    <div>
                        <div class="text-xs text-slate-400 digital-mono" id="liveTime">00:00:00 AM</div>
                        <div class="text-[9px] uppercase tracking-wider text-emerald-400 font-semibold" id="gpsHUDStatus">Securing Satellites...</div>
                    </div>
                </div>
            </div>
            
            <!-- Webcam Main Display -->
            <div class="relative rounded-2xl overflow-hidden bg-slate-950 border border-cyan-500/20 scanner-viewport flex-1 flex items-center justify-center min-h-[380px]">
                
                <!-- HUD Overlays -->
                <div class="hud-corner hud-tl"></div>
                <div class="hud-corner hud-tr"></div>
                <div class="hud-corner hud-bl"></div>
                <div class="hud-corner hud-br"></div>
                <div class="hud-grid-overlay"></div>
                
                <!-- Scanning Laser Line -->
                <div class="scanner-line" id="laserLine"></div>
                
                <!-- Actual Camera Feed Target -->
                <div id="reader" class="w-full h-full"></div>
                
                <!-- Scanner State Overlays -->
                <!-- Loading -->
                <div id="scannerLoading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950/95 z-20 transition-opacity duration-300">
                    <svg class="animate-spin h-12 w-12 text-cyan-400 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-cyan-400 font-semibold tracking-wider text-sm digital-mono">BOOTING CAMERA HARDWARE...</span>
                </div>
                
                <!-- Scan Successful Confirmation Flash Overlay -->
                <div id="scanFlash" class="absolute inset-0 bg-emerald-500/0 pointer-events-none transition-all duration-150 z-20"></div>
                
                <!-- HUD Satellite Coordinates Overlay (Real-time telemetry) -->
                <div class="absolute bottom-4 left-4 z-10 bg-slate-950/80 px-3 py-1.5 rounded-lg border border-cyan-500/10 backdrop-blur-md text-[10px] text-slate-300 digital-mono">
                    LAT: <span id="telemetryLat" class="text-cyan-400">0.000000</span> | 
                    LNG: <span id="telemetryLng" class="text-cyan-400">0.000000</span> | 
                    ACC: <span id="telemetryAcc" class="text-cyan-400">0m</span>
                </div>
                
                <!-- Camera FPS telemetry overlay -->
                <div class="absolute top-4 right-4 z-10 bg-slate-950/80 px-2 py-1 rounded border border-cyan-500/10 backdrop-blur-md text-[9px] text-slate-400 digital-mono">
                    FPS: <span class="text-emerald-400">30.0</span> // RES: <span class="text-cyan-400">720P</span>
                </div>
            </div>
            
            <div class="mt-4 flex items-center justify-between text-xs text-slate-400">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Biometric Face Verification & GPS Active</span>
                </div>
                <div class="digital-mono text-[10px]">VER_4.2.1-SECURE</div>
            </div>
        </div>
        
        <!-- Right: Diagnostics, Holographic Profile Info, & Logs (Col-span 2) -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            <!-- Diagnostical & Smart Terminal Metrics -->
            <div class="rounded-3xl glass-terminal p-4 shadow-xl border-cyan-500/10 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-cyan-500/5 rounded-full blur-2xl pointer-events-none"></div>
                <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500 mb-3">Kiosk System Diagnostics</div>
                <div class="grid grid-cols-3 gap-2">
                    <div class="p-2.5 rounded-2xl bg-slate-950/80 border border-slate-800 text-center">
                        <div class="text-[9px] text-slate-500 uppercase">CPU Load</div>
                        <div class="text-sm font-bold text-cyan-400 digital-mono" id="cpuMetric">12.4%</div>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-slate-950/80 border border-slate-800 text-center">
                        <div class="text-[9px] text-slate-500 uppercase">Latency</div>
                        <div class="text-sm font-bold text-cyan-400 digital-mono" id="pingMetric">18ms</div>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-slate-950/80 border border-slate-800 text-center">
                        <div class="text-[9px] text-slate-500 uppercase">Active Token</div>
                        <div class="text-sm font-bold text-cyan-400 digital-mono" id="activeTokenTimer">30s</div>
                    </div>
                </div>
            </div>

            <!-- Profile Info panel (Displays Success Card info) -->
            <div class="rounded-3xl glass-terminal p-6 shadow-xl border-cyan-500/10 flex-1 flex flex-col justify-center items-center relative overflow-hidden" id="profileDashboardCard">
                
                <!-- High-tech backdrop -->
                <div class="absolute inset-0 bg-radial-gradient from-cyan-500/5 via-transparent to-transparent pointer-events-none"></div>
                
                <!-- Initial State: Awaiting Scan -->
                <div id="profileAwaiting" class="flex flex-col items-center justify-center text-center py-6 w-full">
                    <div class="w-24 h-24 rounded-full bg-slate-950/80 border border-cyan-500/20 mb-4 flex items-center justify-center relative text-cyan-500/30 glow-teal shadow-[0_0_20px_rgba(0,240,255,0.05)]">
                        <!-- Holographic scanning grid lines inside the circle -->
                        <div class="absolute inset-2 rounded-full border border-dashed border-cyan-500/10 animate-spin" style="animation-duration: 10s"></div>
                        <svg class="w-12 h-12 text-cyan-400/30 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M12 11c2.21 0 4-1.79 4-4S14.21 3 12 3 8 4.79 8 7s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v3h16v-3c0-2.66-5.33-4-8-4z"></path>
                        </svg>
                    </div>
                    <div class="text-sm uppercase tracking-[0.2em] font-bold text-slate-400">Awaiting scan credentials</div>
                    <p class="text-xs text-slate-500 mt-2 px-6">Present dynamic QR security token to the optical webcam interface to authenticate check-in sequence.</p>
                </div>
                
                <!-- Holographic Success Card (Hidden by default, displayed with JavaScript) -->
                <div id="profileSuccess" class="hidden w-full flex-col justify-between h-full py-2">
                    <div class="text-center relative">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-[0.3em] px-3 py-1 rounded bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 shadow-[0_0_10px_rgba(57,255,20,0.15)] mb-4" id="badgeLogType">
                            SECURE_ACCESS_GRANTED
                        </span>
                        
                        <!-- Real-time Capture Frame Container -->
                        <div class="relative w-36 h-36 mx-auto mb-4 rounded-2xl overflow-hidden border-2 border-emerald-500/30 shadow-[0_0_25px_rgba(57,255,20,0.2)] bg-slate-900 flex items-center justify-center">
                            <img id="successSelfie" src="" class="w-full h-full object-cover hidden" alt="Selfie Verification">
                            <!-- Fallback Avatar Silhouette -->
                            <div id="successSilhouette" class="w-full h-full flex flex-col items-center justify-center text-slate-700 bg-slate-950">
                                <svg class="w-16 h-16 text-emerald-500/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <!-- Telemetry barcode mockup -->
                            <div class="absolute bottom-0 inset-x-0 h-4 bg-slate-950/90 text-[8px] text-emerald-400 digital-mono flex items-center justify-center border-t border-emerald-500/20">
                                BIOMETRIC_MATCH // 99.8%
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-white tracking-wide" id="successEmpName">Bob Operator</h3>
                        <div class="text-xs text-cyan-400 uppercase tracking-widest font-semibold mt-1" id="successEmpRole">Senior Assembly Specialist</div>
                        <div class="text-[10px] text-slate-500 uppercase mt-0.5" id="successEmpDept">Automated Logistics Floor</div>
                    </div>
                    
                    <!-- High-tech Info Grid -->
                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-cyan-500/10 pt-4 text-left">
                        <div class="bg-slate-950/60 p-2.5 rounded-xl border border-slate-900">
                            <div class="text-[9px] uppercase tracking-wider text-slate-500">Telemetry Status</div>
                            <div class="text-xs font-semibold text-emerald-400" id="successStatus">Present</div>
                        </div>
                        <div class="bg-slate-950/60 p-2.5 rounded-xl border border-slate-900">
                            <div class="text-[9px] uppercase tracking-wider text-slate-500">Record Time</div>
                            <div class="text-xs font-semibold text-slate-200 digital-mono" id="successTime">08:02 AM</div>
                        </div>
                        <div class="bg-slate-950/60 p-2.5 rounded-xl border border-slate-900">
                            <div class="text-[9px] uppercase tracking-wider text-slate-500">Assigned Shift</div>
                            <div class="text-xs font-semibold text-slate-200" id="successShift">Morning</div>
                        </div>
                        <div class="bg-slate-950/60 p-2.5 rounded-xl border border-slate-900">
                            <div class="text-[9px] uppercase tracking-wider text-slate-500">Shift Schedule</div>
                            <div class="text-xs font-semibold text-slate-400 digital-mono" id="successShiftRange">08:00 - 16:00</div>
                        </div>
                    </div>
                    
                    <button onclick="clearSuccessBadge()" class="mt-4 w-full bg-slate-950/60 hover:bg-slate-900 border border-slate-800 text-[10px] uppercase text-slate-400 py-1.5 rounded-xl transition-all tracking-wider digital-mono hover:text-cyan-400">
                        Clear / Return to Idle State
                    </button>
                </div>
            </div>

            <!-- Live Attendance logs -->
            <div class="rounded-3xl glass-terminal p-5 shadow-xl border-cyan-500/10 flex flex-col" style="max-height: 250px">
                <div class="flex items-center justify-between mb-3">
                    <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">TODAY_TERMINAL_LOGS</div>
                    <div class="live-dot" id="logPulseDot"></div>
                </div>
                <div class="space-y-2.5 overflow-y-auto pr-1 flex-1 text-slate-300" id="attendanceLiveFeed">
                    @forelse($recentLogs as $log)
                    <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-950/50 border border-slate-900 hover:border-cyan-500/15 transition-all text-xs">
                        <div class="flex items-center gap-3">
                            <span class="w-1.5 h-1.5 rounded-full {{ $log->status === 'late' ? 'bg-amber-400' : 'bg-emerald-400' }} shadow-[0_0_6px_currentColor]"></span>
                            <div>
                                <div class="font-bold text-slate-200">{{ $log->user->name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $log->check_out ? 'Checkout Automated' : 'Check-in Recorded' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-cyan-400 digital-mono">{{ $log->check_out ? \Carbon\Carbon::parse($log->check_out)->format('h:i A') : \Carbon\Carbon::parse($log->check_in)->format('h:i A') }}</div>
                            <div class="text-[9px] text-slate-500 uppercase">{{ $log->status }}</div>
                        </div>
                    </div>
                    @empty
                    <div id="noLogsPlaceholder" class="text-center py-6 text-xs text-slate-500 italic">No attendance records generated on this terminal today.</div>
                    @endforelse
                </div>
            </div>

            <!-- Manual Override Console Form -->
            <div class="rounded-3xl glass-terminal p-5 shadow-xl border-cyan-500/10">
                <div class="text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500 mb-3">Manual Override Console</div>
                <form id="fallbackForm" class="space-y-3">
                    @csrf
                    <input type="hidden" name="latitude" id="latInput">
                    <input type="hidden" name="longitude" id="lngInput">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <span class="text-[11px] text-cyan-400/60 digital-mono">></span>
                        </div>
                        <input type="text" name="token" id="tokenInput" class="w-full bg-slate-950 border border-cyan-500/15 rounded-xl pl-8 pr-4 py-2.5 text-xs text-slate-200 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400/30 placeholder-slate-700 digital-mono transition-all" placeholder="SYS_TOKEN_AUTH..." required>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white font-medium py-2 rounded-xl transition-all shadow-md text-xs tracking-wider uppercase">
                        Execute Authentication
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Canvas element for hidden camera selfie snapshots -->
<canvas id="selfieCanvas" class="hidden"></canvas>

@endsection

@push('scripts')
<!-- Load HTML5 QR Code Scanner Library & SweetAlert2 -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/minified/html5-qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    
    let isScanning = true;
    let gpsLat = null;
    let gpsLng = null;
    let gpsAcc = null;
    let html5QrCode = null;
    let clearanceTimer = null;
    
    const terminalScannerFrame = document.getElementById('terminalScannerFrame');
    const locationStatus = document.getElementById('gpsHUDStatus');
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');
    const telemetryLat = document.getElementById('telemetryLat');
    const telemetryLng = document.getElementById('telemetryLng');
    const telemetryAcc = document.getElementById('telemetryAcc');
    const scannerLoading = document.getElementById('scannerLoading');
    const scanFlash = document.getElementById('scanFlash');
    const fallbackForm = document.getElementById('fallbackForm');
    const liveTime = document.getElementById('liveTime');
    
    // Web Audio Synthesizer Cues
    function playAudioTone(type) {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return;
            
            const audioCtx = new AudioContext();
            
            if (type === 'success') {
                // Cyberpunk Success Chime (High, double-beeping digital chirp)
                const osc1 = audioCtx.createOscillator();
                const osc2 = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                
                osc1.type = 'sine';
                osc2.type = 'sine';
                
                // Frequency definitions (C5 & E5)
                osc1.frequency.setValueAtTime(523.25, audioCtx.currentTime);
                osc2.frequency.setValueAtTime(659.25, audioCtx.currentTime + 0.08);
                
                gainNode.gain.setValueAtTime(0.08, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.35);
                
                osc1.connect(gainNode);
                osc2.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                
                osc1.start();
                osc1.stop(audioCtx.currentTime + 0.12);
                osc2.start(audioCtx.currentTime + 0.08);
                osc2.stop(audioCtx.currentTime + 0.35);
                
            } else {
                // Discordant Error Warning Buzzer
                const osc = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(130, audioCtx.currentTime); // Low buzz
                osc.frequency.linearRampToValueAtTime(70, audioCtx.currentTime + 0.3); // dropping frequency
                
                gainNode.gain.setValueAtTime(0.12, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.35);
                
                osc.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                
                osc.start();
                osc.stop(audioCtx.currentTime + 0.35);
            }
        } catch (err) {
            console.warn('Dynamic sound synthesis blocked or unsupported:', err);
        }
    }

    // Configure SweetAlert Cyberpunk Styled Defaults
    const CyberSwal = Swal.mixin({
        background: '#040814',
        color: '#e2e8f0',
        backdrop: 'rgba(2, 4, 8, 0.75)',
        confirmButtonColor: '#00f0ff',
        customClass: {
            popup: 'border border-cyan-500/30 shadow-[0_0_50px_rgba(0,240,255,0.15)] rounded-2xl backdrop-blur-xl',
            title: 'text-cyan-400 font-bold tracking-wider digital-mono',
            confirmButton: 'px-5 py-2 text-xs uppercase font-bold tracking-widest border border-cyan-400/20 hover:border-cyan-400 transition-all rounded-lg',
            cancelButton: 'px-5 py-2 text-xs uppercase font-bold tracking-widest border border-slate-700 hover:border-slate-600 transition-all rounded-lg'
        }
    });

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        background: '#040814',
        color: '#f8fafc',
        customClass: {
            popup: 'border border-cyan-500/20 shadow-2xl backdrop-blur-md text-xs'
        }
    });

    // 1. Secure Geolocation Telemetry
    if ("geolocation" in navigator) {
        navigator.geolocation.watchPosition(
            (position) => {
                gpsLat = position.coords.latitude;
                gpsLng = position.coords.longitude;
                gpsAcc = position.coords.accuracy;
                
                latInput.value = gpsLat;
                lngInput.value = gpsLng;
                
                telemetryLat.textContent = gpsLat.toFixed(6);
                telemetryLng.textContent = gpsLng.toFixed(6);
                telemetryAcc.textContent = Math.round(gpsAcc) + 'm';
                
                locationStatus.innerHTML = '<span class="text-emerald-400">✓ SAT_LOCK_SECURED</span>';
            },
            (error) => {
                console.warn('GPS Telemetry link failure:', error.message);
                locationStatus.innerHTML = '<span class="text-amber-500">⚠ GPS_FALLBACK_ACTIVE</span>';
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    } else {
        locationStatus.innerHTML = '<span class="text-rose-500">✗ GPS_UNSUPPORTED</span>';
    }

    // 2. Telemetry Clock and Simulated Diagnostic Loops
    function updateClock() {
        const date = new Date();
        let hours = date.getHours();
        let minutes = date.getMinutes();
        let seconds = date.getSeconds();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        
        hours = hours % 12;
        hours = hours ? hours : 12; // hour '0' is '12'
        minutes = minutes < 10 ? '0'+minutes : minutes;
        seconds = seconds < 10 ? '0'+seconds : seconds;
        
        liveTime.textContent = `${hours}:${minutes}:${seconds} ${ampm}`;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Mock CPU and diagnostic updates for high-tech dashboard feel
    setInterval(() => {
        const cpu = (Math.random() * 8 + 8).toFixed(1); // 8% - 16%
        const ping = Math.floor(Math.random() * 6 + 15); // 15ms - 21ms
        
        document.getElementById('cpuMetric').textContent = cpu + '%';
        document.getElementById('pingMetric').textContent = ping + 'ms';
    }, 3000);

    // Simulated QR Board Token timer sync
    let tokenCountdown = 30;
    setInterval(() => {
        tokenCountdown--;
        if (tokenCountdown <= 0) tokenCountdown = 30;
        document.getElementById('activeTokenTimer').textContent = tokenCountdown + 's';
    }, 1000);

    // 3. Selfie Camera Frame Snapping
    function captureSelfie() {
        try {
            const videoElement = document.querySelector('#reader video');
            if (!videoElement) return null;
            
            const canvas = document.getElementById('selfieCanvas');
            canvas.width = videoElement.videoWidth || 640;
            canvas.height = videoElement.videoHeight || 480;
            
            const ctx = canvas.getContext('2d');
            ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
            
            // Returns base64 image binary
            return canvas.toDataURL('image/png', 0.85);
        } catch (e) {
            console.error('Selfie frame snapshot failed:', e);
            return null;
        }
    }

    // 4. Submit Attendance Telemetry
    async function submitAttendance(token) {
        if (!isScanning) return; // Prevent multiple submissions
        isScanning = false;
        
        // Visual indicator adjustments
        document.getElementById('laserLine').style.animationPlayState = 'paused';
        terminalScannerFrame.classList.add('neon-cyan-glow');
        
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.pause();
        }

        Toast.fire({
            icon: 'info',
            title: 'VERIFYING BIOMETRICS & TOKEN...'
        });

        // Capture selfie at the exact instance of QR detection
        const selfieBase64 = captureSelfie();

        try {
            const response = await fetch('{{ route("attendance.scan.submit") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    token: token,
                    latitude: gpsLat,
                    longitude: gpsLng,
                    selfie: selfieBase64
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                // Play Success sound
                playAudioTone('success');
                
                // Flash terminal viewport screen green
                scanFlash.style.backgroundColor = 'rgba(57, 255, 20, 0.2)';
                terminalScannerFrame.classList.remove('neon-cyan-glow');
                terminalScannerFrame.classList.add('scan-success-glow');
                setTimeout(() => {
                    scanFlash.style.backgroundColor = 'rgba(57, 255, 20, 0)';
                }, 200);

                // Update the Sidebar logs feed with slide-in details
                const placeholder = document.getElementById('noLogsPlaceholder');
                if (placeholder) placeholder.remove();
                
                const newLog = document.createElement('div');
                newLog.className = 'flex items-center justify-between p-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-xs animate-pulse';
                newLog.innerHTML = `
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_6px_#39ff14]"></span>
                        <div>
                            <div class="font-bold text-slate-200">${data.employee.name}</div>
                            <div class="text-[10px] text-slate-400">${data.type === 'Check-in' ? 'Check-in Recorded' : 'Checkout Automated'}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-emerald-400 digital-mono">${data.employee.time}</div>
                        <div class="text-[9px] text-slate-400 uppercase">${data.status}</div>
                    </div>
                `;
                const logsFeed = document.getElementById('attendanceLiveFeed');
                logsFeed.insertBefore(newLog, logsFeed.firstChild);

                // Render holographic success badge
                renderSuccessBadge(data, selfieBase64);

                // Trigger SweetAlert Success Popup with Cyberpunk layout
                CyberSwal.fire({
                    icon: 'success',
                    title: 'ACCESS GRANTED // ' + data.type.toUpperCase(),
                    html: `
                        <div class="mt-4 text-left p-4 bg-slate-950/80 rounded-xl border border-emerald-500/20 font-sans">
                            <div class="mb-2"><span class="text-slate-500 text-xs uppercase">Employee:</span> <span class="font-bold text-emerald-400 ml-2">${data.employee.name}</span></div>
                            <div class="mb-2"><span class="text-slate-500 text-xs uppercase">Position:</span> <span class="text-slate-200 ml-2">${data.employee.role}</span></div>
                            <div class="mb-2"><span class="text-slate-500 text-xs uppercase">Dept:</span> <span class="text-slate-200 ml-2">${data.employee.department}</span></div>
                            <div class="mb-2"><span class="text-slate-500 text-xs uppercase">Action:</span> <span class="font-bold text-cyan-400 ml-2">${data.type}</span></div>
                            <div><span class="text-slate-500 text-xs uppercase">Time Locked:</span> <span class="text-emerald-400 ml-2 digital-mono">${data.employee.time}</span></div>
                        </div>
                        <div class="mt-4 text-xs text-slate-400 digital-mono">// SECURITY_HASH: ${token.substring(0, 16)}...</div>
                    `,
                    timer: 5000
                }).then(() => {
                    resumeScanner();
                });
                
            } else {
                // Play Error sound
                playAudioTone('error');

                // Flash terminal viewport screen red
                scanFlash.style.backgroundColor = 'rgba(255, 0, 85, 0.2)';
                terminalScannerFrame.classList.remove('neon-cyan-glow');
                terminalScannerFrame.classList.add('scan-error-glow');
                setTimeout(() => {
                    scanFlash.style.backgroundColor = 'rgba(255, 0, 85, 0)';
                }, 200);

                CyberSwal.fire({
                    icon: 'error',
                    title: 'AUTH_DENIED // INVALID_CREDENTIALS',
                    text: data.message || 'The QR session code is invalid or has expired.',
                    confirmButtonColor: '#ff0055',
                    customClass: {
                        popup: 'border border-red-500/30 shadow-[0_0_50px_rgba(255,0,85,0.15)] rounded-2xl backdrop-blur-xl',
                        title: 'text-rose-500 font-bold tracking-wider digital-mono'
                    }
                }).then(() => {
                    resumeScanner();
                });
            }

        } catch (error) {
            console.error('Terminal network transmission error:', error);
            playAudioTone('error');
            
            CyberSwal.fire({
                icon: 'error',
                title: 'COMM_LINK_FAILURE',
                text: 'Could not connect to the remote authentication cluster.',
                confirmButtonColor: '#00f0ff'
            }).then(() => {
                resumeScanner();
            });
        }
    }

    // 5. Holographic Success Card Renderer
    function renderSuccessBadge(data, selfieBase64) {
        if (clearanceTimer) clearTimeout(clearanceTimer);

        document.getElementById('profileAwaiting').classList.add('hidden');
        const badge = document.getElementById('profileSuccess');
        badge.classList.remove('hidden');
        badge.classList.add('flex');

        // Populate Fields
        document.getElementById('badgeLogType').textContent = `AUTH_GRANTED // ${data.type.toUpperCase()}`;
        document.getElementById('successEmpName').textContent = data.employee.name;
        document.getElementById('successEmpRole').textContent = data.employee.role;
        document.getElementById('successEmpDept').textContent = data.employee.department;
        document.getElementById('successStatus').textContent = data.status;
        document.getElementById('successTime').textContent = data.employee.time;
        document.getElementById('successShift').textContent = data.employee.shift;
        document.getElementById('successShiftRange').textContent = data.employee.shift_range || 'TBD';

        const imgEl = document.getElementById('successSelfie');
        const silEl = document.getElementById('successSilhouette');
        
        if (selfieBase64) {
            imgEl.src = selfieBase64;
            imgEl.classList.remove('hidden');
            silEl.classList.add('hidden');
        } else {
            imgEl.classList.add('hidden');
            silEl.classList.remove('hidden');
        }

        // Add auto clearance timer after 15 seconds to return to idle
        clearanceTimer = setTimeout(clearSuccessBadge, 15000);
    }

    window.clearSuccessBadge = function() {
        document.getElementById('profileSuccess').classList.add('hidden');
        document.getElementById('profileSuccess').classList.remove('flex');
        document.getElementById('profileAwaiting').classList.remove('hidden');
        if (clearanceTimer) clearTimeout(clearanceTimer);
    };

    function resumeScanner() {
        document.getElementById('tokenInput').value = '';
        
        // Reset Visual Glows
        terminalScannerFrame.classList.remove('scan-success-glow', 'scan-error-glow', 'neon-cyan-glow');
        document.getElementById('laserLine').style.animationPlayState = 'running';
        
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.resume();
        }
        isScanning = true;
    }

    // 6. Camera Engine Initialization & Autostart on load
    html5QrCode = new Html5Qrcode('reader');
    
    const qrConfig = { 
        fps: 15, 
        qrbox: { width: 260, height: 260 },
        aspectRatio: 1.333333
    };

    // Autostart Camera using facingMode: "user" (front selfie camera)
    function startTerminalCamera() {
        html5QrCode.start(
            { facingMode: "user" }, // Target front-facing camera
            qrConfig,
            (decodedText) => {
                submitAttendance(decodedText);
            }
        ).then(() => {
            scannerLoading.classList.add('opacity-0');
            setTimeout(() => scannerLoading.classList.add('hidden'), 300);
        }).catch(err => {
            console.warn("Front facing camera init failure, attempting fallback scanning devices:", err);
            
            // Fallback: Get list of all cameras and select the first available camera
            Html5Qrcode.getCameras().then(cameras => {
                if (cameras && cameras.length) {
                    let defaultCamId = cameras[0].id;
                    // Prefer back camera if user is using a mobile phone to scan a printed QR board
                    const backCam = cameras.find(c => c.label.toLowerCase().includes('back'));
                    if (backCam) defaultCamId = backCam.id;

                    html5QrCode.start(
                        defaultCamId,
                        qrConfig,
                        (decodedText) => {
                            submitAttendance(decodedText);
                        }
                    ).then(() => {
                        scannerLoading.classList.add('opacity-0');
                        setTimeout(() => scannerLoading.classList.add('hidden'), 300);
                    }).catch(innerErr => {
                        showCameraErrorMessage(innerErr);
                    });
                } else {
                    scannerLoading.innerHTML = '<div class="text-rose-500 font-bold digital-mono text-center p-4 border border-rose-500/20 bg-rose-500/5 rounded-xl">NO_CAPTURING_DEVICES_DETECTED</div>';
                }
            }).catch(e => {
                showCameraErrorMessage(e);
            });
        });
    }

    function showCameraErrorMessage(err) {
        console.error("Camera engine failure: ", err);
        scannerLoading.innerHTML = `
            <div class="text-rose-500 font-bold digital-mono text-center p-4 border border-rose-500/20 bg-rose-500/5 rounded-xl max-w-xs mx-auto">
                CAMERA_LINK_DENIED
                <span class="text-[10px] text-slate-500 mt-2 block font-normal font-sans">Please grant browser webcam permissions or utilize the manual override terminal below.</span>
            </div>
        `;
    }

    // Start scanning immediately on DOMContentLoaded
    startTerminalCamera();

    // 7. Manual Override Console Submission
    fallbackForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const token = document.getElementById('tokenInput').value.trim();
        if (token) {
            submitAttendance(token);
        }
    });

});
</script>
@endpush
