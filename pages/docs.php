<?php
// Knowledge base. Content lives in assets/docs/kb/ (Markdown); see includes/kb.php.
require_once __DIR__ . '/../includes/kb.php';

$kb = kb_load();
$requested = isset($_GET['article']) && is_string($_GET['article']) ? $_GET['article'] : '';
$article = $requested !== '' ? ($kb['articles'][$requested] ?? null) : null;
$notFound = $requested !== '' && $article === null;

if ($article) {
    $rendered = kb_render_article($article);
    $category = $kb['categories'][$article['category']];
    $pos = array_search($article['slug'], $kb['order'], true);
    $prev = $pos > 0 ? $kb['articles'][$kb['order'][$pos - 1]] : null;
    $next = $pos < count($kb['order']) - 1 ? $kb['articles'][$kb['order'][$pos + 1]] : null;
    $pageTitle = $article['title'] . ' – Docs';
    $pageDescription = $article['summary'] ?: null;
} else {
    $pageTitle = 'Docs';
    $pageDescription = 'How to use ARIbrain: tutorials, the interface, cluster and ROI analysis, export and troubleshooting.';
}

$searchIndex = kb_search_index();
$e = function ($s) { return htmlspecialchars($s, ENT_QUOTES); };

$searchBox = function ($id, $large = false) use ($e) { ?>
    <div class="kb-search<?php echo $large ? ' kb-search-lg' : ''; ?>" data-kb-search>
        <svg class="kb-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
        <label for="<?php echo $id; ?>" class="visually-hidden">Search the docs</label>
        <input type="search" id="<?php echo $id; ?>" placeholder="Search the docs" autocomplete="off"
               role="combobox" aria-expanded="false" aria-controls="<?php echo $id; ?>-results" aria-autocomplete="list">
        <kbd class="kb-search-key" aria-hidden="true">/</kbd>
        <ul class="kb-search-results" id="<?php echo $id; ?>-results" role="listbox" hidden></ul>
    </div>
<?php };

$navList = function () use ($kb, $article, $e) { ?>
    <?php foreach ($kb['categories'] as $cat): ?>
    <div class="kb-nav-group">
        <p class="kb-nav-heading"><?php echo $e($cat['title']); ?></p>
        <ul>
            <?php foreach ($cat['articles'] as $slug): $a = $kb['articles'][$slug]; $current = $article && $article['slug'] === $slug; ?>
            <li><a href="<?php echo $e(kb_article_url($slug)); ?>"<?php echo $current ? ' class="active" aria-current="page"' : ''; ?>><?php echo $e($a['title']); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endforeach; ?>
<?php };
?>

<?php if (!$article): ?>
<section class="kb-hero">
    <div class="container">
        <h1>ARIbrain Docs</h1>
        <p>Tutorials and reference for the ARIbrain desktop app, with screenshots of every step.</p>
        <?php $searchBox('kb-search-home', true); ?>
        <p class="kb-hero-popular">
            Popular:
            <a href="<?php echo $e(kb_article_url('first-analysis')); ?>">Your first analysis</a>
            <a href="<?php echo $e(kb_article_url('cluster-table')); ?>">Cluster table</a>
            <a href="<?php echo $e(kb_article_url('roi-analysis')); ?>">ROI analysis</a>
            <a href="<?php echo $e(kb_article_url('troubleshooting')); ?>">Troubleshooting</a>
        </p>
    </div>
</section>

