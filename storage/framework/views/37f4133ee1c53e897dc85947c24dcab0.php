<!-- Dynamic Navigation -->
<div class="dynamic-nav">
    <!-- Before Scroll - Floating Logo -->
    <div class="nav-initial">
        <div class="floating-logo">
            <a href="<?php echo e(route('home')); ?>" class="floating-logo-link">
                <img src="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>" alt="ASAF Logo" class="logo-image">
                <div class="logo-text-container">
                    <span class="logo-text">ASAF</span>
                    <div class="institution-text-wrapper">
                        <span class="institution-text">Asia School of</span>
                        <span class="institution-text">Accounting & Finance</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- After Scroll - Full Navigation -->
    <div class="nav-full">
        <!-- Top Bar - Blue Bar with Logo -->
        <div class="top-bar">
            <div class="top-bar-inner container">
                <div class="top-bar-content">
                    <!-- Center - Logo -->
                    <a href="<?php echo e(route('home')); ?>" class="top-logo">
                        <img src="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>" alt="ASAF Logo" class="logo-image">
                        <div class="logo-text-container">
                            <span class="logo-text">ASAF</span>
                            <span class="institution-text">Asia School of Accounting & Finance</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Site Header - Main Navigation -->
        <header class="site-header">
            <div class="header-inner container">
                <div class="nav-contact-info">
                    <a href="tel:+601162642929" class="nav-contact-link">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <span><span class="phone-country-code">+60 </span>11-6264-2929</span>
                    </a>
                    <a href="mailto:info@asaf.edu.my" class="nav-contact-link">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <span>info@asaf.edu.my</span>
                    </a>
                </div>
                <div class="nav-backdrop" id="navBackdrop"></div>
                <nav class="site-nav">
                    <ul class="nav-list" id="navList">
                        <li class="menu-header-item">
                            <div class="menu-header">
                                <div class="menu-logo">
                                    <img src="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>" alt="ASAF Logo" style="width: 32px; height: 32px;">
                                    <div class="menu-logo-text">
                                        <span style="font-weight: 700; color: white; font-size: 1.1rem; display: block; line-height: 1.2;">ASAF</span>
                                        <span style="font-weight: 400; color: rgba(255, 255, 255, 0.9); font-size: 0.7rem; display: block; line-height: 1.2; margin-top: 0.15rem;">Asia School of Accounting & Finance</span>
                                    </div>
                                </div>
                                <button class="menu-close-btn" id="menuCloseBtn" aria-label="Close menu">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18"></line>
                                        <line x1="6" y1="6" x2="18" y2="18"></line>
                                    </svg>
                                </button>
                            </div>
                        </li>
                        <li>
                            <a href="<?php echo e(route('home')); ?>" class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a>
                        </li>
                        <li class="has-dropdown">
                            <a href="#programs" class="nav-link">Programs</a>
                            <div class="dropdown-menu">
                                <div class="dropdown-col">
                                    <h4>Executive Programs</h4>
                                    <ul>
                                        <li><a href="#programs">6200 BEAA - Bachelor Executive</a></li>
                                        <li><a href="#programs">6120 BFTB – Financial Technology</a></li>
                                        <li><a href="#programs">7600 MAFA - Master Executive</a></li>
                                        <li><a href="#programs">Bachelor Executive ACA + IPA</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown-col">
                                    <h4>Master Programs</h4>
                                    <ul>
                                        <li><a href="#programs">Master Executive Islamic Finance</a></li>
                                        <li><a href="#programs">Master of Accountancy – UPTM</a></li>
                                        <li><a href="#programs">MBA Accounting - Putra</a></li>
                                        <li><a href="#programs">MBA Finance - Putra</a></li>
                                        <li><a href="#programs">Master Accounting Syariah - USIM</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown-col">
                                    <h4>Certifications</h4>
                                    <ul>
                                        <li><a href="#programs">CACA – ACA Malaysia</a></li>
                                        <li><a href="#programs">ACCA-FIA</a></li>
                                        <li><a href="#programs">ACCA</a></li>
                                        <li><a href="#programs">PhD Programs</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="<?php echo e(route('about')); ?>" class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a>
                        </li>
                        <li class="has-dropdown">
                            <a href="#news" class="nav-link">News & Events</a>
                            <div class="dropdown-menu">
                                <div class="dropdown-col">
                                    <h4>Latest News</h4>
                                    <ul>
                                        <li><a href="#news">Research Updates</a></li>
                                        <li><a href="#news">Industry Partnerships</a></li>
                                        <li><a href="#news">Student Achievements</a></li>
                                        <li><a href="#news">Faculty Highlights</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown-col">
                                    <h4>Events</h4>
                                    <ul>
                                        <li><a href="#events">Upcoming Events</a></li>
                                        <li><a href="#events">Workshops</a></li>
                                        <li><a href="#events">Conferences</a></li>
                                        <li><a href="#events">Seminars</a></li>
                                    </ul>
                                </div>
                                <div class="dropdown-col">
                                    <h4>Resources</h4>
                                    <ul>
                                        <li><a href="#resources">Publications</a></li>
                                        <li><a href="#resources">Research Papers</a></li>
                                        <li><a href="#resources">Case Studies</a></li>
                                        <li><a href="#resources">Downloads</a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="#admissions" class="nav-link">Admissions</a>
                        </li>
                        <li>
                            <a href="#contact" class="nav-link">Contact</a>
                        </li>
                    </ul>
                    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </nav>
                <div class="nav-auth-buttons">
                    <a href="/admin" class="btn-nav btn-nav-admin">Admin Panel</a>
                </div>
            </div>
        </header>
    </div>
</div>

<?php /**PATH C:\xampp\htdocs\ASAF\resources\views/partials/navbar.blade.php ENDPATH**/ ?>