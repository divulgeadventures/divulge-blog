"""Rank Math 90+ estimate for a trip JSON (owner rule, 7 Dec 2026).

Usage: python3 trip_rankmath_check.py trips/<file>.json
Checks the Rank Math tests that the Kenya and Tanzania trips failed on 7 Dec 2026.
The live itinerary, includes and excludes are not in the JSON, so their words are read from
site-data/trips/<slug>.txt (Rank Math counts them too). Prints PASS or the list of FAILs.
"""
import json, os, re, sys
from rankmath_gate import title_parts

def text(h): return re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", h or "")).strip()

def main(path):
    d = json.load(open(path)); t = d[0] if isinstance(d, list) else d
    kw = (t.get("focus_keyword") or "").lower().strip(); fails = []
    if not kw: print("FAIL no focus_keyword"); return 1
    slug = (t.get("slug") or "").lower()
    title = t.get("rank_math_title") or ""; desc = t.get("rank_math_desc") or ""
    ov = (t.get("post_content") or "") + " " + (t.get("overview") or "")
    faq = " ".join((f.get("q","")+" "+f.get("a","")) for f in (t.get("faq") or []))
    site = ""
    p = f"site-data/trips/{t.get('slug') or ''}.txt"
    if os.path.exists(p): site = open(p, encoding="utf-8", errors="ignore").read()
    words_kw = [w for w in re.findall(r"[a-z0-9]+", kw) if w not in ("the","of","to","in","a")]
    if not all(w in slug for w in words_kw): fails.append(f"keyword words {words_kw} not all in the slug '{slug}' (pick a keyword the existing URL already contains; do not change URLs)")
    if not title.lower().startswith(kw): fails.append("SEO title must start with the focus keyword")
    if len(title) > 60: fails.append(f"SEO title {len(title)} chars, keep 60 or fewer")
    num, power, sent = title_parts(title)
    if not num: fails.append("SEO title needs a number")
    if not power: fails.append("SEO title needs a Rank Math power word (see rankmath_gate.py)")
    if not sent: fails.append("SEO title needs a positive sentiment word (AFINN, see rankmath_gate.py)")
    if kw not in desc.lower(): fails.append("meta description must contain the focus keyword")
    ovt = text(ov).lower()
    first = " ".join(ovt.split()[:max(60, len(ovt.split())//10)])
    if kw not in first: fails.append("focus keyword must appear in the first paragraph of the overview")
    if not re.search(r"<h[23][^>]*>[^<]*" + re.escape(kw), ov, re.I): fails.append("focus keyword must appear in at least one H2 or H3")
    imgs = [t.get("featured_image") or {}] + list(t.get("gallery") or [])
    alts = " ".join((i.get("alt") or "") for i in imgs if isinstance(i, dict)).lower() + " " + " ".join(re.findall(r'alt="([^"]*)"', ov)).lower()
    if kw not in alts: fails.append("the featured image or a gallery image needs alt text containing the focus keyword")
    n_img = sum(1 for i in imgs if isinstance(i, dict) and i.get("url")) + len(re.findall(r"<img", ov))
    if n_img < 4: fails.append(f"only {n_img} images (featured + gallery + overview); add owner photos to reach 4+")
    if not re.search(r'href="https://divulgeadventures\.com/', ov): fails.append("overview needs at least 1 internal link")
    if not re.search(r'href="https?://(?!divulgeadventures\.com)', ov): fails.append("overview needs at least 1 external link to an official source (dofollow)")
    for para in re.findall(r"<p[^>]*>(.*?)</p>", ov, re.S):
        if len(text(para).split()) > 120: fails.append("a paragraph is over 120 words; split it"); break
    total = len((ovt + " " + text(faq) + " " + site).split())
    if total < 1000: fails.append(f"about {total} Rank Math words (overview + FAQ + live itinerary); need 1,000+")
    allt = (ovt + " " + text(faq).lower())
    dens = allt.count(kw) / max(1, total) * 100
    if dens < 0.6: fails.append(f"keyword density about {dens:.2f}%, need 0.6-2.0% (aim for about 1%) (count {allt.count(kw)})")
    if dens > 2.5: fails.append(f"keyword density about {dens:.2f}%, too high")
    if not (4 <= len(t.get("faq") or []) <= 6): fails.append("need 4-6 FAQs")
    if any(not (f.get("a") or "").strip().startswith("<p>") for f in (t.get("faq") or [])): fails.append("wrap every FAQ answer in <p>...</p> (Rank Math short-paragraph test)")
    if fails:
        for f in fails: print("FAIL", f)
        return 1
    print(f"PASS {path} (about {total} words, density {dens:.2f}%)"); return 0

if __name__ == "__main__":
    sys.exit(max(main(p) for p in sys.argv[1:]))
