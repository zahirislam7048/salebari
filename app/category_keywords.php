<?php
/**
 * One target keyword per category page (docs/category-keywords.csv), keyed by the page path.
 * category_seo_title() and the catalog H1 read it; an admin meta_title still wins for the title.
 */
function category_keywords(): array
{
    return [
        '/car-bike/' => 'Car and Bike for Sale in Bangladesh',
        '/real-estate/' => 'Property for Sale in Bangladesh',
        '/agro/' => 'Agro Products for Sale in Bangladesh',
        '/car-bike/cars/' => 'Car Price in Bangladesh',
        '/car-bike/motorcycles-scooters/' => 'Motorcycle Price in Bangladesh',
        '/car-bike/buses-microbuses/' => 'Microbus Price in Bangladesh',
        '/car-bike/trucks-trailers/' => 'Truck and Trailer Price in Bangladesh',
        '/car-bike/construction-heavy-machinery/' => 'Heavy Machinery Price in Bangladesh',
        '/car-bike/watercraft-boats/' => 'Speed Boat Price in Bangladesh',
        '/car-bike/personal-mobility/' => 'Electric Scooter Price in Bangladesh',
        '/car-bike/auto-services/' => 'Car Service in Bangladesh',
        '/car-bike/auto-services/car-repair/' => 'Car Repair Service in Bangladesh',
        '/car-bike/auto-services/tuning-services/' => 'Car Tuning Service in Bangladesh',
        '/car-bike/auto-services/detailing-services/' => 'Car Detailing Service in Bangladesh',
        '/car-bike/auto-services/taxi-services/' => 'Taxi Service in Bangladesh',
        '/car-bike/auto-services/car-wash/' => 'Car Wash Service in Bangladesh',
        '/car-bike/accessories/' => 'Car Accessories Price in Bangladesh',
        '/car-bike/bike-accessories/' => 'Bike Accessories Price in Bangladesh',
        '/car-bike/three-wheeler/' => 'Three Wheeler Price in Bangladesh',
        '/car-bike/commercial-vehicle/' => 'Commercial Vehicle Price in Bangladesh',
        '/car-bike/rental/' => 'Car Rental in Bangladesh',
        '/real-estate/apartment/' => 'Flat for Sale in Dhaka',
        '/real-estate/land/' => 'Land for Sale in Dhaka',
        '/real-estate/commercial-space/' => 'Commercial Space for Rent in Dhaka',
        '/real-estate/sanitary/' => 'Sanitary Ware Price in Bangladesh',
        '/real-estate/construction-material/' => 'Building Materials Price in Bangladesh',
        '/agro/livestock/' => 'Livestock for Sale in Bangladesh',
        '/agro/fish/' => 'Live Fish Price in Bangladesh',
        '/agro/poultry/' => 'Poultry Price in Bangladesh',
        '/agro/birds/' => 'Pet Birds Price in Bangladesh',
        '/car-bike/accessories/scratch-remover/' => 'Car Scratch Remover Price in Bangladesh',
        '/car-bike/accessories/engine-oil/' => 'Engine Oil Price in Bangladesh',
        '/car-bike/accessories/scanner/' => 'Car Scanner Price in Bangladesh',
        '/car-bike/accessories/dashcam/' => 'Dashcam Price in Bangladesh',
        '/car-bike/bike-accessories/motorcycle-helmet/' => 'Motorcycle Helmet Price in Bangladesh',
        '/car-bike/bike-accessories/motorcycle-tyre/' => 'Motorcycle Tyre Price in Bangladesh',
        '/car-bike/three-wheeler/cng/' => 'CNG Auto Rickshaw Price in Bangladesh',
        '/car-bike/three-wheeler/auto-rickshaw/' => 'Battery Auto Rickshaw Price in Bangladesh',
        '/car-bike/commercial-vehicle/boat/' => 'Boat Price in Bangladesh',
        '/car-bike/commercial-vehicle/truck/' => 'Truck Price in Bangladesh',
        '/car-bike/commercial-vehicle/tractor/' => 'Tractor Price in Bangladesh',
        '/car-bike/commercial-vehicle/bus/' => 'Bus Price in Bangladesh',
        '/car-bike/rental/pickup-rental/' => 'Pickup Truck Rental Cost in Bangladesh',
        '/car-bike/rental/ambulance-service/' => 'Ambulance Service in Bangladesh',
        '/real-estate/sanitary/commode/' => 'Commode Price in Bangladesh',
        '/real-estate/sanitary/basin/' => 'Basin Price in Bangladesh',
        '/real-estate/sanitary/water-tap/' => 'Water Tap Price in Bangladesh',
        '/real-estate/construction-material/cement/' => 'Cement Price in Bangladesh Today',
        '/real-estate/construction-material/sand/' => 'Sand Price per CFT in Bangladesh',
        '/real-estate/construction-material/stone/' => 'Stone Chips Price in Bangladesh',
        '/real-estate/construction-material/brick/' => 'Brick Price in Bangladesh',
        '/real-estate/construction-material/rod/' => 'Rod Price in Bangladesh Today',
        '/real-estate/construction-material/equipment/' => 'Construction Equipment Rental Bangladesh',
        '/agro/livestock/cow/' => 'Cow Price in Bangladesh',
        '/agro/livestock/goat/' => 'Goat Price in Bangladesh',
        '/agro/livestock/buffalo/' => 'Buffalo Price in Bangladesh',
        '/agro/fish/rui/' => 'Rui Fish Price in Bangladesh',
        '/agro/fish/katla/' => 'Katla Fish Price in Bangladesh',
        '/agro/fish/tilapia/' => 'Tilapia Fish Price in Bangladesh',
        '/agro/fish/pangas/' => 'Pangas Fish Price in Bangladesh',
        '/agro/fish/other-fish/' => 'Fresh Fish Online Bangladesh',
        '/agro/poultry/chicken/' => 'Deshi Chicken Price in Bangladesh',
        '/agro/poultry/duck/' => 'Duck Price in Bangladesh',
        '/agro/birds/pigeon/' => 'Pigeon Price in Bangladesh',
        '/agro/birds/other-permitted-birds/' => 'Pet Birds for Sale in Bangladesh',
        '/travels/' => 'Travel Agency in Bangladesh',
        '/travels/air-ticket/' => 'Cheap Air Ticket from Dhaka',
        '/travels/bus-ticket/' => 'Online Bus Ticket Bangladesh',
        '/travels/tour-package/' => 'Tour Package from Dhaka',
        '/travels/umrah-package/' => 'Umrah Package from Bangladesh',
        '/travels/hajj-package/' => 'Hajj Package Price Bangladesh',
        '/travels/hotel-booking/' => "Hotel Booking in Cox's Bazar",
        '/travels/visa-processing/' => 'Visa Processing Agency in Dhaka',
        '/travels/doctor-appointment/' => 'Doctor Appointment in Dhaka',
        '/travels/doctor-appointment/indian-doctor-appointment/' => 'Indian Doctor Appointment from Bangladesh',
        '/travels/train-ticket/' => 'Online Train Ticket Bangladesh',
        '/travels/saint-martin-ship-ticket/' => 'Saint Martin Ship Ticket Price',
        '/jobs/' => 'Jobs in Bangladesh',
        '/household/' => 'Household Items Online Bangladesh',
        '/household/furniture/' => 'Furniture Price in Bangladesh',
        '/household/furniture/bed/' => 'Bed Price in Bangladesh',
        '/household/furniture/bedside-table/' => 'Bedside Table Price in Bangladesh',
        '/household/furniture/air-bed/' => 'Air Bed Price in Bangladesh',
        '/household/furniture/dining-table/' => 'Dining Table Price in Bangladesh',
        '/household/furniture/dining-chair/' => 'Dining Chair Price in Bangladesh',
        '/household/furniture/sofa-set/' => 'Sofa Set Price in Bangladesh',
        '/household/furniture/center-table/' => 'Center Table Price in Bangladesh',
        '/household/furniture/divan/' => 'Divan Price in Bangladesh',
        '/household/furniture/dressing-table/' => 'Dressing Table Price in Bangladesh',
        '/household/furniture/showcase/' => 'Showcase Price in Bangladesh',
        '/household/furniture/shelf/' => 'Shelf Price in Bangladesh',
        '/household/furniture/wardrobe/' => 'Wardrobe Price in Bangladesh',
        '/household/furniture/almirah/' => 'Almirah Price in Bangladesh',
        '/household/furniture/trolley/' => 'Trolley Price in Bangladesh',
        '/household/furniture/stool/' => 'Stool Price in Bangladesh',
        '/household/furniture/furniture-set/' => 'Bedroom Furniture Set Price in Bangladesh',
        '/household/furniture/kitchen-furniture/' => 'Kitchen Furniture Price in Bangladesh',
        '/household/furniture/shoe-rack/' => 'Shoe Rack Price in Bangladesh',
        '/household/office-furniture/' => 'Office Furniture Price in Bangladesh',
        '/household/office-furniture/office-table/' => 'Office Table Price in Bangladesh',
        '/household/office-furniture/chair/' => 'Office Chair Price in Bangladesh',
        '/household/office-furniture/display-rack/' => 'Display Rack Price in Bangladesh',
        '/household/bedding/' => 'Bedding Items Price in Bangladesh',
        '/household/bedding/bed-sheet/' => 'Bed Sheet Price in Bangladesh',
        '/household/bedding/mosquito-net/' => 'Mosquito Net Price in Bangladesh',
        '/household/bedding/mattress/' => 'Best Mattress Price in Bangladesh',
        '/household/bedding/pillow/' => 'Pillow Price in Bangladesh',
        '/household/bedding/cushion/' => 'Cushion Price in Bangladesh',
        '/household/bedding/sofa-foam/' => 'Sofa Foam Price in Bangladesh',
        '/household/bedding/blanket/' => 'Blanket Price in Bangladesh',
        '/household/decoration/' => 'Home Decor Items Bangladesh',
        '/household/decoration/curtain/' => 'Curtain Price in Bangladesh',
        '/household/decoration/floor-mat/' => 'Floor Mat Price in Bangladesh',
        '/household/decoration/interior-design/' => 'Interior Design Company in Dhaka',
        '/household/decoration/showpiece/' => 'Showpiece Price in Bangladesh',
        '/household/decoration/mirror/' => 'Mirror Price in Bangladesh',
        '/household/decoration/door/' => 'Door Price in Bangladesh',
        '/household/decoration/tiles/' => 'Tiles Price in Bangladesh',
        '/household/decoration/decor-accessories/' => 'Home Decor Accessories Bangladesh',
        '/household/decoration/organizer/' => 'Organizer Price in Bangladesh',
        '/household/furniture-accessories/' => 'Furniture Fittings Price in Bangladesh',
        '/household/cleaner/' => 'Household Cleaning Products Bangladesh',
        '/household/cleaner/mop/' => 'Mop Price in Bangladesh',
        '/household/cleaner/hose-pipe/' => 'Hose Pipe Price in Bangladesh',
        '/household/cleaner/floor-cleaner/' => 'Floor Cleaner Price in Bangladesh',
        '/household/cleaner/glass-cleaner/' => 'Glass Cleaner Price in Bangladesh',
        '/household/cleaner/air-freshener/' => 'Air Freshener Price in Bangladesh',
        '/household/cleaner/basket/' => 'Basket Price in Bangladesh',
        '/household/pest-control/' => 'Pest Control in Dhaka',
        '/household/pest-control/mosquito-killer/' => 'Mosquito Killer Price in Bangladesh',
        '/household/pest-control/pest-control-service/' => 'Pest Control and Bed Bug Treatment Cost in Dhaka',
        '/household/kitchenware/' => 'Kitchen Items Price in Bangladesh',
        '/household/kitchenware/crockeries/' => 'Dinner Set Price in Bangladesh',
        '/household/kitchenware/vegetable-cutter/' => 'Vegetable Cutter Price in Bangladesh',
        '/household/kitchenware/fry-pan/' => 'Fry Pan Price in Bangladesh',
        '/household/kitchenware/korai/' => 'Korai Price in Bangladesh',
        '/household/kitchenware/pressure-cooker/' => 'Pressure Cooker Price in Bangladesh',
        '/household/kitchenware/cup-mug/' => 'Cup and Mug Price in Bangladesh',
        '/household/kitchenware/water-bottle/' => 'Water Bottle Price in Bangladesh',
        '/household/kitchenware/kitchen-knife/' => 'Kitchen Knife Price in Bangladesh',
        '/household/stationery-craft/' => 'Stationery Items Price in Bangladesh',
        '/household/stationery-craft/paper-notebook/' => 'Paper Notebook Price in Bangladesh',
        '/household/stationery-craft/wrapping-paper/' => 'Wrapping Paper Price in Bangladesh',
        '/household/stationery-craft/stapler/' => 'Stapler Price in Bangladesh',
        '/household/stationery-craft/scotch-tape/' => 'Scotch Tape Price in Bangladesh',
        '/household/stationery-craft/pen/' => 'Pen Price in Bangladesh',
        '/household/stationery-craft/measuring-tape/' => 'Measuring Tape Price in Bangladesh',
        '/household/bathroom-accessories/' => 'Bathroom Accessories Price in Bangladesh',
        '/household/bathroom-accessories/toilet-seat/' => 'Best Toilet Seat Price in Bangladesh',
        '/electronics/' => 'Electronics Price in Bangladesh',
        '/electronics/cooling-heating/' => 'Cooling Appliances Price in Bangladesh',
        '/electronics/cooling-heating/air-conditioner/' => 'AC Price in Bangladesh',
        '/electronics/cooling-heating/ac-ton-calculator/' => 'AC Ton Calculator',
        '/electronics/cooling-heating/ac-bill-calculator/' => 'AC Electricity Bill Calculator Bangladesh',
        '/electronics/cooling-heating/ac-accessories/' => 'AC Accessories Price in Bangladesh',
        '/electronics/cooling-heating/air-curtain/' => 'Air Curtain Price in Bangladesh',
        '/electronics/cooling-heating/air-cooler/' => 'Air Cooler Price in Bangladesh',
        '/electronics/cooling-heating/room-heater/' => 'Room Heater Price in Bangladesh',
        '/electronics/cooling-heating/fan/' => 'Ceiling Fan Price in Bangladesh',
        '/electronics/cooling-heating/air-purifier/' => 'Best Air Purifier Price in Bangladesh',
        '/electronics/cooling-heating/humidifier/' => 'Best Humidifier Price in Bangladesh',
        '/electronics/cooling-heating/dehumidifier/' => 'Dehumidifier Price in Bangladesh',
        '/electronics/cooling-heating/water-heater-geyser/' => 'Water Heater and Geyser Price in Bangladesh',
        '/electronics/tv-video/' => 'TV Price in Bangladesh',
        '/electronics/tv-video/television/' => 'Smart TV Price in Bangladesh',
        '/electronics/tv-video/size-calculator/' => 'TV Size Calculator',
        '/electronics/tv-video/android-tv-box/' => 'Android TV Box Price in Bangladesh',
        '/electronics/tv-video/air-mouse/' => 'Air Mouse Price in Bangladesh',
        '/electronics/tv-video/wireless-display-adapter/' => 'Wireless Display Adapter Price in Bangladesh',
        '/electronics/tv-video/3d-glass/' => '3D Glass Price in Bangladesh',
        '/electronics/tv-video/satellite-dish/' => 'Satellite Dish Price in Bangladesh',
        '/electronics/tv-video/accessories/' => 'TV Accessories Price in Bangladesh',
        '/electronics/tv-video/remote/' => 'TV Remote Price in Bangladesh',
        '/electronics/tv-video/bracket/' => 'TV Bracket Price in Bangladesh',
        '/electronics/tv-video/game-console/' => 'Game Console Price in Bangladesh',
        '/electronics/tv-video/game-controller/' => 'Game Controller Price in Bangladesh',
        '/electronics/tv-video/game-accessories/' => 'Game Accessories Price in Bangladesh',
        '/electronics/tv-video/repair-service/' => 'TV Repair Service in Dhaka',
        '/electronics/home-appliance/' => 'Home Appliances Price in Bangladesh',
        '/electronics/home-appliance/water-filter/' => 'Water Filter Price in Bangladesh',
        '/electronics/home-appliance/filter-accessories/' => 'Filter Accessories Price in Bangladesh',
        '/electronics/home-appliance/electric-chula/' => 'Electric Chula Price in Bangladesh',
        '/electronics/home-appliance/dishwasher/' => 'Dishwasher Price in Bangladesh',
        '/electronics/home-appliance/refrigerator/' => 'Refrigerator Price in Bangladesh',
        '/electronics/home-appliance/washing-machine/' => 'Washing Machine Price in Bangladesh',
        '/electronics/home-appliance/microwave-oven/' => 'Best Microwave Oven Price in Bangladesh',
        '/electronics/home-appliance/blender/' => 'Blender Price in Bangladesh',
        '/electronics/home-appliance/air-diffuser/' => 'Air Diffuser Price in Bangladesh',
        '/electronics/home-appliance/air-fryer/' => 'Air Fryer Price in Bangladesh',
        '/electronics/home-appliance/food-dehydrator/' => 'Food Dehydrator Price in Bangladesh',
        '/electronics/home-appliance/coffee-machine/' => 'Coffee Machine Price in Bangladesh',
        '/electronics/home-appliance/toaster/' => 'Toaster Price in Bangladesh',
        '/electronics/home-appliance/iron/' => 'Iron Price in Bangladesh',
        '/electronics/home-appliance/food-maker/' => 'Food Maker Price in Bangladesh',
        '/electronics/home-appliance/electric-kettle/' => 'Electric Kettle Price in Bangladesh',
        '/electronics/home-appliance/vacuum-cleaner/' => 'Best Vacuum Cleaner Price in Bangladesh',
        '/electronics/home-appliance/rice-cooker/' => 'Rice Cooker Price in Bangladesh',
        '/electronics/home-appliance/thermos-container/' => 'Thermos Container Price in Bangladesh',
        '/electronics/home-appliance/sewing-machine/' => 'Sewing Machine Price in Bangladesh',
        '/electronics/home-appliance/dispenser/' => 'Dispenser Price in Bangladesh',
        '/electronics/home-appliance/gas-stove/' => 'Best Gas Stove Price in Bangladesh',
        '/electronics/home-appliance/kitchen-hood/' => 'Best Kitchen Hood Price in Bangladesh',
        '/electronics/home-appliance/roti-maker/' => 'Roti Maker Price in Bangladesh',
        '/electronics/home-appliance/barbeque-grill/' => 'Barbeque Grill Price in Bangladesh',
        '/electronics/home-appliance/bathroom-supplies/' => 'Bathroom Fittings Price in Bangladesh',
        '/electronics/home-appliance/kitchen-storage/' => 'Kitchen Storage Price in Bangladesh',
        '/electronics/camera-photo/' => 'Camera Price in Bangladesh',
        '/electronics/camera-photo/drone/' => 'Drone Price in Bangladesh',
        '/electronics/camera-photo/digital-camera/' => 'Digital Camera Price in Bangladesh',
        '/electronics/camera-photo/dslr/' => 'DSLR Camera Price in Bangladesh',
        '/electronics/camera-photo/action-camera/' => 'Action Camera Price in Bangladesh',
        '/electronics/camera-photo/mirrorless-camera/' => 'Mirrorless Camera Price in Bangladesh',
        '/electronics/camera-photo/instant-camera/' => 'Instant Camera Price in Bangladesh',
        '/electronics/camera-photo/video-camera/' => 'Video Camera Price in Bangladesh',
        '/electronics/camera-photo/digital-photo-frame/' => 'Digital Photo Frame Price in Bangladesh',
        '/electronics/camera-photo/binocular/' => 'Binocular Price in Bangladesh',
        '/electronics/camera-photo/telescope/' => 'Telescope Price in Bangladesh',
        '/electronics/camera-accessories/' => 'Camera Accessories Price in Bangladesh',
        '/electronics/camera-accessories/lens/' => 'Camera Lens Price in Bangladesh',
        '/electronics/camera-accessories/flash/' => 'Camera Flash Price in Bangladesh',
        '/electronics/camera-accessories/studio-light/' => 'Studio Light Price in Bangladesh',
        '/electronics/camera-accessories/battery/' => 'Camera Battery Price in Bangladesh',
        '/electronics/camera-accessories/charger/' => 'Camera Charger Price in Bangladesh',
        '/electronics/camera-accessories/memory-card/' => 'Memory Card Price in Bangladesh',
        '/electronics/camera-accessories/tripod/' => 'Camera Tripod Price in Bangladesh',
        '/electronics/camera-accessories/lens-cleaning-kit/' => 'Lens Cleaning Kit Price in Bangladesh',
        '/electronics/camera-accessories/bag/' => 'Camera Bag Price in Bangladesh',
        '/electronics/camera-accessories/lens-hood/' => 'Lens Hood Price in Bangladesh',
        '/electronics/mobile/' => 'Mobile Phone Price in Bangladesh',
        '/electronics/mobile-accessories/' => 'Mobile Accessories Price in Bangladesh',
        '/electronics/mobile-accessories/power-bank/' => 'Power Bank Price in Bangladesh',
        '/electronics/mobile-accessories/battery/' => 'Mobile Battery Price in Bangladesh',
        '/electronics/mobile-accessories/data-cable/' => 'Data Cable Price in Bangladesh',
        '/electronics/mobile-accessories/phone-charger/' => 'Mobile Phone Charger Price in Bangladesh',
        '/electronics/mobile-accessories/wireless-charger/' => 'Wireless Charger Price in Bangladesh',
        '/electronics/mobile-accessories/car-charger/' => 'Car Charger Price in Bangladesh',
        '/electronics/mobile-accessories/selfie-stick/' => 'Selfie Stick Price in Bangladesh',
        '/electronics/mobile-accessories/phone-cover/' => 'Mobile Phone Cover Price in Bangladesh',
        '/electronics/mobile-accessories/phone-camera-lens/' => 'Mobile Phone Camera Lens Price in Bangladesh',
        '/electronics/mobile-accessories/signal-booster/' => 'Mobile Signal Booster Price in Bangladesh',
        '/electronics/mobile-accessories/holder/' => 'Mobile Holder Price in Bangladesh',
        '/electronics/mobile-accessories/screen-protector/' => 'Screen Protector Price in Bangladesh',
        '/electronics/mobile-accessories/vr-box/' => 'VR Box Price in Bangladesh',
        '/electronics/mobile-accessories/other-accessories/' => 'Mobile Gadgets Price in Bangladesh',
        '/electronics/telephony/' => 'Telephone Price in Bangladesh',
        '/electronics/telephony/telephone-set/' => 'Telephone Set Price in Bangladesh',
        '/electronics/telephony/ip-phone/' => 'IP Phone Price in Bangladesh',
        '/electronics/telephony/pabx-system/' => 'PABX System Price in Bangladesh',
        '/electronics/telephony/fax-machine/' => 'Fax Machine Price in Bangladesh',
        '/electronics/telephony/telephone-accessories/' => 'Telephone Accessories Price in Bangladesh',
        '/electronics/telephony/walkie-talkie/' => 'Walkie Talkie Price in Bangladesh',
        '/electronics/home-stage-audio/' => 'Sound System Price in Bangladesh',
        '/electronics/portable-media/' => 'Portable Gadgets Price in Bangladesh',
        '/electronics/portable-media/voice-recorder/' => 'Voice Recorder Price in Bangladesh',
        '/electronics/portable-media/ebook-reader/' => 'eBook Reader Price in Bangladesh',
        '/electronics/portable-media/digital-dictionary/' => 'Digital Dictionary Price in Bangladesh',
        '/electronics/portable-media/hdmi-splitter/' => 'HDMI Splitter Price in Bangladesh',
        '/electronics/portable-media/mp3-player/' => 'MP3 Player Price in Bangladesh',
        '/electronics/portable-media/ipod-player/' => 'iPod Player Price in Bangladesh',
        '/electronics/portable-media/calculator/' => 'Calculator Price in Bangladesh',
        '/electronics/radio/' => 'Radio Price in Bangladesh',
        '/export/' => 'Export Products from Bangladesh',
        '/export/leather-items/' => 'Leather Products Export from Bangladesh',
        '/export/leather-items/footwear/' => 'Leather Shoes Price in Bangladesh',
        '/export/leather-items/bags/' => 'Leather Bag Price in Bangladesh',
        '/export/leather-items/wallets-small-goods/' => 'Leather Wallet Price in Bangladesh',
        '/export/leather-items/belts/' => 'Leather Belt Price in Bangladesh',
        '/export/leather-items/jackets-apparel/' => 'Leather Jacket Price in Bangladesh',
        '/export/leather-items/gloves/' => 'Leather Gloves in Bangladesh',
        '/export/leather-items/finished-leather/' => 'Finished Leather Price in Bangladesh',
        '/export/leather-items/home-decor/' => 'Leather Home Decor Items',
        '/export/jute-items/' => 'Jute Products Export from Bangladesh',
        '/export/jute-items/rugs/' => 'Jute Rugs from Bangladesh',
        '/export/jute-items/carpets/' => 'Jute Carpet Price in Bangladesh',
        '/export/jute-items/placemats/' => 'Jute Placemats from Bangladesh',
        '/export/jute-items/bags/' => 'Jute Bag Price in Bangladesh',
        '/export/jute-items/sacks-hessian/' => 'Jute Sack Price in Bangladesh',
        '/export/jute-items/yarn-twine/' => 'Jute Yarn Price in Bangladesh',
        '/export/jute-items/home-decor/' => 'Jute Home Decor Items',
        '/export/jute-items/baskets-storage/' => 'Jute Baskets in Bangladesh',
        '/export/jute-items/fashion-accessories/' => 'Jute Fashion Products in Bangladesh',
        '/export/jute-items/fabric-diversified/' => 'Jute Diversified Products in Bangladesh',
        '/export/jute-items/raw-jute-fiber/' => 'Raw Jute Price in Bangladesh',
    ];
}

