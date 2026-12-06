<!-- ==========================================================================
         8. FULL FOOTER
         ========================================================================== -->
    <footer class="w-full bg-void border-t border-white/10 pt-16 pb-8 px-6 mt-10 z-10 relative">
        <div class="max-w-[1400px] mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 mb-16">
            <div class="col-span-1 md:col-span-2">
                <h2 class="font-display text-4xl mb-4 text-white">V3RDICT</h2>
                <p class="text-ink-dim text-sm max-w-sm leading-loose">A digital creative marketplace offering affordable presets, templates, graphics, and visual resources. Built by Denver Reyes, an IT Student & Multimedia Creative.</p>
            </div>
            <div>
                <h4 class="font-tech text-xs tracking-widest text-white mb-6">MARKETPLACE</h4>
                <ul class="space-y-3 font-body text-sm text-ink-dim">
                    <li><a href="products.php" class="hover:text-y2k-light transition-colors interactive">All Products</a></li>
                    <li><a href="#" class="hover:text-y2k-light transition-colors interactive dummy-link">License Details</a></li>
                    <li><a href="#" class="hover:text-y2k-light transition-colors interactive dummy-link">My Account</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-tech text-xs tracking-widest text-white mb-6">SUPPORT</h4>
                <ul class="space-y-3 font-body text-sm text-ink-dim">
                    <li><a href="contact.php" class="hover:text-y2k-light transition-colors interactive">Contact Us</a></li>
                    <li><a href="about.php" class="hover:text-y2k-light transition-colors interactive">About the Creator</a></li>
                    <li><a href="#" class="hover:text-y2k-light transition-colors interactive dummy-link">FAQ</a></li>
                </ul>
            </div>
        </div>
        <div class="max-w-[1400px] mx-auto border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="font-tech text-[10px] tracking-widest text-ink-faint">© 2026 DENVER REYES. ALL SYSTEMS OPERATIONAL.</p>
        </div>
    </footer>

    <!-- ==========================================================================
         9. MODALS & SLIDE-OUT OVERLAYS
         ========================================================================== -->
    <div id="modal-backdrop" class="fixed inset-0 bg-[#02040a]/60 backdrop-blur-xl z-[1000] opacity-0 pointer-events-none transition-all duration-300 cursor-pointer"></div>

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

    <!-- B. PRODUCT DETAILS MODAL (WITH IMAGE PREVIEW FIX!) -->
    <div id="product-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[850px] bg-panel border border-white/15 rounded-2xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 flex-col md:flex-row overflow-hidden scale-95" style="display: none;">
        
        <!-- Left: Image Area with Thumbnail Preview -->
        <div class="w-full md:w-1/2 bg-[#05070c] flex items-center justify-center relative min-h-[300px] border-b md:border-b-0 md:border-r border-white/5 overflow-hidden">
            <img id="pm-img-preview" src="" alt="Product Preview" class="absolute inset-0 w-full h-full object-cover z-10 opacity-95" style="display: none;">
            <div id="pm-img-bg" class="absolute inset-0 opacity-20 mix-blend-overlay z-20 pointer-events-none"></div>
            <span id="pm-img-text" class="font-display text-[5rem] text-white/10 relative z-0 select-none tracking-widest">IMG</span>
        </div>
        
        <!-- Right: Details Area -->
        <div class="w-full md:w-1/2 p-8 md:p-10 flex flex-col justify-center bg-[#0a1122] relative">
            <button class="close-modal-btn absolute top-5 right-5 w-8 h-8 bg-white/5 hover:bg-white/10 border border-white/10 rounded-full flex items-center justify-center text-ink-dim hover:text-white transition-colors interactive">
                <svg class="w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <span id="pm-category" class="font-tech text-[9px] text-y2k-light tracking-[0.2em] uppercase mb-2">CATEGORY</span>
            <h2 id="pm-title" class="font-body font-semibold text-3xl text-white mb-2 leading-tight tracking-wide">Product Title</h2>
            <p id="pm-price" class="font-tech text-2xl text-y2k-light mb-6">₱0.00</p>
            
            <p id="pm-desc" class="text-sm text-ink-dim leading-relaxed font-light mb-8">
                High quality digital asset for creative professionals. Includes fully editable layers and premium resolution elements.
            </p>
            
            <div class="space-y-2 font-tech text-[10px] tracking-widest text-ink-dim mb-8">
                <p>• INSTANT DOWNLOAD</p>
                <p>• SECURE CHECKOUT</p>
            </div>
            
            <button id="pm-add-btn" class="w-full bg-y2k-blue hover:bg-y2k-light text-white font-tech text-xs tracking-widest py-4 rounded-xl shadow-[0_0_15px_rgba(61,107,217,0.3)] transition-all interactive">
                ADD TO CART
            </button>
        </div>
    </div>

    <!-- D. CHECKOUT MODAL -->
    <div id="checkout-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[500px] bg-panel border border-white/15 rounded-xl shadow-[0_20px_60px_rgba(0,0,0,0.8)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 p-8 md:p-10 scale-95 flex-col" style="display: none;">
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
        <button id="final-place-order-btn" class="w-full bg-[#a855f7] text-white font-tech text-xs tracking-widest py-4 rounded-md shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:bg-[#b066ff] transition-all interactive">PLACE SECURE ORDER</button>
    </div>

    <!-- E. SUCCESS MODAL -->
    <div id="success-modal" class="modal-center fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[90%] max-w-[450px] bg-panel border border-success/50 rounded-xl shadow-[0_20px_60px_rgba(34,197,94,0.15)] z-[1001] opacity-0 pointer-events-none transition-all duration-300 p-10 text-center scale-95 flex-col" style="display: none;">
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

    <!-- F. TOAST NOTIFICATION SYSTEM -->
    <div id="toast-container" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 z-toast flex flex-col gap-3 pointer-events-none"></div>

    <!-- ==========================================================================
         10. JAVASCRIPT LOGIC ENGINE
         Includes robust Event Delegation, Image Thumbnail Modals, and PHP Sessions
         ========================================================================== -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // Automatically Trigger PHP Flash Messages (from Login/Register/Contact)
            <?php if(isset($_SESSION['toast_msg'])): ?>
                showToast("<?php echo addslashes($_SESSION['toast_msg']); ?>");
                <?php unset($_SESSION['toast_msg']); ?>
            <?php endif; ?>
            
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

