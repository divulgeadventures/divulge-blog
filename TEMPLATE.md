# Divulge Diaries Blog Post Template (Divulge Adventures)

> **QUALITY GATES (owner rule, 24 Nov 2026, applies to every new post and refresh):** before committing,
> do the critic pass in REVIEW.md and add the "review" block; a new post scoring below 8 is saved with
> "status": "draft". Link at least 2 different official/authoritative sources, at least 1 Divulge trip
> page, and use an owner photo or a note from FIELD_NOTES.md ("field_notes_used"). validate.py
> (quality_gates.py) enforces all of this plus an overlap check against existing posts.


> **BRANDING (owner rule, 21 Dec 2026):** never use a photo where another business's name or logo is VISIBLE:
> branded spare-wheel covers, door or roof signs on tour vehicles, airline names, balloon or lodge logos and signage.
> The only brand that may be visible in any image is Divulge Adventures. A vehicle or aircraft with no readable
> branding is fine. Unsplash photos posted by tour operators often show their branding, so check them closely.
> BLOCKED_IMAGES.md lists photos already rejected.

Divulge Adventures Ltd is a Nairobi-based safari tour agency running tailor-made safaris in Kenya, Tanzania, Uganda, Rwanda, Namibia and Botswana, plus mountain climbs (Kilimanjaro, Mount Kenya), short excursions from Nairobi and corporate team building. Readers are mostly international travellers (UK, US, Europe, Asia) planning a first or repeat safari, plus Nairobi residents and companies for day trips and team building. The goal of every post: rank on Google and be quoted by AI answer engines, then turn readers into WhatsApp or proposal-form enquiries.

## CURRENCY RULE (owner, 25 Dec 2026): US DOLLARS ONLY, overrides any currency in a MARKET BRIEF or prompt
- Write every price, fee and cost in US dollars only, as "US$1,310" (or "USD 1,310" in tables). The site's top-bar switcher converts US$ prices into EUR and GBP for each visitor at today's rate.
- Never add euros, pounds, Swiss francs, rupees, dirhams, riyals, Australian, Canadian, New Zealand or Singapore dollars, Kenyan or Tanzanian shillings or any other currency, not even in brackets ("about €865"), extra table columns or exchange-rate notes. Convert a local fee (for example a KES resident fee) to US$ and write "about US$..." with the month checked.
- Market angles still apply (flights, holidays, visas, language), only the money is in US$.

## IMAGE SIZE RULE (owner, 27 Dec 2026): applies to every image you add or choose
- Main/featured images (trip pages, blog posts, banners) must be LANDSCAPE, 3:2 shape, at least 1200 x 800 px; 1920 x 1280 is ideal. Never use a portrait (tall) photo as a main or featured image: it gets stretched or cropped.
- Before using any image, check its real pixel size (download it and read the size). Never use thumbnails or small copies (e.g. file names starting "330px-", or ending "-300x200", "-768x512"): use the full-size original.
- In-body images: at least 1080 px wide, landscape preferred. Still the clearest, best-quality version available; no visible branding of other companies; no photo credits.

## SEO FIELDS (go into the JSON fields, never into the body)

Focus Keyword: [the main search phrase, e.g. "kenya safari cost"]

Post title (H1) and SEO Title (meta_title): these must read like a person wrote them, not a template. Readers and Google notice when every post is "[Keyword]: 7 Expert Tips for ...".
- SEO Title: under 60 characters, the keyword within the first few words (start is best, but "How to...", "Is...", "When to..." openings are fine), positive and specific. A number is optional: use one only when the post really has that many items (e.g. 6 lodges compared), and not in more than half of recent posts.
- The H1 can be longer and more natural than the SEO title, and they should not be word-for-word copies.
- The title must match what the post delivers. If the H1 or SEO title promises a number ("7 rules", "10 reasons", "15 parks"), the post must contain exactly that many numbered headings, H2/H3 sections, list items or table rows. validate.py fails titles that promise more than the post gives.
- Proofread before saving: titles, SEO title, meta description and headings are spell-checked word by word by validate.py. If it flags a correct name or local word, add it to spelling-allowlist.txt (lowercase, one per line); otherwise fix the typo.
- Before writing, read the titles and meta_titles of the last 9 posts in posts/ and choose a style NOT used by any of the last 3, and a different opening after the keyword than all of the last 9. validate.py fails titles that repeat a recent pattern.
- Rotate between styles like these (examples only, never copy them word for word):
  1. Question: "Is Kenya Safe for Safari? What Travellers Should Know" / "When Is the Best Time to See the Serengeti Calving?"
  2. How-to: "How to Plan a Serengeti Safari in January" / "How to Get a Tanzania eVisa Without the Stress"
  3. Answer-first statement: "Serengeti in January Is Calving Season, and Here's Why It's Worth It"
  4. Specific promise: "Serengeti in January: Where the Calving Herds Are Each Week"
  5. Comparison verdict: "Masai Mara or Amboseli? Pick by the Animals You Want to See"
  6. Reader-situation: "First Safari in Botswana? Start With the Green Season"
  7. Plain guide: "A Practical Guide to Kenya Park Fees" / "Kenya Park Fees, Explained"
  8. Real number (only when true): "Kenya Park Fees for 15 Parks, From Nairobi NP to the Mara"
  9. Benefit or outcome: "Tipping on a Kenya Safari Without Overthinking It"
