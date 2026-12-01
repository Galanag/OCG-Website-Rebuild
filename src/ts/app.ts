type QueryElement = Element | null;

const selectOne = <T extends Element>(selector: string, root: ParentNode = document): T | null =>
  root.querySelector<T>(selector);

const selectAll = <T extends Element>(selector: string, root: ParentNode = document): T[] =>
  Array.from(root.querySelectorAll<T>(selector));

document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = selectOne<HTMLButtonElement>('[data-menu-toggle]');
  const navigation = selectOne<HTMLElement>('[data-navigation]');
  const header = selectOne<HTMLElement>('[data-header]');

  if (menuToggle && navigation) {
    menuToggle.addEventListener('click', () => {
      const opened = navigation.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(opened));
    });
  }

  // Dropdown handling with accessibility support
  const dropdownGroups = selectAll<HTMLElement>('[data-dropdown]');
  const dropdownTriggers = selectAll<HTMLButtonElement>('[data-dropdown-toggle]');

  function closeAllDropdowns(exceptGroup?: HTMLElement): void {
    dropdownGroups.forEach((group) => {
      if (group !== exceptGroup) {
        group.classList.remove('is-open');
        const trigger = selectOne<HTMLButtonElement>('[data-dropdown-toggle]', group);
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  dropdownTriggers.forEach((button) => {
    button.addEventListener('click', (event) => {
      event.preventDefault();
      event.stopPropagation();
      const group = button.closest<HTMLElement>('[data-dropdown]');
      if (!group) return;
      const opened = group.classList.toggle('is-open');
      button.setAttribute('aria-expanded', String(opened));
      if (opened) {
        closeAllDropdowns(group);
      }
    });
  });

  // Close dropdowns on Escape key
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeAllDropdowns();
      // Also close mobile menu if open
      if (navigation?.classList.contains('is-open')) {
        navigation.classList.remove('is-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
      }
    }
  });

  // Close dropdowns on click outside
  document.addEventListener('click', (event) => {
    const target = event.target as Element;
    if (!target.closest('[data-dropdown]')) {
      closeAllDropdowns();
    }
  });

  // Close dropdowns when clicking on a dropdown menu item
  selectAll<HTMLAnchorElement>('.dropdown-panel a[role="menuitem"]').forEach((link) => {
    link.addEventListener('click', () => {
      closeAllDropdowns();
    });
  });

  // Close mobile menu and dropdowns on navigation (for anchor links on same page)
  selectAll<HTMLAnchorElement>('[data-navigation] a[href^="#"]').forEach((link) => {
    link.addEventListener('click', () => {
      if (navigation?.classList.contains('is-open')) {
        navigation.classList.remove('is-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
      }
      closeAllDropdowns();
    });
  });

  const updateHeader = (): void => {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
  };
  updateHeader();
  window.addEventListener('scroll', updateHeader, { passive: true });

  selectAll<HTMLElement>('[data-char-count]').forEach((counter) => {
    const targetId = counter.getAttribute('data-char-count');
    const field = targetId ? selectOne<HTMLInputElement | HTMLTextAreaElement>(`#${CSS.escape(targetId)}`) : null;
    if (!field) return;
    const update = (): void => { counter.textContent = String(field.value.length); };
    field.addEventListener('input', update);
    update();
  });

  selectAll<HTMLFormElement>('form').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
        return;
      }
      const submit = selectOne<HTMLButtonElement>('button[type="submit"]', form);
      if (submit) {
        submit.dataset.originalText = submit.innerHTML;
        submit.disabled = true;
        submit.textContent = 'Submitting…';
      }
    });
  });

  // Give remote images an accessible fallback if a legacy media URL is unavailable.
  selectAll<HTMLImageElement>('img').forEach((image) => {
    image.addEventListener('error', () => {
      image.classList.add('image-unavailable');
      image.alt = image.alt ? `${image.alt} (image unavailable)` : 'Image unavailable';
    }, { once: true });
  });

  const initLeadership = (): void => {
    const root = selectOne<HTMLElement>('[data-leadership-page]');
    if (!root) return;
    const dataEl = selectOne<HTMLScriptElement>('#leadership-profile-data');
    const modal = selectOne<HTMLElement>('[data-leader-modal]');
    if (!dataEl || !modal) return;
    let profiles: Record<string, any> = {};
    try { profiles = JSON.parse(dataEl.textContent || '{}'); } catch { profiles = {}; }

    const dialog = selectOne<HTMLElement>('.leader-modal-dialog', modal);
    const nameEl = selectOne<HTMLElement>('[data-leader-modal-name]', modal);
    const roleEl = selectOne<HTMLElement>('[data-leader-modal-role]', modal);
    const groupEl = selectOne<HTMLElement>('[data-leader-modal-group]', modal);
    const bioEl = selectOne<HTMLElement>('[data-leader-modal-bio]', modal);
    const verificationEl = selectOne<HTMLElement>('[data-leader-modal-verification]', modal);
    const sourceEl = selectOne<HTMLElement>('[data-leader-modal-source]', modal);
    const portraitNoteEl = selectOne<HTMLElement>('[data-leader-modal-portrait-note]', modal);
    const mediaEl = selectOne<HTMLElement>('[data-leader-modal-media]', modal);
    const closeButtons = selectAll<HTMLElement>('[data-leader-modal-close]', modal);
    let lastFocus: HTMLElement | null = null;

    const closeModal = (): void => {
      modal.hidden = true;
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('modal-open');
      if (lastFocus) lastFocus.focus();
    };

    const openModal = (id: string): void => {
      const profile = profiles[id];
      if (!profile) return;
      lastFocus = document.activeElement as HTMLElement;
      if (nameEl) nameEl.textContent = profile.name || '';
      if (roleEl) roleEl.textContent = profile.role || '';
      if (groupEl) groupEl.textContent = profile.group || '';
      if (bioEl) bioEl.textContent = profile.bio || '';
      if (verificationEl) {
        verificationEl.textContent = profile.verification || '';
        (verificationEl.closest('[data-leader-meta-verification]') as HTMLElement | null)?.toggleAttribute('hidden', !profile.verification);
      }
      if (sourceEl) {
        sourceEl.textContent = profile.source || '';
        (sourceEl.closest('[data-leader-meta-source]') as HTMLElement | null)?.toggleAttribute('hidden', !profile.source);
      }
      if (portraitNoteEl) {
        const note = profile.portraitNote || '';
        portraitNoteEl.textContent = note;
        (portraitNoteEl.closest('div') as HTMLElement | null)?.toggleAttribute('hidden', note === '');
      }
      if (mediaEl) {
        mediaEl.innerHTML = profile.portrait
          ? `<img src="${profile.portrait}" alt="${profile.name} portrait" width="640" height="800">`
          : `<div class="leader-avatar-fallback leader-avatar-fallback-large" aria-hidden="true"><span>${(profile.name || 'OCG').split(/\s+/).filter(Boolean).slice(0,2).map((p:string)=>p[0]).join('')}</span></div>`;
      }
      modal.hidden = false;
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      (selectOne<HTMLElement>('.leader-modal-close', modal) || dialog)?.focus();
    };

    selectAll<HTMLElement>('[data-leader-open]').forEach((btn) => {
      btn.addEventListener('click', () => openModal(btn.getAttribute('data-leader-open') || ''));
    });
    selectAll<HTMLElement>('[data-leader-card]').forEach((card) => {
      card.addEventListener('click', (e) => {
        const target = e.target as HTMLElement;
        if (target.closest('button,a,input,select,textarea')) return;
        openModal(card.getAttribute('data-leader-id') || '');
      });
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openModal(card.getAttribute('data-leader-id') || ''); }
      });
      card.setAttribute('tabindex', '0');
    });

    closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));
    document.addEventListener('keydown', (e) => { if (!modal.hidden && e.key === 'Escape') closeModal(); });

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduced) {
      selectAll<HTMLElement>('[data-leader-card]').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
          const r = card.getBoundingClientRect();
          const x = (e.clientX - r.left) / r.width - 0.5;
          const y = (e.clientY - r.top) / r.height - 0.5;
          card.style.setProperty('--tilt-x', `${(-y * 6).toFixed(2)}deg`);
          card.style.setProperty('--tilt-y', `${(x * 8).toFixed(2)}deg`);
        });
        card.addEventListener('mouseleave', () => { card.style.setProperty('--tilt-x', '0deg'); card.style.setProperty('--tilt-y', '0deg'); });
      });
      if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
          entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); } });
        }, { threshold: 0.15 });
        selectAll<HTMLElement>('[data-leader-card], .org-connector-stack, .org-node-connector').forEach((el) => { el.classList.add('reveal-on-scroll'); observer.observe(el); });
      }
    }
  };

  initLeadership();

  const initEcosystem = (): void => {
    const ecosystem = selectOne<HTMLElement>('[data-ocg-ecosystem]');
    if (!ecosystem) return;
    const svg = selectOne<SVGSVGElement>('.ocg-ecosystem-connectors', ecosystem);
    const nodes = selectAll<HTMLElement>('[data-ocg-node]', ecosystem);
    if (!svg || !nodes.length) return;

    const ns = 'http://www.w3.org/2000/svg';
    const center = 500;
    const hubRadius = 164;
    const nodeRadius = 392;
    const count = nodes.length;
    const angleFor = (index: number): number => ((index * (360 / count)) - 90) * (Math.PI / 180);

    svg.innerHTML = '';
    nodes.forEach((node, index) => {
      const key = node.getAttribute('data-ocg-node') || String(index);
      const angle = angleFor(index);
      const x1 = center + Math.cos(angle) * hubRadius;
      const y1 = center + Math.sin(angle) * hubRadius;
      const x2 = center + Math.cos(angle) * nodeRadius;
      const y2 = center + Math.sin(angle) * nodeRadius;
      const cx = center + Math.cos(angle) * ((hubRadius + nodeRadius) / 2);
      const cy = center + Math.sin(angle) * ((hubRadius + nodeRadius) / 2);
      const curve = index % 2 === 0 ? 18 : -18;
      const px = -Math.sin(angle) * curve;
      const py = Math.cos(angle) * curve;
      const d = `M ${x1.toFixed(2)} ${y1.toFixed(2)} Q ${(cx + px).toFixed(2)} ${(cy + py).toFixed(2)} ${x2.toFixed(2)} ${y2.toFixed(2)}`;

      const base = document.createElementNS(ns, 'path');
      base.setAttribute('d', d);
      base.setAttribute('class', 'ocg-ecosystem-connector');
      base.setAttribute('data-connector-for', key);
      svg.appendChild(base);

      const flow = document.createElementNS(ns, 'path');
      flow.setAttribute('d', d);
      flow.setAttribute('class', 'ocg-ecosystem-connector-flow');
      flow.setAttribute('data-connector-for', key);
      flow.style.animationDelay = `${index * -1.2}s`;
      svg.appendChild(flow);
    });

    const setActive = (key: string | null): void => {
      const active = Boolean(key);
      ecosystem.classList.toggle('has-active', active);
      nodes.forEach((node) => {
        const match = active && node.getAttribute('data-ocg-node') === key;
        node.classList.toggle('is-active', match);
      });
      selectAll<SVGPathElement>('[data-connector-for]', svg).forEach((path) => {
        const match = active && path.getAttribute('data-connector-for') === key;
        path.classList.toggle('is-active', match);
      });
    };

    nodes.forEach((node) => {
      const key = node.getAttribute('data-ocg-node');
      const trigger = selectOne<HTMLElement>('[data-ocg-node-trigger]', node);
      if (!key || !trigger) return;
      const activate = (): void => setActive(key);
      const deactivate = (): void => {
        const activeEl = document.activeElement as Element | null;
        if (activeEl && node.contains(activeEl)) return;
        setActive(null);
      };
      trigger.addEventListener('mouseenter', activate);
      trigger.addEventListener('mouseleave', deactivate);
      trigger.addEventListener('focus', activate);
      trigger.addEventListener('blur', () => window.requestAnimationFrame(deactivate));
    });

    ecosystem.addEventListener('mouseleave', () => {
      const activeEl = document.activeElement as Element | null;
      if (activeEl && ecosystem.contains(activeEl)) return;
      setActive(null);
    });
  };

  initEcosystem();

  const initHero = (): void => {
    const hero = selectOne<HTMLElement>('[data-hero]');
    if (!hero) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(pointer:fine)').matches;

    // Always add visible class for entrance animation (CSS handles reduced-motion via media query)
    hero.classList.add('visible');

    // Skip pointer-driven 3D on mobile / touch / reduced-motion
    if (prefersReduced || !finePointer) return;

    let rafId = 0;
    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;

    const applyTransforms = (): void => {
      currentX += (targetX - currentX) * 0.08;
      currentY += (targetY - currentY) * 0.08;
      const rx = (currentY * 0.06).toFixed(3) + 'deg';
      const ry = (-currentX * 0.08).toFixed(3) + 'deg';
      const sx = (-currentX * 18).toFixed(1) + 'px';
      const sy = (-currentY * 18).toFixed(1) + 'px';
      const gx = (currentX * 6).toFixed(1) + 'px';
      const gy = (currentY * 6).toFixed(1) + 'px';
      hero.style.setProperty('--hero-rx', rx);
      hero.style.setProperty('--hero-ry', ry);
      hero.style.setProperty('--shadow-x', sx);
      hero.style.setProperty('--shadow-y', sy);
      hero.style.setProperty('--glow-x', gx);
      hero.style.setProperty('--glow-y', gy);
      const stillMoving = Math.abs(targetX - currentX) > 0.1 || Math.abs(targetY - currentY) > 0.1;
      if (stillMoving) rafId = requestAnimationFrame(applyTransforms);
      else rafId = 0;
    };

    hero.addEventListener('mousemove', (e) => {
      const rect = hero.getBoundingClientRect();
      targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;   // -1 .. 1
      targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;    // -1 .. 1
      if (!rafId) rafId = requestAnimationFrame(applyTransforms);
    }, { passive: true });

    hero.addEventListener('mouseleave', () => {
      targetX = 0;
      targetY = 0;
      if (!rafId) rafId = requestAnimationFrame(applyTransforms);
    }, { passive: true });
  };

  initHero();
});

