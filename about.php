<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About the Creator | V3RDICT MARKET</title>
    <meta name="description" content="Learn about Denver Reyes, the creator behind V3RDICT MARKET.">
    
    <!-- ==========================================================================
         1. TAILWIND CSS CDN & CORE CONFIGURATION
         Hardcoded dark colors in the config to guarantee no white-flash bugs.
         ========================================================================== -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        void: '#02040a',      /* Absolute deepest dark blue/black */
                        deep: '#050a15',      /* Secondary dark tone */
                        panel: '#0a1122',     /* Base color for solid panels */
                        
                        y2k: { 
                            blue: '#3d6bd9',  
                            light: '#5b8cff', 
                            dark: '#05123b',  
                            cyan: '#00f0ff',  
                            magenta: '#ff003c'
                        },
                        
                        ink: {
                            white: '#f2f4f9',
                            dim: '#aab2c5',
                            faint: '#6b7385'
                        },
                        
                        success: '#22c55e',
                        error: '#ef4444',
                    },
                    fontFamily: {
                        display: ['Planet Kosmos', 'sans-serif'],
                        tech: ['Intranet', 'monospace'],
                        body: ['Poppins', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow-blue': '0 0 30px rgba(61, 107, 217, 0.4)',
                        'glass': '0 8px 32px 0 rgba(0, 0, 0, 0.35)'
                    },
                    zIndex: {
                        'bg': '-100',
                        'particles': '-50',
                        'base': '1',
                        'nav': '100',
                        'modal': '1000',
                        'toast': '9000',
                        'cursor': '9999'
                    }
                }
            }
        }
    </script>

    <!-- ==========================================================================
         2. MASTER CSS LINK
         Strictly referencing your external style.css (no inline styles).
         ========================================================================== -->
    <link rel="stylesheet" href="css/style.css">
    
</head>

