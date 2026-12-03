document.addEventListener('DOMContentLoaded', () => {
  // Header & Back-To-Top Scroll State
  const header = document.getElementById('header');
  const backToTop = document.getElementById('backToTop');
  const heroBgImg = document.getElementById('heroBgImg');

  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (header) {
      if (currentScroll > 50) {
        header.classList.add('shadow-2xl');
      } else {
        header.classList.remove('shadow-2xl');
      }
    }

    if (backToTop) {
      if (currentScroll > 500) {
        backToTop.classList.remove('opacity-0', 'invisible');
        backToTop.classList.add('opacity-100', 'visible');
      } else {
        backToTop.classList.add('opacity-0', 'invisible');
        backToTop.classList.remove('opacity-100', 'visible');
      }
    }

    if (heroBgImg && currentScroll < window.innerHeight) {
      heroBgImg.style.transform = `translateY(${currentScroll * 0.22}px) scale(1.05)`;
    }
  }, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Mobile Menu Drawer Toggle
  const menuToggle = document.getElementById('menuToggle');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileLinks = document.querySelectorAll('.mobile-link');

  function closeMobileMenu() {
    if (!mobileMenu || !menuToggle) return;
    mobileMenu.classList.remove('open');
    document.body.style.overflow = '';
    const icon = menuToggle.querySelector('i');
    if (icon) {
      icon.classList.remove('fa-times');
      icon.classList.add('fa-bars');
    }
  }

  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.toggle('open');
      document.body.style.overflow = isOpen ? 'hidden' : '';
      const icon = menuToggle.querySelector('i');
      if (icon) {
        if (isOpen) {
          icon.classList.remove('fa-bars');
          icon.classList.add('fa-times');
        } else {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }
    });

    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        closeMobileMenu();
      });
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 1024 && mobileMenu.classList.contains('open')) {
        closeMobileMenu();
      }
    });
  }

  // Scroll Reveal IntersectionObserver + Proactive Viewport Check
  const revealElements = Array.from(document.querySelectorAll('.reveal'));

  function revealInViewport(scope = document) {
    const viewHeight = window.innerHeight || document.documentElement.clientHeight;
    scope.querySelectorAll('.reveal:not(.active)').forEach(el => {
      // Skip hidden display:none containers (e.g., inactive tabs)
      if (el.offsetParent === null) return;
      const rect = el.getBoundingClientRect();
      if (rect.top <= viewHeight + 120 && rect.bottom >= -120) {
        el.classList.add('active');
      }
    });
  }

  if (revealElements.length > 0) {
    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('active');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.01, rootMargin: '120px 0px 120px 0px' });

      revealElements.forEach(el => revealObserver.observe(el));
    } else {
      revealElements.forEach(el => el.classList.add('active'));
    }

    revealInViewport();
    window.addEventListener('scroll', () => revealInViewport(), { passive: true });
  }

  // Package & Equipment Tabs + Hash Synchronization
  const tabBtns = document.querySelectorAll('.tab-btn');
  const tabContents = document.querySelectorAll('.tab-content');

  function activateTab(targetTab, updateHash = false) {
    if (!targetTab || tabBtns.length === 0) return false;
    const targetBtn = document.querySelector(`.tab-btn[data-tab="${targetTab}"]`);
    const targetContent = document.getElementById(targetTab);
    if (!targetBtn || !targetContent) return false;

    tabBtns.forEach(b => b.classList.remove('active'));
    tabContents.forEach(c => c.classList.remove('active'));

    targetBtn.classList.add('active');
    targetContent.classList.add('active');

    // Immediately reveal all cards inside newly activated tab so none stay opacity: 0
    targetContent.querySelectorAll('.reveal').forEach(el => {
      el.classList.add('active');
    });

    if (updateHash && window.history && window.history.replaceState) {
      window.history.replaceState(null, '', `#${targetTab}`);
    }

    return true;
  }

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      activateTab(btn.dataset.tab, true);
    });
  });

  function syncTabFromHash() {
    if (!window.location.hash) return;
    const hashTab = window.location.hash.replace('#', '');
    if (hashTab) {
      activateTab(hashTab, false);
    }
  }

  syncTabFromHash();
  window.addEventListener('hashchange', syncTabFromHash);

  document.querySelectorAll('.package-dropdown-link').forEach(link => {
    link.addEventListener('click', (e) => {
      const tabName = link.dataset.navTab;
      const packagesSection = document.getElementById('packages');
      if (packagesSection && tabName) {
        e.preventDefault();
        activateTab(tabName, true);
        closeMobileMenu();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  });

  // Client Search & Category Filter
  const clientSearch = document.getElementById('clientSearch');
  const clientFilterBtns = document.querySelectorAll('.client-filter-btn');
  const clientItems = document.querySelectorAll('.client-item');
  const noClientMsg = document.getElementById('noClientMsg');
  let activeClientCat = 'all';

  function filterClients() {
    const query = clientSearch ? clientSearch.value.toLowerCase().trim() : '';
    let visibleCount = 0;

    clientItems.forEach(item => {
      const text = item.textContent.toLowerCase();
      const cat = item.dataset.category;
      const matchesCat = activeClientCat === 'all' || cat === activeClientCat;
      const matchesQuery = text.includes(query);

      if (matchesCat && matchesQuery) {
        item.style.display = 'flex';
        visibleCount++;
      } else {
        item.style.display = 'none';
      }
    });

    if (noClientMsg) {
      noClientMsg.classList.toggle('hidden', visibleCount > 0);
    }

    // Ensure elements below the grid (like CTA banner) reveal immediately after height shrinks
    revealInViewport();
  }

  if (clientSearch) {
    clientSearch.addEventListener('input', filterClients);
  }

  clientFilterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      clientFilterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeClientCat = btn.dataset.cat;
      filterClients();
    });
  });

  // Home Photo Slideshow Controller
  let pauseHomeSliderForModal = null;
  let resumeHomeSliderForModal = null;

  const homeSlider = document.getElementById('homePhotoSlider');
  if (homeSlider) {
    const slides = Array.from(homeSlider.querySelectorAll('.home-slide'));
    const prevBtn = document.getElementById('homeSlidePrev');
    const nextBtn = document.getElementById('homeSlideNext');
    const dotsWrap = document.getElementById('homeSlideDots');
    const counterEl = document.getElementById('homeSlideCounter');
    const captionEl = document.getElementById('homeSlideCaption');
    const togglePlayBtn = document.getElementById('homeSlideTogglePlay');

    let slideIdx = 0;
    let isAutoPlaying = true;
    let slideTimer = null;

    const dots = slides.map((_, idx) => {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'home-slide-dot' + (idx === 0 ? ' active' : '');
      dot.setAttribute('aria-label', `Tampilkan foto ${idx + 1}`);
      dot.addEventListener('click', () => {
        showSlide(idx);
        restartTimer();
      });
      if (dotsWrap) dotsWrap.appendChild(dot);
      return dot;
    });

    function showSlide(nextIdx) {
      if (slides.length === 0) return;
      slideIdx = (nextIdx + slides.length) % slides.length;
      slides.forEach((img, i) => img.classList.toggle('active', i === slideIdx));
      dots.forEach((d, i) => d.classList.toggle('active', i === slideIdx));
      if (counterEl) {
        counterEl.textContent = `${String(slideIdx + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
      }
      if (captionEl) {
        captionEl.textContent = slides[slideIdx].dataset.caption || '';
      }
    }

    function stopTimer() {
      if (slideTimer) {
        clearInterval(slideTimer);
        slideTimer = null;
      }
    }

    function restartTimer() {
      stopTimer();
      if (isAutoPlaying && slides.length > 1) {
        slideTimer = setInterval(() => showSlide(slideIdx + 1), 4000);
      }
    }

    pauseHomeSliderForModal = stopTimer;
    resumeHomeSliderForModal = restartTimer;

    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        showSlide(slideIdx - 1);
        restartTimer();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        showSlide(slideIdx + 1);
        restartTimer();
      });
    }
    if (togglePlayBtn) {
      togglePlayBtn.addEventListener('click', () => {
        isAutoPlaying = !isAutoPlaying;
        const icon = togglePlayBtn.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-pause', isAutoPlaying);
          icon.classList.toggle('fa-play', !isAutoPlaying);
        }
        restartTimer();
      });
    }

    // Touch swipe support on mobile
    let touchStartX = 0;
    homeSlider.addEventListener('touchstart', (e) => {
      if (e.changedTouches && e.changedTouches.length > 0) {
        touchStartX = e.changedTouches[0].screenX;
      }
    }, { passive: true });

    homeSlider.addEventListener('touchend', (e) => {
      if (e.changedTouches && e.changedTouches.length > 0) {
        const deltaX = e.changedTouches[0].screenX - touchStartX;
        if (Math.abs(deltaX) > 45) {
          showSlide(deltaX < 0 ? slideIdx + 1 : slideIdx - 1);
          restartTimer();
        }
      }
    }, { passive: true });

    homeSlider.addEventListener('mouseenter', stopTimer);
    homeSlider.addEventListener('mouseleave', restartTimer);

    showSlide(0);
    restartTimer();
  }

  // Gallery Lightbox Modal with Prev/Next Controls
  const lightboxModal = document.getElementById('lightboxModal');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const lightboxCounter = document.getElementById('lightboxCounter');
  const closeLightbox = document.getElementById('closeLightbox');
  const prevLightbox = document.getElementById('prevLightbox');
  const nextLightbox = document.getElementById('nextLightbox');
  const galleryTriggers = Array.from(document.querySelectorAll('.gallery-trigger'));
  const emptyPixel = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
  let currentGalleryIdx = 0;

  function openLightboxAt(index) {
    if (galleryTriggers.length === 0 || !lightboxModal) return;
    currentGalleryIdx = (index + galleryTriggers.length) % galleryTriggers.length;
    const item = galleryTriggers[currentGalleryIdx];
    lightboxImg.src = item.dataset.img;
    lightboxCaption.textContent = item.dataset.caption || '';
    lightboxCounter.textContent = `${String(currentGalleryIdx + 1).padStart(2, '0')} / ${String(galleryTriggers.length).padStart(2, '0')}`;
    lightboxModal.classList.remove('hidden');
    lightboxModal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    if (typeof pauseHomeSliderForModal === 'function') pauseHomeSliderForModal();
  }

  galleryTriggers.forEach((trigger, idx) => {
    trigger.addEventListener('click', () => openLightboxAt(idx));
  });

  function hideLightbox() {
    if (!lightboxModal) return;
    lightboxModal.classList.add('hidden');
    lightboxModal.classList.remove('flex');
    lightboxImg.src = emptyPixel;
    document.body.style.overflow = '';
    if (typeof resumeHomeSliderForModal === 'function') resumeHomeSliderForModal();
  }

  if (prevLightbox) prevLightbox.addEventListener('click', () => openLightboxAt(currentGalleryIdx - 1));
  if (nextLightbox) nextLightbox.addEventListener('click', () => openLightboxAt(currentGalleryIdx + 1));
  if (closeLightbox) closeLightbox.addEventListener('click', hideLightbox);
  if (lightboxModal) {
    lightboxModal.addEventListener('click', (e) => {
      if (e.target === lightboxModal) hideLightbox();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mobileMenu && mobileMenu.classList.contains('open')) {
      closeMobileMenu();
      return;
    }
    if (!lightboxModal || lightboxModal.classList.contains('hidden')) return;
    if (e.key === 'Escape') hideLightbox();
    if (e.key === 'ArrowLeft') openLightboxAt(currentGalleryIdx - 1);
    if (e.key === 'ArrowRight') openLightboxAt(currentGalleryIdx + 1);
  });

  // Quick Copy Contact Info (Modern Clipboard API + Fallback)
  document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      const textToCopy = btn.dataset.copy || '';
      let copied = false;

      if (navigator.clipboard && window.isSecureContext) {
        try {
          await navigator.clipboard.writeText(textToCopy);
          copied = true;
        } catch (_) {
          copied = false;
        }
      }

      if (!copied) {
        const tempInput = document.createElement('input');
        tempInput.value = textToCopy;
        tempInput.style.position = 'fixed';
        tempInput.style.opacity = '0';
        document.body.appendChild(tempInput);
        tempInput.select();
        try {
          document.execCommand('copy');
        } catch (_) {}
        document.body.removeChild(tempInput);
      }

      const original = btn.dataset.originalText || btn.textContent;
      btn.dataset.originalText = original;
      btn.textContent = 'Tersalin!';
      btn.classList.add('text-scarlet', 'border-scarlet');
      setTimeout(() => {
        btn.textContent = original;
        btn.classList.remove('text-scarlet', 'border-scarlet');
      }, 1800);
    });
  });

  // Contact Form Submission Feedback (falls through to PHP POST when data-php-submit="true")
  const contactForm = document.getElementById('contactForm');
  if (contactForm && !contactForm.hasAttribute('data-php-submit')) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const btn = this.querySelector('button[type="submit"]');
      const originalHTML = btn.innerHTML;
      btn.innerHTML = '<i class="fas fa-check mr-2"></i>Pesan Terkirim!';
      btn.style.background = '#09090B';

      setTimeout(() => {
        btn.innerHTML = originalHTML;
        btn.style.background = '';
        this.reset();
      }, 3000);
    });
  }
});
