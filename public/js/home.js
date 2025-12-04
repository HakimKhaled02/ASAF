// Homepage JavaScript - Ultra Optimized
(function() {
    'use strict';
    
    const els = {
        navInitial: document.querySelector('.nav-initial'),
        navFull: document.querySelector('.nav-full'),
        navToggle: document.getElementById('navToggle'),
        navList: document.getElementById('navList'),
        navBackdrop: document.getElementById('navBackdrop'),
        menuCloseBtn: document.getElementById('menuCloseBtn'),
        scrollIndicator: document.getElementById('scrollIndicator'),
        heroImages: document.querySelectorAll('.hero-image'),
        heroMenuBtn: document.getElementById('heroMenuBtn'),
        heroSearchBtn: document.getElementById('heroSearchBtn')
    };

    // Scroll handler with throttling
    let scrollThreshold = 100;
    let ticking = false;
    const handleScroll = () => {
        const scrollY = window.scrollY;
        const isScrolled = scrollY > scrollThreshold;
        
        els.navInitial?.classList.toggle('hidden', isScrolled);
        els.navFull?.classList.toggle('active', isScrolled);
        
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(handleScroll);
            ticking = true;
        }
    }, { passive: true });

    handleScroll(); // Initial check

    // Mobile menu toggle
    if (els.navToggle && els.navList) {
        const toggleMenu = () => {
            const isActive = els.navList.classList.toggle('active');
            els.navToggle.classList.toggle('active', isActive);
            if (els.navBackdrop) {
                els.navBackdrop.classList.toggle('active', isActive);
            }
            // Prevent body scroll when menu is open
            document.body.style.overflow = isActive ? 'hidden' : '';
        };
        
        els.navToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleMenu();
        });
        
        // Close button
        if (els.menuCloseBtn) {
            els.menuCloseBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleMenu();
            });
        }
        
        // Close menu when clicking on backdrop
        if (els.navBackdrop) {
            els.navBackdrop.addEventListener('click', () => {
                if (els.navList.classList.contains('active')) {
                    toggleMenu();
                }
            });
        }
        
        // Handle dropdown toggles
        els.navList.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            const closeBtn = e.target.closest('.menu-close-btn');
            if (closeBtn) return;
            
            if (link) {
                const dropdown = link.closest('.has-dropdown');
                if (dropdown && link.parentElement === dropdown) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                } else if (!dropdown) {
                    // Close menu when clicking a regular link
                    toggleMenu();
                }
            }
        });
        
        // Close menu on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && els.navList.classList.contains('active')) {
                toggleMenu();
            }
        });
    }

    // Smooth scroll for anchor links (single event delegation)
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href^="#"]');
        if (anchor) {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    });

    // Scroll indicator
    els.scrollIndicator?.addEventListener('click', () => {
        const programsSection = document.querySelector('.programs-section');
        (programsSection || window).scrollIntoView({ 
            behavior: 'smooth', 
            block: programsSection ? 'start' : undefined 
        });
    });

    // Hero image carousel
    if (els.heroImages.length > 1) {
        let currentImage = 0;
        setInterval(() => {
            els.heroImages.forEach((img, i) => {
                img.style.opacity = i === currentImage ? '1' : '0';
            });
            currentImage = (currentImage + 1) % els.heroImages.length;
        }, 5000);
    }

    // Hero navigation buttons
    els.heroMenuBtn?.addEventListener('click', () => els.navList?.classList.toggle('active'));
    
    // Search modal functionality
    const searchModal = document.getElementById('searchModal');
    const searchModalClose = document.getElementById('searchModalClose');
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');
    const searchResults = document.getElementById('searchResults');
    
    // Open search modal
    els.heroSearchBtn?.addEventListener('click', () => {
        if (searchModal) {
            searchModal.classList.add('active');
            setTimeout(() => searchInput?.focus(), 100);
        }
    });
    
    // Close search modal
    searchModalClose?.addEventListener('click', () => {
        if (searchModal) {
            searchModal.classList.remove('active');
            searchInput.value = '';
            searchResults.innerHTML = '';
        }
    });
    
    // Close on overlay click
    searchModal?.querySelector('.search-modal-overlay')?.addEventListener('click', () => {
        searchModal.classList.remove('active');
        searchInput.value = '';
        searchResults.innerHTML = '';
    });
    
    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && searchModal?.classList.contains('active')) {
            searchModal.classList.remove('active');
            searchInput.value = '';
            searchResults.innerHTML = '';
        }
    });
    
    // Search functionality
    const searchableContent = [
        { title: 'MSc Finance', description: 'Master of Science in Finance program focusing on ethical finance in emerging markets.', category: 'Program' },
        { title: 'MBA Program', description: 'Master of Business Administration with focus on investment banking across Southeast Asian markets.', category: 'Program' },
        { title: 'PhD Quantitative Finance', description: 'Doctoral program in quantitative finance with cutting-edge research facilities.', category: 'Program' },
        { title: 'Admission Requirements', description: 'Learn about admission requirements including bachelor\'s degree, work experience, and English proficiency.', category: 'Admissions' },
        { title: 'Online Learning', description: 'Flexible learning options including online courses, hybrid programs, and part-time study.', category: 'Learning' },
        { title: 'Career Support', description: 'Comprehensive career support including counseling, resume building, and networking opportunities.', category: 'Support' },
        { title: 'Financial Aid', description: 'Merit-based scholarships, need-based grants, and payment plans available.', category: 'Support' },
        { title: 'Partner Universities', description: 'Our network of partner universities including Macquarie University, Oxford Brookes, and more.', category: 'Partners' },
        { title: 'Expert Faculty', description: 'Learn from experienced faculty members with real-world industry experience.', category: 'Faculty' }
    ];
    
    function performSearch(query) {
        if (!query.trim()) {
            searchResults.innerHTML = '';
            return;
        }
        
        const lowerQuery = query.toLowerCase();
        const results = searchableContent.filter(item => 
            item.title.toLowerCase().includes(lowerQuery) ||
            item.description.toLowerCase().includes(lowerQuery) ||
            item.category.toLowerCase().includes(lowerQuery)
        );
        
        if (results.length === 0) {
            searchResults.innerHTML = '<div class="search-no-results">No results found. Try different keywords.</div>';
            return;
        }
        
        searchResults.innerHTML = results.map(item => `
            <div class="search-result-item">
                <div class="search-result-title">${item.title}</div>
                <div class="search-result-description">${item.description}</div>
            </div>
        `).join('');
        
        // Add click handlers to results
        searchResults.querySelectorAll('.search-result-item').forEach(item => {
            item.addEventListener('click', () => {
                // Scroll to relevant section or handle navigation
                searchModal.classList.remove('active');
                searchInput.value = '';
                searchResults.innerHTML = '';
            });
        });
    }
    
    // Search on input
    searchInput?.addEventListener('input', (e) => {
        performSearch(e.target.value);
    });
    
    // Search on form submit
    searchForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        performSearch(searchInput.value);
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.has-dropdown') && !e.target.closest('.dropdown-parent')) {
            document.querySelectorAll('.dropdown-menu, .top-dropdown').forEach(dropdown => {
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
            });
        }
    });

    // Programs carousel
    const carousel = document.getElementById('programsCarousel');
    const prevBtn = document.getElementById('programsPrev');
    const nextBtn = document.getElementById('programsNext');
    
    if (carousel && prevBtn && nextBtn) {
        const scrollAmount = 370;
        
        prevBtn.addEventListener('click', () => {
            carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        });
        
        nextBtn.addEventListener('click', () => {
            carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        });
    }
    
    // Programs Carousel Dot Indicators (Mobile Only)
    const programsCarousel = document.getElementById('programsCarousel');
    const programsCarouselDots = document.getElementById('programsCarouselDots');
    
    if (programsCarousel && programsCarouselDots) {
        const programCards = programsCarousel.querySelectorAll('.program-card');
        const dots = programsCarouselDots.querySelectorAll('.dot-indicator');
        
        if (programCards.length > 0 && dots.length > 0) {
            // Function to update active dot based on scroll position
            function updateActiveDot() {
                const scrollLeft = programsCarousel.scrollLeft;
                const cardWidth = programCards[0].offsetWidth;
                const gap = 16; // 1rem = 16px
                const scrollPosition = scrollLeft + (cardWidth / 2);
                const currentIndex = Math.round(scrollPosition / (cardWidth + gap));
                const activeIndex = Math.min(currentIndex, programCards.length - 1);
                
                dots.forEach((dot, index) => {
                    if (index === activeIndex) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
            
            // Update dots on scroll
            let scrollTimeout;
            programsCarousel.addEventListener('scroll', function() {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(updateActiveDot, 100);
            });
            
            // Update dots on window resize
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(updateActiveDot, 100);
            });
            
            // Click on dot to scroll to corresponding card
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    const card = programCards[index];
                    if (card) {
                        const cardLeft = card.offsetLeft;
                        programsCarousel.scrollTo({
                            left: cardLeft - (programsCarousel.offsetWidth - card.offsetWidth) / 2,
                            behavior: 'smooth'
                        });
                    }
                });
            });
            
            // Set initial active dot
            updateActiveDot();
        }
    }

    // Filter functionality
    const programCards = document.querySelectorAll('.program-card');
    const levelFilters = document.querySelectorAll('.filter-group:first-child .filter-btn');
    const typeFilters = document.querySelectorAll('.filter-group:last-child .filter-btn');
    
    function applyFilters() {
        const activeLevel = document.querySelector('.filter-group:first-child .filter-btn.active')?.getAttribute('data-filter') || 'all';
        const activeType = document.querySelector('.filter-group:last-child .filter-btn.active')?.getAttribute('data-type-filter') || 'all';
        
        programCards.forEach(card => {
            const cardLevel = card.getAttribute('data-level');
            const cardType = card.getAttribute('data-type');
            
            const levelMatch = activeLevel === 'all' || cardLevel === activeLevel;
            const typeMatch = activeType === 'all' || cardType === activeType;
            
            if (levelMatch && typeMatch) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    // Level filter buttons
    levelFilters.forEach(btn => {
        btn.addEventListener('click', function() {
            const group = this.closest('.filter-group');
            group.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            applyFilters();
        });
    });
    
    // Type filter buttons
    typeFilters.forEach(btn => {
        btn.addEventListener('click', function() {
            const group = this.closest('.filter-group');
            group.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            applyFilters();
        });
    });

    // Statistics counter animation
    const statNumbers = document.querySelectorAll('.stat-number');
    
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-target'));
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                element.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        };
        
        updateCounter();
    }
    
    // Intersection Observer for statistics section
    const statsSection = document.querySelector('.statistics-section');
    if (statsSection && statNumbers.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    statNumbers.forEach(stat => {
                        if (stat.textContent === '0') {
                            animateCounter(stat);
                        }
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(statsSection);
    }

    // FAQ Accordion functionality
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.closest('.faq-item');
            const isActive = faqItem.classList.contains('active');
            const answer = faqItem.querySelector('.faq-answer');
            
            // Close all other FAQ items
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                    item.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                }
            });
            
            // Toggle current item
            if (isActive) {
                faqItem.classList.remove('active');
                this.setAttribute('aria-expanded', 'false');
            } else {
                faqItem.classList.add('active');
                this.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Application Form - WhatsApp Integration
    const applicationForm = document.getElementById('applicationForm');
    const whatsappNumber = '601162642929'; // Replace with your actual WhatsApp business number (format: country code + number without + or spaces)
    
    applicationForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = {
            fullName: document.getElementById('fullName').value.trim(),
            nationality: document.getElementById('nationality').value,
            phoneNumber: document.getElementById('phoneNumber').value.trim(),
            email: document.getElementById('email').value.trim(),
            preferredCourse: document.getElementById('preferredCourse').value
        };
        
        // Validate form
        if (!formData.fullName || !formData.nationality || !formData.phoneNumber || 
            !formData.email || !formData.preferredCourse) {
            alert('Please fill in all required fields.');
            return;
        }
        
        if (!document.getElementById('terms').checked) {
            alert('Please agree to the terms and conditions.');
            return;
        }
        
        // Generate WhatsApp message
        const message = `Hello ASAF Team,

I am interested in joining ASAF. Please find my details below:

*Full Name:* ${formData.fullName}
*Nationality:* ${formData.nationality}
*Phone Number:* ${formData.phoneNumber}
*Email:* ${formData.email}
*Preferred Course:* ${formData.preferredCourse}

I look forward to hearing from you.

Thank you!`;
        
        // Encode message for URL
        const encodedMessage = encodeURIComponent(message);
        
        // Create WhatsApp URL
        const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
        
        // Open WhatsApp in new tab
        window.open(whatsappURL, '_blank');
    });
})();
