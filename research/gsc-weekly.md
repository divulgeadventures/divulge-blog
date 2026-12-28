# Weekly Search Console review (newest first, keep the latest 12)

## 2026-12-28

**How this run read the data:** Windsor.ai (Search Console, sc-domain:divulgeadventures.com; Claude in Chrome was not available to this scheduled run). The plan keeps only about 30 days, so there is no full previous-28-day comparison: the 28-day window is 28 Nov-25 Dec and the comparison is its first 14 days against its last 14 days. No Indexing report through the connector, so no "not indexed" counts and no publishing-pace warning can be given. (The 09:34 owner session wrote the first summary below; this weekly run replaced it with the full review.)

### Totals
- 28 days (28 Nov-25 Dec): 698 clicks, 60,866 impressions (CTR 1.1%).
- 28 Nov-11 Dec: 214 clicks, 18,615 impressions. 12-25 Dec: 484 clicks (+126%), 42,251 impressions (+127%).

### Kenya and Tanzania vs other countries (28 days)
- Kenya 228 clicks / 13,272 impr / pos 8.3; Tanzania 11 / 805 / pos 9.4. Together 34% of clicks, 23% of impressions.
- Abroad: Italy 61/4,740/pos 15.8, Germany 51/5,153/pos 21.0, Spain 51/5,181/pos 26.4, France 47/2,782/pos 20.7, US 42/6,089/pos 17.6, UK 26/3,871/pos 19.0, Netherlands 23/3,127/pos 21.6. Europe now brings more clicks than the US and UK together, mostly through translated posts (/it/, /de/, /es/, /nl/). Market lines added to markets/*.md.

### Top gainers / losers (clicks, 28 Nov-11 Dec -> 12-25 Dec)
- Up: /safari-while-pregnant/ 1 -> 11, /botswana-in-december/ 0 -> 10, /tipping-in-kenya/ 7 -> 14, /it/kenya-safari-packing-list/ 4 -> 10, /de/mafia-island/ under 10 impr -> 7 clicks.
- Down: /best-team-building-venues-near-nairobi/ 34 -> 23, /yellow-fever-requirements-ke-tz/ 8 -> 1, /kibeho-pilgrimage/ 7 -> 1, /botswana-in-january/ 6 -> 1, /diani-beach/ 4 -> 0 (impressions 995 -> 62, position 11.0 -> 16.9).

### Added to queues
- REFRESH_QUEUE.md Part 0 (top, `todo`), underperformers: twin-rivers-tigoni-team-building (950 impr, CTR 0.3%), kenya-park-fees (216 impr, pos 9.9, 1 click), amboseli-lodges (164 impr, pos 13.1, 0 clicks), kenya-fly-in-safari (clicks 2 -> 0), great-migration-month-by-month (240 impr, 1 click).
- REFRESH_QUEUE.md Part 0, striking distance: lake-bogoria-geysers-flamingos-rift-valley ("lake bogoria" 307 impr pos 8.8, Spanish version), kakamega-forest ("kakamega forest" 40 pos 9.8), lamu-island-guide ("lamu island" 157 pos 10.7, German version).
- TRIP_QUEUE.md Search Console fixes: G3 mount-bisoke-hike ("mount bisoke" 53 impr pos 11.0, still 0 clicks after G2). Every Kenya/Tanzania trip with low CTR was optimised in the last 14 days or by the owner today, so none were added.
- Market queues: nothing; every striking-distance query already has a ranking page.
- Skipped because the owner changed them today: diani-beach ("diani beach" 705 impr pos 8.5), tipping-in-kenya, yellow-fever-requirements-ke-tz, ngare-ndare-forest, ngorongoro-crater-lodges, masai-mara-with-kids, mandatory-travel-insurance-kenya-tanzania, tanzania-park-fees, trips 8080 and 9527. Already `todo`: zanzibar-holidays (986 impr, pos 20), chaka-ranch-team-building (210 impr, 0 clicks), burudani, nkasiri, lake-naivasha-lodges, botswana-in-january, namibia-hiking-safari, kenya-safari-in-december, masai-mara-safari-cost.
- Next in line if wanted: kenya-eta (198 impr, pos 6.5-11.6, 0 clicks), serengeti-safari-cost (97 impr, pos 6-8, 0 clicks), sossusvlei-guide (451 impr, CTR 0.9%), kibeho-pilgrimage (clicks 7 -> 1).
- Possible duplicates splitting clicks: /madaraka-express-safari/ (116 impr pos 7.1) vs /kenya-safari-by-train/; /masai-mara-hot-air-balloon-safari/ (66 impr) vs /masai-mara-balloon-safari/; /kakamega-forest/ vs /divulgeadventures-com-kakamega-forest/.

### Destination, activity and other pages: fixes for the owner (do with Claude)
1. /destinations/kenya-safari/ (192 impr, pos 33 -> 38, 2 clicks; "kenya safari in july" 43 pos 46.6, "safari holidays kenya" 22 pos 38.6, "nairobi safari holidays" 14 pos 44.1): still not fixed since 7 Dec and slipping. Title "Kenya Safari Packages & Holidays from Nairobi | Divulge Adventures"; one H1 "Kenya Safari Packages"; 150-word intro above the trip grid (parks, best months, price-from by tier); FAQ (cost, best time, how many days); link it from /kenya-safari-cost/, the Kenya month posts and /kenya-safari-holidays/ with the anchor "Kenya safari packages".
2. /tanzania-national-parks/ (145 impr, pos 16-17, 0 clicks; "tanzania national parks" 19 pos 19.8, "tanzania parks" 17 pos 18.5, "tanzania park" 15 pos 15.9) and /de/tanzania-national-parks/ ("nationalpark in tansania" 134 impr pos 12.4): title "Tanzania National Parks: Map, Fees & Best Time"; a table of every park (region, best for, best months, fee checked) near the top; a park map; FAQ; links to /tanzania-park-fees/ and Tanzania trips; then update the German version.
3. /when-to-go-on-safari/ (248 impr, pos 46-59, 0 clicks; "best time to go on safari" 69 pos 66.5) while /es/when-to-go-on-safari/ gets 255 impr pos 16.8: the English page is far off. H1 and title "Best Time to Go on Safari in Africa (Month by Month)"; a month-by-country table (Kenya, Tanzania, Uganda, Rwanda, Botswana, Namibia) at the top; a section "Cheapest time for a safari" (it shows for "which time of year is cheapest for safari" at pos 12.4); FAQ; link the month posts.
4. /kenya-national-parks/ (86 impr, pos 29-37, 0 clicks; "kenya national park" 26 pos 32.4, "kenya national parks" 14 pos 41): title "Kenya National Parks: Map, Fees & Best Parks"; park table with fees (link /kenya-park-fees/), best months, distance from Nairobi; FAQ; internal links from the park posts with the anchor "Kenya national parks".
5. Old trip URLs getting impressions: /trip/mout-kemya/ (37 impr, pos 34) and /trip/mount-kenya/ (28 impr, pos 24) are not in the trip list; 301-redirect both to the matching live Mount Kenya trip (for example /trip/5-days-mt-kenya-sirimon-to-chogoria-traverse/). /hike/5-days-sirimon-to-chogoria-mt-kenya-climbing (58 impr, still showing for "hiking outdoor gear hub") still needs the redirect from 7 Dec.

### Indexing
- Not read (no Chrome; the connector has no Indexing report). No publishing-pace check possible this week.

### SEO titles and meta descriptions changed for CTR (owner approved 28 Dec 2026)
Pages: 8352 yellow-fever-requirements-ke-tz, 11789 tipping-in-kenya, 13507 diani-beach, 13896 ngare-ndare-forest, 11517 ngorongoro-crater-lodges, 14958 masai-mara-with-kids, 14771 mandatory-travel-insurance-kenya-tanzania, 11765 tanzania-park-fees (fixes/2026-12-28-01-ctr-seo-titles.json, type seo_meta), trips 8080 and 9527 (trips/seo-2026-12-28-ctr-8080-9527.json). Focus keywords unchanged. Check their CTR again from about 11 Jan 2027 (two weeks after the change).

## 2026-12-07

**How this run read the data:** Claude in Chrome was not available to this scheduled run, so the figures come from Search Console through the Windsor.ai connector (read-only, property sc-domain:divulgeadventures.com). Its trial only reaches back 30 days, so the "previous 28 days" comparison was not possible: the comparison below is the first 14 days (7-20 Nov) against the last 14 days (21 Nov-4 Dec) of the 28-day window 7 Nov-4 Dec 2026. The Indexing > Pages report is not available through the connector, so there are no "not indexed" counts this week.

### Totals (property level)
- 28 days (7 Nov-4 Dec): 279 clicks, 25,627 impressions.
- 7-20 Nov: 111 clicks, 9,914 impressions, average position about 20.
- 21 Nov-4 Dec: 168 clicks (+51%), 15,713 impressions (+58%), average position about 12.5.
- Countries: Kenya 158 clicks / 9,184 impr (pos 9.2), US 33 / 4,827 (pos 21.9), UK 15 / 2,709 (pos 24.7), India 9 / 1,220 (pos 11.9).

### Top 5 gaining pages (clicks, 7-20 Nov -> 21 Nov-4 Dec)
1. /ultimate-namibia-safari-guide/: 2 -> 9 clicks (impressions 973 -> 290, the retarget away from "namibia safari" is working).
2. /diani-beach/: 1 -> 6 clicks, impressions 164 -> 2,669 (pos 10.4; CTR only 0.25%).
3. /yellow-fever-requirements-ke-tz/: 4 -> 9 clicks, impressions 740 -> 1,172 (pos 8.2).
4. /kibeho-pilgrimage/: 0 -> 4 clicks, impressions 16 -> 233.
5. /tipping-in-kenya/: 5 -> 9 clicks, impressions 343 -> 516 (pos 5.4).
Also up: /best-team-building-venues-near-nairobi/ 31 -> 34 clicks (still the top page, 65 clicks in 28 days); /kenya-park-fees/ position 46.5 -> 8.9.

### Top 5 losing pages
1. /kenya-honeymoon-safari/: impressions 363 -> 39 (-89%), 0 clicks, pos about 20.
2. /botswana-in-january/: 5 -> 2 clicks (-60%) at pos 5.3.
3. /best-masai-mara-camps-by-budget/: 2 -> 0 clicks, impressions 258 -> 152.
4. /ol-pejeta-safari-cottages/: position 11.0 -> 38.3, impressions 92 -> 31 (already a `todo` refresh row).
5. /naivasha-corporate-retreat/: 2 -> 0 clicks (published 4 Nov, too new to queue).

### Added to queues
- REFRESH_QUEUE.md Part 0 (top, `todo`): kenya-honeymoon-safari, best-masai-mara-camps-by-budget, kenya-safari-cost, diani-beach, lake-naivasha-lodges, botswana-in-january, namibia-hiking-safari (each with its GSC note and fix).
- TRIP_QUEUE.md (new "Search Console fixes" section at the top): G1 gorilla-and-chimpanzee-trekking-safari, G2 mount-bisoke-hike. Five other low-CTR trips are already `todo` in the Rank Math rows (R45, R46, R53, R63, R88); listed under the new section.
- Market queues: nothing added; every striking-distance query already has a ranking page.
- Striking-distance queries used: "diani beach" (2,118 impr, pos 8.8), "kenya safari for honeymooners" (129, pos 18.7), "namibia hiking safari" (98, pos 15.2), "naivasha lodges" (62, pos 11.7), "kenya safari for photographers" (55, pos 18.8, trip R46 already queued). Already queued and left alone: "nkasiri adventure park nairobi" (56, pos 10.7) and "burudani adventure park" (52, pos 8.4), both `todo` in Part 0b.
- Old posts (6+ weeks) with under 50 impressions: 61 of them. Only kenya-safari-cost was queued (money topic). Nine show 0 impressions, including possible duplicates: luxury-safari-lodges-in-kenya (vs /luxury-safari-lodges/), masai-mara-hot-air-balloon-safari (vs /masai-mara-balloon-safari/), madaraka-express-safari (vs /kenya-safari-by-train/), tanzania-safari-and-zanzibar and tanzania-safari-guide. Worth checking whether these are redirected, noindexed or duplicates before any refresh.

### Destination, activity and other pages: fixes for the owner (do with Claude)
1. /destinations/kenya-safari/ (32 impr, pos 16.1, 0 clicks): the main money page barely shows. Title "Kenya Safari Packages & Tours | Divulge Adventures" style with a price-from; one H1 "Kenya Safari Packages"; a 150-word intro above the trip grid (parks, best months, price range by tier); an FAQ (cost, best time, how many days); link it from /kenya-safari-cost/, /masai-mara-national-reserve-experience/ and the Kenya month posts with the anchor "Kenya safari packages".
2. /destinations/namibia-safari/ (2 impr): the guide post now gets the Namibia impressions (1,263 impr at pos 48.6). Add an intro and FAQ, title "Namibia Safari Packages & Tours", H1 "Namibia Safari Packages", and make sure every Namibia post links it with that anchor in the first 150 words.
3. /activities/corporate-team-building-events/ (20 impr, pos 11.6, 0 clicks; ranks for "affordable team building venues in nairobi"): the blog venue list gets 65 clicks while the selling page gets none. Title "Corporate Team Building in Nairobi & Kenya", an intro with packages and per-person price-from, a quote form above the fold, and a link from /best-team-building-venues-near-nairobi/ near the top ("team building packages").
4. /category/team-building/ (43 impr, pos 9.8, 1 click; shows for "best places for team building in nairobi"): add a short category description (100-150 words) with links to the venue list and the activity page, and a clickable Rank Math title/meta for the category.
5. /group-safaris/student-study-tour-safaris/ (46 impr, pos 38.9, 0 clicks): title and H1 "Student Study Tours in East Africa", add sample itineraries (Kenya, Tanzania, Rwanda), price per student, safety and supervision, and an FAQ; link the study-tour posts (rwanda-study-tour, university-study-tour-kenya, serengeti-field-trip).
Also: /hike/5-days-sirimon-to-chogoria-mt-kenya-climbing (38 impr, pos 11.9) is an old URL showing for unrelated searches ("under armour", "yeti mugs"); 301-redirect it to /trip/5-days-mt-kenya-sirimon-to-chogoria-traverse/. And spam-looking URLs such as /page/24/?m=dita-garbo-im-an-icon-darling-hoodie-... are getting impressions: check whether ?m= search pages are indexable and noindex them.

### Indexing
- Not read this week (no Chrome; the connector has no Indexing report). No warning can be given on publishing pace.
