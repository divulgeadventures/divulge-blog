# Trip Optimiser queue

Work top to bottom: the scheduled task takes the first 2 rows with status `todo` each run (see TRIP_GUIDE.md).
Status values: `todo`, `done YYYY-MM-DD`, `skip (<reason>)`. When you finish a trip, fill in its ID, status, keyword and file.

> **CTR SEO titles (owner, 28 Dec 2026):** the weekly Search Console click task may change a trip's Rank Math SEO title and description through a small `trips/seo-*-ctr-*.json` file. If you later edit that trip's main file, use the newest values from that small file for `rank_math_title` and `rank_math_desc`, not the older ones, and keep the focus keyword unchanged.
The first 10 Kenya rows are in the owner's priority order. Rwanda trips were optimised earlier and are not in this list.
`4-day-wildebeest-migration-safari`: confirmed as a Tanzania trip on 2026-10-23 (destination term 31, breadcrumb "Trips > Tanzania", Serengeti itinerary) and moved to the top of the Tanzania block.

**Budget trips (owner, 30 Nov 2026):** the 6 budget trips (rows C1-C6) stay budget trips: keep their titles, budget lodges, "Budget Safaris" category and single price. Do not give them price tiers.

## Rank Math 90+ pass: Kenya and Tanzania (owner, 7 Dec 2026)

Every trip below scored under 90 in Rank Math on 7 Dec 2026 (most 45-67). Work these rows top to bottom BEFORE anything else in this file, following "Rank Math 90+ pass" in TRIP_GUIDE.md. Day trips and short excursions are excluded (owner). Budget trips keep their WordPress title, budget lodges and single price; only the SEO fields and overview change.

**Long safaris first (owner, 22 Dec 2026):** the site gets traffic but few leads, so the ten long Kenya and Tanzania safaris below (R69, R52, R74, R72, R63, R53, R56, R57, R76, R70) were moved to the top. Do them in this order. On each one, besides the normal checks:
- Remove contradictions: one best-season answer everywhere (overview, FAQ, facts), the price in the text equal to the price box, and no "price is on request".
- Say who the trip suits, what changes between Mid-range, Luxury and Premium Luxury, and that the "From" price assumes 6 guests in low season.
- Add one FAQ on entry rules for each country visited (link our Kenya eTA and Tanzania visa posts) and one on deposit and payment: 30% to 40% deposit, balance 2 to 4 weeks before the safari, full rules at https://divulgeadventures.com/terms-and-conditions/.
- Put the WhatsApp and free quote links in the first third of the overview as well as in the price box.
- R69 known errors: it gives January to June as the best season while the river crossings are July to October; the overview says the price is on request although the page shows from USD 3,895; day 11 names Jacaranda Hotel but the page may link to another hotel (check, and ask the owner if unclear).
- Search Console check, 22 Dec 2026: the impressions of R63 and R53 (about 80 each) came almost only from the search "divulge adventures" in Kenya, not from safari searches. Neither ranks for its own search yet, so choose the keyword from what travellers search, not from those impressions.
- R63 (owner, 22 Dec 2026, changed 23 Dec 2026): the owner now marks 8080 as Mid-range: it leads with Mid-range from USD 1,620 and its named lodges are the Mid-range lodges (fixes/2026-12-23-01). 9527 now leads with Luxury from USD 7,980, and its Serena and Melia properties are the Luxury lodges.

