document.addEventListener('DOMContentLoaded', function () {
    // Preload images to prevent blank slides
    const preloadImages = [
        'assets/images/hero/slide1.jpg',
        'assets/images/hero/slide2.jpg',
        'assets/images/hero/slide3.jpg',
        'assets/images/hero/slide4.jpg'
    ];
    preloadImages.forEach(src => {
        const img = new Image();
        img.src = src;
    });

    // --- Hero Slider ---
    if (document.querySelector('.hero-slider .swiper-container')) {
        const heroSwiper = new Swiper('.hero-slider .swiper-container', {
            effect: 'fade',
            speed: 1000,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            on: {
                init: function () {
                    animateSlide(this.slides[this.activeIndex]);
                },
                slideChangeTransitionStart: function () {
                    resetSlideAnimations(this.slides[this.activeIndex]);
                },
                slideChangeTransitionEnd: function () {
                    animateSlide(this.slides[this.activeIndex]);
                }
            }
        });

        // Animation helper functions
        function animateSlide(slide) {
            const elements = slide.querySelectorAll('[data-swiper-animation]');
            elements.forEach(el => {
                const animation = el.dataset.swiperAnimation;
                const delay = el.dataset.swiperDelay || 0;
                
                el.style.visibility = 'hidden';
                el.style.opacity = '0';
                
                setTimeout(() => {
                    el.style.visibility = 'visible';
                    el.style.opacity = '1';
                    el.classList.add(animation, 'animate__animated');
                }, parseFloat(delay) * 1000);
            });
        }

        function resetSlideAnimations(slide) {
            const elements = slide.querySelectorAll('[data-swiper-animation]');
            elements.forEach(el => {
                const animation = el.dataset.swiperAnimation;
                el.classList.remove(animation, 'animate__animated');
                el.style.visibility = 'hidden';
                el.style.opacity = '0';
            });
        }
    }

    // --- Mobile Menu ---
    const menuBtn = document.querySelector('.mobile-menu-btn');
    const mainNav = document.querySelector('.main-nav');

    if (menuBtn && mainNav) {
        menuBtn.addEventListener('click', function () {
            mainNav.classList.toggle('active');
            this.classList.toggle('active');
        });
    }

    // --- Dropdown Toggle ---
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('a');
        
        const toggleBtn = document.createElement('span');
        toggleBtn.className = 'dropdown-toggle';
        toggleBtn.innerHTML = '<i class="fas fa-chevron-down"></i>';
        
        link.appendChild(toggleBtn);
        
        link.addEventListener('click', function(e) {
            if (window.innerWidth <= 991) {
                e.preventDefault();
                const dropdownMenu = this.nextElementSibling;
                const isOpen = dropdownMenu.style.display === 'block';
                
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
                document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                    toggle.classList.remove('active');
                });
                
                dropdownMenu.style.display = isOpen ? 'none' : 'block';
                toggleBtn.classList.toggle('active');
            }
        });
    });

    // --- Testimonial Slider ---
    const testimonialWrapper = document.querySelector('.testimonial-wrapper');
    const testimonialItems = document.querySelectorAll('.testimonial-item');
    const paginationDots = document.querySelectorAll('.pagination-dot');

    if (testimonialWrapper && testimonialItems.length > 0) {
        let currentSlideIndex = 0;

        function updateSlidePosition() {
            const slideWidth = testimonialItems[0].offsetWidth;
            testimonialWrapper.style.transform = `translateX(-${currentSlideIndex * slideWidth}px)`;
        }

        function updateDots() {
            paginationDots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentSlideIndex);
            });
        }

        window.changeSlide = function (direction) {
            currentSlideIndex = (currentSlideIndex + direction + testimonialItems.length) % testimonialItems.length;
            updateSlidePosition();
            updateDots();
        };

        window.currentSlide = function (n) {
            currentSlideIndex = n - 1;
            updateSlidePosition();
            updateDots();
        };

        updateSlidePosition();
        updateDots();

        window.addEventListener('resize', updateSlidePosition);
    }

    // --- Lightbox Initialize ---
    if (typeof lightbox !== 'undefined') {
        lightbox.option({
            resizeDuration: 200,
            wrapAround: true,
            showImageNumberLabel: false
        });
    }

    // --- Form Validation ---
    if (document.getElementById('contactForm')) {
        if (typeof jQuery !== 'undefined' && typeof $.fn.parsley !== 'undefined') {
            $('#contactForm').parsley();
        }
    }

    // --- Back to Top Button ---
    const backToTop = document.querySelector('.back-to-top');

    if (backToTop) {
        window.addEventListener('scroll', function () {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // --- Product Image Gallery ---
    const loader = document.querySelector('.page-loader');
    const gallery = document.querySelector('.gallery-page');
    const grid = document.querySelector('.gallery-grid');
    
    // Initialize Isotope if available
    if (typeof Isotope !== 'undefined' && grid) {
        const iso = new Isotope(grid, {
            itemSelector: '.gallery-item',
            layoutMode: 'fitRows',
            transitionDuration: '0.3s'
        });
        
        // Initialize LazyLoad
        const lazyLoadInstance = new LazyLoad({
            elements_selector: '.lazy',
            threshold: 300,
            callback_finish: function() {
                if (iso) {
                    iso.layout();
                }
                if (grid) {
                    grid.classList.add('loaded');
                }
                if (loader) {
                    loader.style.opacity = '0';
                    setTimeout(() => {
                        loader.style.display = 'none';
                        if (gallery) {
                            gallery.classList.add('loaded');
                        }
                    }, 300);
                }
            }
        });
        
        // Filter handling with Isotope
        const filterButtons = document.querySelector('.gallery-filter');
        if (filterButtons) {
            filterButtons.addEventListener('click', function(e) {
                if (!e.target.matches('button')) return;
                
                const filterValue = e.target.getAttribute('data-filter');
                iso.arrange({ filter: filterValue === '*' ? null : filterValue });
                
                this.querySelectorAll('button').forEach(btn => btn.classList.remove('active'));
                e.target.classList.add('active');
            });
        }
    } else {
        // Fallback for when Isotope is not available
        initSimpleFilter();
    }

    // Simple filter function
    function initSimpleFilter() {
        const filterButtons = document.querySelectorAll('.gallery-filter button');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');

                galleryItems.forEach(item => {
                    if (filterValue === '*' || item.classList.contains(filterValue.substring(1))) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Initialize LazyLoad without Isotope
        const lazyLoadInstance = new LazyLoad({
            elements_selector: '.lazy',
            threshold: 300,
            callback_finish: function() {
                if (grid) {
                    grid.classList.add('loaded');
                }
                if (loader) {
                    loader.style.opacity = '0';
                    setTimeout(() => {
                        loader.style.display = 'none';
                        if (gallery) {
                            gallery.classList.add('loaded');
                        }
                    }, 300);
                }
            }
        });
    }

    // Lightbox configuration
    if (typeof lightbox !== 'undefined') {
        lightbox.option({
            resizeDuration: 200,
            wrapAround: true,
            fadeDuration: 200
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('.content-box, .image-wrapper');
    
    function revealOnScroll() {
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementTop < windowHeight - 100) {
                element.classList.add('reveal');
            }
        });
    }

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();
});