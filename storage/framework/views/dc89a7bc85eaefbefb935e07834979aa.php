<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<div class="homepage">
    <?php echo $__env->make('partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Hero Section -->
    <section class="hero" role="region" aria-label="Featured">
        <div class="hero-image hero-image-1" style="background-image: url('<?php echo e(asset('assets/GettyImages-501224618.webp')); ?>')"></div>
        <div class="hero-overlay"></div>
        
        <!-- Left Navigation Icon -->
        <div class="hero-nav-left">
            <button class="hero-nav-btn" id="heroMenuBtn" aria-label="Open menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
        
        <!-- Right Navigation Icon -->
        <div class="hero-nav-right">
            <button class="hero-nav-btn" id="heroSearchBtn" aria-label="Open search">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </button>
        </div>
        
        <div class="container hero-content">
            <div class="hero-text-container">
                <div class="hero-title-wrapper">
                    <h1 class="hero-title-line1">LEARN THE</h1>
                    <h1 class="hero-title-line2">FUTURE WAY</h1>
                </div>
                <p class="hero-description">Welcome to ASAF, where we're shaping the future of business education today. Our mission is to empower individuals to reach their full potential and achieve their educational goals in accounting and finance.</p>
                <div class="hero-actions">
                    <a href="#application-form" class="btn btn-hero-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        APPLY NOW
                    </a>
                    <a href="<?php echo e(route('about')); ?>" class="btn btn-hero-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                            <path d="M12 17h.01"/>
                        </svg>
                        ABOUT US
                    </a>
                    <a href="#contact" class="btn btn-hero-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Scroll Down Indicator -->
        <div class="scroll-indicator" id="scrollIndicator">
            <div class="scroll-arrow">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M7 13l3 3 3-3"/>
                    <path d="M7 6l3 3 3-3"/>
                </svg>
            </div>
            <span class="scroll-text">Scroll to explore</span>
        </div>
    </section>

    <!-- Partner Universities Section -->
    <section class="partners-section">
        <div class="partners-container">
            <div class="partners-track">
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/MU.png')); ?>" alt="Macquarie University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/OBU.png')); ?>" alt="Oxford Brookes University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/RU.png')); ?>" alt="Rowan University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/UNIRAZAK.png')); ?>" alt="UNIRAZAK">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/WSM.png')); ?>" alt="Warsaw Management University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/AICSA.png')); ?>" alt="AICSA">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/ATHE.png')); ?>" alt="ATHE">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/CGU.png')); ?>" alt="Central Global University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/CHARTERED.png')); ?>" alt="Chartered Institute">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/CMI.png')); ?>" alt="Chartered Management Institute">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/IUC.png')); ?>" alt="Innovative University College">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/KC.png')); ?>" alt="King's College">
                </div>
                <!-- Duplicate logos for seamless loop -->
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/MU.png')); ?>" alt="Macquarie University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/OBU.png')); ?>" alt="Oxford Brookes University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/RU.png')); ?>" alt="Rowan University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/UNIRAZAK.png')); ?>" alt="UNIRAZAK">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/WSM.png')); ?>" alt="Warsaw Management University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/AICSA.png')); ?>" alt="AICSA">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/ATHE.png')); ?>" alt="ATHE">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/CGU.png')); ?>" alt="Central Global University">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/CHARTERED.png')); ?>" alt="Chartered Institute">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/CMI.png')); ?>" alt="Chartered Management Institute">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/IUC.png')); ?>" alt="Innovative University College">
                </div>
                <div class="partner-logo">
                    <img src="<?php echo e(asset('assets/KC.png')); ?>" alt="King's College">
                </div>
            </div>
        </div>
    </section>

    <!-- Lecturers Section -->
    <section class="lecturers-section">
        <div class="container">
            <h2 class="lecturers-title">Learn from experts at the world's top organizations</h2>
            <div class="lecturers-grid">
                <div class="lecturer-card">
                    <div class="lecturer-image">
                        <img src="<?php echo e(asset('assets/prof4.jpeg')); ?>" alt="Lecturer 1">
                    </div>
                    <div class="lecturer-info">
                        <h3 class="lecturer-name">Dr. Sarah Johnson</h3>
                        <p class="lecturer-title">Professor of Finance</p>
                        <p class="lecturer-org">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Harvard Business School
                        </p>
                    </div>
                </div>
                <div class="lecturer-card">
                    <div class="lecturer-image">
                        <img src="<?php echo e(asset('assets/prof5.jpg')); ?>" alt="Lecturer 2">
                    </div>
                    <div class="lecturer-info">
                        <h3 class="lecturer-name">Prof. Michael Chen</h3>
                        <p class="lecturer-title">Senior Financial Analyst</p>
                        <p class="lecturer-org">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Goldman Sachs
                        </p>
                    </div>
                </div>
                <div class="lecturer-card">
                    <div class="lecturer-image">
                        <img src="<?php echo e(asset('assets/prof6.jpg')); ?>" alt="Lecturer 3">
                    </div>
                    <div class="lecturer-info">
                        <h3 class="lecturer-name">Dr. Emily Rodriguez</h3>
                        <p class="lecturer-title">Chief Financial Officer</p>
                        <p class="lecturer-org">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            Deloitte
                        </p>
                    </div>
                </div>
                <div class="lecturer-card">
                    <div class="lecturer-image">
                        <img src="<?php echo e(asset('assets/prof4.jpeg')); ?>" alt="Lecturer 4">
                    </div>
                    <div class="lecturer-info">
                        <h3 class="lecturer-name">Prof. David Kim</h3>
                        <p class="lecturer-title">Financial Technology Director</p>
                        <p class="lecturer-org">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            JP Morgan Chase
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Section -->
    <section class="programs-section" id="programs">
        <div class="container">
            <div class="programs-header">
                <h2 class="programs-title">Programs at ASAF</h2>
            </div>

            <!-- Filters -->
            <div class="programs-filters">
                <div class="filter-group">
                    <label class="filter-label">PROGRAM LEVEL:</label>
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="all">All</button>
                        <button class="filter-btn" data-filter="executive">Executive</button>
                        <button class="filter-btn" data-filter="mqa">MQA</button>
                        <button class="filter-btn" data-filter="certified">Certified</button>
                        <button class="filter-btn" data-filter="acca">ACCA</button>
                    </div>
                </div>
                <div class="filter-group">
                    <label class="filter-label">COURSE TYPE:</label>
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-type-filter="all">All</button>
                        <button class="filter-btn" data-type-filter="accounting">Accounting</button>
                        <button class="filter-btn" data-type-filter="finance">Finance</button>
                    </div>
                </div>
            </div>

            <!-- Programs Carousel -->
            <div class="programs-carousel-wrapper">
                <button class="carousel-nav carousel-prev" id="programsPrev" aria-label="Previous">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </button>
                <div class="programs-carousel" id="programsCarousel">
                    <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        // Map program type to data-level attribute
                        $levelMap = [
                            'Executive' => 'executive',
                            'MQA' => 'mqa',
                            'Certified' => 'certified',
                            'ACCA' => 'acca',
                        ];
                        $dataLevel = strtolower($levelMap[$program->type] ?? $program->type);
                        $dataType = strtolower($program->category);
                        
                        // Specific images for certain programs
                        if ($program->title === 'MBA Finance - Putra Business School' || $program->title === 'Master of Accountancy - UPTM') {
                            $programImage = 'digitalbanking.jpg';
                        } else {
                            // Available images for program cards
                            $availableImages = [
                                'account1.jpg',
                                'account2.jpg',
                                'account3.jpg',
                                'accounting.jpg',
                                'accounting-income.webp',
                                'fintechimage.webp',
                                'images.jpg',
                                'news1.jpg',
                                'prodev.jpg',
                                'download.jpeg',
                                'download1.jpeg',
                                'download (2).jpeg',
                                'uni.jpg',
                                'uni3.jpg',
                            ];
                            
                            // Assign different image to each program based on program ID for consistency
                            // This ensures the same program gets the same image everywhere
                            $programId = $program->id ?? $index;
                            $imageIndex = $programId % count($availableImages);
                            $programImage = $availableImages[$imageIndex];
                        }
                    ?>
                    <a href="<?php echo e(route('programs.show', $program->slug)); ?>" class="program-card" data-level="<?php echo e($dataLevel); ?>" data-type="<?php echo e($dataType); ?>" style="text-decoration: none; color: inherit; display: block;">
                        <div class="program-image-wrapper">
                            <img src="<?php echo e(asset('assets/' . $programImage)); ?>" alt="<?php echo e($program->title); ?>" class="program-image">
                            <span class="program-tag <?php echo e($dataLevel); ?>"><?php echo e($program->type); ?></span>
                        </div>
                        <div class="program-content">
                            <div class="program-instructor">
                                <img src="<?php echo e(asset($program->instructor_photo)); ?>" alt="<?php echo e($program->instructor); ?>" class="instructor-avatar">
                                <span class="instructor-name"><?php echo e($program->instructor); ?></span>
                            </div>
                            <h3 class="program-name"><?php echo e($program->title); ?></h3>
                            <p class="program-description"><?php echo e(Str::limit($program->description, 100)); ?></p>
                            <div class="program-rating">
                                <div class="stars">
                                    <span>★★★★★</span>
                                </div>
                                <span class="rating-text"><?php echo e($program->rating); ?> (<?php echo e(rand(500, 1500)); ?> ratings)</span>
                            </div>
                            <div class="program-price">RM <?php echo e(number_format($program->price)); ?>/year</div>
                        </div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <button class="carousel-nav carousel-next" id="programsNext" aria-label="Next">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </button>
            </div>
            <!-- Dot Indicators (Mobile Only) -->
            <div class="programs-carousel-dots" id="programsCarouselDots">
                <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="dot-indicator" data-index="<?php echo e($index); ?>" aria-label="Go to program <?php echo e($index + 1); ?>" type="button"></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics-section">
        <div class="container">
            <div class="statistics-grid">
                <div class="stat-item">
                    <div class="stat-item-wrapper">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                    <div class="stat-number" data-target="5000">0</div>
                    </div>
                    <div class="stat-label">Students Enrolled</div>
                </div>
                <div class="stat-item">
                    <div class="stat-item-wrapper">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                <line x1="8" y1="7" x2="18" y2="7"/>
                                <line x1="8" y1="12" x2="18" y2="12"/>
                                <line x1="8" y1="17" x2="13" y2="17"/>
                            </svg>
                        </div>
                    <div class="stat-number" data-target="50">0</div>
                    </div>
                    <div class="stat-label">Programs Offered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-item-wrapper">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                <path d="M2 17l10 5 10-5"/>
                                <path d="M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                    <div class="stat-number" data-target="200">0</div>
                    </div>
                    <div class="stat-label">Expert Faculty</div>
                </div>
                <div class="stat-item">
                    <div class="stat-item-wrapper">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                                <path d="M4 22h16"/>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                            </svg>
                        </div>
                    <div class="stat-number" data-target="95">0</div>
                    </div>
                    <div class="stat-label">Success Rate %</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Student Feedback Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="testimonials-title">What our students say</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-photo">
                        <img src="<?php echo e(asset('assets/studfeedback1.jpg')); ?>" alt="Sarah Chen">
                    </div>
                    <div class="testimonial-content">
                        <div class="testimonial-header">
                            <h3 class="testimonial-name">Sarah Chen</h3>
                            <div class="verified-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                        </div>
                        <p class="testimonial-quote">"ASAF's MSc Finance program transformed my understanding of ethical finance in emerging markets. The faculty's real-world experience and innovative teaching methods helped me develop critical thinking skills that I now apply daily in my role as a financial analyst."</p>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-photo">
                        <img src="<?php echo e(asset('assets/studfeedback2.jpg')); ?>" alt="Marcus Wong">
                    </div>
                    <div class="testimonial-content">
                        <div class="testimonial-header">
                            <h3 class="testimonial-name">Marcus Wong</h3>
                            <div class="verified-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                        </div>
                        <p class="testimonial-quote">"The MBA program at ASAF provided me with invaluable experience in investment banking across Southeast Asian markets. Through industry projects and partnerships with leading financial institutions, I gained hands-on experience that directly led to my current role at a major investment bank."</p>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-photo">
                        <img src="<?php echo e(asset('assets/studfeedback3.jpg')); ?>" alt="Amelia Smith">
                    </div>
                    <div class="testimonial-content">
                        <div class="testimonial-header">
                            <h3 class="testimonial-name">Amelia Smith</h3>
                            <div class="verified-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                        </div>
                        <p class="testimonial-quote">"Faculty mentorship and research opportunities at ASAF helped launch my PhD journey in quantitative finance. The supportive academic environment and cutting-edge research facilities provided the perfect foundation for my doctoral studies."</p>
                    </div>
                </div>
            </div>
        </div>
        
            </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2 class="faq-title">Quick answers to <span class="faq-title-accent">common questions</span></h2>
            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>What programs does ASAF offer?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p>ASAF offers a comprehensive range of programs including Master of Science (MSc) in Finance, Master of Business Administration (MBA), and PhD programs in Quantitative Finance. We also provide specialized programs in investment banking, ethical finance, and emerging markets finance.</p>
        </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>What are the admission requirements?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p>Admission requirements vary by program. Generally, applicants need a bachelor's degree from a recognized institution, relevant work experience, English language proficiency, and letters of recommendation. Specific requirements for each program are detailed in our admissions section.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Do you offer online learning options?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p>Yes, ASAF offers flexible learning options including online courses, hybrid programs, and part-time study options. Our online platform provides interactive learning experiences with access to faculty, resources, and peer collaboration.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>What career support do you provide?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p>ASAF provides comprehensive career support including career counseling, resume building, interview preparation, networking opportunities, and connections with industry partners. Our career services team works closely with leading financial institutions to help students secure positions in investment banking, financial analysis, and related fields.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question" aria-expanded="false">
                        <span>Do you offer financial aid and scholarships?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <p>Yes, ASAF offers various financial aid options including merit-based scholarships, need-based grants, and payment plans. We also have partnerships with financial institutions that provide student loans and funding opportunities. Contact our admissions office for detailed information about available financial aid programs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact/Application Form Section -->
    <section id="application-form" class="application-section">
        <div class="container">
            <div class="application-content">
                <div class="application-text">
                    <h2 class="application-title">Interested to Join ASAF? Let's Get Started!</h2>
                    <p class="application-description">At ASAF, we're committed to providing quality and affordable education that prepares you for the real world. Our programmes are designed to match current industry needs, guided by experienced educators. Join a vibrant learning community where your growth and success matter!</p>
                    <p class="application-description">Take the first step towards your future with ASAF. Fill in your details and our team will reach out to guide you through the next steps, from choosing the right course to understanding the enrolment process.</p>
                </div>
                <div class="application-form-wrapper">
                    <form class="application-form" id="applicationForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullName">Full Name <span class="required">*</span></label>
                                <input type="text" id="fullName" name="fullName" placeholder="Full Name" required>
                            </div>
                            <div class="form-group">
                                <label for="nationality">Nationality <span class="required">*</span></label>
                                <select id="nationality" name="nationality" required>
                                    <option value="">Select Nationality</option>
                                    <option value="Malaysian">Malaysian</option>
                                    <option value="Singaporean">Singaporean</option>
                                    <option value="Indonesian">Indonesian</option>
                                    <option value="Thai">Thai</option>
                                    <option value="Vietnamese">Vietnamese</option>
                                    <option value="Filipino">Filipino</option>
                                    <option value="Chinese">Chinese</option>
                                    <option value="Indian">Indian</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phoneNumber">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="phoneNumber" name="phoneNumber" placeholder="Phone Number" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input type="email" id="email" name="email" placeholder="Email" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group form-group-full">
                                <label for="preferredCourse">Preferred Course <span class="required">*</span></label>
                                <select id="preferredCourse" name="preferredCourse" required>
                                    <option value="">Select Preferred Course</option>
                                    <?php
                                        $groupedPrograms = $programs->groupBy('type');
                                    ?>
                                    <?php $__currentLoopData = $groupedPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $typePrograms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <optgroup label="<?php echo e($type); ?> Programs">
                                            <?php $__currentLoopData = $typePrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($program->title); ?>"><?php echo e($program->title); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </optgroup>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="terms" name="terms" required>
                                <span>I agree to ASAF's <a href="#terms" class="link">terms and conditions</a> & <a href="#privacy" class="link">privacy policy</a>.</span>
                            </label>
                        </div>
                        <div class="whatsapp-note">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            </svg>
                            <span>You'll be redirected to WhatsApp after submission</span>
                        </div>
                        <button type="submit" class="submit-btn">
                            SUBMIT
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Modal -->
    <div class="search-modal" id="searchModal">
        <div class="search-modal-overlay"></div>
        <div class="search-modal-content">
            <button class="search-modal-close" id="searchModalClose" aria-label="Close search">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
            <div class="search-container">
                <h2 class="search-title">Search</h2>
                <form class="search-form" id="searchForm">
                    <div class="search-input-wrapper">
                        <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        <input type="text" class="search-input" id="searchInput" placeholder="Search for programs, courses, or information..." autocomplete="off">
                        <button type="submit" class="search-submit" aria-label="Search">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </button>
                    </div>
                </form>
                <div class="search-results" id="searchResults"></div>
            </div>
        </div>
    </div>

    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/home.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/home.js')); ?>"></script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new folder\resources\views/home.blade.php ENDPATH**/ ?>