| # | Destination | Trip slug | ID | Status | Focus keyword | File |
|---|---|---|---|---|---|---|
| R1 | Kenya | 4-day-masai-mara-conservancy-walking-safari | 13756 | done 2026-12-07 | masai mara conservancy walking safari | kenya-13756-4-day-masai-mara-conservancy-walking-safari.json |
| R2 | Kenya | 4-day-laikipia-walking-safari | 13754 | done 2026-12-07 | 4 day laikipia walking safari | kenya-13754-4-day-laikipia-walking-safari.json |
| R3 | Kenya | 7-day-tsavo-watamu-bush-and-beach-safari | 13746 | done 2026-12-07 | tsavo watamu bush and beach safari | kenya-13746-tsavo-watamu-bush-and-beach-safari.json |
| R4 | Kenya | 3-day-tsavo-east-safari-from-mombasa-diani-watamu | 13744 | done 2026-12-07 | 3 day tsavo east safari | kenya-13744-3-day-tsavo-east-safari.json |
| R5 | Kenya | 5-day-lamu-island-holiday | 13742 | done 2026-12-07 | 5 day lamu island holiday | kenya-13742-5-day-lamu-island-holiday.json |
| R6 | Kenya | 7-day-kenya-tanzania-safari-amboseli-ngorongoro | 13700 | done 2026-12-07 | 7 day kenya tanzania safari | kenya-13700-7-day-amboseli-and-ngorongoro-safari.json |
| R7 | Kenya | 10-day-kenya-tanzania-safari-masai-mara-serengeti | 13698 | done 2026-12-07 | 10 day masai mara serengeti safari | kenya-13698-10-day-masai-mara-serengeti-safari.json |
| R8 | Kenya | 7-day-kenya-honeymoon-safari-masai-mara-diani | 13684 | done 2026-12-07 | 7 day kenya honeymoon safari | kenya-13684-7-day-kenya-honeymoon-safari.json |
| R9 | Kenya | 5-day-budget-tanzania-camping-safari | 13678 | done 2026-12-07 | budget tanzania camping safari | tanzania-13678-5-day-budget-tanzania-camping-safari.json |
| R10 | Kenya | 4-day-budget-kenya-safari-masai-mara-lake-nakuru | 13674 | done 2026-12-07 | 4 day budget kenya safari | kenya-13674-4-day-budget-kenya-safari.json |
| R11 | Kenya | 9-day-tanzania-celebration-safari | 13083 | done 2026-12-08 | 9 day celebration safari | tanzania-13083-9-day-celebration-safari.json |
| R12 | Kenya | 8-day-tanzania-student-study-tour | 13081 | done 2026-12-08 | tanzania student study tour | tanzania-13081-tanzania-student-study-tour.json |
| R13 | Tanzania | 8-day-tanzania-incentive-safari | 13079 | done 2026-12-08 | 8 day incentive safari | tanzania-13079-8-day-incentive-safari.json |
| R14 | Tanzania | 7-day-tanzania-golf-safari | 13094 | done 2026-12-08 | 7 day golf safari | tanzania-13094-7-day-golf-safari.json |
| R15 | Kenya | 8-day-kenya-golf-safari | 13092 | done 2026-12-13 | 8 day golf safari | kenya-13092-8-day-golf-safari.json |
| R16 | Kenya | 7-day-kenya-incentive-safari | 13059 | done 2026-12-13 | 7 day incentive safari | kenya-13059-7-day-incentive-safari.json |
| R17 | Kenya | 7-day-kenya-camera-club-safari | 13057 | done 2026-12-13 | 7 day camera club safari | kenya-13057-7-day-camera-club-safari.json |
| R18 | Kenya | 6-day-kenya-family-safari | 13055 | done 2026-12-13 | 6 day family safari | kenya-13055-6-day-family-safari.json |
| R19 | Kenya | 10-day-kenya-student-study-tour | 13053 | done 2026-12-13 | 10 day student study tour | kenya-13053-10-day-student-study-tour.json |
| R20 | Kenya | 9-day-kenya-fly-in-safari | 12074 | done 2026-12-14 | 9 day kenya fly-in safari | kenya-12074-9-day-kenya-fly-in-safari.json |
| R21 | Kenya | 7-day-luxury-kenya-fly-in-safari | 12072 | done 2026-12-14 | 7 day luxury kenya fly-in safari | kenya-12072-7-day-luxury-kenya-fly-in-safari.json |
| R22 | Kenya | 6-day-samburu-mara-fly-in-safari | 12069 | done 2026-12-14 | 6 day samburu mara fly-in safari | kenya-12069-6-day-samburu-mara-fly-in-safari.json |
| R23 | Kenya | 6-day-mara-amboseli-fly-in-safari | 12067 | done 2026-12-14 | 6 day mara amboseli fly-in safari | kenya-12067-6-day-mara-amboseli-fly-in-safari.json |
| R24 | Kenya | 5-day-fly-in-safari-from-diani | 12065 | done 2026-12-14 | 5 day fly-in safari from diani | kenya-12065-5-day-fly-in-safari-from-diani.json |
| R25 | Kenya | 4-day-masai-mara-flight-safari | 12063 | done 2026-12-14 | 4 day masai mara flight safari | kenya-12063-4-day-masai-mara-flight-safari.json |
| R26 | Kenya | 3-day-samburu-fly-in-safari | 12061 | done 2026-12-15 | 3 day samburu fly-in safari | kenya-12061-3-day-samburu-fly-in-safari.json |
| R27 | Kenya | 3-day-masai-mara-safari-from-mombasa | 12059 | done 2026-12-15 | 3 day masai mara safari from mombasa | kenya-12059-3-day-masai-mara-safari-from-mombasa.json |
| R28 | Kenya | 3-day-masai-mara-fly-in-safari | 12057 | done 2026-12-15 | 3 day masai mara fly-in safari | kenya-12057-3-day-masai-mara-fly-in-safari.json |
| R29 | Kenya | 3-day-lewa-fly-in-safari | 12055 | done 2026-12-15 | 3 day lewa fly-in safari | kenya-12055-3-day-lewa-fly-in-safari.json |
| R30 | Kenya | 3-day-amboseli-fly-in-safari | 12053 | done 2026-12-15 | 3 day amboseli fly-in safari | kenya-12053-3-day-amboseli-fly-in-safari.json |
| R31 | Kenya | kenya-and-tanzania-birding-safari | 11898 | done 2026-12-15 | Kenya and Tanzania birding safari | birding-kenya-kenya-and-tanzania-birding-safari.json |
| R32 | Kenya | 9-day-lake-magadi-birding-safari | 11896 | done 2026-12-16 | Lake Magadi birding safari | birding-kenya-9-day-lake-magadi-birding-safari.json |
| R33 | Kenya | 5-day-masai-mara-birding-safari | 11893 | done 2026-12-16 | Masai Mara birding safari | birding-kenya-5-day-masai-mara-birding-safari.json |
| R34 | Kenya | 19-day-kenya-turaco-birding-safari | 11891 | done 2026-12-16 | Kenya turaco birding safari | birding-kenya-19-day-kenya-turaco-birding-safari.json |
| R35 | Kenya | 19-day-kenya-highlands-birding-safari | 11889 | done 2026-12-16 | Kenya highlands birding safari | birding-kenya-19-day-kenya-highlands-birding-safari.json |
| R36 | Kenya | 17-day-samburu-birding-safari | 11887 | done 2026-12-20 | 17 day Samburu birding safari | birding-kenya-17-day-samburu-birding-safari.json |
| R37 | Kenya | 17-day-kenya-birding-expedition | 11885 | done 2026-12-20 | 17 day Kenya birding expedition | birding-kenya-17-day-kenya-birding-expedition.json |
| R38 | Kenya | 16-day-kenya-migrant-birding-safari | 11883 | done 2026-12-20 | Kenya migrant birding safari | birding-kenya-16-day-kenya-migrant-birding-safari.json |
| R39 | Kenya | 14-day-southern-kenya-birding-safari | 11881 | done 2026-12-20 | southern Kenya birding safari | birding-kenya-14-day-southern-kenya-birding-safari.json |
| R40 | Kenya | 14-day-kenya-birding-tour | 11878 | done 2026-12-21 | 14 day Kenya birding tour | birding-kenya-14-day-kenya-birding-tour.json |
| R41 | Kenya | kenya-birding-and-wildlife-safari | 11861 | done 2026-12-21 | Kenya birding and wildlife safari | birding-kenya-kenya-birding-and-wildlife-safari.json |
| R42 | Kenya | 9-day-rift-valley-birding-safari | 11859 | done 2026-12-21 | 9 day rift valley birding safari | birding-kenya-9-day-rift-valley-birding-safari.json |
| R43 | Kenya | 9-day-kenya-coast-birding-safari | 11854 | done 2026-12-21 | 9 day kenya coast birding safari | birding-kenya-9-day-kenya-coast-birding-safari.json |
| R44 | Tanzania | 8-day-calving-season-photo-safari | 11846 | done 2026-12-21 | 8 day calving season photo safari | photo-tanzania-8-day-calving-season-photo-safari.json |
| R45 | Kenya | great-migration-photography-safari | 11835 | done 2026-12-21 | great migration photography safari | photo-kenya-great-migration-photography-safari.json |
| R46 | Kenya | 7-day-kenya-wildlife-photography-safari | 11827 | done 2026-12-22 | kenya wildlife photography safari | photo-kenya-7-day-kenya-wildlife-photography-safari.json |
| R47 | Kenya | 5-day-kenya-bird-photography-safari | 11820 | done 2026-12-22 | kenya bird photography safari | photo-kenya-5-day-kenya-bird-photography-safari.json |
| R48 | Kenya | 4-day-amboseli-photography-safari | 11813 | done 2026-12-22 | 4 day amboseli photography safari | photo-kenya-4-day-amboseli-photography-safari.json |
| R49 | Kenya | 3-day-masai-mara-photography-safari | 11806 | done 2026-12-22 | masai mara photography safari | photo-kenya-3-day-masai-mara-photography-safari.json |
| R50 | Kenya | 8-day-great-migration-northern-tanzania | 9539 | done 2026-12-22 | great migration northern tanzania | tanzania-9539-8-day-northern-tanzania-great-migration-safari.json |
| R51 | Kenya | tanzania-luxury-safari | 9538 | done 2026-12-22 | luxury safari in tanzania | tanzania-9538-8-day-serengeti-ngorongoro-and-lake-eyasi-safari.json |
| R69 | Kenya | 12-days-magical-kenya-tanzania-safari | 7380 | done 2026-12-23 | 12 day kenya tanzania safari | kenya-7380-12-day-kenya-and-tanzania-safari.json |
| R52 | Kenya | 8-day-midrange-tanzania-safari | 9532 | done 2026-12-23 | 8 day midrange tanzania safari | tanzania-9532-8-day-midrange-tanzania-safari.json |
| R74 | Kenya | 8-days-tanzania-zanzibar-classic-safari-beach | 6840 | done 2026-12-23 | 8 day tanzania zanzibar safari | tanzania-6840-8-day-serengeti-and-zanzibar-safari.json |
| R72 | Kenya | amboseli-nakuru-masai-mara-safari | 7356 | done 2026-12-23 | amboseli nakuru masai mara safari | kenya-7356-10-day-amboseli-nakuru-and-masai-mara-safari.json |
| R63 | Kenya | 7-day-luxury-mara-river-crossing-safari | 8080 | done 2026-12-23 | mara river crossing safari | kenya-8080-7-day-masai-mara-river-crossing-safari.json |
| R53 | Kenya | tanzania-safari-zanzibar-beach-safari | 9527 | done 2026-12-23 | tanzania safari zanzibar beach | tanzania-9527-10-day-tanzania-safari-and-zanzibar-beach.json |
| R56 | Kenya | tanzania-safari-zanzibar-beach-holiday | 9504 | done 2026-12-24 | tanzania safari zanzibar beach holiday | tanzania-9504-11-day-tanzania-safari-and-zanzibar-beach-holiday.json |
| R57 | Kenya | tanzania-honeymoon-itinerary | 9499 | done 2026-12-24 | a tanzania honeymoon itinerary | tanzania-9499-9-day-tanzania-safari-and-zanzibar-honeymoon.json |
| R76 | Kenya | 7-days-masai-mara-kenya-safari | 2762 | done 2026-12-24 | 7 days masai mara kenya safari | kenya-2762-7-day-amboseli-nakuru-and-masai-mara-safari.json |
| R70 | Kenya | 9-day-hells-gate-to-masai-mara-safari | 7371 | done 2026-12-24 | hells gate to masai mara safari | kenya-7371-9-day-hells-gate-to-masai-mara-safari.json |
| R54 | Kenya | 4-day-wildebeest-migration-safari | 9518 | done 2026-12-24 | 4 day wildebeest migration safari | tanzania-9518-4-day-serengeti-wildebeest-migration-safari.json |
| R55 | Kenya | tanzania-and-zanzibar-safari | 9511 | done 2026-12-24 | tanzania and zanzibar safari | tanzania-9511-8-day-family-tanzania-and-zanzibar-safari.json |
| R58 | Kenya | 5-days-northern-tanzania-safari | 9493 | done 2026-12-25 | 5 days northern tanzania safari | tanzania-9493-5-day-lake-manyara-ngorongoro-and-serengeti-safari.json |
| R59 | Kenya | northern-tanzania-safari | 9482 | done 2026-12-25 | a northern tanzania safari | tanzania-9482-6-day-tarangire-serengeti-and-ngorongoro-safari.json |
| R60 | Kenya | tarangire-ngorongoro-serengeti-safari | 9481 | done 2026-12-25 | tarangire ngorongoro serengeti safari | tanzania-9481-8-day-tarangire-ngorongoro-and-serengeti-safari.json |
| R61 | Kenya | 11-day-kenya-special-five-and-big-five | 8130 | done 2026-12-25 | kenya special five and big five | kenya-8130-11-day-kenya-special-five-and-big-five-safari.json |
| R62 | Kenya | 5-day-black-leopard-rhino-photo-safari | 8112 | done 2026-12-25 | black leopard rhino photo safari | kenya-8112-5-day-black-leopard-and-rhino-photography-safari.json |
| R64 | Kenya | 8-day-tanzania-safari-premium-parks | 8068 | done 2026-12-25 | tanzania safari premium parks | tanzania-8068-8-day-tarangire-manyara-serengeti-and-ngorongoro-safari.json |
| R65 | Kenya | 5-day-best-of-kenya-birding-safari | 7883 | done 2026-12-25 | 5 day kenya birding safari | kenya-7883-5-day-kenya-birding-safari.json |
| R66 | Kenya | 7-day-ol-pejeta-meru-and-samburu-safari | 7473 | done 2026-12-25 | ol pejeta meru and samburu safari | kenya-7473-7-day-ol-pejeta-meru-and-samburu-safari.json |
| R67 | Kenya | 7-day-best-of-solio-game-reserve-naivasha-and-masai-mara-triangle | 7467 | done 2026-12-25 | solio naivasha and masai mara | kenya-7467-7-day-solio-naivasha-and-masai-mara-safari.json |
| R68 | Kenya | sopa-lodges-circuit-amboseli-to-mara | 7460 | done 2026-12-25 | amboseli to mara sopa lodges | kenya-7460-7-day-kenya-sopa-lodges-safari.json |
| R71 | Kenya | best-of-amboseli-masai-mara-safari | 7364 | done 2026-12-25 | amboseli masai mara safari | kenya-7364-6-day-amboseli-and-masai-mara-safari.json |
| R73 | Kenya | full-day-corporate-team-building-at-burudani-adventure-park | 6861 | done 2026-12-25 | burudani corporate team building | kenya-6861-full-day-corporate-team-building-at-burudani-adventure-park.json |
| R75 | Kenya | 4-day-naivasha-nakuru-masai-mara-safari | 6824 | done 2026-12-26 | naivasha nakuru masai mara safari | kenya-6824-4-day-naivasha-nakuru-and-masai-mara-safari.json |
| R77 | Tanzania | 8-day-kilimanjaro-marangu-route | 12545 | done 2026-12-26 | 8 day kilimanjaro marangu route | climb-tanzania-kilimanjaro-marangu-route-acclimatisation-day.json |
| R78 | Kenya | mount-kenya-north-face-climb-via-kamweti | 12529 | done 2026-12-26 | mount kenya north face climb | climb-kenya-10-days-mt-kenya-north-face-climb-kamweti-route.json |
| R79 | Kenya | 10-days-mount-kenya-trek-and-safari | 12527 | done 2026-12-26 | mount kenya trek and safari | climb-kenya-10-days-mount-kenya-trek-samburu-ol-pejeta-masai-mara.json |
| R80 | Kenya | 7-days-mt-kenya-north-face-climb-batian | 12535 | done 2026-12-26 | mt kenya batian climb | climb-kenya-7-days-mt-kenya-north-face-climb-batian.json |
| R81 | Kenya | 8-days-nelion-and-batian-climb-mount-kenya | 12539 | done 2026-12-26 | nelion and batian climb | climb-kenya-8-days-nelion-and-batian-climb-mount-kenya.json |
| R82 | Kenya | 8-days-mount-kenya-climb-and-safari | 12537 | done 2026-12-26 | mount kenya climb and safari | climb-kenya-8-days-mount-kenya-climb-and-safari.json |
| R83 | Kenya | 7-days-mt-kenya-lakes-trek-naro-moru-rutundu | 12533 | done 2026-12-26 | naro moru to rutundu trek | climb-kenya-7-days-mt-kenya-lakes-trek-naro-moru-rutundu.json |
| R84 | Kenya | 5-days-mt-kenya-burguret-chogoria-traverse | 12531 | done 2026-12-26 | mt kenya burguret chogoria traverse | climb-kenya-5-days-mt-kenya-burguret-chogoria-traverse.json |
| R85 | Kenya | 8-day-kilimanjaro-machame-route | 12543 | done 2026-12-26 | 8 day kilimanjaro machame route | climb-tanzania-kilimanjaro-machame-route-6-day-climb.json |
| R86 | Kenya | 9-day-kilimanjaro-lemosho-route | 12549 | done 2026-12-26 | 9 day kilimanjaro lemosho route | climb-tanzania-kilimanjaro-lemosho-route-7-day-climb.json |
| R87 | Kenya | 9-day-kilimanjaro-machame-route | 12553 | done 2026-12-26 | 9 day kilimanjaro machame route | climb-tanzania-kilimanjaro-machame-route-7-day-climb.json |
| R88 | Kenya | 10-day-kilimanjaro-lemosho-route | 12551 | done 2026-12-27 | 10 day kilimanjaro lemosho route | climb-tanzania-kilimanjaro-lemosho-route-8-day-climb.json |
| R89 | Kenya | 9-day-kilimanjaro-rongai-route | 12555 | done 2026-12-27 | 9 day kilimanjaro rongai route | climb-tanzania-kilimanjaro-rongai-route-7-day-climb.json |
| R90 | Kenya | 5-days-mt-kenya-sirimon-to-chogoria-traverse | 6806 | done 2026-12-27 | sirimon to chogoria traverse | kenya-6806-5-day-mount-kenya-sirimon-chogoria-traverse.json |
| R91 | Kenya | 4-days-mt-kenya-sirimon-chogoria-route | 6804 | done 2026-12-27 | mt kenya sirimon chogoria route | kenya-6804-4-day-mount-kenya-sirimon-chogoria-trek.json |
| R92 | Kenya | 5-day-mount-kenya-lakes-trek | 2957 | done 2026-12-27 | 5 day mount kenya lakes trek | kenya-2957-5-day-mount-kenya-lakes-trek.json |