<div class="container kb-home">
    <?php if ($notFound): ?>
    <div class="kb-callout kb-callout-warning kb-notfound">
        <p class="kb-callout-title">Page not found</p>
        <p>That article does not exist (any more). Search above or pick a topic below.</p>
    </div>
    <?php endif; ?>

    <div class="kb-start">
        <a class="kb-start-card" href="index.php?page=install">
            <span class="kb-start-step">1</span>
            <span><strong>Install ARIbrain</strong><span>Download the app for macOS, Windows or Linux.</span></span>
        </a>
        <a class="kb-start-card" href="<?php echo $e(kb_article_url('first-analysis')); ?>">
            <span class="kb-start-step">2</span>
            <span><strong>Run your first analysis</strong><span>From a statistical map to clusters with a TDP, in ten minutes.</span></span>
        </a>
        <a class="kb-start-card" href="<?php echo $e(kb_article_url('interface-overview')); ?>">
            <span class="kb-start-step">3</span>
            <span><strong>Learn the interface</strong><span>What every panel of the main window does.</span></span>
        </a>
    </div>

    <div class="kb-categories">
        <?php foreach ($kb['categories'] as $cat): ?>
        <section class="kb-category-card">
            <div class="kb-category-head">
                <span class="kb-category-icon"><?php echo kb_icon($cat['icon']); ?></span>
                <div>
                    <h2><?php echo $e($cat['title']); ?></h2>
                    <?php if ($cat['description'] !== ''): ?><p><?php echo $e($cat['description']); ?></p><?php endif; ?>
                </div>
            </div>
            <ul>
                <?php foreach ($cat['articles'] as $slug): ?>
                <li><a href="<?php echo $e(kb_article_url($slug)); ?>"><?php echo $e($kb['articles'][$slug]['title']); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php endforeach; ?>
    </div>

    <div class="kb-help-band">
        <div>
            <h2>Can't find what you need?</h2>
            <p>Ask other users and the developers on the forum, or report a bug on GitHub.</p>
        </div>
        <div class="kb-help-actions">
            <a class="btn btn-primary" href="index.php?page=forum">Ask on the forum</a>
            <a class="btn btn-outline" href="<?php echo GITHUB_URL; ?>/issues" target="_blank" rel="noopener">Report an issue</a>
        </div>
    </div>
</div>

<?php else: ?>
<div class="container kb-layout">
    <aside class="kb-sidebar" aria-label="Docs">
        <?php $searchBox('kb-search-side'); ?>
        <details class="kb-nav-mobile">
            <summary>Browse all topics</summary>
            <nav class="kb-nav"><?php $navList(); ?></nav>
        </details>
        <nav class="kb-nav kb-nav-desktop"><?php $navList(); ?></nav>
    </aside>

    <article class="kb-article">
        <nav class="kb-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php?page=docs">Docs</a>
            <span aria-hidden="true">/</span>
            <span><?php echo $e($category['title']); ?></span>
        </nav>
        <h1><?php echo $e($article['title']); ?></h1>
        <?php if ($article['summary'] !== ''): ?>
        <p class="kb-lead"><?php echo $e($article['summary']); ?></p>
        <?php endif; ?>

        <div class="kb-content">
            <?php echo $rendered['html']; ?>
        </div>

        <nav class="kb-pager" aria-label="Previous and next article">
            <?php if ($prev): ?>
            <a class="kb-pager-link kb-pager-prev" href="<?php echo $e(kb_article_url($prev['slug'])); ?>">
                <span>Previous</span><strong><?php echo $e($prev['title']); ?></strong>
            </a>
            <?php else: ?><span></span><?php endif; ?>
            <?php if ($next): ?>
            <a class="kb-pager-link kb-pager-next" href="<?php echo $e(kb_article_url($next['slug'])); ?>">
                <span>Next</span><strong><?php echo $e($next['title']); ?></strong>
            </a>
            <?php endif; ?>
        </nav>

        <p class="kb-article-help">
            Something unclear or missing? <a href="index.php?page=forum">Ask on the forum</a>.
        </p>
    </article>

    <?php if (count($rendered['toc']) > 1): ?>
    <aside class="kb-toc" aria-label="On this page">
        <p class="kb-toc-title">On this page</p>
        <ul>
            <?php foreach ($rendered['toc'] as $item): ?>
            <li class="kb-toc-l<?php echo $item['level']; ?>"><a href="#<?php echo $e($item['id']); ?>"><?php echo $e($item['title']); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </aside>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="kb-lightbox" hidden>
    <button type="button" class="kb-lightbox-close" aria-label="Close">&times;</button>
    <img src="" alt="">
</div>

<script type="application/json" id="kb-search-index"><?php
    echo json_encode($searchIndex, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
?></script>
<script src="<?php echo asset_url('assets/js/kb.js'); ?>" defer></script>
