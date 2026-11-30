<?php
/**
 * Knowledge base (the Docs page): Markdown articles in assets/docs/kb/.
 *
 *   assets/docs/kb/
 *     02-interface/                 one folder per category, NN- sets the order
 *       _category.md                front matter: title, description, icon
 *       01-interface-overview.md    one article; NN- sets the order, the rest is the slug
 *
 * An article starts with front matter:
 *   ---
 *   title: Interface overview
 *   summary: One sentence shown under the title, on cards and in search.
 *   ---
 *
 * Markdown extras (Parsedown in safe mode, so raw HTML is escaped):
 *   ![Alt text](../../../images/app/x.webp "Caption")   image on its own line -> figure with caption
 *   > [!NOTE] / [!TIP] / [!IMPORTANT] / [!WARNING]      blockquote -> callout box
 *   [link](other-article.md#anchor)                     link to another article (by slug)
 * Image paths are relative to the article file, so they also work in GitHub's preview.
 */
require_once __DIR__ . '/vendor/Parsedown.php';

define('KB_DIR', dirname(__DIR__) . '/assets/docs/kb');

/** Split "---\nkey: value\n---\nbody" into [meta, body]. */
function kb_front_matter($text) {
    $text = str_replace("\r\n", "\n", $text);
    if (!preg_match('/^---\n(.*?)\n---\n?(.*)$/s', $text, $m)) {
        return [[], $text];
    }
    $meta = [];
    foreach (explode("\n", $m[1]) as $line) {
        if (preg_match('/^([a-z_]+):\s*(.*)$/i', trim($line), $kv)) {
            $meta[strtolower($kv[1])] = trim($kv[2], " \t\"'");
        }
    }
    return [$meta, $m[2]];
}

/** Strip the "NN-" ordering prefix and the extension: "03-first-analysis.md" -> "first-analysis". */
function kb_slug_from_file($file) {
    return preg_replace('/^\d+-/', '', pathinfo($file, PATHINFO_FILENAME));
}

/**
 * Load all categories and articles (metadata + Markdown, not rendered).
 * @return array ['categories' => [...], 'articles' => [slug => [...]], 'order' => [slug, ...]]
 */
function kb_load() {
    static $kb = null;
    if ($kb !== null) {
        return $kb;
    }
    $kb = ['categories' => [], 'articles' => [], 'order' => []];
    $dirs = glob(KB_DIR . '/[0-9]*', GLOB_ONLYDIR) ?: [];
    sort($dirs, SORT_NATURAL);

    foreach ($dirs as $dir) {
        $catSlug = kb_slug_from_file(basename($dir));
        $catMeta = [];
        if (is_readable($dir . '/_category.md')) {
            [$catMeta] = kb_front_matter(file_get_contents($dir . '/_category.md'));
        }
        $category = [
            'slug' => $catSlug,
            'title' => $catMeta['title'] ?? ucwords(str_replace('-', ' ', $catSlug)),
            'description' => $catMeta['description'] ?? '',
            'icon' => $catMeta['icon'] ?? 'book',
            'articles' => [],
        ];

        $files = glob($dir . '/[0-9]*.md') ?: [];
        sort($files, SORT_NATURAL);
        foreach ($files as $file) {
            $slug = kb_slug_from_file($file);
            if (isset($kb['articles'][$slug])) {
                continue; // slugs must be unique across categories; the first one wins
            }
            [$meta, $body] = kb_front_matter(file_get_contents($file));
            $kb['articles'][$slug] = [
                'slug' => $slug,
                'title' => $meta['title'] ?? ucwords(str_replace('-', ' ', $slug)),
                'summary' => $meta['summary'] ?? '',
                'category' => $catSlug,
                'file' => $file,
                'markdown' => $body,
            ];
            $kb['order'][] = $slug;
            $category['articles'][] = $slug;
        }
        if ($category['articles']) {
            $kb['categories'][$catSlug] = $category;
        }
    }
    return $kb;
}

function kb_article_url($slug, $anchor = '') {
    return 'index.php?page=docs&article=' . rawurlencode($slug) . ($anchor !== '' ? '#' . rawurlencode($anchor) : '');
}

function kb_heading_id($text, array &$used) {
    $id = strtolower(trim($text));
    $id = preg_replace('/[^a-z0-9 \-]/', '', $id);
    $id = trim(preg_replace('/[\s\-]+/', '-', $id), '-');
    if ($id === '') {
        $id = 'section';
    }
    $base = $id;
    for ($i = 1; isset($used[$id]); $i++) {
        $id = $base . '-' . $i;
    }
    $used[$id] = true;
    return $id;
}

