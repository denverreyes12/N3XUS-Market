<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support & Contact | V3RDICT MARKET</title>
    <meta name="description" content="Contact V3RDICT MARKET support. Have questions about an order or digital product? Ping us here.">
    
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
    <section class="relative w-full max-w-[1200px] mx-auto px-6 py-12 z-10 text-center reveal">
        <div class="transform-box mb-6 inline-flex">
            <div class="bb-handle bb-tl"></div><div class="bb-handle bb-tc"></div><div class="bb-handle bb-tr"></div>
            <div class="bb-handle bb-ml"></div><div class="bb-handle bb-mr"></div>
            <div class="bb-handle bb-bl"></div><div class="bb-handle bb-bc"></div><div class="bb-handle bb-br"></div>
            <span class="font-tech text-xs tracking-widest text-y2k-light uppercase">PING_ME // SUPPORT</span>
        </div>
        <h1 class="font-display text-[3rem] md:text-[5rem] leading-[1] text-white text-glow-white mb-6">
            HAVE A QUESTION?
        </h1>
        <p class="font-body text-base md:text-lg font-light text-ink-dim max-w-2xl mx-auto">
            Questions about a digital product, order history, or looking for a custom creative collaboration? Drop a transmission below.
        </p>
    </section>

    <!-- CONTACT FORM POST TO DATABASE -->
    <section class="relative w-full max-w-[1100px] mx-auto px-6 z-10 mb-24">
        
        <div class="glass-panel w-full rounded-2xl p-6 md:p-10 flex flex-col md:flex-row gap-10 reveal shadow-[0_20px_60px_rgba(0,0,0,0.6)] border-t-[3px] border-t-y2k-blue bg-[linear-gradient(160deg,rgba(255,255,255,0.03),rgba(255,255,255,0.01))] backdrop-blur-2xl">
            
            <!-- Left: Form Area -->
            <div class="w-full md:w-1/2 flex flex-col justify-center">
                <h2 class="font-body text-2xl md:text-3xl font-semibold mb-3 text-white tracking-wide">Initiate Contact.</h2>
                <p class="font-body text-sm text-ink-dim mb-8 font-light leading-relaxed">
                    Complete the data fields below. Our system will log your request and reply to your provided terminal address within 24 hours.
                </p>

                <!-- REAL FORM SUBMISSION (Posts to process_contact.php) -->
                <form action="process_contact.php" method="POST" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- ADDED name="name" -->
                        <input type="text" name="name" placeholder="YOUR NAME" class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-4 text-sm text-white font-tech tracking-widest focus:outline-none focus:border-y2k-light transition-all interactive" required>
                        <input type="text" name="order_number" placeholder="ORDER # (OPTIONAL)" class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-4 text-sm text-white font-tech tracking-widest focus:outline-none focus:border-y2k-light transition-all interactive">
                    </div>
                    <!-- ADDED name="email" -->
                    <input type="email" name="email" placeholder="EMAIL ADDRESS" class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-4 text-sm text-white font-tech tracking-widest focus:outline-none focus:border-y2k-light transition-all interactive" required>
                    <!-- ADDED name="subject" -->
                    <input type="text" name="subject" placeholder="SUBJECT / INQUIRY TYPE" class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-4 text-sm text-white font-tech tracking-widest focus:outline-none focus:border-y2k-light transition-all interactive" required>
                    
                    <!-- ADDED name="message" -->
                    <textarea name="message" placeholder="MESSAGE BODY..." rows="5" class="w-full bg-white/5 border border-white/10 rounded-md px-4 py-4 text-sm text-white font-body font-light focus:outline-none focus:border-y2k-light transition-all interactive resize-none" required></textarea>
                    
                    <button type="submit" class="w-full bg-[#a855f7] border border-[#d8b4fe] text-white font-tech text-xs tracking-[0.2em] py-5 rounded-md shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] transition-all interactive flex justify-center items-center gap-3 mt-4 group">
                        SEND TRANSMISSION
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>
            </div>

                <!-- Right: Image Panel matching ping_me.jpg -->
                <div class="w-full md:w-1/2 rounded-xl overflow-hidden relative border border-white/10 hidden md:block group interactive cursor-pointer bg-void flex items-center justify-center">
                    
                    <div class="absolute inset-0 bg-y2k-blue/20 mix-blend-overlay group-hover:bg-y2k-blue/0 transition-colors duration-500 z-10 pointer-events-none"></div>
                    
                    <!-- Fallback mechanism using standard DOM events -->
                    <img src="assets/img/ping.jpg" alt="V3RDICT Support" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 relative z-0"
                         onerror="
                            this.onerror=null; 
                            this.src='assets/img/ping.jpg'; 
                            if(this.naturalWidth === 0) { 
                                this.outerHTML='<div class=\'absolute inset-0 flex flex-col items-center justify-center text-y2k-blue/50\'><span class=\'font-display text-[8rem] opacity-30 select-none\'>DNVR</span></div>'; 
                            }">
                    
                    <!-- Gradient overlay and text -->
                    <div class="absolute inset-0 bg-gradient-to-t from-void via-void/50 to-transparent z-20 pointer-events-none opacity-80 group-hover:opacity-60 transition-opacity"></div>
                    
                    <div class="absolute bottom-0 left-0 w-full p-8 z-30 pointer-events-none">
                        <h3 class="font-display text-3xl text-white tracking-wide mb-1 drop-shadow-lg">SYSTEM SUPPORT</h3>
                        <p class="font-tech text-[10px] text-y2k-light tracking-[0.2em] drop-shadow-md">DIGITAL RESOURCES & COLLABORATION</p>
                        <!-- Tiny decorative tech square -->
                        <div class="absolute bottom-8 right-8 w-2 h-2 bg-y2k-light shadow-[0_0_10px_#5b8cff] animate-pulse"></div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ==========================================================================
             8. FREQUENTLY ASKED QUESTIONS (Accordion)
             Added to provide high value, fill out the support page contextually, and bulk HTML structure.
             ========================================================================== -->
        <section class="relative w-full max-w-[900px] mx-auto px-6 z-10 mb-20 reveal delay-200">
            
            <div class="text-center mb-10">
                <h2 class="font-display text-3xl md:text-4xl text-white mb-2">FAQ</h2>
                <p class="font-tech text-xs tracking-widest text-ink-dim uppercase">Frequently Asked Questions</p>
            </div>

            <div class="flex flex-col gap-4">
                
                <!-- FAQ Item 1 -->
                <div class="glass-panel border border-white/10 rounded-lg overflow-hidden transition-all duration-300 bg-white/[0.02] interactive faq-item">
                    <button class="faq-btn w-full text-left p-6 flex justify-between items-center focus:outline-none">
                        <span class="font-body text-base font-medium text-white tracking-wide">How do I access my digital downloads?</span>
                        <svg class="w-5 h-5 text-y2k-light transform transition-transform duration-300 faq-icon pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-6">
                        <div class="w-full h-[1px] bg-white/10 mb-4"></div>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            Immediately after a successful checkout, your digital assets will be added to your secure library. Simply click on <strong>"MY ACCOUNT"</strong> in the top navigation, navigate to your purchases, and click the download button next to your items. You will also receive an email receipt with direct backup links.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="glass-panel border border-white/10 rounded-lg overflow-hidden transition-all duration-300 bg-white/[0.02] interactive faq-item">
                    <button class="faq-btn w-full text-left p-6 flex justify-between items-center focus:outline-none">
                        <span class="font-body text-base font-medium text-white tracking-wide">What is the licensing agreement for templates?</span>
                        <svg class="w-5 h-5 text-y2k-light transform transition-transform duration-300 faq-icon pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-6">
                        <div class="w-full h-[1px] bg-white/10 mb-4"></div>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            All templates, presets, and graphical elements purchased from V3RDICT MARKET come with a standard commercial license. You may use these assets in personal and commercial client projects indefinitely. However, you are strictly prohibited from reselling, redistributing, or repackaging the raw source files (e.g., PSDs, PRPROJ files).
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="glass-panel border border-white/10 rounded-lg overflow-hidden transition-all duration-300 bg-white/[0.02] interactive faq-item">
                    <button class="faq-btn w-full text-left p-6 flex justify-between items-center focus:outline-none">
                        <span class="font-body text-base font-medium text-white tracking-wide">What software do I need to use the presets?</span>
                        <svg class="w-5 h-5 text-y2k-light transform transition-transform duration-300 faq-icon pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-6">
                        <div class="w-full h-[1px] bg-white/10 mb-4"></div>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            Our product pages specify software requirements in the description. Generally:
                            <br><br>
                            <span class="text-y2k-light font-medium">• Graphics/Templates:</span> Adobe Photoshop CC or newer.<br>
                            <span class="text-y2k-light font-medium">• Presets:</span> Adobe Lightroom Classic, CC, or Mobile.<br>
                            <span class="text-y2k-light font-medium">• Video Transitions:</span> Adobe Premiere Pro CC 2021 or newer.<br>
                            <span class="text-y2k-light font-medium">• Overlays:</span> Any video editing software supporting blend modes (Premiere, Final Cut, Resolve, After Effects).
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="glass-panel border border-white/10 rounded-lg overflow-hidden transition-all duration-300 bg-white/[0.02] interactive faq-item">
                    <button class="faq-btn w-full text-left p-6 flex justify-between items-center focus:outline-none">
                        <span class="font-body text-base font-medium text-white tracking-wide">Do you offer refunds on digital goods?</span>
                        <svg class="w-5 h-5 text-y2k-light transform transition-transform duration-300 faq-icon pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="faq-content hidden px-6 pb-6">
                        <div class="w-full h-[1px] bg-white/10 mb-4"></div>
                        <p class="font-body text-sm font-light text-ink-dim leading-relaxed">
                            Due to the irrevocable nature of digital goods, we generally do not offer refunds once a product has been downloaded. However, if a file is corrupted, malfunctions, or significantly misrepresents its description, please use the contact form above and we will provide a fix or a full refund within 14 days of purchase.
                        </p>
                    </div>
                </div>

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
        <button class="close-modal-btn absolute top-4 right-4 interactive text-ink-dim hover:text-white p-2"><svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></button>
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
         Includes robust Event Delegation, Particles, Modals, Cart, and new Contact/FAQ logic.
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
                document.querySelectorAll('.interactive, a, button, input, textarea, select').forEach(el => {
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

            // Remove from cart delegation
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


            // --- 7. CONTACT FORM & FAQ LOGIC ---
            
            // Handle Contact Form Submission
            $('#contact-page-form').on('submit', function(e) {
                e.preventDefault();
                showToast('TRANSMISSION SUCCESSFUL. WE WILL BE IN TOUCH.');
                this.reset();
            });

            // FAQ Accordion Logic
            $('.faq-btn').on('click', function() {
                const $item = $(this).parent();
                const $content = $(this).siblings('.faq-content');
                const $icon = $(this).find('.faq-icon');
                
                // Toggle current
                if ($content.is(':visible')) {
                    $content.slideUp(300);
                    $icon.removeClass('rotate-180 text-white').addClass('text-y2k-light');
                    $item.removeClass('bg-white/5 border-white/20').addClass('bg-white/[0.02] border-white/10');
                } else {
                    // Slide up all other open FAQs
                    $('.faq-content').slideUp(300);
                    $('.faq-icon').removeClass('rotate-180 text-white').addClass('text-y2k-light');
                    $('.faq-item').removeClass('bg-white/5 border-white/20').addClass('bg-white/[0.02] border-white/10');
                    
                    // Slide down clicked FAQ
                    $content.slideDown(300);
                    $icon.addClass('rotate-180 text-white').removeClass('text-y2k-light');
                    $item.addClass('bg-white/5 border-white/20').removeClass('bg-white/[0.02] border-white/10');
                }
            });

        });
    </script>
</body>
</html>