/** The keyword phrase for a category path such as /electronics/tv-video/, or null. */
function category_keyword(string $path): ?string
{
    $bp = base_path();
    if ($bp !== '' && strpos($path, $bp) === 0) {
        $path = substr($path, strlen($bp));
    }
    return category_keywords()[$path] ?? null;
}

/** Related (LSI) keywords for a category path, or []. */
function category_lsi(string $path): array
{
    $bp = base_path();
    if ($bp !== '' && strpos($path, $bp) === 0) {
        $path = substr($path, strlen($bp));
    }
    return category_lsi_keywords()[$path] ?? [];
}

/** Keyword-led meta description: main keyword first, then as many related terms as fit in 160 characters. */
function category_kw_description(string $kw, array $lsi, array $range = []): string
{
    $tail = ' on SaleBari, with photos, prices and direct seller contact.';
    $n = (int) ($range['n'] ?? 0);
    if ($n >= 2 && (float) $range['mn'] > 0 && (float) $range['mx'] > (float) $range['mn']) {
        $offer = $kw . ' ' . date('Y') . ': ' . $n . ' offers from ৳' . number_format((float) $range['mn']) . ' to ৳' . number_format((float) $range['mx']) . '.';
        $end = ' Compare and contact sellers directly on WhatsApp.';
        for ($k = min(2, count($lsi)); $k >= 0; $k--) {
            $mid = $k ? ' Compare ' . implode(', ', array_map('lsi_display', array_slice($lsi, 0, $k))) . ' and message sellers on WhatsApp.' : $end;
            if (mb_strlen($offer . $mid) <= 160) {
                return $offer . $mid;
            }
        }
        if (mb_strlen($offer) <= 160) {
            return $offer;
        }
    }
    for ($n = min(3, count($lsi)); $n >= 0; $n--) {
        $mid = $n ? '. Compare ' . implode(', ', array_map('lsi_display', array_slice($lsi, 0, $n))) . ' and more' : '. Compare offers from sellers across Bangladesh';
        $d = $kw . ' ' . date('Y') . $mid . $tail;
        if (mb_strlen($d) <= 160) {
            return $d;
        }
    }
    return trim_words($kw . ' ' . date('Y') . $tail, 160);
}

