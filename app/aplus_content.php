<?php
/* A+ content: a rich "From SaleBari" section on a product page, in the spirit of Amazon A+.
   Keyed by the product's English title, so it survives id and slug changes between environments.
   Modules (rendered in order):
     hero     : wide banner image + headline
     features : 3–4 icon tiles
     split    : image beside text (alternating left / right)
     compare  : comparison table; the first column is this product, rows link where useful
     specs    : key–value table
     steps    : numbered care / setup steps
     faq      : questions and answers (also exported as FAQPage schema)
   Every text is [English, বাংলা]. Images live in assets/aplus/<folder>/ and are illustrations,
   labelled as such in the image itself. */

function aplus_content(): array
{
    return [
        'Segun Wood Double Bed 6x7 ft' => [
            'folder' => 'segun-wood-double-bed',
            'modules' => [
                ['type' => 'hero', 'img' => 'hero.webp',
                 'alt' => ['Solid Segun (teak) wood double bed, 6 by 7 feet', 'খাঁটি সেগুন কাঠের ডাবল খাট, ৬ × ৭ ফুট'],
                 'title' => ['A bed you buy once', 'একবার কিনলেই যথেষ্ট'],
                 'text' => ['Solid Segun (teak) wood, seasoned before it is cut, joined with mortise and tenon joints and finished in the polish you choose. Made for a 6 × 7 ft king-size mattress.',
                            'কাটার আগে শুকানো খাঁটি সেগুন কাঠ, খাঁজ-জোড়ে বানানো, আর আপনার পছন্দের পালিশে শেষ করা। ৬ × ৭ ফুট কিং সাইজ ম্যাট্রেসের জন্য তৈরি।']],

                ['type' => 'features', 'items' => [
                    ['🪵', ['Solid Segun wood', 'খাঁটি সেগুন কাঠ'], ['Frame, headboard and legs in solid teak, not board or veneer.', 'ফ্রেম, মাথার দিক আর পায়া খাঁটি সেগুনের, বোর্ড বা ভিনিয়ার নয়।']],
                    ['🐜', ['Resists termites', 'উইপোকা প্রতিরোধী'], ['Teak\'s natural oils make it far less attractive to termites and damp.', 'সেগুনের প্রাকৃতিক তেলের কারণে উইপোকা আর স্যাঁতসেঁতে ভাব কম ধরে।']],
                    ['🔩', ['Opens for moving', 'খুলে সরানো যায়'], ['Bolted joints let it come apart for stairs and house moves.', 'নাট-বোল্টের জোড়, তাই সিঁড়ি আর বাসা বদলের সময় খোলা যায়।']],
                    ['🎨', ['Your polish, your colour', 'পছন্দের পালিশ ও রং'], ['Lacquer or PU polish in natural, walnut or dark shades.', 'ন্যাচারাল, ওয়ালনাট বা গাঢ় রঙে ল্যাকার বা পিইউ পালিশ।']],
                ]],

                ['type' => 'split', 'img' => 'grain.webp', 'side' => 'left',
                 'alt' => ['Close-up of teak wood grain', 'সেগুন কাঠের আঁশের কাছ থেকে দেখা'],
                 'title' => ['Why Segun wood?', 'কেন সেগুন কাঠ?'],
                 'text' => ['Segun (teak) is one of the most stable hardwoods used for furniture in Bangladesh. Its tight grain and natural oil help it resist warping in the humid monsoon, and it keeps its strength for decades with basic care. It is heavier and costs more than Gamari or Mahogany, which is why it is the usual choice for a bed you will keep for a lifetime.',
                            'সেগুন বাংলাদেশে আসবাবে ব্যবহৃত সবচেয়ে স্থিতিশীল শক্ত কাঠের একটি। ঘন আঁশ আর প্রাকৃতিক তেলের কারণে বর্ষার আর্দ্রতায় সহজে বাঁকে না, আর সাধারণ যত্নে কয়েক দশক মজবুত থাকে। গামারি বা মেহগনির চেয়ে ভারী আর দামি, তাই সারাজীবন রাখার খাটে সাধারণত সেগুনই বাছা হয়।'],
                 'link' => ['/guides/solid-wood-vs-board-furniture/', ['Solid wood vs board: full comparison', 'খাঁটি কাঠ বনাম বোর্ড: পুরো তুলনা']]],

                ['type' => 'split', 'img' => 'joints.webp', 'side' => 'right',
                 'alt' => ['Mortise and tenon joint with a bolt', 'বোল্টসহ খাঁজ-জোড়'],
                 'title' => ['Joints that do not loosen', 'জোড় ঢিলা হয় না'],
                 'text' => ['The side rails sit in mortise and tenon joints and are held with steel bolts, so the bed stays silent and square, and can be taken apart and put back without damage. Ask the seller to show the joints and the thickness of the rails before you pay.',
                            'পাশের কাঠগুলো খাঁজ-জোড়ে বসানো আর স্টিলের বোল্টে আটকানো, তাই খাট শব্দ করে না, সোজা থাকে, আর ক্ষতি ছাড়া খোলা ও লাগানো যায়। টাকা দেওয়ার আগে বিক্রেতাকে জোড় আর কাঠের পুরুত্ব দেখাতে বলুন।']],

                ['type' => 'split', 'img' => 'size.webp', 'side' => 'left',
                 'alt' => ['Bed size diagram, 6 by 7 feet', 'খাটের মাপের নকশা, ৬ × ৭ ফুট'],
                 'title' => ['Will it fit your room?', 'আপনার ঘরে কি ধরবে?'],
                 'text' => ['The inside of the frame takes a 6 × 7 ft (72 × 84 in) mattress. The outside is a few inches larger on every side because of the frame and headboard, so leave about 2 ft (60 cm) of walking space on the sides and foot of the bed. Measure your door and stair turns too; the bed comes apart if needed.',
                            'ফ্রেমের ভেতরে ৬ × ৭ ফুট (৭২ × ৮৪ ইঞ্চি) ম্যাট্রেস বসে। ফ্রেম আর মাথার দিকের কারণে বাইরের মাপ চারদিকে কয়েক ইঞ্চি বেশি, তাই খাটের দুই পাশে আর পায়ের দিকে প্রায় ২ ফুট (৬০ সেমি) হাঁটার জায়গা রাখুন। দরজা আর সিঁড়ির বাঁকও মাপুন; দরকার হলে খাট খোলা যায়।'],
                 'link' => ['/guides/how-to-choose-a-mattress/#sizes', ['Which mattress fits a 6 × 7 ft bed', '৬ × ৭ ফুট খাটে কোন ম্যাট্রেস']]],

                ['type' => 'split', 'img' => 'finish.webp', 'side' => 'right',
                 'alt' => ['Polish colour options: walnut, natural teak, dark chocolate', 'পালিশের রং: ওয়ালনাট, ন্যাচারাল, ডার্ক চকলেট'],
                 'title' => ['Choose the finish', 'ফিনিশ বেছে নিন'],
                 'text' => ['Lacquer polish gives a classic shine and is easy to touch up. PU polish is harder, resists water marks and scratches better, and costs more. Both come in natural teak, walnut or dark shades.',
                            'ল্যাকার পালিশে ক্লাসিক চকচকে ভাব আসে আর মেরামত সহজ। পিইউ পালিশ বেশি শক্ত, পানির দাগ আর আঁচড় ভালো ঠেকায়, দামও বেশি। দুটোই ন্যাচারাল, ওয়ালনাট বা গাঢ় রঙে পাওয়া যায়।']],

                ['type' => 'compare',
                 'title' => ['How does it compare?', 'অন্যগুলোর সাথে তুলনা'],
                 'cols' => [['Segun (this bed)', 'সেগুন (এই খাট)'], ['Gamari / Mahogany', 'গামারি / মেহগনি'], ['Board (MDF / particle)', 'বোর্ড (MDF / পার্টিকেল)']],
                 'rows' => [
                    [['Lifespan (approx.)', 'আয়ু (আনুমানিক)'], ['30+ years', '৩০+ বছর'], ['15–20 years', '১৫–২০ বছর'], ['5–8 years', '৫–৮ বছর']],
                    [['Termites and damp', 'উইপোকা ও আর্দ্রতা'], ['Strong resistance', 'ভালো প্রতিরোধ'], ['Needs treatment', 'ট্রিটমেন্ট লাগে'], ['Swells if wet', 'ভিজলে ফোলে']],
                    [['Can be repaired / repolished', 'মেরামত / নতুন পালিশ'], ['Yes, many times', 'হ্যাঁ, বহুবার'], ['Yes', 'হ্যাঁ'], ['Rarely', 'কদাচিৎ']],
                    [['Weight', 'ওজন'], ['Heavy', 'ভারী'], ['Medium', 'মাঝারি'], ['Light', 'হালকা']],
                    [['Price', 'দাম'], ['Highest', 'সবচেয়ে বেশি'], ['Medium', 'মাঝারি'], ['Lowest', 'সবচেয়ে কম']],
                 ],
                 'link' => ['/household/furniture/bed/', ['See all beds on SaleBari', 'সেলবাড়ির সব খাট দেখুন']]],

                ['type' => 'specs',
                 'title' => ['Specifications', 'বিস্তারিত বৈশিষ্ট্য'],
                 'rows' => [
                    [['Material', 'উপকরণ'], ['Solid Segun (teak) wood', 'খাঁটি সেগুন কাঠ']],
                    [['Mattress size', 'ম্যাট্রেসের মাপ'], ['6 × 7 ft (72 × 84 in), king', '৬ × ৭ ফুট (৭২ × ৮৪ ইঞ্চি), কিং']],
                    [['Joinery', 'জোড়'], ['Mortise and tenon with steel bolts', 'খাঁজ-জোড়, স্টিলের বোল্টসহ']],
                    [['Base', 'নিচের অংশ'], ['Wooden slats or a solid board base (ask the seller)', 'কাঠের স্ল্যাট বা পুরো বোর্ড (বিক্রেতাকে জিজ্ঞাসা করুন)']],
                    [['Finish', 'ফিনিশ'], ['Lacquer or PU polish', 'ল্যাকার বা পিইউ পালিশ']],
                    [['Assembly', 'জোড়া লাগানো'], ['Comes apart; assembled at your home', 'খোলা যায়; বাসায় লাগিয়ে দেওয়া হয়']],
                    [['Mattress', 'ম্যাট্রেস'], ['Not included', 'সঙ্গে নেই']],
                 ]],

                ['type' => 'steps',
                 'title' => ['Care that keeps it new', 'নতুনের মতো রাখার যত্ন'],
                 'items' => [
                    ['Dust with a soft dry cloth; wipe spills at once with a damp cloth and dry it.', 'নরম শুকনো কাপড়ে ধুলা মুছুন; কিছু পড়লে সাথে সাথে ভেজা কাপড়ে মুছে শুকিয়ে নিন।'],
                    ['Keep the bed a few inches from a damp wall and out of direct sun.', 'খাট স্যাঁতসেঁতে দেয়াল থেকে কয়েক ইঞ্চি দূরে আর সরাসরি রোদ থেকে আড়ালে রাখুন।'],
                    ['Tighten the bolts once a year, or if the bed starts to creak.', 'বছরে একবার, বা খাট শব্দ করলে, বোল্ট টাইট করুন।'],
                    ['Repolish every few years to bring the shine back.', 'কয়েক বছর পরপর নতুন পালিশ করলে চকচকে ভাব ফিরে আসে।'],
                 ]],

                ['type' => 'faq',
                 'title' => ['Questions buyers ask', 'ক্রেতাদের প্রশ্ন'],
                 'items' => [
                    [['How can I tell it is real Segun wood?', 'আসল সেগুন কাঠ কীভাবে বুঝব?'],
                     ['Real teak is heavy, has a golden-brown colour with darker streaks, and feels slightly oily on an unpolished cut. Ask to see an unpolished part, such as under the rails, and ask for the wood type to be written on the bill.',
                      'আসল সেগুন ভারী, সোনালি-বাদামি রঙে গাঢ় রেখা থাকে, আর পালিশ ছাড়া কাটা জায়গায় হালকা তেলতেলে লাগে। পালিশ ছাড়া অংশ (যেমন কাঠের নিচে) দেখতে চান, আর বিলে কাঠের নাম লিখে নিন।']],
                    [['Is the mattress included?', 'ম্যাট্রেস কি সঙ্গে আছে?'],
                     ['No. The price is for the bed frame. A 6 × 7 ft king mattress fits it.', 'না। দাম শুধু খাটের। এতে ৬ × ৭ ফুট কিং ম্যাট্রেস মানায়।']],
                    [['Can it be delivered outside Dhaka?', 'ঢাকার বাইরে কি ডেলিভারি হয়?'],
                     ['Delivery depends on the seller; message them with your district to confirm the charge and time.', 'ডেলিভারি বিক্রেতার ওপর নির্ভর করে; চার্জ আর সময় জানতে জেলার নাম লিখে বিক্রেতাকে মেসেজ দিন।']],
                    [['Can I order a different size or design?', 'অন্য মাপ বা ডিজাইন কি অর্ডার দেওয়া যায়?'],
                     ['Most furniture makers take custom orders; agree the size, wood, polish and delivery date in writing.', 'বেশিরভাগ আসবাব নির্মাতা কাস্টম অর্ডার নেয়; মাপ, কাঠ, পালিশ আর ডেলিভারির তারিখ লিখিত ঠিক করুন।']],
                 ]],
            ],
        ],
    ];
}

