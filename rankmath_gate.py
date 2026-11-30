"""Rank Math score gate (owner rule, 30 Nov 2026: every post must score 96+ in Rank Math).

The other validate.py checks already cover most Rank Math tests (keyword placement, density,
links, images, FAQ, title length). Posts kept landing on 90-95 because of four tests this file
estimates:
  - SEO title has a number            (1 point)
  - SEO title has a power word        (1 point)
  - SEO title has positive/negative sentiment (1 point)
  - content length: 2,500+ words = full 8 points; 2,000-2,499 loses 3; 1,600-1,999 loses 4.
A post may lose at most 4 points in total, so it scores 96 or more.

Power words: only words confirmed to be in Rank Math's own power word list (checked in the
site's editor on 30 Nov 2026). Sentiment: AFINN-165, the word list Rank Math's analyzer uses
(rankmath_afinn.txt).
"""
import os
import re

POWER_WORDS = (
    "best complete ultimate essential proven simple easy amazing perfect budget affordable honest "
    "authentic breathtaking unforgettable insider secret secrets expert stunning incredible epic "
    "remarkable spectacular surprising quick practical genuine rare hidden wild magical legendary "
    "luxury exclusive free cheap unique beautiful brilliant comprehensive definitive effortless "
    "exciting famous fascinating fun greatest helpful important inspiring jaw-dropping memorable "
    "outstanding powerful priceless sensational special successful superb thrilling tested valuable "
    "wonderful worst avoid warning beware safe calm quiet cool bold bright clear confident "
    "comfortable convenient certain bonus bargain always never new"
).split()

_AFINN = None


def _afinn():
    global _AFINN
    if _AFINN is None:
        _AFINN = {}
        path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "rankmath_afinn.txt")
        with open(path, encoding="utf-8") as f:
            for line in f:
                w, _, s = line.rstrip("\n").rpartition("\t")
                if w and " " not in w:
                    _AFINN[w] = int(s)
    return _AFINN


def title_parts(title):
    t = title.lower()
    toks = re.findall(r"[a-z][a-z'-]*", t)
    has_number = bool(re.search(r"\d", title))
    power = [w for w in POWER_WORDS if re.search(r"(?<![a-z])" + re.escape(w) + r"(?![a-z])", t)]
    af = _afinn()
    sentiment = sum(af.get(w, 0) for w in toks)
    return has_number, power, sentiment


def length_loss(wc):
    if wc >= 2500:
        return 0
    if wc >= 2000:
        return 3
    if wc >= 1500:
        return 4
    return 5


def check(meta_title, wc):
    """Return a list of errors (empty when the estimate is 96+)."""
    has_number, power, sentiment = title_parts(meta_title)
    lost, why = 0, []
    if not has_number:
        lost += 1
        why.append("no number in the SEO title (-1)")
    if not power:
        lost += 1
        why.append("no Rank Math power word in the SEO title, e.g. best, essential, honest, practical, "
                   "insider, hidden, unforgettable, affordable, complete (-1)")
    if sentiment == 0:
        lost += 1
        why.append("SEO title has no positive or negative word, e.g. best, great, perfect, worth, "
                   "avoid, mistakes (-1)")
    ll = length_loss(wc)
    if ll:
        lost += ll
        why.append(f"{wc} words: Rank Math gives full content-length points only at 2,500+ words (-{ll})")
    if lost > 4:
        return [f"Rank Math estimate {100 - lost}/100, below the owner's 96 minimum: " + "; ".join(why)
                + ". Fix the SEO title first (it is the cheapest fix), then add useful content."]
    return []
