# Trip Optimiser guide (WP Travel Engine trip pages)

Goal: make every trip page on divulgeadventures.com rank on Google for its own specific search and get cited by AI answers. One JSON file per trip goes in `trips/`; the Trip Optimiser snippet on the site imports new or changed files within about 5 minutes. Blog posts (`posts/`) are a separate job, so never touch them here.

## CURRENCY RULE (owner, 25 Dec 2026): US DOLLARS ONLY, overrides any currency in a MARKET BRIEF or prompt
- Write every price, fee and cost in US dollars only, as "US$1,310" (or "USD 1,310" in tables). The site's top-bar switcher converts US$ prices into EUR and GBP for each visitor at today's rate.
- Never add euros, pounds, Swiss francs, rupees, dirhams, riyals, Australian, Canadian, New Zealand or Singapore dollars, Kenyan or Tanzanian shillings or any other currency, not even in brackets ("about €865"), extra table columns or exchange-rate notes. Convert a local fee (for example a KES resident fee) to US$ and write "about US$..." with the month checked.
- Market angles still apply (flights, holidays, visas, language), only the money is in US$.

## IMAGE SIZE RULE (owner, 27 Dec 2026): applies to every image you add or choose
- Main/featured images (trip pages, blog posts, banners) must be LANDSCAPE, 3:2 shape, at least 1200 x 800 px; 1920 x 1280 is ideal. Never use a portrait (tall) photo as a main or featured image: it gets stretched or cropped.
- Before using any image, check its real pixel size (download it and read the size). Never use thumbnails or small copies (e.g. file names starting "330px-", or ending "-300x200", "-768x512"): use the full-size original.
- In-body images: at least 1080 px wide, landscape preferred. Still the clearest, best-quality version available; no visible branding of other companies; no photo credits.

## Each run (2 trips, about 30 minutes in total)

1. `git pull`. Open TRIP_QUEUE.md and take the first 2 rows with status `todo`. If none are left, write "Trip queue finished" in run-log.md, then go to "Price tiers for every trip" below and follow its PAUSED rule (do not stop before checking it).
2. For each trip:
   1. **Read the trip from the site copy:** `site-data/trips.json` gives the trip's `id`, `url`, `destination` and current featured image (url + alt). `site-data/trips/<slug>.txt` holds the full page text: overview, day-by-day itinerary with the lodge for each night, includes/excludes, price (the FIRST "From $x $y" line = regular then sale price; later "Duration … From" lines belong to related trips), trip facts, and the page's images at the end (gallery photos first; small 374x226 / 410x250 files are related-trip cards, ignore them). Use the full-size Media Library url from `site-data/media.json` for each photo. If the slug is missing from the copy or the copy is more than 2 days old (`site-data/snapshot.json`), WebFetch `https://divulgeadventures.com/trip/<slug>/` instead; if that also fails, leave the row `todo` and take the next one.
   2. Keep the page's real itinerary, lodges, price and inclusions. The importer never changes the itinerary. Never invent prices, lodges, reviews, awards or statistics. Note every typo, conflicting lodge name and wrong fact for the run log.
   3. The snapshot only updates twice a day, so a trip you optimise today still shows its old overview in the copy until the next snapshot; that is expected.
   4. Write the file (rules below), then run `python3 validate_trip.py trips/<file>.json` and fix everything marked FAIL.
   5. Update the trip's row in TRIP_QUEUE.md: ID, `done YYYY-MM-DD`, keyword, file name.
3. Add a run-log.md entry (format below), then commit as divulgeadventures / divulgeadventures@gmail.com and push to main (`git pull --rebase` first if the push is rejected).

Do not retry pages that ask for permission or time out. Note them in the run log and move on. If the live trip page itself can't be opened, do NOT write that trip from memory: leave it `todo`, log "could not open the trip page" and try the next row. If no trip page opens at all, log it and stop.

## File format (copy the existing files exactly)

File name: `trips/<destination>-<id>-<keyword-in-hyphens>.json`, for example `kenya-8080-7-day-masai-mara-river-crossing-safari.json`. The file is a JSON list with ONE object:

`id` (number), `slug` (the current slug; it is only changed on unpublished trips), `focus_keyword`, `rank_math_title`, `rank_math_desc`, `post_content`, `overview`, `highlights`, `faq`, `featured_image` {url, alt}, `gallery` [{url, alt}], `status` ("publish").

See `trips/kenya-8080-7-day-masai-mara-river-crossing-safari.json` as the model.

## Rules