## Search Console fixes (GSC weekly review, 7 Dec 2026)

Trip pages with impressions but no clicks in Google Search Console (28 days to 4 Dec 2026). Take these before the Rank Math rows below. Focus on the title, meta description, overview first sentence and an H2 for the search shown in the note, then the usual TRIP_GUIDE.md checks.

| # | Destination | Trip slug | ID | Status | Focus keyword | File |
|---|---|---|---|---|---|---|
| G1 | Uganda | gorilla-and-chimpanzee-trekking-safari | 8738 | done 2026-12-07 | gorilla and chimpanzee trekking safari | uganda-8738-9-day-gorilla-and-chimpanzee-trekking-safari.json |
| G2 | Rwanda | mount-bisoke-hike | 11533 | done 2026-12-07 | the mount bisoke hike | rwanda-11533-1-day-mount-bisoke-hike-crater-lake.json |
| G3 | Rwanda | mount-bisoke-hike | 11533 | done 2026-12-28 | the mount bisoke hike | rwanda-11533-1-day-mount-bisoke-hike-crater-lake.json |

- G1 note: GSC 2026-12-07: 65 impr, pos 8.4, 0 clicks (CTR 0%); fix: page 1 but no clicks, so rewrite the title and meta (days, gorillas + chimps in one trip, price from), and check the overview names Bwindi and Kibale in the first sentence.
- G2 note: GSC 2026-12-07: 52 impr, pos 11.6, 0 clicks; "mount bisoke" 43 impr pos 12.2; fix: use "Mount Bisoke hike" in the title, first sentence and an H2; add hike time, distance, difficulty, permit fee (checked date) and the crater lake; a FAQ. It is a day trip: SEO fields and overview only.
- G3 note: GSC 2026-12-28: 62 impr, pos 10.6, still 0 clicks 3 weeks after G2; top queries: "mount bisoke" 53 impr pos 11.0; the Spanish page /es/trip/mount-bisoke-hike/ gets 69 impr pos 9.6 (1 click) and French 27 pos 7.2. Fix: page 2 for the head term: start the SEO title with "Mount Bisoke" (e.g. "Mount Bisoke Hike: Crater Lake Day Trip from Musanze"), meta with hike time, difficulty and price-from; first overview sentence and an H2 "Mount Bisoke hike"; check permit fee is dated. Kenya and Tanzania trips with low CTR were all optimised in the last 14 days (R45, R47, R53, R54, R63, R67, R76, R78, R81, R83) or by the owner today (8080, 9527), so none were added.
- Already `todo` in the Rank Math rows, so not added again: great-migration-photography-safari (R45: 67 impr, pos 17.3, 0 clicks), 7-day-kenya-wildlife-photography-safari (R46: 169 impr, pos 25.7, 0 clicks; "kenya safari for photographers" 55 impr pos 18.8), tanzania-safari-zanzibar-beach-safari (R53: 67 impr, pos 8.1, 0 clicks), 7-day-luxury-mara-river-crossing-safari (R63: 69 impr, pos 8.2, 0 clicks), 10-day-kilimanjaro-lemosho-route (R88: 31 impr, pos 13.6; "10 day lemosho route" 20 impr pos 15.7). Consider moving these up.