/** Resolve a path relative to the article's folder; only files under assets/images/ are allowed. */
function kb_resolve_image($src, $articleFile) {
    if ($src === '' || preg_match('#^([a-z]+:|//|/)#i', $src)) {
        return null;
    }
    $root = dirname(__DIR__);
    $relDir = ltrim(substr(dirname($articleFile), strlen($root)), '/');
    $parts = [];
    foreach (explode('/', $relDir . '/' . $src) as $seg) {
        if ($seg === '' || $seg === '.') {
            continue;
        }
        if ($seg === '..') {
            array_pop($parts);
        } else {
            $parts[] = $seg;
        }
    }
    $path = implode('/', $parts);
    return strpos($path, 'assets/images/') === 0 ? $path : null;
}

function kb_inner_html(DOMNode $node) {
    $html = '';
    foreach ($node->childNodes as $child) {
        $html .= $node->ownerDocument->saveHTML($child);
    }
    return $html;
}

/**
 * Render one article to HTML.
 * @return array ['html' => string, 'toc' => [['id', 'title', 'level']]]
 */
function kb_render_article(array $article) {
    $parser = new Parsedown();
    $parser->setSafeMode(true);
    $html = $parser->text($article['markdown']);

    $doc = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><div id="kb-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $xpath = new DOMXPath($doc);
    $root = $xpath->query('//div[@id="kb-root"]')->item(0);
    if (!$root) {
        return ['html' => '', 'toc' => []];
    }
    $kb = kb_load();

    // Headings: ids + table of contents (h2 and h3).
    $used = [];
    $toc = [];
    foreach ($xpath->query('.//h2|.//h3', $root) as $h) {
        $id = kb_heading_id($h->textContent, $used);
        $h->setAttribute('id', $id);
        $toc[] = ['id' => $id, 'title' => trim($h->textContent), 'level' => (int) substr($h->nodeName, 1)];
    }

    // Images: resolve the path; an image alone in a paragraph becomes a figure.
    foreach (iterator_to_array($root->getElementsByTagName('img')) as $img) {
        $src = kb_resolve_image($img->getAttribute('src'), $article['file']);
        if ($src === null) {
            $img->parentNode->removeChild($img);
            continue;
        }
        $img->setAttribute('src', $src);
        $img->setAttribute('loading', 'lazy');
        $img->setAttribute('decoding', 'async');
        $file = dirname(__DIR__) . '/' . $src;
        if (is_file($file) && ($size = @getimagesize($file))) {
            $img->setAttribute('width', (string) $size[0]);
            $img->setAttribute('height', (string) $size[1]);
            // Screenshots are captured at 2x: show them at their 1x size at most.
            $img->setAttribute('style', 'width: ' . (int) ceil($size[0] / 2) . 'px');
        }
        $caption = $img->getAttribute('title');
        $img->removeAttribute('title');

        $p = $img->parentNode;
        $alone = $p->nodeName === 'p' && trim($p->textContent) === '' && $p->getElementsByTagName('img')->length === 1;
        if (!$alone) {
            continue;
        }
        $figure = $doc->createElement('figure');
        $figure->setAttribute('class', 'kb-figure');
        $link = $doc->createElement('a');
        $link->setAttribute('href', $src);
        $link->setAttribute('class', 'kb-zoom');
        $link->setAttribute('aria-label', 'Enlarge image');
        $link->appendChild($img);
        $figure->appendChild($link);
        if ($caption !== '') {
            $figcaption = $doc->createElement('figcaption');
            $figcaption->appendChild($doc->createTextNode($caption));
            $figure->appendChild($figcaption);
        }
        $p->parentNode->replaceChild($figure, $p);
    }

    // Callouts: > [!NOTE] ...
    $labels = ['NOTE' => 'Note', 'TIP' => 'Tip', 'IMPORTANT' => 'Important', 'WARNING' => 'Warning', 'CAUTION' => 'Caution'];
    foreach (iterator_to_array($root->getElementsByTagName('blockquote')) as $bq) {
        $first = null;
        foreach ($bq->childNodes as $c) {
            if ($c instanceof DOMElement) { $first = $c; break; }
        }
        if (!$first || $first->nodeName !== 'p' || !$first->firstChild || $first->firstChild->nodeType !== XML_TEXT_NODE) {
            continue;
        }
        if (!preg_match('/^\s*\[!(NOTE|TIP|IMPORTANT|WARNING|CAUTION)\]\s*/', $first->firstChild->nodeValue, $m)) {
            continue;
        }
        $first->firstChild->nodeValue = substr($first->firstChild->nodeValue, strlen($m[0]));
        $type = strtolower($m[1]);
        $box = $doc->createElement('div');
        $box->setAttribute('class', 'kb-callout kb-callout-' . $type);
        $title = $doc->createElement('p');
        $title->setAttribute('class', 'kb-callout-title');
        $title->appendChild($doc->createTextNode($labels[$m[1]]));
        $box->appendChild($title);
        while ($bq->firstChild) {
            $box->appendChild($bq->firstChild);
        }
        // An empty first paragraph is left when the marker was on its own line.
        if (trim($first->textContent) === '' && $first->getElementsByTagName('*')->length === 0) {
            $box->removeChild($first);
        }
        $bq->parentNode->replaceChild($box, $bq);
    }

    // Links: other articles by file name, external links in a new tab.
    foreach (iterator_to_array($root->getElementsByTagName('a')) as $a) {
        $href = $a->getAttribute('href');
        if (preg_match('#^https?://#i', $href)) {
            $a->setAttribute('target', '_blank');
            $a->setAttribute('rel', 'noopener');
        } elseif (preg_match('#^(?:[\w./-]*/)?([\w-]+)\.md(?:\#([\w-]+))?$#', $href, $m)) {
            $slug = preg_replace('/^\d+-/', '', $m[1]);
            if (isset($kb['articles'][$slug])) {
                $a->setAttribute('href', kb_article_url($slug, $m[2] ?? ''));
            }
        }
    }

    // Tables scroll sideways on small screens.
    foreach (iterator_to_array($root->getElementsByTagName('table')) as $table) {
        $table->setAttribute('class', 'kb-table');
        $wrap = $doc->createElement('div');
        $wrap->setAttribute('class', 'kb-table-wrap');
        $table->parentNode->replaceChild($wrap, $table);
        $wrap->appendChild($table);
    }

    return ['html' => kb_inner_html($root), 'toc' => $toc];
}

