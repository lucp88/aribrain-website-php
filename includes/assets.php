<?php
/**
 * Versioned URLs for static assets, so browsers fetch a new copy after a deploy
 * instead of using an old cached one: assets/css/style.css?v=<modification time>.
 */
function asset_url($path) {
    $file = dirname(__DIR__) . '/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : null;
    return htmlspecialchars($path . ($version ? '?v=' . $version : ''));
}
