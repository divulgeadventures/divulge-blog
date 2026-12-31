# Post JSON format

```json
{
  "title": "Post title (H1)",
  "slug": "url-slug",
  "category": "Destination Tips | Safari Themes | Great Migration & River Crossing | Accommodation Guide | Safari Planning Tips | Team Building",
  "tags": ["tag one", "tag two"],
  "focus_keyword": "main keyword",
  "meta_title": "SEO title, under 60 chars",
  "meta_description": "SEO description, under 160 chars",
  "excerpt": "1-2 sentence summary",
  "content": "<p>Full post HTML (no H1)...</p>",
  "faq": [{"q": "Question?", "a": "Plain-text answer, same as in the post."}],
  "featured_image": "https://direct-image-url.jpg",
  "featured_image_alt": "alt text containing the focus keyword",
  "status": "publish | draft",
  "publish_at": "2026-10-08T10:00:00+03:00"
}
```

- `status: "draft"` lands the post as a draft for review. A future `publish_at` schedules it.
- Tags (3-6): always include the plain country tag for every country the post is about ("Kenya", "Tanzania", "Uganda", "Rwanda", "Namibia", "Botswana"), as well as any "Kenya safari"-style tags. Pinterest boards read the feeds /tag/kenya/feed/, /tag/tanzania/feed/ etc., so a post without the plain country tag never reaches its country board. validate.py checks this.
- `faq` is printed as FAQPage schema on the post by the sync snippet.
- Refresh an existing post: add `"update_slug": "<existing-slug>"` and set `slug` to the same value. URL, date and author stay; title, content, excerpt, category, tags, Rank Math fields, FAQ and (optionally) featured image are replaced. WordPress keeps the old version under Revisions.
- Filenames: new posts `posts/YYYY-MM-DD-<slot 1-3>-<slug>.json`; refreshes `posts/refresh-YYYY-MM-DD-<slug>.json` (refresh files must not start with the date, so they never count as one of the day's 3 posts).


## Quality fields (required from 25 Nov 2026, checked by quality_gates.py)
- `"review"`: the critic pass from REVIEW.md, e.g. `{"score": 9, "vs_top3": "...", "fixes": "..."}`.
  A new post scoring below 8 must use `"status": "draft"`.
- `"field_notes_used"`: optional list of FIELD_NOTES.md notes used, e.g. `["2026-12-02 Mara crossings"]`.
  Required only when the post has no owner photo.
- Market agent posts are saved as `posts/market-YYYY-MM-DD-<slug>.json` so they never clash with the
  daily task's numbered files (any .json in posts/ is imported).

## Positioning (owner rule, 31 Dec 2026)

Private mid-range, luxury and premium safaris only. No budget, cheap, backpacker or camping-safari options or wording ("your budget" is fine). Price tables: Mid-range, Luxury, Premium. See MARKET_AGENT.md.
