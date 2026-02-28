// ===================================================================
// A Very Handy Man to Know — Main JavaScript (Modern)
// ===================================================================

(function() {
    'use strict';

    // --- Mobile Menu Toggle ---
    var toggle = document.getElementById('nav-toggle');
    var nav = document.getElementById('nav');

    if (toggle && nav) {
        toggle.addEventListener('click', function() {
            toggle.classList.toggle('active');
            nav.classList.toggle('active');
            document.body.style.overflow = nav.classList.contains('active') ? 'hidden' : '';
        });

        nav.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                toggle.classList.remove('active');
                nav.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // --- Sticky Header ---
    var header = document.getElementById('header');
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 80) {
                header.classList.add('header--scrolled');
            } else {
                header.classList.remove('header--scrolled');
            }
        }, { passive: true });
    }

    // --- Smooth Scroll ---
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                var headerHeight = header ? header.offsetHeight : 0;
                var pos = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                window.scrollTo({ top: pos, behavior: 'smooth' });
            }
        });
    });

    // --- Intersection Observer for Scroll Animations ---
    var animatedElements = document.querySelectorAll('.fade-up, .fade-in, .stagger-children');

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -60px 0px'
        });

        animatedElements.forEach(function(el) {
            observer.observe(el);
        });
    } else {
        // Fallback: just show everything
        animatedElements.forEach(function(el) {
            el.classList.add('visible');
        });
    }

    // --- Counter Animation for Hero Stats ---
    var stats = document.querySelectorAll('.hero__stat-number');
    var statsAnimated = false;

    function animateCounters() {
        if (statsAnimated) return;
        statsAnimated = true;

        stats.forEach(function(stat) {
            var text = stat.textContent.trim();
            var suffix = text.replace(/[\d.]/g, '');
            var num = parseFloat(text);

            if (isNaN(num)) return;

            var start = 0;
            var duration = 1500;
            var startTime = null;
            var isFloat = text.indexOf('.') !== -1;

            stat.textContent = '0' + suffix;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                var progress = Math.min((timestamp - startTime) / duration, 1);
                // Ease out cubic
                var eased = 1 - Math.pow(1 - progress, 3);
                var current = eased * num;

                if (isFloat) {
                    stat.textContent = current.toFixed(1) + suffix;
                } else {
                    stat.textContent = Math.floor(current) + suffix;
                }

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    stat.textContent = text;
                }
            }

            requestAnimationFrame(step);
        });
    }

    // Trigger counter animation when hero comes into view
    if (stats.length > 0 && 'IntersectionObserver' in window) {
        var heroObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    setTimeout(animateCounters, 400);
                    heroObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        var heroSection = document.getElementById('hero');
        if (heroSection) heroObserver.observe(heroSection);
    }

})();