<?php include 'includes/header.php'; ?>

    <!-- ==========================================================================
         6. MAIN CONTENT WRAPPER
         ========================================================================== -->
    <main class="flex-grow flex flex-col items-center w-full pt-32 pb-20">
        
        <!-- HEADER SECTION -->
        <section class="relative w-full max-w-[1200px] mx-auto px-6 py-12 z-10 flex flex-col md:flex-row justify-between items-end border-b border-white/10 mb-16 reveal">
            <div>
                <div class="transform-box mb-6 inline-flex">
                    <div class="bb-handle bb-tl"></div><div class="bb-handle bb-tc"></div><div class="bb-handle bb-tr"></div>
                    <div class="bb-handle bb-ml"></div><div class="bb-handle bb-mr"></div>
                    <div class="bb-handle bb-bl"></div><div class="bb-handle bb-bc"></div><div class="bb-handle bb-br"></div>
                    <span class="font-tech text-xs tracking-widest text-y2k-light uppercase">USER_PROFILE</span>
                </div>
                <h1 class="font-display text-[3.5rem] md:text-[5rem] leading-[1] text-white text-glow-white mb-2">
                    THE CREATOR
                </h1>
            </div>
            <div class="mt-6 md:mt-0 text-right hidden md:block">
                <p class="font-tech text-[10px] tracking-[0.2em] text-ink-dim uppercase">SYS.ID // 08-2026-DR</p>
                <p class="font-tech text-[10px] tracking-[0.2em] text-y2k-light uppercase mt-1">STATUS: ONLINE</p>
            </div>
        </section>

        <!-- ==========================================================================
             7. PROFILE CONTENT (ELEVATED DESIGN BASED ON image_d865f4.jpg)
             ========================================================================== -->
        <section class="relative w-full max-w-[1000px] mx-auto px-6 z-10">
            
            <h2 class="font-display text-4xl md:text-5xl mb-8 text-white reveal drop-shadow-[0_0_15px_rgba(255,255,255,0.2)] tracking-wide">PROFILE</h2>

            <!-- ELEVATED PROFILE IMAGE BANNER -->
            <!-- Matches the sleek, mounted look with the floating Figma dot anchor -->
            <div class="relative w-full rounded-2xl border border-white/5 bg-[#050a15]/80 backdrop-blur-xl p-3 md:p-5 shadow-[0_30px_80px_rgba(0,0,0,0.8)] mb-20 reveal delay-100 interactive group">

                <!-- Inner Image Wrapper -->
                <div class="relative w-full overflow-hidden rounded-xl border border-white/10 bg-void shadow-inner">
                    <!-- Subtle hover glow behind the image for depth -->
                    <div class="absolute inset-0 bg-y2k-blue/20 blur-[60px] opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none z-0"></div>
                    
                    <!-- The Actual Image Reference (profile.png) -->
                    <img src="assets/img/profile.png" alt="Denver Reyes Profile" class="relative z-10 w-full h-auto object-cover transition-transform duration-700 ease-out group-hover:scale-[1.01]"
                         onerror="
                            this.onerror=null; 
                            this.src='assets/img/home.png'; 
                            if(this.naturalWidth === 0) { 
                                this.outerHTML='<div class=\'absolute inset-0 flex flex-col items-center justify-center text-ink-dim py-32\'><p class=\'font-tech text-xs tracking-widest uppercase mb-2\'>[IMAGE_NOT_FOUND]</p><p class=\'font-body text-xs\'>Please ensure profile.png is in the assets/img/ folder.</p></div>'; 
                            }">
                </div>
            </div>

            <!-- ABOUT ME TEXT -->
            <div class="mb-20 reveal">
                <h3 class="font-tech text-xl text-white tracking-widest mb-6">ABOUT ME</h3>
                <div class="space-y-6 font-body text-base md:text-lg font-light text-ink-white leading-relaxed max-w-4xl">
                    <p>
                        Hi, I'm Denver Reyes — a 2nd year BS Information Technology student at Polytechnic University of the Philippines - San Pedro Campus who lives at the intersection of code and creativity. I design things that look good and build things that work.
                    </p>
                    <p>
                        As a Multimedia Artist, I craft visuals, social media graphics, and video content that tells a story. As a Full-Stack Developer, I write clean, functional web applications from front to back. I believe the best digital experiences are ones where design and engineering are inseparable — and that's exactly the kind of work I love to make.
                    </p>
                    <p>
                        Outside of school, I freelance in graphic design and video editing, help drive the digital branding of student organizations, and keep sharpening my skills through real-world projects.
                    </p>
                </div>
            </div>

            <!-- SOFTWARES I USED (Individual Images) -->
            <div class="mb-24 reveal">
                <h3 class="font-tech text-xl text-white tracking-widest mb-6">SOFTWARES I USED</h3>
                
                <div class="flex flex-wrap items-center gap-3 md:gap-5 mt-6">
                    
                    <!-- Photoshop -->
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(49,168,255,0.4)] interactive bg-panel border border-white/10 flex items-center justify-center">
                        <img src="assets/icons/photoshop.png" alt="Photoshop" class="w-full h-full object-cover">
                    </div>

                    <!-- Illustrator -->
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(255,154,0,0.4)] interactive bg-panel border border-white/10 flex items-center justify-center">
                        <img src="assets/icons/illustrator.png" alt="Illustrator" class="w-full h-full object-cover">
                    </div>

                    <!-- Premiere Pro -->
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(234,119,255,0.4)] interactive bg-panel border border-white/10 flex items-center justify-center">
                        <img src="assets/icons/premiere.png" alt="Premiere Pro" class="w-full h-full object-cover">
                    </div>

                    <!-- After Effects -->
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(153,153,255,0.4)] interactive bg-panel border border-white/10 flex items-center justify-center">
                        <img src="assets/icons/after-effects.png" alt="After Effects" class="w-full h-full object-cover">
                    </div>

                    <!-- Canva -->
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(0,196,204,0.4)] interactive bg-panel border border-white/10 flex items-center justify-center">
                        <img src="assets/icons/canva.png" alt="Canva" class="w-full h-full object-cover">
                    </div>

                    <!-- Figma -->
                    <div class="w-12 h-12 md:w-14 md:h-14 rounded-xl overflow-hidden shadow-[0_10px_20px_rgba(0,0,0,0.4)] transition-transform duration-300 hover:-translate-y-2 hover:shadow-[0_15px_30px_rgba(242,78,30,0.4)] interactive bg-panel border border-white/10 flex items-center justify-center">
                        <img src="assets/icons/figma.png" alt="Figma" class="w-full h-full object-contain p-2">
                    </div>
                    
                </div>
            </div>

            <div class="w-full h-[1px] bg-white/10 mb-24 reveal"></div>

            <!-- ==========================================================================
                 8. V3RDICT MARKET EXPLANATION & PILLARS
                 ========================================================================== -->
            <div class="mb-20 reveal">
                <h3 class="font-display text-4xl text-y2k-light mb-6">THE V3RDICT MARKET</h3>
                <p class="font-body text-base md:text-lg font-light text-ink-dim leading-relaxed max-w-3xl mb-12">
                    V3RDICT MARKET was built as a central hub for my digital creative resources. It is a single-vendor marketplace offering affordable presets, high-end templates, graphics, and visual resources engineered specifically for the modern visual storyteller, student, and creator.
                </p>

                <!-- Core Pillars Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    
                    <div class="glass-panel p-8 flex flex-col items-start border-t-[3px] border-t-white hover:-translate-y-2 transition-transform duration-300 interactive group">
                        <div class="w-12 h-12 rounded-full bg-white/5 border border-white/20 flex items-center justify-center mb-6 group-hover:bg-white group-hover:text-black transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="font-display text-2xl text-white mb-3">DESIGN</h4>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            Creating striking visuals that communicate complex ideas simply. Supplying PSD templates and vector graphics for immediate deployment.
                        </p>
                    </div>

                    <div class="glass-panel p-8 flex flex-col items-start border-t-[3px] border-t-y2k-light hover:-translate-y-2 transition-transform duration-300 interactive group">
                        <div class="w-12 h-12 rounded-full bg-y2k-blue/10 border border-y2k-light/30 text-y2k-light flex items-center justify-center mb-6 group-hover:bg-y2k-light group-hover:text-void transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        </div>
                        <h4 class="font-display text-2xl text-white mb-3">EDIT</h4>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            Crafting meaningful, rhythmic video content. Distributing high-quality Lightroom presets, VHS overlays, and Premiere transitions.
                        </p>
                    </div>

                    <div class="glass-panel p-8 flex flex-col items-start border-t-[3px] border-t-y2k-blue hover:-translate-y-2 transition-transform duration-300 interactive group">
                        <div class="w-12 h-12 rounded-full bg-y2k-blue/20 border border-y2k-blue/50 text-y2k-blue flex items-center justify-center mb-6 group-hover:bg-y2k-blue group-hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <h4 class="font-display text-2xl text-white mb-3">BUILD</h4>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            Developing interactive digital experiences through modern web tech. Designing clean, functional UI structures that perform beautifully.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Return to Store CTA -->
            <div class="w-full flex justify-center mt-16 reveal">
                <a href="products.php" class="inline-flex items-center justify-center gap-3 bg-white/5 border border-white/20 text-white font-tech text-xs tracking-widest px-10 py-5 rounded-md hover:bg-white hover:text-black transition-all interactive group">
                    RETURN TO STOREFRONT
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

        </section>

    </main>

