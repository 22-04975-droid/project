@extends('layouts.app')

@section('title', 'LAD Enterprises OPC – Solar Power & Clean Energy Solutions in Batangas')

@section('content')

{{-- ════════════════════════════════════════
     HERO SECTION
════════════════════════════════════════ --}}
<section class="hero" id="hero">
    <canvas class="hero-particles" id="particleCanvas"></canvas>

    <div class="hero-media">
        <div class="hero-overlay"></div>
        {{-- Replace with your actual drone photo --}}
        <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?w=1600&q=80"
             alt="LAD Enterprises Solar Installation Aerial View" class="hero-bg-img" />
    </div>

    <!-- Ticker tape -->
    <div class="hero-content">
        <div class="hero-badge">
            <span class="pulse-dot"></span>
            Est. 2010 · Batangas, Philippines
        </div>

        <h1 class="hero-heading">
            <span class="hero-line" data-line="1">More POWER</span>
            <span class="hero-line accent-line" data-line="2">in LAD.</span>
            <span class="hero-line" data-line="3">Enterprises.</span>
        </h1>

        <p class="hero-subtext">
            Quality and affordable solar power accessories, CCTV, deep well drilling,
            and glass & aluminum solutions — serving homes, businesses, and institutions
            across the Philippines since 2010.
        </p>

        <div class="hero-actions">
            <a href="{{ route('contact') }}" class="btn-primary">
                Contact Us
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('projects') }}" class="btn-ghost">
                <span class="play-icon"><i class="fa fa-play"></i></span>
                View Our Work
            </a>
        </div>

        <div class="hero-stats">
            <div class="hstat">
                <span class="hstat-num" data-count="14">0</span><span class="hstat-unit">+</span>
                <span class="hstat-label">Years Experience</span>
            </div>
            <div class="hstat-divider"></div>
            <div class="hstat">
                <span class="hstat-num" data-count="500">0</span><span class="hstat-unit">+</span>
                <span class="hstat-label">Projects Completed</span>
            </div>
            <div class="hstat-divider"></div>
            <div class="hstat">
                <span class="hstat-num" data-count="4">0</span><span class="hstat-unit"></span>
                <span class="hstat-label">Core Services</span>
            </div>
        </div>
    </div>

    <div class="hero-scroll-hint">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>


{{-- ════════════════════════════════════════
     MARQUEE STRIP
════════════════════════════════════════ --}}
<div class="marquee-strip">
    <div class="marquee-inner">
        @foreach(['Solar Power', 'CCTV Systems', 'Deep Well Drilling', 'Glass & Aluminum', 'Sustainability', 'Innovation', 'Quality Service'] as $item)
        <span class="marquee-item">{{ $item }} <span class="marquee-dot">✦</span></span>
        @endforeach
        @foreach(['Solar Power', 'CCTV Systems', 'Deep Well Drilling', 'Glass & Aluminum', 'Sustainability', 'Innovation', 'Quality Service'] as $item)
        <span class="marquee-item">{{ $item }} <span class="marquee-dot">✦</span></span>
        @endforeach
    </div>
</div>


