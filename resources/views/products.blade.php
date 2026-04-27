@extends('layouts.app')

@section('title', 'Products – LAD Enterprises OPC | Construction Materials & Solar Accessories')

@section('head')
<style>
.marquee-strip {
    display: none !important;
}
</style>
@endsection

@section('content')

@php
$categories = [
    [
        'slug'  => 'conduit-pipes',
        'label' => 'Conduit Pipes',
        'icon'  => 'fa-minus',
    ],
    [
        'slug'  => 'pvc-elbows',
        'label' => 'PVC Elbows',
        'icon'  => 'fa-rotate-left',
    ],
    [
        'slug'  => 'pvc-fittings',
        'label' => 'PVC Fittings',
        'icon'  => 'fa-gear',
    ],
    [
        'slug'  => 'sanitary-pipes',
        'label' => 'Sanitary Pipes',
        'icon'  => 'fa-pipe-section',
    ],
];

$products = [
    // ── GOPLEX Electrical Conduit Pipes ──
    [
        'category'     => 'conduit-pipes',
        'category_label' => 'GOPLEX Electrical Conduit Pipes (Thickwall)',
        'name'         => 'Pipes 3/4 (25mm)',
        'price'        => '100.00',
        'img'          => asset('images/pr1.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'conduit-pipes',
        'category_label' => 'GOPLEX Electrical Conduit Pipes (Thickwall)',
        'name'         => 'Pipes 1" (32mm)',
        'price'        => '150.00',
        'img'          => asset('images/pr2.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'conduit-pipes',
        'category_label' => 'GOPLEX Electrical Conduit Pipes (Thickwall)',
        'name'         => 'Pipes 1/2" (20mm)',
        'price'        => '90.00',
        'img'          => asset('images/pr3.png'),
        'badge'        => null,
    ],

    // ── PVC Orange Elbow ──
    [
        'category'     => 'pvc-elbows',
        'category_label' => 'PVC Orange Elbow',
        'name'         => '90° (1/4 Bend) x 4"',
        'price'        => '124.80',
        'img'          => asset('images/pr4.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'pvc-elbows',
        'category_label' => 'PVC Orange Elbow',
        'name'         => '90° (1/4 Bend) x 3"',
        'price'        => '68.90',
        'img'          => asset('images/pr5.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'pvc-elbows',
        'category_label' => 'PVC Orange Elbow',
        'name'         => '90° (1/4 Bend) x 2"',
        'price'        => '32.50',
        'img'          => asset('images/pr6.png'),
        'badge'        => null,
    ],

    // ── PVC Orange Fittings ──
    [
        'category'     => 'pvc-fittings',
        'category_label' => 'PVC Orange Fittings',
        'name'         => 'Clean Out w/ ring 4"',
        'price'        => '84.00',
        'img'          => asset('images/pr7.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'pvc-fittings',
        'category_label' => 'PVC Orange Fittings',
        'name'         => 'Clean Out w/ ring 3"',
        'price'        => '49.50',
        'img'          => asset('images/pr8.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'pvc-fittings',
        'category_label' => 'PVC Orange Fittings',
        'name'         => 'Clean Out w/ ring 2"',
        'price'        => '26.00',
        'img'          => asset('images/pr9.png'),
        'badge'        => null,
    ],

    // ── Sanitary Pipes ──
    [
        'category'     => 'sanitary-pipes',
        'category_label' => 'Sanitary Pipes',
        'name'         => 'S-600 3mtrs x 4"',
        'price'        => '640.00',
        'img'          => asset('images/pr10.png'),
        'badge'        => 'Heavy Duty',
    ],
    [
        'category'     => 'sanitary-pipes',
        'category_label' => 'Sanitary Pipes',
        'name'         => 'S-600 3mtrs x 3"',
        'price'        => '480.00',
        'img'          => asset('images/pr11.png'),
        'badge'        => null,
    ],
    [
        'category'     => 'sanitary-pipes',
        'category_label' => 'Sanitary Pipes',
        'name'         => 'S-600 3mtrs x 2"',
        'price'        => '256.00',
        'img'          => asset('images/pr12.png'),
        'badge'        => null,
    ],
];

// Group by category
$grouped = [];
foreach ($products as $product) {
    $grouped[$product['category']][] = $product;
}
@endphp



{{-- ════════════════════════════════════════
     PAGE INTRO + FILTER
════════════════════════════════════════ --}}
<section class="pd-intro">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <h2 class="section-heading">Construction <em>Materials</em></h2>
            <p class="section-sub">
                Browse our range of quality construction and installation materials —
                all priced affordably for homes, businesses, and contractors.
            </p>
        </div>

        {{-- Filter Tabs --}}
        <div class="pd-filters" data-aos="fade-up" data-aos-delay="80">
            <a href="#conduit-pipes" class="pd-filter-btn">
                <i class="fa fa-minus"></i> Conduit Pipes
            </a>
            <a href="#pvc-elbows" class="pd-filter-btn">
                <i class="fa fa-rotate-left"></i> PVC Elbows
            </a>
            <a href="#pvc-fittings" class="pd-filter-btn">
                <i class="fa fa-gear"></i> PVC Fittings
            </a>
            <a href="#sanitary-pipes" class="pd-filter-btn">
                <i class="fa fa-circle"></i> Sanitary Pipes
            </a>
        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     PRODUCT SECTIONS — one per category
════════════════════════════════════════ --}}

{{-- ── Conduit Pipes ── --}}
<section class="pd-section" id="conduit-pipes">
    <div class="container">
        <div class="pd-section-header" data-aos="fade-up">
            <div class="pd-section-icon"><i class="fa fa-minus"></i></div>
            <div>
                <p class="pd-section-eyebrow">GOPLEX Electrical Conduit Pipes (Thickwall)</p>
                <h3 class="pd-section-title">Conduit <em>Pipes</em></h3>
            </div>
        </div>
        <div class="pd-grid">
            @foreach($grouped['conduit-pipes'] as $i => $product)
            <div class="pd-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="pd-card-media">
                    <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" />
                    @if($product['badge'])
                    <span class="pd-card-badge">{{ $product['badge'] }}</span>
                    @endif
                </div>
                <div class="pd-card-body">
                    <p class="pd-card-category">{{ $product['category_label'] }}</p>
                    <h4 class="pd-card-name">{{ $product['name'] }}</h4>
                    <div class="pd-card-footer">
                        <span class="pd-card-price">₱ {{ $product['price'] }}</span>
                        <a href="{{ route('discover') }}" class="pd-card-btn">
                            Order <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── PVC Orange Elbow ── --}}
<section class="pd-section pd-section--alt" id="pvc-elbows">
    <div class="container">
        <div class="pd-section-header" data-aos="fade-up">
            <div class="pd-section-icon"><i class="fa fa-rotate-left"></i></div>
            <div>
                <p class="pd-section-eyebrow">PVC Orange Elbow</p>
                <h3 class="pd-section-title">PVC <em>Elbows</em></h3>
            </div>
        </div>
        <div class="pd-grid">
            @foreach($grouped['pvc-elbows'] as $i => $product)
            <div class="pd-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="pd-card-media">
                    <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" />
                    @if($product['badge'])
                    <span class="pd-card-badge">{{ $product['badge'] }}</span>
                    @endif
                </div>
                <div class="pd-card-body">
                    <p class="pd-card-category">{{ $product['category_label'] }}</p>
                    <h4 class="pd-card-name">{{ $product['name'] }}</h4>
                    <div class="pd-card-footer">
                        <span class="pd-card-price">₱ {{ $product['price'] }}</span>
                        <a href="{{ route('discover') }}" class="pd-card-btn">
                            Order <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── PVC Orange Fittings ── --}}
