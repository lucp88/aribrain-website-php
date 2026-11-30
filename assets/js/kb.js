// Docs (knowledge base): search, image lightbox, "On this page" highlighting.
(function () {
    'use strict';

    var indexEl = document.getElementById('kb-search-index');
    var index = [];
    try { index = JSON.parse(indexEl ? indexEl.textContent : '[]'); } catch (e) { index = []; }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function escapeRegExp(s) {
        return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function highlight(text, terms) {
        var html = escapeHtml(text);
        terms.forEach(function (t) {
            html = html.replace(new RegExp('(' + escapeRegExp(escapeHtml(t)) + ')', 'gi'), '<mark>$1</mark>');
        });
        return html;
    }

    // Score: every term must appear somewhere; title and heading hits count most.
    function search(query) {
        var terms = query.toLowerCase().split(/\s+/).filter(function (t) { return t.length > 1; });
        if (!terms.length) return { terms: [], hits: [] };
        var hits = [];
        index.forEach(function (doc) {
            var title = doc.title.toLowerCase();
            var heads = doc.headings.join(' ').toLowerCase();
            var summary = doc.summary.toLowerCase();
            var text = doc.text.toLowerCase();
            var score = 0;
            for (var i = 0; i < terms.length; i++) {
                var t = terms[i];
                var s = 0;
                if (title.indexOf(t) !== -1) s += 10;
                if (heads.indexOf(t) !== -1) s += 5;
                if (summary.indexOf(t) !== -1) s += 3;
                if (text.indexOf(t) !== -1) s += 1;
                if (!s) return;
                score += s;
            }
            // Which heading matched, so the result can link straight to it.
            var heading = null;
            doc.headings.forEach(function (h) {
                if (!heading && terms.some(function (t) { return h.toLowerCase().indexOf(t) !== -1; })) heading = h;
            });
            // A snippet around the first match in the text.
            var pos = text.indexOf(terms[0]);
            var snippet = doc.summary;
            if (pos !== -1 && title.indexOf(terms[0]) === -1) {
                var start = Math.max(0, pos - 24);
                var space = doc.text.indexOf(' ', start);
                if (start > 0 && space !== -1 && space < pos) start = space + 1; // start on a word
                snippet = (start > 0 ? '…' : '') + doc.text.substr(start, 120) + '…';
            }
            hits.push({ doc: doc, score: score, heading: heading, snippet: snippet });
        });
        hits.sort(function (a, b) { return b.score - a.score; });
        return { terms: terms, hits: hits.slice(0, 8) };
    }

    function headingId(text) {
        return text.toLowerCase().trim().replace(/[^a-z0-9 \-]/g, '').replace(/[\s\-]+/g, '-').replace(/^-+|-+$/g, '');
    }

    document.querySelectorAll('[data-kb-search]').forEach(function (box) {
        var input = box.querySelector('input');
        var list = box.querySelector('.kb-search-results');
        var active = -1;

        function close() {
            list.hidden = true;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            active = -1;
        }

        function setActive(i) {
            var items = list.querySelectorAll('[role="option"]');
            if (!items.length) return;
            active = (i + items.length) % items.length;
            items.forEach(function (el, n) { el.setAttribute('aria-selected', n === active ? 'true' : 'false'); });
            input.setAttribute('aria-activedescendant', items[active].id);
            items[active].scrollIntoView({ block: 'nearest' });
        }

        function render() {
            var q = input.value.trim();
            if (q.length < 2) { close(); return; }
            var r = search(q);
            if (!r.hits.length) {
                list.innerHTML = '<li class="kb-search-empty">No results for “' + escapeHtml(q) + '”. Try another word, or <a href="index.php?page=forum">ask on the forum</a>.</li>';
            } else {
                list.innerHTML = r.hits.map(function (h, n) {
                    var url = h.doc.url + (h.heading ? '#' + headingId(h.heading) : '');
                    return '<li role="option" id="' + input.id + '-opt-' + n + '" aria-selected="false">' +
                        '<a href="' + escapeHtml(url) + '">' +
                        '<span class="kb-result-meta">' + escapeHtml(h.doc.category) + (h.heading ? ' › ' + highlight(h.heading, r.terms) : '') + '</span>' +
                        '<span class="kb-result-title">' + highlight(h.doc.title, r.terms) + '</span>' +
                        '<span class="kb-result-snippet">' + highlight(h.snippet, r.terms) + '</span>' +
                        '</a></li>';
                }).join('');
            }
            list.hidden = false;
            input.setAttribute('aria-expanded', 'true');
            active = -1;
        }

        input.addEventListener('input', render);
        input.addEventListener('focus', function () { if (input.value.trim().length >= 2) render(); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); if (list.hidden) render(); setActive(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
            else if (e.key === 'Enter') {
                var items = list.querySelectorAll('[role="option"] a');
                var target = items[active >= 0 ? active : 0];
                if (target && !list.hidden) { e.preventDefault(); window.location.href = target.href; }
            } else if (e.key === 'Escape') {
                if (!list.hidden) { e.stopPropagation(); close(); } else { input.value = ''; input.blur(); }
            }
        });
        document.addEventListener('click', function (e) { if (!box.contains(e.target)) close(); });
    });

    // "/" focuses the first visible search box.
    document.addEventListener('keydown', function (e) {
        if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
        var tag = (document.activeElement && document.activeElement.tagName) || '';
        if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
        var inputs = Array.prototype.filter.call(document.querySelectorAll('[data-kb-search] input'), function (el) {
            return el.offsetParent !== null;
        });
        if (inputs.length) { e.preventDefault(); inputs[0].focus(); }
    });

    // Lightbox for screenshots.
    var lightbox = document.querySelector('.kb-lightbox');
    if (lightbox) {
        var lbImg = lightbox.querySelector('img');
        var lastFocus = null;
        function closeLightbox() {
            lightbox.hidden = true;
            document.body.style.overflow = '';
            if (lastFocus) lastFocus.focus();
        }
        document.querySelectorAll('.kb-zoom').forEach(function (link) {
            link.addEventListener('click', function (e) {
                if (window.innerWidth < 640) return; // on phones just open the image
                e.preventDefault();
                var img = link.querySelector('img');
                lbImg.src = link.getAttribute('href');
                lbImg.alt = img ? img.alt : '';
                lastFocus = link;
                lightbox.hidden = false;
                document.body.style.overflow = 'hidden';
                lightbox.querySelector('.kb-lightbox-close').focus();
            });
        });
        lightbox.addEventListener('click', function (e) { if (e.target !== lbImg) closeLightbox(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !lightbox.hidden) closeLightbox(); });
    }

    // Highlight the section being read in "On this page".
    var tocLinks = document.querySelectorAll('.kb-toc a');
    if (tocLinks.length && 'IntersectionObserver' in window) {
        var byId = {};
        tocLinks.forEach(function (a) { byId[decodeURIComponent(a.getAttribute('href').slice(1))] = a; });
        var visible = {};
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { visible[en.target.id] = en.isIntersecting; });
            var current = null;
            document.querySelectorAll('.kb-content h2[id], .kb-content h3[id]').forEach(function (h) {
                if (!current && visible[h.id]) current = h.id;
            });
            if (current) {
                tocLinks.forEach(function (a) { a.classList.remove('active'); });
                if (byId[current]) byId[current].classList.add('active');
            }
        }, { rootMargin: '-80px 0px -60% 0px' });
        document.querySelectorAll('.kb-content h2[id], .kb-content h3[id]').forEach(function (h) { observer.observe(h); });
    }
})();
