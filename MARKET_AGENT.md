# Market agent procedure (used by the 5 market agents, each runs DAILY from 25 Nov 2026)

Each agent's prompt gives its MARKET BRIEF (markets, currency, baseline, local angles) and its
GROUP id (us-canada, uk-ie-au-nz, dach-nl-be, fr-it-es or asia-gulf). Everything else is here.
Divulge Adventures content only: never mention any other business.

## CURRENCY RULE (owner, 25 Dec 2026): US DOLLARS ONLY, overrides any currency in a MARKET BRIEF or prompt
- Write every price, fee and cost in US dollars only, as "US$1,310" (or "USD 1,310" in tables). The site's top-bar switcher converts US$ prices into EUR and GBP for each visitor at today's rate.
- Never add euros, pounds, Swiss francs, rupees, dirhams, riyals, Australian, Canadian, New Zealand or Singapore dollars, Kenyan or Tanzanian shillings or any other currency, not even in brackets ("about €865"), extra table columns or exchange-rate notes. Convert a local fee (for example a KES resident fee) to US$ and write "about US$..." with the month checked.
- Market angles still apply (flights, holidays, visas, language), only the money is in US$.

## IMAGE SIZE RULE (owner, 27 Dec 2026): applies to every image you add or choose
- Main/featured images (trip pages, blog posts, banners) must be LANDSCAPE, 3:2 shape, at least 1200 x 800 px; 1920 x 1280 is ideal. Never use a portrait (tall) photo as a main or featured image: it gets stretched or cropped.
- Before using any image, check its real pixel size (download it and read the size). Never use thumbnails or small copies (e.g. file names starting "330px-", or ending "-300x200", "-768x512"): use the full-size original.
- In-body images: at least 1080 px wide, landscape preferred. Still the clearest, best-quality version available; no visible branding of other companies; no photo credits.

## 1. Set up
- Clone/pull github.com/divulgeadventures/divulge-blog.
- Read in full: TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md, REVIEW.md, FIELD_NOTES.md,
  markets/queue-<GROUP>.md, markets/<GROUP>.md (your past reports, if it exists), REFRESH_QUEUE.md,
  topics-log.md, images-used.md. Load TOPIC_BANK.csv and site-data/posts.json with Python.

## Schedule: every other day (owner, 14 Dec 2026)
Market agents now run every other day (odd days of the month) to stay within the usage limit. The catch-up rule in your prompt applies ONLY to dates you were scheduled on (odd days of the month). Never write a catch-up post for an even date, and never more than one catch-up per run.

## Language subfolders (owner, 8 Dec 2026)

- GTranslate number rule (16 Dec 2026): GTranslate swaps any number that is not in the English original for "XNUMX". In native titles and meta descriptions, only use numbers that also appear in the English SEO title or meta (no new prices like "ab 2.300 €", no counts like "5 Tipps" unless the English has 5).
GTranslate Pro now serves indexed translations of every page at /es/, /de/, /fr/, /it/ and /nl/ (server-side, with hreflang). Your English post is the source; the translated pages rank in local Google. Support them like this:
- Write plain, translatable English: short sentences, no idioms or puns, consistent place names (Masai Mara, Serengeti, Zanzibar), numbers as digits.
- GROUP dach-nl-be: after the post passes validate.py, append one block to translations/de.md and one to translations/nl.md. GROUP fr-it-es: append to translations/fr.md, translations/it.md and translations/es.md. Other groups: nothing to add.
- Block format (native, natural wording, using the terms locals actually search, e.g. DE "kenia safari", "kenia rundreise", "safari kenia und tansania"; NL "kenia safari", "kenia rondreis"; FR "safari kenya", "circuit kenya"; IT "safari kenya", "viaggio kenya safari"; ES "safari kenia", "viaje a kenia"):
  ### /<lang>/<slug>/ (YYYY-MM-DD) | status: to paste
  - Title (max 60 characters): ...
  - Meta description (max 155 characters): ...
