<?php
/* One-time import: one "out of stock" product per leaf category, under the SaleBari stall.
   Safe to run again: a category that already has an active product is skipped. */
require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/stockout_products.php';
require __DIR__ . '/_chrome.php';
require_admin();

$report = null;
if (is_post()) {
    csrf_check();
    $stallId = (int) scalar("SELECT id FROM stalls WHERE LOWER(name) = 'salebari' ORDER BY id LIMIT 1");
    if (!$stallId) {
        $stallId = insert('stalls', [
            'slug' => unique_slug('stalls', 'salebari'), 'name' => 'SaleBari', 'category_id' => null,
            'city' => 'Dhaka', 'address' => null, 'phone' => null, 'description' => null, 'logo_emoji' => null,
            'verified' => 1, 'rating' => null, 'product_count' => 0, 'status' => 'active', 'sort_order' => 0,
            'created_at' => now(),
        ]);
    }
    $byPath = [];
    foreach (category_index() as $cid => $c) {
        $byPath[$c['path']] = $c['row'];
    }
    $report = ['added' => [], 'images' => [], 'skipped' => [], 'missing' => []];
    $list = [];
    foreach (stockout_products() as $path => [$en, $bn, $price, $img]) {
        $list[] = [$path, $en, $bn, $price, $img, true];    // only into an empty category
    }
    foreach (stockout_products_more() as [$path, $en, $bn, $price, $img]) {
        $list[] = [$path, $en, $bn, $price, $img, false];   // added even when the category has products
    }
    foreach ($list as [$path, $en, $bn, $price, $img, $onlyIfEmpty]) {
        $cat = $byPath[$path] ?? null;
        if (!$cat) { $report['missing'][] = $path; continue; }
        // already imported earlier without a picture: just add the picture
        $prev = row("SELECT id, images FROM products WHERE category_id = ? AND stall_id = ? AND title_en = ?", [$cat['id'], $stallId, $en]);
        if ($prev) {
            if ((json_decode((string) $prev['images'], true) ?: []) === []) {
                update('products', ['images' => json_encode([$img])], 'id = ?', [$prev['id']]);
                $report['images'][] = $path;
            } else {
                $report['skipped'][] = $path;
            }
            continue;
        }
        if ($onlyIfEmpty && (int) scalar("SELECT COUNT(*) FROM products WHERE category_id = ? AND status = 'active'", [$cat['id']]) > 0) {
            $report['skipped'][] = $path; continue;
        }
        insert('products', [
            'category_id' => (int) $cat['id'], 'stall_id' => $stallId, 'brand_id' => null,
            'title_en' => $en, 'title_bn' => $bn, 'meta_title' => null, 'meta_description' => null,
            'description_en' => $en . ' — currently out of stock at SaleBari. Message us on WhatsApp to ask when it will be available.',
            'description_bn' => $bn . ' — এই মুহূর্তে SaleBari-তে স্টকে নেই। কবে আসবে জানতে WhatsApp-এ মেসেজ দিন।',
            'price_display' => $price, 'price_num' => price_to_number($price),
            'condition_type' => null, 'city' => 'Dhaka',
            'stock_status' => 'out', 'stock_qty' => 0, 'specs' => null, 'status' => 'active', 'images' => json_encode([$img]),
            'slug' => unique_slug('products', slugify($en)),
            'sort_order' => (int) scalar('SELECT COUNT(*) FROM products'), 'created_at' => now(),
        ]);
        $report['added'][] = $path;
    }
    update('stalls', ['product_count' => (int) scalar("SELECT COUNT(*) FROM products WHERE stall_id = ? AND status = 'active'", [$stallId])], 'id = ?', [$stallId]);
}

admin_header('Import out-of-stock products');
?>
<h1>Import out-of-stock products</h1>
<p>Adds one out-of-stock product (SaleBari stall) to each of <?= count(stockout_products()) ?> leaf categories that have no active product yet, plus <?= count(stockout_products_more()) ?> more products for categories that get several. Products already imported are skipped.</p>
<?php if ($report): ?>
  <p><strong>Added:</strong> <?= count($report['added']) ?> · <strong>Pictures added:</strong> <?= count($report['images']) ?> · <strong>Skipped (already there):</strong> <?= count($report['skipped']) ?> · <strong>Category not found:</strong> <?= count($report['missing']) ?></p>
  <?php if ($report['missing']): ?><pre><?= e(implode("\n", $report['missing'])) ?></pre><?php endif; ?>
<?php else: ?>
  <form method="post"><?= csrf_field() ?><button type="submit">Run import</button></form>
<?php endif; ?>
<?php admin_footer();
