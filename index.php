<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

<?php include 'includes/header.php'; ?>

    <!-- ==========================================================================
         6. HERO SECTION
         ========================================================================== -->
    <main class="flex-grow flex flex-col items-center w-full">
        
        <section class="hero-video-section">
            
            <!-- Video Background -->
            <video class="hero-video-bg" autoplay loop muted playsinline>
                <source src="assets/videos/dnvr-title.mp4" type="video/mp4">
            </video>
            
            <div class="hero-vignette"></div>

            <!-- Floating Portfolio PNG Overlay -->
            <img src="assets/img/bar.png" alt="Portfolio 26" class="hero-portfolio-png interactive">

            <!-- Main Hero Content -->
            <div class="relative z-20 flex flex-col items-center text-center max-w-[900px] px-6 mt-10">
                
                <div class="transform-box mb-8 reveal">
                    <div class="bb-handle bb-tl"></div><div class="bb-handle bb-tc"></div><div class="bb-handle bb-tr"></div>
                    <div class="bb-handle bb-ml"></div><div class="bb-handle bb-mr"></div>
                    <div class="bb-handle bb-bl"></div><div class="bb-handle bb-bc"></div><div class="bb-handle bb-br"></div>
                    <span class="font-tech text-sm tracking-[0.2em] text-y2k-light uppercase">V3RDICT MARKET</span>
                </div>
                
                <h1 class="font-display text-[3.5rem] md:text-[4.5rem] leading-[1.1] mb-6 text-white text-glow-blue reveal delay-100 relative">
                    MAKE SOMETHING<br>WORTH LOOKING AT.
                </h1>
                
                <p class="text-ink-dim font-light text-base md:text-lg max-w-2xl mx-auto mb-10 leading-relaxed reveal delay-200">
                    Digital assets, premium presets, responsive templates, and creative resources engineered for modern designers, creators, and visual storytellers.
                </p>

                <!-- Primary CTA -->
                <div class="flex flex-col sm:flex-row gap-5 reveal delay-300">
                    <button id="explore-btn" class="font-tech text-xs tracking-widest uppercase text-white bg-y2k-blue border border-y2k-light px-10 py-4 rounded-md shadow-[0_0_20px_rgba(61,107,217,0.4)] hover:bg-y2k-light hover:shadow-[0_0_30px_rgba(91,140,255,0.6)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 interactive group">
                        EXPLORE PRODUCTS
                        <svg class="w-4 h-4 transform group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    </button>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="hero-scroll-indicator interactive" id="scroll-indicator-btn">
                <span class="hero-scroll-text">SCROLL</span>
                <div class="scroll-chevron"></div>
                <div class="scroll-chevron"></div>
                <div class="scroll-chevron"></div>
            </div>
            
        </section>

        <!-- ==========================================================================
             7. FEATURED PRODUCTS (Single-Vendor Storefront)
             ========================================================================== -->
        <section id="featured-products" class="relative w-full max-w-[1400px] mx-auto px-6 py-24 z-10">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 reveal">
                <div>
                    <h2 class="font-display text-4xl md:text-5xl text-white mb-2">FEATURED ASSETS</h2>
                    <p class="font-tech text-xs tracking-widest text-y2k-light">DIGITAL GOODS // CREATIVE RESOURCES</p>
                </div>
                
                <!-- Category Filters -->
                <div class="flex flex-wrap gap-2 mt-6 md:mt-0 font-tech text-[10px] tracking-widest" id="product-filters">
                    <button class="filter-pill active interactive" data-filter="all">ALL</button>
                    <button class="filter-pill interactive" data-filter="graphics">GRAPHICS</button>
                    <button class="filter-pill interactive" data-filter="presets">PRESETS</button>
                    <button class="filter-pill interactive" data-filter="templates">TEMPLATES</button>
                    <button class="filter-pill interactive" data-filter="video">VIDEO</button>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="product-grid" id="product-grid">
                
                <!-- Product 1 -->
                <div class="product-card reveal product-item" data-category="graphics" data-id="v3-001" data-name="Y2K Poster Pack" data-price="199.00" data-desc="10 editable Photoshop poster templates inspired by early-2000s digital aesthetics. Includes high-res graphics and fully editable typography layers.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/y2k-poster-pack.jpg" alt="Y2K Poster Pack" class="w-full h-full object-cover">
                        <span class="product-category-tag">Graphics</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-y2k-dark to-void opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">Y2K</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Y2K Poster Pack</h3>
                        <p class="product-price">₱199.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card reveal delay-100 product-item" data-category="presets" data-id="v3-002" data-name="Midnight Blue Presets" data-price="129.00" data-desc="Professional Lightroom presets designed to give your photos a moody, cinematic, deep blue atmospheric tone. Perfect for night photography.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/midnight-blue-presets.jpg" alt="Midnight Blue Presets" class="w-full h-full object-cover">
                        <span class="product-category-tag">Presets</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 to-y2k-dark opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">LR</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Midnight Blue Presets</h3>
                        <p class="product-price">₱129.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card reveal delay-200 product-item" data-category="graphics" data-id="v3-003" data-name="Cyber Social Pack" data-price="149.00" data-desc="Complete social media kit featuring futuristic cyber layouts. Includes 15 feed posts and 15 story templates. Format: PSD.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/cyber-social-pack.jpg" alt="Cyber Social Pack" class="w-full h-full object-cover">
                        <span class="product-category-tag">Graphics</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-cyan-900 to-y2k-dark opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">CYBER</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Cyber Social Pack</h3>
                        <p class="product-price">₱149.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card reveal delay-300 product-item" data-category="presets" data-id="v3-004" data-name="Film Grain Pack" data-price="99.00" data-desc="Authentic 35mm and 16mm film grain overlays to give your digital designs and photos a raw, vintage texture.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/film-grain-pack.jpg" alt="Film Grain Pack" class="w-full h-full object-cover">
                        <span class="product-category-tag">Presets</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-gray-800 to-black opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">FILM</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Film Grain Pack</h3>
                        <p class="product-price">₱99.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="product-card reveal product-item" data-category="video" data-id="v3-005" data-name="Premiere Transitions" data-price="149.00" data-desc="Drag-and-drop Premiere Pro transitions including glitches, light leaks, and seamless zooms for dynamic editing.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/premiere-transitions.jpg" alt="Premiere Transitions" class="w-full h-full object-cover">
                        <span class="product-category-tag">Video</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-900 to-y2k-dark opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">PR</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Premiere Transitions</h3>
                        <p class="product-price">₱149.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="product-card reveal delay-100 product-item" data-category="templates" data-id="v3-006" data-name="IG Story Templates" data-price="129.00" data-desc="Minimalistic yet futuristic Instagram story layouts. 20 editable PSD files optimized for mobile engagement.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/ig-story-templates.jpg" alt="IG Story Templates" class="w-full h-full object-cover">
                        <span class="product-category-tag">Templates</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-pink-900 to-indigo-900 opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">IG</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">IG Story Templates</h3>
                        <p class="product-price">₱129.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 7 -->
                <div class="product-card reveal delay-200 product-item" data-category="video" data-id="v3-007" data-name="VHS Overlays" data-price="99.00" data-desc="Authentic 4K VHS static, tracking glitches, and date-time overlays to give your footage that nostalgic 90s camcorder feel.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/vhs-overlays.jpg" alt="VHS Overlays" class="w-full h-full object-cover">
                        <span class="product-category-tag">Video</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-gray-700 to-black opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">VHS</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">VHS Overlay Pack</h3>
                        <p class="product-price">₱99.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 8 -->
                <div class="product-card reveal delay-300 product-item" data-category="templates" data-id="v3-008" data-name="Event Poster Templates" data-price="199.00" data-desc="Gig and event poster templates. Bold typography setups, grid systems, and metallic textures ready for your event details.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/event-poster-templates.jpg" alt="Event Poster Templates" class="w-full h-full object-cover">
                        <span class="product-category-tag">Templates</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-red-900 to-black opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">GIG</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Event Posters</h3>
                        <p class="product-price">₱199.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 9 -->
                <div class="product-card reveal product-item" data-category="graphics" data-id="v3-009" data-name="Creator Icon Pack" data-price="79.00" data-desc="50+ minimalist, tech-inspired vector icons for UI design, web builds, and app interfaces. SVG and PNG formats included.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/creator-icon-pack.jpg" alt="Creator Icon Pack" class="w-full h-full object-cover">
                        <span class="product-category-tag">Graphics</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-y2k-dark opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">UI</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Creator Icon Pack</h3>
                        <p class="product-price">₱79.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 10 -->
                <div class="product-card reveal delay-100 product-item" data-category="graphics" data-id="v3-010" data-name="Cyber Gradients" data-price="99.00" data-desc="25 high-resolution abstract mesh gradients. Perfect as backgrounds for branding, web design, or digital presentations.">
                    <div class="product-img-wrapper view-product-trigger interactive">
                        <img src="assets/products/cyber-gradients.jpg" alt="Cyber Gradients" class="w-full h-full object-cover">
                        <span class="product-category-tag">Graphics</span>
                        <div class="absolute inset-0 bg-gradient-to-br from-cyan-400 to-y2k-dark opacity-90 transition-transform duration-700 hover:scale-110 flex items-center justify-center pointer-events-none">
                            <span class="font-display text-5xl text-white/10 select-none">MESH</span>
                        </div>
                    </div>
                    <div class="product-details">
                        <h3 class="product-title">Cyber Gradients</h3>
                        <p class="product-price">₱99.00</p>
                        <div class="flex gap-2 mt-auto">
                            <button class="btn-add-cart add-to-cart-btn interactive">ADD TO CART</button>
                            <button class="btn-add-cart w-auto px-4 view-product-trigger interactive" title="View Details">
                                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>