- **Focus keyword:** one unique, specific phrase per trip, as people search it: duration + places + type, for example "7 day masai mara river crossing safari" or "4 day lake nakuru and masai mara safari". Use at least 4 words, never broad terms like "kenya safari" or "masai mara safari", and never a keyword already used by another trip (`trips/*.json`) or a blog post (`posts/*.json`). The validator checks this. Do not put "luxury" in the keyword unless the page's lodges are genuinely luxury.
- **SEO title:** at most 60 characters and starts with the keyword. **Meta description:** at most 160 characters, includes the keyword and one concrete selling point (nights in a park, what's included, or "From USD x" if the page shows a price).
- **post_content:** one sentence that summarises the trip and includes the keyword.
- **Overview (HTML):**
  - Opens with a 40-70 word factual summary containing the keyword: duration, parks and nights, best months (as on the page), price "from" (only as shown on the page, otherwise "price on request"), and who it suits.
  - Then H2 sections, using the Mara River Crossing file as the pattern:
    - Why choose a [keyword]?
    - What to expect on the [keyword] (a short day-by-day summary with the page's drive times and lodges)
    - an H3 answering a real question (best month / is X days enough / fitness)
    - What is included (includes and excludes from the page)
    - How much does the [keyword] cost? (the green price box)
  - Paragraphs stay under 110 words and open by naming the subject. No bold inside paragraphs; bold labels in lists are fine.
- **Price box:** copy it exactly from the model files.
  - Owner's rule (8 Dec 2026): when the page shows a price, the price box says "budget friendly": "From USD [x] per adult sharing (budget friendly, low season, mid-range lodges)". Never write "Price on request" on a trip that shows a price; the new overview replaces any old "Price on request" text.
  - Page shows a price: "From USD [sale price] per adult (regular price USD [x])".
  - Page shows no price: the "Price on request" box from the Rwanda files.
  - The box always includes the WhatsApp link (wa.me/254706223888 with the trip title in the text), the email address and the quote form link https://divulgeadventures.com/safari-proposal-request/.
- **Links:**
  - 2-3 links to related Divulge Diaries guides from CONTENT_MAP.md "Existing posts", for example great-migration-month-by-month, best-masai-mara-camps-by-budget, kenya-safari-cost, best-time-to-visit-masai-mara, or a park guide. Make sure each guide exists on the list.
  - Plus the quote form, and optionally one related trip page (`/trip/<slug>/`).
  - All links are hyperlinked text, never raw URLs.
- **One lodge per night (owner's rule, 8 Dec 2026):** when the page offers two lodges for a night ("Lodge A or Lodge B"), keep only the first one; it is the mid-range lodge. Add an `itinerary` field to the file (`[{"label":"Day 1","title":"...","content":"<p>...</p>"}]`, see trips/tanzania-13079-8-day-incentive-safari.json) that copies the page's days word for word except for removing the second lodge, use only the first lodge in the overview and FAQ, and note it in the run log. Do not change anything else in the itinerary. This is the one exception to "the importer never changes the itinerary".
- **Highlights:** 4-6 short, concrete lines from the itinerary.
- **FAQ:** 4-5 questions specific to the trip. Cover:
  - best months
  - what's included
  - accommodation (lodges named on the page)
  - fitness / kids / families (or altitude for treks)
  - how to book
  Answers are 40-80 words each, start with a direct answer and repeat the trip's subject. For Mt Kenya treks, cover the route, altitude, fitness and the best months instead.
- **Images:** a featured image plus 4-6 gallery photos. The import REPLACES the trip's whole gallery, so:
  - Include every good owner photo already in the trip's gallery, with corrected alt text. Drop only photos that show the wrong place.
  - Then add owner photos from the Media Library for the parks in the itinerary. Search `site-data/media.json` for the park or animal (match url, alt and title). Every photo in the Media Library counts as an owner photo (owner, 7 Dec 2026), including files named after blog posts (e.g. `kenya-safari-cost.jpg`); the place must still match.
  - Use the full `source_url`, not a resized `-600x810` copy.
  - Fill any gaps with the Unsplash connector (search_photos, `plus: "none"`, landscape, `premium: false` only, urls.raw + "&w=2000&q=85&fm=jpg&fit=max" as the url, 3000px+ wide results only; see IMAGE QUALITY in CONTENT_MAP.md). Only use photos whose description matches the place.
  - No photo where a person is the main subject.
  - No photo credits (owner's rule, 6 Nov 2026): never add a credit line, photographer name, "Photo by"/"via Unsplash" text, or any Unsplash or photographer profile link. The validator fails a file that has one.
  - Wherever an image gets a file name or title, name it after its subject (e.g. `elephant-amboseli.jpg`).
- **Alt text:** every image needs accurate alt text, and the featured image alt starts with the keyword. You cannot see owner photos, so describe them from their file name, Media Library title and existing alt. Name a place only if one of those names it, and never copy obviously wrong alt text (e.g. "B2B Agent Rates", "Safar").

## Fix it yourself (owner, 14 Dec 2026)

Problems you find on a trip page are fixed in the same run, not only listed. List for the owner only what needs his decision or cannot be done from the repo.

- **Itinerary typos, missing lodge names, conflicting lodge names across days:** add the `itinerary` field and copy the page's days word for word, changing only the fix (e.g. add "Overnight at <lodge>" when a day names none and the trip's other days or FAQ say which lodge it is). If the right lodge is unclear, keep the page text and list it for the owner. Log each change.
- **Wrong facts in the old overview** (a lodge on the wrong river, a park the trip does not visit, "Price on request" on a priced trip): the new overview replaces the old one. Check the fact against our own posts or the lodge's or park's official site and write it correctly.
- **Wrong tags or categories on any trip you see** (e.g. on a Related Trips card): add a `fixes/` file with one `remove_term` change per wrong term (see fixes/README.md), and add the right existing tag through the trip file's `"terms"`.
- **A trip showing another trip's FAQ or overview:** if its file exists in `trips/`, make a small real change to that file (e.g. add `"terms"`) so the importer runs it again; otherwise list it.
- **Title typos:** a `fixes/` `post` change with `expect_title` and the new `title`. Never `new_slug`: slug typos are listed for the owner, because URLs never change.
- **Lodge swaps (owner, 16 Dec 2026):** Lake Baringo Club is closed, so use **Lake Bogoria Spa Resort** (formerly written "Lake Bogoria Hotel") on every trip, with Lake Baringo as a day visit from there. Do not use Samburu Lodge (now Soroi Samburu Lodge); use **Ashnil Samburu Camp**. The `lodges-<id>-...json` files already put this on 5 birding trips that still wait for the 90+ pass: their older `birding-kenya-...` files hold the old names, so take the itinerary, lodges and FAQ lodge names from the `lodges-` file when you optimise them.
- **Still for the owner (list, do not fix):** missing or conflicting prices, "Luxury" titles without luxury lodges, slug typos, anything that needs a business decision.

## Run log entry (newest first, under the "---" line in run-log.md)

```
## YYYY-MM-DD HH:MM Trip Optimiser
- Done: <trip title> (ID, keyword, file), <trip title> (...)
- Photos: <n owner + n Unsplash> per trip
- Owner to fix by hand (the importer cannot change these):
  - <trip>: <itinerary typos, conflicting lodge names across days, "Luxury" in the title without luxury lodges, prices that differ between trips, missing prices, wrong trip facts, slug typos>
- Could not open: <pages/links, or "none">
- Next: <next 2 trips in the queue>
```

## Price tiers for every trip (owner's rule, 30 Nov 2026)

Divulge targets mid-range clients and up (no budget tier). Every trip gets three low-season "from" prices per adult sharing: **Mid-range**, **Luxury** and **Premium Luxury**. Mid-range is the trip's "From" price.

**PAUSED (owner, 26 Dec 2026):** on 26 Dec 2026 the live price list showed that every trip that qualifies already has tiers. The 37 trips without tiers are all day trips, budget trips, climbs/treks, Rwanda day trips or team building, which keep a single price. So skip this step, and do NOT open the price list, unless `site-data/trips.json` holds a trip whose `id` is greater than **16419** (the highest trip ID checked on 1 Jan 2027, was 14877 on 26 Dec 2026; new WordPress trips get higher IDs). Write "Price tiers: paused, no new trips" in the run log. If a new trip ID shows up and it is a multi-day trip that qualifies (rules below), open the price list for that trip and give it tiers as described below. Then change 16419 in this paragraph to the highest trip ID you checked, and commit that change with the run.

**Each run (only when a new trip is found, see PAUSED above):** after the queued trips, also give tiers to the next 2 published trips that have none. Open https://divulgeadventures.com/wp-json/dvg/v1/trip-prices with WebFetch every run (this is allowed even when the site copy is fresh) and take trips whose `tiers` is null. Skip team building, day trips, excursions, pure hikes/climbs, trips with no overnight stay and trips in the "Budget Safaris" category (tier "budget"), which keep a single price. Owner, 14 Dec 2026: student study tours, Mount Kenya trek-and-safari combos and short multi-day Rwanda trips DO get tiers. If no trip is left to tier, write "no untiered trips left" in the run log.

**Quick method (used since 30 Nov 2026, fixes/2026-11-30-12 and 2026-12-14-02):** when the trip already has an owner-set price for mid-range lodges, Mid-range = that price; Luxury = Mid-range + USD 190 per person per lodge night x 1.08; Premium Luxury = Mid-range + USD 490 per person per lodge night x 1.08; round both up to USD 10. Count only lodge, camp and hotel nights (not mountain huts or trek camps). If the named lodges are clearly above mid-range, note it for the owner.

**Calculation (owner's inputs, same in all six countries):**
- Vehicle: private Land Cruiser USD 250 per vehicle per day, divided by a full vehicle of 6 guests, for each day the vehicle is used.
- Lodge or camp, per person per night sharing (low season): Mid-range USD 160, Luxury USD 350, Premium Luxury USD 650.
- Plus park and conservancy fees as currently published (check the official source; count the park days the itinerary actually spends), permits (gorilla, chimp, golden monkey), and flights in the itinerary (e.g. Nairobi-Mara USD 250 pp one way).
- Add an 8% markup and round up to the nearest USD 10.
- If the owner set the trip's current price himself, keep that figure for the tier its lodges match and calculate only the other two.
- Climbs and Botswana/Namibia trips: use typical current market prices for each level.

**Apply:** add a new file in `fixes/` (see `fixes/README.md`), one change per trip: `{ "type": "trip_tiers", "id": <trip id>, "source_trip": 8080, "mid": <x>, "luxury": <y>, "premium": <z> }`. In the trip's text use "from USD <mid> per adult sharing (low season, mid-range lodges)". Note it in the run log.

## Rank Math 90+ pass (owner, 7 Dec 2026)

The "Rank Math 90+ pass" rows at the top of TRIP_QUEUE.md come first. On 7 Dec 2026, 92 Kenya and Tanzania trips scored under 90. The October trips scored about 80 and the November trips 3-65. The tests they failed were: keyword not in the URL, no power word or sentiment word in the SEO title, keyword missing from image alt, long paragraphs, low keyword density, too few words, and on the newest trips no focus keyword, links or images at all. Target: 90+ (not 96). For each row:

1. If the row has a file, update that file; otherwise create `trips/<country>-<id>-<slug>.json` from the model file. Keep `slug` exactly as the live URL and never set `force_slug`: these trips already have URLs and links.
2. **Focus keyword:** the search the trip should win, using only words already in the slug (e.g. slug `7-day-luxury-mara-river-crossing-safari` → `luxury mara river crossing safari`, not "masai mara"). Never reuse a keyword that another trip, post or page already targets.
3. **SEO title (60 characters or fewer):** starts with the focus keyword, and includes a number (the day count), one power word from rankmath_gate.py (e.g. best, unforgettable, exclusive, perfect, wild) and a positive sentiment word. Meta description includes the keyword and the "from" price if the page shows one.
4. **Overview:** the keyword in the first sentence and in at least one H2/H3. Use 2-4 H2 sections (who it suits, the route day by day in brief, where you stay, best time to go), a price box using the page's real price, and paragraphs of 120 words or fewer. Add at least 1 internal link (a related post, destination page or trip) and at least 1 external official source (KWS, TANAPA, NCAA or Narok County for fees) with a "checked <Month YYYY>" date. Include the WhatsApp CTA with the official logo (TEMPLATE.md).
5. **Images:** a featured image plus gallery, 4+ in total. Use owner photos from site-data/media.json, matched to the place. At least one alt text contains the focus keyword. No credits.
6. **Length:** 1,000+ Rank Math words, counting the live itinerary in site-data/trips/<slug>.txt (usually 400-700 new overview words are enough). Keyword density of about 1%.
7. **FAQs:** 4-6. Wrap EVERY answer in the "faq" field in `<p>...</p>`: WP Travel Engine adds them to the page unwrapped and Rank Math then fails the short-paragraph test (all 6 trips on 7 Dec lost 3 points this way). The keyword words, including "and", must all be in the slug, or the permalink test fails.
8. Run `python3 validate_trip.py <file>` AND `python3 trip_rankmath_check.py <file>`. Both must print PASS before committing.
9. Day trips, short excursions and the 6 budget-trip price rules are unchanged. Budget trips keep their WordPress title, lodges and single price; only SEO fields and the overview change.

## Retired budget trips (owner, 31 Dec 2026)

Divulge sells private mid-range, luxury and premium safaris only. Trips 13674, 13678, 13676, 13680, 13063 and 11562 (the budget and camping trips) are drafted and 301-redirected to mid-range or luxury equivalents (wpcode/divulge-old-address-fixes.php). Their files are in trips/retired/. Never re-publish them, and never create budget or camping trips.
