<?php
require __DIR__ . '/../app/bootstrap.php';

$slug  = (string) input('slug', '');
$bid   = input_int('bid', 0);
$brand = $bid
    ? row('SELECT * FROM brands WHERE id = ?', [public_to_id($bid)])
    : ($slug ? row('SELECT * FROM brands WHERE slug = ?', [$slug]) : null);

if ($brand && $brand['review_status'] !== 'approved' && !can_preview($brand)) {
    $brand = null;
}
if (!$brand) {
    http_response_code(404);
} else {
    redirect_to_canonical(brand_url($brand));
}

$products = $brand ? rows(
    "SELECT * FROM products WHERE brand_id = ? AND status = 'active' ORDER BY id DESC",
    [$brand['id']]
) : [];

/* SEO + internal links */
$brandCats   = $brand ? categories_of_products('p.brand_id = ?', [$brand['id']]) : [];
$otherBrands = $brand ? rows("SELECT id, slug, name FROM brands WHERE id <> ? AND review_status = 'approved' ORDER BY id DESC LIMIT 10", [$brand['id']]) : [];
$seoName = $brand ? $brand['name'] . ($brand['location'] ? ' — ' . $brand['location'] : '') : '';
$seoDesc = $brand ? seo_clean(($brand['description'] ? seo_clean($brand['description'], 110) . ' ' : $brand['name'] . ' on SaleBari. ')
    . (count($products) ? 'See ' . count($products) . ' ' . (count($products) === 1 ? 'product' : 'products') . ', ' : '') . 'contact details and location.', 158) : '';
$brandLd = [];
if ($brand) {
    $brandLd = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => $brand['name'], 'url' => abs_url(brand_url($brand)),
        'logo' => $brand['logo_image'] ? abs_url(asset($brand['logo_image'])) : abs_url('/assets/og-default.png')];
    if ($brand['description']) $brandLd['description'] = seo_clean($brand['description'], 300);
    if ($brand['website']) $brandLd['sameAs'] = array_values(array_filter([$brand['website'], $brand['facebook'], $brand['instagram'], $brand['youtube'], $brand['linkedin']]));
    if ($brand['phone'] || $brand['mobile']) $brandLd['telephone'] = $brand['mobile'] ?: $brand['phone'];
    if ($brand['address'] || $brand['location']) $brandLd['address'] = array_filter(['@type' => 'PostalAddress', 'streetAddress' => $brand['address'], 'addressLocality' => $brand['location'], 'addressCountry' => 'BD']);
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $brand ? e($seoName) . ' — SaleBari' : 'Brand not found — SaleBari' ?></title>
<?php if ($brand): ?>
<?= seo_meta(['title' => $seoName . ' — SaleBari', 'description' => $seoDesc, 'url' => brand_url($brand), 'image' => $brand['logo_image'] ? asset($brand['logo_image']) : null]) ?>
<?= ld_script(ld_breadcrumb([['name' => 'Home', 'url' => base_path() . '/'], ['name' => 'Brands', 'url' => base_path() . '/brand/list/'], ['name' => $brand['name']]]), $brandLd) ?>
<?php else: ?>
<meta name="robots" content="noindex,follow">
<?php endif; ?>
<link rel="icon" type="image/svg+xml" href="<?= base_path() ?>/assets/favicon.svg">
<link rel="manifest" href="<?= base_path() ?>/manifest.webmanifest">
<link rel="apple-touch-icon" href="<?= base_path() ?>/assets/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,600&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_path() ?>/css/style.css?v=29">
</head>
<body>

<!-- ============ UTILITY BAR ============ -->
<div class="utility-bar">
  <div class="wrap utility-inner">
    <div class="utility-left">
      <span data-i18n="utility.location">📍 Serving all 64 districts</span>
      <span class="sep">•</span>
      <span data-i18n="utility.helpline">☎ +8801515286327</span><span class="util-num2">+8801644842785</span>
    </div>
    <div class="utility-right">
      <a href="<?= base_path() ?>/sell/" data-i18n="utility.sell">Sell on SaleBari</a>
      <span class="sep">•</span>
      <a href="<?= base_path() ?>/help/" data-i18n="utility.help">Help</a>
      <span class="sep">•</span>
      <button type="button" id="langToggle" class="lang-toggle">বাংলা</button>
    </div>
  </div>
</div>

