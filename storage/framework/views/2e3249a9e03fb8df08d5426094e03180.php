

<?php $__env->startSection('title', 'About ASAF - Asia School of Accounting & Finance'); ?>

<?php $__env->startSection('content'); ?>
<div class="homepage">
    <?php echo $__env->make('partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="hero-background-pattern"></div>
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">ABOUT ASAF</h1>
                <p class="hero-description">
                    Excellence in accounting and finance education, empowering future professionals with cutting-edge knowledge and practical skills for global success.
                </p>
                <div class="hero-actions">
                    <a href="<?php echo e(route('home')); ?>#application-form" class="btn btn-primary">
                        Apply Now
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="graduates-image">
                    <img src="<?php echo e(asset('assets/newabout.png')); ?>" alt="ASAF Graduates" class="graduates-photo active">
                </div>
            </div>
        </div>
        
        <!-- Feature Highlights Section -->
        <div class="feature-highlights">
            <div class="feature-item">
                <div class="feature-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Best Education</h3>
                    <p class="feature-description">Comprehensive curriculum designed by industry experts and academic leaders</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Top Instructors</h3>
                    <p class="feature-description">Learn from distinguished faculty with real-world experience and expertise</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                        <line x1="8" y1="21" x2="16" y2="21"></line>
                        <line x1="12" y1="17" x2="12" y2="21"></line>
                        <rect x="6" y="6" width="12" height="8" rx="1"></rect>
                        <line x1="8" y1="10" x2="16" y2="10"></line>
                        <line x1="8" y1="12" x2="14" y2="12"></line>
                    </svg>
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Online Education</h3>
                    <p class="feature-description">Flexible learning options with cutting-edge digital platforms and resources</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Executive Summary -->
    <section class="executive-summary" id="mission">
        <div class="summary-gradient-container">
            <!-- Left side with image background -->
            <div class="summary-image-section">
                <div class="summary-image-background">
                    <img src="<?php echo e(asset('assets/uni.jpg')); ?>" alt="ASAF University" class="summary-bg-image active">
                    <img src="<?php echo e(asset('assets/uni3.jpg')); ?>" alt="ASAF University" class="summary-bg-image">
                </div>
            </div>
            
            <!-- Right side with white background -->
            <div class="summary-content-section">
                <div class="summary-content-wrapper">
                    <h2 class="summary-title">Executive Summary</h2>
                    <p class="summary-description">
                        ASAF is envisioned as <span class="highlight-primary">Asia's leading hub</span> for excellence in accounting, finance, and business 
                        education bridging professional standards, global best practices, and ethical leadership. 
                        Positioned at the crossroads of Asia's dynamic financial markets, ASAF integrates academic rigour, 
                        professional pathways <span class="highlight-primary">(ACCA, ACA, CPA, CIMA)</span>, and cutting-edge innovations such as 
                        <span class="highlight-primary">FinTech, ESG reporting, and Islamic finance</span>.
                    </p>
                    <p class="summary-description">
                        Through strategic collaborations with international professional bodies, regulators, and industry 
                        leaders, ASAF aspires to become the <span class="highlight-primary">premier talent incubator</span> for globally competitive accountants 
                        and finance professionals, empowering graduates to thrive in the era of digital transformation 
                        and sustainability.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision Section -->
    <section class="vision-section" id="vision">
        <div class="vision-background"></div>
        <div class="vision-overlay"></div>
        <div class="vision-content">
            <h2 class="vision-title">Vision</h2>
            <div class="vision-list">
                <div class="vision-item">
                    <p>"To be Asia's most impactful school of accounting and finance, producing globally competent,
                    ethically driven, and future-ready professionals who lead transformation in business, society, and
                    governance."</p>
                </div>
                <div class="vision-item">
                    <p>"At ASAF, we strive to be Asia's most impactful school of accounting and finance — producing
                    globally competent, ethically driven, and future-ready professionals who lead transformation in
                    business, society, and governance."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Statements Section -->
    <section class="mission-statements-section">
        <div class="container">
            <div class="mission-statements-header">
                <h2 class="mission-statements-title">Mission Statements</h2>
            </div>
            <div class="mission-statements-grid">
                <!-- Excellence in Education Card -->
                <div class="mission-statement-card">
                    <div class="mission-statement-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                    </div>
                    <div class="mission-statement-content">
                        <h3 class="mission-statement-title">EXCELLENCE IN EDUCATION</h3>
                        <p class="mission-statement-description">
                            Deliver world-class accounting and finance programmes aligned with international standards and MQF 2.0, integrating both academic depth and industry relevance.
                        </p>
                    </div>
                </div>

                <!-- Professional Empowerment Card -->
                <div class="mission-statement-card">
                    <div class="mission-statement-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="mission-statement-content">
                        <h3 class="mission-statement-title">PROFESSIONAL EMPOWERMENT</h3>
                        <p class="mission-statement-description">
                            Forge pathways with global professional bodies (ACCA, ACA, CPA, CFA, CIMA) to accelerate student progression toward certification and career recognition.
                        </p>
                    </div>
                </div>

                <!-- Innovation & Sustainability Card -->
                <div class="mission-statement-card">
                    <div class="mission-statement-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <div class="mission-statement-content">
                        <h3 class="mission-statement-title">INNOVATION & SUSTAINABILITY</h3>
                        <p class="mission-statement-description">
                            Embed digital transformation, fintech, and ESG principles into curriculum and research, preparing graduates to address emerging challenges.
                        </p>
                    </div>
                </div>

                <!-- Regional & Global Engagement Card -->
                <div class="mission-statement-card">
                    <div class="mission-statement-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M8 14s1.5 2 4 2 4-2 4-2"/>
                            <line x1="9" y1="9" x2="9.01" y2="9"/>
                            <line x1="15" y1="9" x2="15.01" y2="9"/>
                        </svg>
                    </div>
                    <div class="mission-statement-content">
                        <h3 class="mission-statement-title">REGIONAL & GLOBAL ENGAGEMENT</h3>
                        <p class="mission-statement-description">
                            Position ASAF as a centre of collaboration across Asia and beyond, connecting academia, industry, and policymakers to shape financial ecosystems.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Strategic Pillars & Cultural Code Section -->
    <section class="strategy-pillars-section">
        <div class="container">
            <div class="strategy-pillars-header">
                <h2 class="strategy-pillars-title">Strategic Pillars & Cultural Code</h2>
            </div>
            
            <div class="pillar-code-matrix">
                <!-- Top Row - Strategic Pillars -->
                <div class="pillars-row">
                    <div class="pillar-item">
                        <div class="pillar-box">
                            <h3>Academic Excellence</h3>
                            <p>Deliver <strong>world-class education</strong>, <strong>international accreditations</strong>, and <strong>dual/triple award programmes</strong> that set benchmarks for global standards.</p>
                        </div>
                    </div>
                    <div class="pillar-item">
                        <div class="pillar-box">
                            <h3>Seamless Professional Pathways</h3>
                            <p>Integrate <strong>ACA, ACCA, CPA, CIMA, CFA certifications</strong> to <strong>fast-track global recognition</strong> and professional success.</p>
                        </div>
                    </div>
                    <div class="pillar-item">
                        <div class="pillar-box">
                            <h3>Applied Innovation</h3>
                            <p>Lead in <strong>research</strong>, <strong>fintech labs</strong>, <strong>ESG & sustainability initiatives</strong>, and <strong>industry-engaged projects</strong> to prepare graduates for emerging challenges.</p>
                        </div>
                    </div>
                    <div class="pillar-item">
                        <div class="pillar-box">
                            <h3>Forward Leadership</h3>
                            <p>Shape graduates with <strong>strong ethical values</strong>, <strong>governance principles</strong>, and <strong>leadership skills</strong> to create sustainable societal and business impact.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Middle Row - ASAF Letters -->
                <div class="letters-row">
                    <div class="letter-item">
                        <div class="letter-box">A</div>
                    </div>
                    <div class="letter-item">
                        <div class="letter-box">S</div>
                    </div>
                    <div class="letter-item">
                        <div class="letter-box">A</div>
                    </div>
                    <div class="letter-item">
                        <div class="letter-box">F</div>
                    </div>
                </div>
                
                <!-- Bottom Row - Cultural Code -->
                <div class="codes-row">
                    <div class="code-item">
                        <div class="code-box">
                            <h3>Accountability</h3>
                            <p>Uphold <strong>integrity</strong>, <strong>responsibility</strong>, and <strong>transparency</strong> in learning, research, and professional practice.</p>
                        </div>
                    </div>
                    <div class="code-item">
                        <div class="code-box">
                            <h3>Synergy</h3>
                            <p>Foster <strong>collaboration</strong> across students, faculty, industry, regulators, and global partners for <strong>collective growth</strong>.</p>
                        </div>
                    </div>
                    <div class="code-item">
                        <div class="code-box">
                            <h3>Agility</h3>
                            <p>Embrace change with <strong>adaptability</strong>, <strong>innovation</strong>, and <strong>continuous improvement</strong> in curriculum and delivery.</p>
                        </div>
                    </div>
                    <div class="code-item">
                        <div class="code-box">
                            <h3>Future-Oriented</h3>
                            <p>Think ahead, anticipate <strong>global shifts</strong> in accounting and finance, and equip graduates to lead with <strong>vision and resilience</strong>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Future?</h2>
                <p>Join ASAF and become part of Asia's most impactful school of accounting and finance.</p>
                <div class="cta-buttons">
                    <a href="<?php echo e(route('home')); ?>#application-form" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        Apply Now
                    </a>
                    <a href="<?php echo e(route('home')); ?>#programs" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                        Explore Programs
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/home.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/about.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/home.js')); ?>"></script>
<script>
    // About page specific JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        // Animate elements on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe all cards and sections
        document.querySelectorAll('.mission-statement-card, .pillar-box, .code-box, .vision-item').forEach(el => {
            observer.observe(el);
        });

        // Add hover effects to cards
        document.querySelectorAll('.mission-statement-card, .pillar-box, .code-box').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Graduates Image Carousel
        const graduatesImages = document.querySelectorAll('.graduates-photo');
        let currentImageIndex = 0;
        
        function switchGraduatesImage() {
            if (graduatesImages.length <= 1) return;
            
            // Remove active class from current image
            graduatesImages[currentImageIndex].classList.remove('active');
            
            // Move to next image
            currentImageIndex = (currentImageIndex + 1) % graduatesImages.length;
            
            // Add active class to next image
            graduatesImages[currentImageIndex].classList.add('active');
        }
        
        // Start the carousel - switch every 4 seconds
        if (graduatesImages.length > 1) {
            setInterval(switchGraduatesImage, 4000);
        }
        
        // Summary section image carousel
        let currentSummaryImageIndex = 0;
        const summaryImages = document.querySelectorAll('.summary-bg-image');
        const totalSummaryImages = summaryImages.length;
        
        function showNextSummaryImage() {
            if (totalSummaryImages <= 1) return;
            
            const currentImage = summaryImages[currentSummaryImageIndex];
            const nextImageIndex = (currentSummaryImageIndex + 1) % totalSummaryImages;
            const nextImage = summaryImages[nextImageIndex];
            
            // Fade out current image
            currentImage.classList.remove('active');
            
            // Fade in next image
            nextImage.classList.add('active');
            
            currentSummaryImageIndex = nextImageIndex;
        }

        // Start the summary carousel
        if (totalSummaryImages > 1) {
            setInterval(showNextSummaryImage, 4000); // Change image every 4 seconds
        }
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new folder\resources\views/about.blade.php ENDPATH**/ ?>