# UK, Ireland, Australia & NZ topic queue

Used by Market Agent 2 (UK, IE, AU & NZ). Take the first `todo` row from the top each run (SEMRUSH rows numbered 0 come first: real search data, 30 Nov 2026) (lowest priority number first).
When done: set status to `done YYYY-MM-DD https://divulgeadventures.com/<slug>/`. If the overlap
check rejects it, set `skip (overlaps /<slug>/)` and take the next row. The owner may reorder or add rows.
Evidence: GSC = Google Search Console (Aug-Nov 2026), Bing = Bing Webmaster keyword research (3 months).
Will be re-ranked with Semrush volumes in early Dec 2026.

| # | Focus keyword | Type | Evidence / why | Differentiate from | Status |
|---|---|---|---|---|---|
| 0 | christmas safari kenya | Seasonal (GBP) | Owner 7 Dec 2026: UK winter-sun series. Link /winter-sun-safari/ (main guide) and each other. | /kenya-safari-in-december/: festive angle only: Christmas and New Year dates, peak supplements, booking deadlines, festive lodge dinners | todo |
| 0 | february half term safari | Family (GBP) | Owner 7 Dec 2026: UK winter-sun series. Link /winter-sun-safari/ (main guide) and each other. | existing half-term row: February half term only; short Kenya trips, malaria-free options, Diani | todo |
| 0 | winter sun kenya | Beach (GBP) | Owner 7 Dec 2026: UK winter-sun series. Link /winter-sun-safari/ (main guide) and each other. | /diani-beach/, /zanzibar-holidays/: compare Diani, Watamu and Zanzibar for January-February sun, seas and flights from the UK | todo |
| 0 | kenya or tanzania in winter | Comparison (GBP) | Owner 7 Dec 2026: UK winter-sun series. Link /winter-sun-safari/ (main guide) and each other. | /winter-sun-safari/: deeper Mara vs Serengeti calving verdict for Dec-Feb, crowds, prices, first-timers | todo |
| 0 | last minute safari from the uk | Planner (GBP) | Owner 7 Dec 2026: UK winter-sun series. Link /winter-sun-safari/ (main guide) and each other. | booking 4-8 weeks ahead in winter: availability, flight routes, eTA and insurance timing | todo |
| 0 | is kenya hot in january | Answer post | Owner 7 Dec 2026: UK winter-sun series. Link /winter-sun-safari/ (main guide) and each other. | /kenya-safari-in-january/: short answer-style weather by region (Mara, Amboseli, coast, Serengeti), rain risk, packing | todo |
| 0 | safari holidays 2027 | Planner (GBP) | SEMRUSH 30 Nov 2026: UK 1,600/mo, KD 28, fastest-rising safari term (interest up every month this year). Owner allows the year in THIS title only | /kenya-safari-holidays/, /best-time-to-visit-kenya/: a 2027 month-by-month booking planner across all six countries, school holidays, when to book, GBP prices | done 2026-12-01 https://divulgeadventures.com/safari-holidays-2027/ |
| 0 | tanzania safari holidays | Holiday guide (GBP) | SEMRUSH 30 Nov 2026: UK 'tanzania safari' 4,400/mo, KD 29 (as big as Kenya) | /tanzania-safari-guide/, /tanzania-safari-and-zanzibar/: UK holiday framing like /kenya-safari-holidays/: holiday lengths, GBP prices, flights from London | done 2026-12-01 https://divulgeadventures.com/tanzania-safari-holidays/ |
| 0 | zanzibar holidays | Holiday guide (GBP) | SEMRUSH 30 Nov 2026: UK 9,900/mo, KD 23 | /zanzibar-travel-guide/, /tanzania-safari-and-zanzibar/: UK beach-holiday angle: where to stay by area, best months, adding a short safari | done 2026-12-02 https://divulgeadventures.com/zanzibar-holidays/ |
| 0 | botswana safari holidays | Holiday guide (GBP) | SEMRUSH 30 Nov 2026: UK 'botswana safari' 2,900/mo, KD 29 | /botswana-safari-guide/: UK holiday framing, GBP prices, flights via Johannesburg, fly-in vs mobile | skip (overlaps /botswana-safari-guide/: validate.py treats "botswana safari holidays" as the same keyword as "botswana safari") |
| 1 | kenya safari holidays | Holiday guide (GBP) | Bing: 'safari holidays' 944 impr almost all UK; GSC UK pos 34.6 | /kenya-safari-cost/: UK wording, GBP prices, holiday lengths | done 2026-11-25 https://divulgeadventures.com/kenya-safari-holidays/ |
| 2 | masai mara safari packages | Packages | Bing: masai mara 8K; masai mara national reserve 18.2K | /masai-mara-safari-cost/: package types and inclusions from the UK | done 2026-11-26 https://divulgeadventures.com/masai-mara-safari-packages/ |
| 3 | kenya safari from uk | From-country guide | Bing: kenya safari UK 476 impr (more than US) | /kenya-eta/: London flights, FCDO advice, GBP budgets | skip (overlaps /kenya-safari-holidays/) |
| 4 | kenya beach and safari holiday | Combo itinerary | UK favourite format | /diani-beach/: a full safari + Diani/Watamu plan from the UK | done 2026-11-29 https://divulgeadventures.com/kenya-beach-and-safari-holiday/ |
| 5 | kenya safari cost in pounds | Cost guide | Cost intent | /kenya-safari-cost/ (USD): GBP figures and what UK holidaymakers pay for | skip (indexing brake 30 Nov 2026: a reworded cost guide in another currency; /kenya-safari-cost/ and /masai-mara-safari-packages/ already give GBP) |
| 6 | kenya and zanzibar holiday | Combo itinerary | Popular UK combo | /zanzibar-beach-holidays-extension/: Kenya safari + Zanzibar routing | done 2026-11-30 https://divulgeadventures.com/kenya-and-zanzibar-holiday/ |
| 7 | kenya safari for uk half term and summer | Seasonal | UK families plan around school terms | /best-time-to-visit-kenya/: UK half-terms and summer holidays | skip (overlaps /safari-holidays-2027/, which covers UK half terms, Easter and summer by month) |
| 8 | kenya safari from australia | From-country guide | GSC: Australia 591 impr, pos 25.5 | UK guide: Perth/Sydney routes via the Gulf, AUD, Smartraveller | done 2026-12-07 https://divulgeadventures.com/kenya-safari-from-australia/ |
| 9 | kenya safari from ireland | From-country guide | GSC: Ireland 106 impr, pos 20 | UK guide: Dublin routing, EUR prices, Irish travel advice | done 2026-12-07 https://divulgeadventures.com/kenya-safari-from-ireland/ |
| 10 | kenya family safari holiday | Family guide | Family demand | /kenya-family-reunion-safari/: UK family holiday framing, ages, malaria | todo |
| 11 | kenya safari from new zealand | From-country guide | GSC: NZ 61 impr, pos 15 | Australia guide: Auckland routing, NZD, SafeTravel | todo |
| 12 | best kenya safari for first timers | Planning guide | Broad UK holiday intent | /7-day-kenya-safari-itinerary/: decision guide for first-timers | todo |
