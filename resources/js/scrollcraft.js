/**
 * Scroll-Craft Runtime Engine
 * Layout-agnostic timeline & cue controller using --sc-p, IntersectionObserver,
 * requestAnimationFrame, and prefers-reduced-motion parity.
 */

export function initScrollCraft() {
  if (typeof window === 'undefined' || typeof document === 'undefined') return;

  const root = document.documentElement;
  const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  const finePointerQuery = window.matchMedia('(pointer: fine) and (min-width: 768px)');

  const isReduced = () => reducedMotionQuery.matches;

  // Enable progressive enhancement hooks only when motion is allowed
  if (!isReduced()) {
    root.classList.add('sc-ready');
  }

  reducedMotionQuery.addEventListener?.('change', (e) => {
    if (e.matches) {
      root.classList.remove('sc-ready');
      document.querySelectorAll('[data-sc-cue]').forEach((el) => el.classList.add('is-in'));
      document.querySelectorAll('[data-sc-depth]').forEach((el) => {
        el.style.setProperty('--sc-depth-y', '0px');
      });
    } else {
      root.classList.add('sc-ready');
      updateScrollTimelines();
    }
  });

  // 1. Split [data-sc-kinetic="lines"] while preserving inline spans and <br>
  const kineticNodes = Array.from(document.querySelectorAll('[data-sc-kinetic]'));
  kineticNodes.forEach((el) => {
    if (el.dataset.scKineticReady === '1') return;
    el.dataset.scKineticReady = '1';

    const mode = el.getAttribute('data-sc-kinetic') || 'lines';
    if (mode !== 'lines') return;

    const fullText = (el.textContent || '').replace(/\s+/g, ' ').trim();
    if (fullText) {
      el.setAttribute('aria-label', fullText);
    }

    // Group child nodes into lines split by <br>
    const lines = [[]];
    Array.from(el.childNodes).forEach((node) => {
      if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'BR') {
        lines.push([]);
      } else if (
        node.nodeType === Node.TEXT_NODE &&
        node.textContent.trim() === '' &&
        lines[lines.length - 1].length === 0
      ) {
        // Skip leading whitespace-only text nodes on a new line
      } else {
        lines[lines.length - 1].push(node);
      }
    });

    // If there are no <br> tags and only one logical line, keep it clean as a single masked line
    const fragment = document.createDocumentFragment();
    lines.forEach((nodes, idx) => {
      if (nodes.length === 0) return;
      const lineSpan = document.createElement('span');
      lineSpan.className = 'sc-line';
      lineSpan.setAttribute('aria-hidden', 'true');

      const innerSpan = document.createElement('span');
      innerSpan.className = 'sc-line-inner';
      innerSpan.style.setProperty('--sc-line-delay', `${idx * 110}ms`);

      nodes.forEach((n) => innerSpan.appendChild(n));
      lineSpan.appendChild(innerSpan);
      fragment.appendChild(lineSpan);
    });

    el.innerHTML = '';
    el.appendChild(fragment);
  });

  // 2. Cue Reveal via IntersectionObserver + Immediate Viewport & Skipped-Anchor Fallback
  const cueSet = new Set([
    ...document.querySelectorAll('[data-sc-cue]'),
    ...document.querySelectorAll('[data-sc-kinetic]'),
  ]);
  const cueNodes = Array.from(cueSet);

  const parseCueTiming = (el) => {
    const raw = (el.getAttribute('data-sc-cue') || '0').trim();
    const parts = raw.split(/\s+/).map(Number).filter((n) => !Number.isNaN(n));
    // First token acts as normalized stagger/start offset (0..1 -> 0..550ms)
    const start = parts[0] ?? 0;
    const delayMs = Math.round(Math.min(Math.max(start, 0), 1) * 550);
    el.style.setProperty('--sc-delay', `${delayMs}ms`);
  };

  cueNodes.forEach(parseCueTiming);

  const revealIfReached = (el) => {
    if (el.classList.contains('is-in')) return true;
    const rect = el.getBoundingClientRect();
    const vh = window.innerHeight || 800;
    // Reveal if currently in viewport OR already scrolled past above viewport (anchor jump)
    if (rect.top <= vh * 0.94) {
      el.classList.add('is-in');
      return true;
    }
    return false;
  };

  if (isReduced()) {
    cueNodes.forEach((el) => el.classList.add('is-in'));
  } else if ('IntersectionObserver' in window) {
    const cueObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting || entry.boundingClientRect.top <= (window.innerHeight || 800) * 0.94) {
            entry.target.classList.add('is-in');
            cueObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.05, rootMargin: '0px 0px -4% 0px' }
    );

    cueNodes.forEach((el) => {
      if (!revealIfReached(el)) {
        cueObserver.observe(el);
      }
    });
  } else {
    cueNodes.forEach((el) => el.classList.add('is-in'));
  }

  // 3. Scroll Progress Engine (--sc-p per act/track, --sc-page-p, [data-sc-depth], chapter spy)
  const acts = Array.from(document.querySelectorAll('[data-sc-act], .sc-track'));
  const depthNodes = Array.from(document.querySelectorAll('[data-sc-depth]'));
  const stepContainers = Array.from(document.querySelectorAll('[data-sc-steps]'));
  const navLinks = Array.from(document.querySelectorAll('[data-sc-nav]'));
  const mobileNavLinks = Array.from(document.querySelectorAll('[data-sc-mobile-nav]'));
  const chapterSections = Array.from(document.querySelectorAll('section[id]'));

  const clamp01 = (v) => Math.max(0, Math.min(1, v));

  function updateScrollTimelines() {
    const scrollY = window.scrollY || window.pageYOffset || 0;
    const vh = window.innerHeight || 800;
    const docHeight = Math.max(
      document.documentElement.scrollHeight - vh,
      1
    );

    root.style.setProperty('--sc-page-p', clamp01(scrollY / docHeight).toFixed(4));

    // Reveal any cue/kinetic elements reached or skipped via anchor jump
    if (!isReduced()) {
      cueNodes.forEach(revealIfReached);
    }

    // Per-act normalized progress
    acts.forEach((act) => {
      const rect = act.getBoundingClientRect();
      const totalTravel = rect.height + vh;
      const traveled = vh - rect.top;
      const progress = totalTravel > 0 ? clamp01(traveled / totalTravel) : 0;
      act.style.setProperty('--sc-p', progress.toFixed(4));

      // Sticky track internal progress (0 when top reaches viewport top, 1 when bottom leaves)
      if (act.classList.contains('sc-track')) {
        const trackSpan = Math.max(rect.height - vh * 0.72, 1);
        const trackP = clamp01((vh * 0.22 - rect.top) / trackSpan);
        act.style.setProperty('--sc-track-p', trackP.toFixed(4));
      }
    });

    // Multi-plane depth translation on desktop when motion is allowed
    if (!isReduced() && finePointerQuery.matches) {
      depthNodes.forEach((node) => {
        const act = node.closest('[data-sc-act]');
        const p = act ? parseFloat(act.style.getPropertyValue('--sc-p') || '0.5') : 0.5;
        const factor = parseFloat(node.getAttribute('data-sc-depth') || '0');
        // Center around 0 so initial above-the-fold layout stays perfectly aligned
        const isHero = act && act.getAttribute('data-sc-act') === 'hero';
        const offset = isHero
          ? Math.max(0, p - 0.5) * 2 * factor * 110
          : (p - 0.5) * factor * 100;
        node.style.setProperty('--sc-depth-y', `${offset.toFixed(2)}px`);
      });
    } else {
      depthNodes.forEach((node) => node.style.setProperty('--sc-depth-y', '0px'));
    }

    // Scroll-coupled step highlighting inside pinned chapters (Visi & Misi)
    stepContainers.forEach((container) => {
      const steps = Array.from(container.querySelectorAll('[data-sc-step]'));
      if (steps.length === 0) return;
      const targetAnchor = vh * 0.42;
      let activeIndex = 0;
      let bestDist = Infinity;

      steps.forEach((step, idx) => {
        const r = step.getBoundingClientRect();
        const center = r.top + r.height * 0.45;
        const dist = Math.abs(center - targetAnchor);
        if (dist < bestDist) {
          bestDist = dist;
          activeIndex = idx;
        }
      });

      steps.forEach((step, idx) => {
        const isActive = idx === activeIndex;
        step.classList.toggle('is-step-active', isActive);
        step.setAttribute('data-active', isActive ? 'true' : 'false');
      });

      const progressBar = container.querySelector('[data-sc-chapter-meter]');
      if (progressBar) {
        const ratio = (activeIndex + 1) / steps.length;
        progressBar.style.transform = `scaleX(${ratio.toFixed(3)})`;
      }

      const activeLabel = container.querySelector('[data-sc-active-step-label]');
      if (activeLabel && steps[activeIndex]) {
        activeLabel.textContent = steps[activeIndex].getAttribute('data-sc-step-title') || '';
      }
    });

    // Active section spy for navbar
    if (chapterSections.length > 0 && (navLinks.length > 0 || mobileNavLinks.length > 0)) {
      let currentId = chapterSections[0].id;
      const pivot = scrollY + vh * 0.34;
      chapterSections.forEach((sec) => {
        if (sec.offsetTop <= pivot) {
          currentId = sec.id;
        }
      });

      navLinks.forEach((link) => {
        const target = link.getAttribute('data-sc-nav');
        link.classList.toggle('is-active', target === currentId);
      });

      mobileNavLinks.forEach((link) => {
        const target = link.getAttribute('data-sc-mobile-nav');
        link.classList.toggle('is-active', target === currentId);
      });
    }
  }

  let rafPending = false;
  const scheduleUpdate = () => {
    if (rafPending) return;
    rafPending = true;
    window.requestAnimationFrame(() => {
      rafPending = false;
      updateScrollTimelines();
    });
  };

  window.addEventListener('scroll', scheduleUpdate, { passive: true });
  window.addEventListener('resize', scheduleUpdate, { passive: true });
  updateScrollTimelines();

  // 4. Interactive Pointer Physics (Spotlight, Magnet, 3D Tilt) — desktop fine pointer only
  if (!isReduced() && finePointerQuery.matches) {
    // Spotlight
    document.querySelectorAll('[data-sc-spotlight]').forEach((el) => {
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width) * 100;
        const y = ((e.clientY - r.top) / r.height) * 100;
        el.style.setProperty('--sc-mx', `${x.toFixed(1)}%`);
        el.style.setProperty('--sc-my', `${y.toFixed(1)}%`);
        el.style.setProperty('--sc-spot-alpha', '1');
      });
      el.addEventListener('pointerleave', () => {
        el.style.setProperty('--sc-spot-alpha', '0');
      });
    });

    // Magnet
    document.querySelectorAll('[data-sc-magnet]').forEach((el) => {
      const strength = parseFloat(el.getAttribute('data-sc-magnet') || '6');
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        const dx = ((e.clientX - (r.left + r.width / 2)) / (r.width / 2)) * strength;
        const dy = ((e.clientY - (r.top + r.height / 2)) / (r.height / 2)) * strength;
        el.style.transform = `translate3d(${dx.toFixed(2)}px, ${dy.toFixed(2)}px, 0)`;
      });
      el.addEventListener('pointerleave', () => {
        el.style.transform = 'translate3d(0, 0, 0)';
      });
    });

    // Subtle 3D Tilt
    document.querySelectorAll('[data-sc-tilt]').forEach((el) => {
      const maxDeg = parseFloat(el.getAttribute('data-sc-tilt') || '4');
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        const px = (e.clientX - r.left) / r.width - 0.5;
        const py = (e.clientY - r.top) / r.height - 0.5;
        const rotY = (px * maxDeg * 2).toFixed(2);
        const rotX = (-py * maxDeg * 2).toFixed(2);
        el.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translate3d(0, -2px, 0)`;
      });
      el.addEventListener('pointerleave', () => {
        el.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translate3d(0, 0, 0)';
      });
    });
  }
}
