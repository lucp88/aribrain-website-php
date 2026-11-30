document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    const navLinks = document.querySelectorAll('.nav-list a');
    
    function closeMenu() {
        mainNav.classList.remove('active');
        mobileMenuToggle.classList.remove('active');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        mobileMenuToggle.setAttribute('aria-label', 'Open menu');
        document.body.style.overflow = '';
    }

    function openMenu() {
        mainNav.classList.add('active');
        mobileMenuToggle.classList.add('active');
        mobileMenuToggle.setAttribute('aria-expanded', 'true');
        mobileMenuToggle.setAttribute('aria-label', 'Close menu');
        document.body.style.overflow = 'hidden';
    }

    // Dropdowns in the main navigation (desktop). In the mobile menu they are plain groups.
    const dropdowns = document.querySelectorAll('.nav-dropdown');
    const isDesktop = () => window.innerWidth > 1024;
    const canHover = window.matchMedia('(hover: hover)').matches;

    function setDropdown(dropdown, open) {
        dropdown.classList.toggle('open', open);
        dropdown.querySelector('.nav-dropdown-toggle').setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function closeDropdowns(except) {
        dropdowns.forEach(d => { if (d !== except) setDropdown(d, false); });
    }

    dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector('.nav-dropdown-toggle');

        toggle.addEventListener('click', function(e) {
            if (!isDesktop()) return;
            e.stopPropagation();
            const open = !dropdown.classList.contains('open');
            closeDropdowns(dropdown);
            setDropdown(dropdown, open);
        });

        if (canHover) {
            dropdown.addEventListener('mouseenter', function() {
                if (!isDesktop()) return;
                closeDropdowns(dropdown);
                setDropdown(dropdown, true);
            });
            dropdown.addEventListener('mouseleave', function() {
                if (isDesktop()) setDropdown(dropdown, false);
            });
        }

        // Close when keyboard focus leaves the dropdown.
        dropdown.addEventListener('focusout', function(e) {
            if (!dropdown.contains(e.relatedTarget)) setDropdown(dropdown, false);
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.nav-dropdown')) closeDropdowns();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        const openDropdown = document.querySelector('.nav-dropdown.open');
        if (openDropdown) {
            setDropdown(openDropdown, false);
            openDropdown.querySelector('.nav-dropdown-toggle').focus();
        } else if (mainNav && mainNav.classList.contains('active')) {
            closeMenu();
            mobileMenuToggle.focus();
        }
    });
    
    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function() {
            if (mainNav.classList.contains('active')) {
                closeMenu();
            } else {
                openMenu();
            }
        });
        
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 1024) {
                    closeMenu();
                }
            });
        });
        
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 1024 && 
                mainNav.classList.contains('active') && 
                !mainNav.contains(e.target) && 
                !mobileMenuToggle.contains(e.target)) {
                closeMenu();
            }
        });
    }

    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024 && mainNav.classList.contains('active')) {
            closeMenu();
        }
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    const header = document.querySelector('.site-header');
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.style.boxShadow = 'var(--shadow-md)';
        } else {
            header.style.boxShadow = 'none';
        }
    });

    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.feature-card, .stat-item, .workflow-steps li').forEach(el => {
        observer.observe(el);
    });

    // Home page "See it in action": tabs with arrow-key navigation.
    document.querySelectorAll('[data-showcase]').forEach(showcase => {
        const tabs = Array.from(showcase.querySelectorAll('[role="tab"]'));

        function select(tab, focus) {
            tabs.forEach(t => {
                const selected = t === tab;
                t.classList.toggle('active', selected);
                t.setAttribute('aria-selected', selected ? 'true' : 'false');
                t.tabIndex = selected ? 0 : -1;
                document.getElementById(t.getAttribute('aria-controls')).hidden = !selected;
            });
            if (focus) tab.focus();
        }

        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => select(tab, false));
            tab.addEventListener('keydown', e => {
                const keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
                if (e.key in keys) {
                    e.preventDefault();
                    select(tabs[(i + keys[e.key] + tabs.length) % tabs.length], true);
                } else if (e.key === 'Home' || e.key === 'End') {
                    e.preventDefault();
                    select(tabs[e.key === 'Home' ? 0 : tabs.length - 1], true);
                }
            });
        });
    });
});
