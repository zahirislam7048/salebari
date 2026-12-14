# Topical map: SaleBari

How SaleBari builds topical authority for its central entity, **"বাংলাদেশের অনলাইন মার্কেটপ্লেস"** (Bangladesh's online marketplace).
See `SEMANTIC-SEO.md` for the source context and the rules for writing a page.

**Rule:** every sub category (core page) gets at least one outer guide. The guide answers the attribute buyers find hardest
to judge, links back from that attribute row (`category_attribute_links()`), and links to the listings
(`guide_data_outer.php`, `'links'`). Write one page per predicate and entity, never one page per keyword variant.
Write a brief in `docs/briefs/` first.

Status: **Done** = live guide, **Next** = next batch, **Planned** = later.

| Section | Sub category | Outer guide (attribute it explains) | Status |
|---|---|---|---|
| Real estate | apartment | 10 property guides + calculators | Done |
| Real estate | land | land records, size converter, flat or plot | Done |
| Real estate | construction-material | construction quality and safety (Grade) | Done |
| Real estate | commercial-space | Renting a shop or office: approved use, advance and running costs | Done |
| Real estate | sanitary | Commode and basin: drain outlet (S-trap / P-trap) and flush type | Done |
| Electronics | cooling-heating | AC tonnage for room size (AC capacity, Compressor) | Done |
| Electronics | mobile | Check a phone's IMEI (Registration, Condition) | Done |
| Electronics | tv-video | TV size by viewing distance (Screen size, Resolution) | Done |
| Electronics | home-appliance | Refrigerator size for your family (Capacity) | Done |
| Electronics | mobile-accessories | Fast charging standards and fake chargers (Port and standard, Originality) | Done |
| Electronics | camera-photo | Buying a used camera: shutter count and sensor size | Done |
| Electronics | camera-accessories | Memory card speed classes (Memory card speed) | Done |
| Electronics | home-stage-audio | Speaker power: RMS vs peak watts (Power output) | Done |
| Electronics | telephony | PABX lines and extensions for a small office (Extensions) | Done |
| Electronics | portable-media | Water resistance ratings: IPX4 to IP68 (Water resistance) | Done |
| Electronics | radio | FM, AM and shortwave bands (Bands) | Done |
| Car & Bike | three-wheeler | Used vehicle papers (Papers) | Done |
| Car & Bike | commercial-vehicle | Used vehicle papers (Papers) | Done |
| Car & Bike | bike-accessories | Helmet size and safety marks (Helmet size, Helmet type) | Done |
| Car & Bike | accessories | Engine oil grades: what 10W-40 means (Engine oil grade) | Done |
| Car & Bike | rental | Renting a car or pickup: what the price includes (What is included) | Done |
| Agro | livestock | Livestock age by teeth (Age) | Done |
| Agro | fish | Telling fresh fish from stale or formalin fish (Freshness) | Done |
| Agro | poultry | Poultry vaccination schedule (Vaccination) | Done |
| Agro | birds | Which birds are legal to keep and sell (Legal status) | Done |
| Travels | umrah-package | Verify a Hajj or Umrah agency (Agency licence) | Done |
| Travels | hajj-package | Verify a Hajj or Umrah agency (Agency licence) | Done |
| Travels | visa-processing | Visa document checklist (Documents) | Done |
| Travels | air-ticket | Fare rules: refund, date change and baggage (Fare rules, Baggage) | Done |
| Travels | tour-package | What a tour package should include (Inclusions) | Done |
| Travels | hotel-booking | Hotel meal plans and cancellation terms (Meal plan, Cancellation) | Done |
| Travels | bus-ticket | AC, non-AC and sleeper coaches (Coach type) | Done |
| Travels | train-ticket | Seat classes on Bangladesh Railway (Seat class) | Done |
| Travels | saint-martin-ship-ticket | Saint Martin season and ship rules (Season) | Done |
| Travels | doctor-appointment | Paperwork for treatment in India (Paperwork) | Done |
| Household | furniture | Solid wood vs board (Material) | Done |
| Household | office-furniture | Solid wood vs board (Material); ergonomic chair guide later | Done |
| Household | bedding | How to choose a mattress (Size, Material, Firmness) | Done |
| Household | kitchenware | Non-stick, steel or cast iron: which cookware for gas and electric stoves (Material, Stove compatibility) | Done |
| Household | decoration | Choosing floor tiles: size, finish and grade (Material) | Done |
| Household | furniture-accessories | Drawer channels and hinges: sizes and load (Size and fitting) | Done |
| Household | cleaner | Which cleaner for which surface (Surface, Active ingredient) | Done |
| Household | pest-control | Termite and cockroach control: safe methods (Method, Safety) | Done |
| Household | stationery-craft | Paper GSM and sizes (Paper weight and size) | Done |
| Household | bathroom-accessories | Bathroom fittings: steel grades and rust (Material) | Done |
| Jobs | jobs | Spotting a fake job offer that asks for money | Done |

**Coverage:** 45 of 45 sub categories have an outer guide, plus one for Jobs (46 topics). Batch 2 data: `app/guide_data_outer2.php`.