/** Opening sentences for a category intro that carry the main and related keywords. */
function category_kw_intro(string $kw, array $lsi): string
{
    $s = '<p><strong>' . e($kw) . '</strong> on SaleBari: compare offers from sellers across Bangladesh, with photos, prices and direct contact in one place.';
    if ($lsi) {
        $s .= ' Buyers here also look for ' . e(natural_list(array_map('lsi_display', array_slice($lsi, 0, 4)))) . '.';
    }
    return $s . '</p>';
}


/** Related keyword as shown in text: place names capitalised, acronyms upper-case. */
function lsi_display(string $k): string
{
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach (['bangladesh', 'dhaka', 'uttara', 'purbachal', 'dubai', 'chittagong', 'sylhet', 'teknaf', 'sajek', 'india', 'ramadan', 'rajuk', 'biman', 'saint', 'martin', "cox's", 'bazar', 'android', 'rail', 'sheba'] as $w) {
            $map[$w] = ucfirst($w);
        }
        foreach (['ac', 'tv', 'led', 'cng', 'obd', 'dslr', 'mp3', 'ip', 'pabx', 'fm', 'hdmi', 'dj', 'sft', 'cft', 'vr', '3d'] as $w) {
            $map[$w] = strtoupper($w);
        }
    }
    return implode(' ', array_map(function ($w) use ($map) { return $map[$w] ?? $w; }, explode(' ', $k)));
}
