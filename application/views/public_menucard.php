<!DOCTYPE html>
<html lang="en">
<head>
    <title>Menu Card</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="icon" href="<?php echo base_url('assets/images/favicon.ico'); ?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    
<style>
    :root {
        --primary: #0891b2;
        --primary-dark: #0e7490;
        --primary-light: #06b6d4;
        --orange: #ff6b35;
        --orange-dark: #e55a2b;
        --olive: #8b9a46;
        --text: #ffffff;
        --text-light: #e0e0e0;
        --border: #e2e8f0;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.15);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: #000000 !important;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* Remove any login requirements or authentication prompts */
    .login-prompt {
        display: none !important;
    }

    /* Menu Card Container with Wooden Background */
    .menu-card-container {
        background: linear-gradient(135deg, #2c1810 0%, #1a1208 50%, #2c1810 100%);
        background-image: 
            repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,0,0,0.1) 10px, rgba(0,0,0,0.1) 20px),
            url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="%231a1208"/><path d="M0 0L100 100M100 0L0 100" stroke="%23332a1f" stroke-width="0.5"/></svg>');
        border-radius: 0;
        padding: 60px 50px;
        border: none;
        max-width: 1400px;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    /* Decorative Elements */
    .menu-card-container::before,
    .menu-card-container::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .menu-card-container::before {
        top: -100px;
        right: -100px;
        transform: rotate(45deg);
    }

    .menu-card-container::after {
        bottom: -100px;
        left: -100px;
        transform: rotate(-45deg);
    }

    /* Title Section */
    .menu-title-section {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
        z-index: 2;
    }

    .menu-title-main {
        font-family: 'Georgia', 'Times New Roman', serif;
        font-size: 48px;
        font-weight: 400;
        color: var(--orange);
        font-style: italic;
        margin: 0;
        letter-spacing: 2px;
        text-transform: none;
    }

    .menu-title-sub {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 64px;
        font-weight: 900;
        color: var(--text);
        margin: 10px 0 0 0;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    /* Two Column Layout */
    .menu-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        position: relative;
        z-index: 2;
    }

    /* Category Section */
    .category-section {
        position: relative;
    }

    .category-header {
        margin-bottom: 30px;
        padding-left: 20px;
        border-left: 4px solid var(--orange);
    }

    .category-header h2 {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 28px;
        font-weight: 600;
        color: var(--text);
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Menu Item */
    .menu-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
    }

    .menu-item:last-child {
        border-bottom: none;
    }

    .menu-item-left {
        flex: 1;
        padding-right: 20px;
    }

    .menu-item-name {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 18px;
        font-weight: 400;
        color: var(--text);
        margin: 0;
        line-height: 1.4;
    }

    .menu-item-right {
        min-width: 80px;
    }

    .menu-price {
        font-family: 'Arial', 'Helvetica', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--text);
        margin: 0;
        padding: 8px 15px;
        border-radius: 4px;
        text-align: center;
        white-space: nowrap;
    }

    /* Color coding for categories */
    .category-section[data-category="food"] .menu-price {
        background: var(--olive);
    }

    .category-section[data-category="drink"] .menu-price {
        background: var(--orange);
    }

    .category-section[data-category="other"] .menu-price {
        background: var(--orange);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: var(--text);
    }

    .empty-state i {
        font-size: 72px;
        color: var(--text-light);
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: var(--text);
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .empty-state p {
        color: var(--text-light);
        font-size: 16px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .menu-columns {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .menu-card-container {
            padding: 40px 30px;
        }

        .menu-title-main {
            font-size: 36px;
        }

        .menu-title-sub {
            font-size: 48px;
        }
    }

    @media print {
        body {
            background: #ffffff !important;
        }
        
        .menu-card-container {
            background: #ffffff;
            color: #000000;
            box-shadow: none;
        }
        
        .menu-title-main {
            color: var(--orange);
        }
        
        .menu-title-sub {
            color: #000000;
        }
        
        .menu-item-name {
            color: #000000;
        }
    }

    /* Menu Card Images Slider - Full Screen */
    .menu-card-images-section {
        width: 100%;
        margin: 0;
        padding: 0;
        position: relative;
        height: 100vh;
        overflow: hidden;
    }

    .menu-card-images-title {
        position: absolute;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        color: #ffffff;
        z-index: 20;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        background: rgba(0, 0, 0, 0.3);
        padding: 10px 30px;
        border-radius: 25px;
        backdrop-filter: blur(10px);
    }

    .menu-card-slider-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        overflow: hidden;
        background: #000000;
        z-index: 1;
        cursor: grab;
    }

    .menu-card-slider-container.dragging {
        cursor: grabbing;
    }

    .menu-card-slider-wrapper {
        display: flex;
        height: 100%;
        transition: transform 0.3s ease-out;
        will-change: transform;
    }

    .menu-card-slider-wrapper.no-transition {
        transition: none;
    }

    .menu-card-slide {
        min-width: 100vw;
        width: 100vw;
        height: 100vh;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #000000;
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .menu-card-slide img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        pointer-events: none;
    }

    /* Navigation Arrows */
    .slider-nav {
        position: fixed;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.5);
        width: 60px;
        height: 60px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
        z-index: 30;
        backdrop-filter: blur(10px);
    }

    .slider-nav:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: rgba(255, 255, 255, 0.8);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
        transform: translateY(-50%) scale(1.1);
    }

    .slider-nav:active {
        transform: translateY(-50%) scale(0.95);
    }

    .slider-nav.prev {
        left: 30px;
    }

    .slider-nav.next {
        right: 30px;
    }

    .slider-nav:disabled {
        opacity: 0.3;
        cursor: not-allowed;
        transform: translateY(-50%);
    }

    .slider-nav:disabled:hover {
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    /* Slide Indicators */
    .slider-indicators {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        z-index: 30;
        background: rgba(0, 0, 0, 0.3);
        padding: 10px 20px;
        border-radius: 25px;
        backdrop-filter: blur(10px);
    }

    .slider-indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.4);
        border: 2px solid rgba(255, 255, 255, 0.6);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .slider-indicator:hover {
        background: rgba(255, 255, 255, 0.6);
        transform: scale(1.2);
    }

    .slider-indicator.active {
        background: #ffffff;
        border-color: #ffffff;
        transform: scale(1.3);
    }

    @media (max-width: 768px) {
        .menu-card-images-title {
            font-size: 20px;
            padding: 8px 20px;
            top: 15px;
        }

        .slider-nav {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .slider-nav.prev {
            left: 15px;
        }

        .slider-nav.next {
            right: 15px;
        }

        .slider-indicators {
            bottom: 20px;
            padding: 8px 15px;
            gap: 10px;
        }

        .slider-indicator {
            width: 10px;
            height: 10px;
        }
    }

    @media (max-width: 480px) {
        .menu-card-images-title {
            font-size: 16px;
            padding: 6px 15px;
            top: 10px;
        }

        .slider-nav {
            width: 45px;
            height: 45px;
            font-size: 18px;
        }

        .slider-nav.prev {
            left: 10px;
        }

        .slider-nav.next {
            right: 10px;
        }

        .slider-indicators {
            bottom: 15px;
            padding: 6px 12px;
        }
    }
</style>
</head>
<body>
    <!-- Menu Card Images Section -->
    <?php if (isset($menu_card_images) && !empty($menu_card_images)): ?>
        <div class="menu-card-images-section">
            <h2 class="menu-card-images-title">
                <i class="fa-solid fa-images"></i> Our Menu
            </h2>
            <div class="menu-card-slider-container">
                <button class="slider-nav prev" id="prevBtn" aria-label="Previous image">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <div class="menu-card-slider-wrapper" id="sliderWrapper">
                    <?php foreach ($menu_card_images as $index => $image): ?>
                        <div class="menu-card-slide">
                            <img src="<?php echo base_url('uploads/menu_cards/' . $image['image_name']); ?>" 
                                 alt="Menu Card Image <?php echo $index + 1; ?>" 
                                 loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="slider-nav next" id="nextBtn" aria-label="Next image">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
                <div class="slider-indicators" id="sliderIndicators">
                    <?php foreach ($menu_card_images as $index => $image): ?>
                        <span class="slider-indicator <?php echo $index === 0 ? 'active' : ''; ?>" 
                              data-slide="<?php echo $index; ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <script>
        (function() {
            const sliderContainer = document.querySelector('.menu-card-slider-container');
            const sliderWrapper = document.getElementById('sliderWrapper');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const indicators = document.querySelectorAll('.slider-indicator');
            
            let currentSlide = 0;
            const totalSlides = <?php echo count($menu_card_images); ?>;
            
            // Swipe/Drag variables
            let isDragging = false;
            let startX = 0;
            let startY = 0;
            let currentX = 0;
            let currentY = 0;
            let offsetX = 0;
            let startTime = 0;
            const SWIPE_THRESHOLD = 50; // Minimum distance for swipe
            const SWIPE_VELOCITY_THRESHOLD = 0.3; // Minimum velocity for swipe
            
            function updateSlider(smooth = true) {
                if (!smooth) {
                    sliderWrapper.classList.add('no-transition');
                } else {
                    sliderWrapper.classList.remove('no-transition');
                }
                
                // Calculate offset during drag
                const slideOffset = -(currentSlide * 100) + offsetX / sliderContainer.offsetWidth * 100;
                sliderWrapper.style.transform = `translateX(${slideOffset}%)`;
                
                // Update indicators
                indicators.forEach((indicator, index) => {
                    if (index === currentSlide) {
                        indicator.classList.add('active');
                    } else {
                        indicator.classList.remove('active');
                    }
                });
                
                // Update button states
                prevBtn.disabled = currentSlide === 0;
                nextBtn.disabled = currentSlide === totalSlides - 1;
            }
            
            function goToSlide(slideIndex, smooth = true) {
                if (slideIndex >= 0 && slideIndex < totalSlides) {
                    currentSlide = slideIndex;
                    offsetX = 0;
                    updateSlider(smooth);
                }
            }
            
            function nextSlide() {
                if (currentSlide < totalSlides - 1) {
                    currentSlide++;
                    offsetX = 0;
                    updateSlider(true);
                }
            }
            
            function prevSlide() {
                if (currentSlide > 0) {
                    currentSlide--;
                    offsetX = 0;
                    updateSlider(true);
                }
            }
            
            // Touch Events (Mobile)
            function handleTouchStart(e) {
                isDragging = true;
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
                startTime = Date.now();
                sliderContainer.classList.add('dragging');
                sliderWrapper.classList.add('no-transition');
            }
            
            function handleTouchMove(e) {
                if (!isDragging) return;
                
                currentX = e.touches[0].clientX;
                currentY = e.touches[0].clientY;
                offsetX = currentX - startX;
                
                // Prevent vertical scrolling if horizontal swipe
                const deltaX = Math.abs(currentX - startX);
                const deltaY = Math.abs(currentY - startY);
                
                if (deltaX > deltaY) {
                    e.preventDefault();
                }
                
                updateSlider(false);
            }
            
            function handleTouchEnd(e) {
                if (!isDragging) return;
                
                isDragging = false;
                sliderContainer.classList.remove('dragging');
                sliderWrapper.classList.remove('no-transition');
                
                const deltaX = currentX - startX;
                const deltaY = currentY - startY;
                const deltaTime = Date.now() - startTime;
                const velocity = Math.abs(deltaX) / deltaTime;
                
                // Determine if it's a swipe
                if (Math.abs(deltaX) > SWIPE_THRESHOLD || (Math.abs(deltaX) > 30 && velocity > SWIPE_VELOCITY_THRESHOLD)) {
                    if (Math.abs(deltaX) > Math.abs(deltaY)) {
                        // Horizontal swipe
                        if (deltaX > 0) {
                            // Swipe right - go to previous
                            prevSlide();
                        } else {
                            // Swipe left - go to next
                            nextSlide();
                        }
                    }
                } else {
                    // Snap back to current slide
                    offsetX = 0;
                    updateSlider(true);
                }
                
                // Reset
                offsetX = 0;
                startX = 0;
                startY = 0;
                currentX = 0;
                currentY = 0;
            }
            
            // Mouse Events (Desktop)
            function handleMouseDown(e) {
                // Don't start drag if clicking on buttons or indicators
                if (e.target.closest('.slider-nav') || e.target.closest('.slider-indicator')) {
                    return;
                }
                isDragging = true;
                startX = e.clientX;
                startY = e.clientY;
                startTime = Date.now();
                sliderContainer.classList.add('dragging');
                sliderWrapper.classList.add('no-transition');
                e.preventDefault();
            }
            
            function handleMouseMove(e) {
                if (!isDragging) return;
                
                currentX = e.clientX;
                currentY = e.clientY;
                offsetX = currentX - startX;
                
                updateSlider(false);
            }
            
            function handleMouseUp(e) {
                if (!isDragging) return;
                
                isDragging = false;
                sliderContainer.classList.remove('dragging');
                sliderWrapper.classList.remove('no-transition');
                
                const deltaX = currentX - startX;
                const deltaY = currentY - startY;
                const deltaTime = Date.now() - startTime;
                const velocity = Math.abs(deltaX) / deltaTime;
                
                // Determine if it's a swipe
                if (Math.abs(deltaX) > SWIPE_THRESHOLD || (Math.abs(deltaX) > 30 && velocity > SWIPE_VELOCITY_THRESHOLD)) {
                    if (Math.abs(deltaX) > Math.abs(deltaY)) {
                        // Horizontal drag
                        if (deltaX > 0) {
                            // Drag right - go to previous
                            prevSlide();
                        } else {
                            // Drag left - go to next
                            nextSlide();
                        }
                    }
                } else {
                    // Snap back to current slide
                    offsetX = 0;
                    updateSlider(true);
                }
                
                // Reset
                offsetX = 0;
                startX = 0;
                startY = 0;
                currentX = 0;
                currentY = 0;
            }
            
            function handleMouseLeave(e) {
                if (isDragging) {
                    handleMouseUp(e);
                }
            }
            
            // Event listeners
            nextBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                nextSlide();
            });
            prevBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                prevSlide();
            });
            
            // Indicator clicks
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => goToSlide(index));
            });
            
            // Touch events
            sliderContainer.addEventListener('touchstart', handleTouchStart, { passive: false });
            sliderContainer.addEventListener('touchmove', handleTouchMove, { passive: false });
            sliderContainer.addEventListener('touchend', handleTouchEnd);
            sliderContainer.addEventListener('touchcancel', handleTouchEnd);
            
            // Mouse events
            sliderContainer.addEventListener('mousedown', handleMouseDown);
            document.addEventListener('mousemove', handleMouseMove);
            document.addEventListener('mouseup', handleMouseUp);
            sliderContainer.addEventListener('mouseleave', handleMouseLeave);
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowLeft') {
                    prevSlide();
                } else if (e.key === 'ArrowRight') {
                    nextSlide();
                }
            });
            
            // Prevent context menu on long press
            sliderContainer.addEventListener('contextmenu', function(e) {
                e.preventDefault();
            });
            
            // Initialize
            updateSlider(true);
            
            // Prevent body scroll when slider is active
            document.body.style.overflow = 'hidden';
        })();
        </script>
    <?php endif; ?>

    <?php if (!isset($menu_card_images) || empty($menu_card_images)): ?>
        <div style="padding: 80px 20px; text-align: center; max-width: 1400px; margin: 0 auto;">
            <div style="padding: 60px 20px; background: #ffffff; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
                <i class="fa-solid fa-images" style="font-size: 72px; color: #cbd5e1; margin-bottom: 20px; opacity: 0.6;"></i>
                <h3 style="color: #1e293b; font-weight: 600; margin-bottom: 10px; font-size: 24px;">Menu Coming Soon</h3>
                <p style="color: #64748b; font-size: 16px; margin: 0;">Menu card images will be displayed here once available.</p>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>

