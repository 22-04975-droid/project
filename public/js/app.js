/* ═══════════════════════════════════════════════════
   LAD ENTERPRISES OPC — Main JS
   ═══════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function () {

  // ── AOS Init ─────────────────────────────────────
  AOS.init({ once: true, offset: 80, easing: 'ease-out-cubic' });

  // ── Custom Cursor ────────────────────────────────
  const dot  = document.getElementById('cursorDot');
  const ring = document.getElementById('cursorRing');
  if (dot && ring) {
    let mx = 0, my = 0, rx = 0, ry = 0;
    document.addEventListener('mousemove', e => { mx = e.clientX; my = e.clientY; });
    (function animate() {
      rx += (mx - rx) * 0.12;
      ry += (my - ry) * 0.12;
      dot.style.left  = mx + 'px';
      dot.style.top   = my + 'px';
      ring.style.left = rx + 'px';
      ring.style.top  = ry + 'px';
      requestAnimationFrame(animate);
    })();
    // Hover expand on interactive elements
    document.querySelectorAll('a, button, [data-video-id]').forEach(el => {
      el.addEventListener('mouseenter', () => {
        ring.style.width  = '56px';
        ring.style.height = '56px';
        ring.style.borderColor = '#22c55e';
        dot.style.opacity = '0';
      });
      el.addEventListener('mouseleave', () => {
        ring.style.width  = '36px';
        ring.style.height = '36px';
        ring.style.borderColor = '#22c55e';
        dot.style.opacity = '1';
      });
    });
  }

  // ── Navbar Scroll ────────────────────────────────
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

  // ── Mobile Drawer ────────────────────────────────
  const hamburger     = document.getElementById('hamburger');
  const mobileDrawer  = document.getElementById('mobileDrawer');
  const drawerClose   = document.getElementById('drawerClose');
  const drawerOverlay = document.getElementById('drawerOverlay');

  function openDrawer()  { mobileDrawer.classList.add('open'); drawerOverlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
  function closeDrawer() { mobileDrawer.classList.remove('open'); drawerOverlay.classList.remove('active'); document.body.style.overflow = ''; }

  if (hamburger)     hamburger.addEventListener('click', openDrawer);
  if (drawerClose)   drawerClose.addEventListener('click', closeDrawer);
  if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

  // ── Hero Particle Canvas ─────────────────────────
  const canvas = document.getElementById('particleCanvas');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    let particles = [];

    function resize() {
      canvas.width  = window.innerWidth;
      canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    class Particle {
      constructor() { this.reset(); }
      reset() {
        this.x    = Math.random() * canvas.width;
        this.y    = Math.random() * canvas.height;
        this.size = Math.random() * 1.5 + 0.3;
        this.vx   = (Math.random() - 0.5) * 0.3;
        this.vy   = -Math.random() * 0.4 - 0.1;
        this.life = Math.random();
        this.maxLife = Math.random() * 0.5 + 0.5;
        this.opacity = 0;
      }
      update() {
        this.x += this.vx;
        this.y += this.vy;
        this.life += 0.004;
        if (this.life < 0.3)       this.opacity = this.life / 0.3;
        else if (this.life < 0.7)  this.opacity = 1;
        else                       this.opacity = 1 - (this.life - 0.7) / 0.3;
        if (this.life >= 1) this.reset();
      }
      draw() {
        ctx.save();
        ctx.globalAlpha = this.opacity * 0.4;
        ctx.fillStyle = '#22c55e';
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
      }
    }

    for (let i = 0; i < 80; i++) particles.push(new Particle());

    function animateParticles() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach(p => { p.update(); p.draw(); });
      requestAnimationFrame(animateParticles);
    }
    animateParticles();
  }

  // ── Count-up Animation ───────────────────────────
  function countUp(el) {
    const target = parseInt(el.dataset.count, 10);
    const duration = 2000;
    const start = performance.now();
    (function tick(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const ease = 1 - Math.pow(1 - progress, 4);
      el.textContent = Math.floor(ease * target);
      if (progress < 1) requestAnimationFrame(tick);
      else el.textContent = target;
    })(start);
  }

  // Intersection Observer for count-up
  const countEls = document.querySelectorAll('.count-num, .hstat-num');
  if (countEls.length) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          countUp(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    countEls.forEach(el => obs.observe(el));
  }

  // ── Video Modal (placeholder) ─────────────────────
  document.querySelectorAll('[data-video-id]').forEach(thumb => {
    thumb.addEventListener('click', () => {
      const videoId = thumb.dataset.videoId;
      if (!videoId || videoId === 'YOUR_VIDEO_ID_1' || videoId.startsWith('YOUR_')) {
        alert('Replace YOUR_VIDEO_ID_X with your actual YouTube video IDs in the Blade template.');
        return;
      }
      const modal = document.createElement('div');
      modal.style.cssText = `
        position:fixed;inset:0;background:rgba(0,0,0,.92);
        z-index:9999;display:flex;align-items:center;justify-content:center;
        animation:fadeIn .3s ease;
      `;
      modal.innerHTML = `
        <div style="position:relative;width:min(900px,92vw);aspect-ratio:16/9;">
          <iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1"
            frameborder="0" allowfullscreen allow="autoplay; encrypted-media"
            style="width:100%;height:100%;border-radius:12px;"></iframe>
          <button onclick="this.closest('div').parentElement.remove()"
            style="position:absolute;top:-2.5rem;right:0;background:none;border:none;
            color:#fff;font-size:1.5rem;cursor:pointer;">✕ Close</button>
        </div>`;
      document.body.appendChild(modal);
      modal.addEventListener('click', e => { if (e.target === modal) modal.remove(); });
    });
  });

  // ── Smooth reveal for service cards ─────────────
  document.querySelectorAll('.service-card-inner').forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.setProperty('--hover-scale', '1');
    });
  });

  // ── Add smooth scroll for anchor links ──────────
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  console.log('%c⚡ LAD Enterprises OPC', 'color:#22c55e;font-size:1.5rem;font-weight:bold;');
  console.log('%cPowering communities since 2010 · Batangas, Philippines', 'color:#94a3b8;font-size:.9rem;');
});
