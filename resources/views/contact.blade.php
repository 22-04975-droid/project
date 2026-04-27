@extends('layouts.app')

@section('title', 'Contact Us – LAD Enterprises OPC')

@section('head')
<style>
.marquee-strip { display: none !important; }

:root {
    --g-700: #15803d;
    --g-600: #16a34a;
    --g-500: #22c55e;
    --g-200: #bbf7d0;
    --g-100: #dcfce7;
    --g-50:  #f0fdf4;
    --text:  #1c2b22;
    --muted: #6b7280;
    --border: #e2f0e7;
}

/* ══════════════════════════════════════
   HERO — minimal, light
══════════════════════════════════════ */
.ct-hero {
    background: var(--g-50);
    border-bottom: 1px solid var(--border);
    padding: 5rem 0 4.5rem;
    text-align: center;
}
.ct-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--g-600);
    margin-bottom: 1rem;
}
.ct-hero__dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--g-500);
    display: inline-block;
}
.ct-hero__title {
    font-size: clamp(2rem, 4vw, 2.8rem);
    font-weight: 800;
    color: var(--text);
    line-height: 1.15;
    margin: 0 0 .85rem;
}
.ct-hero__title em {
    font-style: normal;
    color: var(--g-600);
}
.ct-hero__sub {
    font-size: 1rem;
    color: var(--muted);
    line-height: 1.75;
    max-width: 460px;
    margin: 0 auto;
}

/* ══════════════════════════════════════
   MAIN LAYOUT
══════════════════════════════════════ */
.ct-body {
    padding: 5rem 0 6rem;
    background: #fff;
}
.ct-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: start;
}

/* ══════════════════════════════════════
   LEFT — INFO
══════════════════════════════════════ */
.ct-info__label {
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--g-600);
    margin-bottom: 1.75rem;
}
.ct-info__block {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid var(--border);
}
.ct-info__block:last-of-type {
    border-bottom: none;
    padding-bottom: 0;
}
.ct-info__type {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .09em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: .45rem;
    display: flex;
    align-items: center;
    gap: 7px;
}
.ct-info__type i { color: var(--g-600); font-size: .85rem; }
.ct-info__value {
    font-family: 'DM Sans', Inter, system-ui, sans-serif;
    font-size: 1rem;
    font-weight: 600;
    color: var(--text);
    line-height: 1.75;
    letter-spacing: 0.01em;
    margin: 0;
}
.ct-info__value a {
    color: var(--text);
    text-decoration: none;
    transition: color .15s;
}
.ct-info__value a:hover { color: var(--g-600); }

.ct-social-row {
    display: flex;
    flex-wrap: wrap;
    gap: .55rem;
    margin-top: .65rem;
}
.ct-social-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .83rem;
    font-weight: 600;
    color: var(--g-700);
    background: var(--g-50);
    border: 1px solid var(--g-200);
    border-radius: 2rem;
    padding: .38rem .95rem;
    text-decoration: none;
    transition: background .18s, color .18s;
}
.ct-social-pill:hover {
    background: var(--g-600);
    border-color: var(--g-600);
    color: #fff;
    text-decoration: none;
}

/* ══════════════════════════════════════
   RIGHT — FORM
══════════════════════════════════════ */
.ct-form-label-top {
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--g-600);
    margin-bottom: 1.75rem;
}
.ct-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1.1rem;
}
.ct-form-group { margin-bottom: 1.1rem; }
.ct-label {
    display: block;
    font-size: .8rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: .4rem;
}
.ct-label span { color: var(--g-600); }
.ct-input,
.ct-textarea {
    width: 100%;
    padding: .7rem .95rem;
    border: 1px solid var(--border);
    border-radius: .5rem;
    font-size: .95rem;
    color: var(--text);
    background: #fff;
    outline: none;
    transition: border-color .18s, box-shadow .18s;
    box-sizing: border-box;
    font-family: inherit;
}
.ct-input::placeholder,
.ct-textarea::placeholder { color: #b0b8b4; }
.ct-input:focus,
.ct-textarea:focus {
    border-color: var(--g-500);
    box-shadow: 0 0 0 3px rgba(34,197,94,.12);
}
.ct-textarea {
    resize: vertical;
    min-height: 130px;
    line-height: 1.65;
}
.ct-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: var(--g-600);
    color: #fff;
    font-size: .95rem;
    font-weight: 700;
    padding: .8rem 2rem;
    border-radius: .5rem;
    border: none;
    cursor: pointer;
    transition: background .18s, box-shadow .15s;
    letter-spacing: .02em;
    margin-top: .5rem;
}
.ct-btn:hover {
    background: var(--g-700);
    box-shadow: 0 10px 22px rgba(34, 197, 94, 0.16);
}

