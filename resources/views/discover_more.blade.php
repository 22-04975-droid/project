@extends('layouts.app')

@section('title', 'Solar Power Systems – LAD Enterprises OPC')

@section('head')
<style>
.marquee-strip { display: none !important; }

/* ══════════════════════════════════════
   HERO
══════════════════════════════════════ */
.sol-hero {
    position: relative;
    width: 100%;
    height: 480px;
    overflow: hidden;
    display: flex;
    align-items: center;
}
.sol-hero__img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
}
.sol-hero__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to right,
        rgba(0,0,0,.72) 0%,
        rgba(0,0,0,.40) 50%,
        rgba(0,0,0,.10) 100%
    );
}
.sol-hero__content {
    position: relative;
    z-index: 2;
    max-width: 580px;
    padding: 0 2.5rem;
    color: #fff;
}
.sol-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: .75rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255,255,255,.78);
    margin-bottom: .9rem;
}
.sol-hero__title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    line-height: 1.12;
    margin: 0 0 1rem;
    color: #fff;
}
.sol-hero__title em {
    font-style: normal;
    color: #f59e0b;
}
.sol-hero__sub {
    font-size: 1.05rem;
    line-height: 1.7;
    color: rgba(255,255,255,.82);
    max-width: 440px;
    margin: 0;
}

/* ══════════════════════════════════════
   SHARED SECTION HELPERS
══════════════════════════════════════ */
.sol-section {
    padding: 5rem 0;
    background: #fff;
}
.sol-section--alt {
    background: #f8f9fb;
}

.sol-eyebrow {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #f59e0b;
    margin-bottom: .5rem;
}
.sol-heading {
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 800;
    color: #111;
    line-height: 1.2;
    margin: 0 0 1rem;
}
.sol-heading em {
    font-style: normal;
    color: #f59e0b;
}
.sol-lead {
    font-size: 1.02rem;
    line-height: 1.75;
    color: #555;
    max-width: 680px;
}

/* ══════════════════════════════════════
   WHAT IS — two-col layout
══════════════════════════════════════ */
.sol-what {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3.5rem;
    align-items: center;
}
.sol-what__text p {
    font-size: 1rem;
    line-height: 1.8;
    color: #444;
    margin-bottom: 1.1rem;
}
.sol-what__text p:last-child { margin-bottom: 0; }

.sol-what__visual {
    position: relative;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 16px 48px rgba(0,0,0,.13);
}
.sol-what__visual img {
    width: 100%;
    height: 340px;
    object-fit: cover;
    display: block;
}
.sol-what__badge {
    position: absolute;
    bottom: 1.25rem;
    left: 1.25rem;
    background: rgba(245,158,11,.92);
    color: #fff;
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
    padding: .45rem 1rem;
    border-radius: 2rem;
}

/* ══════════════════════════════════════
   SYSTEM TYPES — stacked cards
══════════════════════════════════════ */
.sol-types-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 3rem;
}
.sol-type-card {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    border: 1px solid #eee;
    box-shadow: 0 4px 24px rgba(0,0,0,.06);
    transition: transform .25s, box-shadow .25s;
}
.sol-type-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 36px rgba(0,0,0,.11);
}
.sol-type-card__img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
}
.sol-type-card__body {
    padding: 1.5rem 1.75rem 1.75rem;
}
.sol-type-card__tag {
    display: inline-block;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    background: #fef3c7;
    color: #92400e;
    padding: .3rem .85rem;
    border-radius: 2rem;
    margin-bottom: .9rem;
}
.sol-type-card__title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #111;
    margin: 0 0 .75rem;
}
.sol-type-card__desc {
    font-size: .97rem;
    line-height: 1.75;
    color: #555;
    margin: 0;
}