- Avoid stock filler words: expert tips, smart tips, key differences, essential tips, simple rules/steps, ultimate/complete guide, everything you need to know, "Where to Go" endings. If a word adds nothing, drop it.

Permalink: [keyword-in-lowercase-hyphens], short, no year

Meta Description (under 160 characters, includes the keyword):
[What the post answers + benefit]. [East Africa context]. [Soft nudge].

Category: exactly one of: Destination Tips, Safari Themes, Great Migration & River Crossing, Accommodation Guide, Safari Planning Tips, Team Building

Tags: 3-5 relevant tags

Excerpt: 1-2 sentences, includes the keyword

FAQ: the same 4-5 questions and answers used in the FAQ section, as plain text (no HTML), for FAQ schema.

Image alt text:
1. Featured image: [Keyword] – [scene description]
2. In-content images (at least 4): [scene description]; the first one includes the keyword


## POST BODY STRUCTURE (HTML, in this order)

1. Intro: 2 short paragraphs. Paragraph 1 answers the question behind the keyword in 40-60 words, keyword in the first sentence. Paragraph 2 names the reader's problem and what the post gives them.
2. In-content image 1 with keyword alt text. Then place in-content images 2, 3 and 4 (or more) later in the body, each directly under a different H2 section that it illustrates (e.g. wildlife, the lodge or activity, the landscape, the route), never two images in a row.
3. Info Box 1: Quick Facts (5-7 labelled bullets).
4. H2 sections: 5-7 main sections, H3s for sub-points. Keyword in at least one H2 and one H3, but in no more than a third of the H2s (use natural variations in the rest, or it reads as keyword stuffing). Include at least one table.
5. Trip CTA (green): right after the section where the reader is most ready to book (itinerary, cost or "how to plan" section).
6. Info Box 2: Insider Tips / Checklist.
7. Plan My Safari CTA (orange): after the experience or planning content.
8. H2: Frequently Asked Questions, 4-5 Q&As as H3s.
9. H2: Final Thoughts: 2-3 sentence summary of the answer, then a nudge to act.
10. WhatsApp CTA at the very end.


## RULES FOR A 90+ RANK MATH SCORE

- Length: at least 1,600 words; aim for 1,800-2,300. Pillar posts 2,500+.
- Keyword density: 1.05-1.3%, spread naturally (intro, an H2, an H3, body, Final Thoughts). Rank Math docks 3 points below 1.0%.
- Internal links: at least 3 internal links: 1+ to a money page (destination, activity, trip or mountain climbing page on divulgeadventures.com), 2+ to existing Divulge Diaries posts listed in CONTENT_MAP.md (never the post itself).
- External link: at least 1 dofollow link to an authority source (official park, tourism board, government, WHO/CDC/NHS travel health, IATA, UNESCO) with target="_blank" rel="noopener". Never nofollow. Never link to other tour operators or booking sites (no Safaribookings, TripAdvisor tour listings, Viator, GetYourGuide, competitor agencies). The only exception is Divulge's own review line under the Plan My Safari CTA (exact TripAdvisor and SafariBookings profile links shown there).
- Paragraphs under 120 words, ideally 2-4 sentences.
- No bold inside paragraphs. Bold labels in lists and boxes are fine.
- At least 4 images inside the body (the featured image does not count), spread across different sections, no image used twice in a post. The first has the keyword in its alt text; the others describe what they show.
- Focus keyword must appear word-for-word in: the SEO title (ideally first), the slug, the meta description, the first paragraph, at least one H2 and the first body image alt. Pick a keyword the post genuinely uses; never a phrase that only fits the title.
- SEO title should also carry a positive or power word (best, complete, essential, easy, proven, ultimate) where it reads naturally.
- Self-check before saving: Rank Math target is 96+ (owner rule, 30 Nov 2026; rankmath_gate.py enforces it). The SEO title needs a number, a power word and a positive or negative word, and 2,500+ words earns the full content-length points. Most common misses on this site: fewer than 4 body images, keyword missing from an H2 or image alt, keyword density under 1%.
- Every word earns its place: reach length through useful coverage (comparisons, month-by-month detail, costs broken down, follow-up questions), never padding.


