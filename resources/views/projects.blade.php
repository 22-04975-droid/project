@extends('layouts.app')

@section('title', 'Completed Projects – LAD Enterprises OPC')

@section('content')

@php
$activeFilter = request()->query('filter', 'all');

$projects = [
    ['kw' => '50kW',    'loc' => 'San Pascual, Batangas',             'type' => 'Grid Tie',   'filter' => 'grid-tie',   'img' => asset('images/grid1.png')],
    ['kw' => '22kW',    'loc' => 'Malinao, Naujan, Oriental Mindoro', 'type' => 'Grid Tie',   'filter' => 'grid-tie',   'img' => asset('images/grid2.jpg')],
    ['kw' => '11kW',    'loc' => 'Pillar Village, Las Piñas City',    'type' => 'Grid Tie',   'filter' => 'grid-tie',   'img' => asset('images/grid3.jpg')],
    ['kw' => '11kW',    'loc' => 'Alangilan, Batangas City',    'type' => 'Grid Tie',   'filter' => 'grid-tie',   'img' => asset('images/grid 4.jpg')],
    ['kw' => '10.62kW',    'loc' => 'Alangilan, Batangas City',    'type' => 'Grid Tie',   'filter' => 'grid-tie',   'img' => asset('images/grid 5.jpg')],
    ['kw' => '5.4kW',    'loc' => 'Mabini, Batangas',    'type' => 'Grid Tie',   'filter' => 'grid-tie',   'img' => asset('images/grid6.jpg')],
    ['kw' => '12kW',    'loc' => 'Bongabong, Oriental Mindoro',       'type' => 'Hybrid',     'filter' => 'hybrid',     'img' => asset('images/hybrid1.jpg')],
    ['kw' => '8.2kW',   'loc' => 'Bongabong, Oriental Mindoro',       'type' => 'Hybrid',     'filter' => 'hybrid',     'img' => asset('images/hybrid2.jpg')],
    ['kw' => '8kW',   'loc' => 'Victoria, Oriental Mindoro',       'type' => 'Hybrid',     'filter' => 'hybrid',     'img' => asset('images/hybrid3.jpg')],
    ['kw' => '8kW',   'loc' => 'Bongabong, Oriental Mindoro',       'type' => 'Hybrid',     'filter' => 'hybrid',     'img' => asset('images/hybrid4.jpg')],
    ['kw' => '6.6kW',   'loc' => 'Calapan City, Oriental Mindoro',       'type' => 'Hybrid',     'filter' => 'hybrid',     'img' => asset('images/hybrid5.jpg')],
    ['kw' => '5.5kW',   'loc' => 'Jopats Resorts And Hotel in Bongabong, Oriental Mindoro',       'type' => 'Hybrid',     'filter' => 'hybrid',     'img' => asset('images/hybrid6.jpg')],
    ['kw' => '59.28kW', 'loc' => 'Jala Jala, Rizal',                  'type' => 'Irrigation', 'filter' => 'irrigation', 'img' => asset('images/irrigation1.jpg')],
    ['kw' => '37.4kW', 'loc' => 'Hinunangan Southern Leyte​',                  'type' => 'Irrigation', 'filter' => 'irrigation', 'img' => asset('images/irrigation2.jpg')],
    ['kw' => '44.8kW', 'loc' => 'Natividad, Nueva Ecija​',                  'type' => 'Irrigation', 'filter' => 'irrigation', 'img' => asset('images/irrigation3.png')],
];

$categories = [
    ['key' => 'all',        'label' => 'All Projects', 'icon' => 'fa-border-all'],
    ['key' => 'grid-tie',   'label' => 'Grid Tie',     'icon' => 'fa-plug'],
    ['key' => 'hybrid',     'label' => 'Hybrid',       'icon' => 'fa-battery-half'],
    ['key' => 'irrigation', 'label' => 'Irrigation',   'icon' => 'fa-droplet'],
];

$filteredProjects = array_values(array_filter($projects, function($p) use ($activeFilter) {
    return $activeFilter === 'all' || $p['filter'] === $activeFilter;
}));

$typeColors = [
    'Grid Tie'   => '#2d5a3d',
    'Hybrid'     => '#3b82f6',
    'Irrigation' => '#06b6d4',
];
@endphp


{{-- ════════════════════════════════════════
     FILTER TABS
════════════════════════════════════════ --}}
<section class="pj-filter-section">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <h2 class="section-heading">Our Completed <em>Projects</em></h2>
            <p class="section-sub">Solar power systems can be installed in three primary configurations: Grid-Tied, Hybrid, and a Combination of the two.</p>
        </div>

        <div class="pj-filters" data-aos="fade-up" data-aos-delay="80">
            @foreach($categories as $cat)
            <a
                href="{{ route('projects', ['filter' => $cat['key']]) }}"
                class="pj-filter-btn {{ $activeFilter === $cat['key'] ? 'active' : '' }}"
            >
                <i class="fa {{ $cat['icon'] }}"></i>
                {{ $cat['label'] }}
            </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     PROJECT CARDS GRID
════════════════════════════════════════ --}}
<section class="pj-grid-section">
    <div class="container">
        @if(count($filteredProjects) > 0)
        <div class="pj-cards-grid">
            @foreach($filteredProjects as $i => $project)
            <article class="pj-card" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">
                <div class="pj-card-media">
                    <img src="{{ $project['img'] }}" alt="{{ $project['kw'] }} {{ $project['type'] }} – {{ $project['loc'] }}" />
                    <div class="pj-card-type-badge" style="background:{{ $typeColors[$project['type']] ?? 'var(--green)' }}">
                        {{ $project['type'] }}
                    </div>
                </div>
                <div class="pj-card-body">
                    <div class="pj-card-kw">{{ $project['kw'] }}</div>
                    <h3 class="pj-card-title">{{ $project['type'] }} System</h3>
                    <p class="pj-card-loc">
                        <i class="fa fa-location-dot"></i>
                        {{ $project['loc'] }}
                    </p>
                    <div class="pj-card-meta">
                        <span><i class="fa fa-solar-panel"></i> Solar Power</span>
                        <span><i class="fa fa-check-circle"></i> Completed</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="pj-empty" data-aos="fade-up">
            <i class="fa fa-folder-open"></i>
            <p>No projects found for this category. Try another filter above.</p>
            <a href="{{ route('projects') }}" class="btn-outline-green">View All Projects</a>
        </div>
        @endif
    </div>
</section>

{{-- ════════════════════════════════════════
     CTA — same as home / about
════════════════════════════════════════ --}}
<section class="cta-banner">
    <div class="cta-bg-glow"></div>
    <div class="container">
        <div class="cta-inner" data-aos="zoom-in" data-aos-duration="800">
            <div class="cta-icon-big"><i class="fa fa-solar-panel"></i></div>
            <h2>Ready to Start Your Project?</h2>
            <p>Partner with LAD Enterprises for solar systems built to last — backed by local service, practical design, and proven results.</p>
            <div class="cta-actions">
    <a href="{{ route('contact') }}" class="btn-primary lg">
        Contact Us
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
    </a>
</div>
        </div>
    </div>
</section>

@endsection
