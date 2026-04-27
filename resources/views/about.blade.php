@extends('layouts.app')

@section('title', 'About Us – LAD Enterprises OPC | Solar Power & CCTV Batangas')

@section('content')

{{-- ════════════════════════════════════════
     HERO BANNER
════════════════════════════════════════ --}}
<section class="ab-hero">
    <div class="ab-hero-media">
        <div class="ab-hero-overlay"></div>
        {{-- Replace with your actual hand + lightbulb + solar photo --}}
        <img
            src="{{ asset('images/10years.jpg') }}"
            alt="Trusted since 2010 – LAD Enterprises"
            class="ab-hero-img"
        />
    </div>
    <div class="ab-hero-text">
        <p>Trusted since 2010 — Your partner in solar power, CCTV, and deep well services.</p>
    </div>
</section>


{{-- ════════════════════════════════════════
     WHO WE ARE
════════════════════════════════════════ --}}
<section class="ab-intro">
    <div class="container">
        <div class="ab-intro-grid">

            <div class="ab-intro-left" data-aos="fade-right" data-aos-duration="900">
                <h2 class="ab-intro-lead">
                    <strong>LAD Enterprises OPC</strong> is a rapidly expanding
                    company that has been delivering high-quality and affordable
                    services in the renewable energy and security solutions sectors
                    since 2010.
                </h2>
                <div class="ab-intro-divider"></div>
                <p class="ab-intro-sub">
                    Originally focused on the installation and sale of solar power
                    systems, LAD Enterprises has grown to include CCTV installations
                    and supplies, as well as deep well drilling
                    services — responding to the increasing demands of our customers.
                </p>
            </div>

            <div class="ab-intro-right" data-aos="fade-left" data-aos-duration="900" data-aos-delay="150">
                {{-- Replace with your actual solar field sunset photo --}}
                <img
                    src="https://images.unsplash.com/photo-1509391366360-2e959784a276?w=800&q=80"
                    alt="LAD Enterprises Solar Field"
                    class="ab-intro-img"
                />
            </div>

        </div>
    </div>
</section>


{{-- ════════════════════════════════════════
     OUR JOURNEY
════════════════════════════════════════ --}}
<section class="ab-journey">
    <div class="container">

        <div class="section-header center" data-aos="fade-up">
            <h2 class="section-heading">Our Journey</h2>
            <p class="section-sub">
                From its humble beginnings, LAD Enterprises has always prioritized excellence.
                Over the years, the company:
            </p>
        </div>

        <div class="ab-timeline" data-aos="fade-up" data-aos-delay="100">

            <div class="ab-tl-item">
                <div class="ab-tl-icon-wrap">
                    <div class="ab-tl-icon"><i class="fa fa-solar-panel"></i></div>
                </div>
                <div class="ab-tl-card">
                    <p>Specialized in solar power systems</p>
                </div>
                <div class="ab-tl-year">2010</div>
            </div>

            <div class="ab-tl-item">
                <div class="ab-tl-icon-wrap">
                    <div class="ab-tl-icon"><i class="fa fa-camera"></i></div>
                </div>
                <div class="ab-tl-card">
                    <p>Expanded to CCTV installation and supplies</p>
                </div>
                <div class="ab-tl-year">2015</div>
            </div>

            <div class="ab-tl-item">
                <div class="ab-tl-icon-wrap">
                    <div class="ab-tl-icon"><i class="fa fa-water"></i></div>
                </div>
                <div class="ab-tl-card">
                    <p>Introduced deep well drilling services</p>
                </div>
                <div class="ab-tl-year">2018</div>
            </div>

            <div class="ab-tl-item">
                <div class="ab-tl-icon-wrap">
                    <div class="ab-tl-icon"><i class="fa fa-building"></i></div>
                </div>
                <div class="ab-tl-card">
                    <p>Transitioned into LAD Enterprises OPC (One Person Corporation), marking a significant step in our business development</p>
                </div>
                <div class="ab-tl-year">2023</div>
            </div>

            <div class="ab-tl-item ab-tl-item--current">
                <div class="ab-tl-icon-wrap">
                    <div class="ab-tl-icon ab-tl-icon--current"><i class="fa fa-rocket"></i></div>
                </div>
                <div class="ab-tl-card ab-tl-card--current">
                    <p>LAD Enterprises OPC continues to deliver reliable solar, security, and water solutions with a focus on quality and innovation.</p>
                </div>
                <div class="ab-tl-year ab-tl-year--current">Present</div>
            </div>

        </div>

        <p class="ab-journey-note" data-aos="fade-up">
            This transition reflects our commitment to evolving with market demands while continuing to provide dependable service.
        </p>

    </div>
</section>