/** The A+ entry for a product, or null. */
function aplus_for_product(array $p): ?array
{
    return aplus_content()[(string) $p['title_en']] ?? null;
}

/** Bilingual text: both languages in the markup, the site's language switch shows one. */
function aplus_bi(array $t, string $tag = 'span'): string
{
    return '<' . $tag . ' data-lang="en">' . e($t[0]) . '</' . $tag . '><' . $tag . ' data-lang="bn">' . e($t[1] ?? $t[0]) . '</' . $tag . '>';
}

function aplus_html(array $p): string
{
    $a = aplus_for_product($p);
    if (!$a) {
        return '';
    }
    $img = function (string $f, array $alt, string $cls = '') use ($a) {
        $lazy = $cls === 'eager' ? '' : ' loading="lazy"';
        return '<img src="' . e(asset('assets/aplus/' . $a['folder'] . '/' . $f)) . '" alt="' . e($alt[0]) . '"' . $lazy . ' decoding="async">';
    };
    $link = function (?array $l) {
        return $l ? '<a class="aplus-link" href="' . e(base_path() . $l[0]) . '">' . aplus_bi($l[1]) . ' →</a>' : '';
    };

    $h = '<section class="pp-section aplus" id="pp-aplus"><h2><span class="pp-sec-ico">✨</span> ' . aplus_bi(['From SaleBari', 'সেলবাড়ি থেকে বিস্তারিত']) . '</h2>';
    foreach ($a['modules'] as $m) {
        switch ($m['type']) {
            case 'hero':
                $h .= '<div class="aplus-hero">' . $img($m['img'], $m['alt'], 'eager') . '<div class="aplus-hero-txt"><h3>' . aplus_bi($m['title']) . '</h3>' . aplus_bi($m['text'], 'p') . '</div></div>';
                break;
            case 'features':
                $h .= '<div class="aplus-features">';
                foreach ($m['items'] as [$ico, $t, $d]) {
                    $h .= '<div class="aplus-feature"><div class="aplus-ico" aria-hidden="true">' . $ico . '</div><h4>' . aplus_bi($t) . '</h4>' . aplus_bi($d, 'p') . '</div>';
                }
                $h .= '</div>';
                break;
            case 'split':
                $h .= '<div class="aplus-split aplus-' . e($m['side']) . '">' . $img($m['img'], $m['alt']) . '<div><h3>' . aplus_bi($m['title']) . '</h3>' . aplus_bi($m['text'], 'p') . $link($m['link'] ?? null) . '</div></div>';
                break;
            case 'compare':
                $h .= '<div class="aplus-block"><h3>' . aplus_bi($m['title']) . '</h3><div class="aplus-scroll"><table class="aplus-compare"><thead><tr><th></th>';
                foreach ($m['cols'] as $i => $c) {
                    $h .= '<th' . ($i === 0 ? ' class="aplus-me"' : '') . '>' . aplus_bi($c) . '</th>';
                }
                $h .= '</tr></thead><tbody>';
                foreach ($m['rows'] as $r) {
                    $h .= '<tr><th scope="row">' . aplus_bi($r[0]) . '</th>';
                    foreach (array_slice($r, 1) as $i => $c) {
                        $h .= '<td' . ($i === 0 ? ' class="aplus-me"' : '') . '>' . aplus_bi($c) . '</td>';
                    }
                    $h .= '</tr>';
                }
                $h .= '</tbody></table></div>' . $link($m['link'] ?? null) . '</div>';
                break;
            case 'specs':
                $h .= '<div class="aplus-block"><h3>' . aplus_bi($m['title']) . '</h3><table class="pp-spec-table">';
                foreach ($m['rows'] as [$k, $v]) {
                    $h .= '<tr><th>' . aplus_bi($k) . '</th><td>' . aplus_bi($v) . '</td></tr>';
                }
                $h .= '</table></div>';
                break;
            case 'steps':
                $h .= '<div class="aplus-block"><h3>' . aplus_bi($m['title']) . '</h3><ol class="aplus-steps">';
                foreach ($m['items'] as $s) {
                    $h .= '<li>' . aplus_bi($s) . '</li>';
                }
                $h .= '</ol></div>';
                break;
            case 'faq':
                $h .= '<div class="aplus-block"><h3>' . aplus_bi($m['title']) . '</h3>';
                foreach ($m['items'] as [$q, $ans]) {
                    $h .= '<details class="aplus-faq"><summary>' . aplus_bi($q) . '</summary>' . aplus_bi($ans, 'p') . '</details>';
                }
                $h .= '</div>';
                break;
        }
    }
    return $h . '</section>';
}

/** FAQPage schema for the A+ questions (English), or ''. */
function aplus_faq_schema(array $p): string
{
    $a = aplus_for_product($p);
    if (!$a) {
        return '';
    }
    $qs = [];
    foreach ($a['modules'] as $m) {
        if ($m['type'] === 'faq') {
            foreach ($m['items'] as [$q, $ans]) {
                $qs[] = ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $ans[0]]];
            }
        }
    }
    return $qs ? '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $qs], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' : '';
}