const sectionLinks = Array.from(document.querySelectorAll<HTMLAnchorElement>('[data-section-link]'));
if (sectionLinks.length && 'IntersectionObserver' in window) {
  const setActiveSection = (id: string): void => {
    sectionLinks.forEach(link => {
      const active = link.dataset.sectionLink === id;
      link.classList.toggle('active', active);
      if (active) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
  };
  const observer = new IntersectionObserver(entries => {
    const visible = entries.filter(entry => entry.isIntersecting).sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
    if (visible?.target.id) setActiveSection(visible.target.id);
  }, { rootMargin: '-25% 0px -60% 0px', threshold: [0, 0.1, 0.5] });
  document.querySelectorAll<HTMLElement>('main section[id]').forEach(section => observer.observe(section));
  sectionLinks.forEach(link => link.addEventListener('click', () => setActiveSection(link.dataset.sectionLink || '')));
}

// Subsidiaries page: active jump link on scroll.
(() => {
  const nav = selectOne<HTMLElement>('[data-subsidiary-nav]');
  const links = selectAll<HTMLAnchorElement>('[data-subsidiary-link]');
  const sections = selectAll<HTMLElement>('[data-subsidiary-section]');
  if (!nav || !links.length || !sections.length) return;

  const setActive = (key: string): void => {
    links.forEach((link) => {
      const active = link.dataset.subsidiaryLink === key;
      link.classList.toggle('is-active', active);
      if (active) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    });
  };

  links.forEach((link) => {
    link.addEventListener('click', () => {
      const key = link.dataset.subsidiaryLink;
      if (key) setActive(key);
    });
  });

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      const visible = entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];
      const key = visible?.target.getAttribute('data-subsidiary-section');
      if (key) setActive(key);
    }, { rootMargin: '-20% 0px -65% 0px', threshold: [0.1, 0.25, 0.5] });
    sections.forEach((section) => observer.observe(section));
  }
})();