<?php include 'includes/footer.php'; ?>

    <!-- ==========================================================================
         10. MODALS & SLIDE-OUT OVERLAYS
         ========================================================================== -->
    <div id="modal-backdrop" class="modal-overlay fixed inset-0 bg-[#02040a]/90 backdrop-blur-md z-modal opacity-0 pointer-events-none transition-opacity duration-300 interactive cursor-pointer" title="Click to close"></div>

    <!-- A. CART DRAWER -->
    <div id="cart-drawer" class="drawer-right fixed top-0 right-[-100%] w-full max-w-[400px] h-full bg-panel border-l border-white/10 shadow-[-20px_0_50px_rgba(0,0,0,0.8)] z-[1001] transition-all duration-400 ease-out flex flex-col">
        <div class="p-6 border-b border-white/10 flex justify-between items-center bg-void">
            <h2 class="font-display text-2xl text-white tracking-widest">YOUR CART</h2>
            <button class="close-modal-btn text-ink-dim hover:text-white transition-colors interactive p-2">
                <svg class="w-6 h-6 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="cart-items-container" class="flex-grow p-6 overflow-y-auto flex flex-col gap-4"></div>
        <div class="p-6 border-t border-white/10 bg-void">
            <div class="flex justify-between items-center mb-6">
                <span class="font-tech text-xs tracking-widest text-ink-dim">SUBTOTAL</span>
                <span class="font-tech text-2xl text-y2k-light" id="cart-total">₱0.00</span>
            </div>
            <button id="checkout-trigger-btn" class="w-full bg-[#a855f7] text-white font-tech text-xs tracking-widest py-4 rounded-md shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] transition-all interactive flex justify-center items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                PROCEED TO CHECKOUT
            </button>
        </div>
    </div>

    <!-- B. AUTHENTICATION MODAL -->
    <div id="auth-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[450px] bg-panel border border-white/15 rounded-xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 p-8 md:p-10 scale-95 flex flex-col">
        <button class="close-modal-btn absolute top-4 right-4 interactive text-ink-dim hover:text-white p-2"><svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        <h2 class="font-display text-3xl text-center text-white mb-2">SYSTEM LOGIN</h2>
        <p class="font-tech text-[10px] tracking-[0.2em] text-center text-y2k-light mb-8">ACCESS YOUR LIBRARY</p>
        <form id="auth-form" class="space-y-4">
            <input type="email" placeholder="EMAIL ADDRESS" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3 text-sm text-white font-body focus:outline-none focus:border-y2k-light focus:bg-white/10 transition-all interactive placeholder-ink-faint">
            <input type="password" placeholder="PASSWORD" required class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-3 text-sm text-white font-body focus:outline-none focus:border-y2k-light focus:bg-white/10 transition-all interactive placeholder-ink-faint">
            <button type="submit" class="w-full bg-y2k-blue text-white font-tech text-xs tracking-widest py-4 rounded-md shadow-[0_0_15px_rgba(61,107,217,0.4)] hover:bg-y2k-light transition-all interactive mt-2">SIGN IN</button>
        </form>
        <p class="text-center font-tech text-[10px] tracking-widest text-ink-dim mt-6 cursor-pointer hover:text-white interactive dummy-link">CREATE NEW ACCOUNT</p>
    </div>

    <!-- C. CHECKOUT MODAL -->
    <div id="checkout-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[500px] bg-panel border border-white/15 rounded-xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 p-8 md:p-10 scale-95 flex flex-col">
        <button class="close-modal-btn absolute top-4 right-4 interactive text-ink-dim hover:text-white p-2"><svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        <h2 class="font-display text-3xl text-center text-white mb-2">CHECKOUT</h2>
        <p class="font-tech text-xl text-center text-y2k-light mb-8" id="checkout-total-display">TOTAL: ₱0.00</p>
        <div class="mb-8">
            <p class="font-tech text-[10px] tracking-widest text-ink-faint mb-3">SELECT PAYMENT METHOD (MOCK)</p>
            <div class="grid grid-cols-3 gap-3">
                <div class="payment-method bg-y2k-blue/20 border border-y2k-light rounded-md py-3 text-center font-tech text-xs text-white interactive cursor-pointer">GCASH</div>
                <div class="payment-method bg-white/5 border border-white/10 rounded-md py-3 text-center font-tech text-xs text-ink-dim interactive cursor-pointer hover:bg-white/10 hover:text-white">MAYA</div>
                <div class="payment-method bg-white/5 border border-white/10 rounded-md py-3 text-center font-tech text-xs text-ink-dim interactive cursor-pointer hover:bg-white/10 hover:text-white">CARD</div>
            </div>
        </div>
        <button id="final-place-order-btn" class="w-full bg-purple-ping text-white font-tech text-xs tracking-widest py-4 rounded-md shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] transition-all interactive">PLACE SECURE ORDER</button>
    </div>

    <!-- D. SUCCESS MODAL -->
    <div id="success-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[450px] bg-panel border border-success/50 rounded-xl shadow-[0_20px_60px_rgba(34,197,94,0.15)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 p-10 text-center scale-95 flex flex-col">
        <button class="close-modal-btn absolute top-4 right-4 interactive text-ink-dim hover:text-white p-2"><svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        <div class="w-20 h-20 rounded-full bg-success/20 border-2 border-success flex items-center justify-center mx-auto mb-6 text-success shadow-[0_0_20px_rgba(34,197,94,0.4)]">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="font-display text-3xl text-white mb-3">ORDER CONFIRMED</h2>
        <p class="text-sm text-ink-dim mb-6 font-light">Your digital products have been successfully added to your secure library.</p>
        <div class="bg-void border border-white/10 rounded-md py-3 px-4 mb-8 inline-block mx-auto">
            <p class="font-tech text-[10px] tracking-widest text-y2k-light">ORDER #VRD-2026-<span id="random-order-id"></span></p>
        </div>
        <button class="close-all-modals w-full bg-white/10 border border-white/20 text-white font-tech text-xs tracking-widest py-4 rounded-md hover:bg-white/20 transition-all interactive">VIEW MY LIBRARY</button>
    </div>

    <!-- E. TOAST NOTIFICATION -->
    <div id="toast-container" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 z-toast flex flex-col gap-3 pointer-events-none"></div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-[#02040a]/95 backdrop-blur-xl z-[1001] hidden flex-col justify-center items-center opacity-0 transition-opacity duration-300">
        <button id="close-mobile-menu" class="absolute top-8 right-8 text-white p-2 interactive hover:text-y2k-magenta">
            <svg class="w-8 h-8 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="flex flex-col space-y-8 font-tech text-2xl text-center tracking-[0.2em]">
            <a href="index.html" class="text-ink-dim hover:text-white transition-colors interactive">home</a>
            <a href="products.html" class="text-ink-dim hover:text-white transition-colors interactive">products</a>
            <a href="about.html" class="text-white hover:text-y2k-light transition-colors interactive">about</a>
            <a href="contact.html" class="text-ink-dim hover:text-white transition-colors interactive">support</a>
        </div>
    </div>


    <!-- ==========================================================================
         11. JAVASCRIPT LOGIC ENGINE
         Handles Cursor, Canvas Particles, Reveal, Cart state, and Modals.
         ========================================================================== -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            
            // --- 1. VANILLA JS Y2K CURSOR ---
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

            // --- 2. HTML5 CANVAS TECH PARTICLES ---
            const canvas = document.getElementById('tech-particles');
            if (canvas) {
                const ctx = canvas.getContext('2d');
                function resizeCanvas() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
                resizeCanvas();
                
                let pArray = [];
                class Particle {
                    constructor() {
                        this.x = Math.random() * canvas.width; this.y = Math.random() * canvas.height;
                        this.dx = (Math.random() - 0.5) * 0.4; this.dy = (Math.random() - 0.5) * 0.4;
                        this.size = Math.random() * 1.5 + 0.5; this.color = 'rgba(91, 140, 255, 0.4)';
                    }
                    draw() { ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2); ctx.fillStyle = this.color; ctx.fill(); }
                    update() {
                        if (this.x > canvas.width || this.x < 0) this.dx = -this.dx;
                        if (this.y > canvas.height || this.y < 0) this.dy = -this.dy;
                        this.x += this.dx; this.y += this.dy; this.draw();
                    }
                }
                
                function initParticles() {
                    pArray = [];
                    for (let i = 0; i < Math.floor((canvas.width * canvas.height) / 20000); i++) pArray.push(new Particle());
                }
                function connectParticles() {
                    for (let a = 0; a < pArray.length; a++) {
                        for (let b = a; b < pArray.length; b++) {
                            let dist = (pArray[a].x - pArray[b].x)**2 + (pArray[a].y - pArray[b].y)**2;
                            if (dist < (canvas.width/12) * (canvas.height/12)) {
                                ctx.strokeStyle = `rgba(15, 56, 245, ${(1 - dist/15000) * 0.5})`;
                                ctx.lineWidth = 0.5; ctx.beginPath();
                                ctx.moveTo(pArray[a].x, pArray[a].y); ctx.lineTo(pArray[b].x, pArray[b].y); ctx.stroke();
                            }
                        }
                    }
                }
                function animateParticles() {
                    requestAnimationFrame(animateParticles);
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    pArray.forEach(p => p.update()); connectParticles();
                }
                window.addEventListener('resize', () => { resizeCanvas(); initParticles(); });
                initParticles(); animateParticles();
            }

            // --- 3. UI REVEALS & NAVBAR ---
            function revealElements() {
                $('.reveal').each(function() {
                    if ($(this).offset().top < $(window).scrollTop() + $(window).height() - 50) {
                        $(this).addClass('active');
                    }
                });
            }
            $(window).on('scroll', revealElements); revealElements();
            
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 80) {
                    $('#navbar').addClass('scrolled py-4').removeClass('py-6');
                } else {
                    $('#navbar').removeClass('scrolled py-4').addClass('py-6');
                }
            });

            // Mobile Menu Toggle
            $('#mobile-menu-btn').on('click', function() {
                $('#mobile-menu-overlay').css('display', 'flex');
                setTimeout(() => $('#mobile-menu-overlay').removeClass('opacity-0').addClass('opacity-100'), 10);
                $('body').css('overflow', 'hidden');
            });
            $('#close-mobile-menu').on('click', function() {
                $('#mobile-menu-overlay').removeClass('opacity-100').addClass('opacity-0');
                setTimeout(() => $('#mobile-menu-overlay').css('display', 'none'), 300);
                $('body').css('overflow', 'auto');
            });

            // --- 4. TOAST NOTIFICATIONS ---
            const toastContainer = document.getElementById('toast-container');
            function showToast(msg) {
                const toast = document.createElement('div');
                toast.className = 'bg-y2k-blue/90 backdrop-blur-md border border-y2k-light font-tech text-[10px] tracking-widest px-6 py-3 rounded-full text-white shadow-[0_0_20px_rgba(15,56,245,0.4)] transform translate-y-10 opacity-0 transition-all duration-300 flex items-center gap-2';
                toast.innerHTML = `<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> ${msg}`;
                toastContainer.appendChild(toast);
                setTimeout(() => { toast.classList.remove('translate-y-10', 'opacity-0'); toast.classList.add('translate-y-0', 'opacity-100'); }, 10);
                setTimeout(() => { toast.classList.remove('translate-y-0', 'opacity-100'); toast.classList.add('-translate-y-10', 'opacity-0'); setTimeout(() => toast.remove(), 300); }, 3000);
            }

            // --- 5. MODAL SYSTEM ---
            const $backdrop = $('#modal-backdrop');
            let activeModal = null;

            function openModal(id) {
                const $modal = $('#' + id);
                if (!$modal.length) return;
                $backdrop.removeClass('opacity-0 pointer-events-none').addClass('opacity-100 pointer-events-auto');
                
                if ($modal.hasClass('drawer-right')) {
                    $modal.css('right', '0');
                } else {
                    $modal.removeClass('opacity-0 pointer-events-none scale-95').addClass('opacity-100 pointer-events-auto scale-100');
                }
                $('body').css('overflow', 'hidden');
                activeModal = $modal;
            }

            function closeModal() {
                if (!activeModal) return;
                $backdrop.removeClass('opacity-100 pointer-events-auto').addClass('opacity-0 pointer-events-none');
                
                if (activeModal.hasClass('drawer-right')) {
                    activeModal.css('right', '-100%');
                } else {
                    activeModal.removeClass('opacity-100 pointer-events-auto scale-100').addClass('opacity-0 pointer-events-none scale-95');
                }
                $('body').css('overflow', 'auto');
                activeModal = null;
            }

            $backdrop.on('click', closeModal);
            $(document).on('click', '.close-modal-btn, .close-all-modals', closeModal);
            $(document).on('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
            
            $('#cart-trigger').on('click', () => openModal('cart-drawer'));
            $('#auth-trigger').on('click', () => {
                if(localStorage.getItem('v3rdict_user')) showToast('REDIRECTING TO SECURE PROFILE...');
                else openModal('auth-modal');
            });

            // Auth Mock
            $('#auth-form').on('submit', function(e) {
                e.preventDefault();
                localStorage.setItem('v3rdict_user', 'active');
                $('#auth-btn-text').text('MY ACCOUNT');
                closeModal(); showToast('LOGIN SUCCESSFUL. WELCOME BACK.');
            });
            if (localStorage.getItem('v3rdict_user')) $('#auth-btn-text').text('MY ACCOUNT');

            $(document).on('click', '.dummy-link', function(e) {
                e.preventDefault(); showToast('DEVELOPMENT MODE: Link disabled.');
            });

            // --- 6. E-COMMERCE CART LOGIC (Persistent across pages) ---
            let cart = JSON.parse(localStorage.getItem('v3rdict_cart')) || [];
            const formatMoney = (num) => '₱' + parseFloat(num).toFixed(2);

            function updateCartStorage() { localStorage.setItem('v3rdict_cart', JSON.stringify(cart)); renderCart(); }

            function renderCart() {
                const $container = $('#cart-items-container');
                $container.empty();
                let total = 0;
                
                if (cart.length === 0) {
                    $container.html('<p class="text-ink-dim text-sm text-center mt-10 font-light">Your cart is empty. Explore the market.</p>');
                    $('#cart-badge').addClass('scale-0');
                    $('#checkout-trigger-btn').prop('disabled', true);
                } else {
                    $('#cart-badge').text(cart.length).removeClass('scale-0');
                    $('#checkout-trigger-btn').prop('disabled', false);
                    
                    cart.forEach((item, index) => {
                        total += parseFloat(item.price);
                        $container.append(`
                            <div class="flex justify-between items-center bg-white/5 p-4 rounded-lg border border-white/10">
                                <div><h4 class="font-display text-sm text-white tracking-wide">${item.name}</h4><p class="font-tech text-[10px] tracking-widest text-y2k-light mt-1">${formatMoney(item.price)}</p></div>
                                <button class="remove-item-btn text-ink-faint hover:text-error transition-colors p-2 interactive" data-index="${index}"><svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </div>
                        `);
                    });
                }
                const fTotal = formatMoney(total);
                $('#cart-total').text(fTotal);
                $('#checkout-total-display').text(`TOTAL: ${fTotal}`);
                bindCursorHovers();
            }

            // Remove from cart
            $(document).on('click', '.remove-item-btn', function() {
                cart.splice($(this).data('index'), 1); updateCartStorage();
            });

            // Checkout Logic
            $('#checkout-trigger-btn').on('click', function() {
                if (cart.length > 0) { closeModal(); setTimeout(() => openModal('checkout-modal'), 350); }
            });

            $('.payment-method').on('click', function() {
                $('.payment-method').removeClass('bg-y2k-blue/20 border-y2k-light text-white').addClass('bg-white/5 border-white/10 text-ink-dim hover:bg-white/10 hover:text-white');
                $(this).removeClass('bg-white/5 border-white/10 text-ink-dim hover:bg-white/10 hover:text-white').addClass('bg-y2k-blue/20 border-y2k-light text-white');
            });

            $('#final-place-order-btn').on('click', function() {
                $('#random-order-id').text(Math.floor(1000 + Math.random() * 9000));
                cart = []; updateCartStorage(); closeModal(); setTimeout(() => openModal('success-modal'), 350);
            });

            renderCart(); // Initialize cart data on load
        });
    </script>
</body>
</html>