## RULES FOR AEO (Google AI Overviews, ChatGPT, Perplexity, Gemini)

- Answer first: intro paragraph 1 answers the keyword's question in 40-60 words.
- Question headings: at least 3 H2/H3s (outside the FAQ) phrased as real searches (What / When / How much / Is / Which / Can / How many days).
- Under every H2, the first paragraph answers the heading directly in under 60 words before the detail.
- Self-contained passages: open sections by naming the subject ("The Masai Mara..." not "It...").
- Specific, verified facts: distances (km), drive and flight times, altitudes, best months, park sizes, permit rules, fee ranges with the source and year checked.
- Quick Facts box: 5-7 bullets, each with a bold label (e.g. <strong>Best months:</strong> July-October).
- Tables: at least one table (cost breakdown, month-by-month, park comparison, itinerary days, lodge tiers).
- FAQ answers: 40-80 words each, start with a direct answer and repeat the subject.
- Trust: write as a Nairobi-based East African safari specialist. Never invent personal stories, client quotes, reviews, statistics, awards or numbers of years in business.
- No year in the title or slug. Mention the year only next to a fact that needs dating (e.g. "fees checked October 2026").


## THE BOXES (exact HTML; change only the bracketed text)

Table style (copy exactly; every <th> carries its own light background and dark text so the theme cannot make header text unreadable; never put a dark background on a table header or row). Every table has class="dvg-table" and every <td> has data-label set to its column's header text (exact same words), because on phones each row becomes a card that shows those labels. Keep tables to 2-4 columns and put the item name in the first column:
<table class="dvg-table" style="width:100%; border-collapse:collapse; margin:20px 0;"><thead><tr><th style="padding:12px 10px; text-align:left; background-color:#f6efe7; color:#043D0E; font-weight:bold; border-bottom:3px solid #C97A3D;">[Header 1]</th><th style="padding:12px 10px; text-align:left; background-color:#f6efe7; color:#043D0E; font-weight:bold; border-bottom:3px solid #C97A3D;">[Header 2]</th></tr></thead><tbody><tr style="border-bottom:1px solid #e5ddd3;"><td style="padding:10px; color:#1b1b1b;" data-label="[Header 1]">[Cell]</td><td style="padding:10px; color:#1b1b1b;" data-label="[Header 2]">[Cell]</td></tr></tbody></table>

### Info Box (used twice; change the heading: Quick Facts / Insider Tips / Packing Checklist / Key Takeaways)

<div style="background-color:#f6efe7; border-left:5px solid #C97A3D; padding:18px 20px; margin:20px 0; border-radius:6px;">
  <h3 style="margin-top:0; color:#043D0E;">[Quick Facts]</h3>
  <ul style="margin:0; padding-left:20px; line-height:1.7;">
    <li><strong>[Label]:</strong> [Fact]</li>
    <li><strong>[Label]:</strong> [Fact]</li>
  </ul>
</div>

### Trip CTA (green). Point the button to the most relevant money page for the post (see CONTENT_MAP.md "Money pages"):

