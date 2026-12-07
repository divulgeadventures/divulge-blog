"""Image quality gate (owner rule, 7 Dec 2026): only the clearest, best-quality, large images.

Used by validate.py and validate_trip.py on NEW and edited files. Rules:
- Unsplash: use the result's urls.raw with  &w=2000&q=85&fm=jpg&fit=max  (never urls.regular / small,
  which are 1080px and softer). Pick photos whose width in the search result is 3000px or more.
- Owner photos: use the FULL-SIZE Media Library file, never a resized copy such as -374x226.jpg or
  -768x512.jpg, and never screenshots or generic uploads named image-12.png, screenshot..., WhatsApp-Image...
- Never use any URL listed in BLOCKED_IMAGES.md (deleted by the owner for poor quality).
"""
import json, os, re
from urllib.parse import urlparse, parse_qs

LOW_NAMES = re.compile(r"/(image-\d+|screenshot[^/]*|screen-shot[^/]*|whatsapp-image[^/]*|img-?\d+|photo-\d+)\.(png|jpe?g|webp)$", re.I)
RESIZED = re.compile(r"-(\d{2,4})x(\d{2,4})\.(jpe?g|png|webp)$", re.I)

def blocked():
    p = os.path.join(os.path.dirname(os.path.abspath(__file__)), "BLOCKED_IMAGES.md")
    if not os.path.exists(p): return set()
    return set(re.findall(r"https?://\S+?\.(?:jpe?g|png|webp)", open(p, encoding="utf-8").read(), re.I))

def image_urls(obj):
    blob = json.dumps(obj, ensure_ascii=False)
    urls = set(re.findall(r'(?:src=\\?"|"url":\s*")(https?://[^"\\\s]+)', blob))
    for k in ("featured_image",):
        v = obj.get(k) if isinstance(obj, dict) else None
        if isinstance(v, str) and v.startswith("http"): urls.add(v)
    return {u for u in urls if re.search(r"unsplash\.com|/wp-content/uploads/", u)}

def check(obj):
    errs = []; bl = blocked()
    for u in sorted(image_urls(obj)):
        if u in bl:
            errs.append(f"image {u} was deleted by the owner for poor quality (BLOCKED_IMAGES.md); pick another")
            continue
        if "images.unsplash.com" in u:
            q = parse_qs(urlparse(u).query)
            w = int((q.get("w") or ["0"])[0] or 0)
            if w < 1600:
                errs.append(f"Unsplash image too small/soft (w={w or 'none'}): use urls.raw + &w=2000&q=85&fm=jpg&fit=max -> {u[:90]}")
        elif "/wp-content/uploads/" in u:
            path = urlparse(u).path
            if LOW_NAMES.search(path):
                errs.append(f"low-quality upload name (screenshot/generic): {path}; use a proper full-size photo")
            m = RESIZED.search(path)
            if m and int(m.group(1)) < 1200:
                errs.append(f"resized copy {m.group(1)}x{m.group(2)} used: {path}; use the full-size Media Library file")
    return errs
