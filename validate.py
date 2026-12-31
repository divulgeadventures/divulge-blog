#!/usr/bin/env python3
"""Validate Divulge Diaries post JSON files against TEMPLATE.md rules.

Usage: python3 validate.py posts/2026-10-08-1-some-slug.json [more files]
Exit code 0 = all pass. Prints every failure.
"""
import json
import re
import sys
from html.parser import HTMLParser

import quality_checks
import quality_gates
import rankmath_gate

CATEGORIES = {
    "Destination Tips", "Safari Themes", "Great Migration & River Crossing",
    "Accommodation Guide", "Safari Planning Tips", "Team Building",
}
SITE = "divulgeadventures.com"
MONEY_PATHS = ("/destinations/", "/activities/", "/trip-types/", "/trip/",
               "/mountain-climbing-safari-packages/", "/safari-deals-divulge-adventures/")
NOT_BLOG = MONEY_PATHS + ("/safari-proposal-request/", "/category/", "/divulge-diaries/",
                          "/travel-insurance", "/flying-doctors", "/yellow-fever", "/wp-content/")
BANNED_DOMAINS = ("safaribookings", "tripadvisor", "viator", "getyourguide", "hikingoutdoorhub")
# Divulge's own review profiles (review line under the Plan My Safari CTA) are allowed.
OWN_REVIEWS = ("tripadvisor.com/Attraction_Review-g294207-d21179070", "safaribookings.com/reviews/p5368")


class Parser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.stack, self.paras, self.headings, self.links, self.imgs = [], [], [], [], []
        self.tables = self.ols = 0
        self.cur = None
        self.bold_in_p = False
        self.text = []
        self.sequence = []  # (tag, text) for h2/h3/p order

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag in ("p", "h2", "h3", "li", "td", "th"):
            self.cur = [tag, ""]
        if tag in ("strong", "b") and self.cur and self.cur[0] == "p" and not self._in_box():
            self.bold_in_p = True
        if tag == "a":
            self.links.append(a)
        if tag == "img":
            self.imgs.append(a)
        if tag == "table":
            self.tables += 1
        if tag == "ol":
            self.ols += 1
        if tag == "div":
            self.stack.append(a.get("style", ""))

    def _in_box(self):
        return any("text-align:center" in s for s in self.stack)

    def handle_endtag(self, tag):
        if tag == "div" and self.stack:
            self.stack.pop()
        if self.cur and tag == self.cur[0]:
            t = re.sub(r"\s+", " ", self.cur[1]).strip()
            if tag == "p":
                self.paras.append((t, self._in_box()))
            if tag in ("h2", "h3"):
                self.headings.append((tag, t))
            self.sequence.append((tag, t, self._in_box()))
            self.cur = None

    def handle_data(self, data):
        self.text.append(data)
        if self.cur:
            self.cur[1] += data


def words(s):
    return re.findall(r"[A-Za-z0-9']+", s)


OVERUSED = ["expert tips", "smart tips", "key differences", "essential tips", "simple rules",
            "simple steps", "essential steps", "honest differences", "complete guide", "ultimate guide",
            "everything you need", "where to go", "costs and where"]


def _shape(text, kw):
    """The part of a title after the keyword, reduced to its pattern: digits -> #, first 3 words."""
    t = text.lower().strip()
    if t.startswith(kw):
        t = t[len(kw):]
    t = re.sub(r"\d+", "#", t)
    return " ".join(re.findall(r"[a-z#']+", t)[:3])


def _wc_hint(p):
    return len(words(re.sub(r"<[^>]+>", " ", p.get("content", ""))))