{{-- ════════════════════════════════════════
     FAQ'S
════════════════════════════════════════ --}}
<section class="ab-faq">
    <div class="container">

        <div class="section-header center" data-aos="fade-up">
            <h2 class="section-heading">FAQ'S</h2>
        </div>

        <div class="ab-faq-list">

            <div class="ab-faq-item" data-aos="fade-up">
                <div class="ab-faq-row" role="button" tabindex="0" aria-expanded="false" aria-controls="faq-answer-1">
                    <strong class="ab-faq-q">Who installs the systems and handles the technical work at LAD Enterprises?</strong>
                    <div class="ab-faq-line"></div>
                    <i class="fas fa-chevron-down ab-faq-toggle"></i>
                </div>
                <div class="ab-faq-a" id="faq-answer-1" aria-hidden="true">
                    <p>Our systems are installed and serviced by a team of highly trained professionals. Each member of our workforce undergoes rigorous training to ensure expert installation, configuration, and upgrading of solar power systems, CCTV setups, and deep well drilling equipment. Their skills guarantee efficiency and quality, even in the most demanding environments.</p>
                </div>
            </div>

            <div class="ab-faq-item" data-aos="fade-up" data-aos-delay="60">
                <div class="ab-faq-row" role="button" tabindex="0" aria-expanded="false" aria-controls="faq-answer-2">
                    <strong class="ab-faq-q">Is LAD Enterprises legally authorized to provide its services?</strong>
                    <div class="ab-faq-line"></div>
                    <i class="fas fa-chevron-down ab-faq-toggle"></i>
                </div>
                <div class="ab-faq-a" id="faq-answer-2" aria-hidden="true">
                    <p>Yes. LAD Enterprises strictly complies with all legal and regulatory requirements. We secure all necessary permits, licenses, and documentation to ensure our operations are professional, ethical, and fully lawful. This commitment to compliance has earned the trust of our clients and business partners.</p>
                </div>
            </div>

            <div class="ab-faq-item" data-aos="fade-up" data-aos-delay="120">
                <div class="ab-faq-row" role="button" tabindex="0" aria-expanded="false" aria-controls="faq-answer-3">
                    <strong class="ab-faq-q">What is the vision and mission of LAD Enterprises OPC?</strong>
                    <div class="ab-faq-line"></div>
                    <i class="fas fa-chevron-down ab-faq-toggle"></i>
                </div>
                <div class="ab-faq-a" id="faq-answer-3" aria-hidden="true">
                    <p><strong>Vision:</strong></p>
                    <p>To be the most trusted and recognized company in the region offering solar accessories and CCTV solutions.</p>
                    <br>
                    <p><strong>Mission:</strong></p>
                    <p>To provide full-service solar power systems and CCTV cameras for homes, businesses, and institutions. To ensure customers understand and appreciate the value and benefits of our products. To promote environmental responsibility and raise public awareness through our solutions.</p>
                </div>
            </div>

            <div class="ab-faq-item" data-aos="fade-up" data-aos-delay="180">
                <div class="ab-faq-row" role="button" tabindex="0" aria-expanded="false" aria-controls="faq-answer-4">
                    <strong class="ab-faq-q">What types of services does LAD Enterprises offer?</strong>
                    <div class="ab-faq-line"></div>
                    <i class="fas fa-chevron-down ab-faq-toggle"></i>
                </div>
                <div class="ab-faq-a" id="faq-answer-4" aria-hidden="true">
                    <p><strong>Class 11:</strong> This includes apparatus and installations for lighting, heating, steam generation, cooking, refrigeration, drying, ventilation, water supply, and sanitary systems.</p>
                    <br>
                    <p><strong>Class 37:</strong> This covers building construction, general repairs, and installation services.</p>
                </div>
            </div>

        </div>
    </div>
</section>


@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('.ab-faq-item');

        faqItems.forEach(item => {
            const row = item.querySelector('.ab-faq-row');
            const answer = item.querySelector('.ab-faq-a');

            const toggleFaq = () => {
                const isOpen = item.classList.contains('active');

                faqItems.forEach(otherItem => {
                    const otherRow = otherItem.querySelector('.ab-faq-row');
                    const otherAnswer = otherItem.querySelector('.ab-faq-a');
                    otherItem.classList.remove('active');
                    if (otherRow) otherRow.setAttribute('aria-expanded', 'false');
                    if (otherAnswer) otherAnswer.setAttribute('aria-hidden', 'true');
                });

                if (!isOpen) {
                    item.classList.add('active');
                    row.setAttribute('aria-expanded', 'true');
                    answer.setAttribute('aria-hidden', 'false');
                }
            };

            row.addEventListener('click', toggleFaq);
            row.addEventListener('keydown', function(event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    toggleFaq();
                }
            });
        });
    });
</script>
@endsection