<?php include 'includes/footer.php'; ?>

    <!-- ==========================================================================
         9. MODALS & SLIDE-OUT OVERLAYS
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

    <!-- B. PRODUCT DETAILS MODAL (Matches image_cb1d41.png exactly) -->
    <div id="product-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[850px] bg-panel border border-white/15 rounded-2xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 flex flex-col md:flex-row overflow-hidden scale-95">
        
        <!-- Left: Image Area (Matches the dark 'IMG' box in reference) -->
        <div class="w-full md:w-1/2 bg-[#05070c] flex items-center justify-center relative min-h-[300px] border-b md:border-b-0 md:border-r border-white/5 overflow-hidden">
            <div id="pm-img-bg" class="absolute inset-0 opacity-20"></div>
            <span id="pm-img-text" class="font-display text-[5rem] text-white/10 relative z-10 select-none tracking-widest">IMG</span>
        </div>
        
        <!-- Right: Details Area (Matches the dark panel with blue price and button) -->
        <div class="w-full md:w-1/2 p-8 md:p-10 flex flex-col justify-center bg-[#0a1122] relative">
            <!-- Close Button (Top Right) -->
            <button class="close-modal-btn absolute top-5 right-5 w-8 h-8 bg-white/5 hover:bg-white/10 border border-white/10 rounded-full flex items-center justify-center text-ink-dim hover:text-white transition-colors interactive">
                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <span id="pm-category" class="font-tech text-[9px] text-y2k-light tracking-[0.2em] uppercase mb-2">CATEGORY</span>
            <h2 id="pm-title" class="font-body font-semibold text-3xl text-white mb-2 leading-tight tracking-wide">Product Title</h2>
            <p id="pm-price" class="font-tech text-2xl text-y2k-light mb-6">₱0.00</p>
            
            <p id="pm-desc" class="text-sm text-ink-dim leading-relaxed font-light mb-8">
                High quality digital asset for creative professionals. Includes fully editable layers and premium resolution elements.
            </p>
            
            <!-- Bullet Points matching reference -->
            <div class="space-y-2 font-tech text-[10px] tracking-widest text-ink-dim mb-8">
                <p>• INSTANT DOWNLOAD</p>
                <p>• SECURE CHECKOUT</p>
            </div>
            
            <!-- Full Width Blue Button -->
            <button id="pm-add-btn" class="w-full bg-y2k-blue hover:bg-y2k-light text-white font-tech text-xs tracking-widest py-4 rounded-xl shadow-[0_0_15px_rgba(61,107,217,0.3)] transition-all interactive">
                ADD TO CART
            </button>
        </div>
    </div>

    <!-- C. AUTHENTICATION MODAL -->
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

    <!-- D. CHECKOUT MODAL -->
    <div id="checkout-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[500px] bg-panel border border-white/15 rounded-xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 p-8 md:p-10 scale-95 flex flex-col">
        <button class="close-modal-btn absolute top-4 right-4 interactive text-ink-dim hover:text-white p-2"><svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        <h2 class="font-display text-3xl text-center text-white mb-2">CHECKOUT</h2>
        <p class="font-tech text-xl text-center text-y2k-light mb-8" id="checkout-total-display">TOTAL: ₱0.00</p>
        <div class="mb-8">
            <p class="font-tech text-[10px] tracking-widest text-ink-faint mb-3">SELECT PAYMENT METHOD (MOCK)</p>
            <div class="grid grid-cols-3 gap-3">
                <div class="payment-method bg-y2k-blue/20 border border-y2k-light rounded-md py-3 text-center font-tech text-xs text-white interactive cursor-pointer">GCASH</div>
                <div class="payment-method bg-white/5 border border-white/10 rounded-md py-3 text-center font-tech text-xs text-ink-dim interactive cursor-pointer hover:bg-white/10">MAYA</div>
                <div class="payment-method bg-white/5 border border-white/10 rounded-md py-3 text-center font-tech text-xs text-ink-dim interactive cursor-pointer hover:bg-white/10">CARD</div>
            </div>
        </div>
        <button id="final-place-order-btn" class="w-full bg-purple-ping text-white font-tech text-xs tracking-widest py-4 rounded-md shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] transition-all interactive">PLACE SECURE ORDER</button>
    </div>

    <!-- E. SUCCESS MODAL -->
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

    <!-- F. TOAST NOTIFICATION -->
    <div id="toast-container" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 z-toast flex flex-col gap-3 pointer-events-none"></div>

    <!-- ==========================================================================
         10. JAVASCRIPT LOGIC ENGINE
         Includes robust Event Delegation to fix the SVG click bugs.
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

            // Re-bindable hover states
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
            $('#explore-btn').on('click', () => {
                $('html, body').animate({ scrollTop: $('#featured-products').offset().top }, 50);
            });
            $('#scroll-indicator-btn').on('click', () => {
                $('html, body').animate({ scrollTop: $('#featured-products').offset().top }, 50);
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

            // --- 6. E-COMMERCE LOGIC (Strict Event Delegation for Bulletproof Clicks) ---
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

            // Product Filtering
            $('.filter-pill').on('click', function() {
                $('.filter-pill').removeClass('bg-white/10 border-white/20 text-white active').addClass('bg-transparent border-white/10 text-ink-dim');
                $(this).removeClass('bg-transparent border-white/10 text-ink-dim').addClass('bg-white/10 border-white/20 text-white active');
                
                const filter = $(this).data('filter');
                $('.product-item').each(function() {
                    $(this).css({'transition': 'none', 'opacity': '0', 'transform': 'scale(0.95)'});
                    if (filter === 'all' || $(this).data('category') === filter) {
                        $(this).css('display', 'flex');
                        this.offsetHeight; // force reflow
                        $(this).css({'transition': 'all 0.4s ease', 'opacity': '1', 'transform': 'scale(1)'});
                    } else {
                        $(this).css('display', 'none');
                    }
                });
            });

            // Add to Cart Delegation
            $(document).on('click', '.add-to-cart-btn', function(e) {
                e.preventDefault(); e.stopPropagation();
                const $card = $(this).closest('.product-item');
                cart.push({ id: $card.data('id'), name: $card.data('name'), price: $card.data('price') });
                updateCartStorage(); showToast('ASSET SECURED IN CART.');
            });

            // View Details Modal Delegation (FIXED BUG)
            $(document).on('click', '.view-product-trigger', function(e) {
                e.preventDefault(); e.stopPropagation();
                
                // Do not trigger if they clicked the Add to Cart button inside the wrapper
                if($(e.target).closest('.add-to-cart-btn').length > 0) return;

                const $card = $(this).closest('.product-item');
                const name = $card.data('name');
                const price = $card.data('price');
                const cat = $card.data('category');
                const desc = $card.data('desc');
                const id = $card.data('id');

                $('#pm-title').text(name);
                $('#pm-price').text(formatMoney(price));
                $('#pm-category').text(cat);
                $('#pm-desc').text(desc);

                // Set image placeholder based on category
                let bgClass = 'bg-gradient-to-br ';
                let bgText = 'IMG';
                if (cat === 'graphics') { bgClass += 'from-y2k-dark to-void'; bgText = 'GFX'; }
                else if (cat === 'presets') { bgClass += 'from-indigo-900 to-y2k-dark'; bgText = 'LR'; }
                else if (cat === 'video') { bgClass += 'from-purple-900 to-void'; bgText = 'PR'; }
                else { bgClass += 'from-pink-900 to-void'; bgText = 'TPL'; }
                
                $('#pm-img-bg').attr('class', `absolute inset-0 opacity-40 ${bgClass}`);
                $('#pm-img-text').text(bgText);

                // Clone and replace Add to Cart button to clear old events
                const $oldBtn = $('#pm-add-btn');
                const $newBtn = $oldBtn.clone(true);
                $oldBtn.replaceWith($newBtn);
                
                $newBtn.off('click').on('click', function() {
                    cart.push({ id, name, price }); updateCartStorage(); showToast('ASSET SECURED IN CART.'); closeModal();
                });

                openModal('product-modal');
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

            renderCart(); // Init
        });
    </script>
</body>
</html>