{{-- ════════════════════════════════════════
     ABOUT SNAPSHOT
════════════════════════════════════════ --}}
<section class="about-snap" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-visual" data-aos="fade-right" data-aos-duration="900">
                <div class="about-img-stack">
                    {{-- Replace with your actual aerial/drone photo --}}
                    <img src="{{ asset('images/innovation.jpg') }}"
                         alt="LAD Enterprises Innovation" class="aimg aimg-main" />

                    <div class="about-badge-float">
                        <i class="fa fa-certificate"></i>
                        <span>Trusted<br>Since 2010</span>
                    </div>
                </div>
            </div>

            <div class="about-text" data-aos="fade-left" data-aos-duration="900" data-aos-delay="150">

                <h2 class="section-heading">
                    Where Innovation<br>Meets <em>Sustainability</em>
                </h2>
                <p>
                    LAD Enterprises is one of the growing companies in the country that provides
                    quality and affordable solar power accessories, CCTV and deep well drilling
                    services to the market. It has been in operations since 2010.
                </p>
                <p>
                    Our mission is to provide full-service solar power systems and CCTV cameras
                    for homes, businesses, government organizations and other institutions.
                </p>
                <p>
                    LAD Enterprises attributes its success to a steadfast commitment to
                    cultivating a highly skilled and experienced workforce.
                </p>

                <div class="about-pills">
                    <span class="pill"><i class="fa fa-check-circle"></i> Licensed & Certified</span>
                    <span class="pill"><i class="fa fa-check-circle"></i> Nationwide Coverage</span>
                    <span class="pill"><i class="fa fa-check-circle"></i> After-Sales Support</span>
                    <span class="pill"><i class="fa fa-check-circle"></i> Skilled Workforce</span>
                </div>

                <a href="{{ route('about') }}" class="btn-outline-green">
                    Learn Our Story
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     IMPACT STATS
════════════════════════════════════════ --}}
<section class="impact" id="impact">
    <div class="impact-overlay"></div>
    <div class="container">
        <div class="impact-grid">
            @php
            $stats = [
                ['num' => '14', 'unit' => '+', 'label' => 'Years in Operation', 'icon' => 'fa-calendar-check'],
                ['num' => '500', 'unit' => '+', 'label' => 'Projects Completed', 'icon' => 'fa-diagram-project'],
                ['num' => '1200', 'unit' => '+', 'label' => 'Happy Clients', 'icon' => 'fa-face-smile'],
                ['num' => '4', 'unit' => 'MW+', 'label' => 'Solar Installed', 'icon' => 'fa-bolt'],
            ];
            @endphp
            @foreach($stats as $i => $stat)
            <div class="impact-item" data-aos="zoom-in" data-aos-delay="{{ $i * 120 }}">
                <div class="impact-icon"><i class="fa {{ $stat['icon'] }}"></i></div>
                <div class="impact-count">
                    <span class="count-num" data-count="{{ $stat['num'] }}">0</span>
                    <span class="count-unit">{{ $stat['unit'] }}</span>
                </div>
                <div class="impact-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     PRODUCTS SHOWCASE — "Unveiling the New Line"
════════════════════════════════════════ --}}
<section class="products" id="products">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-eyebrow">Our Products</div>
            <h2 class="section-heading">Unveiling the <em>New Line</em></h2>
            <p class="section-sub">
                Every product starts with a vision. Whether it's expanding a business line,
                transforming a passion into a marketable product, or introducing innovative
                solutions to everyday needs — LAD Enterprises is driven by purpose and creativity.
                Our new collection reflects this commitment, showcasing expertly crafted products
                designed to inspire, perform, and elevate. Because at LAD, every item tells a
                story — and how we share it with the world makes all the difference.
            </p>
        </div>

        <div class="products-grid">

            <!-- Product 1: Essence by LAD -->
            <div class="product-card featured-product" data-aos="fade-right" data-aos-duration="800">
                <div class="product-img-wrap">
                    {{-- Replace with actual Essence by LAD product photo --}}
                    <img src="{{ asset('images/essence.jpg') }}"
                         alt="Essence by LAD Enterprises" />
                    <div class="product-tag">New</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Fragrance</span>
                    <h3>Essence by LAD Enterprises</h3>
                    <p>A signature scent crafted to inspire and elevate — the story of LAD in every drop.</p>
                    <a href="https://www.facebook.com/LADEnterprises1007" target="_blank" rel="noopener" class="btn-primary sm">Shop Now <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Product 2: Solar Power System Installation -->
            <div class="product-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                <div class="product-img-wrap">
                    {{-- Replace with your actual solar installation photo --}}
                    <img src="{{ asset('images/solarp.jpg') }}"
                         alt="Solar Power System Installation" />
                    <div class="product-tag solar-tag">Popular</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Energy</span>
                    <h3>Solar Power System Installation</h3>
                    <p>Custom-designed solar solutions from 1kW to 100kW+ for any property type. Message us now for a FREE site visit or quotation!</p>
                    <a href="https://www.facebook.com/LADEnterprises1007" target="_blank" rel="noopener" class="btn-outline-small">Get Quote Now <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Product 3: Glass and Aluminum Installation -->
            <div class="product-card" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <div class="product-img-wrap">
                    {{-- Replace with your actual glass & aluminum photo --}}
                    <img src="{{ asset('images/glassalum.png') }}"
                         alt="Glass and Aluminum Installation" />
                    <div class="product-tag" style="background:#f59e0b;">Premium</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Architecture</span>
                    <h3>Glass and Aluminum Installation</h3>
                    <p>High-grade aluminum doors & windows offer superior insulation, durability, and aesthetic appeal. Message us now for a FREE site visit or quotation!</p>
                    <a href="{{ route('services.glass') }}" class="btn-outline-small">Get Quote Now <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>

        </div>

        <div class="products-cta" data-aos="fade-up">
            <a href="{{ route('products') }}" class="btn-outline-green">
                Browse All Products
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     VIDEO / PROJECT HIGHLIGHTS
════════════════════════════════════════ --}}
<section class="highlights" id="highlights">
    <div class="highlights-bg"></div>
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-eyebrow">Project Highlights</div>
            <h2 class="section-heading">See Us in <em>Action</em></h2>
            <p class="section-sub">Real installations, real results — watch our team at work.</p>
        </div>

        <div class="videos-grid">
            @php
            $videos = [
                [
                    'id'    => 'G_0wzobo8gk',
                    'thumb' => 'https://img.youtube.com/vi/G_0wzobo8gk/maxresdefault.jpg',
                    'title' => '12kW Solar Hybrid Power System',
                    'loc'   => 'Batangas City',
                    'url'   => 'https://youtu.be/G_0wzobo8gk?si=wdBtffPyUVzquHH9',
                ],
                [
                    'id'    => 'bUQvNEbUguk',
                    'thumb' => 'https://img.youtube.com/vi/bUQvNEbUguk/maxresdefault.jpg',
                    'title' => '11kW Solar Grid Tie System',
                    'loc'   => 'Batangas',
                    'url'   => 'https://youtu.be/bUQvNEbUguk?si=Cf8xpJ3DO7p_b-Rr',
                ],
                [
                    'id'    => 'xuXYhmufaUk',
                    'thumb' => 'https://img.youtube.com/vi/xuXYhmufaUk/maxresdefault.jpg',
                    'title' => '8kW Solar Hybrid Power System',
                    'loc'   => 'Batangas',
                    'url'   => 'https://youtu.be/xuXYhmufaUk?si=pf0p42eTED5yCtr1',
                ],
            ];
            @endphp

            @foreach($videos as $i => $video)
            <div class="video-card" data-aos="fade-up" data-aos-delay="{{ $i * 120 }}">
                <div class="video-thumb" data-video-id="{{ $video['id'] }}">
                    <img src="{{ $video['thumb'] }}" alt="{{ $video['title'] }}" />
                    <div class="video-play-btn">
                        <div class="play-ring"></div>
                        <i class="fa fa-play"></i>
                    </div>
                    <div class="video-overlay-info">
                        <span class="video-loc"><i class="fa fa-location-dot"></i> {{ $video['loc'] }}</span>
                    </div>
                </div>
                <div class="video-meta">
                    <h4>{{ $video['title'] }}</h4>
                    <a href="{{ $video['url'] }}" target="_blank" rel="noopener">
                        Watch on YouTube <i class="fa fa-external-link"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="highlights-cta" data-aos="fade-up">
            <a href="https://www.youtube.com/@ladenterprises1007?reload=9" target="_blank" rel="noopener" class="btn-youtube">
                <i class="fab fa-youtube"></i> Subscribe on YouTube
            </a>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     TESTIMONIALS