<!-- ============ HEADER ============ -->
<header class="site-header">
  <div class="wrap header-inner">
    <a href="<?= base_path() ?>/index.html" class="logo">
      <svg class="logo-icon" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <text x="2" y="86" font-family="Fraunces, Georgia, serif" font-weight="900" font-size="80" fill="currentColor">S</text>
        <text x="44" y="98" font-family="Fraunces, Georgia, serif" font-weight="900" font-size="80" fill="currentColor">B</text>
        <line x1="90" y1="10" x2="38" y2="106" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
        <line x1="2" y1="110" x2="112" y2="110" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
      </svg>
      <span class="logo-word">Sale Bari</span>
    </a>

    <form class="search-bar" role="search">
      <select class="search-scope" aria-label="Category">
        <option data-i18n="search.scope.all">All stalls</option>
        <option data-i18n="cat.realestate">Real Estate</option>
        <option data-i18n="cat.carbike">Car &amp; Bike</option>
        <option data-i18n="cat.agro">Agro</option>
        <option data-i18n="cat.travels">Travels</option>
        <option data-i18n="cat.jobs">Jobs</option>
        <option data-i18n="cat.household">Household</option>
        <option data-i18n="cat.electronics">Electronics</option>
      </select>
      <input type="search" placeholder="Search for a product, brand or stall…" aria-label="Search" data-i18n-placeholder="search.placeholder">
      <button type="submit" aria-label="Search">
        <svg viewBox="0 0 24 24" width="20" height="20"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Zm6.4-1.6L21 20.5"/></svg>
      </button>
    </form>

    <div class="header-actions">
      <a href="<?= base_path() ?>/account/" class="icon-link">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>
        <span data-i18n="header.account">Account</span>
      </a>
      <a href="<?= base_path() ?>/sell/" class="icon-link sell-link">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M4 10 5 4h14l1 6M4 10a2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0M5 10v9h14v-9"/></svg>
        <span data-i18n="header.sell">Sell</span>
      </a>
      <a href="<?= base_path() ?>/wishlist/" class="icon-link wish-link" aria-label="Saved items">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2Z"/></svg>
        <span data-i18n="header.saved">Saved</span>
        <b class="cart-count wish-count" hidden>0</b>
      </a>
      <a href="<?= base_path() ?>/index.html#cart" class="icon-link cart-link">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M3 4h2l2.2 11.6a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L20 8H6"/><circle cx="9.5" cy="20" r="1.4" fill="currentColor"/><circle cx="17" cy="20" r="1.4" fill="currentColor"/></svg>
        <span data-i18n="header.cart">Cart</span>
        <b class="cart-count">0</b>
      </a>
      <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <nav class="category-nav" aria-label="Categories">
    <div class="wrap cat-nav-inner">
      <?= category_nav_html() ?>
      <a class="deals-tag" href="<?= base_path() ?>/index.html#deals" data-i18n="deals.tag">Today's Deals</a>
    </div>
  </nav>
</header>

<?php if (!$brand): ?>
<section class="section category-page">
  <div class="wrap">
    <nav class="breadcrumb"><a href="<?= base_path() ?>/index.html" data-i18n="nav.home">Home</a><span class="breadcrumb-sep">›</span><a href="<?= base_path() ?>/brand/list/">All Brands</a><span class="breadcrumb-sep">›</span><span class="breadcrumb-current">Not found</span></nav>
    <div class="listing-page-header">
      <h1 class="listing-page-title">Brand not found</h1>
    </div>
  </div>
