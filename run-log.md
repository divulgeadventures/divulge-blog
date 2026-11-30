# Daily run log

Every run of the Divulge daily blog task adds a short entry at the TOP of this list (newest first): when it ran, what it did, the post title and link, and any links or pages it could not open. A day with fewer than 4 entries means some runs did not finish.

---

## 2026-11-30 12:05 | Market agent dach-nl-be
- "A Sustainable Safari in Kenya Starts With Who Owns the Land You Sleep On" https://divulgeadventures.com/sustainable-safari-in-kenya/ (queue row 6; focus keyword refined from "sustainable safari kenya" to "sustainable safari in kenya" so it reads naturally at the density validate.py needs). Safari Themes; status publish, scheduled 2026-11-30 12:00 +03:00; review score 9. Kept apart from /masai-mara-sustainable-tourism/ (Mara eco lodges): conservancy model across Kenya, checking eco claims, plastics rules, routes from DACH/NL/BE, EUR/CHF prices of 3 Divulge conservancy trips (ECB 27 Nov 2026).
- Facts checked Nov 2026: KWCA 2024 report (245 conservancies, 10.6 M ha, 15% of land, 1.3 M households, 65% of wildlife outside parks); UNEP (protected-areas single-use plastics ban from 5 Jun 2020, bag ban 2017); Magical Kenya DE (Gold eco-rated lodges, local-hiring figures); Grevy's Zebra Trust; Mara fees, KWS, KLM, Lufthansa, eTA reused from the 29 Nov checks.
- Images: 5 owner photos (featured Amboseli elephants + 4 body: Laikipia Grevy's zebra, Tsavo East vehicles, Madaraka Express, Samburu zebra), 0 Unsplash, none used in the last 14 days; no photo credits. Credit check: nothing in MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py requires a credit and no posts/market-*.json has one, so nothing to strip. No field notes available. Indexing brake: research/gsc-weekly.md does not exist, so no pause. Catch-up: 29 Nov has dach-nl-be entries, none missed. Monday report in markets/dach-nl-be.md.
- Could not open: ecotourismkenya.org (fetch permission not answered), so the eco-rating scheme is cited via Magical Kenya only.

## 2026-11-30 08:05 | Weekly Search Console review
- Not done: Claude in Chrome could not be reached (the Chrome tools were not available to this cloud run), so Search Console was not opened and no GSC data was read.
- No queue, market or research files changed; research/gsc-weekly.md not written this week.
- To fix: run it while Chrome with the Claude extension is open and signed in to Search Console, or set the task to "Require this computer" in the Claude desktop app.

## 2026-11-30 07:41 Trip Optimiser (extra run)
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).
- The manual run asked for the budget-to-mid-range conversion of rows C1 (13674) and C2 (13678). Not done: TRIP_QUEUE.md (owner commit 2c17593, 07:35 today) marks C1-C6 as skip and says they stay budget trips with no price tiers. If the conversion is wanted after all, set C1/C2 back to `todo` and restore the conversion note; for C2 also name the mid-range Serengeti and crater-rim lodges (Serengeti Sopa is now the luxury Serengeti Explorer; Ngorongoro Explorer opens June 2027).
- Could not open: none.

## 2026-11-30 07:39 Trip Optimiser (scheduled)
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run). This run had started from the pre-07:35 queue and wrote mid-range conversions of C1 (13674) and C3 (13680) with price tiers; on push it met the owner's commit 2c17593 (budget trips kept, C1-C6 skip), so none of that work was pushed. No catch-up: the queue is empty.
- Could not open: none.

## 2026-11-30 07:40 Trip Optimiser (extra run)
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).
- The manual run asked for the budget-to-mid-range conversion of rows C3 (3-day-budget-uganda-safari-murchison-falls, 13680) and C4 (budget-rwanda-safari, 11562). Not done: TRIP_QUEUE.md (owner commit 2c17593, 07:35 today) marks C1-C6 as skip and says the budget trips keep their titles, budget lodges, category and single price, with no tiers. To go ahead, set C3 and C4 back to `todo` and restore the conversion note above the queue table, then run again.

## 2026-11-30 07:39 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run). This scheduled run started from the queue before the owner's 07:35 commit 2c17593 and wrote a mid-range conversion of C1 (13674) and C2 (13678) with price tiers; the push hit the owner's change ("budget trips stay budget, no tiers"), so that work was discarded unpushed and nothing about the budget trips changed. Catch-up for 29 Nov not needed (queue empty).

## 2026-11-30 07:39 Trip Optimiser (extra run)
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).
- The manual run asked for the budget-to-mid-range conversion of row C5 (5-day-budget-namibia-camping-safari, 13676). Not done: TRIP_QUEUE.md (owner commit 2c17593, 07:35 today) marks C1-C6 as skip and says they stay budget trips with no price tiers, and the conversion note the request refers to is no longer above the queue table. To go ahead, set C5 back to `todo` and restore the conversion note, then run again.

## 2026-11-30 07:37 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run). The budget rows C1-C6 were set to skip by the owner at 07:35 (commit 2c17593, "Owner keeps the 6 budget trips"), after this run had started; a mid-range conversion of C1 and C2 written from the earlier queue was discarded unpushed, so nothing about the budget trips changed. Catch-up for 29 Nov not needed (queue empty).

## 2026-11-30 07:35 | Market agent us-canada
- "Ten Days, Two Countries, One Border: A Kenya and Tanzania Safari Planned for Travelers From the US" https://divulgeadventures.com/10-day-kenya-and-tanzania-safari/ (queue row 4; focus keyword refined from "kenya and tanzania safari 10 days" to "10 day kenya and tanzania safari", which reads naturally at the density validate.py needs; TOPIC_BANK TZ-195 marked done). Safari Planning Tips; status publish, scheduled 2026-11-30 08:00 +03:00; review score 9. Day-by-day plan from our 10 day Kenya-Tanzania trip (US$4,030), kept apart from /kenya-and-tanzania-safari/ (routes and borders overview).
- Facts checked Nov 2026: Tanzania visa US$100 multiple-entry, 12 months, for US citizens (us.tzembassy.go.tz); no US nonstop to Kilimanjaro, links via Amsterdam, Doha, Istanbul, Addis Ababa and Nairobi (route listing); Tanzania advisory back to Level 2 from 16 Oct 2026 (news report; state.gov page would not open). Park fees and eTA from the 25 Nov-29 Nov checks.
- Images: 6 owner photos (featured + 5 body: Masai Mara game drive, wildebeest herd, Ngorongoro rhinos, Tarangire elephants, Mount Meru), 0 Unsplash, none used in the last 14 days; no photo credits. Credit check: no rule file or validate.py requires a credit and no posts/market-*.json has one, so nothing to strip. No field notes available. No catch-up needed (29 Nov entry present).
- OWNER NOTE: the 10-day trip page still names Serengeti Sopa Lodge (now Serengeti Explorer by Elewana); the post says so. Monday report with 5 to-dos in markets/us-canada.md.
- Could not open: travel.state.gov Tanzania advisory page (client error).

## 2026-11-29 15:55 | Market agent asia-gulf
- "Vegetarian Food on Kenya Safari, From the Lodge Buffet to a Jain Packed Lunch" https://divulgeadventures.com/vegetarian-food-on-kenya-safari/ (queue row 3, focus keyword "vegetarian food on kenya safari", Safari Planning Tips; TOPIC_BANK KE-365 marked done). Status publish, scheduled 2026-11-29 21:00 +03:00 (15:00-20:00 taken); review score 9.
- Second asia-gulf run today (row 2 /masai-mara-package-from-mumbai/ was posted at 14:55), so this run took row 3. Facts checked Nov 2026: Kenya Airways special meals (VJML, HVML, AVML, VLML, VGML; request 24 h ahead), CDC food and water precautions, Kenya Plant Protection (Importation) Rules LN 108/2009 (declare plant products; permit + phytosanitary certificate), Nairobi sunset ~6:30 pm (Time and Date); INR at BoE 92.915 (23 Nov). Prices from the Sopa circuit (USD 2,595) and Ol Pejeta-Meru-Samburu (USD 2,915) trips.
- Images: 4 owner photos (featured + 3 body: Ol Pejeta Safari Cottages, Solio, Kenya safari scene), 2 Unsplash (vegetarian thali, chapati); none used in the last 14 days or today. No photo credits anywhere; credit check found no credit requirement in MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py and no credit captions in posts/market-*.json, so nothing to strip. No field notes available. Added 11 food words to spelling-allowlist.txt.
- Could not open: none (Time and Date served a Dec 2025 snapshot, so the sunset figure is given as approximate). Optional reviews line under the orange CTA left out (validate.py flags its bold markup).

## 2026-11-29 15:20 | Market agent dach-nl-be
- "Booking a Safari in Kenya From Zurich or Geneva? Start With the Connection" https://divulgeadventures.com/kenya-safari-from-switzerland/ (queue row 5, focus keyword "kenya safari from switzerland", Safari Planning Tips). Status publish, scheduled 2026-11-29 20:00 +03:00 (15:00-19:00 taken); review score 9.
- Second dach-nl-be post today: another session had already pushed row 4 (/private-kenya-safari-cost/, 18:00) while this scheduled run was writing, so this run took row 5. No nonstop Zurich/Geneva to Nairobi or Mombasa (route listing updated 29 Nov 2026); CHF prices from 4 Divulge trips at the ECB 27 Nov 2026 cross rate (about CHF 0.84 per US$); eTA from US$30 (etakenya.go.ke) plus US$44 health cover (flagged as under court challenge).
- Images: 5 owner photos (featured + 4 body), 0 Unsplash, none used in the last 14 days or in today's other posts; no photo credits anywhere. Credit check: no credit requirement in MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py, and no credit captions in any posts/market-*.json, so nothing to strip. No field notes available.
- Could not open: SWISS route pages (swiss.com, client error); the FDFA Kenya advice page loads without its text, so the post links it without quoting regions.

## 2026-11-29 14:55 | Market agent asia-gulf
- "How to Fit a Masai Mara Safari From Mumbai Around the Overnight Flight" https://divulgeadventures.com/masai-mara-package-from-mumbai/ (queue row 2, focus keyword "masai mara package from mumbai", Safari Planning Tips). Status publish, scheduled 2026-11-29 17:00 +03:00 (15:00 and 16:00 taken by uk-ie-au-nz and us-canada); review score 8.
- Angle kept apart from /kenya-tour-package-from-india/ and /masai-mara-safari-packages/: Mara-only 1-3 night fly-in trips timed to the overnight Mumbai nonstop (IndiGo, Kenya Airways landing ~6am), JKIA-Wilson transfer, 15 kg bag rule, INR prices from 5 Divulge trips at BoE ₹92.915 (23 Nov), reserve fee jump on 1 July (Narok County), Diwali 29 Oct 2027. Kenya Airways return fare from ₹43,563 (sample Jan 2027 dates, checked Nov 2026). Air India nonstop not re-confirmed, so not claimed.
- Images: 5 owner photos (featured + 4 body), 0 Unsplash, none shared with the other 29 Nov posts; no photo credits anywhere. Credit check: no credit requirement in MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py and no credit captions in any posts/market-*.json, so nothing to strip. No field notes available.
- Could not open: none (flight times from schedule listings only; airline pages show fares, not times). Optional reviews line under the orange CTA left out (validate.py flags its bold/&middot; markup).