════════════════════════════════════════ --}}
<section class="testimonials" id="testimonials">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <div class="section-eyebrow">Client Stories</div>
            <h2 class="section-heading">Trusted by <em>Thousands</em></h2>
        </div>

        <div class="testimonials-track" id="testimonialTrack">
            @php
            $testimonials = [
                ['name' => 'Maria Santos',   'location' => 'Batangas City',    'rating' => 5, 'text' => 'LAD Enterprises installed our 8kW solar system and the results are incredible. Our electricity bill dropped by 90%. Professional team, clean installation!'],
                ['name' => 'Ricardo Flores', 'location' => 'Lipa City',        'rating' => 5, 'text' => 'Their CCTV installation was seamless. The team was knowledgeable, punctual, and the system works flawlessly. Highly recommend!'],
                ['name' => 'Angelica Cruz',  'location' => 'Nasugbu, Batangas','rating' => 5, 'text' => 'The deep well drilling team was exceptional. They handled everything professionally and our water supply has been consistent ever since.'],
                ['name' => 'Jose Reyes',     'location' => 'Bauan, Batangas',  'rating' => 5, 'text' => 'Beautiful aluminum windows and glass doors for our renovation. Great craftsmanship, fair pricing, and delivered on time. 10/10!'],
            ];
            @endphp

            @foreach($testimonials as $i => $t)
            <div class="tcard" data-aos="fade-up" data-aos-delay="{{ $i * 100 }}">
                <div class="tcard-stars">
                    @for($s = 0; $s < $t['rating']; $s++)<i class="fa fa-star"></i>@endfor
                </div>
                <p class="tcard-text">"{{ $t['text'] }}"</p>
                <div class="tcard-author">
                    <div class="tcard-avatar">{{ substr($t['name'], 0, 1) }}</div>
                    <div>
                        <strong>{{ $t['name'] }}</strong>
                        <span><i class="fa fa-location-dot"></i> {{ $t['location'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


@endsection
