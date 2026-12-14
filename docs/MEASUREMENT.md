# Measuring SaleBari's semantic SEO

Rankings for single keywords do not show whether the model works. Measure by cluster, in this order of
when each moves: unique queries per page → cluster impressions → average position → conversions.

## Clusters (Search Console → Performance → Pages → filter "Custom (regex)")

| Cluster | Section | Page regex |
|---|---|---|
| Property core | Core | `^https://salebari\.com/(real-estate/|(flat|apartment|land)-for-sale|[0-9]+-(bedroom|katha|bigha)|compare-locations/|property-for-sale/)` |
| Property outer | Outer | `^https://salebari\.com/(guides/(how-to-buy|ready-vs|land-|home-loan|buying-property|joint-venture|apartment-construction|hidden-costs|flat-or-plot)|tools/)` |
| Electronics core | Core | `^https://salebari\.com/electronics/` |
| Electronics outer | Outer | `^https://salebari\.com/guides/(ac-tonnage|check-phone-imei)` |
| Car & Bike | Core / Outer | `^https://salebari\.com/(car-bike/|guides/used-vehicle-papers)` |
| Agro | Core / Outer | `^https://salebari\.com/(agro/|guides/livestock-age)` |
| Travels | Core / Outer | `^https://salebari\.com/(travels/|guides/verify-hajj-umrah)` |
| Household | Core | `^https://salebari\.com/household/` |
| Products | Core | `^https://salebari\.com/details/` |

## Monthly checks (same day each month, last 28 days vs previous 28 days)

| Measure | Where | What it tells you |
|---|---|---|
| Unique queries per page (cluster average) | Pages → page → Queries, count rows | Semantic breadth; the first signal to rise |
| Cluster impressions and clicks | Pages with the cluster regex | Whether the cluster is being considered |
| Average position across the cluster | Same filter | Movement of the whole network |
| Queries whose ranking URL changes | Queries → a query → Pages; more than one URL | Cannibalisation (watch category vs category-in-city pages) |
| Outer → core clicks | GA4: page path = guide, next page = category | Whether declared links match behaviour |
| Rich results (FAQ) | Search Console → Enhancements | Whether FAQ markup is valid |
| Indexed pages per cluster | Pages report, filtered by sitemap | Cost of retrieval: pages Google chose not to index |
| WhatsApp / Call taps per category | Seller dashboard and GA4 events | Conversions on core pages: the last to move |

## Baseline

Record the first month's numbers for every cluster before judging any change. Compare each later month with
the baseline and with the month before; do not judge a new outer guide in its first 4–6 weeks.

## Coverage (no Search Console needed)

- Attribute coverage: every sub category has an attribute table (45 / 45).
- Outer coverage: sub categories with at least one guide linked from an attribute row
  (`category_attribute_links()`): currently 45 of 45, plus Jobs (see `TOPICAL-MAP.md`). Each new guide should raise this number.