/* ══════════════════════════════════════
   WHY SOLAR — reason icons grid
══════════════════════════════════════ */
.sol-reasons-intro {
    max-width: 700px;
    margin-bottom: 3rem;
}
.sol-reasons-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}
.sol-reason-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 1rem;
    padding: 2rem 1.5rem 1.75rem;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    transition: transform .25s, box-shadow .25s;
}
.sol-reason-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,.10);
}
.sol-reason-card__icon {
    width: 60px;
    height: 60px;
    background: #fef9ee;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.1rem;
    font-size: 1.45rem;
    color: #f59e0b;
    border: 1.5px solid #fde68a;
}
.sol-reason-card__label {
    font-size: .95rem;
    font-weight: 700;
    color: #1a1a1a;
    line-height: 1.4;
    margin: 0;
}

/* ══════════════════════════════════════
   CTA BANNER
══════════════════════════════════════ */
.sol-cta {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
    padding: 5rem 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.sol-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse at 70% 50%, rgba(245,158,11,.15) 0%, transparent 65%);
    pointer-events: none;
}
.sol-cta__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255,255,255,.6);
    margin-bottom: .9rem;
}
.sol-cta__title {
    font-size: clamp(1.8rem, 3.5vw, 2.6rem);
    font-weight: 800;
    color: #fff;
    margin: 0 0 1rem;
    line-height: 1.2;
}
.sol-cta__title em {
    font-style: normal;
    color: #f59e0b;
}
.sol-cta__sub {
    font-size: 1.02rem;
    color: rgba(255,255,255,.72);
    line-height: 1.7;
    max-width: 520px;
    margin: 0 auto 2rem;
}
.sol-cta__btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #f59e0b;
    color: #1a1a1a;
    font-size: .95rem;
    font-weight: 700;
    padding: .85rem 2rem;
    border-radius: 3rem;
    text-decoration: none;
    transition: background .2s, transform .2s;
}
.sol-cta__btn:hover {
    background: #d97706;
    transform: translateY(-2px);
    color: #fff;
    text-decoration: none;
}

