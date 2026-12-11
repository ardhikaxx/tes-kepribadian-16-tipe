/* ==========================================================================
   TipeKamu × Lusion Studio Motion Engine
   (Preloader, Three.js 3D Sculptures, Lenis Smooth Scroll, Scrubbed Manifesto,
    Sticky 3D Card Stack, Pinned Horizontal Scroll + Velocity Skew, Dual Cursor)
   ========================================================================== */
(function () {
    function initTipeKamuLusionStudio() {
        if (typeof window.gsap === 'undefined') {
            return;
        }

        const gsap = window.gsap;
        const hasScrollTrigger = typeof window.ScrollTrigger !== 'undefined';
        if (hasScrollTrigger) {
            gsap.registerPlugin(window.ScrollTrigger);
        }

        const isFinePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
        const path = window.location.pathname || '/';
        let currentScrollVelocity = 0;
        const heroDelayOffset = 0;

        /* ==================================================================
           1. LENIS INERTIAL SMOOTH SCROLL SYNCED WITH GSAP TICKER
           ================================================================== */
        let lenis = null;
        if (typeof window.Lenis !== 'undefined' && !document.querySelector('.admin-shell')) {
            lenis = new window.Lenis({
                duration: 1.2,
                easing: function (t) {
                    return Math.min(1, 1.001 - Math.pow(2, -10 * t));
                },
                orientation: 'vertical',
                gestureOrientation: 'vertical',
                smoothWheel: true,
                wheelMultiplier: 0.95,
                touchMultiplier: 1.5
            });

            lenis.on('scroll', function (e) {
                currentScrollVelocity = e.velocity || 0;
                if (hasScrollTrigger) {
                    window.ScrollTrigger.update();
                }
            });

            gsap.ticker.add(function (time) {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        }

        /* ==================================================================
           2. SCULPTURAL 5-COLOR WAVE PAGE TRANSITION + CENTER CREST
           ================================================================== */
        const curtain = document.querySelector('[data-page-curtain]');
        if (curtain) {
            const bars = curtain.querySelectorAll('.tk-curtain-bar');
            const crest = curtain.querySelector('[data-curtain-crest]');
            const isEntering = document.documentElement.classList.contains('tk-is-entering');

            if (isEntering && bars.length > 0) {
                sessionStorage.removeItem('tk_page_transition');
                const enterTl = gsap.timeline({
                    onComplete: function () {
                        document.documentElement.classList.remove('tk-is-entering');
                    }
                });

                if (crest) {
                    enterTl.to(crest, {
                        scale: 0.55,
                        rotation: 12,
                        opacity: 0,
                        duration: 0.28,
                        ease: 'power3.in'
                    }, 0.04);
                }

                enterTl.fromTo(
                    bars,
                    { yPercent: 0 },
                    {
                        yPercent: -104,
                        duration: 0.58,
                        stagger: 0.045,
                        ease: 'power4.inOut'
                    },
                    0.12
                );
            }

            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    sessionStorage.removeItem('tk_page_transition');
                    document.documentElement.classList.remove('tk-is-entering');
                    gsap.set(bars, { yPercent: -104 });
                    if (crest) gsap.set(crest, { opacity: 0, scale: 0.55 });
                }
            });

            document.addEventListener('click', function (e) {
                const link = e.target.closest('a[href]');
                if (!link) return;
                const href = link.getAttribute('href') || '';
                if (
                    e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ||
                    link.target === '_blank' ||
                    link.hasAttribute('download') ||
                    href.startsWith('#') ||
                    href.startsWith('mailto:') ||
                    href.startsWith('tel:') ||
                    href.indexOf('/pdf') !== -1
                ) {
                    return;
                }

                let targetUrl;
                try {
                    targetUrl = new URL(link.href, window.location.origin);
                } catch (err) {
                    return;
                }
                if (targetUrl.origin !== window.location.origin || targetUrl.href === window.location.href) {
                    return;
                }

                e.preventDefault();
                sessionStorage.setItem('tk_page_transition', '1');

                const exitTl = gsap.timeline({
                    onComplete: function () {
                        window.location.href = targetUrl.href;
                    }
                });

                exitTl.fromTo(
                    bars,
                    { yPercent: 104 },
                    {
                        yPercent: 0,
                        duration: 0.44,
                        stagger: 0.042,
                        ease: 'power4.inOut'
                    },
                    0
                );

                if (crest) {
                    exitTl.fromTo(
                        crest,
                        { scale: 0.5, rotation: -14, opacity: 0 },
                        {
                            scale: 1,
                            rotation: 0,
                            opacity: 1,
                            duration: 0.34,
                            ease: 'back.out(1.7)'
                        },
                        0.18
                    );
                }
            });
        }

        /* ==================================================================
           3. REFINED DUAL-LAYER LUSION CURSOR (Dot + Hollow Ring, Off on Logo)
           ================================================================== */
        const cursorDot = document.querySelector('[data-cursor-dot]');
        const cursorRing = document.querySelector('[data-cursor-ring]');
        if (cursorDot && cursorRing && isFinePointer) {
            const dotX = gsap.quickTo(cursorDot, 'x', { duration: 0.12, ease: 'power3.out' });
            const dotY = gsap.quickTo(cursorDot, 'y', { duration: 0.12, ease: 'power3.out' });
            const ringX = gsap.quickTo(cursorRing, 'x', { duration: 0.34, ease: 'power3.out' });
            const ringY = gsap.quickTo(cursorRing, 'y', { duration: 0.34, ease: 'power3.out' });
            let visible = false;

            window.addEventListener('pointermove', function (e) {
                if (!visible) {
                    visible = true;
                    gsap.to([cursorDot, cursorRing], { opacity: 1, duration: 0.22 });
                }
                dotX(e.clientX);
                dotY(e.clientY);
                ringX(e.clientX);
                ringY(e.clientY);
            });

            document.addEventListener('pointerleave', function () {
                visible = false;
                gsap.to([cursorDot, cursorRing], { opacity: 0, duration: 0.2 });
            });

            // Hide cursor cleanly over logo so logo remains 100% pure
            document.querySelectorAll('.brand-mark, .tk-hero-logo-img').forEach(function (el) {
                el.addEventListener('pointerenter', function () {
                    gsap.to([cursorDot, cursorRing], { opacity: 0, duration: 0.18, overwrite: 'auto' });
                });
                el.addEventListener('pointerleave', function () {
                    if (visible) {
                        gsap.to([cursorDot, cursorRing], { opacity: 1, duration: 0.18, overwrite: 'auto' });
                    }
                });
            });

            // Expand ring smoothly on interactive cards & buttons
            document.querySelectorAll('a:not(.brand-mark), button, .paper-card-hover, .tk-hpanel-type-card, .tk-float-pill').forEach(function (el) {
                el.addEventListener('pointerenter', function () {
                    gsap.to(cursorRing, { scale: 1.75, borderColor: '#FF7A59', duration: 0.24, ease: 'power2.out', overwrite: 'auto' });
                    gsap.to(cursorDot, { scale: 0.5, duration: 0.2, overwrite: 'auto' });
                });
                el.addEventListener('pointerleave', function () {
                    gsap.to(cursorRing, { scale: 1, borderColor: '#6C4CF1', duration: 0.24, ease: 'power2.out', overwrite: 'auto' });
                    gsap.to(cursorDot, { scale: 1, duration: 0.2, overwrite: 'auto' });
                });
            });
        }

        /* ==================================================================
           4. REAL 3D INTERACTIVE WEBGL HERO SCULPTURE SCENE (Three.js Matte Clay)
           ================================================================== */
        const heroCanvas = document.getElementById('tkHeroPhysicsCanvas');
        if (heroCanvas && typeof window.THREE !== 'undefined') {
            initThreeJsHeroSculptures(heroCanvas);
        }

        function initThreeJsHeroSculptures(canvas) {
            const THREE = window.THREE;
            let renderer;
            try {
                renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
            } catch (e) {
                return;
            }

            const parent = canvas.parentElement;
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
            camera.position.set(0, 0, 14);

            // Soft Studio Lighting (Matte Clay Feel — No harsh glare)
            const hemiLight = new THREE.HemisphereLight(0xffffff, 0xede8fe, 1.35);
            scene.add(hemiLight);

            const dirLight = new THREE.DirectionalLight(0xffffff, 1.15);
            dirLight.position.set(6, 8, 10);
            scene.add(dirLight);

            const rimLight = new THREE.DirectionalLight(0xffc93c, 0.45);
            rimLight.position.set(-7, -5, 6);
            scene.add(rimLight);

            // Solid TipeKamu Brand Matte Clay Materials
            const palette = [0x6C4CF1, 0xFF7A59, 0xFFC93C, 0x2EC4B6, 0xFF6FAE];
            const materials = palette.map(function (hex) {
                return new THREE.MeshStandardMaterial({
                    color: hex,
                    roughness: 0.55,
                    metalness: 0.05
                });
            });

            // Sculptural Geometries responsive to BOTH Desktop & Portrait Mobile!
            const isMobileViewport = function () {
                return window.innerWidth < 768;
            };

            const configs = [
                { geo: new THREE.TorusGeometry(0.85, 0.3, 20, 48), desktop: [-6.8, 2.7, -1.2], mobile: [-2.6, 5.4, -3.2], mat: 2, speed: 0.006 },
                { geo: new THREE.CapsuleGeometry(0.42, 0.9, 10, 20), desktop: [6.7, 2.5, -1.0], mobile: [2.6, 5.2, -3.0], mat: 1, speed: 0.008 },
                { geo: new THREE.IcosahedronGeometry(0.72, 0), desktop: [-7.4, -0.4, -2.0], mobile: [-3.0, 0.2, -3.4], mat: 3, speed: 0.005 },
                { geo: new THREE.TorusKnotGeometry(0.55, 0.18, 64, 12), desktop: [7.3, -0.3, -1.8], mobile: [3.0, 0.1, -3.2], mat: 4, speed: 0.007 },
                { geo: new THREE.SphereGeometry(0.62, 28, 28), desktop: [-5.6, -2.8, -1.5], mobile: [-2.5, -3.3, -2.6], mat: 2, speed: 0.004 },
                { geo: new THREE.TorusGeometry(0.68, 0.24, 18, 40), desktop: [5.9, -2.7, -1.4], mobile: [2.5, -3.2, -2.6], mat: 3, speed: 0.006 },
                { geo: new THREE.CapsuleGeometry(0.32, 0.72, 8, 16), desktop: [-4.6, 3.6, -2.8], mobile: [-2.9, -1.5, -3.5], mat: 4, speed: 0.007 },
                { geo: new THREE.SphereGeometry(0.45, 24, 24), desktop: [4.7, 3.5, -2.6], mobile: [2.9, -1.4, -3.5], mat: 1, speed: 0.005 }
            ];

            const meshes = configs.map(function (cfg, idx) {
                const mesh = new THREE.Mesh(cfg.geo, materials[cfg.mat]);
                const p = isMobileViewport() ? cfg.mobile : cfg.desktop;
                mesh.position.set(p[0], p[1], p[2]);
                mesh.rotation.set(idx * 0.7, idx * 1.1, idx * 0.4);
                mesh.userData = {
                    desktop: cfg.desktop,
                    mobile: cfg.mobile,
                    baseX: p[0],
                    baseY: p[1],
                    baseZ: p[2],
                    speed: cfg.speed,
                    phase: idx * 0.9
                };
                scene.add(mesh);
                return mesh;
            });

            function resize() {
                const rect = parent.getBoundingClientRect();
                const w = Math.max(1, rect.width);
                const h = Math.max(1, rect.height);
                renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
                renderer.setSize(w, h, false);
                camera.aspect = w / h;
                camera.fov = w < 768 ? 50 : 42;
                camera.updateProjectionMatrix();

                const mobile = isMobileViewport();
                const baseScale = mobile ? 0.68 : 1;
                meshes.forEach(function (m) {
                    const p = mobile ? m.userData.mobile : m.userData.desktop;
                    m.userData.baseX = p[0];
                    m.userData.baseY = p[1];
                    m.userData.baseZ = p[2];
                    m.scale.set(baseScale, baseScale, baseScale);
                });
            }

            resize();
            window.addEventListener('resize', resize);

            const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
            window.addEventListener('pointermove', function (e) {
                mouse.tx = (e.clientX / window.innerWidth - 0.5) * 2;
                mouse.ty = -(e.clientY / window.innerHeight - 0.5) * 2;
            });

            // Entrance pop-in of 3D sculptures (Desktop & Mobile!)
            const targetScale = isMobileViewport() ? 0.68 : 1;
            meshes.forEach(function (mesh, i) {
                mesh.scale.set(0.01, 0.01, 0.01);
                gsap.to(mesh.scale, {
                    x: targetScale,
                    y: targetScale,
                    z: targetScale,
                    duration: 1.0,
                    delay: heroDelayOffset + 0.25 + i * 0.07,
                    ease: 'back.out(1.6)'
                });
            });

            let elapsed = 0;
            gsap.ticker.add(function (time, deltaTime) {
                const dt = Math.min(deltaTime || 16, 40) / 1000;
                elapsed += dt;

                // Smooth mouse camera parallax
                mouse.x += (mouse.tx - mouse.x) * 0.06;
                mouse.y += (mouse.ty - mouse.y) * 0.06;
                camera.position.x = mouse.x * 0.95;
                camera.position.y = mouse.y * 0.65;
                camera.lookAt(0, 0, 0);

                const velBoost = Math.max(-3.5, Math.min(3.5, currentScrollVelocity * 0.04));

                for (let i = 0; i < meshes.length; i++) {
                    const m = meshes[i];
                    const u = m.userData;
                    m.rotation.x += u.speed + Math.abs(velBoost) * 0.012;
                    m.rotation.y += u.speed * 1.3 + Math.abs(velBoost) * 0.015;
                    m.position.y = u.baseY + Math.sin(elapsed * 1.15 + u.phase) * 0.35 - velBoost * 0.18;
                    m.position.x = u.baseX + Math.cos(elapsed * 0.8 + u.phase) * 0.2;
                }

                renderer.render(scene, camera);
            });
        }

        /* ==================================================================
           5. TOP SCROLL PROGRESS BAR & BACK-TO-TOP BUTTON
           ================================================================== */
        const pageProgress = document.querySelector('[data-page-scroll-progress]');
        if (pageProgress && hasScrollTrigger) {
            gsap.to(pageProgress, {
                scaleX: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: document.documentElement,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.15
                }
            });
        }

        const backToTopBtn = document.querySelector('[data-back-to-top]');
        if (backToTopBtn && hasScrollTrigger) {
            window.ScrollTrigger.create({
                start: 380,
                onEnter: function () {
                    backToTopBtn.style.pointerEvents = 'auto';
                    gsap.to(backToTopBtn, { opacity: 1, scale: 1, y: 0, duration: 0.36, ease: 'back.out(1.8)', overwrite: 'auto' });
                },
                onLeaveBack: function () {
                    backToTopBtn.style.pointerEvents = 'none';
                    gsap.to(backToTopBtn, { opacity: 0, scale: 0.75, y: 14, duration: 0.24, ease: 'power2.in', overwrite: 'auto' });
                }
            });

            backToTopBtn.addEventListener('click', function () {
                if (lenis) {
                    lenis.scrollTo(0, { duration: 1.2 });
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        }

        /* ==================================================================
           6. NAVBAR, HERO TIMELINE, & SUBPAGE ENTRANCES
           ================================================================== */
        const navCapsule = document.querySelector('.tk-navbar-capsule');
        if (navCapsule) {
            gsap.fromTo(
                navCapsule,
                { y: -32, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.75, delay: heroDelayOffset, ease: 'power3.out', clearProps: 'transform,opacity' }
            );
        }

        // Smooth GSAP choreography when Mobile Offcanvas Drawer opens
        const mobileDrawer = document.getElementById('mobileNavDrawer');
        if (mobileDrawer) {
            mobileDrawer.addEventListener('show.bs.offcanvas', function () {
                const items = mobileDrawer.querySelectorAll('.offcanvas-body a, .offcanvas-body button, .offcanvas-body hr');
                if (items.length > 0) {
                    gsap.fromTo(
                        items,
                        { x: 28, opacity: 0 },
                        {
                            x: 0,
                            opacity: 1,
                            duration: 0.42,
                            stagger: 0.05,
                            delay: 0.08,
                            ease: 'power3.out',
                            clearProps: 'transform,opacity'
                        }
                    );
                }
            });
        }

        const adminNavLinks = document.querySelectorAll('.admin-sidebar:not(.offcanvas) .admin-nav-link');
        if (adminNavLinks.length > 0) {
            gsap.fromTo(
                adminNavLinks,
                { x: -18, opacity: 0 },
                { x: 0, opacity: 1, duration: 0.45, stagger: 0.035, ease: 'power2.out', clearProps: 'transform,opacity' }
            );
        }

        const heroSection = document.querySelector('.tk-hero-section');
        if (heroSection) {
            const heroTl = gsap.timeline({ delay: heroDelayOffset, defaults: { ease: 'power4.out' } });

            heroTl
                .fromTo('.tk-hero-eyebrow', { y: 24, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, clearProps: 'transform,opacity' }, 0.06)
                .fromTo('.tk-hero-title', { y: 48, opacity: 0 }, { y: 0, opacity: 1, duration: 0.88, clearProps: 'transform,opacity' }, 0.14)
                .fromTo('.tk-hero-subtitle', { y: 28, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, clearProps: 'transform,opacity' }, 0.26)
                .fromTo('.tk-hero-header .btn', { y: 24, scale: 0.92, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.6, stagger: 0.1, ease: 'back.out(1.4)', clearProps: 'transform,opacity' }, 0.34)
                .fromTo('.tk-hero-metrics', { y: 22, opacity: 0 }, { y: 0, opacity: 1, duration: 0.55, clearProps: 'transform,opacity' }, 0.44)
                .fromTo('.tk-hero-logo-img', { y: 115, scale: 0.85, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 1.05, ease: 'power4.out', clearProps: 'opacity,scale' }, 0.26);

            const charCards = heroSection.querySelectorAll('.tk-hero-char-card');
            if (charCards.length > 0) {
                heroTl.fromTo(
                    charCards,
                    { scale: 0.62, y: 34, opacity: 0 },
                    {
                        scale: 1,
                        y: 0,
                        opacity: 1,
                        duration: 0.72,
                        stagger: { amount: 0.52, from: 'random' },
                        ease: 'back.out(1.6)',
                        clearProps: 'opacity,y'
                    },
                    0.38
                );
            }

            heroSection.querySelectorAll('.tk-hero-metric-val').forEach(function (el) {
                animateNumericCountUp(el, heroDelayOffset + 0.45);
            });

            if (hasScrollTrigger) {
                gsap.to('.tk-hero-logo-center', {
                    y: 80,
                    scale: 1.06,
                    ease: 'none',
                    scrollTrigger: { trigger: heroSection, start: 'top top', end: 'bottom top', scrub: 0.7 }
                });

                const leftChars = heroSection.querySelectorAll('.tk-char-l1, .tk-char-l2, .tk-char-l3, .tk-char-l4, .tk-char-l5, .tk-char-l6, .tk-mchar-l1, .tk-mchar-l2');
                const rightChars = heroSection.querySelectorAll('.tk-char-r1, .tk-char-r2, .tk-char-r3, .tk-char-r4, .tk-char-r5, .tk-char-r6, .tk-mchar-r1, .tk-mchar-r2');

                if (leftChars.length > 0) {
                    gsap.to(leftChars, {
                        x: -75,
                        y: -26,
                        ease: 'none',
                        scrollTrigger: { trigger: heroSection, start: 'top top', end: 'bottom top', scrub: 0.8 }
                    });
                }
                if (rightChars.length > 0) {
                    gsap.to(rightChars, {
                        x: 75,
                        y: -26,
                        ease: 'none',
                        scrollTrigger: { trigger: heroSection, start: 'top top', end: 'bottom top', scrub: 0.8 }
                    });
                }
            }
        } else {
            initSubpageAnimations();
        }

        function initSubpageAnimations() {
            const mainRoot = document.querySelector('main, .admin-main');
            if (!mainRoot) return;

            const introTargets = mainRoot.querySelectorAll('.tk-breadcrumb-nav, h1, .badge-editorial, .lead');
            if (introTargets.length > 0) {
                gsap.fromTo(
                    Array.from(introTargets).slice(0, 6),
                    { y: 28, opacity: 0 },
                    { y: 0, opacity: 1, duration: 0.65, stagger: 0.07, ease: 'power3.out', clearProps: 'transform,opacity' }
                );
            }

            const formGroups = mainRoot.querySelectorAll('form .mb-3, form .mb-4');
            if (formGroups.length > 0 && (path.indexOf('/masuk') !== -1 || path.indexOf('/daftar') !== -1 || path.indexOf('/bantuan') !== -1 || path.indexOf('/konteks') !== -1)) {
                gsap.fromTo(formGroups, { y: 20, opacity: 0 }, { y: 0, opacity: 1, duration: 0.5, stagger: 0.06, delay: 0.12, ease: 'power2.out', clearProps: 'transform,opacity' });
            }

            const likertBtns = mainRoot.querySelectorAll('.likert-option-btn');
            if (likertBtns.length > 0) {
                gsap.fromTo(likertBtns, { y: 24, scale: 0.78, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.55, stagger: 0.065, delay: 0.15, ease: 'back.out(1.8)', clearProps: 'transform,opacity' });
            }

            const statementEl = document.getElementById('quizStatementText');
            if (statementEl && typeof MutationObserver !== 'undefined') {
                const observer = new MutationObserver(function () {
                    gsap.fromTo(statementEl, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.36, ease: 'power2.out', clearProps: 'transform,opacity' });
                    const qCounter = document.getElementById('quizCounterBadge');
                    if (qCounter) gsap.fromTo(qCounter, { scale: 1.18 }, { scale: 1, duration: 0.32, ease: 'back.out(2)', clearProps: 'transform' });
                });
                observer.observe(statementEl, { childList: true, characterData: true, subtree: true });
            }

            const pulseCards = mainRoot.querySelectorAll('.dimension-pulse-card');
            if (pulseCards.length > 0) {
                gsap.fromTo(pulseCards, { y: 26, scale: 0.94, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.58, stagger: 0.1, ease: 'back.out(1.4)', clearProps: 'transform,opacity' });
            }

            if (path.indexOf('/hasil/') !== -1) {
                fireBrandConfettiBurst();
            }

            const typeIllustrations = mainRoot.querySelectorAll('img[src*="/images/types/"]:not([data-no-float])');
            if (typeIllustrations.length === 1 && path.indexOf('/dashboard') === -1) {
                gsap.fromTo(
                    typeIllustrations[0],
                    { scale: 0.8, y: 20, opacity: 0 },
                    {
                        scale: 1,
                        y: 0,
                        opacity: 1,
                        duration: 0.75,
                        ease: 'back.out(1.6)',
                        onComplete: function () {
                            gsap.to(typeIllustrations[0], { y: -8, duration: 2.5, ease: 'sine.inOut', repeat: -1, yoyo: true });
                        }
                    }
                );
            }

            mainRoot.querySelectorAll('.paper-card .h2, .paper-card .h3, .paper-card .fs-2, .paper-card .fs-3, .tk-kpi-tile .h3').forEach(function (numEl) {
                const txt = (numEl.textContent || '').trim();
                if (/^\d[\d.,]*\+?%?$/.test(txt)) animateNumericCountUp(numEl, 0.22);
            });

            const chartCanvases = mainRoot.querySelectorAll('canvas:not(#tkHeroPhysicsCanvas)');
            if (chartCanvases.length > 0) {
                gsap.fromTo(chartCanvases, { scale: 0.94, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.7, stagger: 0.14, delay: 0.18, ease: 'power2.out', clearProps: 'transform,opacity' });
            }
        }

        /* ==================================================================
           7. LUSION SCRUBBED MANIFESTO WORD-BY-WORD ILLUMINATION
           ================================================================== */
        const manifestoEl = document.querySelector('[data-scrub-manifesto]');
        if (manifestoEl && hasScrollTrigger) {
            const rawWords = (manifestoEl.textContent || '').trim().split(/\s+/);
            manifestoEl.innerHTML = rawWords.map(function (w) {
                return '<span class="tk-manifesto-word">' + w + '</span>';
            }).join(' ');

            const wordSpans = manifestoEl.querySelectorAll('.tk-manifesto-word');
            gsap.to(wordSpans, {
                opacity: 1,
                stagger: 0.08,
                ease: 'none',
                scrollTrigger: {
                    trigger: manifestoEl,
                    start: 'top 82%',
                    end: 'bottom 45%',
                    scrub: 0.5
                }
            });
        }

        /* ==================================================================
           8. LUSION STICKY 3D CARD-STACKING DECK (Desktop + Mobile!)
           ================================================================== */
        const stackDeck = document.querySelector('[data-stack-deck]');
        if (stackDeck && hasScrollTrigger) {
            const stackCards = Array.from(stackDeck.querySelectorAll('.tk-stack-card'));
            stackCards.forEach(function (card, idx) {
                if (idx === stackCards.length - 1) return;
                const nextCard = stackCards[idx + 1];
                gsap.to(card, {
                    scale: 0.93,
                    opacity: 0.78,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: nextCard,
                        start: 'top 82%',
                        end: 'top 25%',
                        scrub: 0.6
                    }
                });
            });
        }

        /* ==================================================================
           9. MASKED WORD-BY-WORD HEADINGS & EXPANDING-WINDOW SHOWCASE
           ================================================================== */
        if (hasScrollTrigger) {
            document.querySelectorAll('main section:not(.tk-hero-section) h2').forEach(function (heading) {
                if (heading.children.length > 0) return;
                const words = (heading.textContent || '').trim().split(/\s+/);
                if (words.length < 2 || words.length > 16) return;

                heading.innerHTML = words.map(function (w) {
                    return '<span class="tk-word-mask"><span class="tk-word-inner">' + w + '</span></span>';
                }).join(' ');

                gsap.fromTo(
                    heading.querySelectorAll('.tk-word-inner'),
                    { yPercent: 115, rotateZ: 2.5 },
                    {
                        yPercent: 0,
                        rotateZ: 0,
                        duration: 0.72,
                        stagger: 0.04,
                        ease: 'power4.out',
                        clearProps: 'transform',
                        scrollTrigger: { trigger: heading, start: 'top 90%', once: true }
                    }
                );
            });

            document.querySelectorAll('.tk-report-shell').forEach(function (shell) {
                gsap.fromTo(
                    shell,
                    { scale: 0.92, borderRadius: '40px' },
                    {
                        scale: 1,
                        borderRadius: '24px',
                        ease: 'none',
                        scrollTrigger: { trigger: shell, start: 'top 92%', end: 'top 40%', scrub: 0.7 }
                    }
                );
            });
        }

        /* ==================================================================
           10. PINNED HORIZONTAL SCROLL SHOWCASE + LIVE VELOCITY SKEW
           ================================================================== */
        const hSection = document.getElementById('tkHorizontalShowcase');
        if (hSection && hasScrollTrigger) {
            const hTrack = hSection.querySelector('.tk-hscroll-track');
            const hViewport = hSection.querySelector('.tk-hscroll-viewport');
            const hProgressBar = hSection.querySelector('[data-hscroll-progress]');

            if (hTrack && hViewport) {
                const mm = gsap.matchMedia();

                mm.add('(min-width: 992px)', function () {
                    const getScrollDistance = function () {
                        return Math.max(0, hTrack.scrollWidth - hViewport.clientWidth);
                    };

                    const getTotalPinDistance = function () {
                        const dist = getScrollDistance();
                        const dwell = Math.max(380, Math.round(window.innerHeight * 0.55));
                        return Math.round(dist + dwell);
                    };

                    const panels = hTrack.querySelectorAll('.tk-hpanel-inner');
                    const skewSetter = gsap.quickTo(panels, 'skewX', { duration: 0.3, ease: 'power3.out' });

                    const horizontalTl = gsap.timeline({
                        scrollTrigger: {
                            trigger: hSection,
                            start: 'top top',
                            end: function () {
                                return '+=' + getTotalPinDistance();
                            },
                            pin: true,
                            scrub: 0.55,
                            anticipatePin: 1,
                            invalidateOnRefresh: true,
                            onUpdate: function (self) {
                                // Smoothly flatten skew once we enter the final dwell zone on KELUARGA PENJELAJAH
                                if (self.progress >= 0.72) {
                                    skewSetter(0);
                                    return;
                                }
                                const skew = Math.max(-4.5, Math.min(4.5, self.getVelocity() / -360));
                                skewSetter(skew);
                            },
                            onScrubComplete: function () {
                                skewSetter(0);
                            }
                        }
                    });

                    horizontalTl.to(
                        hTrack,
                        {
                            x: function () {
                                return -getScrollDistance();
                            },
                            ease: 'none',
                            duration: 1
                        },
                        0
                    );

                    if (hProgressBar) {
                        horizontalTl.to(
                            hProgressBar,
                            {
                                scaleX: 1,
                                ease: 'none',
                                duration: 1
                            },
                            0
                        );
                    }

                    // Intentional dwell hold so KELUARGA PENJELAJAH stays comfortably visible before unpinning
                    horizontalTl.to({}, { duration: 0.38 });

                    panels.forEach(function (panel, idx) {
                        if (idx === 0) return;
                        gsap.fromTo(
                            panel,
                            { scale: 0.92, opacity: 0.75 },
                            {
                                scale: 1,
                                opacity: 1,
                                ease: 'power2.out',
                                scrollTrigger: {
                                    trigger: panel,
                                    containerAnimation: horizontalTl,
                                    start: 'left 94%',
                                    end: 'left 78%',
                                    scrub: 0.45
                                }
                            }
                        );
                    });
                });
            }
        }

        /* ==================================================================
           11. INFINITE SEAMLESS GSAP MARQUEE
           ================================================================== */
        const marqueeTrack = document.querySelector('[data-gsap-marquee]');
        if (marqueeTrack) {
            const marqueeTween = gsap.to(marqueeTrack, {
                xPercent: -50,
                duration: 28,
                ease: 'none',
                repeat: -1
            });

            const marqueeStrip = marqueeTrack.closest('.tk-marquee-strip');
            if (marqueeStrip) {
                marqueeStrip.addEventListener('pointerenter', function () {
                    gsap.to(marqueeTween, { timeScale: 0.2, duration: 0.4, ease: 'power2.out' });
                });
                marqueeStrip.addEventListener('pointerleave', function () {
                    gsap.to(marqueeTween, { timeScale: 1, duration: 0.4, ease: 'power2.out' });
                });
            }
        }

        /* ==================================================================
           12. GLOBAL SCROLL-TRIGGERED WAVE REVEALS (EVERY PAGE)
           ================================================================== */
        if (hasScrollTrigger) {
            const batchCards = document.querySelectorAll('main .paper-card, .admin-main .paper-card, main .tk-kpi-tile');
            if (batchCards.length > 0) {
                window.ScrollTrigger.batch(batchCards, {
                    start: 'top 92%',
                    once: true,
                    onEnter: function (batch) {
                        gsap.fromTo(
                            batch,
                            { y: 38, scale: 0.96, opacity: 0 },
                            { y: 0, scale: 1, opacity: 1, duration: 0.68, stagger: 0.065, ease: 'power3.out', clearProps: 'transform,opacity' }
                        );
                    }
                });
            }

            const proseBlocks = document.querySelectorAll('.editorial-prose h2, .editorial-prose h3, .editorial-prose p, .editorial-prose blockquote, .editorial-prose li');
            if (proseBlocks.length > 0) {
                window.ScrollTrigger.batch(proseBlocks, {
                    start: 'top 94%',
                    once: true,
                    onEnter: function (batch) {
                        gsap.fromTo(batch, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.48, stagger: 0.04, ease: 'power2.out', clearProps: 'transform,opacity' });
                    }
                });
            }

            document.querySelectorAll('.spectrum-fill-left, .spectrum-fill-right').forEach(function (bar) {
                const targetWidth = bar.style.width;
                if (!targetWidth) return;
                gsap.fromTo(
                    bar,
                    { width: '0%' },
                    { width: targetWidth, duration: 1.0, ease: 'power3.out', scrollTrigger: { trigger: bar, start: 'top 92%', once: true } }
                );
            });

            document.querySelectorAll('table tbody').forEach(function (tbody) {
                const rows = tbody.querySelectorAll('tr');
                if (rows.length > 0 && rows.length <= 40) {
                    gsap.fromTo(
                        rows,
                        { x: -16, opacity: 0 },
                        { x: 0, opacity: 1, duration: 0.42, stagger: 0.03, ease: 'power2.out', clearProps: 'transform,opacity', scrollTrigger: { trigger: tbody, start: 'top 92%', once: true } }
                    );
                }
            });

            const siteFooter = document.querySelector('.site-footer');
            if (siteFooter) {
                const footerCols = siteFooter.querySelectorAll('.row > div');
                if (footerCols.length > 0) {
                    gsap.fromTo(
                        footerCols,
                        { y: 24, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.58, stagger: 0.1, ease: 'power2.out', clearProps: 'transform,opacity', scrollTrigger: { trigger: siteFooter, start: 'top 94%', once: true } }
                    );
                }
            }

            window.addEventListener('load', function () {
                window.ScrollTrigger.refresh();
            });
        }

        /* ==================================================================
           13. MAGNETIC BUTTONS, 3D CARD TILT, & TACTILE CLICK SPRINGS
           ================================================================== */
        if (isFinePointer) {
            document.querySelectorAll('.btn-hero-white, .btn-forest, .btn-peach, .tk-nav-pill-cta').forEach(function (btn) {
                btn.addEventListener('pointermove', function (e) {
                    const rect = btn.getBoundingClientRect();
                    const relX = (e.clientX - rect.left) / rect.width - 0.5;
                    const relY = (e.clientY - rect.top) / rect.height - 0.5;
                    gsap.to(btn, { x: relX * 14, y: relY * 9 - 2, scale: 1.03, duration: 0.25, ease: 'power2.out', overwrite: 'auto' });
                });
                btn.addEventListener('pointerleave', function () {
                    gsap.to(btn, { x: 0, y: 0, scale: 1, duration: 0.45, ease: 'elastic.out(1, 0.45)', overwrite: 'auto' });
                });
            });

            document.querySelectorAll('.paper-card-hover').forEach(function (card) {
                const innerImg = card.querySelector('img:not(.brand-logo-img)');
                const innerArrow = card.querySelector('[data-lucide="arrow-right"]');

                card.addEventListener('pointermove', function (e) {
                    const rect = card.getBoundingClientRect();
                    const xPct = (e.clientX - rect.left) / rect.width - 0.5;
                    const yPct = (e.clientY - rect.top) / rect.height - 0.5;
                    gsap.to(card, { y: -6, rotateY: xPct * 9, rotateX: -yPct * 9, transformPerspective: 900, duration: 0.24, ease: 'power2.out', overwrite: 'auto' });
                });

                card.addEventListener('pointerenter', function () {
                    if (innerImg) gsap.to(innerImg, { scale: 1.09, y: -4, duration: 0.28, ease: 'back.out(1.7)', overwrite: 'auto' });
                    if (innerArrow) gsap.to(innerArrow, { x: 5, duration: 0.22, ease: 'power2.out', overwrite: 'auto' });
                });

                card.addEventListener('pointerleave', function () {
                    gsap.to(card, { y: 0, rotateX: 0, rotateY: 0, duration: 0.38, ease: 'power3.out', overwrite: 'auto' });
                    if (innerImg) gsap.to(innerImg, { scale: 1, y: 0, duration: 0.28, ease: 'power2.out', overwrite: 'auto' });
                    if (innerArrow) gsap.to(innerArrow, { x: 0, duration: 0.22, ease: 'power2.out', overwrite: 'auto' });
                });
            });
        }

        document.querySelectorAll('.btn-outline-forest, .tk-nav-icon-btn, .carousel-control-btn').forEach(function (btn) {
            btn.addEventListener('pointerenter', function () { gsap.to(btn, { y: -2, scale: 1.05, duration: 0.2, ease: 'power2.out', overwrite: 'auto' }); });
            btn.addEventListener('pointerleave', function () { gsap.to(btn, { y: 0, scale: 1, duration: 0.22, ease: 'power2.out', overwrite: 'auto' }); });
        });

        document.querySelectorAll('.tk-float-pill, .tk-hero-char-card').forEach(function (card) {
            card.addEventListener('pointerenter', function () { gsap.to(card, { scale: 1.08, y: -5, duration: 0.26, ease: 'back.out(1.9)', overwrite: 'auto' }); });
            card.addEventListener('pointerleave', function () { gsap.to(card, { scale: 1, y: 0, duration: 0.28, ease: 'power2.out', overwrite: 'auto' }); });
        });

        document.querySelectorAll('.tk-hpanel-type-card').forEach(function (card) {
            card.addEventListener('pointerenter', function () { gsap.to(card, { y: -4, scale: 1.03, duration: 0.22, ease: 'back.out(1.8)', overwrite: 'auto' }); });
            card.addEventListener('pointerleave', function () { gsap.to(card, { y: 0, scale: 1, duration: 0.24, ease: 'power2.out', overwrite: 'auto' }); });
        });

        document.querySelectorAll('.tk-toc-btn, .report-nav-item, .admin-nav-link, .site-footer ul a').forEach(function (item) {
            item.addEventListener('pointerenter', function () { if (!item.classList.contains('active')) gsap.to(item, { x: 5, duration: 0.2, ease: 'power2.out', overwrite: 'auto' }); });
            item.addEventListener('pointerleave', function () { gsap.to(item, { x: 0, duration: 0.22, ease: 'power2.out', overwrite: 'auto' }); });
        });

        document.querySelectorAll('.likert-option-btn').forEach(function (btn) {
            const circle = btn.querySelector('.likert-circle');
            if (!circle) return;
            btn.addEventListener('pointerenter', function () { if (!btn.disabled) gsap.to(circle, { scale: 1.15, duration: 0.24, ease: 'back.out(2.4)', overwrite: 'auto' }); });
            btn.addEventListener('pointerleave', function () { gsap.to(circle, { scale: 1, duration: 0.24, ease: 'power2.out', overwrite: 'auto' }); });
            btn.addEventListener('click', function () { gsap.fromTo(circle, { scale: 0.84 }, { scale: 1, duration: 0.36, ease: 'elastic.out(1, 0.45)', overwrite: 'auto' }); });
        });

        document.querySelectorAll('.accordion-collapse').forEach(function (collapseEl) {
            collapseEl.addEventListener('show.bs.collapse', function () {
                const body = collapseEl.querySelector('.accordion-body');
                if (body) gsap.fromTo(body, { y: -10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.32, ease: 'power2.out', clearProps: 'transform,opacity' });
            });
        });

        const reportPreview = document.getElementById('reportPreviewCarousel');
        if (reportPreview) {
            reportPreview.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-carousel-jump], [data-carousel-prev], [data-carousel-next]');
                if (!trigger) return;
                const viewport = reportPreview.querySelector('.report-carousel-viewport');
                if (viewport) gsap.fromTo(viewport, { opacity: 0.65, y: 12 }, { opacity: 1, y: 0, duration: 0.34, ease: 'power2.out', clearProps: 'transform,opacity' });
            });
        }

        document.querySelectorAll('.report-nav-item, .report-mobile-pill').forEach(function (navBtn) {
            navBtn.addEventListener('click', function () {
                const activePane = document.querySelector('.report-chapter-pane:not(.d-none)');
                if (activePane) gsap.fromTo(activePane, { x: 18, opacity: 0.5 }, { x: 0, opacity: 1, duration: 0.35, ease: 'power2.out', clearProps: 'transform,opacity' });
            });
        });

        const clickableSelectors = '.btn, .tk-nav-pill-cta, .tk-nav-icon-btn, .tk-toc-btn, .carousel-control-btn, .report-nav-item, .report-mobile-pill, .tk-hpanel-type-card, .admin-nav-link, .tk-back-to-top, .password-toggle-btn';
        document.addEventListener('pointerdown', function (e) {
            const target = e.target.closest(clickableSelectors);
            if (!target || target.disabled) return;
            gsap.to(target, { scale: 0.94, duration: 0.1, ease: 'power2.out', overwrite: 'auto' });
        });
        document.addEventListener('pointerup', function (e) {
            const target = e.target.closest(clickableSelectors);
            if (!target) return;
            gsap.to(target, { scale: 1, duration: 0.26, ease: 'back.out(2.2)', overwrite: 'auto' });
        });

        /* ==================================================================
           HELPERS
           ================================================================== */
        function animateNumericCountUp(el, delay) {
            const rawText = (el.textContent || '').trim();
            const match = rawText.match(/^([\d.,]+)(.*)$/);
            if (!match) return;
            const numericStr = match[1].replace(/\./g, '').replace(/,/g, '');
            const suffix = match[2] || '';
            const targetVal = parseInt(numericStr, 10);
            if (isNaN(targetVal) || targetVal <= 0) return;
            const useDotThousands = match[1].includes('.');
            const counter = { val: 0 };
            gsap.to(counter, {
                val: targetVal,
                duration: 1.35,
                delay: delay || 0.2,
                ease: 'power2.out',
                onUpdate: function () {
                    const rounded = Math.round(counter.val);
                    el.textContent = (useDotThousands ? rounded.toLocaleString('id-ID') : String(rounded)) + suffix;
                }
            });
        }

        function fireBrandConfettiBurst() {
            const colors = ['#6C4CF1', '#FF7A59', '#FFC93C', '#2EC4B6', '#FF6FAE'];
            const count = 36;
            const cx = window.innerWidth / 2;
            const cy = Math.min(260, window.innerHeight * 0.35);

            for (let i = 0; i < count; i++) {
                const dot = document.createElement('span');
                dot.className = 'tk-confetti-dot';
                dot.style.backgroundColor = colors[i % colors.length];
                dot.style.left = cx + 'px';
                dot.style.top = cy + 'px';
                document.body.appendChild(dot);

                const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.4;
                const dist = 110 + Math.random() * 220;

                gsap.to(dot, {
                    x: Math.cos(angle) * dist,
                    y: Math.sin(angle) * dist + 140,
                    rotation: (Math.random() - 0.5) * 540,
                    scale: 0.4 + Math.random() * 0.9,
                    opacity: 0,
                    duration: 1.15 + Math.random() * 0.55,
                    ease: 'power2.out',
                    onComplete: function () {
                        dot.remove();
                    }
                });
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTipeKamuLusionStudio);
    } else {
        initTipeKamuLusionStudio();
    }
})();