def title_variety(path, p, kw):
    """New posts must not copy the title pattern of recent posts (owner asked: titles must not look automated)."""
    import glob, os
    errs = []
    me = os.path.basename(path)
    recent = [f for f in sorted(glob.glob(os.path.join(os.path.dirname(path) or ".", "20*.json")))
              if os.path.basename(f) != me and os.path.basename(f) < me][-12:]
    prev = []
    for f in recent:
        try:
            d = json.load(open(f, encoding="utf-8"))
            prev.append((d.get("focus_keyword", "").lower().strip(), d.get("title", ""), d.get("meta_title", "")))
        except Exception:
            pass
    mt, h1 = p["meta_title"], p["title"]
    for field, val, idx, n in (("meta_title", mt, 2, 9), ("title", h1, 1, 6)):
        shape = _shape(val, kw)
        for pkw, *vals in prev[-n:]:
            if shape and shape == _shape(vals[idx - 1], pkw):
                errs.append(f'{field} repeats the pattern "{shape}" of a recent post ("{vals[idx - 1]}"); use a different title style')
                break
    both = (mt + " " + h1).lower()
    for phrase in OVERUSED:
        if phrase in both and any(phrase in (t + " " + m).lower() for _, t, m in prev[-12:]):
            errs.append(f'"{phrase}" was used in a recent title; pick fresh wording')
    numbered = sum(1 for _, _, m in prev[-6:] if re.search(r"\d", m))
    if re.search(r"\d", mt) and numbered >= 4 and rankmath_gate.length_loss(_wc_hint(p)) > 2:
        errs.append(f"{numbered} of the last 6 SEO titles already have a number; write this one without a number "
                    "(then reach 2,500+ words, a power word and a sentiment word so it still scores 96+)")
    colon = sum(1 for _, t, _ in prev[-6:] if ":" in t)
    if ":" in h1 and colon >= 5:
        errs.append("5 of the last 6 post titles use 'Keyword: ...'; write this H1 without a colon (question, how-to or plain sentence)")
    return errs


COUNTRY_HINTS = {
    "kenya": ["masai mara", "maasai mara", "amboseli", "samburu", "tsavo", "lake nakuru", "naivasha", "ol pejeta", "laikipia", "diani", "nairobi", "watamu", "lamu", "mount kenya", "aberdare"],
    "tanzania": ["serengeti", "ngorongoro", "tarangire", "zanzibar", "lake manyara", "arusha", "ruaha", "selous", "nyerere", "ndutu"],
    "uganda": ["bwindi", "kibale", "murchison", "queen elizabeth national park", "lake mburo", "semliki"],
    "rwanda": ["volcanoes national park", "akagera", "nyungwe", "kigali", "lake kivu"],
    "namibia": ["etosha", "sossusvlei", "damaraland", "skeleton coast", "swakopmund", "fish river canyon"],
    "botswana": ["okavango", "chobe", "moremi", "kalahari", "makgadikgadi", "khwai", "savuti"],
}