/* ══════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════ */
@media (max-width: 900px) {
    .sol-what { grid-template-columns: 1fr; }
    .sol-what__visual { order: -1; }
    .sol-types-grid { grid-template-columns: 1fr; }
    .sol-reasons-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .sol-hero { height: 360px; align-items: flex-end; padding-bottom: 2rem; }
    .sol-hero__overlay {
        background: linear-gradient(to top, rgba(0,0,0,.75) 0%, rgba(0,0,0,.15) 100%);
    }
    .sol-hero__content { padding: 0 1.25rem; }
    .sol-reasons-grid { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('content')

{{-- ════════════════════════════════════════
     HERO
════════════════════════════════════════ --}}
<section class="sol-hero">
    <img
        src="{{ asset('images/solar-hero.jpg') }}"
        alt="Solar Power Systems"
        class="sol-hero__img"
    />
</section>


{{-- ════════════════════════════════════════
     WHAT IS SOLAR POWER?
════════════════════════════════════════ --}}
<section class="sol-section">
    <div class="container">
        <div class="sol-what" data-aos="fade-up">

            {{-- Text side --}}
            <div class="sol-what__text">
                <p class="sol-eyebrow">Overview</p>
                <h2 class="sol-heading">What is a <em>Solar Power</em> System?</h2>
                <p>
                    Solar power systems convert sunlight into electricity through the use of
                    photovoltaic (PV) cells. These cells absorb sunlight and generate a direct
                    current (DC), which is then converted to usable alternating current (AC)
                    by an inverter.
                </p>
                <p>
                    Solar power systems offer numerous benefits, including reducing energy bills,
                    lowering carbon footprints, and providing a renewable energy source that can
                    be harnessed almost anywhere with sufficient sunlight.
                </p>
            </div>

            {{-- Visual side --}}
            <div class="sol-what__visual" data-aos="fade-left" data-aos-delay="100">
                <img
                    src="{{ asset('images/solar1.jpg') }}"
                    alt="Solar panels under sunset"
                />
                <span class="sol-what__badge">
                    <i class="fa fa-sun" style="margin-right:6px;"></i> Clean Energy
                </span>
            </div>

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     TYPES OF SOLAR SYSTEMS
════════════════════════════════════════ --}}
<section class="sol-section sol-section--alt">
    <div class="container">

        <div class="section-header" data-aos="fade-up" style="margin-bottom:0;">
            <p class="sol-eyebrow">System Types</p>
            <h2 class="sol-heading">Types of Solar <em>Panel Systems</em></h2>
            <p class="sol-lead">
                Not all solar systems are the same. Understanding the differences helps you
                choose the right setup for your property and energy goals.
            </p>
        </div>

        <div class="sol-types-grid">

            {{-- Grid-Tied --}}
            <div class="sol-type-card" data-aos="fade-up" data-aos-delay="60">
                <img
                    src="{{ asset('images/grid.png') }}"
                    alt="Grid-tied solar system diagram"
                    class="sol-type-card__img"
                />
                <div class="sol-type-card__body">
                    <span class="sol-type-card__tag">
                        <i class="fa fa-plug" style="margin-right:5px;"></i> Grid-Tied
                    </span>
                    <h3 class="sol-type-card__title">Grid-Tied Solar System</h3>
                    <p class="sol-type-card__desc">
                        Connected directly to the public electricity grid, this setup allows excess
                        solar energy produced during the day to be sent back to the grid — often
                        earning credits that offset your electricity bill.
                    </p>
                </div>
            </div>

            {{-- Hybrid --}}
            <div class="sol-type-card" data-aos="fade-up" data-aos-delay="140">
                <img
                    src="{{ asset('images/hybrid.png') }}"
                    alt="Hybrid solar system diagram"
                    class="sol-type-card__img"
                />
                <div class="sol-type-card__body">
                    <span class="sol-type-card__tag">
                        <i class="fa fa-battery-three-quarters" style="margin-right:5px;"></i> Hybrid
                    </span>
                    <h3 class="sol-type-card__title">Hybrid Solar System</h3>
                    <p class="sol-type-card__desc">
                        Connects to the grid like a grid-tied system but also stores excess energy
                        in batteries. Ideal for areas with frequent outages — you stay powered even
                        when the grid goes down or at night.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     WHY SOLAR?
════════════════════════════════════════ --}}
<section class="sol-section">
    <div class="container">

        <div class="sol-reasons-intro" data-aos="fade-up">
            <p class="sol-eyebrow">Benefits</p>
            <h2 class="sol-heading">Why Consider <em>Solar Power?</em></h2>
            <p class="sol-lead">
                As demand for sustainable and cost-efficient energy solutions grows, solar
                power systems have emerged as a practical, forward-thinking investment —
                whether for residential, commercial, or industrial use.
            </p>
        </div>

        <div class="sol-reasons-grid">

            @php
            $reasons = [
                ['icon' => 'fa-receipt',       'label' => 'Reduces electricity expenditures'],
                ['icon' => 'fa-chart-line',    'label' => 'Enhances property or establishment value'],
                ['icon' => 'fa-hand-holding-dollar', 'label' => 'Ensures a reliable return on investment'],
                ['icon' => 'fa-bolt',          'label' => 'Enables the sale of excess electricity'],
                ['icon' => 'fa-sun',           'label' => 'Harnesses a renewable and virtually unlimited energy source'],
                ['icon' => 'fa-leaf',          'label' => 'Offers a cost-effective and environmentally sustainable alternative'],
            ];
            @endphp

            @foreach($reasons as $i => $reason)
            <div class="sol-reason-card" data-aos="fade-up" data-aos-delay="{{ $i * 70 }}">
                <div class="sol-reason-card__icon">
                    <i class="fa {{ $reason['icon'] }}"></i>
                </div>
                <p class="sol-reason-card__label">{{ $reason['label'] }}</p>
            </div>
            @endforeach

        </div>
    </div>
</section>



</section>

@endsection
