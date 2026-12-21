<?php
/* Entity–attribute–value data for the sub categories (level 2), used by category_guide_html().

   Each sub category is treated as an entity. For each one:
     'attrs' : the attributes a buyer compares, the values those attributes take, and the relationship
               that makes the attribute matter (attribute -> affects -> outcome). One row per attribute.
     'verbs' : the buyer's main actions (predicates) for this entity, in the order they usually happen.

   Facts only: no prices, no brand rankings, no statistics that go stale. Units and standards that are
   stable (katha in square feet, AC tonnage, TV resolution) are stated as values. */

/* Core -> outer links: the guide or tool that explains why an attribute matters, attached to that attribute's
   row. The anchor states the relationship, so the link says why the two pages belong together.
   Keyed by sub category path, then attribute name. */
function category_attribute_links(): array
{
    return [
        'real-estate/commercial-space' => [
            'Approved use' => ['/guides/renting-a-shop-or-office/', 'Check the space is approved for commercial use'],
            'Running costs' => ['/guides/renting-a-shop-or-office/#costs', 'Advance, service charge and utilities'],
        ],
        'real-estate/sanitary' => [
            'Drain outlet' => ['/guides/commode-and-basin-buying-guide/#traps', 'S-trap or P-trap'],
            'Flush type' => ['/guides/commode-and-basin-buying-guide/#flush', 'Dual or single flush'],
        ],
        'electronics/mobile-accessories' => [
            'Port and standard' => ['/guides/fast-charging-and-fake-chargers/#standards', 'Which fast charging standard your phone uses'],
            'Originality' => ['/guides/fast-charging-and-fake-chargers/#fake', 'How to spot a fake charger'],
        ],
        'electronics/camera-photo' => [
            'Sensor size' => ['/guides/buying-a-used-camera/#sensor', 'What sensor size means'],
            'Shutter count (used)' => ['/guides/buying-a-used-camera/', 'Checking shutter count on a used camera'],
        ],
        'electronics/camera-accessories' => [
            'Memory card speed' => ['/guides/memory-card-speed-classes/', 'What U3, V30 and A2 mean'],
        ],
        'electronics/home-stage-audio' => [
            'Power output' => ['/guides/speaker-power-rms-vs-peak/', 'RMS vs peak watts'],
        ],
        'electronics/telephony' => [
            'Extensions' => ['/guides/pabx-for-small-office/', 'Lines and extensions for an office'],
        ],
        'electronics/portable-media' => [
            'Water resistance' => ['/guides/water-resistance-ip-ratings/', 'IPX4 to IP68 explained'],
        ],
        'electronics/radio' => [
            'Bands' => ['/guides/radio-bands-fm-am-shortwave/', 'FM, AM and shortwave'],
        ],
        'car-bike/accessories' => [
            'Engine oil grade' => ['/guides/engine-oil-grades-explained/', 'What 10W-40 means'],
        ],
        'car-bike/rental' => [
            'What is included' => ['/guides/renting-a-car-or-pickup/#included', 'What the rental price includes'],
        ],
        'agro/fish' => [
            'Freshness or health' => ['/guides/how-to-tell-fresh-fish/', 'Telling fresh fish from stale'],
        ],
        'agro/poultry' => [
            'Vaccination' => ['/guides/poultry-vaccination-schedule/', 'Vaccination schedule'],
        ],
        'agro/birds' => [
            'Legal status' => ['/guides/legal-birds-to-keep-bangladesh/', 'Which birds are legal to sell'],
        ],
        'travels/visa-processing' => [
            'Documents' => ['/guides/visa-document-checklist/', 'Visa document checklist'],
        ],
        'travels/air-ticket' => [
            'Fare rules' => ['/guides/air-ticket-fare-rules/#fare-types', 'Refund and date change rules'],
            'Baggage' => ['/guides/air-ticket-fare-rules/#baggage', 'Checked and cabin baggage'],
        ],
        'travels/tour-package' => [
            'Inclusions' => ['/guides/what-a-tour-package-includes/', 'What a package should include'],
        ],
        'travels/hotel-booking' => [
            'Meal plan' => ['/guides/hotel-meal-plans-and-cancellation/#meal-plans', 'Meal plan codes'],
            'Cancellation' => ['/guides/hotel-meal-plans-and-cancellation/#cancellation', 'Cancellation terms'],
        ],
        'travels/bus-ticket' => [
            'Coach type' => ['/guides/ac-non-ac-and-sleeper-coaches/', 'AC, non-AC and sleeper coaches'],
        ],
        'travels/train-ticket' => [
            'Seat class' => ['/guides/bangladesh-railway-seat-classes/', 'Train seat classes'],
        ],
        'travels/saint-martin-ship-ticket' => [
            'Season' => ['/guides/saint-martin-season-and-ship-rules/', 'Season and ship rules'],
        ],
        'travels/doctor-appointment' => [
            'Paperwork' => ['/guides/india-treatment-paperwork/', 'Paperwork for treatment in India'],
        ],
        'household/kitchenware' => [
            'Material' => ['/guides/cookware-material-for-your-stove/#materials', 'Non-stick, steel or cast iron'],
            'Stove compatibility' => ['/guides/cookware-material-for-your-stove/', 'Which pans work on induction'],
        ],
        'household/decoration' => [
            'Material' => ['/guides/choosing-floor-tiles/', 'Choosing floor tiles'],
        ],
        'household/furniture-accessories' => [
            'Size and fitting' => ['/guides/drawer-channels-and-hinges/', 'Drawer channel sizes and hinges'],
        ],
        'household/cleaner' => [
            'Surface' => ['/guides/which-cleaner-for-which-surface/#surfaces', 'Which cleaner for which surface'],
            'Active ingredient' => ['/guides/which-cleaner-for-which-surface/#safety', 'Chemicals never to mix'],
        ],
        'household/pest-control' => [
            'Method' => ['/guides/termite-and-cockroach-control/#methods', 'Which method for which pest'],
            'Safety' => ['/guides/termite-and-cockroach-control/#service', 'Safety with pest control'],
        ],
        'household/stationery-craft' => [
            'Paper weight and size' => ['/guides/paper-gsm-and-sizes/', 'Paper GSM and sizes'],
        ],
        'household/bathroom-accessories' => [
            'Material' => ['/guides/bathroom-fittings-steel-grades/', 'Steel grades and rust'],
        ],
        'electronics/tv-video' => [
            'Screen size' => ['/guides/tv-size-by-viewing-distance/', 'Which TV size fits your seating distance'],
            'Resolution'  => ['/guides/tv-size-by-viewing-distance/#resolution', 'Why 4K allows a bigger screen at the same distance'],
        ],
        'electronics/home-appliance' => [
            'Capacity' => ['/guides/refrigerator-size-for-family/', 'How many litres of fridge a family needs'],
        ],
        'household/furniture' => [
            'Material' => ['/guides/solid-wood-vs-board-furniture/', 'How solid wood compares with board'],
        ],
        'household/office-furniture' => [
            'Material' => ['/guides/solid-wood-vs-board-furniture/', 'How solid wood compares with board'],
        ],
        'household/bedding' => [
            'Size'     => ['/guides/how-to-choose-a-mattress/#sizes', 'Common mattress sizes'],
            'Material' => ['/guides/how-to-choose-a-mattress/#materials', 'Coir, foam or spring in hot weather'],
            'Firmness' => ['/guides/how-to-choose-a-mattress/#firmness', 'How firm a mattress should be for how you sleep'],
        ],
        'car-bike/bike-accessories' => [
            'Helmet type' => ['/guides/motorcycle-helmet-size-and-safety/#types', 'Full face, modular or open face'],
            'Helmet size' => ['/guides/motorcycle-helmet-size-and-safety/', 'How to measure your head for a helmet'],
        ],
        'real-estate/apartment' => [
            'Size'            => ['/guides/land-share-and-super-built-up-area/', 'How super built-up area differs from net area'],
            'Readiness'       => ['/guides/ready-vs-under-construction-flats/', 'When an under-construction flat is worth the risk'],
            'Legal documents' => ['/guides/land-records-and-deeds-bangladesh/', 'Which land records prove a flat\'s title'],
            'Bedrooms and baths' => ['/tools/flat-price-calculator/', 'Estimate a flat\'s price from its size and area'],
        ],
        'real-estate/land' => [
            'Size unit'     => ['/tools/land-size-converter/', 'Convert katha, decimal and bigha to square feet'],
            'Land type'     => ['/guides/flat-or-plot-which-to-buy/', 'Whether a flat or a plot suits you better'],
            'Title records' => ['/guides/land-records-and-deeds-bangladesh/', 'How khatian, deed and mutation prove ownership'],
        ],
        'electronics/cooling-heating' => [
            'AC capacity' => ['/guides/ac-tonnage-for-room-size/', 'How many tons of AC your room needs'],
            'Compressor'  => ['/guides/ac-tonnage-for-room-size/#inverter', 'When an inverter AC uses less electricity'],
        ],
        'electronics/mobile' => [
            'Registration' => ['/guides/check-phone-imei-bangladesh/', 'How to check a phone\'s IMEI with BTRC'],
            'Condition'    => ['/guides/check-phone-imei-bangladesh/#by-condition', 'What to check for new, used and unofficial phones'],
        ],
        'car-bike/three-wheeler' => [
            'Papers' => ['/guides/used-vehicle-papers-bangladesh/', 'Which papers prove a used vehicle can be sold'],
        ],
        'car-bike/commercial-vehicle' => [
            'Papers' => ['/guides/used-vehicle-papers-bangladesh/', 'Which papers prove a used vehicle can be sold'],
        ],
        'agro/livestock' => [
            'Age' => ['/guides/livestock-age-by-teeth/', 'How to tell an animal\'s age by its teeth'],
        ],
        'travels/umrah-package' => [
            'Agency licence' => ['/guides/verify-hajj-umrah-agency/', 'How to check an agency\'s licence'],
        ],
        'travels/hajj-package' => [
            'Agency licence' => ['/guides/verify-hajj-umrah-agency/', 'How to check an agency\'s licence'],
        ],
        'real-estate/construction-material' => [
            'Grade' => ['/guides/apartment-construction-quality-and-safety/', 'How material grade affects a building\'s safety'],
        ],
    ];
}

