<?php
require __DIR__ . '/../../app/bootstrap.php';

$malls = rows('SELECT * FROM malls ORDER BY city_name_en, sort_order');
$byCity = [];
foreach ($malls as $m) {
    $byCity[$m['city_name_en']][] = $m;
}
$totalMalls = count($malls);
$totalCities = count($byCity);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Malls in Bangladesh — Directory by City — SaleBari</title>
<?= seo_meta([
    'title'       => 'Shopping Malls in Bangladesh — Directory by City — SaleBari',
    'description' => 'Browse ' . $totalMalls . ' shopping malls in ' . $totalCities . ' ' . ($totalCities === 1 ? 'city' : 'cities') . ' across Bangladesh: addresses, opening days and the stalls inside each mall.',
    'url'         => base_path() . '/market/list/',
]) ?>
<?= ld_script(ld_breadcrumb([['name' => 'Home', 'url' => base_path() . '/'], ['name' => 'Shopping Malls']])) ?>
<link rel="icon" type="image/svg+xml" href="../../assets/favicon.svg">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,600&family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../css/style.css?v=26">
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
      <a href="../../sell/" data-i18n="utility.sell">Sell on SaleBari</a>
      <span class="sep">•</span>
      <a href="/help/" data-i18n="utility.help">Help</a>
      <span class="sep">•</span>
      <button type="button" id="langToggle" class="lang-toggle">বাংলা</button>
    </div>
  </div>
</div>

<!-- ============ HEADER ============ -->
<header class="site-header">
  <div class="wrap header-inner">
    <a href="../../index.html" class="logo">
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
      <a href="../../account/" class="icon-link">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg>
        <span data-i18n="header.account">Account</span>
      </a>
      <a href="../../sell/" class="icon-link sell-link">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M4 10 5 4h14l1 6M4 10a2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0 2 2 0 0 0 4 0M5 10v9h14v-9"/></svg>
        <span data-i18n="header.sell">Sell</span>
      </a>
      <a href="../../wishlist/" class="icon-link wish-link" aria-label="Saved items">
        <svg viewBox="0 0 24 24" width="22" height="22"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2Z"/></svg>
        <span data-i18n="header.saved">Saved</span>
        <b class="cart-count wish-count" hidden>0</b>
      </a>
      <a href="../../index.html#cart" class="icon-link cart-link">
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
      <a class="deals-tag" href="../../index.html#deals" data-i18n="deals.tag">Today's Deals</a>
    </div>
  </nav>
</header>

<!-- ============ SHOPPING MALLS ============ -->
<section class="section category-page">
  <div class="wrap">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../../index.html" data-i18n="nav.home">Home</a>
      <span class="breadcrumb-sep">›</span>
      <span class="breadcrumb-current" data-i18n="market.title">Shopping Malls</span>
    </nav>

    <header class="market-list-header">
      <h1 class="stall-page-title" data-i18n="market.title">Shopping Malls</h1>
      <div class="market-list-stats">
        <p class="market-stat-badge"><?= $totalMalls ?> <span data-i18n="market.stat.malls">malls</span></p>
        <p class="market-stat-badge"><?= $totalCities ?> <span data-i18n="market.stat.cities">cities</span></p>
      </div>
      <div class="market-list-search-wrap">
        <input type="search" id="marketSearch" class="market-list-search" placeholder="Search by name, city or area…" autocomplete="off" aria-label="Search shopping malls">
      </div>
    </header>

    <?php if (!$malls): ?>
      <p class="listing-empty">No shopping malls added yet.</p>
    <?php else: ?>
      <div id="marketSections">
        <?php $colorIndex = 0; foreach ($byCity as $city => $cityMalls): ?>
          <section class="market-city-section">
            <div class="market-city-heading">
              <h2><?= e($city) ?></h2>
              <span class="market-city-count"><?= count($cityMalls) ?></span>
            </div>
            <div class="market-grid">
              <?php foreach ($cityMalls as $m): ?>
                <a class="market-card" href="<?= e(mall_url($m)) ?>" data-search="<?= e(mb_strtolower($m['name'] . ' ' . $m['description_en'])) ?>">
                  <div class="market-card-icon c<?= ($colorIndex++ % 8) + 1 ?>">
                    <?php if ($m['logo_image']): ?>
                      <img src="<?= e(asset($m['logo_image'])) ?>" alt="">
                    <?php else: ?>
                      🏬
                    <?php endif; ?>
                  </div>
                  <div class="market-card-body">
                    <span class="market-card-name"><?= e($m['name']) ?></span>
                    <div class="market-card-meta"><span><?= e($m['description_en'] ?? '') ?></span></div>
                    <?php if ($m['closed_day']): ?>
                      <span class="market-card-offday">Closed <?= e($m['closed_day']) ?></span>
                    <?php endif; ?>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= directory_guide_html('mall') ?>
<section class="section">
  <div class="wrap seo-block seo-links">
    <h2>Shop by category</h2>
    <p>Find stalls inside these malls, or browse by category to compare prices across Bangladesh.</p>
    <?= seo_category_chips_html(3) ?>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="wrap footer-inner">
    <div class="footer-col footer-brand">
      <a href="../../index.html" class="logo logo-footer">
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
      <a href="../../stall/list/" data-i18n="footer.allStalls">All stalls</a>
      <a href="./" data-i18n="footer.shoppingMall">Shopping Mall</a>
      <a href="../../index.html#deals" data-i18n="deals.tag">Today's Deals</a>
      <a href="<?= base_path() ?>/real-estate/" data-i18n="cat.realestate">Real Estate</a>
      <a href="../../brand/list/" data-i18n="footer.brands">Brands</a>
      <a href="../../blog.php" data-i18n="footer.blog">Blog</a>
      <a href="../../guides/" data-i18n="footer.guides">Guides</a>
    </div>
    <div class="footer-col">
      <h4 data-i18n="footer.forSellers">For Sellers</h4>
      <a href="../../sell/" data-i18n="footer.startSelling">Start selling</a>
      <a href="../../package.html" data-i18n="footer.package">Package</a>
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

<script src="../../api/category-urls.php"></script>
<script src="../../js/nav-data.js?v=4"></script>
<script src="../../js/catalog-data.js?v=4"></script>
<script src="../../js/main.js?v=10"></script>
<script src="../../api/tracking-config.php"></script>
<script src="../../js/tracking.js?v=1"></script>
<script>
  var searchInput = document.getElementById('marketSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      var term = searchInput.value.trim().toLowerCase();
      document.querySelectorAll('.market-city-section').forEach(function (section) {
        var visibleCount = 0;
        section.querySelectorAll('.market-card').forEach(function (card) {
          var match = !term || card.getAttribute('data-search').indexOf(term) !== -1;
          card.style.display = match ? '' : 'none';
          if (match) visibleCount++;
        });
        section.hidden = visibleCount === 0;
      });
    });
  }
</script>
</body>
</html>
