@extends('layouts.app')

@section('title', $program['title'] . ' - ASAF')

@section('content')
<div class="homepage">
<!-- Program Hero Section with Carousel Layout -->
<section class="program-hero-carousel">
    <div class="hero-container">
        <!-- Left Content Section -->
        <div class="hero-left-content" style="width: 100%; max-width: 100%; box-sizing: border-box; padding-left: 0; margin-left: 0;">
            <div class="program-breadcrumb" style="width: 100%; max-width: 100%; box-sizing: border-box; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal; padding-left: 0; margin-left: 0;">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Programs</span>
                <span>/</span>
                <span>{{ $program['title'] }}</span>
            </div>
            
            <div class="program-header" style="width: 100%; max-width: 100%; box-sizing: border-box; padding-left: 0; margin-left: 0;">
                <h1 class="program-title" id="programTitle" style="width: 100%; max-width: 100%; box-sizing: border-box; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal; overflow: visible; padding-left: 0; margin-left: 0;">{{ $program['title'] }}</h1>
                <p class="program-description" id="programDescription" style="width: 100%; max-width: 100%; box-sizing: border-box; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal; overflow: visible; padding-left: 0; margin-left: 0;">{{ $program['description'] }}</p>
                
                <div class="program-meta">
                    <div class="meta-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <span id="programRating">{{ $program['rating'] }}/5</span>
                    </div>
                    <div class="meta-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                        <span id="programLevel">{{ $program['level'] }}</span>
                    </div>
                    <div class="meta-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12,6 12,12 16,14"/>
                        </svg>
                        <span id="programDuration">{{ $program['duration'] }}</span>
                    </div>
                </div>
                
                <a href="{{ route('home') }}#application-form" class="apply-button btn btn-primary" id="applyBtn">
                    <span>Apply Now</span>
                    <svg class="btn-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Right Carousel Section -->
        <div class="hero-right-carousel">
            <div class="carousel-container">
                <div class="carousel-track" id="carouselTrack">
                    @foreach($carouselPrograms as $index => $carouselProgram)
                    <div class="carousel-card" 
                         data-program-id="{{ $carouselProgram['id'] }}"
                         data-program-slug="{{ e($carouselProgram['slug']) }}"
                         role="button"
                         tabindex="0"
                         aria-label="View {{ e($carouselProgram['title']) }} program">
                        <div class="card-image">
                            @php
                                // Use the same image assignment logic as homepage program cards
                                // Specific images for certain programs
                                if (isset($carouselProgram['title']) && ($carouselProgram['title'] === 'MBA Finance - Putra Business School' || $carouselProgram['title'] === 'Master of Accountancy - UPTM')) {
                                    $selectedImage = 'digitalbanking.jpg';
                                } else {
                                    // Available images for program cards (same as homepage)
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
                                    $programId = $carouselProgram['id'] ?? $index;
                                    $imageIndex = $programId % count($availableImages);
                                    $selectedImage = $availableImages[$imageIndex];
                                }
                            @endphp
                            <img src="{{ asset('assets/' . $selectedImage) }}" alt="{{ $carouselProgram['title'] }}">
                            <div class="card-overlay">
                                <div class="card-badge">{{ $carouselProgram['type'] }}</div>
                            </div>
                        </div>
                        <div class="card-content" style="width: 100%; max-width: 100%; box-sizing: border-box;">
                            <h3 style="width: 100%; max-width: 100%; box-sizing: border-box; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word; white-space: normal; overflow: visible;">{{ $carouselProgram['title'] }}</h3>
                            <div class="card-meta">
                                <span>
                                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12,6 12,12 16,14"/>
                                    </svg>
                                    {{ $carouselProgram['duration'] }}
                                </span>
                                <span>
                                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="12" y1="1" x2="12" y2="23"/>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                    </svg>
                                    RM {{ number_format($carouselProgram['price']) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Carousel Navigation -->
            <div class="carousel-navigation">
                <button class="carousel-btn prev-btn" type="button" aria-label="Previous programs">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15,18 9,12 15,6"/>
                    </svg>
                </button>
                <button class="carousel-btn next-btn" type="button" aria-label="Next programs">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9,18 15,12 9,6"/>
                    </svg>
                </button>
            </div>
            <!-- Hero Carousel Dot Indicators (Mobile Only) -->
            <div class="hero-carousel-dots" id="heroCarouselDots">
                @foreach($carouselPrograms as $index => $carouselProgram)
                <button class="dot-indicator" data-index="{{ $index }}" aria-label="Go to program {{ $index + 1 }}" type="button"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Program Details Section -->
<section class="program-details">
    <div class="container">
        <div class="program-details-grid">
            <!-- Main Content -->
            <div class="program-main-content">
                <!-- Program Overview -->
                <div class="program-section" style="--bg-image: url('{{ asset('assets/uni.jpg') }}');">
                    <h2>Program Overview</h2>
                    <div class="program-content">
                        @if(isset($program['content']) && !empty($program['content']))
                            <div class="program-overview-text">
                                {{ nl2br(e($program['content'])) }}
                            </div>
                        @else
                            <p>This comprehensive {{ $program['category'] ?? 'professional' }} program is designed to provide you with the knowledge, skills, and credentials needed to excel in your career.</p>
                        @endif
                        
                        <div class="overview-highlights">
                            <div class="highlight-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>Industry-recognized certification upon completion</span>
                            </div>
                            <div class="highlight-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>Expert-led instruction from industry professionals</span>
                            </div>
                            <div class="highlight-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>Flexible learning schedule to fit your lifestyle</span>
                            </div>
                            <div class="highlight-item">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                                <span>Career support and networking opportunities</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Learning Outcomes -->
                <div class="program-section" style="--bg-image: url('{{ asset('assets/uni.jpg') }}');">
                    <h2>What You'll Learn</h2>
                    <div class="program-content">
                        <p class="learning-outcomes-intro">Upon successful completion of this program, you will have mastered key competencies and developed practical skills that directly apply to your professional career.</p>
                        <div class="learning-outcomes">
                            @if(isset($program['learning_outcomes']) && is_array($program['learning_outcomes']) && count($program['learning_outcomes']) > 0)
                                @foreach($program['learning_outcomes'] as $outcome)
                                <div class="outcome-item">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 6L9 17l-5-5"/>
                                    </svg>
                                    <span>{{ $outcome }}</span>
                                </div>
                                @endforeach
                            @else
                                <div class="outcome-item">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 6L9 17l-5-5"/>
                                    </svg>
                                    <span>Master core principles and methodologies</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Testimonials -->
                <div class="program-section" style="--bg-image: url('{{ asset('assets/uni.jpg') }}');">
                    <h2>Student Testimonials</h2>
                    <div class="program-content">
                        <div class="testimonials-grid">
                            <div class="testimonial-item">
                                <div class="testimonial-content">
                                    <div class="testimonial-quote">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/>
                                            <path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 .825.75 1 1.5 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/>
                                        </svg>
                                    </div>
                                    <p>"This program completely transformed my understanding and opened doors to executive positions I never thought possible. The instructors were world-class, and the practical projects gave me confidence to take on real challenges."</p>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-avatar">
                                        <img src="{{ asset('assets/studfeedback1.jpg') }}" alt="Sarah Johnson" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span style="display: none;">SJ</span>
                                    </div>
                                    <div class="author-info">
                                        <h5>Sarah Johnson</h5>
                                        <span>Senior Manager, ABC Corporation</span>
                                        <span class="author-program">Graduated: {{ $program['category'] ?? 'Professional' }} Program 2024</span>
                                    </div>
                                    <div class="testimonial-rating">
                                        <span>★★★★★</span>
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial-item">
                                <div class="testimonial-content">
                                    <div class="testimonial-quote">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/>
                                            <path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 .825.75 1 1.5 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/>
                                        </svg>
                                    </div>
                                    <p>"The practical approach and real-world case studies made learning engaging and immediately applicable to my career. I applied techniques from the program during my capstone project, and my company was so impressed."</p>
                                </div>
                                <div class="testimonial-author">
                                    <div class="author-avatar">
                                        <img src="{{ asset('assets/studfeedback2.jpg') }}" alt="Michael Chen" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <span style="display: none;">MC</span>
                                    </div>
                                    <div class="author-info">
                                        <h5>Michael Chen</h5>
                                        <span>Executive Director, XYZ Limited</span>
                                        <span class="author-program">Graduated: {{ $program['category'] ?? 'Professional' }} Program 2023</span>
                                    </div>
                                    <div class="testimonial-rating">
                                        <span>★★★★★</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="program-sidebar">
                <!-- Program Info Card -->
                <div class="program-info-card" style="--bg-image: url('{{ asset('assets/uni.jpg') }}');">
                    <h3>Program Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Duration</label>
                            <span>{{ $program['duration'] }}</span>
                        </div>
                        <div class="info-item">
                            <label>Level</label>
                            <span>{{ $program['level'] }}</span>
                        </div>
                        <div class="info-item">
                            <label>Category</label>
                            <span>{{ $program['category'] }}</span>
                        </div>
                        @if(isset($program['start_date']) && $program['start_date'])
                        <div class="info-item">
                            <label>Start Date</label>
                            <span>{{ \Carbon\Carbon::parse($program['start_date'])->format('M d, Y') }}</span>
                        </div>
                        @endif
                        <div class="info-item">
                            <label>Certification</label>
                            <span>{{ $program['certification'] }}</span>
                        </div>
                        <div class="info-item">
                            <label>Rating</label>
                            <span>{{ $program['rating'] }}/5 ⭐</span>
                        </div>
                    </div>
                </div>

                <!-- Instructor Card -->
                <div class="instructor-card" style="--bg-image: url('{{ asset('assets/uni.jpg') }}');">
                    <h3>Lead Instructor</h3>
                    <div class="instructor-info">
                        @if(isset($program['instructor_photo']) && $program['instructor_photo'])
                        <img src="{{ asset($program['instructor_photo']) }}" alt="{{ e($program['instructor']) }}" class="instructor-photo" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        @endif
                        <div class="instructor-photo-placeholder" style="{{ isset($program['instructor_photo']) && $program['instructor_photo'] ? 'display: none;' : 'display: flex;' }}">
                            <span>{{ isset($program['instructor']) ? substr($program['instructor'], 0, 1) : '?' }}</span>
                        </div>
                        <div class="instructor-details">
                            <h4>{{ $program['instructor'] }}</h4>
                            <p class="instructor-company">{{ $program['instructor_company'] }}</p>
                            <div class="instructor-bio">
                                <p>Expert in {{ strtolower($program['category']) }} with extensive industry experience and academic excellence.</p>
                            </div>
                            <div class="instructor-credentials">
                                <div class="credential-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                                    </svg>
                                    <span>PhD in {{ $program['category'] }}</span>
                                </div>
                                <div class="credential-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    <span>15+ Years Experience</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Price Card (Instructor Card Style) -->
                <div class="instructor-card" style="--bg-image: url('{{ asset('assets/uni.jpg') }}');">
                    <h3>Program Fees</h3>
                    <div class="instructor-info">
                        <div class="program-fee-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="2" x2="12" y2="22"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                        </div>
                        <div class="instructor-details">
                            <h4>RM {{ number_format($program['price']) }}</h4>
                            <p class="instructor-company">per year</p>
                            <div class="instructor-bio">
                                <p>Includes materials, certification, and support</p>
                            </div>
                            <div class="instructor-credentials">
                                <div class="credential-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 11l3 3L22 4"/>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                    </svg>
                                    <span>Full Payment (5% discount)</span>
                                </div>
                                <div class="credential-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 11l3 3L22 4"/>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                    </svg>
                                    <span>Semester Payment</span>
                                </div>
                                <div class="credential-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 11l3 3L22 4"/>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                    </svg>
                                    <span>Monthly Installments</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Related Programs -->
@if(count($relatedPrograms) > 0)
<section class="related-programs">
    <div class="container">
        <h2>Related Programs</h2>
        <div class="related-programs-grid" id="relatedProgramsGrid">
            @foreach($relatedPrograms as $index => $relatedProgram)
            <div class="related-program-card">
                <div class="related-program-image">
                    @php
                        // Use the same image assignment logic as homepage program cards
                        // Specific images for certain programs
                        if (isset($relatedProgram['title']) && ($relatedProgram['title'] === 'MBA Finance - Putra Business School' || $relatedProgram['title'] === 'Master of Accountancy - UPTM')) {
                            $selectedImage = 'digitalbanking.jpg';
                        } else {
                            // Available images for program cards (same as homepage)
                            $availableImages = [
                                'account1.jpg',
                                'account2.jpg',
                                'account3.jpg',
                                'accounting.jpg',
                                'accounting-income.webp',
                                'digitalbanking.jpg',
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
                            
                            // Assign different image to each program based on index
                            // Use program ID or slug to get consistent index
                            $programId = $relatedProgram['id'] ?? $index;
                            $imageIndex = $programId % count($availableImages);
                            $selectedImage = $availableImages[$imageIndex];
                        }
                    @endphp
                    <img src="{{ asset('assets/' . $selectedImage) }}" alt="{{ $relatedProgram['title'] }}">
                    <div class="related-program-badge">
                        {{ $relatedProgram['type'] }}
                    </div>
                </div>
                <div class="related-program-content">
                    <h3>{{ $relatedProgram['title'] }}</h3>
                    <p>{{ $relatedProgram['description'] }}</p>
                    <div class="related-program-meta">
                        <span class="meta-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                            {{ $relatedProgram['duration'] }}
                        </span>
                        <span class="meta-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <line x1="12" y1="1" x2="12" y2="23"/>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                            </svg>
                            RM {{ number_format($relatedProgram['price']) }}
                        </span>
                    </div>
                    <a href="{{ route('programs.show', $relatedProgram['slug']) }}" class="related-program-link">
                        <span>Learn More</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12,5 19,12 12,19"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <!-- Dot Indicators -->
        <div class="related-programs-dots" id="relatedProgramsDots">
            @foreach($relatedPrograms as $index => $relatedProgram)
            <button class="dot-indicator" data-index="{{ $index }}" aria-label="Go to program {{ $index + 1 }}" type="button"></button>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.footer')
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/program-detail.css') }}">
<style>
body {
    margin: 0;
    padding: 0;
    width: 100%;
    overflow-x: hidden;
}

#app {
    width: 100%;
    margin: 0;
    padding: 0;
}

.homepage {
    width: 100%;
    margin: 0;
    padding: 0;
    overflow-x: hidden;
}

.program-section::before {
    background-image: var(--bg-image);
}
.program-info-card::before,
.instructor-card::before,
.price-card::before {
    background-image: var(--bg-image);
}

/* Force text wrapping on mobile */
@media (max-width: 480px) {
    .program-hero-carousel,
    .hero-container,
    .hero-left-content,
    .program-header {
        width: 100% !important;
        max-width: 100vw !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        overflow: visible !important;
        padding-left: 0.5rem !important;
        padding-right: 1rem !important;
    }
    
    .program-breadcrumb,
    .program-title,
    .program-description {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        word-break: break-word !important;
        white-space: normal !important;
        overflow: visible !important;
        text-overflow: clip !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
        display: block !important;
    }
    
    .program-breadcrumb *,
    .program-title *,
    .program-description * {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        word-break: break-word !important;
        white-space: normal !important;
        max-width: 100% !important;
    }
    
    /* Fix carousel card titles */
    .carousel-card .card-content h3 {
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        word-break: break-word !important;
        white-space: normal !important;
        overflow: visible !important;
        text-overflow: clip !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Store all carousel program data
const carouselProgramsData = @json($carouselPrograms);
const currentProgramData = @json($program);

// Carousel functionality
let currentCarouselIndex = 0;
const carouselCards = document.querySelectorAll('.carousel-card');
const totalCards = carouselCards.length;
const cardsPerView = 3;
const carouselContainer = document.querySelector('.carousel-container');
const carouselTrack = document.getElementById('carouselTrack');

function moveCarousel(direction) {
    if (!carouselContainer || !carouselTrack) return;
    
    const cardWidth = carouselCards[0]?.offsetWidth || 300;
    const gap = 12; // 0.75rem = 12px
    const scrollAmount = (cardWidth + gap) * direction;
    
    carouselContainer.scrollBy({
        left: scrollAmount,
        behavior: 'smooth'
    });
    
    // Update button states after scroll
    setTimeout(updateCarouselButtons, 300);
}

function updateCarouselButtons() {
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    if (!carouselContainer || !prevBtn || !nextBtn) return;
    
    const scrollLeft = carouselContainer.scrollLeft;
    const scrollWidth = carouselContainer.scrollWidth;
    const clientWidth = carouselContainer.clientWidth;
    
    // Disable prev button if at start
    prevBtn.classList.toggle('disabled', scrollLeft <= 10);
    
    // Disable next button if at end (with 10px tolerance)
    nextBtn.classList.toggle('disabled', scrollLeft >= scrollWidth - clientWidth - 10);
}

// Update buttons on scroll
if (carouselContainer) {
    carouselContainer.addEventListener('scroll', updateCarouselButtons);
}

function updateProgramContent(programData) {
    if (!programData) return;
    
    // Update title
    const titleEl = document.getElementById('programTitle');
    if (titleEl) titleEl.textContent = programData.title || '';
    
    // Update description
    const descEl = document.getElementById('programDescription');
    if (descEl) descEl.textContent = programData.description || '';
    
    // Update rating
    const ratingEl = document.getElementById('programRating');
    if (ratingEl) ratingEl.textContent = (programData.rating || '0') + '/5';
    
    // Update level
    const levelEl = document.getElementById('programLevel');
    if (levelEl) levelEl.textContent = programData.level || '';
    
    // Update duration
    const durationEl = document.getElementById('programDuration');
    if (durationEl) durationEl.textContent = programData.duration || '';
    
    // Update breadcrumb
    const breadcrumbEl = document.querySelector('.program-breadcrumb span:last-child');
    if (breadcrumbEl) breadcrumbEl.textContent = programData.title || '';
}

function switchToProgram(slug) {
    if (!slug) return;
    
    // Find program data in carousel programs
    const programData = carouselProgramsData.find(p => p.slug === slug);
    
    if (programData) {
        // Update content dynamically
        updateProgramContent(programData);
        
        // Update URL without reload (optional - you can keep navigation if preferred)
        // window.history.pushState({}, '', `/programs/${slug}`);
        
        // Or navigate to new page (current behavior)
        const sanitizedSlug = slug.replace(/[^a-z0-9-]/gi, '');
        if (sanitizedSlug) {
            const heroSection = document.querySelector('.program-hero-carousel');
            if (heroSection) {
                heroSection.classList.add('loading');
            }
            window.location.href = `/programs/${sanitizedSlug}`;
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateCarouselButtons();
    
    // Carousel navigation buttons
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => moveCarousel(-1));
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', () => moveCarousel(1));
    }
    
    // Hero Carousel Dot Indicators (Mobile) - Same functionality as Related Programs
    const heroCarouselDots = document.getElementById('heroCarouselDots');
    const heroDots = heroCarouselDots ? heroCarouselDots.querySelectorAll('.dot-indicator') : [];
    
    if (carouselContainer && heroDots.length > 0 && carouselCards.length > 0) {
        // Function to update active dot based on scroll position (same as related programs)
        function updateHeroCarouselDots() {
            if (!carouselContainer || heroDots.length === 0 || carouselCards.length === 0) return;
            
            const scrollLeft = carouselContainer.scrollLeft;
            const cardWidth = carouselCards[0].offsetWidth;
            const gap = 12; // 0.75rem = 12px
            const scrollPosition = scrollLeft + (cardWidth / 2);
            const currentIndex = Math.round(scrollPosition / (cardWidth + gap));
            const activeIndex = Math.min(currentIndex, carouselCards.length - 1);
            
            heroDots.forEach((dot, index) => {
                if (index === activeIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }
        
        // Update dots on scroll with debounce
        let scrollTimeout;
        carouselContainer.addEventListener('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(updateHeroCarouselDots, 100);
        });
        
        // Update dots on window resize
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(updateHeroCarouselDots, 100);
        });
        
        // Click on dot to scroll to corresponding card (same as related programs)
        heroDots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                const card = carouselCards[index];
                if (card && carouselContainer) {
                    const cardLeft = card.offsetLeft;
                    carouselContainer.scrollTo({
                        left: cardLeft - (carouselContainer.offsetWidth - card.offsetWidth) / 2,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Set initial active dot
        updateHeroCarouselDots();
    }
    
    // Carousel card clicks
    carouselCards.forEach(card => {
        card.addEventListener('click', function() {
            const slug = this.getAttribute('data-program-slug');
            if (slug) {
                switchToProgram(slug);
            }
        });
        
        // Keyboard accessibility
        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const slug = this.getAttribute('data-program-slug');
                if (slug) {
                    switchToProgram(slug);
                }
            }
        });
    });
    
    // Enroll button
    const enrollBtn = document.getElementById('enrollBtn');
    if (enrollBtn) {
        enrollBtn.addEventListener('click', showEnrollmentForm);
    }
});

// Enrollment form functionality
function showEnrollmentForm() {
    const modal = document.createElement('div');
    modal.className = 'enrollment-modal';
    modal.innerHTML = `
        <div class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Enroll in {{ e($program['title']) }}</h3>
                    <button class="close-btn" type="button" aria-label="Close enrollment form">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="enrollmentForm">
                        <div class="form-group">
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="fullName" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="paymentPlan">Payment Plan</label>
                            <select id="paymentPlan" name="paymentPlan" required>
                                <option value="">Select Payment Plan</option>
                                <option value="full">Full Payment (5% discount)</option>
                                <option value="semester">Semester Payment</option>
                                <option value="monthly">Monthly Installments</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Additional Information</label>
                            <textarea id="message" name="message" rows="4" placeholder="Tell us about your background and goals..."></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn-secondary" id="cancelEnrollBtn">Cancel</button>
                            <button type="submit" class="btn-primary">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
    
    // Event listeners
    const overlay = modal.querySelector('.modal-overlay');
    const closeBtn = modal.querySelector('.close-btn');
    const cancelBtn = modal.querySelector('#cancelEnrollBtn');
    const form = modal.querySelector('#enrollmentForm');
    
    function closeModal() {
        closeEnrollmentForm();
    }
    
    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModal();
            }
        });
    }
    
    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }
    
    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your interest! We will contact you within 24 hours to complete your enrollment.');
            closeModal();
        });
    }
    
    // Close on Escape key
    const escapeHandler = function(e) {
        if (e.key === 'Escape') {
            closeModal();
            document.removeEventListener('keydown', escapeHandler);
        }
    };
    document.addEventListener('keydown', escapeHandler);
}

function closeEnrollmentForm() {
    const modal = document.querySelector('.enrollment-modal');
    if (modal) {
        modal.remove();
        document.body.style.overflow = 'auto';
    }
}

// Related Programs Dot Indicators
document.addEventListener('DOMContentLoaded', function() {
    const relatedProgramsGrid = document.getElementById('relatedProgramsGrid');
    const relatedProgramsDots = document.getElementById('relatedProgramsDots');
    
    if (!relatedProgramsGrid || !relatedProgramsDots) return;
    
    const cards = relatedProgramsGrid.querySelectorAll('.related-program-card');
    const dots = relatedProgramsDots.querySelectorAll('.dot-indicator');
    
    if (cards.length === 0 || dots.length === 0) return;
    
    // Function to update active dot based on scroll position
    function updateActiveDot() {
        const scrollLeft = relatedProgramsGrid.scrollLeft;
        const cardWidth = cards[0].offsetWidth;
        const gap = 16; // 1rem = 16px
        const scrollPosition = scrollLeft + (cardWidth / 2);
        const currentIndex = Math.round(scrollPosition / (cardWidth + gap));
        const activeIndex = Math.min(currentIndex, cards.length - 1);
        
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
    relatedProgramsGrid.addEventListener('scroll', function() {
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
            const card = cards[index];
            if (card) {
                const cardLeft = card.offsetLeft;
                relatedProgramsGrid.scrollTo({
                    left: cardLeft - (relatedProgramsGrid.offsetWidth - card.offsetWidth) / 2,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Set initial active dot
    updateActiveDot();
});
</script>
@endpush

