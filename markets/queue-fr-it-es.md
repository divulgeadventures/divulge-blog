# France, Italy & Spain topic queue

Used by Market Agent 4 (FR, IT & ES). Take the first `todo` row from the top each run (SEMRUSH rows numbered 0 come first: real search data, 30 Nov 2026) (lowest priority number first).
When done: set status to `done YYYY-MM-DD https://divulgeadventures.com/<slug>/`. If the overlap
check rejects it, set `skip (overlaps /<slug>/)` and take the next row. The owner may reorder or add rows.
Evidence: GSC = Google Search Console (Aug-Nov 2026), Bing = Bing Webmaster keyword research (3 months).
Will be re-ranked with Semrush volumes in early Dec 2026.

| # | Focus keyword | Type | Evidence / why | Differentiate from | Status |
|---|---|---|---|---|---|
| 0 | tanzania safari from france | Guide (EUR) | SEMRUSH 30 Nov 2026: FR 'safari tanzanie' 8,100/mo, 'voyage tanzanie' 3,600, 'safari tanzanie zanzibar' 1,300 | /tanzania-safari-guide/: Paris flights to Kilimanjaro/Zanzibar, EUR prices, French-speaking guides, safari + Zanzibar | done 2026-12-01 https://divulgeadventures.com/tanzania-safari-from-france/ |
| 0 | kenya safari from france | Guide (EUR) | SEMRUSH 30 Nov 2026: FR 'safari kenya' 5,400/mo, 'voyage kenya' 2,900, 'circuit kenya' 1,300 | existing Kenya guides: Paris flights, EUR prices, a classic 'circuit' Kenya route | done 2026-12-02 https://divulgeadventures.com/kenya-safari-from-france/ |
| 0 | malindi travel guide | Beach guide | SEMRUSH 30 Nov 2026: IT 'malindi' 5,400/mo, KD 18 | /safari-and-watamu-beach/, /diani-beach/: Malindi itself for Italian travellers (Italian community, beaches, marine park) plus adding Tsavo | done 2026-12-07 https://divulgeadventures.com/malindi-travel-guide/ |
| 0 | watamu holiday guide | Beach guide | SEMRUSH 30 Nov 2026: IT 'watamu' 8,100/mo | /safari-and-watamu-beach/: Watamu itself (where to stay, Mida Creek, marine park, best months) rather than the safari combo || done 2026-12-07 https://divulgeadventures.com/watamu-holiday-guide/ |
| 0 | tanzania safari from spain | Guide (EUR) | SEMRUSH 30 Nov 2026: ES 'safari tanzania' 1,600, 'viaje a tanzania' 1,600, 'safari en tanzania' 1,000; KD 15-18 | /tanzania-safari-guide/: Madrid/Barcelona flights, EUR prices, Spanish-speaking guides, Zanzibar add-on | done 2026-12-08 https://divulgeadventures.com/tanzania-safari-from-spain/ |
| 0 | namibia safari from france | Guide (EUR) | SEMRUSH 30 Nov 2026: FR 'safari namibie' 1,900/mo | /ultimate-namibia-safari-guide/: French travellers, flights, EUR prices, guided vs self-drive | todo |
| 1 | kenya safari from spain | From-country guide | GSC: Spain 117 impr at pos 8.8 (page 1) | /kenya-eta/: Madrid/Barcelona routes, EUR, Spanish travel advice | done 2026-11-25 https://divulgeadventures.com/kenya-safari-from-spain/ |
| 2 | safari and watamu beach | Combo itinerary | Watamu/Malindi popular with Italians | /diani-beach/: Watamu/Malindi focus with a Tsavo or Mara safari | done 2026-11-29 https://divulgeadventures.com/safari-and-watamu-beach/ |
| 3 | kenya safari from italy | From-country guide | GSC: Italy 138 impr, pos 16.9 | Spain guide: Rome/Milan routes, Italian beach links | done 2026-11-30 https://divulgeadventures.com/kenya-safari-from-italy/ |
| 4 | kenya safari from france | From-country guide | GSC: France 131 impr, pos 13.8 | Spain guide: Paris routes, French travel advice | skip (overlaps /kenya-safari-from-france/) |
| 5 | kenya tanzania and zanzibar itinerary | Combo itinerary | Popular with all three markets | /kenya-and-tanzania-safari/: adds Zanzibar, 12-14 days | skip (overlaps /kenya-and-tanzania-safari/ and /kenya-and-zanzibar-holiday/) |
| 6 | honeymoon safari and beach kenya | Honeymoon | Strong FR/IT/ES honeymoon demand | /kenya-honeymoon-safari/: safari + beach split, coastal lodges | skip (overlaps /kenya-honeymoon-safari/, refreshed 7 Dec with a bush-and-beach route) |
| 7 | kenya safari prices in euros | Cost guide (EUR) | Cost intent | /kenya-safari-cost/: EUR figures | skip (overlaps /kenya-safari-cost/; same cost guide in another currency, indexing brake) |
| 8 | safari and diani beach | Combo itinerary | Beach combo intent | Watamu post: Diani + Tsavo/Mara option | skip (overlaps /kenya-beach-and-safari-holiday/ and the diani-beach REFRESH_QUEUE row) |
| 9 | tsavo and mombasa safari | Coast safari | Short safaris from the coast | None: day trips and 2-3 day safaris from Mombasa beach hotels | skip (overlaps /safari-from-mombasa/) |
| 10 | kenya safari in august from europe | Seasonal | Main European holiday month | /great-migration-month-by-month/: August crowds, booking ahead | skip (overlaps the owner idea 'Kenya safari in August' in TOPIC_IDEAS.md) |
| 11 | kenya safari for couples | Format guide | Couple trips | honeymoon post: non-honeymoon couples, anniversaries | skip (overlaps the kenya-honeymoon-safari refresh, which targets 'kenya safari for couples') |
| 12 | best time for safari and beach in kenya | Seasonal | Combo timing | /best-time-to-visit-kenya/: coast weather + safari together | skip (overlaps /kenya-beach-and-safari-holiday/ and /best-time-to-visit-kenya/) |
| 13 | tanzania safari from italy | Guide (EUR) | TOPIC_BANK TZ-142; IT 'safari tanzania' demand; Neos flies Milan to Zanzibar and (summer 2026) Kilimanjaro | /tanzania-safari-from-france/, /tanzania-safari-from-spain/: Milan flights, Italian holidays, different Divulge trips | done 2026-12-08 https://divulgeadventures.com/tanzania-safari-from-italy/ |
| 14 | lamu island guide | Coast guide | TOPIC_BANK KE-354; Kenya coast interest from Italy and France, no Lamu page on the site | /malindi-travel-guide/, /watamu-holiday-guide/: Lamu Old Town (UNESCO), dhows, how to get there, safety advice | done 2026-12-13 https://divulgeadventures.com/lamu-island-guide/ |
| 15 | mombasa travel guide | City and coast guide | Mombasa is the Kenya coast's main airport and city; no Mombasa city page | /safari-from-mombasa/: Old Town, Fort Jesus, nearby beaches, not safaris | done 2026-12-13 https://divulgeadventures.com/mombasa-old-town/ |
| 16 | mafia island | Island guide | TOPIC_BANK TZ-211; whale sharks and diving, popular with French and Italian divers | /zanzibar-holidays/: Mafia only, whale shark months, getting there from Dar es Salaam | done 2026-12-15 https://divulgeadventures.com/mafia-island/ |
| 17 | pemba island | Island guide | TOPIC_BANK TZ-218; quiet alternative to Zanzibar | /zanzibar-holidays/: Pemba only, diving, getting there from Zanzibar | todo |
| 18 | kilimanjaro climb from france | Climb guide (EUR) | FR 'kilimandjaro' demand; Paris-Kilimanjaro nonstop | /kilimanjaro-routes/, /tanzania-safari-from-france/: the climb only, Paris flight timing, EUR prices, training from France | todo |