## Original queue

| # | Destination | Trip slug (https://divulgeadventures.com/trip/<slug>/) | ID | Status | Focus keyword | File |
|---|---|---|---|---|---|---|
| C1 | Kenya | 4-day-budget-kenya-safari-masai-mara-lake-nakuru | 13674 | skip (owner keeps it as a budget trip, 30 Nov 2026) |  |  |
| C2 | Tanzania | 5-day-budget-tanzania-camping-safari | 13678 | skip (owner keeps it as a budget trip, 30 Nov 2026) |  |  |
| C3 | Uganda | 3-day-budget-uganda-safari-murchison-falls | 13680 | skip (owner keeps it as a budget trip, 30 Nov 2026) |  |  |
| C4 | Rwanda | budget-rwanda-safari | 11562 | skip (owner keeps it as a budget trip, 30 Nov 2026) |  |  |
| C5 | Namibia | 5-day-budget-namibia-camping-safari | 13676 | skip (owner keeps it as a budget trip, 30 Nov 2026) |  |  |
| C6 | Botswana | 7-day-botswana-family-camping-safari | 13063 | skip (owner keeps it as a budget trip, 30 Nov 2026) |  |  |
| 1 | Kenya | 7-day-luxury-mara-river-crossing-safari | 8080 | done 2026-10-14 | 7 day masai mara river crossing safari | kenya-8080-7-day-masai-mara-river-crossing-safari.json |
| 2 | Kenya | best-of-amboseli-masai-mara-safari | 7364 | done 2026-10-14 | 6 day amboseli and masai mara safari | kenya-7364-6-day-amboseli-and-masai-mara-safari.json |
| 3 | Kenya | sopa-lodges-circuit-amboseli-to-mara | 7460 | done 2026-10-16 | 7 day kenya sopa lodges safari | kenya-7460-7-day-kenya-sopa-lodges-safari.json |
| 4 | Kenya | 9-day-hells-gate-to-masai-mara-safari | 7371 | done 2026-10-16 | 9 day hells gate to masai mara safari | kenya-7371-9-day-hells-gate-to-masai-mara-safari.json |
| 5 | Kenya | amboseli-nakuru-masai-mara-safari | 7356 | done 2026-10-17 | 10 day amboseli nakuru and masai mara safari | kenya-7356-10-day-amboseli-nakuru-and-masai-mara-safari.json |
| 6 | Kenya | 4-day-naivasha-nakuru-masai-mara-safari | 6824 | done 2026-10-17 | 4 day naivasha nakuru and masai mara safari | kenya-6824-4-day-naivasha-nakuru-and-masai-mara-safari.json |
| 7 | Kenya | 7-day-best-of-solio-game-reserve-naivasha-and-masai-mara-triangle | 7467 | done 2026-10-18 | 7 day solio naivasha and masai mara safari | kenya-7467-7-day-solio-naivasha-and-masai-mara-safari.json |
| 8 | Kenya | 12-days-magical-kenya-tanzania-safari | 7380 | done 2026-10-18 | 12 day kenya and tanzania safari | kenya-7380-12-day-kenya-and-tanzania-safari.json |
| 9 | Kenya | nairobi-national-park-half-day-safari | 10970 | done 2026-10-19 | nairobi national park half day safari | kenya-10970-nairobi-national-park-half-day-safari.json |
| 10 | Kenya | 7-day-ol-pejeta-meru-and-samburu-safari | 7473 | done 2026-10-19 | 7 day ol pejeta meru and samburu safari | kenya-7473-7-day-ol-pejeta-meru-and-samburu-safari.json |
| 11 | Kenya | 7-days-masai-mara-kenya-safari | 2762 | done 2026-10-20 | 7 day amboseli nakuru and masai mara safari | kenya-2762-7-day-amboseli-nakuru-and-masai-mara-safari.json |
| 12 | Kenya | 11-day-kenya-special-five-and-big-five | 8130 | done 2026-10-20 | 11 day kenya special five and big five safari | kenya-8130-11-day-kenya-special-five-and-big-five-safari.json |
| 13 | Kenya | 5-day-black-leopard-rhino-photo-safari | 8112 | done 2026-10-21 | 5 day black leopard and rhino photography safari | kenya-8112-5-day-black-leopard-and-rhino-photography-safari.json |
| 14 | Kenya | 5-day-best-of-kenya-birding-safari | 7883 | done 2026-10-21 | 5 day kenya birding safari | kenya-7883-5-day-kenya-birding-safari.json |
| 15 | Kenya | 2-days-tsavo-west-national-park-from-diani | 7739 | done 2026-10-23 | 2 day tsavo west safari from diani | kenya-7739-2-day-tsavo-west-safari-from-diani.json |
| 17 | Kenya | mout-kemya | 2957 | done 2026-10-23 | 5 day mount kenya lakes trek | kenya-2957-5-day-mount-kenya-lakes-trek.json |
| 18 | Kenya | 4-days-mt-kenya-sirimon-chogoria-route | 6804 | done 2026-10-26 | 4 day mount kenya sirimon chogoria trek | kenya-6804-4-day-mount-kenya-sirimon-chogoria-trek.json |
| 19 | Kenya | 5-days-mt-kenya-sirimon-to-chogoria-traverse | 6806 | done 2026-10-26 | 5 day mount kenya sirimon chogoria traverse | kenya-6806-5-day-mount-kenya-sirimon-chogoria-traverse.json |
| 20 | Kenya | full-day-corporate-team-building-at-burudani-adventure-park | 6861 | done 2026-10-27 | full day corporate team building at burudani adventure park | kenya-6861-full-day-corporate-team-building-at-burudani-adventure-park.json |
| 16 | Tanzania | 4-day-wildebeest-migration-safari | 9518 | done 2026-10-27 | 4 day serengeti wildebeest migration safari | tanzania-9518-4-day-serengeti-wildebeest-migration-safari.json |
| 21 | Tanzania | 8-day-great-migration-northern-tanzania | 9539 | done 2026-10-28 | 8 day northern tanzania great migration safari | tanzania-9539-8-day-northern-tanzania-great-migration-safari.json |
| 22 | Tanzania | tarangire-ngorongoro-serengeti-safari | 9481 | done 2026-10-28 | 8 day tarangire ngorongoro and serengeti safari | tanzania-9481-8-day-tarangire-ngorongoro-and-serengeti-safari.json |
| 23 | Tanzania | northern-tanzania-safari | 9482 | done 2026-10-29 | 6 day tarangire serengeti and ngorongoro safari | tanzania-9482-6-day-tarangire-serengeti-and-ngorongoro-safari.json |
| 24 | Tanzania | 5-days-northern-tanzania-safari | 9493 | done 2026-10-29 | 5 day lake manyara ngorongoro and serengeti safari | tanzania-9493-5-day-lake-manyara-ngorongoro-and-serengeti-safari.json |
| 25 | Tanzania | 8-day-tanzania-safari-premium-parks | 8068 | done 2026-10-31 | 8 day tarangire manyara serengeti and ngorongoro safari | tanzania-8068-8-day-tarangire-manyara-serengeti-and-ngorongoro-safari.json |
| 26 | Tanzania | 8-day-midrange-tanzania-safari | 9532 | done 2026-10-31 | 8 day midrange tanzania safari | tanzania-9532-8-day-midrange-tanzania-safari.json |
| 27 | Tanzania | tanzania-luxury-safari | 9538 | done 2026-11-02 | 8 day serengeti ngorongoro and lake eyasi safari | tanzania-9538-8-day-serengeti-ngorongoro-and-lake-eyasi-safari.json |
| 28 | Tanzania | tanzania-honeymoon-itinerary | 9499 | done 2026-11-02 | 9 day tanzania safari and zanzibar honeymoon | tanzania-9499-9-day-tanzania-safari-and-zanzibar-honeymoon.json |
| 29 | Tanzania | 8-days-tanzania-zanzibar-classic-safari-beach | 6840 | done 2026-11-04 | 8 day serengeti and zanzibar safari | tanzania-6840-8-day-serengeti-and-zanzibar-safari.json |
| 30 | Tanzania | tanzania-and-zanzibar-safari | 9511 | done 2026-11-04 | 8 day family tanzania and zanzibar safari | tanzania-9511-8-day-family-tanzania-and-zanzibar-safari.json |
| 31 | Tanzania | tanzania-safari-zanzibar-beach-holiday | 9504 | done 2026-11-05 | 11 day tanzania safari and zanzibar beach holiday | tanzania-9504-11-day-tanzania-safari-and-zanzibar-beach-holiday.json |
| 32 | Tanzania | tanzania-safari-zanzibar-beach-safari | 9527 | done 2026-11-05 | 10 day tanzania safari and zanzibar beach | tanzania-9527-10-day-tanzania-safari-and-zanzibar-beach.json |
| 33 | Uganda | gorilla-trekking-safari-to-bwindi | 8708 | done 2026-11-06 | 4 day bwindi gorilla trekking safari | uganda-8708-4-day-bwindi-gorilla-trekking-safari.json |
| 34 | Uganda | gorilla-and-chimpanzee-trekking-safari | 8738 | done 2026-11-06 | 9 day gorilla and chimpanzee trekking safari | uganda-8738-9-day-gorilla-and-chimpanzee-trekking-safari.json |
| 35 | Uganda | chimpanzee-trekking-and-wildlife-safari | 8771 | done 2026-11-07 | 6 day chimpanzee trekking and murchison falls safari | uganda-8771-6-day-chimpanzee-trekking-and-murchison-falls-safari.json |
| 36 | Uganda | 4-day-queen-elizabeth-national-park | 8696 | done 2026-11-07 | 4 day queen elizabeth national park safari | uganda-8696-4-day-queen-elizabeth-national-park-safari.json |
| 37 | Uganda | 7-days-primate-and-wildlife-safari | 8737 | done 2026-11-10 | 7 day uganda gorilla and chimpanzee safari | uganda-8737-7-day-uganda-gorilla-and-chimpanzee-safari.json |
| 38 | Uganda | 10-days-primate-and-wildlife-safari | 8770 | done 2026-11-10 | 10 day uganda primate and wildlife safari | uganda-8770-10-day-uganda-primate-and-wildlife-safari.json |
| 39 | Uganda | 3-days-at-kidepo-valley-national-park | 8716 | done 2026-11-11 | 4 day kidepo valley national park safari | uganda-8716-4-day-kidepo-valley-national-park-safari.json |
| 40 | Botswana | botswana-safari-chobe-khwai-okavango | 9843 | done 2026-11-11 | 7 day chobe moremi and khwai safari | botswana-9843-7-day-chobe-moremi-and-khwai-safari.json |
| 41 | Botswana | 3-day-okavango-delta-mokoro-tour | 9793 | done 2026-11-12 | 3 day okavango delta mokoro safari | botswana-9793-3-day-okavango-delta-mokoro-safari.json |
| 42 | Botswana | 5-days-okavango-exploration | 9769 | done 2026-11-12 | 5 day okavango moremi and khwai safari | botswana-9769-5-day-okavango-moremi-and-khwai-safari.json |
| 43 | Botswana | 7-day-moremi-khwai-and-savuti | 9844 | done 2026-11-12 | 7 day moremi khwai and savuti safari | botswana-9844-7-day-moremi-khwai-and-savuti-safari.json |
| 44 | Botswana | 8-days-moremi-and-northern-exploration | 9771 | done 2026-11-12 | 8 day moremi and khwai camping safari | botswana-9771-8-day-moremi-and-khwai-camping-safari.json |
| 45 | Botswana | 7-days-kalahari-expeditions | 9772 | done 2026-11-12 | 7 day central kalahari and nxai pan safari | botswana-9772-7-day-central-kalahari-and-nxai-pan-safari.json |
| 46 | Botswana | 5-day-boteti-tented-safari-logde | 9846 | done 2026-11-12 | 5 day boteti and okavango delta safari | botswana-9846-5-day-boteti-and-okavango-delta-safari.json |
| 47 | Namibia | 7-day-classic-etosha-national-park | 9703 | done 2026-11-13 | 7 day etosha national park safari | namibia-9703-7-day-etosha-national-park-safari.json |
| 48 | Namibia | 5-day-sossusvlei-and-etosha-tour | 9704 | done 2026-11-13 | 5 day sossusvlei and etosha tour | namibia-9704-5-day-sossusvlei-and-etosha-tour.json |
| 49 | Namibia | namib-desert-and-sossusvlei-experience | 9712 | done 2026-11-13 | 3 day sossusvlei tour from windhoek | namibia-9712-3-day-sossusvlei-tour-from-windhoek.json |
| 50 | Namibia | 4-day-namibian-desert-dash-tour | 9655 | done 2026-11-13 | 4 day sossusvlei and swakopmund tour | namibia-9655-4-day-sossusvlei-and-swakopmund-tour.json |
| 51 | Namibia | 4-days-magical-namibia-safari | 7859 | done 2026-11-13 | 4 day sossusvlei and walvis bay safari | namibia-7859-4-day-sossusvlei-and-walvis-bay-safari.json |
| 52 | Namibia | 5-days-namibia-adventure | 9672 | done 2026-11-13 | 5 day sossusvlei and swakopmund tour | namibia-9672-5-day-sossusvlei-and-swakopmund-tour.json |
| 53 | Namibia | 6-day-namibian-culture-and-scenery-tour | 9658 | done 2026-11-14 | 6 day damaraland and kaokoland culture tour | namibia-9658-6-day-damaraland-and-kaokoland-culture-tour.json |
| 54 | Namibia | namibian-southern-skeleton-coast-tour | 9670 | done 2026-11-14 | 5 day southern skeleton coast tour | namibia-9670-5-day-southern-skeleton-coast-tour.json |
| 55 | Rwanda | 1-day-gorilla-trekking-rwanda | 11535 | done 2026-11-23 | 1 day gorilla trekking rwanda | rwanda-11535-1-day-gorilla-trekking-rwanda.json |
| 56 | Rwanda | nyungwe-and-lake-kivu-tour | 11543 | done 2026-11-23 | 3 day nyungwe and lake kivu tour | rwanda-11543-3-day-nyungwe-and-lake-kivu-tour.json |
| 57 | Rwanda | akagera-day-trip-safari-from-kigali | 11529 | done 2026-11-24 | 1 day akagera safari from kigali | rwanda-11529-1-day-akagera-safari-from-kigali.json |