## 2026-11-29 14:45 | Market agent uk-ie-au-nz
- "A Kenya Beach and Safari Holiday Works Best With the Bush First and the Indian Ocean Last" – https://divulgeadventures.com/kenya-beach-and-safari-holiday/
- Queue row 4 (bank KE-017), Safari Themes; status publish, scheduled 19:00 Nairobi time (15:00-18:00 taken by other market posts); review score 8. Row 3 (kenya safari from uk) skipped: same intent as /kenya-safari-holidays/ (London flights, FCDO, eTA, school holidays already covered).
- Facts checked Nov 2026: KWS marine park fee USD 25/15, FCDO regional risks (Lamu fly-in only; Tana-Galana coastal strip), Madaraka Express fares KES 1,000/3,000 (Kenya Railways), Divulge trip prices from site-data.
- Images: featured + 2 body owner photos (south coast, Tsavo red elephants, Lamu dhow), 3 body Unsplash (Diani x2, lion); no credits. No field notes available.
- Could not open: none (runs of 27-28 Nov did not post for this group).
## 2026-11-29 14:55 | Market agent us-canada
- "Kenya Safari Packages for Travelers Flying From the USA, Sorted by Days Off and Dollars" – https://divulgeadventures.com/kenya-safari-packages-from-usa/
- Queue row 3; status publish, scheduled 2026-11-29 16:00 Nairobi (15:00 taken by uk-ie-au-nz); review score 9. Compares six Divulge Kenya trips (US$880-4,435) with vacation days used.
- Images: featured + 5 body, all owner photos from the Media Library; no Unsplash, no credits. No field notes available. Credit check: no rule file or validate.py requires a credit and no posts/market-*.json carried one, so nothing to strip.
- OWNER NOTE: travel.state.gov still shows Kenya at Level 2 (issued 28 Jul 2026) but US news on 21 Oct 2026 reported a raise to Level 3; the post tells readers to check the live level. Worth correcting the 25 and 26 Nov US posts if Level 3 is confirmed.
- Could not open: none (WebFetch via helper agent).
## 2026-11-29 14:45 | Market agent dach-nl-be
- What a Private Kenya Safari Really Costs in Euros, From Four Days to Ten: https://divulgeadventures.com/private-kenya-safari-cost/ (queue row 4, focus keyword "private kenya safari cost"; row 3 "kenya and tanzania safari combination" set to skip, same intent as /kenya-and-tanzania-safari/)
- Status publish, scheduled 2026-11-29 18:00 Nairobi (15:00-17:00 taken by other market posts); review score 9
- Images: 6 owner photos (featured + 5 body), 0 Unsplash; no photo credits anywhere. Credit check: no posts/market-*.json has a credit and none of MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py requires one. OWNER NOTE: 63 older non-market posts/*.json files still contain "Photo: Divulge Adventures" or "Photo by" captions; left unchanged (outside this run's scope)
- Verified: ECB EUR/USD 1.0957 (27 Nov 2026), KWS non-resident fees (Amboseli/Nakuru US$90, Nairobi/Tsavo US$80, Hell's Gate US$50); Mara US$100/200 and eTA US$30 + US$44 insurance from the 24-26 Nov checks; Kenyan health insurance rule (Gazette Notice 11492, 30 Jul 2026)
- Could not open: etakenya.go.ke/faqs (fetch blocked), ECB CHF page (not fetched); Mara Triangle fee table is an image, so Mara figures rely on the 24 Nov check
## 2026-11-29 14:40 | Market agent fr-it-es
- "How to Combine a Tsavo Safari With a Week on Watamu Beach" https://divulgeadventures.com/safari-and-watamu-beach/
- Queue row 2 (safari and watamu beach), Safari Themes; status publish, review score 9; scheduled 19:00 Nairobi time (15:00-18:00 taken by other market posts). Runs for 26-28 Nov did not post for this group; this run continued from row 2.
- Facts: KWS Watamu page (US$25/15 non-resident fees, 10 km² no-take zone), FCDO regional risks (Sabaki River line), Neos Rome-Mombasa weekly nonstop (route listing), ECB rate from the 25 Nov run; Divulge prices from site-data trips.
- Images: 3 owner photos (bush and beach, Tsavo West leopard, Tsavo West landscape) + featured and 4 body from Unsplash; no captions or credits. No photo-credit text found in any posts/market-*.json, and no rule file requires credits, so nothing to strip. No field notes available.
- Could not open: nation.africa (robots), flightsfrom MXP-MBA and MYD-NBO (site error), Italian Viaggiare Sicuri page (no official URL found in search).

## 2026-11-26 12:48 | New post 2
- "Queen Elizabeth vs Murchison Falls, or Both? How to Choose Your Uganda Savannah Park" – https://divulgeadventures.com/queen-elizabeth-vs-murchison-falls/
- Uganda (cycle step 2), bank row UG-031 (BOOST comparison), Destination Tips; status publish, review score 8; scheduled for 14:00 Nairobi time. The next owner idea (Mara Sopa Lodge) was left for another day because post 1 was already Kenya.
- Facts from UWA's own park pages and tariff PDFs (checked Nov 2026): entry US$45 Murchison / US$40 QENP, launch US$30 each; from Jan 2027 Kyambura chimps rise US$100 to 240 and lion tracking US$200 to 500. OWNER NOTE: UWA's 2024-26 tariff is dated to June 2026 but is still the one on its site until the Jan 2027 revision.
- Images: featured + 3 body from the owner's Media Library, 3 body from Unsplash (Murchison giraffes, lion cub, Uganda kob); no credits. No field notes available. Keyword density is at the validator's minimum (0.91%).
- Could not open: none (WebFetch only via helper agent; UWA pages and PDFs loaded).

## 2026-11-26 11:45 | Market agent dach-nl-be
- A Kenya Safari From the Netherlands Begins With Two Nonstop Flights a Day From Schiphol: https://divulgeadventures.com/kenya-safari-from-the-netherlands/ (queue row 2; focus keyword refined to "kenya safari from the netherlands")
- Status publish, scheduled 2026-11-26 12:00 Nairobi; review score 9
- Images: 6 owner photos (featured + 5 body), 0 Unsplash; no photo credits anywhere. Credit check: no posts/market-*.json file and none of MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py adds or requires a credit, so nothing to strip
- Verified: KLM + Kenya Airways AMS-NBO nonstops (~14/week, 8 h 25), KLM fares from €729, Dutch travel advice (20 Oct 2026, valid 25 Nov), Dutch school holidays 2026-27, eTA + Kenyan insurance from 5 Oct 2026
- Could not open: flightsfrom.com (client error)

## 2026-11-26 09:55 | Market agent uk-ie-au-nz
- "Which Masai Mara Safari Package Fits Your Holiday? Road, Fly-in and Conservancy Trips Compared" – https://divulgeadventures.com/masai-mara-safari-packages/
- Queue row 2 (masai mara safari packages), Safari Planning Tips; status publish, review score 8; scheduled for 11:00 Nairobi time. GBP figures converted at £1 = US$1.31 (indicative rate, 25 Nov 2026). Reserve fees reused from the 24 Nov refresh (checked November 2026).
- Images: 4 in the body plus featured, all owner Media Library photos; no Unsplash, no credits. No field notes available. No credit rules found in validate.py or the docs and no credits in existing market-*.json posts, so nothing to strip.
- Could not open: maratriangle.org/conservation-fees-1 (permission not granted in time).

## 2026-11-26 08:48 | New post 1
- "Ashnil Mara Camp Review, From the Riverside Tents to the Crossing Season" – https://divulgeadventures.com/ashnil-mara-camp/
- Kenya (oldest owner idea in TOPIC_IDEAS.md, matched to bank row KE-168), Accommodation Guide; status publish, review score 8; scheduled for 10:00 Nairobi time. The cycle gave Tanzania, which has no group rows, so the owner idea came next.
- Camp details only from the camp's official website (30 deluxe tents on the Mara River inside the reserve, all-inclusive meals and drinks, Keekorok/Ol Kiombo transfers, open all year). No room rates or fee figures stated: the camp publishes none, and reserve fees link to our entrance fee post. OWNER CHECK: the 4-day-masai-mara-flight-safari trip page says the camp is "on the Talek River"; the camp's own site says the Mara River.
- Images: 5 in the body (3 from the owner's Media Library, 2 from Unsplash: hippo, Mara elephants with balloons) plus an owner featured image; no credits. No field notes available. Commit made with the repo's configured email (a privacy filter blocked setting the address in the command).
- Could not open: ashnilhotels.com/mara_camp/ (old URL, client error); divulgeadventures.com image files via curl (photo titles used instead).

## 2026-11-26 08:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-26 07:50 | Market agent us-canada
- "Planning a Kenya Safari From the USA Around the Long Flight and Your Vacation Days" https://divulgeadventures.com/kenya-safari-from-usa/ (focus keyword "kenya safari from usa", Safari Planning Tips). Status publish, scheduled 2026-11-26 08:00 +03:00. Review score 9.
- Angle kept apart from /kenya-safari-cost-from-usa/: routing and hubs, arrival and Wilson 15 kg limit, jet lag, PTO-to-itinerary table (6-day road, 6-day fly-in, 9-day fly-in, Nairobi NP layover), State Dept health-form rule for Uganda/Rwanda/Tanzania add-ons. Facts checked Nov 2026: State Dept Level 2 (28 Jul 2026), eTA from US$30 (etakenya.go.ke), Kenya Airways only US nonstop (JFK).
- Images: 5 owner photos (featured + 4 body), 0 Unsplash, no photo credits. No field notes available.
- No photo-credit requirement found in MARKET_AGENT.md, TEMPLATE.md, CONTENT_MAP.md, POST_FORMAT.md or validate.py; no credit captions in any posts/market-*.json, so nothing to strip.
- Could not open: cdc.gov Kenya destination and jet-lag pages (fetch permission not granted); flightsfrom.com JFK-NBO.

## 2026-11-25 18:54 | Refresh
- Refreshed "Which Attractions in Uganda Deserve Your Time? A Region-by-Region Pick From Bwindi to Kidepo" https://divulgeadventures.com/best-attractions-in-uganda/ (Uganda, Destination Tips, focus keyword "attractions in uganda"). Review score 8. URL and featured image unchanged.
- Rewritten by region with a 10-attraction table, a 7/10/14-day route table, Jinja, Sipi, Ziwa, Bunyonyi and Kampala as non-park attractions, and links to the Uganda parks post and 5 Uganda trips. Removed the old Tsavo (Kenya) photo, the self-linking table of contents and the unverified claims.
- Facts checked Nov 2026: gorilla permit USD 800 (UWA; all sources agree), visa USD 50 (immigration.go.ug), East Africa Tourist Visa USD 100 (gov.uk), yellow fever certificate no longer mandatory for entry (Uganda Immigration notice, 2 Oct 2026). The UWA 2024-26 tariff has expired and no official 2026-28 tariff could be found online; operator sites disagree on new chimp and habituation prices, so the post gives the old figures with a dated note and tells readers to confirm. Owner: please share the new UWA tariff if you have it.
- Images: 6 from the owner's Media Library, 0 Unsplash (Unsplash results for Bunyonyi and Jinja did not name the place). No field notes available.
- Could not open: none (ugandawildlife.org has no 2026-28 tariff PDF linked in the sources found).

## 2026-11-25 18:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-25 15:50 | Market agent asia-gulf
- Post: "Kenya Tour Package From India, Costed in Rupees From the Mumbai Flight to the Masai Mara" https://divulgeadventures.com/kenya-tour-package-from-india/
- Status: publish, scheduled 2026-11-25 16:00 +03:00; review score 9 (queue row 1; TOPIC_BANK KE-178 marked done)
- Images: 6 owner photos (featured + 5 in body), 0 Unsplash; no field notes available.
- Facts: India MoHFW yellow fever page and High Commission of India Nairobi (updated 19 Nov 2026): certificate required from Kenya, 10-day rule, up to 6 days quarantine; Mumbai-Nairobi nonstop on IndiGo, Kenya Airways, Air India (~6.5 h); INR at Bank of England spot 92.915 (23 Nov 2026). Delhi nonstop not confirmed, so no claim made.
- Could not open: directflights.com BOM-NBO; FBIL rate page (JS only); Kenya Airways Delhi page showed no fares. Competitor top results are Indian package-listing sites with fixed INR prices.

## 2026-11-25 13:40 | Market agent fr-it-es
- Post: "Flying to Nairobi From Madrid or Barcelona? How Spanish Travellers Plan a Kenya Safari" https://divulgeadventures.com/kenya-safari-from-spain/
- Status: publish, scheduled 2026-11-25 14:00 +03:00; review score 9 (queue row 1; no TOPIC_BANK match)
- Images: 5 owner photos (featured + 4 in body), 0 Unsplash; no field notes available. Review line under orange CTA removed (validate.py bold-in-paragraph).
- Facts: Spanish Foreign Ministry Kenya page (vigente 25 Nov 2026, updated 14 Oct 2026: zones, North Rift curfew counties incl. Laikipia/Samburu, eTA, insurance since 5 Oct 2026, Ebola notice), KLM/Ethiopian/Etihad Spain fare pages, NHS Fit for Travel. eTA US$30, insurance ~US$44 and ECB rate 1.0963 (24 Nov) reused from today's dach-nl-be run.
- Could not open: etakenya.go.ke/faqs and ECB rate page (fetch permission timeout); Kenya Airways Madrid page served Bristol content, so no KQ Madrid claim made.
## 2026-11-25 13:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).


## 2026-11-25 12:48 | New post 2
- "Serengeti Sopa Lodge Is Now Serengeti Explorer, and the Hilltop View Is Still the Point" – https://divulgeadventures.com/serengeti-sopa-lodge/
- Tanzania (owner idea from TOPIC_IDEAS.md, matched to existing bank row TZ-136), Accommodation Guide; status publish, review score 8; scheduled for 13:00 Nairobi time. Took the Serengeti Sopa idea ahead of the older Ashnil and Mara Sopa ideas because Kenya already has a daily post and three market posts today; no Tanzania group row exists.
- Key finding: Serengeti Sopa Lodge was demolished, rebuilt and reopened in January 2025 as Serengeti Explorer by Elewana (Sopa's Aug 2026 newsletter, Minor Hotels release); Ngorongoro Sopa is also rebranded (no confirmed reopening date found). OWNER ACTION: trips 10-day-kenya-tanzania-safari-masai-mara-serengeti and kenya-and-tanzania-birding-safari still list "Serengeti Sopa Lodge" and "Ngorongoro Sopa Lodge"; the Ngorongoro Sopa owner idea / TZ-129 should be rethought.
- Images: 5 in the body (3 owner photos, 2 Unsplash: pool with acacias, lion cub on a Serengeti kopje) plus an owner featured image; no credits. No field notes available. Removed the TripAdvisor/SafariBookings review line under the orange CTA because validate.py flags its bold text as bold-in-paragraph.
- Fees from TANAPA (conservation and concession, incl. VAT) and NCAA transit, checked November 2026; TANAPA's newest online tariff PDF is 2023/24, so readers are told to confirm. Launch rack rates (March 2025) quoted and dated.
- Could not open: sopalodges.com Serengeti category page (served the Samburu Sopa page instead).

## 2026-11-25 11:35 | Market agent dach-nl-be
- Post: "A Practical Guide to Planning a Kenya Safari From Germany" https://divulgeadventures.com/kenya-safari-from-germany/
- Status: publish, scheduled 2026-11-25 12:00 +03:00; review score 9 (queue row 1; TOPIC_BANK KE-177 marked done)
- Images: 5 owner photos (featured + 4 in body), 0 Unsplash; no field notes available
- Facts: Auswärtiges Amt Kenya page (Stand 25.11.2026: Teilreisewarnung, eTA window, Kenyan health insurance), etakenya.go.ke (US$30), NHS Fit for Travel, ECB rate 1 EUR = US$1.0963 (24 Nov 2026), LH FRA-NBO nonstop and Discover FRA-MBA from schedule sites. Ebola notice on the AA page left out (not fully verified).
- Could not open: discover-airlines.com route page and flightsfrom.com FRA-NBO (site errors); MUC-NBO / AMS-NBO schedules (fetch permission timeout), so no Munich or Amsterdam nonstop claims were made.

## 2026-11-25 09:50 | Market agent uk-ie-au-nz
- "Booking a Kenya Safari Holiday From Britain? Pick the Length First, Then the School Holiday" – https://divulgeadventures.com/kenya-safari-holidays/
- Queue row 1 (kenya safari holidays), Safari Planning Tips; status publish, review score 8; scheduled for 11:00 Nairobi time.
- Images: 4 in the body plus featured, all owner photos from the Media Library; no Unsplash, no credits. No field notes available.
- Facts: FCDO Kenya advice and entry requirements (eTA, passport, new Kenyan Government travel health insurance from Oct 2026), etakenya.go.ke FAQs (US$30), NHS Fit for Travel / TravelHealthPro, Heathrow-Nairobi nonstops (BA, Kenya Airways, ~9h). Prices kept in USD: no verifiable current GBP rate could be found, so no sterling conversions.
- Could not open: etakenya.go.ke/en (permission timeout), x-rates.com and exchangerates.org.uk (no current rate shown).

## 2026-11-25 08:48 | New post 1
- "Ngare Ndare Forest: Canopy Walk, Blue Pools and the Elephant Corridor to Lewa" – https://divulgeadventures.com/ngare-ndare-forest/
- Kenya (owner idea from TOPIC_IDEAS.md, added as KE-395), Destination Tips; status publish, review score 8; scheduled for 10:00 Nairobi time. The cycle gave Rwanda, which has no group rows, so the oldest owner idea came next; no group row was used (Kenya KE-390 and Botswana BW-321 remain).
- Images: 5 in the body (4 from the owner's Media Library: Lewa oryx with Mount Kenya, Mount Kenya near Lamuria, Mount Kenya peaks, Ol Pejeta; 1 from Unsplash: forest stream) plus an owner featured image (Mount Kenya from the Mweiga road); no credits. The Lewa oryx photo was last used 13 Nov (no other Lewa owner photo exists). No field notes available.
- Facts from ngarendare.org (directions, booking hours, rules, seasons) and UNESCO decision 37 COM 8B.9 and its 2013 press release (World Heritage extension, 9.8 km elephant corridor). No fee figures stated: the trust's site publishes none and press/blog figures conflict, so the post explains how fees work and tells readers to confirm.
- Could not open: whc.unesco.org/en/list/800 (permission request timed out). Added ngare, ndare, podo to spelling-allowlist.txt.

## 2026-11-25 08:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-25 07:50 | Market agent us-canada
- Post: "How to Budget a Kenya Safari From the USA, From Your Flight to the Last Tip" https://divulgeadventures.com/kenya-safari-cost-from-usa/
- Status: publish, scheduled 2026-11-25 08:00 +03:00; review score 9
- Images: 5 owner photos (featured + 4 in body), 0 Unsplash; no field notes available
- Airfare figures are 12-month NY-Kenya averages from fare-tracker data (not linked: booking sites are banned links)
- Could not open: CDC Kenya traveler page (fetch permission timed out), so no CDC vaccine claims were made

## 2026-11-24 18:48 | Nothing to do
- Today's work is complete: 7 new posts already dated 2026-11-24 (target 3) and the daily refresh is done (masai-mara-safari-cost). No post changes this run.
- Could not open: none

## 2026-11-24 15:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-24 14:55 | Refresh
- "Masai Mara Safari Cost, Line by Line From Gate Fees to Fly-In Camps" – https://divulgeadventures.com/masai-mara-safari-cost/ (rewritten in place; SEO title "Masai Mara Safari Cost: Prices by Budget and Season").
- Kenya, Safari Planning Tips; focus keyword "masai mara safari cost", with "Masai Mara Safari Prices Per Person", "Masai Mara cost" and "Masai Mara prices/price" in headings and FAQ as the queue note asked; links /kenya-safari-cost/ and keeps the post Mara-specific. Today's 3 new posts were already done, so this run did the daily refresh.
- Removed the "2026" headings, unverified figures (conservancy fee ranges, vehicle day rates, tipping by role) and the old masaimara.com link. Fees checked November 2026: reserve US$100/200 adult by season, US$50 child 9-17, 12-hour ticket (Mara Triangle official page); Angama Mara rates from its own site; package price only from the 4 day Naivasha/Nakuru/Mara trip page (from US$1,627).
- Images: 5 in the body (4 from the owner's Media Library, 1 from Unsplash: elephants with balloons, Masai Mara); no credits; featured image kept.
- Could not open: none (maratriangle.org fee amounts are shown as images, so the figures were cross-checked on angama.com and masaimara.travel).

## 2026-11-24 13:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-24 12:59 | New post 7
- "Is a Women's Trip to Uganda Right for Your Group? Gorillas, Craft Villages and Slow Days on Lake Bunyonyi" – https://divulgeadventures.com/womens-trip-to-uganda/
- Uganda (UG-323, group sprint), Safari Themes; focus keyword refined from "womens group trip uganda" to "women's trip to uganda"; scheduled for 16:00 Nairobi time. Uganda chosen as Tanzania has no group rows and Kenya already has 2 posts today.
- Images: 5 in the body (2 from the owner's Media Library: Bwindi silverback, Kibale chimpanzee; 3 from Unsplash: lake and trees, forest road, green hillside) plus an Unsplash featured image (green mountain road); no credits. The Kibale chimpanzee photo was last used 13 Nov (no unused Uganda chimp photo outside 14 days).
- Facts: eVisa US$50 from immigration.go.ug; gorilla permit US$800 to 31 Dec 2026 and reported US$1,000 from 1 Jan 2027, chimp US$300 from July 2026 (recent reports; UWA's own site could not be opened, linked as the issuer); yellow fever certificate dropped for entry Oct 2026 (The EastAfrican, NCIC notice title). Package price quoted only from the 7 day primate trip page (from US$4,537). Skipped topics: none. Refresh paused. 2 group rows remain (Kenya KE-390, Botswana BW-321).
- Could not open: ugandawildlife.org and immigration.go.ug/node/254 (permission request timed out); gov.uk Uganda safety advice (permission request timed out).

## 2026-11-24 12:05 | New post 6
- "Group Safari Payments, Rooming Lists and Free Places, Sorted Before Anyone Flies" – https://divulgeadventures.com/group-safari-payments/
- Kenya (KE-389, group sprint; organiser guide for all six countries), Safari Planning Tips; focus keyword refined from "group safari rooming and payments" to "group safari payments"; scheduled for 15:00 Nairobi time. Kenya picked as it has the most group rows left (Tanzania has none).
- Images: 5 in the body (4 from the owner's Media Library: Mara/Amboseli fly-in, Masai Mara safari, Samburu/Mara fly-in, Ol Pejeta/Samburu; 1 from Unsplash: safari vehicle by a river) plus an Unsplash featured image (two safari vehicles on a dirt road); no credits.
- Payment, free-place and arrival rules taken from the group trip pages in site-data (deposit 30-40%, balance 2-4 weeks, 7th place free per 6 paying); eTA facts from etakenya.go.ke FAQs. Skipped topics: none. Refresh paused. 3 group rows remain (Kenya KE-390, Uganda UG-323, Botswana BW-321).
- Could not open: divulgeadventures.com/terms-and-conditions/ and /group-safaris/organise-a-group-safari/ (permission request timed out); gov.uk Kenya entry requirements (permission request timed out).

## 2026-11-24 11:20 | New post 5
- "Gorilla Permits for Groups in Rwanda Come in Blocks of Eight, and That Shapes the Whole Trip" – https://divulgeadventures.com/gorilla-permits-for-groups-rwanda/
- Rwanda (RW-317, group sprint), Safari Planning Tips; focus keyword refined from "booking gorilla permits for a large group" to "gorilla permits for groups"; scheduled for 14:00 Nairobi time.
- Images: 4 in the body (2 from the owner's Media Library: Virunga volcano peak, Akagera day trip; 2 from Unsplash: Volcanoes NP gorilla, Lake Kivu) plus an Unsplash featured image; no credits. The two gorilla Unsplash photos were last used 18 Nov (no unused Rwanda gorilla photo was available).
- Facts from visitrwanda.com and the RDB booking portal (permit US$1,500, 8 per family, 12 families, 30% Nov-May discount, 40-99% advance deposit, 20% rescheduling fee) and KT Press (Jan 2026 promotional rates). Skipped topics: none. Refresh paused. 4 group rows remain (Kenya 2, Uganda, Botswana).
- Could not open: newtimes.co.rw promotional-rates article (only the header loaded).

## 2026-11-24 10:05 | New post 4
- "How to Run a Namibia Birding Trip for Your Club, From Walvis Bay's Flamingos to Etosha's Raptors" – https://divulgeadventures.com/namibia-birding-for-groups/
- Namibia (NA-325, group sprint), Safari Themes; focus keyword refined to "namibia birding"; scheduled for 13:00 Nairobi time.
- Images: 5 in the body (2 from the owner's Media Library, 3 from Unsplash) plus an Unsplash featured image; no credits. The Walvis Bay flamingo owner photo was last used 16 Nov (under 14 days) because no other owner bird photo of Namibia exists.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). 5 group rows remain (Kenya 2, Uganda, Rwanda, Botswana).
- Could not open: BirdLife DataZone factsheets for Namibia, Walvis Bay, Sandwich Harbour, Etosha and Hobatere (pages load without data); tourismupdate.com park-fee article (no article text); travelnewsnamibia.com Zambezi birding article (redirects to another site).

## 2026-11-24 09:20 | New post 3
- "A Women's Safari in Botswana, Planned Around Small Camps, Quiet Water and Good Company" – https://divulgeadventures.com/womens-safari-botswana/
- Botswana, Safari Themes; group sprint row BW-320 (focus keyword refined to "women's safari in botswana"). Scheduled for 12:00 Nairobi time today.
- Images: 2 from the owner's Media Library (Boteti Tented Safari Lodge, baobab at sunset), 4 from Unsplash (featured: elephants drinking in Chobe; body: hippos in the Okavango, Chobe River sunset, aerial Okavango River). No credits. Park fee stated as P380 with the proposed P500 rise reported on hold (Botswana Daily News, checked Nov 2026); camp costs are labelled estimates; the only package price is the 7 day Moremi, Khwai and Savuti trip page price.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: https://www.gov.uk/foreign-travel-advice/botswana and https://fitfortravel.nhs.uk/destinations/africa/botswana (permission not granted); https://www.tourismupdate.com/article/botswana-increases-park-and-licence-fees (article text did not load).

## 2026-11-24 08:34 Trip Optimiser
- Done: 1 Day Akagera National Park Safari from Kigali (11529, "1 day akagera safari from kigali", rwanda-11529-1-day-akagera-safari-from-kigali.json). Only 1 `todo` row was left, so this run did one trip; the queue is now finished.
- Photos: 11529: 6 owner + 0 Unsplash (the page's existing gallery plus the lion photo 11571). No credits. Media Library photos could not be downloaded for a visual check (proxy 403), so alt text follows the file names and titles; please confirm 11566, 11567, 11568 and 11570 do not have a person as the main subject.
- Owner to fix by hand (the importer cannot change these):
  - 11529: wrong alt text in the Media Library: 11568 (featured image) and 11570 say "Akagera and Nyungwe safari", but this is a one-day Akagera trip with no Nyungwe. Empty alt on 11567 and 11571; 11569 alt is the raw file name "Leopard-at-Akagera-National-Park". File/title capitalisation: "Akagera Day Trip from kigali" (11567).
  - 11529: itinerary has no typos; no lodges (day trip, "Accommodation: None"). Price From $425 / $310 (27% off) is consistent. Not a "Luxury" title. Slug is correct.
  - Site template: "Accomodation" typo in the Safari Info box (still present).
  - site-data still holds an old copy at site-data/trips/2-days-akagera-safari-boat-cruise.txt although 11536 now lives at /trip/2-days-akagera-safari/; check that the old URL redirects.
- Could not open: none (worked from the 2026-11-23 22:28 site snapshot).
- Next: none, the trip queue is finished.

## 2026-11-24 07:58 | New post 2
- "Group Safari Cost, Worked Out Per Person for Groups of 2, 4, 6 and 12" – https://divulgeadventures.com/group-safari-cost-per-person/
- Kenya (organiser guide covering all six countries), Safari Planning Tips; group sprint row KE-388 (focus keyword refined to "group safari cost" so it reads naturally; "per person" kept in the titles). Scheduled for 11:00 Nairobi time today.
- Images: 2 from the owner's Media Library (Masai Mara and Amboseli fly-in safari photos), 3 from Unsplash (featured: safari vehicles in Tsavo East; body: lion beside a safari vehicle, elephants at sunset). No credits. Cost examples are labelled estimates built from park fees (Mara, Amboseli, Tanzania, gorilla permits, Botswana, Namibia, checked Oct/Nov 2026) and typical vehicle and lodge bands; group policies from the trip pages. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: https://thekenyatimes.com/lifestyle/travel-tourism/masai-mara-entrance-fees-and-park-charges-2026-updated-for-tourists/ (site error); Media Library photos could not be downloaded for a visual check (proxy 403), so their alt text follows the Media Library titles.

## 2026-11-24 06:59 | New post 1
- "Planning a Uganda Photography Tour for Your Camera Club? Start With the Gorilla Permits" – https://divulgeadventures.com/uganda-photography-tour/
- Uganda, Safari Themes; group sprint row UG-322 (focus keyword refined to "uganda photography tour", the phrase people search). Scheduled for 10:00 Nairobi time today.
- Images: 6 from the owner's Media Library (featured: mountain gorilla eating leaves in Bwindi; body: gorilla face in Bwindi, chimpanzee in Kibale, rainbow over Murchison Falls, shoebill, Nile crocodile in the Kazinga Channel), 0 from Unsplash. No credits. Gorilla permit US$800 stated (checked November 2026); the Kibale chimp permit price is not stated because sources disagree (US$250 vs US$300 under the new UWA tariff) and the UWA rates page could not be opened. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: https://ugandawildlife.org/uwa-rates/ (permission request timed out).

## 2026-11-23 19:55 | New post 2
- "How to Organise a Group Safari in East Africa, From the First Headcount to the Final Payment" – https://divulgeadventures.com/how-to-organise-a-group-safari/
- Kenya (organiser guide covering all six countries), Safari Planning Tips; group sprint row KE-387 (focus keyword refined to "organise a group safari" so it reads naturally). Scheduled for 21:00 Nairobi time today (the 11:00 slot had passed; 21:00 keeps it an hour after today's post 1).
- Images: 6 from the owner's Media Library (featured: wildebeest herds on a Kenya safari; body: Masai Mara wildlife, Mara wildebeest, Ol Pejeta, northern Kenya game drive, safari vehicle beside a light aircraft), 0 from Unsplash. No credits. Group policies (7th place free per 6 paying, split payments, different flights, 30-40% deposit, balance 2-4 weeks before) taken from the trip pages in site-data; Mara fees, Kenya eTA timing and Rwanda permit price as checked November 2026. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none (WebFetch was not available this run, so no pages were opened; figures came from searches and posts checked this month).

## 2026-11-23 16:06 Trip Optimiser
- Queue extended at the owner's request: rows 55-57 added for the 3 Rwanda trips that had no optimised file (11535, 11543, 11529).
- Done: 1 Day Gorilla Trekking Safari in Rwanda (11535, "1 day gorilla trekking rwanda", rwanda-11535-1-day-gorilla-trekking-rwanda.json), 3 Days Nyungwe Chimpanzee Trekking and Lake Kivu Adventure (11543, "3 day nyungwe and lake kivu tour", rwanda-11543-3-day-nyungwe-and-lake-kivu-tour.json)
- Photos: 11535: 5 owner + 1 Unsplash; 11543: 7 owner + 0 Unsplash. No credits.
- Owner to fix by hand (the importer cannot change these):
  - 11535: current gallery alt text is wrong ("Mountain gorilla on a budget Rwanda safari", "Mountain gorilla on an 8 days Rwanda safari", "Virunga volcano near the Mount Bisoke hike"); the new gallery replaces these, but fix the Media Library alts too. Single price only (From $2,066, no regular price) – confirm it still covers the USD 1,500 permit.
  - 11543: stray H4 "Here is how your 3-day Nyungwe and Lake Kivu tour unfolds." sits above the overview tabs (duplicate of the Day by Day intro). Day 3 ends with a fragment and no full stop ("Marking the end of your Nyungwe and Lake Kivu tour in Rwanda"). Lodges are given as alternatives on each day (Nyungwe Top View Hill Hotel | Gisakura Guest House; Cormoran Lodge | Rwiza Village), not conflicting. Single price only (From $1,520). Media Library typos: "Nyngwe" (11575), "colobus mokey" (11617), "colombus monkey" (11615); several Nyungwe photos have empty alt text (11576, 11579, 11580).
  - Both pages and the site template: "Accomodation" typo in the Safari Info box.
  - Slug mismatches found while checking coverage: 12547 is live at /trip/10-days-rwenzori-margherita-peak-climb/ but its file uses slug 10-days-rwenzori-mountains-climb-margherita-peak; 12529 is live at /trip/mount-kenya-north-face-climb-via-kamweti/ but its file uses 10-days-mt-kenya-north-face-climb-kamweti-route. Check which slug is meant and that no duplicate trip was created.
- Could not open: none (worked from the 2026-11-23 11:31 site snapshot).
- Next: 1 Day Akagera National Park Safari from Kigali (11529); then the queue is empty again.

## 2026-11-23 18:59 | New post 1
- "Gorilla Trekking for Seniors Works in Rwanda When the Group Plans Around Its Slowest Walker" – https://divulgeadventures.com/gorilla-trekking-for-seniors-rwanda/
- Rwanda, Safari Themes; group sprint row RW-316 (focus keyword refined to "gorilla trekking for seniors", the phrase people search). Scheduled for 20:00 Nairobi time today (this was the first run to write a post today; the 10:00-19:00 slots had passed).
- Images: featured image from Unsplash (mountain gorilla in Rwanda); 5 body images (3 from the owner's Media Library: gorilla on grass in Rwanda, giraffe in Akagera, leopard in Akagera; 2 from Unsplash: Virunga volcano in cloud, Lake Kivu island). No credits. Permit price, age limit and 30% low-season discount (RDB) checked November 2026; no package prices quoted; no porter fee stated because no current official figure was found.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: RDB mountain gorilla tracking page and NHS Fit for Travel Rwanda page (permission requests timed out); Lonely Planet Rwanda gorilla guide (no article text returned); New Times promotional-rates article (body missing).

## 2026-11-23 15:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-19 08:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-19 08:15 | New post 2
- "Kenya Safari for Seniors: Shorter Drives, Two-Night Stops and a Group That Sets Its Own Pace" – https://divulgeadventures.com/kenya-safari-for-seniors/
- Kenya, Safari Themes; group sprint row KE-385 (focus keyword refined from "senior group safari kenya" to "kenya safari for seniors", the natural search phrase that matches the Tanzania, Botswana and Namibia seniors posts). Scheduled for 11:00 Nairobi time today.
- Images: featured image from Unsplash; 5 body images (4 from the owner's Media Library: Amboseli elephants below Kilimanjaro, Mara–Amboseli fly-in safari, Amboseli flamingos, Mara leopard; 1 from Unsplash: hippos in Lake Naivasha). No credits. Park fees (KWS, Masai Mara), eTA rules, Airkenya 15 kg bag limit and NHS malaria advice checked November 2026; no package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: flysafarilink.com baggage page (bot-protection page); thekenyatimes.com Mara fees article (site error).

## 2026-11-19 06:58 | New post 1
- "Can Your Group Take On the Fish River Canyon Hike? Permits, Water and Fitness for Clubs" – https://divulgeadventures.com/fish-river-canyon-hike-for-groups/
- Namibia, Safari Themes; group sprint row NA-324 (focus keyword refined to "fish river canyon hike", the phrase people search). Scheduled for 10:00 Nairobi time today.
- Images: featured image from Unsplash; 5 body images (1 from the owner's Media Library: Fish River Canyon sunset; 4 from Unsplash, all described as the Fish River Canyon). No credits. Season and 2026 closures from NWR notices (checked November 2026); no permit fee or package prices quoted because no current official fee could be confirmed.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: NWR rack-rates PDF (redirected to the NWR homepage); the viatu.com Fish River guide (redirect, not followed).

## 2026-11-18 19:49 | Nothing to do
- Today's 9 group sprint posts are all written and scheduled, so no new post this run.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-18 18:49 | Nothing to do
- Today's 9 group sprint posts are all written and scheduled, so no new post this run.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-18 18:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-18 17:50 | Nothing to do
- Today's 9 group sprint posts are all written and scheduled, so no new post this run.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-18 16:50 | Nothing to do
- Today's 9 group sprint posts are all written and scheduled, so no new post this run.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-18 15:51 | Nothing to do
- Today's 9 group sprint posts are all written and scheduled, so no new post this run.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-18 14:54 | New post 9
- "How to Plan a Women's Trip to Namibia, From Dune Sunrises to Desert Elephants" – https://divulgeadventures.com/womens-trip-to-namibia/
- Namibia, Safari Themes; group sprint row NA-323 (focus keyword "womens trip to namibia" written with its apostrophe, "women's trip to namibia"; Tanzania has no group rows left, and Kenya, Rwanda and Uganda already had 2 posts today). Scheduled for 18:00 Nairobi time today. This completes today's 9 sprint posts.
- Images: featured image from Unsplash; 5 body images (3 from the owner's Media Library: Deadvlei from above, Etosha, Swakopmund seafront; 2 from Unsplash: desert elephant bull, Deadvlei at night). No credits. Fees from the Government Gazette notice of 1 April 2026 (N$280 per foreign adult for parks such as Etosha and Namib-Naukluft) and the UK visa rules on gov.uk (N$1,600), both checked November 2026. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none (the NWR Sesriem page still shows the old pre-April 2026 fees, so the official gazette figures were used instead).

## 2026-11-18 13:54 | New post 8
- "A Rwenzori Trek Your Whole Club Can Finish, With or Without the Summit" – https://divulgeadventures.com/rwenzori-group-trek/
- Uganda, Safari Themes; group sprint row UG-321 (focus keyword refined from "rwenzori group trek" to "rwenzori trek", the phrase people search, still written for club and group organisers; Tanzania has no group rows left and Kenya already had 2 posts today). Scheduled for 17:00 Nairobi time today.
- Images: 5 from the owner's Media Library (featured + 4 body, the "rwenzori magherita peak climb" photos), 0 from Unsplash (no Unsplash result was described as the Rwenzori). No credits. Park entry (US$35 per 24 h) from the UWA tariffs July 2024-June 2026 and January 2027-June 2028; route and camp details from Divulge's 10-day Rwenzori trip page and Rwenzori route sources. No package prices quoted. Added "kilembe" to spelling-allowlist.txt.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: divulgeadventures.com image files (blocked from this workspace, so owner photos were chosen by title only).

## 2026-11-18 13:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-18 12:55 | New post 7
- "Rwanda Family Gorilla Trekking When Not Everyone Is Old Enough to Go" – https://divulgeadventures.com/rwanda-family-gorilla-trekking/
- Rwanda, Safari Themes; group sprint row RW-315 (focus keyword refined to "family gorilla trekking", written for parents organising a one- or multi-family trip; Kenya already had 2 posts today and Tanzania has no group rows left). Scheduled for 16:00 Nairobi time today.
- Images: 2 from the owner's Media Library in the body (lion in Akagera, colobus monkey in Nyungwe) and 3 from Unsplash in the body (mountain gorilla in Volcanoes NP, Virunga-area peak in cloud, Akagera landscape); featured image from Unsplash (mountain gorilla in Rwanda). No credits. Gorilla, golden monkey and Dian Fossey tomb fees and age limits from the RDB booking portal; Nyungwe fees from the park's 2025-2026 price sheet; Akagera fees from its 2025 price list; group terms from Divulge's 6 day Rwanda family safari page. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: divulgeadventures.com image files (blocked from this workspace, so owner photos were chosen by title only).

## 2026-11-18 12:25 | New post 6
- "Kenya Birding Tours for Groups, Planned Around Scopes, Seats and the Migrant Months" – https://divulgeadventures.com/kenya-birding-tours-for-groups/
- Kenya, Safari Themes; group sprint row KE-384 (focus keyword refined to "kenya birding tours", written for bird club organisers; differentiated from the /kenya-birding-safari/ site guide, which it links). Scheduled for 15:00 Nairobi time today.
- Images: 4 from the owner's Media Library in the body (lilac-breasted roller, water birds over a Kenyan lake, African fish eagle, white-cheeked turaco) and 1 from Unsplash in the body (European roller in Tsavo West); featured image from Unsplash (violet-eared starling in the Masai Mara). No credits. Park fees from the KWS conservation fee schedule; migrant arrival timing from Kenya Birds Net records; group terms and route details from Divulge's own trip pages. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: BirdLife DataZone Kenya species page (figures did not load, so no exact species count is stated).

## 2026-11-18 10:54 | New post 5
- "Is a Mokoro Trip in the Okavango Right for Your Club? How Canoes, Polers and Island Camps Work for a Group" – https://divulgeadventures.com/okavango-mokoro-trip-for-groups/
- Botswana, Safari Themes; group sprint row BW-319 (focus keyword refined to "mokoro trip", written for club and society organisers; Tanzania has no group rows left). Scheduled for 14:00 Nairobi time today.
- Images: 4 from the owner's Media Library in the body (Okavango Delta from the mokoro trip page, Delta scenery, Delta sunset, hippos in shallow water) and 1 from Unsplash in the body (water lily); featured image from Unsplash (yellow water lily). No credits. Two passengers per mokoro from Lonely Planet; flood timing from okavango.com; P380 to P500 fee proposal from Botswana Daily News and its July 2026 postponement from a MICE Travel Advisor report; malaria from NHS Fit for Travel. Only the trip page's own "from USD 715" price quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: okavangosafari.co.bw mokoro page (redirected to another site, not followed).

## 2026-11-18 10:05 | New post 4
- "A Uganda Family Safari for Several Households Works Best When the Ages Set the Plan" – https://divulgeadventures.com/uganda-family-safari/
- Uganda, Safari Themes; group sprint row UG-320 (focus keyword refined to "uganda family safari", written for the organiser of a multi-family trip). Scheduled for 13:00 Nairobi time today.
- Images: 3 from the owner's Media Library in the body (Queen Elizabeth wildlife, chimpanzee in Kibale, Queen Elizabeth game drive) and 2 from Unsplash in the body (tree-climbing lion in Ishasha, lodge on a hill in Bwindi); featured image from Unsplash (young mountain gorilla in Bwindi). No credits. Permit, park entry and child fees plus age limits from UWA's Jan 2027-June 2028 tariff PDF; yellow fever entry change from an October 2026 ATTA report of the Ministry of Internal Affairs statement. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: fitfortravel.nhs.uk Uganda malaria map (page had no risk details; updates paused).

## 2026-11-18 09:20 | New post 3
- "How to Lead a Parish Group on a Kibeho Pilgrimage in Rwanda" – https://divulgeadventures.com/kibeho-pilgrimage/
- Rwanda, Safari Themes; group sprint row RW-314 (focus keyword refined to "kibeho pilgrimage", written for parish and faith group leaders). Scheduled for 12:00 Nairobi time today.
- Images: 3 from the owner's Media Library in the body (Kigali at sunset, colobus monkey in Nyungwe, gorilla and golden monkey trekking) and 1 from Unsplash in the body (Kigali wetlands); featured image from Unsplash (hill on Lake Kivu). No credits. Feast-day programme and shrine rules from the Diocese of Butare; visa fees from Irembo; Murambi UNESCO listing from KT Press; gorilla permit figure as checked October 2026. No package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: en.wikipedia.org Our Lady of Kibeho (permission request timed out).

## 2026-11-18 08:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-18 08:05 | New post 2
- "Masai Mara Photography Tour for a Camera Club: Conservancy Rules, Vehicle Seats and the Months That Shoot Best" – https://divulgeadventures.com/masai-mara-photography-tour/
- Kenya, Safari Themes; group sprint row KE-383 (focus keyword refined to "masai mara photography tour", written for camera club organisers; differentiated from the Serengeti, Botswana and Namibia photography posts). Scheduled for 11:00 Nairobi time today.
- Images: 5 from the owner's Media Library in the body (lion on golden grass, leopard in a tree, Mara River crossing, pair of lions, lion at sunset) plus an owner photo as featured image; 0 from Unsplash. No credits. Reserve fee (US$100/US$200) confirmed from an August 2026 K24 report; off-road, Triangle five-vehicle limit and conservancy rules from Africa Geographic; drone rules from KCAA regulations and a September 2026 guide. Camp costs given only as labelled estimates; no package prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: nation.africa Masai Mara planning guide (blocked), thekenyatimes.com KCAA drone explainer (error), flysafarilink.com terms (bot protection; luggage weight not stated in the post).

## 2026-11-18 06:54 | New post 1
- "Taking Your Riding Club on a Namibia Motorbike Tour? Plan Around the Parks Bikes Cannot Enter" – https://divulgeadventures.com/namibia-motorbike-tour/
- Namibia, Safari Themes; group sprint row NA-322 (written for motorcycle club organisers). Scheduled for 10:00 Nairobi time today.
- Images: 3 from the owner's Media Library (Namibia scenery, Deadvlei, Southern Skeleton Coast) and 2 from Unsplash in the body; featured image from Unsplash (gravel road in Namibia). No credits. Motorcycle ban in all national parks taken from the Ministry of Environment, Forestry and Tourism FAQ; visa fee from GOV.UK; Etosha fee (N$280 from April 2026) from a Namibian news report. No bike hire prices quoted.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: tourismupdate.com park fee article (page had no article text).

## 2026-11-17 19:49 | Nothing to do
- Today's 9 sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No post changes.
- Could not open: none.

## 2026-11-17 18:49 | Nothing to do
- Today's 9 sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No post changes.
- Could not open: none.

## 2026-11-17 18:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-17 17:50 | Nothing to do
- Today's 9 sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No post changes.
- Could not open: none.

## 2026-11-17 16:50 | Nothing to do
- Today's 9 sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No post changes.
- Could not open: none.

## 2026-11-17 15:50 | Nothing to do
- Today's 9 sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No post changes.
- Could not open: none.

## 2026-11-17 15:20 | New post 9
- "A Uganda Volunteer Trip That Ends on Safari, Planned From the Group Leader's Side" – https://divulgeadventures.com/uganda-volunteer-trip/
- Uganda, Safari Themes; group sprint row UG-319 (focus keyword refined to "uganda volunteer trip", written for school, university, church and charity group leaders; differentiated from the Tanzania mission trip post). Scheduled for 18:00 Nairobi time today.
- Images: 2 from the owner's Media Library (Kazinga Channel hippo, Bwindi gorillas) and 2 from Unsplash in the body; featured image from Unsplash (rainbow at Murchison Falls). No credits. Special Pass fee and tourist visa taken from the Uganda immigration portal; permits from published UWA July 2026 rates; no package prices quoted.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Today's 9 posts are done. Skipped topics: none.
- Could not open: ugandawildlife.org/uwa-rates/ (permission request timed out); The EastAfrican yellow fever article (site error).

## 2026-11-17 14:20 | New post 8
- "An Okavango Horse Riding Safari Lets Your Riding Club Canter Through the Floods With Zebra" – https://divulgeadventures.com/okavango-horse-riding-safari/
- Botswana, Safari Themes; group sprint row BW-318 (focus keyword refined to "okavango horse riding safari", written for riding club organisers). Scheduled for 17:00 Nairobi time today.
- Images: 1 from the owner's Media Library (Botswana Horse Safari) and 4 from Unsplash in the body; featured image from Unsplash (zebras running across a Botswana savanna). No credits. Camp rates left out; rider rules taken from the two riding camps' own published information.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: none.

## 2026-11-17 13:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-17 12:53 | New post 7
- "How to Plan an Iten Running Camp for Your Club, Then Finish on Safari" – https://divulgeadventures.com/iten-running-camp/
- Kenya, Safari Themes; group sprint row KE-382 (Kenya has the most group rows left; focus keyword refined to "iten running camp", written for running club organisers). Scheduled for 16:00 Nairobi time today.
- Images: 1 from the owner's Media Library (Lake Naivasha) and 3 from Unsplash in the body; featured image from Unsplash (Masai Mara wildlife). No credits. No camp or guesthouse prices quoted (none verified); safari price taken from the 4-day Naivasha, Nakuru and Masai Mara trip page.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: Standard Media "Athletics and stunning views pride of Iten" (paywalled, no article text).

## 2026-11-17 11:54 | New post 6
- "Which Swakopmund Adventure Activities Work for a Whole Group of Friends?" – https://divulgeadventures.com/swakopmund-adventure-activities/
- Namibia, Safari Themes; group sprint row NA-321 (focus keyword refined to "swakopmund adventure activities", written for organisers of friends' groups). Scheduled for 15:00 Nairobi time today.
- Images: 3 from the owner's Media Library (two Namibia trip scenery photos, Sandwich Harbour) and 2 from Unsplash in the body; featured image from Unsplash (Swakopmund coastline at evening). No credits. Activity prices left out (only 2024 rates found); group pricing taken from the trip pages.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none. Added "snowboarding" and "freefall" to spelling-allowlist.txt.
- Could not open: none.

## 2026-11-17 11:20 | New post 5
- "Botswana Safari for Seniors: How a Fly-In Trip Keeps Every Day Comfortable" – https://divulgeadventures.com/botswana-safari-for-seniors/
- Botswana, Safari Themes; group sprint row BW-317 (written for organisers of senior and multi-generation groups; differentiated from the Namibia and Tanzania seniors posts, which it links). Scheduled for 14:00 Nairobi time today.
- Images: 2 from the owner's Media Library (Chobe; Moremi, Khwai and Savuti) and 3 from Unsplash in the body; featured image from Unsplash (elephants crossing the Chobe River). No credits. Park fees and the tourism levy left out (levy status unclear in sources).
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: tourismupdate.com "Botswana cancels tourism development levy" article (page loaded without article text).

## 2026-11-17 09:55 | New post 4
- "Jinja Rafting With a Group, From Grade 5 Thrill-Seekers to Nervous Swimmers" – https://divulgeadventures.com/jinja-rafting-for-groups/
- Uganda, Safari Themes; group sprint row UG-318 (keyword refined to "jinja rafting"; written for clubs and friends, differentiated from the corporate Jinja team building post, which it links). Scheduled for 13:00 Nairobi time today.
- Images: 1 from the owner's Media Library (lion in Queen Elizabeth National Park) and 4 from Unsplash in the body; featured image from Unsplash (raft on a river). No credits. Rafting prices left out because no recent official rate could be confirmed.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: none.

## 2026-11-17 08:55 | New post 3
- "Zanzibar Destination Wedding Plans That Begin With a Few Days in the Serengeti" – https://divulgeadventures.com/zanzibar-destination-wedding/
- Tanzania (Zanzibar), Safari Themes; group sprint row TZ-332 (Tanzania's last group row). Scheduled for 12:00 Nairobi time today.
- Images: 0 from the owner's Media Library (no unused Zanzibar or wedding photos outside the 14-day window) and 4 from Unsplash in the body; featured image from Unsplash (wedding arch on a beach). No credits.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: Tanzania embassy marriage page (mw.tzembassy.go.tz, stuck on a verification screen); Swiss FDFA "Marriage performed in Tanzania" PDF (page not available). Used the US Embassy Tanzania and other sources instead.

## 2026-11-17 08:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-17 07:58 | New post 2
- "Planning a Girls Trip to Rwanda? Gorillas, Kigali Cafés and a Lazy Lake Kivu Finish" – https://divulgeadventures.com/girls-trip-to-rwanda/
- Rwanda, Safari Themes; group sprint row RW-313. Scheduled for 11:00 Nairobi time today.
- Images: 2 from the owner's Media Library and 2 from Unsplash in the body; featured image from Unsplash (Kigali at sunset). No credits.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: none.

## 2026-11-17 06:49 | New post 1
- "What a Kenya Incentive Travel DMC Handles When Your Winners Land in Nairobi, and Again in Kigali" – https://divulgeadventures.com/kenya-incentive-travel-dmc/
- Kenya (with Rwanda leg), Safari Planning Tips; owner idea from TOPIC_IDEAS.md (agent post, added to the bank as KE-394). Scheduled for 10:00 Nairobi time today.
- Images: 4 from the owner's Media Library and 1 from Unsplash in the body; featured image from Unsplash (Nairobi skyline). No credits.
- Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). Skipped topics: none.
- Could not open: flightsfrom.com Nairobi–Kigali route page (site error); used other sources.

## 2026-11-16 19:49 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No changes made.
- Could not open: none.

## 2026-11-16 18:50 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No changes made.
- Could not open: none.

## 2026-11-16 18:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-16 17:50 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No changes made.
- Could not open: none.

## 2026-11-16 16:51 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No changes made.
- Could not open: none.

## 2026-11-16 15:53 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left). No changes made.
- Could not open: none.

## 2026-11-16 15:20 | New post 9
- "Congo Nile Trail Cycling With Your Club, Stage by Stage Along Lake Kivu": https://divulgeadventures.com/congo-nile-trail-cycling/ (Rwanda, Safari Themes, group sprint row RW-312; focus keyword refined from "congo nile trail cycling group" to "congo nile trail cycling", the phrase people search). Scheduled for 16 Nov 18:00 Nairobi time.
- Destination: cycle gave Tanzania (already 2 today); Rwanda and Uganda had the most group rows left (6 each) and Rwanda comes first in the cycle. Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 3 Day Nyungwe and Lake Kivu adventure and 8 Day Rwanda Primates and Lake Kivu (no prices quoted). Facts checked November 2026: 227 km / about 5 days (Visit Rwanda), Rwanda visa on arrival (visitrwanda.com), UK FCDO advice against all but essential travel to parts of Rusizi within 10 km of the DRC border, US State Department "do not travel" for Rubavu and Rusizi within 10 km of the border. Owner note: the post is honest that both ends of the trail sit in warning zones and recommends Karongi-centred routes; please keep this in mind when quoting.
- Images: 2 from the owner's Media Library in the body (Nyungwe National Park, Nyungwe and Lake Kivu canopy walk) and 4 from Unsplash in the body (bikepacking bike, dirt road to a mountain, hardtail mountain bike, tree-lined dirt road); featured image from Unsplash (mountain bike beside a dirt road). No credits.
- Skipped topics: none. Today's 9 sprint posts are complete. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: travel.state.gov new advisory URL (client error; the older advisory URL opened), divulgeadventures.com image files (blocked by the session's network proxy, so the two owner photos were chosen from their Media Library titles).

## 2026-11-16 14:30 | New post 8
- "A Kenya Yoga Retreat for Your Group, From Highland Mornings to Mara Sunrises": https://divulgeadventures.com/kenya-yoga-retreat/ (Kenya, Safari Themes, group sprint row KE-381; focus keyword refined from "yoga retreat kenya safari" to "kenya yoga retreat", the phrase people search). Scheduled for 16 Nov 17:00 Nairobi time.
- Destination: every country already had a post today, so Kenya took its second slot because it has the most group rows left (9 before this post). Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 5 Day Diani to Amboseli and Masai Mara Fly-in Safari and 7 Day Solio, Naivasha and Masai Mara Triangle (no prices quoted). Facts checked November 2026: Kenya eTA from US$30 and 3 working days (official eTA FAQs), mandatory Kenyan travel health insurance from 5 Oct 2026 (GOV.UK), Travel Health Pro malaria and yellow fever advice, Mara fees US$100/US$200 by season, Nanyuki altitude.
- Images: 3 from the owner's Media Library in the body (Mount Kenya above the clouds, Laikipia wild dogs, Mara acacia sunset) and 2 from Unsplash in the body (Kenya south coast, deck over green hills); featured image from Unsplash (Diani Beach sunrise). No credits.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: etakenya.go.ke home page (permission request timed out; the FAQ page opened), flysafarilink.com Diani page (bot protection).

## 2026-11-16 13:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-16 13:00 | New post 7
- "Is a Tanzania Safari for Seniors Too Tiring? How to Plan One Your Group Will Enjoy": https://divulgeadventures.com/tanzania-safari-for-seniors/ (Tanzania, Safari Themes, group sprint row TZ-331). Scheduled for 16 Nov 16:00 Nairobi time.
- Group links: /group-safaris/family-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 8 Day Tanzania Safari (premium parks) and Tanzania Luxury Safari (their "from" prices quoted from the trip pages). Facts checked November 2026: park fees and US$295 crater fee, Coastal Aviation 15 kg soft-bag rule and free mobility aids, Tanzania Tourist Board crater altitude, CDC yellow fever advice for over-60s, Tanzania inbound insurance (US$44, 10% group discount from 10 adults, ATTA). Park-fee totals labelled as estimates.
- Images: 3 from the owner's Media Library in the body (Tarangire elephants, road above the Ngorongoro Crater, Serengeti cheetah) and 2 from Unsplash in the body (light aircraft on a Tanzania airstrip, safari tent porch); featured image from Unsplash (Serengeti sunset). No credits.
- Skipped topics: none (cycle gave Tanzania; all six destinations already had a post today, so this is Tanzania's second). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: whc.unesco.org Ngorongoro page (permission request timed out).

## 2026-11-16 11:56 | New post 6
- "A Namibia Tour for Seniors Works Best With Short Drives, Two-Night Stops and a Guide at the Wheel": https://divulgeadventures.com/namibia-tour-for-seniors/ (Namibia, Safari Themes, group sprint row NA-320; focus keyword refined from "guided namibia tour for seniors" to "namibia tour for seniors", the shorter phrase people search). Scheduled for 16 Nov 15:00 Nairobi time.
- Group links: /group-safaris/family-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 7 Day Namibia Family Safari and 5 Day Namibia Celebration Safari. Facts: Namibia visa N$1,600 for 33 nationalities (Namibian embassy notice), Etosha/Namib-Naukluft N$280 per foreign adult per day from 1 April 2026 (Namibian.org report), CDC malaria regions, NWR directions and Sossusvlei distances, all checked November 2026; no package prices quoted. Review-stars line left out because the validator fails bold text inside a paragraph (same as today's other posts).
- Images: 2 from the owner's Media Library in the body (Walvis Bay flamingos, Damaraland trees) and 3 from Unsplash in the body (Etosha elephants, Dead Vlei, lodge lounge by red rocks); featured image from Unsplash (Etosha elephants). No credits.
- Skipped topics: none (cycle gave Uganda, already written today, then Kenya, Botswana and Tanzania also written, so Namibia). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-16 10:56 | New post 5
- "How to Plan a Tanzania Birthday Safari for a Milestone Year With Friends": https://divulgeadventures.com/tanzania-birthday-safari/ (Tanzania, Safari Themes, group sprint row TZ-330; focus keyword refined from "milestone birthday safari tanzania" to "tanzania birthday safari", a shorter phrase that reads naturally). Scheduled for 16 Nov 14:00 Nairobi time.
- Group links: /group-safaris/special-occasion-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 9 Day Tanzania Celebration Safari with Zanzibar and 8 Days Tanzania & Zanzibar Safari & Beach. Facts: park fees (US$82.60 Serengeti, US$70.80 Ngorongoro, US$295 crater fee per vehicle), Serengeti Balloon Safaris price and launch areas (US$599), eVisa fees, mainland US$44 inbound insurance from 1 Oct 2026, all checked November 2026; park-fee total labelled as an estimate, no package prices quoted.
- Images: 3 from the owner's Media Library in the body (Serengeti plains, Ngorongoro Crater, balloon safari) and 2 from Unsplash in the body (Serengeti sunset, Zanzibar sailing boat); featured image from Unsplash (Serengeti sunset). No credits.
- Skipped topics: none (cycle gave Tanzania). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: norway.no page on Tanzania's mandatory travel insurance (site error).

## 2026-11-16 09:57 | New post 4
- "A Botswana Mobile Safari With Friends: Crew, Campsites and How the Costs Split": https://divulgeadventures.com/botswana-mobile-safari/ (Botswana, Safari Themes, group sprint row BW-316; focus keyword refined from "botswana mobile camping safari for groups" to "botswana mobile safari"). Scheduled for 16 Nov 13:00 Nairobi time.
- Group links: /group-safaris/special-occasion-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 7 Day Botswana Family Camping Safari and 7 Day Botswana Celebration Safari. Facts: campsite operators and fee-payment order (Getaway), drive distances, NHS Fit for Travel malaria advice, Botswana government visa page, proposed P380 to P500 park fee rise (Botswana Daily News, Feb 2026; reported postponed) — no fee stated as confirmed and no package prices quoted.
- Images: 4 from the owner's Media Library in the body (Moremi trip photo, Okavango wild dogs, Moremi kudu, Okavango hippos) and 1 from Unsplash in the body (vehicle on a Chobe track); featured image from Unsplash (Okavango elephant). No credits.
- Skipped topics: none (cycle gave Uganda, already written today, so Botswana). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: tourismupdate.com article on Botswana park fees (page loaded without the article text).

## 2026-11-16 08:58 | New post 3
- "Is a Lake Kivu Retreat Right for Your Yoga Group? What Rwanda's Quiet Shore Offers": https://divulgeadventures.com/lake-kivu-retreat/ (Rwanda, Safari Themes, group sprint row RW-311; focus keyword refined from "lake kivu wellness retreat" to "lake kivu retreat"). Scheduled for 16 Nov 12:00 Nairobi time.
- Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 8 Days Rwanda Primates and Lake Kivu Experience and 6 Days Rwanda Wildlife, Culture and Lake Kivu Holiday. Facts from Visit Rwanda (towns, Congo Nile Trail), Rwanda Convention Bureau (Lake Kivu Serena facilities), Rwanda embassy visa page (US$50, checked November 2026) and CDC (freshwater/bilharzia advice); retreat costs are labelled estimates, no package prices quoted.
- Images: 2 from the owner's Media Library (gorilla in Volcanoes NP, Nyungwe canopy walk) and 3 from Unsplash in the body (hamerkop on Napoleon Island, boat on calm water, road above a lake); featured image from Unsplash (island on Lake Kivu). No credits. Kivu owner photos were all used in the last 14 days, so Unsplash was used for the lake.
- Skipped topics: none (cycle gave Rwanda). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-16 08:34 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-16 07:53 | New post 2
- "Kenya Golf Safari for Your Club, With Four Great Courses, Two Mara Days and an Ocean Finish": https://divulgeadventures.com/kenya-golf-safari/ (Kenya, Safari Themes, group sprint row KE-380; focus keyword refined from "golf safari kenya" to "kenya golf safari"). Scheduled for 16 Nov 11:00 Nairobi time.
- Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 8 Day Kenya Golf Safari and 2 Day Masai Mara Flying Safari. Course facts from Karen Country Club and Vipingo Ridge official sites and the Great Rift Valley Lodge golf page; 2027 Magical Kenya Open dates (18-21 Feb, Karen) from DP World Tour news, September 2026; Vipingo buggy prices checked November 2026. Group terms from the golf trip page; no package prices quoted.
- Images: 3 from the owner's Media Library (Naivasha pelican, Mara leopard, Nairobi NP giraffe) and 2 from Unsplash in the body (misty fairway, aerial beach); featured image from Unsplash (golf club on fairway). No credits.
- Skipped topics: none (cycle gave Kenya). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-16 06:54 | New post 1
- "How Tour Operators Book Gorilla Permits for Clients in Uganda and Rwanda": https://divulgeadventures.com/gorilla-permits-for-tour-operators/ (Uganda and Rwanda, Safari Planning Tips, AGENT POST). Owner idea from TOPIC_IDEAS.md (today's one owner idea during the group sprint), added to the bank as UG-324. Scheduled for 16 Nov 10:00 Nairobi time.
- Links: /group-safaris/safari-dmc/ (intro and Trip CTA), /group-safaris/ once, orange button to the group inquiry form (Become a Partner Agent); trips: 4 Day Gorilla Trekking Safari to Bwindi and 4 Days Rwanda Double Gorilla Trekking; links the Rwanda gorilla permit post. Uganda prices and rules from the UWA January 2027-June 2028 tariff, Rwanda advance-booking and rescheduling terms from the RDB booking portal (checked November 2026). No Divulge prices quoted.
- Images: 5 from the owner's Media Library in the body (Bwindi and Volcanoes gorillas), featured image from Unsplash (Bwindi silverback). No credits.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-15 19:49 | Nothing to do
- Today's 9 group sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-15 19:05 | New post 9
- "A Serengeti Photography Tour for Your Club Comes Down to Three Choices: Season, Seats and Camp": https://divulgeadventures.com/serengeti-photography-tour/ (Tanzania, Safari Themes, group sprint row TZ-329; focus keyword refined to "serengeti photography tour"). Scheduled for 15 Nov 19:00 Nairobi time (18:00 had already passed).
- Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 8 Day Tanzania Calving Season Photo Safari and 8 Day Great Migration Northern Tanzania. Park fees checked November 2026; drone rules from the TCAA FAQ; 15 kg soft-bag rule from Coastal Aviation's baggage policy. No Divulge prices quoted.
- Images: 3 from the owner's Media Library (dusty wildebeest herd, herd crossing a river, crocodiles at a crossing) and 2 from Unsplash in the body (Serengeti sunrise, two cheetahs in the Serengeti); featured image from Unsplash (Serengeti sunset). No credits.
- Skipped topics: none (cycle gave Tanzania, which had 1 post today). Today's 9 sprint posts are complete. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-15 18:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-15 17:58 | New post 8
- "Rewarding Your Top Performers With a Namibia Incentive Trip, From Dune Sunrises to Etosha's Waterholes": https://divulgeadventures.com/namibia-incentive-trip/ (Namibia, Safari Themes, group sprint row NA-319). Scheduled for 15 Nov 18:00 Nairobi time (17:00 had already passed).
- Group links: /group-safaris/corporate-incentive-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 4 Day Sossusvlei and Walvis Bay safari (from USD 1,990, from the trip page) and 5 Day Namibia Celebration Safari. Park and vehicle fees from Government Notice 115 of 2026, visa fee from the Ministry of Home Affairs fact sheet, both dated November 2026; Namibia Convention Bureau and Windhoek flight facts from December 2025 and June 2026 news.
- Images: 4 from the owner's Media Library (Damaraland hills, Cape Cross seal, young zebra in Etosha, Spitzkoppe) and 1 from Unsplash in the body, featured image from Unsplash. No credits.
- Skipped topics: none (every destination already had a post today; Kenya has 2 already, so the run took Namibia, joint second for group rows left). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: GOV.UK Namibia entry requirements page (permission request timed out).

## 2026-11-15 16:58 | New post 7
- "A Girls Trip to Kenya, Planned Around the Mara, the Coast and One Good Night in Nairobi": https://divulgeadventures.com/girls-trip-to-kenya/ (Kenya, Safari Themes, group sprint row KE-379; focus keyword refined from "girls trip kenya safari" to "girls trip to kenya"). Scheduled for 15 Nov 17:00 Nairobi time.
- Group links: /group-safaris/special-occasion-safaris/ (intro area and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 5 Day Diani to Amboseli and Masai Mara Fly-in Safari and 6-Day Best of Amboseli & Masai Mara Safari. Mara fee (Narok County rates), Safarilink Diani flight time and baggage, and GOV.UK safety/eTA advice dated November 2026; only price quoted is the USD 500 balloon flight from the trip page.
- Images: 4 from the owner's Media Library and 1 from Unsplash in the body, featured image from Unsplash. No credits.
- Skipped topics: none (all six destinations already had a post today; Kenya has the most group rows left). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-15 15:58 | New post 6
- "Is Namibia With Kids Too Much Driving? A Family Road Trip That Works": https://divulgeadventures.com/namibia-with-kids/ (Namibia, Safari Themes, group sprint row NA-318; focus keyword refined from "namibia family road trip" to "namibia with kids", the phrase families search). Scheduled for 15 Nov 16:00 Nairobi time (15:00 had already passed).
- Group links: /group-safaris/family-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trip: 7 Day Namibia Family Safari. Visa fees (UK gov advice), park fees from 1 April 2026 and CDC malaria regions dated November 2026; no package or lodge prices stated.
- Images: 5 from the owner's Media Library in the body (Etosha zebras x2, oryx near Deadvlei, Sossusvlei dune, Walvis Bay seals), featured image from Unsplash. No credits.
- Skipped topics: none (Namibia was the only destination not yet written today). Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none.

## 2026-11-15 14:55 | New post 5
- "Botswana Birding With Your Own Group Means Skimmers, Slaty Egrets and a Shot at Pel's Owl": https://divulgeadventures.com/botswana-birding-tour-for-groups/ (Botswana, Safari Themes, group sprint row BW-315; focus keyword refined from "botswana birding tour for groups" to "botswana birding"). Scheduled for 15 Nov 15:00 Nairobi time (14:00 had already passed).
- Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 8 Day Botswana Photography Club Safari and 7 Day Chobe, Moremi and Khwai Safari. Species facts from HATAB and Botswana Tourism; no park fee figures or prices stated (could not confirm current Botswana park fees this run).
- Images: 2 from the owner's Media Library (helmeted guineafowl in Khwai, Moremi and Khwai) and 2 from Unsplash in the body, featured image from Unsplash. No credits. Added "pel's" to spelling-allowlist.txt.
- Skipped topics: none (cycle gave Kenya, already written today, so it moved to Botswana).
- Could not open: BirdLife DataZone Okavango Delta factsheet (page loads empty), Tourism Update article on Botswana park fees (no article text returned).

## 2026-11-15 09:58 | New post 4
- "How to Plan Jinja Team Building Around the Nile, From Rafting Day to Boardroom": https://divulgeadventures.com/jinja-team-building/ (Uganda, Team Building, group sprint row UG-317; focus keyword refined from "jinja corporate team retreat" to "jinja team building"). Scheduled for 15 Nov 13:00 Nairobi time.
- Group links: /group-safaris/corporate-incentive-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 10 Days Primate and Wildlife Safari (starts with Mabira and the Source of the Nile) and 9 Day Uganda Gorilla Safari for Clubs. Uganda e-visa US$50 dated November 2026; no rafting, hotel or package prices stated (cost section explains cost drivers only).
- Images: 2 from the owner's Media Library (Kampala sunset, colobus at Karuma Falls) and 3 from Unsplash in the body, featured image from Unsplash. No credits.
- Skipped topics: none (Kenya and Tanzania already written today, so the cycle moved to Uganda).
- Could not open: none.

## 2026-11-15 08:55 | New post 3
- "A Zanzibar Yoga Retreat Works Best After a Few Days in the Serengeti": https://divulgeadventures.com/zanzibar-yoga-retreat-safari/ (Tanzania, Safari Themes, group sprint row TZ-328; focus keyword refined from "zanzibar yoga retreat and safari" to "zanzibar yoga retreat"). Scheduled for 15 Nov 12:00 Nairobi time.
- Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 8 Days Tanzania and Zanzibar Safari and Beach and 9 Day Tanzania Celebration Safari with Zanzibar. Insurance (Zanzibar US$44 + mainland US$44 from 1 Oct 2026) and park fees dated; no retreat or lodge prices stated.
- Images: 4 from the owner's Media Library and 1 from Unsplash in the body, featured image from Unsplash. No credits. Added yoga/wind words (vinyasa, breathwork, kusi, kaskazi, shala, kitesurfers) to spelling-allowlist.txt.
- Skipped topics: none (Kenya and Rwanda already written today, so the cycle moved to Tanzania).
- Could not open: none.

## 2026-11-15 08:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-15 08:15 | New post 2
- "Taking Your Club on a Rwanda Golf Trip? Play Kigali's 18 Holes, Then Meet the Gorillas": https://divulgeadventures.com/rwanda-golf-trip/ (Rwanda, Safari Themes, group sprint row RW-310; focus keyword refined from "golf and gorilla trip rwanda" to "rwanda golf trip"). Scheduled for 15 Nov 11:00 Nairobi time.
- Group links: /group-safaris/club-safaris/ (intro and Trip CTA), /group-safaris/ once, /group-safaris/organise-a-group-safari/, orange button to the group inquiry form; trips: 5 Days Luxury Rwanda Golf and Gorilla Trekking Tour and 6 Day Rwanda Celebration Safari. No green fees stated (no official source found); costs given as labelled estimates.
- Images: 3 from the owner's Media Library (featured + 2 body), 3 from Unsplash (body), no credits. Added "muhazi" to the spelling allowlist.
- Could not open: https://visitrwandabookings.rdb.rw/rdbportal/low-season-discount (permission request timed out, so the discount percentage was left out); https://www.1golf.eu/en/club/kigali-golf-resort/ (site error).

## 2026-11-15 06:48 | New post 1
- "Safari Net Rates, Explained for Travel Agents Who Sell East Africa": https://divulgeadventures.com/safari-net-rates-for-travel-agents/ (owner idea, today's one owner idea during the sprint; added to the bank as KE-393, Safari Planning Tips, focus keyword refined to "safari net rates"). Scheduled for 15 Nov 10:00 Nairobi time.
- Agent post: main link /group-safaris/safari-dmc/ (intro and Trip CTA), /group-safaris/ once, /b2b-agent-rates/, orange "Become a Partner Agent" button to the group inquiry form; trips: 7 Day Kenya Incentive Safari and 9 Day Uganda Gorilla Safari for Clubs. No real net rates or commission levels given; fee figures reused from the October/November verified fee posts with check dates. Uganda permit price not stated (sources conflict on the January 2027 change).
- Images: 3 from the owner's Media Library, 2 from Unsplash (featured + 1 body), no credits.
- Could not open: https://divulgeadventures.com/b2b-agent-rates/ (permission request timed out); owner photos could not be previewed (site blocked from the sandbox), chosen by title only.

## 2026-11-14 19:48 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-14 18:49 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-14 18:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-14 17:49 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-14 16:49 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-14 15:49 | Nothing to do
- Today's 9 group-sprint posts are already written and scheduled; refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: none

## 2026-11-14 14:49 | New post 9
- **How to Fit a Safari Into Your Tanzania Mission Trip Without Losing the Point of Going**: https://divulgeadventures.com/tanzania-mission-trip/
- Tanzania, Safari Themes; group sprint row TZ-327 (focus keyword refined from "tanzania mission trip and safari" to "tanzania mission trip" so it reads naturally). Scheduled to publish 14 Nov 2026 at 18:00 Nairobi time. Today's 9 sprint posts are now done.
- Images: 4 from the owner's Media Library in the body (Serengeti plains, Ngorongoro Crater walls, Stone Town building, Tarangire elephants), 1 from Unsplash as the featured image (Mount Meru at sunset, Arusha); no credits. Class C permit rule (Tanzanian Embassy), Bagamoyo mission 1868 (Tanzania Tourist Board) and Christ Church Cathedral 1873-1880 (Anglican Diocese of Zanzibar) checked November 2026; permit fees left out because the only official schedule found is from 2011.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left).
- Could not open: https://immigration.go.tz/index.php/residence-permit-class-c?showall=1 (page needs JavaScript; used the Tanzanian Embassy permits page instead)

## 2026-11-14 13:54 | New post 8
- **Birding in Uganda With Your Club, From the Shoebill Canoe to Bwindi's Rift Endemics**: https://divulgeadventures.com/birding-in-uganda-for-groups/
- Uganda, Safari Themes; group sprint row UG-316 (focus keyword refined to "birding in uganda" because the row's five-word phrase could not reach the keyword density naturally). Scheduled to publish 14 Nov 2026 at 17:00 Nairobi time.
- Images: 5 from the owner's Media Library (featured shoebill, plus grey crowned cranes in Uganda, turaco, sunbird and the road north in the body), 1 from Unsplash (lodge on a hill in Bwindi); no credits. UWA tariff for January 2027 to June 2028, Uganda eVisa fee, Bwindi bird figures and Mabamba Ramsar details checked November 2026.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left)
- Could not open: https://datazone.birdlife.org/site/factsheet/bwindi-impenetrable-national-park-iba-uganda (page data did not load; used the Uganda Wildlife Authority Bwindi page instead)

## 2026-11-14 10:33 Trip Optimiser
- Trip queue finished (no `todo` rows left in TRIP_QUEUE.md; nothing else done this run).

## 2026-11-14 13:00 | New post 7
- **Leading a Church Group Trip to Kenya? Plan Fellowship, Service and Safari Together**: https://divulgeadventures.com/church-group-trip-to-kenya/
- Kenya, Safari Themes; group sprint row KE-378 (focus keyword refined to "church group trip"). Scheduled to publish 14 Nov 2026 at 16:00 Nairobi time.
- Images: 3 from the owner's Media Library (two Masai Mara photos and Rift Valley flamingos in the body), 3 from Unsplash (featured Nairobi skyline from Nairobi National Park, plus Nairobi city skyline and a Mara safari vehicle in the body); no credits. KWS and Mara fees, eTA processing time, volunteering authorisation rule and Kenya's children's-home phase-out checked November 2026.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left)
- Could not open: https://www.kws.go.ke/sites/default/files/2025-09/KWS%20Conservation%20Fee%20October%20%202025.pdf (permission request timed out; fees confirmed from The Star's report of the KWS schedule)

## 2026-11-14 12:10 | New post 6
- **A Botswana Incentive Trip Works Best With Small Camps, Shared Flights and an Early Plan**: https://divulgeadventures.com/botswana-incentive-trip/
- Botswana, Team Building; group sprint row BW-314. Scheduled to publish 14 Nov 2026 at 15:00 Nairobi time.
- Images: 2 from the owner's Media Library (featured Moremi/Khwai/Savuti photo, Boteti Tented Safari Lodge in the body), 4 from Unsplash (Chobe elephants, Okavango aerial, Victoria Falls, Chobe River sunset); no credits. Visa processing time, light-aircraft luggage rule and yellow fever/malaria advice checked November 2026; no park fee figures stated because the 2026 increase was postponed and official figures could not be confirmed.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left)
- Could not open: https://www.tourismupdate.com/article/botswana-increases-park-and-licence-fees and https://www.tourismupdate.com/article/botswana-cancels-tourism-development-levy (pages returned only site navigation)

## 2026-11-14 10:56 | New post 5
- **Planning a Namibia Geology Field Trip Around Granite, Dunes and Ancient Rock Engravings**: https://divulgeadventures.com/namibia-geology-field-trip/
- Namibia, Safari Themes; group sprint row NA-317. Scheduled to publish 14 Nov 2026 at 14:00 Nairobi time.
- Images: 4 from the owner's Media Library (featured Deadvlei clay pan, plus Namib Sand Sea aerial, Deadvlei from above and Swakopmund seafront in the body), 2 from Unsplash (Spitzkoppe, Fish River Canyon); no credits. Namibia park fees (reported January 2026, effective 1 April 2026) and visa rules checked November 2026; visa fee not stated because sources disagree.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left)
- Could not open: https://mme.gov.na/files/publications/c2a_A4_Fish River Canyon_en.pdf (blocked by the site's robots rules; used the Namibia Tourism Board page instead)

## 2026-11-14 09:55 | New post 4
- **Where Should a Primate Field Course in Uganda Be Based? Kibale, Budongo and Bwindi Compared**: https://divulgeadventures.com/uganda-primate-field-course/
- Uganda, Safari Themes; group sprint row UG-315 (focus keyword refined to "primate field course"). Scheduled to publish 14 Nov 2026 at 13:00 Nairobi time.
- Images: 5 from the owner's Media Library (featured + 4 in the body), 2 from Unsplash; no credits. UWA fees and the student field-course discount checked November 2026.
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left)
- Could not open: none

## 2026-11-14 09:30 | New post 3
- "Gorillas, a Lake and a Gala Night: How a Rwanda Corporate Incentive Trip Fits Into Five Days": https://divulgeadventures.com/rwanda-corporate-incentive-trip/
- Rwanda (group row RW-309), Team Building; scheduled for 14 Nov 2026 at 12:00 Nairobi time
- Images: 5 from the owner's Media Library (featured + 4 in the body), 0 from Unsplash; no credits
- Skipped topics: none. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left)
- Could not open: none

## 2026-11-14 08:36 Trip Optimiser
- Done: 6- Day Namibian Culture and Scenery Tour (9658, "6 day damaraland and kaokoland culture tour", namibia-9658-6-day-damaraland-and-kaokoland-culture-tour.json), 5-Day Namibian Southern Skeleton Coast Tour (9670, "5 day southern skeleton coast tour", namibia-9670-5-day-southern-skeleton-coast-tour.json)
- Photos: 9658: 3 owner + 3 Unsplash; 9670: 5 owner + 2 Unsplash (no credits added; guide, model file and validator already enforce the no-credits rule, so no change needed there)
- Owner to fix by hand (the importer cannot change these):
  - 6- Day Namibian Culture and Scenery Tour (9658): title has a stray space ("6- Day", should be "6 Day"); no lodge is named for any night, although the includes say "Accommodation mentioned in the Itinerary" (Day 1 does not even say where the first night is); includes say "Meals as per day in the itinerary" but no day lists meals; no best months and no Safari Info box (arrival airport, accommodation class, meal plan); Day 1 text describes the whole trip rather than the arrival day; typos "Beginin" (Day 1 title), "thwe", "Divulge Adventure representative" (Adventures), "interpretated" (interpreted), odd low quote mark in "‚lost culture’", Day 6 "The marks the end" (This marks); highlights "Visits to authentic cultural living museums word." has a stray "word", and the last highlight just repeats the trip name; please verify the population figures (San 2.9 %, Damara 8.5 %) before keeping them; featured image file is named "nambia-photos.jpg" (typo, vague) and its alt "Namibian Culture and Scenery" does not describe the photo; the gallery has only that one photo; route overlaps the group trip "6 Day Namibia Culture Tour for Clubs" (Erongo, Damaraland, Kaokoland), so keep the two pages clearly different.
  - 5-Day Namibian Southern Skeleton Coast Tour (9670): no accommodation named for any night (looks like 3 nights Swakopmund + 1 Spitzkoppe; please add the properties); includes list "Breakfast" only, but Day 3 has "lunch on the boat"; Day 1 calls the Swakopmund city tour a tour of "the Namibian Southern Skeleton Coast" and Day 2 says "Living Namibian Southern Skeleton Coast Desert Tour" (keyword stuffing; should be "Swakopmund" and "Living Desert Tour"); Day 5 sells a pre-breakfast "guided hike" up Groot Spitzkoppe but also says the summit "demands a technical climb", so please clarify what guests actually do; please verify "towers 600m above the surrounding plains" (often quoted as about 700 m) and "largest seal colony in the world" at Cape Cross; typos "Begining" (Day 1 title), "Divulge Adventure" (Adventures), "dolorite" (dolerite), "heavysides" (Heaviside's), Day 4 and the overview's last sentence lack a full stop, mixed "you"/"our"/"us" on Days 4-5; heading "Includes/ Excludes" has a stray space; highlights are category labels ("Wildlife & Marine Adventures", "Desert & Geological Marvels", "Cultural & Historic Sites") plus the trip name, not real highlights; no best months and no Safari Info box; slug has no duration (5-day), unlike the title; price USD 4,200 is close to the 4 day Desert Dash (9655, USD 4,500) but almost double the 5 day Sossusvlei and Swakopmund tour (9672, USD 2,150), so please confirm the Namibia price levels.
- Could not open: none (worked from the 13 Nov 18:11 UTC site copy)
- Next: none, the trip queue is finished (all rows done); the next run will log "Trip queue finished"

## 2026-11-14 08:20 | New post 2
- **A Family Reunion Safari in Kenya That Works for Grandparents, Parents and Toddlers Alike** — https://divulgeadventures.com/kenya-family-reunion-safari/
- Kenya, Safari Themes; group sprint row KE-377 (focus keyword refined to "family reunion safari"). Scheduled to publish 11:00.
- Images: 4 from the owner's Media Library (Amboseli elephants below Kilimanjaro, Lake Naivasha, Lake Nakuru flamingos, Mara wildebeest herds), 2 from Unsplash (featured Amboseli elephant family, plus Maasai Mara elephants in the body). No credits.
- Fees checked November 2026 (KWS fee schedule, Mara reserve tariff, balloon minimum age, eTA rules); the eTA fee itself is left to the Kenya eTA post.
- Could not open: https://wwwnc.cdc.gov/travel/destinations/traveler/none/kenya (permission request timed out).

## 2026-11-14 06:53 | New post 1
- **Tanzania Ground Handler Contracts: What to Settle Before Your First Client Lands** — https://divulgeadventures.com/tanzania-ground-handler/
- Tanzania, Safari Planning Tips; owner idea from TOPIC_IDEAS.md (agent post, added to the bank as TZ-334). Scheduled to publish 10:00.
- Images: 3 from the owner's Media Library (wildebeest herds, Kilimanjaro Lemosho route, impala), 3 from Unsplash (featured wildebeest herd with safari vehicles, plus a safari vehicle among buffalo and the Ngorongoro Crater road in the body). No credits.
- Not stated: exact TALA licence fees and Tanzania park fee figures (post links the Tanzania park fees post instead); new inbound insurance figures checked November 2026.
- Could not open: https://www.tourismupdate.com/article/tanzania-reduces-tourism-licence-fee (no article text loaded).

## 2026-11-13 19:53 | Nothing to do
- Today's work is complete: all 9 group sprint posts for 13 Nov are written and scheduled. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left as todo).
- Could not open: none

## 2026-11-13 19:22 | Nothing to do
- Today's work is complete: all 9 group sprint posts for 13 Nov are written and scheduled. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left as todo).
- Could not open: none

## 2026-11-13 18:41 | Nothing to do
- Today's work is complete: all 9 group sprint posts for 13 Nov are written and scheduled. Refresh paused (no FIX FIRST / LINK FIX / TEXT FIX rows left as todo).
- Could not open: none

## 2026-11-13 18:37 Trip Optimiser
- Done: 4 Days Magical Namibia Safari (7859, "4 day sossusvlei and walvis bay safari", namibia-7859-4-day-sossusvlei-and-walvis-bay-safari.json), 5 Days Namibia Adventure (9672, "5 day sossusvlei and swakopmund tour", namibia-9672-5-day-sossusvlei-and-swakopmund-tour.json)
- Photos: 7859: 5 owner + 1 Unsplash; 9672: 3 owner + 3 Unsplash (no credits added)
- Owner to fix by hand (the importer cannot change these):
  - 4 Days Magical Namibia Safari (7859): Safari Info says "Husea Kutako International Airport" (should be Hosea Kutako, as in the itinerary); includes list says "Pink Salt Lake at" / "Swapkomund" split over two lines (should be "Pink Salt Lake at Swakopmund"); includes list Sandwich Harbour as included, but Day 3 makes it an either/or with the Dolphin and Seal Cruise (and the cruise is not in the includes); includes list does not mention accommodation or meals, while Safari Info says full board; "Sandwich Harbor" (highlights) vs "Sandwich Harbour" (itinerary); stray spaces before commas in "Atlantic Villa Guest House , Swakopmund" and "The Weinberg Hotel , Windhoek"; "Accomodation" typo in Safari Info; no best months on the page; price USD 1,990 is far below the similar 4 day Sossusvlei and Swakopmund tour (9655, USD 4,500), so please confirm both; Day 4 ends with "signifying the end of safari" (redundant).
  - 5 Days Namibia Adventure (9672): no accommodation named for the Day 3 night in Swakopmund; Day 2 does not name the lodge (only "return to the lodge"); "Ghaub" Pass should be "Gaub" Pass; includes say "Activities listed in BOLD" but nothing is bold, and "Meals: As indicated in tour description" but no meals are indicated; excludes say "Pre applications not required for Danish citizens" (looks copied from a supplier's itinerary); typos "Divulge adventures", "Namibia adventure majestic wildlife", "Namibia adventure diverse beauty", "the towns culture", Day 5 sentence missing a full stop; no best months and no Safari Info box (arrival/departure, accommodation class, meals); no sale price, unlike the 4-day trip.
- Could not open: none (worked from the 13 Nov 10:08 UTC site copy)
- Next: 6- Day Namibian Culture and Scenery Tour (6-day-namibian-culture-and-scenery-tour), Namibian Southern Skeleton Coast Tour (namibian-southern-skeleton-coast-tour)