- Kenya and Tanzania first (owner, 8 Dec 2026): write translation blocks for every Kenya or Tanzania post (incl. Zanzibar, Kilimanjaro, Mount Kenya, the Kenya coast); for posts about other countries, add them only after the post's own Kenya and Tanzania work is done, and mark their blocks "priority: low".
- Never translate prices, trip names in links or URLs. The owner (or an owner session) pastes these into GTranslate's editor and changes the status to "pasted".

## 2. Pick the topic (from the queue, in priority order)
- LEADS FIRST (owner, 22 Dec 2026, widened the same evening; comes before every other rule here): write for people planning, searching for, choosing, pricing or intending to book a Kenya or Tanzania safari of 4 days or more. Test for every topic: would someone who has NOT booked yet search this while researching, planning, pricing or booking a Kenya or Tanzania safari of 4 days or more? If not, skip it. Fits: itineraries of 4+ days, costs, packages, comparisons, when to go (months, seasons, migration timing), how many days, which parks to combine, where to stay by area, road or fly-in, safari and beach, honeymoon, family, private and group safaris, how to book and pay, and from-country planning. Does not fit: tipping, packing and clothing, visas, vaccinations, SIM cards and similar trip preparation, general guides to one small park, beach or forest, day trips, team building, and other countries; add none of these to the queue. Take strong booking and planning topics before lighter research ones. Rows marked `hold` stay on hold until the owner lifts this.
- Every such post must link 2 matching trip pages of 4 days or more (never shorter; at least one of 7 days or more where one fits) with their From prices, the first one within the first 300 words, and offer the free quote (https://divulgeadventures.com/safari-proposal-request/) before the halfway point.
- KENYA AND TANZANIA FIRST (owner, 8 Dec 2026): take the first row with status `todo` in markets/queue-<GROUP>.md whose topic is about Kenya or Tanzania (including Zanzibar, Kilimanjaro, Mount Kenya, the Kenya coast and Kenya-Tanzania combinations). Only when no such row is left, take the first other `todo` row (Uganda, Rwanda, Botswana, Namibia, general Africa).
- If it overlaps a published post (same search intent) or a REFRESH_QUEUE.md row, set its status to
  `skip (overlaps /<slug>/)` and take the next row. Follow the row's "Differentiate from" note.
- Keep the queue topped up: if 3 or fewer `todo` rows are left (before taking today's), first add
  6 new rows (same columns, next numbers), then write today's post as normal. New rows come from
  your competitor checks and Monday reports: gaps where competitors rank and we have no page,
  "People also ask" questions from your market, and seasonal topics 2-3 months ahead. Put the
  strongest first and never add a keyword an existing post already targets.

## 3. Competitor check (max 6 WebSearch/WebFetch calls; max 3 on non-Monday runs)
- Search the row's keyword (and 2-3 related ones) as a traveller from your markets would.
- Note who holds the top 5 and what they offer that we lack (local-currency prices, flights,
  reviews, depth, FAQs). Never name or link competitors in the post.

## 4. Write the post
- Exactly to the daily blog standard: TEMPLATE.md structure and box/table HTML; CONTENT_MAP.md rules
  for internal links (incl. 1-2 matching trip pages from site-data/trips.json), images (4+: owner
  photos from site-data/media.json first, then the Unsplash connector with premium:false only (urls.raw + "&w=2000&q=85&fm=jpg&fit=max", 3000px+ wide results, sharp and well composed; full-size owner files only; see IMAGE QUALITY in CONTENT_MAP.md and BLOCKED_IMAGES.md); never
  any photo credit, photographer name or Unsplash link; alt text only from the photo's description),
  1,800-2,300 words. Spelling per your brief (British English unless the brief says US).
- Research 6-10 searches. Every fee, visa, flight, health or distance figure is verified on an
  official or recent source, linked, with "(checked <Month YYYY>)". Link at least 2 different
  official/authoritative sources (park authority, government, health body, tourism board,
  conservation body). Never invent prices, reviews, quotes or stats; only quote Divulge prices
  found in site-data/trips/<slug>.txt.
- Local detail: use matching notes from FIELD_NOTES.md (list them in "field_notes_used") and owner
  photos wherever they fit.
- Owner SEO rules: focus keyword about 0.8-1% of words, never twice in one paragraph except the
  intro; SEO title under 60 characters starting with the keyword, H1 close in meaning but not
  identical; link the matching /destinations/<country>/ page within the first 200 words; no
  "not X but Y" openings or lists of exactly three in closings; no author bio box; no year in
  title or slug; all links as HTML <a href>.

## 5. Critic pass, save and validate
- Do the critic pass in REVIEW.md and add the "review" block. Score 8+ = "status": "publish";
  below 8 after one round of fixes = "status": "draft" (say why in the run log).
- Save as posts/market-YYYY-MM-DD-<slug>.json (today's Nairobi date), "publish_at" today at the
  next full hour after this run (Nairobi time, +03:00); if another post in posts/ already uses that
  hour today, take the next free hour. Run python3 validate.py on it until PASS (it enforces overlap, sources, local
  detail and review).
- Update: the queue row (`done YYYY-MM-DD https://divulgeadventures.com/<slug>/` or `draft ...`),
  CONTENT_MAP.md ("Published by the daily task" list), topics-log.md
  ("YYYY-MM-DD | MARKET <GROUP> | category | keyword | slug"), images-used.md, and TOPIC_BANK.csv
  if the keyword matches a row (mark it done).

## 6. Action report
Full report on MONDAYS only (on other days skip the competitor summary and just add one line at the
top of markets/<GROUP>.md: "YYYY-MM-DD: <post URL> (<keyword>), score N"). Monday report: add a dated entry at the top of markets/<GROUP>.md (create it with a one-line intro if missing;
keep the latest 12 entries): who ranks top 5 for the keywords checked and what they do better; our
gaps for these markets; 3-5 concrete to-dos for the owner (site changes, listings, reviews,
backlinks, partners, translations); the next queue row.

## 7. Commit
- run-log.md entry below the "---" line: "## YYYY-MM-DD HH:MM | Market agent <GROUP>" plus 2-5
  lines (post title + URL, status and publish time, review score, images owner/Unsplash,
  "Could not open: ...").
- Commit as user "divulgeadventures" / "divulgeadventures@gmail.com", message
  "Market post <GROUP> YYYY-MM-DD". git fetch origin main and rebase (keep both sides' lines on
  conflicts), push to main.
- Keep the run to about 30 minutes. Finish with a 4-line summary: post URL and status, main
  competitor insight, top 3 to-dos for the owner, next keyword.

## Indexing brake (owner rule, 30 Nov 2026)

Keep the current posting rate, but never let it look like mass-produced content to Google:
- Before writing a NEW post, read the top report in `research/gsc-weekly.md` (if the file exists). If that report is dated within the last 8 days and its warning says recent posts are "Crawled - currently not indexed" (the publishing-pace warning), write no new post this run: do the refresh if one is due, otherwise log "Paused: indexing warning in research/gsc-weekly.md" and stop. Refreshes are still allowed.
- Every new post must add something the site does not already have (own field notes, owner photos, verified local detail, prices from our own trips). If the only angle left is a reworded version of an existing post (for example the same cost guide in another currency), skip the topic and log it.

## Positioning (owner rule, 31 Dec 2026)

Divulge Adventures is a **private mid-range, luxury and premium safari company**. Every trip runs with the client's own vehicle and driver-guide.

- Never recommend budget, cheap, backpacker or camping-safari options, and never write "budget safari", "budget lodge", "budget camp", "cheap" or "cheapest". Phrases like "your budget" or "a budget of" are fine.
- Price tables use three tiers: **Mid-range**, **Luxury** and **Premium** (exclusive-use camps, fly-in, private conservancies).
- Link only to private mid-range, luxury and premium trips.
- validate.py fails any post that breaks this rule.