function category_attribute_sets(): array
{
    return [
        /* ---------------- Car & Bike ---------------- */
        'car-bike/accessories' => ['verbs' => ['match to the car', 'compare', 'fit', 'maintain'], 'attrs' => [
            ['Fitment', 'Universal, model-specific (make, model, year), engine-specific', 'Model-specific parts fit and work correctly; universal parts may need adjusting.'],
            ['Product type', 'Electronics (dash cam, scanner), fluids (engine oil, coolant), care (polish, scratch remover), comfort (covers, mats)', 'The type decides what you check: specs for electronics, grade for fluids, surface for care products.'],
            ['Engine oil grade', 'Viscosity such as 5W-30, 10W-40, 20W-50; mineral, semi-synthetic or fully synthetic', 'The car maker\'s manual names the grade; the wrong viscosity raises wear.'],
            ['Power connection', '12V socket, OBD-II port, hard-wired', 'Hard-wired items need fitting by someone who knows the car\'s wiring.'],
        ]],
        'car-bike/bike-accessories' => ['verbs' => ['size', 'check the standard', 'compare', 'replace'], 'attrs' => [
            ['Helmet type', 'Full face, open face, modular (flip-up), half', 'A full-face helmet protects the chin and jaw; open and half helmets do not.'],
            ['Helmet size', 'Measured as head circumference in cm (for example 55–56 cm = M)', 'A helmet that moves on the head gives less protection in a fall.'],
            ['Tyre size', 'Width / aspect ratio - rim diameter, for example 90/90-17', 'The size printed on your current tyre or rim is the size to buy.'],
            ['Tyre type', 'Tubeless or tube type', 'Tubeless tyres need a tubeless-ready rim and lose air more slowly after a puncture.'],
        ]],
        'car-bike/three-wheeler' => ['verbs' => ['inspect', 'verify papers', 'compare', 'register'], 'attrs' => [
            ['Fuel / power', 'CNG, petrol, battery (electric)', 'The fuel decides running cost, refuelling access and which route rules apply.'],
            ['Use', 'Passenger or goods', 'Passenger and goods vehicles carry different registration and fitness requirements.'],
            ['Papers', 'Registration certificate, fitness certificate, tax token, route permit, insurance', 'Engine and chassis numbers on the papers must match the vehicle.'],
            ['Condition', 'New, reconditioned, used (with service history)', 'A used vehicle\'s value depends on engine health and remaining paper validity.'],
        ]],
        'car-bike/commercial-vehicle' => ['verbs' => ['inspect', 'verify papers', 'compare load', 'register'], 'attrs' => [
            ['Vehicle type', 'Truck, pickup, covered van, bus, tractor, boat or trawler', 'Each type has its own licence, fitness and route rules.'],
            ['Capacity', 'Payload in tonnes, or seat count for passenger vehicles', 'Capacity on the papers limits what the vehicle may legally carry.'],
            ['Engine and gearbox', 'Diesel or CNG; manual gearbox; engine hours or kilometres run', 'Heavy use wears the engine and gearbox, so a mechanic\'s inspection matters most here.'],
            ['Papers', 'Registration, fitness, tax token, route permit, insurance', 'Expired papers become the buyer\'s cost and can stop the vehicle working.'],
        ]],
        'car-bike/rental' => ['verbs' => ['book', 'confirm the price', 'check the driver', 'cancel'], 'attrs' => [
            ['Vehicle', 'Car, microbus, pickup, truck, ambulance', 'The vehicle type sets the capacity and the price band.'],
            ['Pricing basis', 'Per trip, per day, per kilometre, per hour', 'Compare rentals on the same basis, with fuel, tolls and waiting time included.'],
            ['What is included', 'Driver, fuel, tolls, parking, waiting charge, night charge', 'Items left out of the quote are added at the end of the trip.'],
            ['Terms', 'Advance, cancellation window, overtime rate', 'Written terms (a WhatsApp message counts) settle disputes later.'],
        ]],

        /* ---------------- Real Estate ---------------- */
        'real-estate/apartment' => ['verbs' => ['compare', 'verify documents', 'visit', 'buy'], 'attrs' => [
            ['Size', 'Square feet (sqft), quoted as net, carpet or super built-up area', 'Super built-up includes shared space, so price per sqft is only comparable on the same basis.'],
            ['Bedrooms and baths', '1, 2, 3, 4+ bedrooms; attached or common baths', 'Bedroom count drives both price and resale demand.'],
            ['Readiness', 'Ready, under construction, used (resale)', 'Under-construction flats cost less but carry handover-delay risk.'],
            ['Legal documents', 'Deed, land share (undivided share), mutation, approved plan, allotment letter', 'A flat without clear title and an approved plan can be impossible to register or resell.'],
            ['Building facilities', 'Lift, generator, parking, gas line, water reserve, security', 'Facilities set the monthly service charge and daily comfort.'],
        ]],
        'real-estate/land' => ['verbs' => ['measure', 'verify title', 'compare', 'register'], 'attrs' => [
            ['Size unit', 'Katha (720 sqft in the standard Dhaka measure), decimal / shotangsho (about 435.6 sqft), bigha (20 katha)', 'Local measures vary, so convert to square feet before comparing prices.'],
            ['Land type', 'Residential plot, agricultural land, commercial plot, project (housing society) plot', 'Land type decides what you may build and whether a conversion is needed.'],
            ['Title records', 'Khatian (CS, SA, RS, BS), dag number, deed, mutation (namjari), land tax receipt', 'An unbroken chain of records from the khatian to the seller is the proof of ownership.'],
            ['Access', 'Road width in feet, distance to the main road, utility lines', 'Road width affects the building permit and the land\'s value.'],
        ]],
        'real-estate/commercial-space' => ['verbs' => ['locate', 'verify use', 'compare', 'lease or buy'], 'attrs' => [
            ['Space type', 'Shop, office, showroom, warehouse, floor', 'Each type needs a different footfall, ceiling height and access.'],
            ['Approved use', 'Commercial or mixed use in the approved plan', 'Running a business in a space approved only for homes can lead to closure.'],
            ['Floor and frontage', 'Ground floor, upper floors; road frontage in feet', 'Ground-floor frontage drives walk-in customers and price.'],
            ['Running costs', 'Service charge, generator, lift, parking, signage rules', 'Running costs continue every month after purchase.'],
        ]],
        'real-estate/sanitary' => ['verbs' => ['measure', 'match fittings', 'compare', 'install'], 'attrs' => [
            ['Item', 'Commode (high or low), basin, tap / mixer, shower, cistern', 'Each item fits a specific drain and water connection.'],
            ['Drain outlet', 'Floor outlet (S-trap) or wall outlet (P-trap)', 'A commode must match the drain position already in the bathroom.'],
            ['Material', 'Ceramic, vitreous china, brass, stainless steel, plastic', 'Material decides durability, cleaning and corrosion with hard water.'],
            ['Flush type', 'Single or dual flush; concealed or exposed cistern', 'Dual flush saves water; concealed cisterns need a wall cavity.'],
        ]],
        'real-estate/construction-material' => ['verbs' => ['specify', 'compare', 'test', 'order'], 'attrs' => [
            ['Material', 'Brick, cement, rod (steel reinforcement), sand, stone chips', 'Each structural material has its own grade and test.'],
            ['Grade', 'Cement: OPC or PCC; rod: yield strength such as 400 or 500 MPa (60 grade / 500W)', 'The structural engineer\'s drawing names the grade; a lower grade weakens the building.'],
            ['Unit of sale', 'Bag (50 kg cement), tonne, CFT (cubic feet of sand), per thousand bricks', 'Prices are only comparable in the same unit with delivery included.'],
            ['Proof of quality', 'Mill test certificate, brand marking, batch number', 'A certificate links the delivered batch to a tested standard.'],
        ]],

        /* ---------------- Agro ---------------- */
        'agro/livestock' => ['verbs' => ['inspect health', 'compare', 'price by weight or head', 'transport'], 'attrs' => [
            ['Species and breed', 'Cattle (local, crossbred), goat (Black Bengal and others), buffalo, sheep', 'Breed decides growth rate, milk or meat yield and price.'],
            ['Age', 'Judged by teeth (number of permanent teeth)', 'Age affects meat quality and whether an animal suits an occasion such as Eid.'],
            ['Weight', 'Live weight in kg, estimated or on a scale', 'Price is often agreed per kg of live weight, so the weighing method matters.'],
            ['Health', 'Vaccination record, eyes, nose, coat, appetite, movement', 'A sick animal can infect others and lose value quickly.'],
        ]],
        'agro/fish' => ['verbs' => ['choose species', 'check freshness or health', 'compare', 'transport'], 'attrs' => [
            ['Stage', 'Fry (pona), fingerling, table fish', 'Farmers buy fry and fingerlings; households buy table fish.'],
            ['Species', 'Rui, katla, mrigal, tilapia, pangas, shing, magur, koi, prawn', 'Species decides pond conditions, feed and market price.'],
            ['Freshness or health', 'Bright eyes, red gills, firm flesh; active swimming for live fry', 'Freshness and survival rate decide what you actually receive.'],
            ['Quantity unit', 'Per kg, per piece, per thousand fry', 'Compare offers on the same unit.'],
        ]],
        'agro/poultry' => ['verbs' => ['choose breed', 'check health', 'compare', 'raise'], 'attrs' => [
            ['Bird', 'Chicken (broiler, layer, sonali, deshi), duck, pigeon, quail, turkey', 'Each bird is raised for meat, eggs or both.'],
            ['Age', 'Day-old chick, grower, ready bird', 'Day-old chicks need brooding; grown birds are ready sooner.'],
            ['Vaccination', 'Schedule completed for the age (for example Newcastle, Gumboro)', 'Unvaccinated flocks can be lost to one outbreak.'],
            ['Purpose', 'Meat, eggs, breeding', 'Purpose decides the breed and the feed.'],
        ]],
        'agro/birds' => ['verbs' => ['identify', 'check health', 'compare', 'house'], 'attrs' => [
            ['Bird type', 'Budgerigar, lovebird, cockatiel, finch, parrot, pigeon breeds', 'Size and temperament decide the cage and care needed.'],
            ['Age and sex', 'Juvenile or adult; sexed pair or single', 'Breeding pairs must be a confirmed male and female.'],
            ['Health', 'Clear eyes, clean vent, smooth feathers, active', 'A sick bird can infect a whole collection.'],
            ['Legal status', 'Captive-bred pet species or protected wild species', 'Wild birds protected by law in Bangladesh must not be traded.'],
        ]],

        /* ---------------- Travels ---------------- */
        'travels/air-ticket' => ['verbs' => ['search', 'compare fares', 'book', 'change or refund'], 'attrs' => [
            ['Route type', 'Domestic or international; one-way, return, multi-city', 'Route type sets the documents needed and the fare rules.'],
            ['Fare class', 'Economy, premium economy, business', 'The class sets baggage, seat and change rules.'],
            ['Fare rules', 'Refundable or non-refundable; change fee; date-change window', 'Cheaper fares usually carry stricter change and refund rules.'],
            ['Baggage', 'Checked allowance in kg, cabin allowance', 'Extra baggage bought at the airport costs more.'],
            ['Proof of booking', 'PNR and e-ticket number from the airline', 'A PNR you can check on the airline\'s site proves the ticket is real.'],
        ]],
        'travels/bus-ticket' => ['verbs' => ['choose the operator', 'compare', 'book', 'cancel'], 'attrs' => [
            ['Coach type', 'AC or non-AC; seater, sleeper, business class', 'Coach type sets comfort and fare.'],
            ['Route and boarding point', 'From / to cities, counter or pick-up point', 'The boarding counter must match where you can reach on time.'],
            ['Departure time', 'Day or night coach', 'Night coaches save a day but arrive early in the morning.'],
            ['Cancellation', 'Hours before departure, refund share', 'Rules differ by operator, so confirm before paying.'],
        ]],
        'travels/tour-package' => ['verbs' => ['compare packages', 'check inclusions', 'book', 'travel'], 'attrs' => [
            ['Destination', 'Domestic (Cox\'s Bazar, Sylhet, Sajek, Sundarbans) or international', 'International trips add visa and passport validity checks.'],
            ['Duration', 'Nights and days', 'Compare price per night for the same hotel class.'],
            ['Inclusions', 'Transport, hotel class, meals, guide, entry fees', 'What is excluded is paid on the trip.'],
            ['Group or private', 'Fixed-date group tour or private tour', 'Group tours cost less; private tours are flexible.'],
        ]],
        'travels/umrah-package' => ['verbs' => ['verify the agency', 'compare', 'book', 'travel'], 'attrs' => [
            ['Agency licence', 'Licensed Hajj and Umrah agency, licence number', 'Only licensed agencies may process Umrah; check the licence before paying.'],
            ['Hotel distance', 'Walking distance in metres from the Haram in Makkah and Madinah', 'Distance decides daily comfort, especially for older pilgrims.'],
            ['Duration and season', 'Days; Ramadan or regular season', 'Ramadan packages cost more and fill early.'],
            ['Inclusions', 'Visa, air ticket, hotel, transport, meals, ziyarah, guide', 'Compare packages only on the same inclusions.'],
        ]],
        'travels/hajj-package' => ['verbs' => ['register', 'verify the agency', 'compare', 'travel'], 'attrs' => [
            ['Registration', 'Government or private management; pre-registration and registration with the Hajj office', 'Hajj requires official registration; a package without it cannot travel.'],
            ['Agency licence', 'Licensed Hajj agency, licence number', 'Payments to an unlicensed agent are not protected.'],
            ['Accommodation', 'Hotel distance from the Haram; tent category in Mina', 'Accommodation is the main difference between package tiers.'],
            ['Inclusions', 'Air ticket, hotels, transport, food, qurbani, guide', 'Exclusions become extra costs in Saudi Arabia.'],
        ]],
        'travels/hotel-booking' => ['verbs' => ['compare', 'book', 'confirm', 'cancel'], 'attrs' => [
            ['Location', 'City, area, distance to the beach or the centre', 'Location saves or costs daily transport.'],
            ['Room type', 'Single, double, twin, family, suite; AC or non-AC', 'Room type sets occupancy and price.'],
            ['Meal plan', 'Room only, with breakfast, half board, full board', 'Compare room rates on the same meal plan.'],
            ['Cancellation', 'Free cancellation date, refund share', 'Peak-season bookings are often non-refundable.'],
        ]],
        'travels/visa-processing' => ['verbs' => ['check requirements', 'prepare documents', 'apply', 'track'], 'attrs' => [
            ['Visa type', 'Tourist, business, medical, student, work', 'Each type needs different documents and evidence.'],
            ['Documents', 'Passport (usually 6+ months validity), photos, bank statement, invitation, NOC', 'Missing documents are the most common reason for refusal.'],
            ['Fees', 'Embassy fee and the agent\'s service fee, quoted separately', 'Only the embassy decides a visa; an agent fee does not guarantee approval.'],
            ['Processing route', 'Embassy, visa application centre, e-visa', 'Official centres publish their own fees and timelines.'],
        ]],
        'travels/doctor-appointment' => ['verbs' => ['choose the hospital', 'book', 'prepare reports', 'travel'], 'attrs' => [
            ['Country and city', 'India (Kolkata, Chennai, Vellore, Delhi and others)', 'The city decides travel time and the medical visa route.'],
            ['Specialty', 'Cardiology, oncology, orthopaedics, neurology and others', 'Book the specialist that matches the diagnosis on your reports.'],
            ['Paperwork', 'Appointment letter, medical visa, previous reports', 'An appointment letter from the hospital supports the medical visa application.'],
            ['Agent service', 'Booking only, or booking with visa, travel and translation help', 'Ask what the service fee covers and get the hospital\'s confirmation directly.'],
        ]],
        'travels/train-ticket' => ['verbs' => ['check the route', 'book', 'travel', 'cancel'], 'attrs' => [
            ['Seat class', 'Shovon, shovon chair, snigdha (AC chair), AC berth', 'Class sets comfort and fare.'],
            ['Route and train', 'Train name and number, from / to stations', 'Intercity trains stop at fewer stations.'],
            ['Booking channel', 'Bangladesh Railway\'s official online system or station counter', 'Tickets are issued in the passenger\'s name with an ID, so resale is restricted.'],
            ['Refund', 'Time before departure and deduction', 'Railway rules decide the refund.'],
        ]],
        'travels/saint-martin-ship-ticket' => ['verbs' => ['check the season', 'book', 'travel', 'return'], 'attrs' => [
            ['Season', 'Ships run in the tourist season (usually winter); travel rules for the island change by government decision', 'Check the current rules and season before booking.'],
            ['Departure point', 'Cox\'s Bazar or Teknaf', 'The departure point sets the journey time.'],
            ['Seat class', 'Deck, chair, cabin', 'Class sets comfort on a long sea crossing.'],
            ['Return ticket', 'Fixed return date or open', 'Return seats sell out, so book both ways.'],
        ]],

        /* ---------------- Household ---------------- */
        'household/furniture' => ['verbs' => ['measure', 'compare materials', 'buy', 'assemble'], 'attrs' => [
            ['Material', 'Solid wood (segun / teak, gamari, mahogany), board (MDF, particle board), metal, cane', 'Solid wood lasts longest; boards are lighter and cheaper but weaker with damp.'],
            ['Dimensions', 'Width × depth × height in inches or feet', 'Furniture must fit the room and pass through the door and stairs.'],
            ['Finish', 'Lacquer, polish, laminate, veneer, paint', 'The finish decides how it handles scratches and moisture.'],
            ['Assembly', 'Ready-made or flat-pack; fitting included or not', 'Flat-pack is easier to deliver but needs assembly.'],
        ]],
        'household/office-furniture' => ['verbs' => ['plan the space', 'compare', 'buy', 'install'], 'attrs' => [
            ['Item', 'Office chair, workstation, desk, conference table, file cabinet', 'Each item fits a role and a floor plan.'],
            ['Ergonomics', 'Seat height adjustment, lumbar support, armrests, tilt', 'Adjustable chairs reduce back strain over long hours.'],
            ['Material', 'Mesh, fabric, leather or PU; steel or board frame', 'Material decides comfort in heat and durability.'],
            ['Quantity and delivery', 'Single unit or bulk order; installation included or not', 'Bulk orders need delivery and fitting planned with the seller.'],
        ]],
        'household/bedding' => ['verbs' => ['measure', 'choose material', 'compare', 'care'], 'attrs' => [
            ['Item', 'Mattress, pillow, bedsheet, comforter, mosquito net', 'Each item has its own size and material rules.'],
            ['Size', 'Single, semi-double, double, king, with dimensions in inches', 'Bedding must match the bed frame\'s inner measurement.'],
            ['Material', 'Cotton, foam, spring, coir, latex, polyester', 'Material decides firmness, heat and lifespan.'],
            ['Firmness', 'Soft, medium, firm', 'Firmness should suit sleeping position and back support needs.'],
        ]],
        'household/decoration' => ['verbs' => ['choose style', 'measure', 'compare', 'install'], 'attrs' => [
            ['Item', 'Curtain, wall art, lamp, rug, artificial plant, mirror', 'Each item fits a specific place in a room.'],
            ['Size', 'Width × height for curtains and frames; area for rugs', 'Measure the window or wall before choosing.'],
            ['Material', 'Fabric, metal, wood, glass, plastic', 'Material sets cleaning and durability.'],
            ['Installation', 'Rod, hook, wall drilling, free-standing', 'Some items need drilling and fittings.'],
        ]],
        'household/furniture-accessories' => ['verbs' => ['match size', 'compare', 'fit', 'replace'], 'attrs' => [
            ['Item', 'Hinge, drawer channel, handle, lock, caster wheel', 'Each part replaces or upgrades a component of existing furniture.'],
            ['Size and fitting', 'Length, screw spacing, load rating', 'The replacement must match the existing holes and load.'],
            ['Material', 'Stainless steel, zinc alloy, brass, plastic', 'Steel and brass resist rust in humid rooms.'],
            ['Type', 'Soft-close or standard', 'Soft-close parts reduce slamming and wear.'],
        ]],
        'household/cleaner' => ['verbs' => ['match to the surface', 'compare', 'use safely', 'store'], 'attrs' => [
            ['Product', 'Floor cleaner, toilet cleaner, glass cleaner, dishwashing liquid, detergent', 'Each cleaner is made for a surface or a job.'],
            ['Surface', 'Tile, marble, wood, glass, fabric, steel', 'Acid cleaners can damage marble and some metals.'],
            ['Active ingredient', 'Bleach, acid, alkali, enzyme, surfactant', 'Never mix bleach with acid or ammonia cleaners: it releases toxic gas.'],
            ['Pack size', 'ml, litre, kg', 'Compare price per litre or per kg.'],
        ]],
        'household/pest-control' => ['verbs' => ['identify the pest', 'choose a method', 'treat', 'prevent'], 'attrs' => [
            ['Pest', 'Cockroach, termite, bed bug, mosquito, rat, ant', 'Each pest needs a different method; there is no single treatment.'],
            ['Method', 'Gel bait, spray, fumigation, soil treatment, trap', 'Termites need soil or wood treatment; cockroaches respond to gel bait.'],
            ['Service or product', 'Do-it-yourself product or professional service', 'Services should state the chemical, the safety time and the warranty.'],
            ['Safety', 'Time before re-entry, safety for children and pets, food covering', 'Follow the label or technician\'s instructions to avoid poisoning.'],
        ]],
        'household/kitchenware' => ['verbs' => ['match to the stove', 'compare material', 'buy', 'care'], 'attrs' => [
            ['Item', 'Cookware, pressure cooker, dinner set, storage, cutlery, tools', 'Each item has its own material and size choice.'],
            ['Material', 'Stainless steel, aluminium, non-stick coated, cast iron, glass, melamine, ceramic', 'Material decides heat spread, cleaning and food safety.'],
            ['Stove compatibility', 'Gas, induction (needs a magnetic base), electric', 'Induction stoves only heat magnetic-base cookware.'],
            ['Capacity', 'Litres for pots and cookers; pieces for sets', 'Size should match the household.'],
        ]],
        'household/stationery-craft' => ['verbs' => ['choose', 'compare', 'buy in bulk', 'use'], 'attrs' => [
            ['Item', 'Paper, notebook, pen, files, art and craft supplies', 'Each item has its own quality measure.'],
            ['Paper weight and size', 'GSM (for example 70–80 for printing); A4, legal, A3', 'Higher GSM paper is thicker and stops ink showing through.'],
            ['Pack quantity', 'Ream (500 sheets), dozen, box', 'Compare cost per piece.'],
            ['Use', 'Office, school, art', 'Use decides which grade is worth paying for.'],
        ]],
        'household/bathroom-accessories' => ['verbs' => ['measure', 'compare', 'fit', 'replace'], 'attrs' => [
            ['Item', 'Towel rail, soap dish, shelf, shower rack, mirror, mat', 'Each item fits a wall space or a fitting.'],
            ['Material', 'Stainless steel (304 grade resists rust), brass, aluminium, plastic', 'Bathrooms are humid, so rust resistance matters most.'],
            ['Mounting', 'Screw, adhesive, suction', 'Screw mounts hold more weight than adhesive or suction.'],
            ['Size', 'Length in inches or cm', 'Measure the wall space before ordering.'],
        ]],

        /* ---------------- Electronics ---------------- */
        'electronics/cooling-heating' => ['verbs' => ['size to the room', 'compare efficiency', 'buy', 'install'], 'attrs' => [
            ['Product', 'Air conditioner, fan, air cooler, room heater, water heater (geyser)', 'Each product cools or heats a different space or need.'],
            ['AC capacity', '1, 1.5, 2 ton (about 12,000, 18,000, 24,000 BTU/h)', 'An undersized AC runs constantly; oversized cycles on and off. Room size and sun exposure decide the tonnage.'],
            ['Compressor', 'Inverter or non-inverter', 'Inverter ACs adjust speed and use less electricity over long daily use.'],
            ['Installation', 'Included or extra; pipe length; stand', 'Poor installation causes gas leaks and weak cooling.'],
            ['Warranty', 'Compressor warranty and parts/service warranty, stated separately', 'The compressor is the costliest part, so its warranty term matters most.'],
        ]],
        'electronics/tv-video' => ['verbs' => ['size to the room', 'compare picture', 'buy', 'set up'], 'attrs' => [
            ['Screen size', 'Diagonal in inches (32, 43, 50, 55, 65)', 'Seating distance decides the right size; bigger is not always better in a small room.'],
            ['Resolution', 'HD (1366×768), Full HD (1920×1080), 4K UHD (3840×2160)', '4K matters more on larger screens and with 4K content.'],
            ['Panel', 'LED (LCD), QLED, OLED', 'OLED gives deeper blacks; LED is cheaper and brighter in daylight rooms.'],
            ['Smart platform', 'Android / Google TV, webOS, Tizen, non-smart', 'The platform decides which streaming apps are available.'],
        ]],
        'electronics/home-appliance' => ['verbs' => ['compare capacity', 'check efficiency', 'buy', 'install'], 'attrs' => [
            ['Product', 'Refrigerator, washing machine, microwave oven, blender, iron, rice cooker', 'Each appliance has its own capacity measure.'],
            ['Capacity', 'Refrigerator in litres; washing machine in kg; microwave in litres', 'Capacity should match the household size.'],
            ['Type', 'Fridge: single door, double door, side-by-side; washer: top load, front load, semi-automatic', 'Type sets space, water use and price.'],
            ['Power', 'Wattage; inverter compressor or motor', 'Inverter models use less electricity and run quieter.'],
        ]],
        'electronics/camera-photo' => ['verbs' => ['choose the type', 'compare sensor', 'buy', 'check shutter count'], 'attrs' => [
            ['Camera type', 'DSLR, mirrorless, compact, action camera, CCTV / security camera', 'Type decides size, lens options and use.'],
            ['Sensor size', 'Full frame, APS-C, Micro Four Thirds, 1-inch', 'Larger sensors handle low light better.'],
            ['Lens mount', 'Brand-specific mount (for example EF, RF, E, Z)', 'The mount decides which lenses fit.'],
            ['Shutter count (used)', 'Number of shots taken', 'A high shutter count on a used camera means wear.'],
        ]],
        'electronics/camera-accessories' => ['verbs' => ['match to the camera', 'compare', 'buy', 'use'], 'attrs' => [
            ['Item', 'Lens, tripod, memory card, battery, flash, bag, gimbal', 'Each accessory must match the camera model.'],
            ['Compatibility', 'Lens mount, battery model, hot-shoe type', 'An accessory for the wrong model will not fit or work.'],
            ['Memory card speed', 'Class 10, UHS-I / UHS-II, V30 / V60 / V90', 'Video recording needs a card with a fast enough write speed.'],
            ['Load rating', 'Maximum weight for tripods and gimbals', 'The load rating must exceed camera plus lens.'],
        ]],
        'electronics/mobile' => ['verbs' => ['compare specs', 'verify registration', 'buy', 'check warranty'], 'attrs' => [
            ['Condition', 'New (official), new (unofficial), used, refurbished', 'Official phones carry the local brand warranty; unofficial ones may not.'],
            ['Memory', 'RAM (GB) and storage (GB)', 'Storage cannot be upgraded on most phones, so buy enough.'],
            ['Network', '4G, 5G; single or dual SIM', '5G only matters where you have 5G coverage.'],
            ['Registration', 'IMEI registered with the national system (NEIR / BTRC)', 'An unregistered IMEI may be blocked from Bangladeshi networks.'],
            ['Battery', 'Capacity in mAh; charging watts', 'Larger capacity lasts longer; charging watts set charging time.'],
        ]],
        'electronics/mobile-accessories' => ['verbs' => ['match to the phone', 'compare', 'buy', 'check originality'], 'attrs' => [
            ['Item', 'Charger, cable, power bank, earphones, cover, screen protector, smartwatch', 'Each accessory must match the phone\'s port or model.'],
            ['Port and standard', 'USB-C, Lightning, micro USB; fast charging standard (PD, Quick Charge)', 'A charger supports fast charging only if both ends share the standard.'],
            ['Capacity', 'Power bank in mAh; charger in watts', 'Real usable capacity is lower than the label.'],
            ['Originality', 'Original, compatible, copy', 'Copy chargers can damage batteries and are a fire risk.'],
        ]],
        'electronics/telephony' => ['verbs' => ['choose', 'compare', 'install', 'use'], 'attrs' => [
            ['Product', 'Landline phone, cordless phone, PABX / IP-PBX, intercom, IP phone', 'Homes use single phones; offices use a PABX or IP system.'],
            ['Line type', 'Analogue, digital, VoIP / SIP', 'The phone must match the line or system it connects to.'],
            ['Extensions', 'Number of lines and extensions', 'Office systems are sized by extensions needed.'],
            ['Installation', 'Plug-in or technician installation', 'PABX systems need setup by an installer.'],
        ]],
        'electronics/home-stage-audio' => ['verbs' => ['match to the room', 'compare', 'connect', 'set up'], 'attrs' => [
            ['Product', 'Speaker, soundbar, home theatre, amplifier, microphone, mixer', 'Home and stage audio need very different power.'],
            ['Power output', 'Watts RMS (not peak)', 'RMS watts show real continuous power; peak figures are inflated.'],
            ['Channels', '2.0, 2.1, 5.1, 7.1', 'More channels give surround sound but need more space and wiring.'],
            ['Connectivity', 'Bluetooth, HDMI ARC, optical, AUX, XLR', 'Connections must match the TV, phone or mixer.'],
        ]],
        'electronics/portable-media' => ['verbs' => ['compare', 'check compatibility', 'buy', 'use'], 'attrs' => [
            ['Product', 'MP3 player, portable speaker, headphone, projector, e-reader', 'Each device has its own key spec.'],
            ['Battery life', 'Hours of playback', 'Rated hours are measured at moderate volume.'],
            ['Connectivity', 'Bluetooth version, Wi-Fi, USB, memory card slot', 'Newer Bluetooth versions connect more steadily.'],
            ['Water resistance', 'IP rating such as IPX4, IP67', 'The IP rating shows splash or immersion protection.'],
        ]],
        'electronics/radio' => ['verbs' => ['choose bands', 'compare', 'buy', 'use'], 'attrs' => [
            ['Bands', 'FM, AM (MW), SW', 'Bands decide which stations you can receive.'],
            ['Power', 'Battery, mains, rechargeable, solar or hand-crank', 'Battery and crank radios work during power cuts and storms.'],
            ['Tuning', 'Analogue dial or digital tuning with presets', 'Digital tuning finds and stores stations easily.'],
            ['Extras', 'Torch, USB / memory card player, Bluetooth', 'Extras make it useful as an emergency device.'],
        ]],

        /* ---------------- Export ---------------- */
        'export/leather-items' => ['verbs' => ['check the leather', 'compare', 'order', 'ship'], 'attrs' => [
            ['Leather type', 'Full grain, top grain, corrected grain, split, bonded or synthetic (PU)', 'Full and top grain last longest; bonded and PU are cheaper and wear faster.'],
            ['Tanning', 'Chrome tanned, vegetable tanned or combination', 'Vegetable tanned leather ages with a patina; chrome tanned is softer and more even in colour.'],
            ['Stitching and finish', 'Machine or hand stitched; edge painting; lining material', 'Even, tight stitching and sealed edges show how well the item was made.'],
            ['Order size', 'Single piece, wholesale or export order (MOQ)', 'Export and wholesale prices depend on quantity, so ask for the minimum order quantity.'],
        ]],
        'export/jute-items' => ['verbs' => ['check the weave', 'compare', 'order', 'ship'], 'attrs' => [
            ['Material', '100% jute, jute-cotton blend or laminated jute', 'Pure jute is fully biodegradable; laminated jute holds liquids but is less eco-friendly.'],
            ['Weave and weight', 'Hessian, burlap or fine weave; fabric weight in GSM', 'A heavier, tighter weave carries more weight and lasts longer.'],
            ['Handle and finish', 'Jute, cotton or rope handles; plain, printed or embroidered', 'Reinforced handles and clean seams matter for shopping and tote bags.'],
            ['Order size', 'Single piece, wholesale or export order (MOQ), custom printing', 'Custom logo printing and export prices usually need a minimum order quantity.'],
        ]],
    ];
}