<section class="pd-section" id="pvc-fittings">
    <div class="container">
        <div class="pd-section-header" data-aos="fade-up">
            <div class="pd-section-icon"><i class="fa fa-gear"></i></div>
            <div>
                <p class="pd-section-eyebrow">PVC Orange Fittings</p>
                <h3 class="pd-section-title">PVC <em>Fittings</em></h3>
            </div>
        </div>
        <div class="pd-grid">
            @foreach($grouped['pvc-fittings'] as $i => $product)
            <div class="pd-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="pd-card-media">
                    <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" />
                    @if($product['badge'])
                    <span class="pd-card-badge">{{ $product['badge'] }}</span>
                    @endif
                </div>
                <div class="pd-card-body">
                    <p class="pd-card-category">{{ $product['category_label'] }}</p>
                    <h4 class="pd-card-name">{{ $product['name'] }}</h4>
                    <div class="pd-card-footer">
                        <span class="pd-card-price">₱ {{ $product['price'] }}</span>
                        <a href="{{ route('discover') }}" class="pd-card-btn">
                            Order <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Sanitary Pipes ── --}}
<section class="pd-section pd-section--alt" id="sanitary-pipes">
    <div class="container">
        <div class="pd-section-header" data-aos="fade-up">
            <div class="pd-section-icon"><i class="fa fa-circle"></i></div>
            <div>
                <p class="pd-section-eyebrow">Sanitary Pipes</p>
                <h3 class="pd-section-title">Sanitary <em>Pipes</em></h3>
            </div>
        </div>
        <div class="pd-grid">
            @foreach($grouped['sanitary-pipes'] as $i => $product)
            <div class="pd-card" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="pd-card-media">
                    <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}" />
                    @if($product['badge'])
                    <span class="pd-card-badge">{{ $product['badge'] }}</span>
                    @endif
                </div>
                <div class="pd-card-body">
                    <p class="pd-card-category">{{ $product['category_label'] }}</p>
                    <h4 class="pd-card-name">{{ $product['name'] }}</h4>
                    <div class="pd-card-footer">
                        <span class="pd-card-price">₱ {{ $product['price'] }}</span>
                        <a href="{{ route('discover') }}" class="pd-card-btn">
                            Order <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


@endsection
