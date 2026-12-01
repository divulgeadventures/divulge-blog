# Refresh queue (older Divulge Diaries posts)

One older post is rewritten in place each day (same URL and publish date) and brought fully up to TEMPLATE.md. Work top to bottom: take the first row whose status is `todo`.

> **DAILY REFRESH ON (owner decision, 24 Nov 2026):** refresh ONE post per day: take the first `todo` row from the top of this file (Part 0 first, then the parts below, in order). Skip rows whose status starts with `skip`.

Columns: slug Reading the current post for any refresh: use site-data/post-content/<slug>.json (full HTML saved twice a day by the snapshot job for every todo row) instead of opening divulgeadventures.com.

| focus keyword | category | notes | status

- Read the live post first (WebFetch https://divulgeadventures.com/<slug>/). Keep accurate, useful facts (verify them), drop anything vague, wrong, padded or dated.
- Remove any year from the title (e.g. "2026 Migration Forecast" becomes a timeless title). Mention a year only next to a dated fact such as a fee "(checked <Month YYYY>)".
- Remove any link written as plain text or in markdown style (for example "[https://...](https://...)" or a bare URL in a sentence) and replace it with a proper HTML link with descriptive anchor text. Remove links to pages that do not exist (check with WebFetch).
- Fix words that run together around links or full stops (e.g. "world.However", "theMasai Mara", "Parkoffers") and remove stray characters or headings pasted into paragraphs.
- "Differentiate" notes say how this post must differ from a similar post so the two do not compete in Google.
- Status values: `todo`, `done YYYY-MM-DD`.

## Part 0: broken links and Search Console quick wins (do these first, top to bottom)

These posts already rank on Google (Rank Math Analytics, 8 October 2026). Keep each post aimed at the search it already ranks for: use that exact phrase as the focus keyword and work it into the title, first sentence and an H2. Write a title and meta description that make searchers want to click (a clear benefit, a number, the current season), because ranking without clicks is wasted.

| slug | focus keyword | category | notes | status |
|---|---|---|---|---|
| masai-mara-national-reserve-experience | masai mara national reserve | Destination Tips | PRIORITY (owner 30 Nov 2026, Semrush competitor gap): "masai mara" 14,800/mo US, "where is masai mara located" 18,100 and "masai mara national reserve" 8,100; masaimara.travel ranks #1-4 and we have no main Mara guide (25 niche Mara posts). Turn this post into the Masai Mara pillar, 2,500+ words: where the reserve is (Narok County, distance and drive/flight time from Nairobi, map embed or clear directions), size and the Mara Triangle vs Narok side, conservancies vs reserve (keep the current comparison as one section), wildlife and the migration months, entry fees (verify on the Narok County / Mara Triangle sites, say when checked), where to stay by budget, how many days. Link every Mara post once (camps by budget, safari cost, entrance fee, best time, balloon, Mara Triangle, conservancies) and /destinations/kenya-safari/. Fix the duplicate H1 Semrush found on this page. Keep the URL. | done 2026-12-01 |
| maasai-culture-village-visits-and-traditions | maasai people | Safari Themes | PRIORITY (owner 30 Nov 2026, Semrush competitor gap): "maasai" 6,600/mo US and "maasai maasai" 8,100; competitors rank #15-18. Retarget this post to "maasai people" (title, first sentence and an H2): who the Maasai are, where they live in Kenya and Tanzania, culture, dress and beadwork, the adumu jumping dance, cattle and diet, ceremonies, modern life and conservancies, respectful village visits. Link /maasai-village-cultural-tour-tanzania/ once and the Masai Mara conservancy posts. Differentiate from maasai-village-cultural-tour-tanzania (a Tanzania tour post). Keep the URL. | todo |
| namibia-in-december | namibia in december | Destination Tips | PRIORITY (owner 30 Nov 2026, Semrush US): close to page 1; do before every other todo row. Ranks 14 for "namibia in december". Keep that exact phrase in the title, first sentence and an H2; add December weather by region, where wildlife is, rainfall, prices and a sample route; link /destinations/namibia-safari/ and the Namibia trips. | todo |
| ol-pejeta-safari-cottages | safari cottages ol pejeta | Accommodation Guide | PRIORITY (owner 30 Nov 2026, Semrush US): close to page 1; do before every other todo row. Ranks 14 for "safari cottages ol pejeta" (90/mo). Use "Ol Pejeta Safari Cottages" in the title, first sentence and an H2; verify current rooms, what is included and conservancy fees (say when checked); link the Laikipia/Ol Pejeta trips. | todo |
| amboseli-national-park | amboseli national park | Destination Tips | PRIORITY (owner 30 Nov 2026, Semrush US): close to page 1; do before every other todo row. Ranks 19 (170/mo). Strengthen as the Amboseli guide: best time, entry fees (verify KWS, say when checked), where to stay by tier, how long to stay, Kilimanjaro views; link Amboseli trips and /destinations/kenya-safari/. | todo |
| ngorongoro-crater-lodges | ngorongoro crater accommodation | Accommodation Guide | PRIORITY (owner 30 Nov 2026, Semrush US): close to page 1; do before every other todo row. Ranks 24 for "ngorongoro crater accommodation". Make that the focus keyword (title, first sentence, an H2); group lodges by rim/off-rim and by Mid-range, Luxury and Premium Luxury; link the Tanzania trips. | todo |
| best-attractions-in-uganda | places to see in uganda | Destination Tips | PRIORITY (owner 30 Nov 2026, Semrush US): close to page 1; do before every other todo row. Ranks 24 for "places to see in uganda" (70/mo) and 52 for "uganda places to see". Use "places to see in Uganda" in the title and first sentence; add a short best-for line per place; link the Uganda trips and /destinations/uganda-safari/. | todo |
| ultimate-namibia-safari-guide | namibia safari guide | Destination Tips | FIX FIRST (owner request 6 Nov, Search Console). READ THE CURRENT POST FROM site-data/post-content/ultimate-namibia-safari-guide.json (field content_html), not from the live site. this post ranks ~74 for "namibia safari" and competes with the Namibia destination page, which must own that keyword. Retarget the post to "namibia safari guide" (a planning guide: regions, best time by month, getting around, self-drive vs guided, costs by tier, sample 7-10 day routes). Do NOT use "namibia safari" alone as the focus keyword, title start or H1. In the first 150 words link https://divulgeadventures.com/destinations/namibia-safari/ with the anchor "Namibia safari packages", and link it again in the Trip CTA. Link every other Namibia post in CONTENT_MAP.md and site-data/posts.json (Etosha, Sossusvlei, Swakopmund, Skeleton Coast, Fish River Canyon, first-time mistakes, guided vs self-drive, Botswana vs Namibia, hiking safari, tips 101, Namibia group posts that exist). Keep the URL. | done 2026-11-11 |
| divulgeadventures-com-kakamega-forest | kakamega forest | Destination Tips | FIX FIRST: the live post shows raw markdown-style links as text (e.g. "[https://...](https://...)" and a Kenya Forest Service URL in brackets) and links to /kakamega-forest-kenya-safari-guide/, which does not exist. Rewrite with proper <a href> links (descriptive anchor text, Kenya Forest Service as the external authority link). Was filed under Safari Themes: move to Destination Tips. | done 2026-10-11 |
| lake-bogoria-geysers-flamingos-rift-valley | lake bogoria | Destination Tips | FIX FIRST: the live post shows 8 raw markdown-style links as text, several ending in "?utm_source=gemini", and links to itself; replace with proper <a href> links with descriptive anchor text and remove the self-links and tracking parameters. Was filed under Safari Themes: move to Destination Tips. | done 2026-10-12 |
| lake-nakuru-safari-guide | lake nakuru day trip from nairobi | Safari Themes | FIX FIRST: the live post has 10 link problems: link code inside the "Recommended Itineraries" heading and its table-of-contents entry, raw markdown links, bare "www.lakenakurukenya.com" text with "+ 1"/"+ 2" citation leftovers, and links to /safari-national-parks/kenya-national-parks/lake-nakuru-national-park/ (check it exists; if not, link /lake-nakuru-national-park/). Day trip / overnight from Nairobi: timings, route, combine with Naivasha. Link the park guide. | done 2026-10-13 |
| discovering-laikipia-wilderness | laikipia wilderness | Destination Tips | Already position 8 for "laikipia wilderness" (86 impressions, 0 clicks): the priority is a much more clickable title and meta description. Keep the topic broad (Laikipia region, conservancies, wildlife, black leopards, getting there, when to go). Do not change the URL. | done 2026-10-08 |
| masai-mara-safari-cost | masai mara safari cost | Safari Planning Tips | Ranks 30-40 for "masai mara cost", "masai mara prices" and "masai mara price": use those exact phrasings in headings and the FAQ (e.g. an H2 "Masai Mara Safari Prices Per Person"). Mara-specific costs (fees, camps by tier, road vs fly-in). Differentiate from /kenya-safari-cost/ (whole-country) and link it. | done 2026-11-24 |
| best-attractions-in-uganda | attractions in uganda | Destination Tips | Ranks 23-27 for "attractions in uganda" and "uganda attractions" and climbing: use both phrasings. Non-park attractions too (Jinja/Source of the Nile, Lake Bunyonyi, Kampala, Sipi Falls). Link the Uganda parks post. | done 2026-11-25 |
| masai-mara-sustainable-tourism | eco lodge masai mara | Accommodation Guide | Ranks 15 for "eco lodge masai mara": use that phrase. No year in title. | todo |
| hot-air-balloon-safari | hot air balloon safari | Safari Themes | skip (merged into /masai-mara-balloon-safari/ 24 Nov 2026) |
| masai-mara-balloon-safari | masai mara hot air balloon safari | Safari Themes | LINK FIX: two bare URLs written in sentences (governorsballoonsafari.com, maasaimara.com) and a broken word "aasai" next to the second; replace with proper links and fix the text. Mara balloon only: launch sites, times, what's included, cost range (verify). Differentiate from the general /hot-air-balloon-safari/ post and link it. | done 2026-10-14 |
| kenya-safari-by-train | madaraka express safari | Safari Themes | LINK FIX: three bare URLs written in sentences (savetheelephants.org, kws.go.ke, metickets.krc.co.ke); replace with proper links with descriptive anchor text. SGR to Tsavo: stations, classes, booking (verify on official site). | done 2026-10-15 |
| night-game-drives-in-kenya | night game drives in kenya | Safari Themes | LINK FIX: two bare URLs written in sentences (kws.go.ke, an Ol Pejeta tariff PDF); replace with proper links with descriptive anchor text. Where allowed (conservancies, specific parks), what you see. | done 2026-10-16 |
| mara-naboisho-conservancy | mara naboisho conservancy | Destination Tips | LINK FIX: raw link text "[https://divulgeadventures.com/masai-mara-national-reserve/](...)" visible in the sentence "Located adjacent to the famous"; replace with a proper link to the Reserve vs Conservancy post. | done 2026-10-17 |
| kenya-safari-packing-list | kenya safari packing list | Safari Planning Tips | TEXT FIX: raw formula code is visible to readers ("300\mathrm{mm}+" and "15{kg}"); write plain "300mm+" and "15kg". Include a downloadable-style checklist table, luggage limits on light aircraft (verify), clothing colours. | done 2026-10-18 |
| luxury-safari-lodges | luxury safari lodges in kenya | Accommodation Guide | LINK FIX: the Four Seasons link carries "utm_source=google" tracking parameters (remove them) and "luxury safari" link runs into "lodges" with no space. Kenya luxury lodges and camps by area, from official sites only; no unverified rates. | done 2026-10-19 |


## Part 0b: Rank Math 96 expansions (owner 30 Nov 2026; after the Part 0 todo rows, before Part 1)

| slug | focus keyword | category | notes | status |
|---|---|---|---|---|
| african-safari-guide | african safari guide | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| mount-kilimanjaro | mount kilimanjaro | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| chaka-ranch-team-building-2-days-1-night | chaka ranch team building | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| best-team-building-venues-near-nairobi | team building venues near nairobi | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| nkasiri-adventure-park-team-building | nkasiri adventure park | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| burudani-adventure-park-team-building | burudani adventure park | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| samburu-national-game-reserve | samburu national reserve | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |
| mara-triangle | mara triangle | (keep current) | RANK MATH 96 (owner 30 Nov 2026): this post scores below the owner's 96 minimum mainly because it is short (under 2,000 words) and the keyword is thin. Expand to 2,500+ useful words (verified facts, costs and seasons with "checked" dates, a comparison table, 4+ images), keep the current focus keyword unless the notes on another row say otherwise, bring density to 1.05-1.3%, and run validate.py (rankmath_gate.py must pass). Keep the URL. | todo |

## Part 1: duplicate topics (owner decision: leave as they are)

The owner has decided to keep these ten posts unchanged. Do NOT refresh, redirect or delete any of them, never add them back to this queue (including under "After the queue is done"), and do not ask the owner to redirect them. Linking to them from other posts is fine.

- /amboseli-national-park/ and /amboseli-national-park-2/
- /serengeti-national-park/ and /serengeti-national-park-2/
- /ol-pejeta-conservancy/ and /ol-pejeta-conservancy-2/
- /mara-triangle/ and /mara-triangle-2/
- /samburu-national-game-reserve/ and /samburu-game-reserve-kenya/

## Part 2: high-value posts

| slug | focus keyword | category | notes | status |
|---|---|---|---|---|
| masai-mara-entrance-fee | masai mara entrance fee | Safari Planning Tips | Fees change: verify current Narok County / Mara Triangle fees on official sources, show per season and per visitor type in a table, say when checked. | todo |
| best-time-to-visit-masai-mara | best time to visit masai mara | Destination Tips | Month-by-month Mara conditions beyond the migration (green season, prices, crowds, rain). Link /great-migration-month-by-month/ for herd movements. | todo |
| great-wildebeest-migration | mara river crossing | Great Migration & River Crossing | Refocus on Mara River crossings: when (months, time of day), where (crossing points), how to see one, patience and luck, reserve rules at crossings. Current title has a year: replace. Link /great-migration-month-by-month/. Also mark the Cluster 2 row "mara river crossing best time" in CONTENT_MAP.md as done with this URL. | todo |
| serengeti-migration-ultimate-guide | serengeti migration | Great Migration & River Crossing | Tanzania side only: calving in Ndutu, Grumeti, northern Serengeti/Kogatende. Link the pillar and /serengeti-national-park/. | todo |
| what-to-pack-for-tanzania-safari-checklist | what to pack for tanzania safari | Safari Planning Tips | Tanzania specifics (Ngorongoro cold mornings, Kilimanjaro add-on, Zanzibar). Differentiate from the Kenya packing list and link it. | todo |
| best-time-of-year-to-visit-tanzania-safari | best time to visit tanzania | Destination Tips | Month-by-month table by park (Serengeti, Ngorongoro, Tarangire, southern parks, Zanzibar). | todo |
| best-national-parks-in-tanzania | best national parks in tanzania | Destination Tips | Comparison table (park, best for, best months, how to reach). Link each park post. | todo |
| best-national-parks-to-visit-in-uganda | best national parks in uganda | Destination Tips | Was filed under Safari Themes: move to Destination Tips. Title is all caps: fix. Parks only; differentiate from /best-attractions-in-uganda/. | todo |
| masai-mara-national-reserve-experience | masai mara reserve vs conservancy | Destination Tips | Comparison table (crowds, night drives, walking, off-road, cost). Link each conservancy post. | skip (covered by the 2026-12-01 Masai Mara pillar refresh of this slug, which keeps the comparison table) |
| tanzania-safari-guide | tanzania safari on a budget | Safari Planning Tips | Budget tactics (camping, shoulder season, group joining, shorter circuits); verified fees. | todo |
| divulge-adventures-the-big-five-guide | big five animals | Safari Themes | Where to see each of the Big Five in Kenya, Tanzania, Uganda, Rwanda, Botswana, Namibia (table). | todo |
| nairobi-national-park | nairobi national park | Destination Tips | Half-day and full-day options, gates, fees, combining with the Sheldrick and Giraffe Centre. | todo |
| zanzibar-beach-holidays-extension | zanzibar beach holiday after safari | Destination Tips | How to add Zanzibar (flights from Arusha/Serengeti, nights, beaches by area). | todo |

## Part 3: park, conservancy and theme posts

| slug | focus keyword | category | notes | status |
|---|---|---|---|---|
| 8-best-of-amboseli-national-park-attractions | things to do in amboseli | Destination Tips | skip (merged into /amboseli-national-park/ 24 Nov 2026) |
| lake-nakuru-national-park | lake nakuru national park | Destination Tips | Full park guide. Differentiate from the two other Lake Nakuru posts. | todo |
| lake-nakuru-national-park-attractions | things to do in lake nakuru | Destination Tips | skip (merged into /lake-nakuru-national-park/ 24 Nov 2026) |
| tsavo-west-national-park | tsavo west national park | Destination Tips | Full guide (Mzima Springs, Shetani lava, rhino sanctuary, SGR access). | todo |
| tsavo-east-national-park-attractions | tsavo east national park | Destination Tips | Full guide incl. attractions (Lugard Falls, Aruba Dam, Yatta Plateau). | todo |
| ngorongoro-national-park | ngorongoro crater safari | Destination Tips | Crater guide (descent rules and time limits, fees, where to stay on the rim). Differentiate from the photography post. | todo |
| ngorongoro-crater-wildlife | ngorongoro crater photography | Safari Themes | Photography angle only. Link the crater guide. | todo |
| tarangire-national-park | tarangire national park | Destination Tips | Full park guide. Link /elephant-walking-safari/ for walking. | todo |
| elephant-walking-safari | tarangire walking safari | Safari Themes | Walking safari angle only. | todo |
| lake-manyara-national-park | lake manyara national park | Destination Tips | | todo |
| ruaha-national-park | ruaha national park | Destination Tips | | todo |
| julius-nyerere-national-park | nyerere national park | Destination Tips | Boat safaris on the Rufiji, fly-in access. | todo |
| southern-circuit-tanzania-safari-itinerary | southern tanzania safari | Destination Tips | Itinerary table combining Nyerere and Ruaha. | todo |
| conquering-mount-kilimanjaro | kilimanjaro machame route | Destination Tips | Machame route day by day, altitude sickness prevention (cite NHS/CDC). | todo |
| chimpanzee-trekking-mahale-mountains | mahale chimpanzee trekking | Destination Tips | Access (fly-in), best months, permit rules (verify). | todo |

| namibia-safari-tips-101-travel-tips | namibia travel tips | Safari Planning Tips | Practical tips (driving distances, fuel, cash, water, seasons). | todo |
| first-time-namibia-safari-mistakes | first time namibia safari | Safari Planning Tips | Mistakes angle only. | todo |
| why-choose-guided-namibia-safaris | namibia self drive vs guided | Safari Planning Tips | Comparison table. | todo |
| olare-motorogi-conservancy | olare motorogi conservancy | Destination Tips | | todo |
| mara-north-conservancy-safari | mara north conservancy | Destination Tips | | todo |
| lemek-conservancy-safari | lemek conservancy | Destination Tips | | todo |
| siana-conservancy-maasai-mara | siana conservancy | Destination Tips | | todo |
| ol-kinyei-conservancy-kenya | ol kinyei conservancy | Destination Tips | | todo |
| nashulai-masai-conservancy | nashulai conservancy | Destination Tips | | todo |
| solio-game-reserve | solio game reserve | Destination Tips | | todo |
| ol-pejeta-safari-cottages | ol pejeta safari cottages | Accommodation Guide | From the property's official site only. | todo |
| safe-family-safari-planning | family safari in kenya | Safari Themes | Age limits at camps, child-friendly parks, malaria advice (cite CDC/NHS). | todo |
| tanzania-honeymoon | tanzania honeymoon | Safari Themes | Differentiate from the Kenya honeymoon pillar. | todo |
| solo-female-safari | solo female safari | Safari Themes | | todo |
| maasai-village-cultural-tour-tanzania | maasai village tour tanzania | Safari Themes | Tanzania only. | todo |
| maasai-culture-village-visits-and-traditions | maasai village visit kenya | Safari Themes | Kenya only. Link the Tanzania post. | todo |

## Not in the queue

- Team Building posts (Chaka Ranch, best venues near Nairobi, Nkasiri, Burudani): written recently, refresh later.

## After the queue is done

Start again from the top with posts last refreshed more than 6 months ago, updating fees, seasons and links to newer posts. Never include the ten Part 1 posts.
