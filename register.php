<?php 
ob_start();
if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}
// If user is already logged in, bounce them to home
if(isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Access | V3RDICT MARKET</title>
    
    <!-- TAILWIND CSS CONFIGURATION -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        void: '#02040a',      
                        deep: '#050a15',      
                        panel: '#0a1122',     
                        y2k: { blue: '#3d6bd9', light: '#5b8cff', dark: '#05123b', cyan: '#00f0ff', magenta: '#ff003c' },
                        ink: { white: '#f2f4f9', dim: '#aab2c5', faint: '#6b7385' },
                        success: '#22c55e',
                        error: '#ef4444',
                    },
                    fontFamily: {
                        display: ['Planet Kosmos', 'sans-serif'],
                        tech: ['Intranet', 'monospace'],
                        body: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="css/style.css">
</head>
 <!-- ==========================================================================
         3. CUSTOM Y2K CURSOR ELEMENTS
         ========================================================================== -->
    <div id="cursor-dot" class="cursor-dot hidden md:block"></div>
    <div id="cursor-ring" class="cursor-ring hidden md:block"></div>

<body class="antialiased bg-void text-ink-white min-h-screen flex items-center justify-center relative overflow-hidden">


    <!-- ATMOSPHERIC BACKGROUND SYSTEM -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-20%] left-[-10%] w-[50vw] h-[50vw] bg-y2k-blue/20 blur-[150px] rounded-full mix-blend-screen"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[40vw] h-[40vw] bg-[#a855f7]/10 blur-[120px] rounded-full mix-blend-screen"></div>
        <div class="y2k-grid opacity-30"></div>
        <div class="y2k-scanlines"></div>
        <canvas id="tech-particles" class="absolute inset-0 z-10 opacity-50"></canvas>
    </div>

    <!-- RETURN TO BASE LINK -->
    <a href="index.php" class="absolute top-8 left-8 z-50 flex items-center gap-2 font-tech text-xs tracking-[0.2em] text-ink-dim hover:text-white transition-colors group interactive">
        <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        ABORT INITIALIZATION
    </a>

    <!-- MAIN AUTHENTICATION CONTAINER -->
    <main class="relative z-20 w-full max-w-[1000px] mx-auto px-6 flex flex-col md:flex-row items-stretch min-h-[600px] shadow-[0_30px_80px_rgba(0,0,0,0.8)] rounded-2xl overflow-hidden border border-white/10 bg-[linear-gradient(160deg,rgba(255,255,255,0.03),rgba(255,255,255,0.01))] backdrop-blur-2xl">
        
        <!-- LEFT PANEL: LORE & BRANDING -->
        <div class="w-full md:w-5/12 bg-[#05070c] border-b md:border-b-0 md:border-r border-white/10 p-10 flex flex-col justify-between relative overflow-hidden group">
            <div class="absolute inset-0 bg-[url('assets/images/ping_me.jpg')] bg-cover bg-center opacity-20 mix-blend-overlay group-hover:scale-105 transition-transform duration-1000"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-void/80 to-void z-0"></div>
            
            <div class="relative z-10">
                <div class="transform-box mb-6 inline-flex">
                    <div class="bb-handle bb-tl"></div><div class="bb-handle bb-tc"></div><div class="bb-handle bb-tr"></div>
                    <div class="bb-handle bb-ml"></div><div class="bb-handle bb-mr"></div>
                    <div class="bb-handle bb-bl"></div><div class="bb-handle bb-bc"></div><div class="bb-handle bb-br"></div>
                    <span class="font-tech text-[9px] tracking-[0.3em] text-y2k-light uppercase">DNVR_SYS // ACCESS</span>
                </div>
                <h1 class="font-display text-4xl text-white tracking-wide leading-tight mb-4">V3RDICT<br>MARKET</h1>
                <p class="font-body text-xs font-light text-ink-dim leading-relaxed">
                    Identify your terminal. Enter credentials to access digital assets, project files, and creative resources. 
                </p>
            </div>

            <div class="relative z-10 mt-12 md:mt-0 space-y-2">
                <p class="font-tech text-[9px] tracking-widest text-ink-faint">DENVER REYES</p>
                <p class="font-tech text-[9px] tracking-widest text-success flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-success animate-pulse"></span> SYSTEM OPERATIONAL
                </p>
            </div>
        </div>

        <!-- RIGHT PANEL: FORMS -->
        <div class="w-full md:w-7/12 p-8 md:p-12 relative bg-panel flex flex-col justify-center">
            
            <!-- FORM TOGGLE TABS -->
            <div class="flex items-center gap-8 border-b border-white/10 mb-8 pb-4 relative">
                <button id="tab-login" class="auth-tab font-tech text-sm tracking-widest text-white transition-colors hover:text-y2k-light relative interactive" onclick="switchTab('login')">
                    SIGN IN
                    <div class="absolute -bottom-[17px] left-0 w-full h-[2px] bg-y2k-blue tab-indicator transition-all"></div>
                </button>
                <button id="tab-register" class="auth-tab font-tech text-sm tracking-widest text-ink-dim transition-colors hover:text-y2k-light relative interactive" onclick="switchTab('register')">
                    REGISTER
                    <div class="absolute -bottom-[17px] left-0 w-full h-[2px] bg-transparent tab-indicator transition-all"></div>
                </button>
            </div>

            <!-- LOGIN FORM -->
            <div id="login-form-container" class="form-section transition-opacity duration-300 opacity-100">
                <form action="process_auth.php" method="POST" class="space-y-5">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="space-y-2">
                        <label class="font-tech text-[10px] tracking-[0.2em] text-ink-dim uppercase">Email Address</label>
                        <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3.5 text-sm text-white font-body focus:outline-none focus:border-y2k-light focus:bg-white/10 transition-all interactive">
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <label class="font-tech text-[10px] tracking-[0.2em] text-ink-dim uppercase">Password</label>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3.5 text-sm text-white font-body focus:outline-none focus:border-y2k-light focus:bg-white/10 transition-all interactive pr-10">
                            <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-ink-dim hover:text-white interactive">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-y2k-blue border border-y2k-light text-white font-tech text-xs tracking-[0.2em] py-4 rounded-md shadow-[0_0_20px_rgba(61,107,217,0.3)] hover:bg-y2k-light hover:shadow-[0_0_30px_rgba(91,140,255,0.5)] transition-all interactive mt-6 flex justify-center items-center gap-2 group">
                        AUTHENTICATE
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>
            </div>

            <!-- REGISTER FORM -->
            <div id="register-form-container" class="form-section hidden opacity-0 transition-opacity duration-300">
                <form action="process_auth.php" method="POST" id="register-form" class="space-y-4">
                    <input type="hidden" name="action" value="register">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="font-tech text-[9px] tracking-[0.2em] text-ink-dim uppercase">First Name</label>
                            <input type="text" name="first_name" required class="w-full bg-white/5 border border-white/10 rounded-md px-3 py-3 text-sm text-white font-body focus:outline-none focus:border-[#a855f7] transition-all interactive">
                        </div>
                        <div class="space-y-1">
                            <label class="font-tech text-[9px] tracking-[0.2em] text-ink-dim uppercase">Last Name</label>
                            <input type="text" name="last_name" required class="w-full bg-white/5 border border-white/10 rounded-md px-3 py-3 text-sm text-white font-body focus:outline-none focus:border-[#a855f7] transition-all interactive">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="font-tech text-[9px] tracking-[0.2em] text-ink-dim uppercase">Terminal Email</label>
                        <input type="email" name="email" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3 text-sm text-white font-body focus:outline-none focus:border-[#a855f7] transition-all interactive">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="font-tech text-[9px] tracking-[0.2em] text-ink-dim uppercase">Password</label>
                            <div class="relative">
                                <input type="password" id="reg-password" name="password" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3 text-sm text-white font-body focus:outline-none focus:border-[#a855f7] transition-all interactive pr-10">
                                <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-ink-dim hover:text-white interactive">
                                    <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="font-tech text-[9px] tracking-[0.2em] text-ink-dim uppercase">Confirm Password</label>
                            <div class="relative">
                                <input type="password" id="reg-confirm" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3 text-sm text-white font-body focus:outline-none focus:border-[#a855f7] transition-all interactive pr-10">
                                <button type="button" class="toggle-password absolute inset-y-0 right-0 pr-3 flex items-center text-ink-dim hover:text-white interactive">
                                    <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Password Criteria -->
                    <div class="bg-void border border-white/5 rounded-md p-3 mt-2">
                        <p class="font-tech text-[8px] tracking-widest text-ink-faint mb-2">SECURITY REQUIREMENTS:</p>
                        <ul class="font-tech text-[9px] tracking-widest space-y-1 grid grid-cols-2">
                            <li id="req-len" class="text-error flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> 8+ CHARACTERS</li>
                            <li id="req-up" class="text-error flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> 1 UPPERCASE</li>
                            <li id="req-num" class="text-error flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> 1 NUMBER</li>
                            <li id="req-match" class="text-error flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> PASSWORDS MATCH</li>
                        </ul>
                    </div>

                    <button type="submit" id="reg-submit-btn" disabled class="w-full bg-white/5 border border-white/10 text-ink-dim font-tech text-xs tracking-[0.2em] py-4 rounded-md transition-all interactive mt-4 cursor-not-allowed flex justify-center items-center gap-2 group">
                        INITIALIZE PROFILE
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </button>
                </form>
            </div>

        </div>
    </main>

    <!-- TOAST NOTIFICATION SYSTEM -->
    <div id="toast-container" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 z-[9000] flex flex-col gap-3 pointer-events-none"></div>

    <!-- JAVASCRIPT ENGINE -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

        // --- EYE ICON TOGGLE LOGIC ---
            $(document).on('click', '.toggle-password', function(e) {
                e.preventDefault();
                let $input = $(this).siblings('input');
                let type = $input.attr('type') === 'password' ? 'text' : 'password';
                $input.attr('type', type);
                
                // Swap Eye Icon (Open vs Slashed)
                if (type === 'text') {
                    $(this).html('<svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>');
                } else {
                    $(this).html('<svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>');
                }
            });
            
            // 1. PHP Session Toasts
            <?php if(isset($_SESSION['toast_msg'])): ?>
                showToast("<?php echo addslashes($_SESSION['toast_msg']); ?>");
                <?php unset($_SESSION['toast_msg']); ?>
            <?php endif; ?>

            // --- VANILLA JS Y2K CURSOR ---
            const cursorDot = document.getElementById("cursor-dot");
            const cursorRing = document.getElementById("cursor-ring");
            let mouseX = window.innerWidth / 2, mouseY = window.innerHeight / 2;
            let ringX = mouseX, ringY = mouseY;
            
            document.addEventListener("mousemove", (e) => {
                mouseX = e.clientX; mouseY = e.clientY;
                if(cursorDot) { cursorDot.style.left = `${mouseX}px`; cursorDot.style.top = `${mouseY}px`; }
            });

            function renderCursor() {
                ringX += (mouseX - ringX) * 0.2; ringY += (mouseY - ringY) * 0.2;
                if(cursorRing) { cursorRing.style.left = `${ringX}px`; cursorRing.style.top = `${ringY}px`; }
                requestAnimationFrame(renderCursor);
            }
            requestAnimationFrame(renderCursor);

            function bindCursorHovers() {
                document.querySelectorAll('.interactive, a, button, input, textarea').forEach(el => {
                    el.removeEventListener('mouseenter', addHoverState);
                    el.removeEventListener('mouseleave', removeHoverState);
                    el.addEventListener('mouseenter', addHoverState);
                    el.addEventListener('mouseleave', removeHoverState);
                });
            }
            function addHoverState() { document.body.classList.add('cursor-hover'); }
            function removeHoverState() { document.body.classList.remove('cursor-hover'); }
            bindCursorHovers();

            function showToast(msg) {
                const toast = document.createElement('div');
                toast.className = 'bg-y2k-blue/90 backdrop-blur-md border border-y2k-light font-tech text-[10px] tracking-widest px-6 py-3 rounded-full text-white shadow-[0_0_20px_rgba(15,56,245,0.4)] transform translate-y-10 opacity-0 transition-all duration-300 flex items-center gap-2';
                toast.innerHTML = `<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> ${msg}`;
                document.getElementById('toast-container').appendChild(toast);
                setTimeout(() => { toast.classList.remove('translate-y-10', 'opacity-0'); toast.classList.add('translate-y-0', 'opacity-100'); }, 10);
                setTimeout(() => { toast.classList.remove('translate-y-0', 'opacity-100'); toast.classList.add('-translate-y-10', 'opacity-0'); setTimeout(() => toast.remove(), 300); }, 3000);
            }

            // 2. Auth Tab Switching Logic
            window.switchTab = function(tab) {
                $('.auth-tab').removeClass('text-white').addClass('text-ink-dim');
                $('.tab-indicator').removeClass('bg-y2k-blue bg-[#a855f7]').addClass('bg-transparent');
                $('.form-section').removeClass('opacity-100').addClass('opacity-0');

                setTimeout(() => {
                    $('.form-section').hide();
                    if(tab === 'login') {
                        $('#tab-login').removeClass('text-ink-dim').addClass('text-white');
                        $('#tab-login .tab-indicator').removeClass('bg-transparent').addClass('bg-y2k-blue');
                        $('#login-form-container').show();
                        setTimeout(() => $('#login-form-container').removeClass('opacity-0').addClass('opacity-100'), 10);
                    } else {
                        $('#tab-register').removeClass('text-ink-dim').addClass('text-white');
                        $('#tab-register .tab-indicator').removeClass('bg-transparent').addClass('bg-[#a855f7]');
                        $('#register-form-container').show();
                        setTimeout(() => $('#register-form-container').removeClass('opacity-0').addClass('opacity-100'), 10);
                    }
                }, 300);
            };

            // 3. Real-time Password Criteria Validation
            const $pw = $('#reg-password');
            const $conf = $('#reg-confirm');
            const $btn = $('#reg-submit-btn');

            const checkIcon = '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>';
            const crossIcon = '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';

            function validatePassword() {
                const val = $pw.val();
                const confVal = $conf.val();
                
                let vLen = val.length >= 8;
                let vUp = /[A-Z]/.test(val);
                let vNum = /[0-9]/.test(val);
                let vMatch = (val === confVal) && val.length > 0;

                // Update UI Colors and Icons
                $('#req-len').attr('class', vLen ? 'text-success flex items-center gap-1' : 'text-error flex items-center gap-1').html(`${vLen ? checkIcon : crossIcon} 8+ CHARACTERS`);
                $('#req-up').attr('class', vUp ? 'text-success flex items-center gap-1' : 'text-error flex items-center gap-1').html(`${vUp ? checkIcon : crossIcon} 1 UPPERCASE`);
                $('#req-num').attr('class', vNum ? 'text-success flex items-center gap-1' : 'text-error flex items-center gap-1').html(`${vNum ? checkIcon : crossIcon} 1 NUMBER`);
                $('#req-match').attr('class', vMatch ? 'text-success flex items-center gap-1' : 'text-error flex items-center gap-1').html(`${vMatch ? checkIcon : crossIcon} PASSWORDS MATCH`);

                // Enable Submit Button only if everything is perfect
                if(vLen && vUp && vNum && vMatch) {
                    $btn.removeAttr('disabled').removeClass('bg-white/5 border-white/10 text-ink-dim cursor-not-allowed').addClass('bg-[#a855f7] border-[#d8b4fe] text-white shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] cursor-pointer');
                    $btn.find('svg').removeClass('opacity-50');
                } else {
                    $btn.attr('disabled', 'disabled').removeClass('bg-[#a855f7] border-[#d8b4fe] text-white shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] cursor-pointer').addClass('bg-white/5 border-white/10 text-ink-dim cursor-not-allowed');
                    $btn.find('svg').addClass('opacity-50');
                }
            }

            $pw.on('input', validatePassword);
            $conf.on('input', validatePassword);

            // 4. Background Canvas Particles (Lightweight version)
            const canvas = document.getElementById('tech-particles');
            const ctx = canvas.getContext('2d');
            let w, h, particles;
            
            function initCanvas() {
                w = canvas.width = window.innerWidth;
                h = canvas.height = window.innerHeight;
                particles = Array.from({length: 40}, () => ({
                    x: Math.random() * w, y: Math.random() * h,
                    vx: (Math.random() - 0.5) * 0.5, vy: (Math.random() - 0.5) * 0.5,
                    size: Math.random() * 1.5
                }));
            }
            
            function animate() {
                ctx.clearRect(0, 0, w, h);
                ctx.fillStyle = 'rgba(91, 140, 255, 0.4)';
                particles.forEach(p => {
                    p.x += p.vx; p.y += p.vy;
                    if(p.x < 0 || p.x > w) p.vx *= -1;
                    if(p.y < 0 || p.y > h) p.vy *= -1;
                    ctx.beginPath(); ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2); ctx.fill();
                });
                requestAnimationFrame(animate);
            }
            initCanvas(); animate();
            window.addEventListener('resize', initCanvas);
        });
    </script>
</body>
</html>