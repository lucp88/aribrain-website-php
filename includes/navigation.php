<?php
/**
 * Main navigation in the site header.
 *
 * Defined here (not in config/config.php) so changes are deployed with the code.
 * An item with 'children' is a dropdown on desktop and a labelled group in the
 * mobile menu. 'page' is the ?page= value used to mark the active item.
 */
$navItems = [
    ['title' => 'Product',   'page' => 'product',   'url' => 'index.php?page=product'],
    ['title' => 'Use Cases', 'page' => 'use-cases', 'url' => 'index.php?page=use-cases'],
    ['title' => 'Docs',      'page' => 'docs',      'url' => 'index.php?page=docs'],
    ['title' => 'Community', 'id' => 'community', 'children' => [
        ['title' => 'Forum', 'page' => 'forum', 'url' => 'index.php?page=forum', 'desc' => 'Ask questions, share answers'],
        ['title' => 'News',  'page' => 'blog',  'url' => 'index.php?page=blog',  'desc' => 'Releases and updates'],
    ]],
    ['title' => 'About', 'id' => 'about', 'children' => [
        ['title' => 'Team',         'page' => 'about',        'url' => 'index.php?page=about',        'desc' => 'The people behind ARIbrain'],
        ['title' => 'Publications', 'page' => 'publications', 'url' => 'index.php?page=publications', 'desc' => 'Papers and talks'],
    ]],
];

// Call to action on the right of the header.
$navCta = ['title' => 'Install', 'page' => 'install', 'url' => 'index.php?page=install'];

/** True when $item, or one of its children, is the current page. */
function nav_is_active(array $item, $currentPage) {
    if (isset($item['page']) && $item['page'] === $currentPage) {
        return true;
    }
    foreach ($item['children'] ?? [] as $child) {
        if ($child['page'] === $currentPage) {
            return true;
        }
    }
    return false;
}
