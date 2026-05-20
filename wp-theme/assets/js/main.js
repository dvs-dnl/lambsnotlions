/**
 * Lambs Not Lions — main.js
 * Vanilla JS only. No jQuery. No build step required.
 * Three jobs: mobile menu, sticky header, smooth scroll.
 */

(function () {
  'use strict';

  /* =========================================================================
     MOBILE MENU
     Toggle the drawer, manage ARIA, trap focus when open.
     ========================================================================= */

  const navToggle = document.getElementById('nav-toggle');
  const mobileNav = document.getElementById('mobile-nav');
  const siteHeader = document.getElementById('site-header');

  if (navToggle && mobileNav) {

    // Toggle open/close
    navToggle.addEventListener('click', function () {
      const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
      setMenuState(!isOpen);
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
        setMenuState(false);
        navToggle.focus();
      }
    });

    // Close when a mobile nav link is clicked
    mobileNav.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        setMenuState(false);
      }
    });

    // Close when clicking outside the nav area
    document.addEventListener('click', function (e) {
      if (
        navToggle.getAttribute('aria-expanded') === 'true' &&
        !siteHeader.contains(e.target)
      ) {
        setMenuState(false);
      }
    });

    function setMenuState(open) {
      navToggle.setAttribute('aria-expanded', String(open));
      mobileNav.setAttribute('aria-hidden', String(!open));

      if (open) {
        mobileNav.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        // Move focus to first focusable element in the drawer
        var firstLink = mobileNav.querySelector('a, button');
        if (firstLink) firstLink.focus();
      } else {
        mobileNav.classList.remove('is-open');
        document.body.style.overflow = '';
      }
    }

    // Focus trap inside mobile nav when open
    mobileNav.addEventListener('keydown', function (e) {
      if (navToggle.getAttribute('aria-expanded') !== 'true') return;
      if (e.key !== 'Tab') return;

      var focusable = Array.from(
        mobileNav.querySelectorAll('a[href], button:not([disabled]), input, [tabindex]:not([tabindex="-1"])')
      ).filter(function (el) {
        return !el.closest('[hidden]') && el.offsetParent !== null;
      });

      if (!focusable.length) return;

      var first = focusable[0];
      var last  = focusable[focusable.length - 1];

      if (e.shiftKey) {
        if (document.activeElement === first) {
          e.preventDefault();
          last.focus();
        }
      } else {
        if (document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  }


  /* =========================================================================
     STICKY HEADER — add shadow + background blur after scrolling 20px
     ========================================================================= */

  if (siteHeader) {
    var scrollThreshold = 20;
    var ticking = false;

    function updateHeader() {
      if (window.scrollY > scrollThreshold) {
        siteHeader.classList.add('is-scrolled');
      } else {
        siteHeader.classList.remove('is-scrolled');
      }
      ticking = false;
    }

    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(updateHeader);
        ticking = true;
      }
    }, { passive: true });

    // Run once on load in case page is already scrolled
    updateHeader();
  }


  /* =========================================================================
     SMOOTH SCROLL — for same-page anchor links
     Only applies to links that start with '#' and point to an element on the page.
     Respects prefers-reduced-motion.
     ========================================================================= */

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!prefersReducedMotion) {
    document.addEventListener('click', function (e) {
      var target = e.target.closest('a[href^="#"]');
      if (!target) return;

      var href = target.getAttribute('href');
      if (href === '#') return;

      var el = document.querySelector(href);
      if (!el) return;

      e.preventDefault();

      var headerHeight = siteHeader ? siteHeader.offsetHeight : 0;
      var top = el.getBoundingClientRect().top + window.scrollY - headerHeight - 16;

      window.scrollTo({
        top:      top,
        behavior: 'smooth',
      });

      // After scrolling, move focus to the target for accessibility
      el.setAttribute('tabindex', '-1');
      el.focus({ preventScroll: true });
    });
  }


  /* =========================================================================
     MARK ACTIVE NAV LINK based on current path
     Falls back to WordPress's aria-current if already set.
     ========================================================================= */

  (function markActiveNav() {
    var currentPath = window.location.pathname;
    var navLinks = document.querySelectorAll('.primary-nav__link, .mobile-nav__link');

    navLinks.forEach(function (link) {
      // Skip if WP already marked it
      if (link.getAttribute('aria-current') === 'page') return;

      var linkPath = link.pathname;
      if (linkPath && linkPath !== '/' && currentPath.startsWith(linkPath)) {
        link.setAttribute('aria-current', 'page');
      }
    });
  }());


  /* =========================================================================
     LAZY IMAGE OBSERVER
     IntersectionObserver for images with data-src (progressive enhancement).
     WordPress typically handles srcset natively, but this catches any custom
     lazy images editors drop in.
     ========================================================================= */

  if ('IntersectionObserver' in window) {
    var lazyImages = document.querySelectorAll('img[data-src]');

    if (lazyImages.length) {
      var imageObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var img = entry.target;
            img.src = img.dataset.src;
            if (img.dataset.srcset) img.srcset = img.dataset.srcset;
            img.removeAttribute('data-src');
            img.removeAttribute('data-srcset');
            imageObserver.unobserve(img);
          }
        });
      }, { rootMargin: '200px 0px' });

      lazyImages.forEach(function (img) {
        imageObserver.observe(img);
      });
    }
  }


  /* =========================================================================
     PULL QUOTE ENHANCEMENT
     Wraps any <blockquote> inside .article-content in the pull-quote structure
     if it isn't already, so editors just use the block editor's Quote block.
     ========================================================================= */

  var articleContent = document.querySelector('.article-content');
  if (articleContent) {
    var blockquotes = articleContent.querySelectorAll('blockquote:not(.pull-quote)');
    blockquotes.forEach(function (bq) {
      bq.classList.add('pull-quote');
      var p = bq.querySelector('p');
      if (p && !p.classList.contains('pull-quote__text')) {
        p.classList.add('pull-quote__text');
      }
      var cite = bq.querySelector('cite');
      if (cite && !cite.classList.contains('pull-quote__attribution')) {
        cite.classList.add('pull-quote__attribution');
      }
    });
  }

}());