<div style="background-color:#eef4ef; border:2px solid #043D0E; border-radius:10px; padding:22px; text-align:center; margin:25px 0;">
  <p style="margin:0 0 14px 0; font-size:17px; font-weight:bold; color:#043D0E;">[Short headline tied to the post, e.g. "See our Masai Mara safari packages"]</p>
  <p style="margin:0 0 16px 0; font-size:14px; color:#333333; line-height:1.6;">[1-2 sentences: what the reader gets on that page, e.g. tailor-made itineraries, private vehicles, expert local guides]</p>
  <a href="[MONEY PAGE URL]" target="_blank" style="display:inline-block; background-color:#043D0E; color:#ffffff; padding:12px 28px; border-radius:30px; text-decoration:none; font-weight:bold; font-size:15px;">[Button text, e.g. View Kenya Safaris]</a>
</div>

### Plan My Safari CTA (orange):

<div style="background-color:#f6efe7; border:2px solid #C97A3D; border-radius:10px; padding:22px; text-align:center; margin:25px 0;">
  <p style="margin:0 0 14px 0; font-size:17px; font-weight:bold; color:#1b1b1b;">Let us plan your safari</p>
  <p style="margin:0 0 16px 0; font-size:14px; color:#333333; line-height:1.6;">Tell us your dates, budget and dream sightings, and our Nairobi team will send you a free tailor-made itinerary and quote.</p>
  <a href="https://divulgeadventures.com/safari-proposal-request/" target="_blank" style="display:inline-block; background-color:#C97A3D; color:#ffffff; padding:12px 28px; border-radius:30px; text-decoration:none; font-weight:bold; font-size:15px;">Get My Free Safari Quote</a>
</div>
<p class="divulge-reviews" style="margin:10px 0; font-size:14px; text-align:center; line-height:1.8;"><a href="https://www.tripadvisor.com/Attraction_Review-g294207-d21179070-Reviews-Divulge_Adventures-Nairobi.html" target="_blank" rel="noopener" style="color:#043D0E; text-decoration:none;"><span style="color:#C97A3D;">&#9733;&#9733;&#9733;&#9733;&#9733;</span> <strong>4.9/5</strong> on TripAdvisor</a> <span style="color:#C97A3D;">&middot;</span> <a href="https://www.safaribookings.com/reviews/p5368" target="_blank" rel="noopener" style="color:#043D0E; text-decoration:none;"><span style="color:#C97A3D;">&#9733;&#9733;&#9733;&#9733;&#9733;</span> <strong>5.0/5</strong> on SafariBookings</a></p>

### WhatsApp CTA (very end). Replace [POST_TOPIC] with the topic URL-encoded (spaces as %20). Owner's design (22 Dec 2026): pill button with the official green WhatsApp logo in a white circle, caption with a click-to-call number:

<div style="background:#f2f6ef;border:1px solid #e2e8dc;border-radius:16px;padding:32px 20px;text-align:center;max-width:700px;margin:32px auto;">
  <p style="font-size:18px;font-weight:700;color:#1a2e2a;margin:0 0 20px 0;line-height:1.4;">[Question hook tied to the post, e.g. "Not sure which month suits your migration safari? Ask us on WhatsApp."]</p>
  <a href="https://wa.me/254706223888?text=Hi%20Divulge%20Adventures%2C%20I%20just%20read%20your%20post%20on%20[POST_TOPIC]" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:12px;background:#25D366;color:#ffffff;text-decoration:none;font-weight:700;font-size:16px;line-height:1;padding:10px 26px 10px 10px;border-radius:50px;box-shadow:0 4px 12px rgba(37,211,102,0.35);white-space:nowrap;">
    <span style="display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;background:#ffffff;border-radius:50%;flex-shrink:0;"><img src="https://divulgeadventures.com/wp-content/uploads/2026/12/whatsapp-logo-green.png" alt="WhatsApp" width="28" height="28" style="display:block;width:28px;height:28px;" /></span>
    <span>Book Instantly on WhatsApp</span>
  </a>
  <p style="font-size:13px;color:#5b6b66;margin:12px 0 0 0;">Free, tailor-made quote · Usually replies within minutes · <a href="tel:+254706223888" style="color:#1a2e2a;font-weight:600;text-decoration:underline;">+254 706 223 888</a></p>
</div>

### In-content image:

<img src="[IMAGE URL]" alt="[scene description with keyword]" style="width:100%; height:auto; border-radius:8px; margin:20px 0;" />

## Positioning (owner rule, 31 Dec 2026)

Private mid-range, luxury and premium safaris only. No budget, cheap, backpacker or camping-safari options or wording ("your budget" is fine). Price tables: Mid-range, Luxury, Premium. See MARKET_AGENT.md.