/** Plain-text search index for all articles (used by the search box). */
function kb_search_index() {
    $kb = kb_load();
    $index = [];
    foreach ($kb['order'] as $slug) {
        $a = $kb['articles'][$slug];
        $md = $a['markdown'];
        preg_match_all('/^#{2,3}\s+(.+)$/m', $md, $hm);
        $text = preg_replace([
            '/!\[[^\]]*\]\([^)]*\)/',      // images
            '/\[([^\]]*)\]\([^)]*\)/',     // links -> text
            '/^\s*>\s*\[![A-Z]+\]/m',      // callout markers
            '/[#*_`>|]+/',                 // Markdown punctuation
            '/^\s*-{3,}\s*$/m',            // table rules
            '/\s+/',
        ], ['', '$1', '', ' ', ' ', ' '], $md);
        $index[] = [
            'slug' => $slug,
            'url' => kb_article_url($slug),
            'title' => $a['title'],
            'summary' => $a['summary'],
            'category' => $kb['categories'][$a['category']]['title'],
            'headings' => array_map('trim', $hm[1]),
            'text' => mb_substr(trim($text), 0, 4000),
        ];
    }
    return $index;
}

/** Inline SVG for a category icon name. */
function kb_icon($name) {
    $paths = [
        'rocket' => '<path d="M4.5 16.5c-1.5 1.3-2 5-2 5s3.7-.5 5-2c.7-.8.7-2.1-.1-2.9a2.2 2.2 0 0 0-2.9-.1z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.9A12.9 12.9 0 0 1 22 2c0 2.7-.8 7.5-6 11a22.4 22.4 0 0 1-4 2z"/><path d="M9 12H4s.6-3 2-4c1.6-1.1 5 0 5 0"/><path d="M12 15v5s3-.6 4-2c1.1-1.6 0-5 0-5"/>',
        'layout' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>',
        'chart' => '<path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/>',
        'clusters' => '<circle cx="7" cy="8" r="3"/><circle cx="17" cy="7" r="2"/><circle cx="15" cy="16" r="4"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'save' => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/>',
        'help' => '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
        'book' => '<path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>',
    ];
    $p = $paths[$name] ?? $paths['book'];
    return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