.contact-options {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: 1.5rem;
}

.contact-options.hidden {
    display: none;
}

.option-btn {
    justify-content: flex-start;
    gap: 0.8rem;
    padding: 0.95rem 1.25rem;
}

/* ══════════════════════════════════════
   MAP — contained, natural size
══════════════════════════════════════ */
.ct-map-section {
    border-top: 1px solid var(--border);
    padding: 3rem 0 4rem;
    background: #fff;
}
.ct-map-bar {
    background: var(--g-50);
    border: 1px solid var(--border);
    border-radius: .75rem .75rem 0 0;
    padding: 1rem 1.25rem;
}
.ct-map-bar .container-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
}
.ct-map-bar__left {
    display: flex;
    align-items: center;
    gap: .75rem;
}
.ct-map-bar__icon {
    width: 34px;
    height: 34px;
    background: var(--g-100);
    border: 1px solid var(--g-200);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--g-700);
    font-size: .82rem;
    flex-shrink: 0;
}
.ct-map-bar__title {
    font-size: .93rem;
    font-weight: 700;
    color: var(--text);
    margin: 0 0 .1rem;
}
.ct-map-bar__addr {
    font-size: .8rem;
    color: var(--muted);
    margin: 0;
}
.ct-map-bar__link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .8rem;
    font-weight: 600;
    color: var(--g-700);
    text-decoration: none;
    border: 1px solid var(--g-200);
    background: #fff;
    padding: .38rem .9rem;
    border-radius: 2rem;
    transition: background .18s, color .18s;
    white-space: nowrap;
}
.ct-map-bar__link:hover {
    background: var(--g-600);
    border-color: var(--g-600);
    color: #fff;
    text-decoration: none;
}
.ct-map-wrapper {
    max-width: 780px;
    margin: 0 auto;
}
.ct-map-frame {
    display: block;
    width: 100%;
    height: 300px;
    border: none;
    border-radius: 0 0 .75rem .75rem;
    border: 1px solid var(--border);
    border-top: none;
}

@media (max-width: 600px) {
    .ct-map-frame { height: 240px; }
    .ct-map-section { padding: 2rem 0 3rem; }
}

/* ══════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════ */
@media (max-width: 900px) {
    .ct-grid { grid-template-columns: 1fr; gap: 3rem; }
}
@media (max-width: 600px) {
    .ct-hero { padding: 3.5rem 0 3rem; }
    .ct-body  { padding: 3rem 0 4rem; }
    .ct-form-row { grid-template-columns: 1fr; }
}
</style>
@endsection

@section('content')

{{-- ══════════════════════════
     HERO
══════════════════════════ --}}
<section class="ct-hero">
    <div class="container">
        <span class="ct-hero__eyebrow">
            <span class="ct-hero__dot"></span>
            Contact Us
        </span>
        <h1 class="ct-hero__title">Let's <em>Get in Touch</em></h1>
        <p class="ct-hero__sub">
            Have a question or ready to place an order? Send us a message and
            we'll respond as soon as possible.
        </p>
    </div>
</section>