// --- 5. UPDATED MODAL SYSTEM (FIXED SCROLLBAR BUG) ---
            const $backdrop = $('#modal-backdrop');
            let activeModal = null;

            function openModal(id) {
                const $modal = $('#' + id);
                if (!$modal.length) return;
                
                // Show the blurred backdrop
                $backdrop.removeClass('opacity-0 pointer-events-none').addClass('opacity-100 pointer-events-auto');
                
                if ($modal.hasClass('drawer-right')) {
                    $modal.css('right', '0');
                } else {
                    $modal.css('display', 'flex'); 
                    setTimeout(() => {
                        $modal.removeClass('opacity-0 pointer-events-none scale-95').addClass('opacity-100 pointer-events-auto scale-100');
                    }, 10);
                }
                
                // FIX: Only hide vertical scroll, keep horizontal permanently hidden
                $('body').css('overflow-y', 'hidden');
                activeModal = $modal;
            }

            function closeModal() {
                if (!activeModal) return;
                
                // Hide the blurred backdrop
                $backdrop.removeClass('opacity-100 pointer-events-auto').addClass('opacity-0 pointer-events-none');
                
                if (activeModal.hasClass('drawer-right')) {
                    activeModal.css('right', '-100%');
                } else {
                    activeModal.removeClass('opacity-100 pointer-events-auto scale-100').addClass('opacity-0 pointer-events-none scale-95');
                    let currentModal = activeModal;
                    setTimeout(() => {
                        currentModal.css('display', 'none'); 
                    }, 300);
                }
                
                // FIX: Restore vertical scroll
                $('body').css('overflow-y', 'auto');
                activeModal = null;
            }

            $backdrop.on('click', closeModal);
            $(document).on('click', '.close-modal-btn, .close-all-modals', closeModal);
            $(document).on('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
            
            $('#cart-trigger').on('click', () => openModal('cart-drawer'));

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

            // --- 7. VIEW DETAILS MODAL (WITH IMAGE FIX) ---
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
                
                // GRAB THE THUMBNAIL IMAGE FROM THE CARD
                const imgSrc = $card.find('img').attr('src');

                $('#pm-title').text(name);
                $('#pm-price').text(formatMoney(price));
                $('#pm-category').text(cat);
                $('#pm-desc').text(desc);

                // Setup the background fallback styling
                let bgClass = 'bg-gradient-to-br ';
                let bgText = 'IMG';
                if (cat === 'graphics') { bgClass += 'from-y2k-dark to-void'; bgText = 'GFX'; }
                else if (cat === 'presets') { bgClass += 'from-indigo-900 to-y2k-dark'; bgText = 'LR'; }
                else if (cat === 'video') { bgClass += 'from-purple-900 to-void'; bgText = 'PR'; }
                else { bgClass += 'from-pink-900 to-void'; bgText = 'TPL'; }
                $('#pm-img-bg').attr('class', `absolute inset-0 opacity-20 mix-blend-overlay z-20 pointer-events-none ${bgClass}`);
                $('#pm-img-text').text(bgText);

                // Populate the actual image preview
                if(imgSrc) {
                    $('#pm-img-preview').attr('src', imgSrc).show();
                    $('#pm-img-text').hide();
                } else {
                    $('#pm-img-preview').hide();
                    $('#pm-img-text').show();
                }

                // Clone and replace Add to Cart button to clear old events
                const $oldBtn = $('#pm-add-btn');
                const $newBtn = $oldBtn.clone(true);
                $oldBtn.replaceWith($newBtn);
                
                $newBtn.off('click').on('click', function() {
                    cart.push({ id, name, price }); updateCartStorage(); showToast('ASSET SECURED IN CART.'); closeModal();
                });

                openModal('product-modal');
            });

            // Checkout Logic: Opens Checkout Modal
            $('#checkout-trigger-btn').on('click', function() {
                if (cart.length > 0) { 
                    closeModal(); 
                    setTimeout(() => openModal('checkout-modal'), 350); 
                }
            });

            // Payment method selector visuals
            $('.payment-method').on('click', function() {
                $('.payment-method').removeClass('bg-y2k-blue/20 border-y2k-light text-white').addClass('bg-white/5 border-white/10 text-ink-dim hover:bg-white/10 hover:text-white');
                $(this).removeClass('bg-white/5 border-white/10 text-ink-dim hover:bg-white/10 hover:text-white').addClass('bg-y2k-blue/20 border-y2k-light text-white');
            });

            // Place Order Button: Clears cart and shows Success Modal
            $('#final-place-order-btn').on('click', function() {
                // Generate a random order number
                $('#random-order-id').text(Math.floor(1000 + Math.random() * 9000));
                
                // Empty the cart array and update local storage
                cart = []; 
                updateCartStorage(); 
                
                // Swap modals
                closeModal(); 
                setTimeout(() => openModal('success-modal'), 350);
            });
    </script>
</body>
</html>