// about.js
document.addEventListener('DOMContentLoaded', function() {
    // --- Team Showcase Logic ---
    let currentMemberIndex = 0;
    let totalMembers;
    let autoRotateInterval = null;
    const rotationTime = 5000;

    // Get DOM elements
    const teamMembers = document.querySelectorAll('.team-member-display');
    const navDots = document.querySelectorAll('.nav-dot');
    const teamShowcaseContainer = document.querySelector('.team-showcase-container');

    // Only initialize if elements are present
    if (teamMembers.length > 0 && navDots.length > 0) {
        function initTeamShowcase() {
            totalMembers = teamMembers.length;
            
            // Hide all members except the first one
            teamMembers.forEach((member, index) => {
                if (index === 0) {
                    member.classList.add('active');
                    member.style.visibility = 'visible';
                    member.style.opacity = '1';
                } else {
                    member.classList.remove('active');
                    member.style.visibility = 'hidden';
                    member.style.opacity = '0';
                }
            });

            // Set first dot as active
            navDots[0].classList.add('active');
            
            bindTeamShowcaseEvents();
            startAutoRotation();
        }

        function showMember(index) {
            if (index < 0) {
                index = totalMembers - 1;
            } else if (index >= totalMembers) {
                index = 0;
            }

            // Hide current member
            teamMembers[currentMemberIndex].style.visibility = 'hidden';
            teamMembers[currentMemberIndex].style.opacity = '0';
            teamMembers[currentMemberIndex].classList.remove('active');

            // Show selected member
            teamMembers[index].style.visibility = 'visible';
            teamMembers[index].style.opacity = '1';
            teamMembers[index].classList.add('active');

            // Update navigation dots
            navDots.forEach(dot => dot.classList.remove('active'));
            navDots[index].classList.add('active');

            currentMemberIndex = index;
        }

        function nextMember() {
            showMember(currentMemberIndex + 1);
        }

        function previousMember() {
            showMember(currentMemberIndex - 1);
        }

        function startAutoRotation() {
            if (autoRotateInterval) clearInterval(autoRotateInterval);
            autoRotateInterval = setInterval(nextMember, rotationTime);
        }

        function stopAutoRotation() {
            if (autoRotateInterval) {
                clearInterval(autoRotateInterval);
                autoRotateInterval = null;
            }
        }

        function bindTeamShowcaseEvents() {
            // Navigation dots
            navDots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    stopAutoRotation();
                    showMember(index);
                    startAutoRotation();
                });
            });

            // Add touch events for mobile
            let touchStartX = 0;
            let touchEndX = 0;

            teamShowcaseContainer.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoRotation();
            }, { passive: true });

            teamShowcaseContainer.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
                startAutoRotation();
            }, { passive: true });

            function handleSwipe() {
                const swipeThreshold = 50;
                const diff = touchStartX - touchEndX;

                if (Math.abs(diff) > swipeThreshold) {
                    if (diff > 0) {
                        // Swipe left - next
                        nextMember();
                    } else {
                        // Swipe right - previous
                        previousMember();
                    }
                }
            }

            // Pause on hover for desktop
            if (!('ontouchstart' in window)) {
                teamShowcaseContainer.addEventListener('mouseenter', stopAutoRotation);
                teamShowcaseContainer.addEventListener('mouseleave', startAutoRotation);
            }
        }

        // Initialize the showcase
        initTeamShowcase();

        // Add resize handler
        window.addEventListener('resize', () => {
            // Reset positions and recalculate layout
            teamMembers.forEach((member, index) => {
                if (index === currentMemberIndex) {
                    member.style.visibility = 'visible';
                    member.style.opacity = '1';
                    member.classList.add('active');
                } else {
                    member.style.visibility = 'hidden';
                    member.style.opacity = '0';
                    member.classList.remove('active');
                }
            });
        });
    }

    // Initialize Clients Slider
if (document.querySelector('.clients-slider')) {
    new Swiper('.clients-slider', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        speed: 5000,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
            pauseOnMouseEnter: false,
            reverseDirection: false
        },
        allowTouchMove: false,
        cssMode: false,
        freeMode: {
            enabled: true,
            momentum: false
        },
        loopAdditionalSlides: 10,
        slidesPerGroup: 1,
        observer: true,
        observeParents: true,
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            1024: {
                slidesPerView: 4,
            }
        },
        on: {
            init: function(swiper) {
                // Clone slides for smoother loop
                const slides = swiper.el.querySelectorAll('.swiper-slide');
                slides.forEach(slide => {
                    const clone = slide.cloneNode(true);
                    swiper.el.querySelector('.swiper-wrapper').appendChild(clone);
                });
            },
            touchEnd: function(swiper) {
                swiper.autoplay.start();
            }
        }
    });
}
});