{{-- ══════════════════════════
     BODY — Info + Form
══════════════════════════ --}}
<section class="ct-body">
    <div class="container">
        <div class="ct-grid">

            {{-- Info --}}
            <div data-aos="fade-up">
                <p class="ct-info__label">For Inquiries</p>

                <div class="ct-info__block">
                    <p class="ct-info__type"><i class="fa fa-envelope"></i> Email</p>
                    <p class="ct-info__value">
                        <a href="mailto:ladenterprises1007@gmail.com">ladenterprises1007@gmail.com</a>
                    </p>
                </div>

                <div class="ct-info__block">
                    <p class="ct-info__type"><i class="fa fa-phone"></i> Phone</p>
                    <p class="ct-info__value">
                        <a href="tel:+639338522703">+63 933 852 2703</a>
                    </p>
                </div>

                <div class="ct-info__block">
                    <p class="ct-info__type"><i class="fa fa-location-dot"></i> Address</p>
                    <p class="ct-info__value">
                        Gloria Marris St. Cuta 4200<br>
                        Batangas City, Batangas, Philippines
                    </p>
                </div>

                <div class="ct-info__block">
                    <p class="ct-info__type"><i class="fa fa-share-nodes"></i> Follow Us</p>
                    <div class="ct-social-row">
                        <a href="https://www.facebook.com/LADEnterprises1007" target="_blank" rel="noopener" class="ct-social-pill"><i class="fa-brands fa-facebook"></i> Facebook</a>
                        <a href="https://www.youtube.com/@ladenterprises1007?reload=9" target="_blank" rel="noopener" class="ct-social-pill"><i class="fa-brands fa-youtube"></i> YouTube</a>
                        <a href="https://www.instagram.com/ladenterprisesopc/" target="_blank" rel="noopener" class="ct-social-pill"><i class="fa-brands fa-instagram"></i> Instagram</a>
                        <a href="https://www.tiktok.com/@ladenterprisesopc" target="_blank" rel="noopener" class="ct-social-pill"><i class="fa-brands fa-tiktok"></i> TikTok</a>
                    </div>
                </div>
            </div>

            {{-- Form --}}

            <div data-aos="fade-up" data-aos-delay="80">
                <p class="ct-form-label-top">Send a message</p>
                <button id="contactToggleBtn" type="button" class="ct-btn">
                    Choose contact method
                </button>

                <div id="contactOptions" class="contact-options hidden" aria-hidden="true">
                    <a href="https://m.me/LADEnterprises1007" target="_blank" rel="noopener" class="ct-btn option-btn">
                        <i class="fa-brands fa-facebook-messenger"></i> Messenger
                    </a>
                    <a href="https://www.instagram.com/ladenterprisesopc/" target="_blank" rel="noopener" class="ct-btn option-btn">
                        <i class="fa-brands fa-instagram"></i> Instagram
                    </a>
                    <a href="https://www.tiktok.com/@ladenterprisesopc" target="_blank" rel="noopener" class="ct-btn option-btn">
                        <i class="fa-brands fa-tiktok"></i> TikTok
                    </a>
                    <a href="mailto:ladenterprises1007@gmail.com" class="ct-btn option-btn">
                        <i class="fa fa-envelope"></i> Email
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toggleBtn = document.getElementById('contactToggleBtn');
        var options = document.getElementById('contactOptions');

        toggleBtn.addEventListener('click', function() {
            var isHidden = options.classList.toggle('hidden');
            options.setAttribute('aria-hidden', isHidden);
            toggleBtn.textContent = isHidden ? 'Choose contact method' : 'Hide contact options';
        });
    });
</script>


{{-- ══════════════════════════
     MAP
══════════════════════════ --}}
<section class="ct-map-section">
    <div class="container">
        <div class="ct-map-wrapper">

            <div class="ct-map-bar">
                <div class="container-inner">
                    <div class="ct-map-bar__left">
                        <div class="ct-map-bar__icon">
                            <i class="fa fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="ct-map-bar__title">LAD Enterprises OPC</p>
                            <p class="ct-map-bar__addr">Gloria Marris St. Cuta 4200, Batangas City, Philippines</p>
                        </div>
                    </div>
                    <a
                        href="https://maps.google.com/?q=LAD+Enterprises+Gloria+Marris+St+Cuta+Batangas+City+Philippines"
                        target="_blank"
                        rel="noopener"
                        class="ct-map-bar__link"
                    >
                        Open in Maps <i class="fa fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>

            {{-- Search by business name — drops the pin exactly on LAD Enterprises --}}
            <iframe
                class="ct-map-frame"
                src="https://maps.google.com/maps?q=LAD+Enterprises+Cuta+Batangas+City+Philippines&z=17&output=embed"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="LAD Enterprises OPC — Gloria Marris St. Cuta, Batangas City"
            ></iframe>

        </div>
    </div>
</section>

@endsection
