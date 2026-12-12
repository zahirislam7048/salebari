# SaleBari semantic SEO model

The framework: source context decides the central entity, the central entity decides the query
network, and the query network decides which pages exist. This file records those decisions so new
pages follow them.

## 1. Source context

SaleBari is an online classified marketplace for Bangladesh. Independent sellers open a stall and list
products and services; buyers contact them directly by WhatsApp or phone. SaleBari earns from seller
packages, not from taking payments. It can credibly claim: reviewed sellers, local listings by city,
bilingual (English / Bangla) buying guidance, and in-depth property guidance.

## 2. Central entity

**Online marketplace in Bangladesh** (buying and selling through listings).

## 3. Central search intent

Find, compare, check and buy (or sell) a specific item or service from a seller in Bangladesh.

Governing predicates: **find · compare · check · contact · buy · sell** (plus entity-specific verbs such
as *verify papers*, *measure*, *size to the room*, kept in `category_attribute_sets()`).

## 4. Entity model

Every sub category is an entity with attributes and values, stored in
`app/category_attributes.php` (45 sub categories, 4–5 attributes each). Each category page states:

1. what the entity is (definition first),
2. its attributes with real values and the relationship that makes each one matter,
3. the checks in the order a buyer acts,
4. the one question specific to that entity (also marked up as FAQPage).

Text that is the same on every page (how buying works, how to sell) lives once on `/help/` and
`/sell/` and is linked, not copied.

## 5. Core and outer sections

| Section | Pages | Role |
|---|---|---|
| Core | Category pages, category-in-city pages, product, stall, brand pages | Where buyers act; closest to revenue |
| Core (deepest) | Property: flat / apartment / land by city, size, Dhaka area, comparisons | Highest-value purchases, most complete coverage |
| Outer | Buying guides and calculators (`/guide/...`), Help, blog | Explain why the checks on core pages are true |

Link flow: outer → core (a guide links to the listings it explains), core → outer (a category page links
to the guide that supports a check). Siblings link only where they are compared.

## 6. Coverage gaps (next pages to build, in this order)

Property is the only vertical with outer pages. To make the other core sections believable, each needs a
small outer layer, built from the attributes already in the tables:

1. Electronics: AC tonnage by room size, inverter vs non-inverter AC, checking a phone's IMEI registration,
   TV size by seating distance.
2. Car & Bike: papers to check when buying a used vehicle, helmet sizing.
3. Agro: judging an animal's age by its teeth, buying livestock for Eid.
4. Travels: verifying a Hajj / Umrah agency licence, visa document checklist.
5. Household: solid wood vs board furniture, choosing a mattress.

One page per predicate + entity (e.g. *compare + inverter AC*), never one page per keyword variant.

## 7. Rules for new pages

- One job per page, stated in one sentence before writing.
- Answer the heading's question in the first sentence under it.
- Name an attribute only together with its values.
- Two entities in one sentence: state how they relate.
- Schema only for what is visible on the page.
- No word-count targets; length comes from attributes covered.

## 8. Internal link network

- Parent -> child: main category pages list their sections in a table, each with what it covers.
- Child -> parent: a sub sub category names its parent in the definition sentence; a product links to its
  category and to that category's comparison (`#compare`).
- Core -> outer: an attribute row links to the guide or tool that explains it
  (`category_attribute_links()`), with an anchor that states the relationship.
- Outer -> core: that guide or tool links back to the attribute it explains (`attribute_backlinks_html()`),
  so each relationship is declared from both ends.
- Open decision: the header menu (about 280 links) and footer (about 125) are on every page, so about 95% of
  each page's links are the same everywhere. Trimming the menu to main and sub categories (leaves reached
  from their sub category page) would make contextual links count for more. Not changed yet: it is a
  navigation change and needs the owner's decision.

## 9. AI search (AEO / GEO / AI Overviews / LLMs)

One layer on the same foundation, not a separate project:

- Passages: headings are questions and the first sentence under each answers it (category pages do this).
- Identity: every page points to one Organization node, `https://salebari.com/#org` (`ld_org_ref()`); the
  homepage and `ld_organization()` carry the same name, description, logo and sameAs.
- Consistent facts: a stated value (for example 1 katha = 720 sqft) must read the same on every page.
- Crawlers: robots.txt allows all crawlers, including AI ones. Keep it that way unless a decision says otherwise.
- Corroboration (off-site, not code): keep the Facebook and LinkedIn pages, Google Business Profile and
  directory listings using the same name, description, phone numbers and address.
- No FAQ schema for questions the page does not show, and no promise of a citation or AI Overview spot.

## 10. Measuring

Track by cluster in Search Console, not single keywords: unique queries per page and per category
cluster, impressions across the cluster, and queries where the ranking URL keeps changing
(cannibalisation, especially between category and category-in-city pages).