</section>
<?php else: ?>
<section class="section category-page">
  <div class="wrap">
    <nav class="breadcrumb">
      <a href="<?= base_path() ?>/index.html" data-i18n="nav.home">Home</a><span class="breadcrumb-sep">›</span>
      <a href="<?= base_path() ?>/brand/list/">All Brands</a><span class="breadcrumb-sep">›</span>
      <span class="breadcrumb-current"><?= e($brand['name']) ?></span>
    </nav>

    <div class="brand-hero">
      <?php if ($brand['logo_image']): ?>
        <img class="brand-hero-logo" src="<?= e(asset($brand['logo_image'])) ?>" alt="<?= e($brand['name']) ?> logo">
      <?php endif; ?>
      <div>
        <h1 class="listing-page-title" style="margin:0"><?= e($brand['name']) ?></h1>
        <?php if ($brand['location']): ?>
          <p class="brand-hero-location">📍 <?= e($brand['location']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <?php
      $tel = function (?string $n): string { return preg_replace('/[^0-9+]/', '', (string) $n); };
      $mapEmbed = $brand['map_url'] && stripos($brand['map_url'], '/maps/embed') !== false;
      $mapQuery = trim(($brand['address'] ?: '') . ' ' . ($brand['location'] ?: ''));
      $mapLink  = $brand['map_url'] && !$mapEmbed
          ? $brand['map_url']
          : ($mapQuery !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery) : null);
      $socials = [
          'Facebook' => $brand['facebook'], 'Instagram' => $brand['instagram'], 'YouTube' => $brand['youtube'],
          'X / Twitter' => $brand['twitter'], 'LinkedIn' => $brand['linkedin'],
      ];
      $hasContact = $brand['address'] || $brand['website'] || $brand['mobile'] || $brand['phone'] || $brand['email'] || array_filter($socials) || $mapEmbed || $mapLink;
    ?>

    <?php if ($brand['description'] || $hasContact): ?>
      <div class="brand-detail">
        <div class="brand-about">
          <?php if ($brand['description']): ?>
            <h2>About <?= e($brand['name']) ?></h2>
            <div class="brand-about-body"><?= $brand['description'] ?></div>
          <?php endif; ?>
        </div>

        <?php if ($hasContact): ?>
          <aside class="brand-contact">
            <h3>Contact &amp; location</h3>
            <ul class="brand-contact-list">
              <?php if ($brand['address']): ?><li><span>📍</span><?= e($brand['address']) ?></li><?php endif; ?>
              <?php if ($brand['mobile']): ?><li><span>📱</span><a href="tel:<?= e($tel($brand['mobile'])) ?>"><?= e($brand['mobile']) ?></a></li><?php endif; ?>
              <?php if ($brand['phone']): ?><li><span>☎</span><a href="tel:<?= e($tel($brand['phone'])) ?>"><?= e($brand['phone']) ?></a></li><?php endif; ?>
              <?php if ($brand['email']): ?><li><span>✉</span><a href="mailto:<?= e($brand['email']) ?>"><?= e($brand['email']) ?></a></li><?php endif; ?>
              <?php if ($brand['website']): ?><li><span>🌐</span><a href="<?= e($brand['website']) ?>" target="_blank" rel="noopener nofollow"><?= e(preg_replace('~^https?://(www\.)?~i', '', rtrim($brand['website'], '/'))) ?></a></li><?php endif; ?>
            </ul>

            <?php if (array_filter($socials)): ?>
              <div class="brand-socials">
                <?php foreach ($socials as $label => $href): if (!$href) continue; ?>
                  <a href="<?= e($href) ?>" target="_blank" rel="noopener nofollow"><?= e($label) ?></a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if ($mapEmbed): ?>
              <iframe class="brand-map" src="<?= e($brand['map_url']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Map of <?= e($brand['name']) ?>"></iframe>
            <?php endif; ?>
            <?php if ($mapLink): ?>
              <a class="btn btn-ghost brand-map-btn" href="<?= e($mapLink) ?>" target="_blank" rel="noopener">View on Google Maps</a>
            <?php endif; ?>
          </aside>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <h2 class="brand-products-heading">Products from <?= e($brand['name']) ?></h2>
    <?php if (!$products): ?>
      <p class="listing-empty">No products from <?= e($brand['name']) ?> yet.</p>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $prod): $pimgs = json_decode((string) $prod['images'], true) ?: []; ?>
          <a class="product-card" href="<?= e(product_url($prod)) ?>" style="text-decoration:none;color:inherit;display:block">
            <div class="product-media grad-1">
              <?= stock_card_badge($prod) ?>
              <?php if ($pimgs): ?><img src="<?= e(asset($pimgs[0])) ?>" alt="<?= e($prod['title_en']) ?>" width="400" height="300" loading="lazy"><?php else: ?><span>🛒</span><?php endif; ?>
            </div>
            <div class="product-body">
              <h3 class="product-title"><?= e($prod['title_en']) ?></h3>
              <?php if ($prod['price_display']): ?><div class="product-price"><span class="price-tag"><?= e($prod['price_display']) ?></span></div><?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <section class="seo-block seo-links">
      <?php if ($brandCats): ?>
        <h2>Shop <?= e($brand['name']) ?> by category</h2>
        <div class="chip-row"><?php foreach ($brandCats as $bc): ?><a class="chip" href="<?= e(category_url($bc)) ?>"><?= e($bc['name_en']) ?></a><?php endforeach; ?></div>
      <?php endif; ?>
      <?php if ($otherBrands): ?>
        <h2>Other brands</h2>
        <div class="chip-row"><?php foreach ($otherBrands as $ob): ?><a class="chip" href="<?= e(brand_url($ob)) ?>"><?= e($ob['name']) ?></a><?php endforeach; ?><a class="chip" href="<?= base_path() ?>/brand/list/">All brands →</a></div>
      <?php endif; ?>
    </section>
  </div>