def check(path):
    errs = []
    try:
        p = json.load(open(path, encoding="utf-8"))
    except Exception as e:  # noqa
        return [f"invalid JSON: {e}"]
    refresh = bool(p.get("update_slug"))
    import image_quality
    errs += image_quality.check(p)  # owner rule 7 Dec 2026: clearest, full-size images only
    required = ["title", "slug", "category", "tags", "focus_keyword", "meta_title",
                "meta_description", "excerpt", "content", "faq", "featured_image_alt"]
    if not refresh:
        required += ["featured_image", "status", "publish_at"]
    for k in required:
        if not p.get(k):
            errs.append(f"missing field: {k}")
    if refresh and p.get("slug") != p.get("update_slug"):
        errs.append("refresh: slug must equal update_slug")
    if errs:
        return errs

    kw = p["focus_keyword"].lower().strip()
    # Owner rule 31 Dec 2026: Divulge is a private mid-range, luxury and premium safari company.
    # No budget, cheap or camping-safari options in titles, metas or recommendations ("your budget" is fine).
    _pos_text = " ".join([p.get("title", ""), p.get("meta_title", ""), p.get("meta_description", ""), p.get("excerpt", ""),
                          re.sub(r"<[^>]+>", " ", p.get("content", ""))]).lower()
    _pos_bad = re.findall(r"\b(?:budget (?:safari|safaris|camp|camps|camping|lodge|lodges|option|options|tour|tours|trip|trips|level|tier|traveller|travellers|operator|operators|package|packages|accommodation|hotel|hotels)|cheap(?:est|er)?|backpacker|camping safari)\b", _pos_text)
    if _pos_bad:
        errs.append("positioning: remove budget/cheap wording (" + ", ".join(sorted(set(_pos_bad))[:5]) + "); recommend private mid-range, luxury and premium options only")
    if p["category"] not in CATEGORIES:
        errs.append(f"bad category: {p['category']}")
    if p["category"] == "Team Building" and re.search(r"incentive|conference|gorilla|safari|tanzania|uganda|rwanda|botswana|namibia|zanzibar|serengeti|masai mara", kw + " " + p["title"].lower()) and not re.search(r"team building|team retreat|team-building", kw + " " + p["title"].lower()):
        errs.append('category "Team Building" (shown as Team Building Venues) is only for team building days, venues and activity retreats: use "Safari Themes" for incentive trips and group safaris')
    if not 3 <= len(p["tags"]) <= 6:
        errs.append("tags must be 3-6")
    # Pinterest boards read one RSS feed per plain country tag (/tag/kenya/feed/ etc.),
    # so every post that is about a country must carry that country's plain tag.
    tag_names = {t.strip().lower() for t in p["tags"]}
    named = " ".join([p["title"], p["focus_keyword"], " ".join(p["tags"])]).lower()
    main = " ".join([p["title"], p["focus_keyword"]]).lower()
    for country, places in COUNTRY_HINTS.items():
        if country in tag_names:
            continue
        hit = re.search(r"\b" + country + r"\b", named) or any(
            re.search(r"\b" + re.escape(w) + r"\b", main) for w in places)
        if hit:
            errs.append(f'add the plain country tag "{country.title()}" (Pinterest board feed /tag/{country}/feed/)')
    if len(p["meta_title"]) >= 60:
        errs.append(f"meta_title {len(p['meta_title'])} chars (must be < 60)")
    pos = p["meta_title"].lower().find(kw)
    if pos < 0 or pos > 25:
        errs.append("meta_title must contain the focus keyword near the start (within the first 25 characters)")
    if not refresh:
        errs += title_variety(path, p, kw)
    if len(p["meta_description"]) >= 160:
        errs.append(f"meta_description {len(p['meta_description'])} chars (must be < 160)")
    if kw not in p["meta_description"].lower():
        errs.append("meta_description must contain the keyword")
    # Owner exception (markets/queue-uk-ie-au-nz.md row 0, 30 Nov 2026): the year is allowed in the
    # "safari holidays 2027" post only, because the year is part of the searched keyword.
    YEAR_OK_SLUGS = {"safari-holidays-2027"}
    if re.search(r"20\d\d", p["title"] + p["slug"]) and p["slug"] not in YEAR_OK_SLUGS:
        errs.append("no year in title or slug")
    if kw not in p["featured_image_alt"].lower():
        errs.append("featured_image_alt must contain the keyword")

    html = p["content"]
    # Owner's rule: never show photo credits or mention Unsplash anywhere in the text
    if re.search(r"photo by|unsplash|photographer:", re.sub(r'(src|href)="[^"]*"', "", html), re.I):
        errs.append("content must not contain photo credits or any mention of Unsplash (owner's rule)")
    if "<h1" in html.lower():
        errs.append("content must not contain an H1")
    ps = Parser()
    ps.feed(html)
    body_text = " ".join(ps.text)
    wc = len(words(body_text))
    if wc < 1600:
        errs.append(f"only {wc} words (min 1,600)")
    errs += rankmath_gate.check(p["meta_title"], wc)
    kw_count = len(re.findall(r"\b" + re.escape(kw) + r"\b", body_text.lower()))
    density = kw_count * len(words(kw)) / max(wc, 1) * 100
    raw_density = kw_count / max(wc, 1) * 100
    # Rank Math gives full density points only from 1.0% (0.9-0.99% loses 3 points), so aim for 1.05-1.3%
    if not 1.05 <= raw_density <= 1.3:
        errs.append(f"keyword density {raw_density:.2f}% ({kw_count} uses in {wc} words); target 1.05-1.3% "
                    "(Rank Math docks 3 points below 1.0%)")

    h2 = [t for tag, t in ps.headings if tag == "h2"]
    h3 = [t for tag, t in ps.headings if tag == "h3"]
    if not any(kw in t.lower() for t in h2):
        errs.append("keyword not in any H2")
    if not any(kw in t.lower() for t in h3):
        errs.append("keyword not in any H3")
    if not any(t.lower().startswith("frequently asked") for t in h2):
        errs.append("missing 'Frequently Asked Questions' H2")
    if not any(t.lower().startswith("final thoughts") for t in h2):
        errs.append("missing 'Final Thoughts' H2")

    # FAQ section H3s
    seq = ps.sequence
    faq_h3, faq_answers, in_faq, last_q = [], [], False, None
    for tag, t, box in seq:
        if tag == "h2":
            in_faq = t.lower().startswith("frequently asked")
            continue
        if in_faq and tag == "h3":
            faq_h3.append(t)
            last_q = t
        elif in_faq and tag == "p" and last_q:
            faq_answers.append((last_q, t))
            last_q = None
    if not 4 <= len(faq_h3) <= 5:
        errs.append(f"FAQ has {len(faq_h3)} questions (need 4-5)")
    for q, a in faq_answers:
        n = len(words(a))
        if not 40 <= n <= 80:
            errs.append(f"FAQ answer {n} words (40-80): {q[:50]}")
    if len(p["faq"]) != len(faq_h3):
        errs.append("JSON faq count must match FAQ H3s in the content")
    for item in p["faq"]:
        if not item.get("q") or not item.get("a") or "<" in item.get("a", ""):
            errs.append("each faq item needs plain-text q and a")

    q_heads = [t for t in h2 + h3 if t.endswith("?") and t not in faq_h3]
    if len(q_heads) < 3:
        errs.append(f"only {len(q_heads)} question headings outside the FAQ (need 3)")

    # Paragraph checks
    body_ps = [t for t, box in ps.paras if not box and t]
    if not body_ps:
        errs.append("no paragraphs")
    else:
        first = body_ps[0]
        n = len(words(first))
        if not 40 <= n <= 60:
            errs.append(f"first paragraph {n} words (40-60)")
        first_sentence = re.split(r"(?<=[.!?])\s", first)[0].lower()
        if kw not in first_sentence:
            errs.append("keyword not in the first sentence")
    for t in body_ps:
        if len(words(t)) >= 120:
            errs.append(f"paragraph over 120 words: {t[:60]}")
    after_h2 = None
    for tag, t, box in seq:
        if tag == "h2":
            after_h2 = t
        elif tag == "p" and after_h2 and not box:
            if len(words(t)) >= 60:
                errs.append(f"first paragraph after H2 '{after_h2[:40]}' is {len(words(t))} words (< 60)")
            after_h2 = None
    if ps.bold_in_p:
        errs.append("bold text inside a paragraph")
    if ps.tables < 1:
        errs.append("needs at least one <table>")
    # Readable table headers: light brand background + dark green text on every <th>
    for th in re.findall(r"<th\b[^>]*>", html):
        s = th.lower().replace(" ", "")
        if "background-color:#f6efe7" not in s or "color:#043d0e" not in s:
            errs.append("table header cell must use the TEMPLATE.md style (background #f6efe7, text #043D0E)")
            break
    for tbl in re.findall(r"<table\b.*?</table>", html, re.S):
        if 'class="dvg-table"' not in tbl:
            errs.append('every <table> needs class="dvg-table" (mobile card layout)')
            break
        tds = re.findall(r"<td\b[^>]*>", tbl)
        if any("data-label=" not in td for td in tds):
            errs.append("every <td> needs data-label=\"<column header>\" (mobile card layout)")
            break
    if re.search(r"<(thead|tr)[^>]*background-color:#(043d0e|0b789d)", html, re.I):
        errs.append("dark background on a table header row (hard to read); use the TEMPLATE.md table style")

    # Boxes in order
    order = [("Quick Facts box", "border-left:5px solid #C97A3D"),
             ("Trip CTA", "border:2px solid #043D0E"),
             ("Insider Tips box", "border-left:5px solid #C97A3D"),
             ("Plan My Safari CTA", "group-safari-inquiry" if "group-safari-inquiry" in html else "safari-proposal-request"),
             ("WhatsApp CTA", "wa.me/254706223888")]
    pos = 0
    for name, marker in order:
        i = html.find(marker, pos)
        if i < 0:
            errs.append(f"missing or out of order: {name}")
        else:
            pos = i + 1
    if "[POST_TOPIC]" in html or re.search(r"\[[A-Z][^\]]{2,40}\]", html):
        errs.append("unreplaced [placeholder] text in content")

    # Quick facts bullets
    m = re.search(r"Quick Facts</h3>\s*<ul[^>]*>(.*?)</ul>", html, re.S)
    if m:
        n = m.group(1).count("<li")
        if not 5 <= n <= 7:
            errs.append(f"Quick Facts has {n} bullets (5-7)")
    else:
        errs.append("Quick Facts box heading not found")

    # Links
    hrefs = [a.get("href", "") for a in ps.links]
    internal = [h for h in hrefs if SITE in h]
    money = [h for h in internal if any(x in h for x in MONEY_PATHS)]
    blog = [h for h in internal if not any(x in h for x in NOT_BLOG) and h.rstrip("/").split("/")[-1] != p["slug"]
            and h.rstrip("/") not in ("https://divulgeadventures.com", "https://www.divulgeadventures.com")]
    external = [a for a in ps.links if a.get("href", "").startswith("http") and SITE not in a.get("href", "")
                and "wa.me" not in a.get("href", "") and not any(o in a.get("href", "") for o in OWN_REVIEWS)]
    if len(money) < 1:
        errs.append("needs a link to a money page (destination/activity/trip/climbing)")
    if len(set(blog)) < 2:
        errs.append(f"needs 2+ links to existing Divulge Diaries posts (found {len(set(blog))})")
    if any(h.rstrip("/").split("/")[-1] == p["slug"] for h in internal):
        errs.append("links to itself")
    good_ext = [a for a in external if "noopener" in a.get("rel", "") and "nofollow" not in a.get("rel", "")]
    if not good_ext:
        errs.append("needs 1 dofollow external link with rel=\"noopener\"")
    for h in hrefs:
        if any(b in h.lower() for b in BANNED_DOMAINS) and not any(o in h for o in OWN_REVIEWS):
            errs.append(f"banned link: {h}")

    # Images
    srcs = [i.get("src", "") for i in ps.imgs]
    if len(ps.imgs) < 2:
        errs.append(f"only {len(ps.imgs)} image(s) in the body; need at least 4 (absolute minimum 2)")
    elif len(ps.imgs) < 4:
        print(f"  WARNING: {len(ps.imgs)} body images (target is 4+); explain why in the run log")
    if len(set(srcs)) != len(srcs):
        errs.append("the same image is used twice in the body")
    if any(not (i.get("alt") or "").strip() for i in ps.imgs):
        errs.append("every body image needs alt text")
    if not any(kw in (i.get("alt") or "").lower() for i in ps.imgs):
        errs.append("needs an <img> in the body with the keyword in its alt text")

    # Links must be real HTML links, never markdown like [text](url) or bare [https://...] text
    plain = re.sub(r"<[^>]+>", " ", html)
    if re.search(r"\]\(\s*https?://", plain) or re.search(r"\[\s*https?://", plain):
        errs.append("markdown-style link text found (e.g. [https://...](https://...)); use <a href> links")
    if re.search(r"(?<![\"'=>])https?://[^\s<]+", plain.replace("&nbsp;", " ")):
        errs.append("bare URL shown as text; wrap it in an <a href> link with descriptive anchor text")
    # Content rules
    low = body_text.lower()
    if "hiking outdoor" in low or "gear hub" in low:
        errs.append("mentions another business")
    # Spelling, title promises and keyword stuffing (see quality_checks.py)
    errs += quality_checks.run(p, path, ps, html)
    # Overlap, official sources, local detail and critic review (see quality_gates.py)
    errs += quality_gates.run(p, path, html)
    return errs


def main(paths):
    bad = 0
    for path in paths:
        errs = check(path)
        if errs:
            bad += 1
            print(f"FAIL {path}")
            for e in errs:
                print("  -", e)
        else:
            print(f"PASS {path}")
    sys.exit(1 if bad else 0)


if __name__ == "__main__":
    main(sys.argv[1:])
