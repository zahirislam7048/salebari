<?php
/* Local testing only:  php -S 127.0.0.1:8000 dev-router.php
   Mirrors the pretty-URL rewrite rules in .htaccess for PHP's built-in server. */
$path  = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$rules = [
    ['#^/details/(?:[^/]*-)?([0-9]+)/?$#',   '/product.php',      'pid'],
    ['#^/stall/(?:[^/]*-)?([0-9]{4,})/?$#',  '/stall/show.php',   'sid'],
    ['#^/market/(?:[^/]*-)?([0-9]{4,})/?$#', '/market/show.php',  'mid'],
    ['#^/brand/(?:[^/]*-)?([0-9]{4,})/?$#',  '/brand/show.php',   'bid'],
];
foreach ($rules as [$re, $target, $param]) {
    if (preg_match($re, $path, $m)) {
        $_GET[$param] = $m[1];
        $_REQUEST[$param] = $m[1];
        $_SERVER['SCRIPT_NAME'] = $target;
        $_SERVER['SCRIPT_FILENAME'] = __DIR__ . $target;
        chdir(__DIR__ . dirname($target));
        require __DIR__ . $target;
        return true;
    }
}

/* www -> bare domain, and the old WordPress addresses (mirrors .htaccess) */
$host = (string) ($_SERVER['HTTP_HOST'] ?? '');
if (stripos($host, 'www.') === 0) {
    header('Location: http://' . substr($host, 4) . $_SERVER['REQUEST_URI'], true, 301);
    return true;
}
$legacyRules = [
    ['#^/product-category/(.*)$#', 'cat'], ['#^/product/(.*)$#', 'product'],
    ['#^/(shop|cart|checkout|my-account|compare)(?:/.*)?$#', null], ['#^/(?:category|tag)/#', 'blog'],
];
foreach ($legacyRules as [$re, $t]) {
    if (preg_match($re, $path, $lm)) {
        if (in_array($t, ['cat', 'product'], true)) { $_GET['t'] = $t; $_GET['p'] = $lm[1]; }
        elseif ($t === 'blog') { $_GET['t'] = 'blog'; }
        else { $_GET['t'] = $lm[1]; }
        $_SERVER['SCRIPT_NAME'] = '/legacy.php';
        chdir(__DIR__);
        require __DIR__ . '/legacy.php';
        return true;
    }
}
if (preg_match('#^/(?:wp-admin|wp-login\.php|wp-content|wp-includes|wp-json|xmlrpc\.php|feed|comments)(?:/.*)?$#', $path)) {
    http_response_code(410);
    return true;
}

/* Property landing pages */
if ($path === '/property-for-sale/' || $path === '/property-for-sale') {
    $_SERVER['SCRIPT_NAME'] = '/property.php';
    chdir(__DIR__);
    require __DIR__ . '/property.php';
    return true;
}
if (preg_match('#^/(flat|apartment|land)-for-sale(?:-in-([a-z0-9-]+))?/?$#', $path, $pm)) {
    $_GET['t'] = $pm[1];
    if (!empty($pm[2])) { $_GET['c'] = $pm[2]; }
    $_SERVER['SCRIPT_NAME'] = '/property.php';
    chdir(__DIR__);
    require __DIR__ . '/property.php';
    return true;
}

if (preg_match('#^/blog/?$#', $path)) { header('Location: /blog.php', true, 301); return true; }
if (preg_match('#^/guides/?$#', $path)) {
    $_SERVER['SCRIPT_NAME'] = '/guide.php';
    chdir(__DIR__);
    require __DIR__ . '/guide.php';
    return true;
}
if (preg_match('#^/guides/([a-z0-9-]+)/?$#', $path, $gm)) {
    $_GET['g'] = $gm[1];
    $_SERVER['SCRIPT_NAME'] = '/guide.php';
    chdir(__DIR__);
    require __DIR__ . '/guide.php';
    return true;
}
if (preg_match('#^/tools/([a-z0-9-]+)/?$#', $path, $tm)) {
    $_GET['t'] = $tm[1];
    $_SERVER['SCRIPT_NAME'] = '/tool.php';
    chdir(__DIR__);
    require __DIR__ . '/tool.php';
    return true;
}
if (preg_match('#^/compare-locations/?$#', $path)) {
    $_SERVER['SCRIPT_NAME'] = '/property-compare.php';
    chdir(__DIR__);
    require __DIR__ . '/property-compare.php';
    return true;
}
if (preg_match('#^/compare-locations/([a-z0-9]+)-vs-([a-z0-9]+)/?$#', $path, $cm)) {
    $_GET['a'] = $cm[1];
    $_GET['b'] = $cm[2];
    $_SERVER['SCRIPT_NAME'] = '/property-compare.php';
    chdir(__DIR__);
    require __DIR__ . '/property-compare.php';
    return true;
}
if (preg_match('#^/([a-z0-9-]+-for-sale[a-z0-9-]*)/?$#', $path, $zm)) {
    $_GET['s'] = $zm[1];
    $_SERVER['SCRIPT_NAME'] = '/property-size.php';
    chdir(__DIR__);
    require __DIR__ . '/property-size.php';
    return true;
}

/* Product feed */
if ($path === '/product-feed.xml') {
    $_SERVER['SCRIPT_NAME'] = '/product-feed.php';
    chdir(__DIR__);
    require __DIR__ . '/product-feed.php';
    return true;
}

/* Sitemaps */
if (preg_match('#^/sitemap(?:_index|-([a-z]+))?\.xml$#', $path, $sm)) {
    $_GET['type'] = $sm[1] ?? 'index';
    $_SERVER['SCRIPT_NAME'] = '/sitemap.php';
    chdir(__DIR__);
    require __DIR__ . '/sitemap.php';
    return true;
}

/* Old category/listing links and clean category paths (mirrors the .htaccess rules). */
$q = $_GET;
if ($path === '/category.html' && (isset($q['cat']) || isset($q['sub']))) {
    $_GET['legacy'] = $q['cat'] ?? $q['sub'];
    $_SERVER['SCRIPT_NAME'] = '/catalog.php';
    chdir(__DIR__);
    require __DIR__ . '/catalog.php';
    return true;
}
if ($path === '/listing.html' && isset($q['item'])) {
    $_GET['legacy'] = $q['item'];
    $_SERVER['SCRIPT_NAME'] = '/catalog.php';
    chdir(__DIR__);
    require __DIR__ . '/catalog.php';
    return true;
}
if (!file_exists(__DIR__ . $path) && preg_match('#^/([a-z0-9-]+)(?:/([a-z0-9-]+))?(?:/([a-z0-9-]+))?(?:/([a-z0-9-]+))?/?$#', $path, $m)) {
    foreach ([1 => 'c1', 2 => 'c2', 3 => 'c3', 4 => 'c4'] as $i => $k) {
        if (!empty($m[$i])) {
            $_GET[$k] = $m[$i];
        }
    }
    $_SERVER['SCRIPT_NAME'] = '/catalog.php';
    chdir(__DIR__);
    require __DIR__ . '/catalog.php';
    return true;
}
return false;
