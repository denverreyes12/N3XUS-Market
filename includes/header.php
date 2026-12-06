<?php 
// Start Output Buffering to prevent layout-breaking errors
ob_start(); 

if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}

// Get the current page name to highlight the active menu item
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<!-- THE HTML STRUCTURE IS NOW FIXED (HTML -> HEAD -> BODY) -->
<html lang="en" class="scroll-smooth" style="overflow-x: hidden !important;">
<head>
    <meta charset="UTF-8">
    <!-- THIS VIEWPORT TAG IS REQUIRED FOR MOBILE RESPONSIVENESS -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>V3RDICT MARKET</title>
    <meta name="description" content="V3RDICT MARKET - Digital assets, presets, templates, and creative resources for visual storytellers.">
    
    <!-- ==========================================================================
         1. TAILWIND CSS CDN & CORE CONFIGURATION
         ========================================================================== -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        void: '#05070c',      /* Absolute deepest dark blue/black */
                        deep: '#0a0e18',      /* Secondary dark tone */
                        panel: '#0d1220',     /* Base color for solid panels */
                        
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
         2. LINK TO YOUR EXTERNAL CSS FILE
         ========================================================================== -->
    <link rel="stylesheet" href="css/style.css">
    
</head>

<body class="antialiased bg-void text-ink-white min-h-screen flex flex-col relative overflow-x-hidden" style="overflow-x: hidden !important;">

    <!-- ==========================================================================
         3. CUSTOM Y2K CURSOR ELEMENTS
         ========================================================================== -->
    <div id="cursor-dot" class="cursor-dot hidden md:block"></div>
    <div id="cursor-ring" class="cursor-ring hidden md:block"></div>

    <!-- ==========================================================================
         4. ATMOSPHERIC BACKGROUND SYSTEM
         ========================================================================== -->
    <div class="atmosphere-wrapper">
        <div class="atmosphere-glow-core"></div>
        <div class="y2k-grid"></div>
        <div class="y2k-scanlines"></div>
        <div class="atmosphere-noise"></div>
    </div>
    
    <canvas id="tech-particles" class="fixed inset-0 z-particles pointer-events-none opacity-40"></canvas>

    <!-- ==========================================================================
         5. TOP NAVIGATION BAR
         ========================================================================== -->
    <header id="navbar" class="nav-wrapper w-full">
        <!-- Added px-4 md:px-6 to ensure mobile padding -->
        <nav class="nav-container relative w-full flex justify-between items-center px-4 md:px-6 h-20">
            
            <!-- LEFT: Logo -->
            <div class="flex-1 flex justify-start z-20">
                <a href="index.php" class="nav-brand interactive">
                    V3RDICT
                </a>
            </div>

            <!-- CENTER: Dynamic Active Pills (Hidden on Mobile) -->
            <div class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 z-50 hidden md:flex">
                <div class="nav-pill-group interactive">
                    <a href="index.php" class="nav-item <?= ($current_page == 'index.php') ? 'active' : '' ?>">home</a>
                    <a href="products.php" class="nav-item <?= ($current_page == 'products.php') ? 'active' : '' ?>">products</a>
                    <a href="about.php" class="nav-item <?= ($current_page == 'about.php') ? 'active' : '' ?>">about</a>
                    <a href="contact.php" class="nav-item <?= ($current_page == 'contact.php') ? 'active' : '' ?>">support</a>
                </div>
            </div>

            <!-- RIGHT: Action Buttons (MOBILE RESPONSIVE) -->
            <div class="flex-1 flex justify-end items-center gap-2 md:gap-4 z-20">
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    
                    <!-- LOGGED IN DROPDOWN (Added tabindex="0" for mobile tap support) -->
                    <div class="relative group pb-4 -mb-4" tabindex="0">
                        <button class="store-action-btn flex items-center gap-1 md:gap-2 interactive hover:bg-white/10 border-white/20 cursor-pointer px-3 md:px-5">
                            <!-- Text hides on very small screens, truncates if name is long -->
                            <span class="uppercase tracking-widest text-[9px] md:text-[10px] font-tech text-y2k-light truncate max-w-[50px] md:max-w-[100px]">HI, <?= htmlspecialchars($_SESSION['user_fname'] ?? 'USER'); ?></span>
                            <svg class="w-3 h-3 text-ink-dim" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        
                        <!-- Dropdown Content -->
                        <div class="absolute right-0 top-full mt-2 w-40 md:w-48 bg-panel border border-white/10 rounded-md shadow-[0_10px_40px_rgba(0,0,0,0.8)] flex-col z-[1002] py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 flex">
                            <a href="#" class="px-4 py-3 text-xs font-tech tracking-widest text-ink-white hover:text-y2k-light hover:bg-white/5 interactive dummy-link transition-colors">MY PROFILE</a>
                            <div class="h-[1px] w-full bg-white/10 my-1"></div>
                            <!-- Logout Link -->
                            <a href="logout.php" class="px-4 py-3 text-xs font-tech tracking-widest text-error hover:bg-error/10 interactive transition-colors">LOG OUT</a>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- GUEST: Link directly to register.php -->
                    <!-- Removed hidden class so mobile users can log in, but hid the text to save space -->
                    <a href="register.php" class="store-action-btn flex items-center gap-2 interactive px-3 md:px-5">
                        <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="hidden md:inline font-tech text-[10px]">SIGN IN</span>
                    </a>
                <?php endif; ?>
                
                <!-- CART BUTTON -->
                <button id="cart-trigger" class="store-action-btn interactive relative px-3 md:px-5">
                    <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="hidden md:inline font-tech text-[10px]">CART</span>
                    <!-- Badge adjusted for mobile scaling -->
                    <div id="cart-badge" class="cart-badge scale-0 transition-transform duration-300 pointer-events-none absolute -top-2 -right-2 md:-top-1 md:-right-1">0</div>
                </button>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-white p-2 focus:outline-none interactive ml-1">
                    <svg class="w-6 h-6 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </nav>
    </header>