</section>
<?= brand_guide_html($brand, $brandCats, count($products)) ?>
<?php endif; ?>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="wrap footer-inner">
    <div class="footer-col footer-brand">
      <a href="<?= base_path() ?>/index.html" class="logo logo-footer">
        <svg class="logo-icon" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <text x="2" y="86" font-family="Fraunces, Georgia, serif" font-weight="900" font-size="80" fill="currentColor">S</text>
          <text x="44" y="98" font-family="Fraunces, Georgia, serif" font-weight="900" font-size="80" fill="currentColor">B</text>
          <line x1="90" y1="10" x2="38" y2="106" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
          <line x1="2" y1="110" x2="112" y2="110" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
        </svg>
        <span class="logo-word">Sale Bari</span>
      </a>
      <p data-i18n="footer.brandDesc">Bangladesh's digital bazaar — verified stalls, instant price comparison, one address for everything you need.</p>
      <div class="social-row">
        <a href="https://www.facebook.com/thesalebari" target="_blank" rel="noopener" aria-label="SaleBari on Facebook" title="Facebook">f</a>
        <a href="https://www.linkedin.com/company/sale-bari/" target="_blank" rel="noopener" aria-label="SaleBari on LinkedIn" title="LinkedIn"><b>in</b></a>
      </div>
    </div>
    <div class="footer-col">
      <h4 data-i18n="footer.shop">Shop</h4>
      <a href="<?= base_path() ?>/stall/list/" data-i18n="footer.allStalls">All stalls</a>
      <a href="<?= base_path() ?>/market/list/" data-i18n="footer.shoppingMall">Shopping Mall</a>
      <a href="<?= base_path() ?>/index.html#deals" data-i18n="deals.tag">Today's Deals</a>
      <a href="<?= base_path() ?>/real-estate/" data-i18n="cat.realestate">Real Estate</a>
      <a href="<?= base_path() ?>/brand/list/" data-i18n="footer.brands">Brands</a>
      <a href="<?= base_path() ?>/blog.php" data-i18n="footer.blog">Blog</a>
      <a href="<?= base_path() ?>/guides/" data-i18n="footer.guides">Guides</a>
    </div>
    <div class="footer-col">
      <h4 data-i18n="footer.forSellers">For Sellers</h4>
      <a href="<?= base_path() ?>/sell/" data-i18n="footer.startSelling">Start selling</a>
      <a href="<?= base_path() ?>/package.html" data-i18n="footer.package">Package</a>
      <a href="/help/#how-it-works" data-i18n="footer.howItWorks">How it works</a>
      <a href="/package.html" data-i18n="footer.sellerFees">Seller fees</a>
      <a href="/success-stories/" data-i18n="footer.successStories">Success stories</a>
    </div>
    <div class="footer-col">
      <h4 data-i18n="utility.help">Help</h4>
      <a href="/help/#contact" data-i18n="footer.contactUs">Contact us</a>
      <a href="/help/#faq" data-i18n="footer.faq">FAQ</a>
      <a href="/return-and-refund-policy/" data-i18n="footer.returnPolicy">Return &amp; refund policy</a>
      <a href="/track-order/" data-i18n="footer.trackOrder">Track an order</a>
    </div>
    <div class="footer-col">
      <h4 data-i18n="footer.getInTouch">Get in touch</h4>
      <p class="footer-phone">☎ <a href="tel:+8801515286327">+880 1515-286327</a> <a class="ft-wa" href="https://wa.me/8801515286327" target="_blank" rel="noopener">WhatsApp</a></p>
      <p class="footer-phone">☎ <a href="tel:+8801644842785">+880 1644-842785</a> <a class="ft-wa" href="https://wa.me/8801644842785" target="_blank" rel="noopener">WhatsApp</a></p>
      <p>salebarirealestate@gmail.com</p>
    </div>
  </div>

  <div class="wrap"><?= footer_categories_html() ?></div>
  <div class="wrap footer-bottom">
    <div class="footer-badges">
      <span data-i18n="footer.badgeSsl">✓ SSL Secured</span>
      <span data-i18n="footer.badgeVerified">✓ Verified Sellers</span>
      <span data-i18n="footer.badgeBuyer">✓ Buyer Protection</span>
    </div>
    <div class="footer-pay">bKash · Nagad · Rocket · Visa · Mastercard · COD</div>
  </div>
  <div class="wrap footer-legal">
    <p data-i18n="footer.copyright">© 2026 SaleBari.com — All rights reserved.</p>
    <div class="legal-links">
      <a href="/privacy.php" data-i18n="footer.privacy">Privacy Policy</a>
      <a href="#" data-i18n="footer.terms">Terms of Service</a>
      <a href="/sitemap_index.xml" data-i18n="footer.sitemap">Sitemap</a>
    </div>
  </div>
</footer>

<button class="scroll-top" aria-label="Scroll to top">↑</button>

<script src="<?= base_path() ?>/api/category-urls.php"></script>
<script src="<?= base_path() ?>/js/nav-data.js?v=4"></script>
<script src="<?= base_path() ?>/js/catalog-data.js?v=4"></script>
<script src="<?= base_path() ?>/js/main.js?v=10"></script>
<script src="<?= base_path() ?>/api/tracking-config.php"></script>
<script src="<?= base_path() ?>/js/tracking.js?v=1"></script>
</body>
</html>
