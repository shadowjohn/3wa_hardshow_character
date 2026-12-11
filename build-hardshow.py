#!/usr/bin/env python3
"""Build a CSS-only rare CJK webfont from CNS 11643 TW-Sung TTF files."""
import argparse
from collections import defaultdict
from concurrent.futures import ProcessPoolExecutor
from hashlib import sha256
from pathlib import Path
from fontTools import subset
from fontTools.ttLib import TTFont

def rare(cp):
    return (
        0x3400 <= cp <= 0x4dbf or 0xe000 <= cp <= 0xfaff or
        0x20000 <= cp <= 0x323af or 0xf0000 <= cp <= 0xffffd or
        0x100000 <= cp <= 0x10fffd
    )

def ranges(cps):
    spans = []
    for cp in sorted(cps):
        if spans and cp == spans[-1][1] + 1:
            spans[-1][1] = cp
        else:
            spans.append([cp, cp])
    return ', '.join(f'U+{a:X}' if a == b else f'U+{a:X}-{b:X}' for a, b in spans)

def make(job):
    src, label, cps, out = job
    options = subset.Options()
    options.recalc_timestamp = False
    options.name_IDs = ['*']
    options.name_languages = ['*']
    options.canonical_order = True
    options.hinting = True
    with TTFont(src, lazy=True, recalcTimestamp=False) as font:
        s = subset.Subsetter(options=options)
        s.populate(unicodes=cps)
        s.subset(font)
        font['name'].removeNames(nameID=6)
        for lang in (0x409, 0x404):
            for nameid in (1, 3, 4, 6, 16, 21):
                font['name'].removeNames(nameID=nameid)
        for nameid in (1, 3, 4, 6, 16, 21):
            font['name'].setName(f'3WA-Hardshow-{label}',nameid,3,1,0x409)
        font.flavor = 'woff2'
        tmp = out / (label + '.build')
        font.save(tmp)
    with TTFont(tmp, lazy=True) as built:
        assert set(built.getBestCmap()) == set(cps), label
    name = label + '-' + sha256(tmp.read_bytes()).hexdigest()[:12] + '.woff2'
    tmp.replace(out / name)
    return ('@font-face {\n  font-family: "3WA Hardshow";\n'
            f'  src: url("fonts/{name}") format("woff2");\n'
            '  font-display: swap;\n'
            f'  unicode-range: {ranges(cps)};\n}}\n')

def main():
    p = argparse.ArgumentParser(description=__doc__)
    p.add_argument('--out', type=Path, required=True)
    p.add_argument('fonts', nargs='+', type=Path)
    a = p.parse_args()
    out = a.out / 'fonts'
    out.mkdir(parents=True, exist_ok=True)
    seen = set()
    jobs = []
    featured = {0xf91e1, 0x3402, 0x20bb7, 0x20d45, 0x210c1, 0x2a6a5}
    for source in a.fonts:
        with TTFont(source,lazy=True) as original:
            assert original['OS/2'].fsType & 0x0102 == 0, source
            cmap = original.getBestCmap()
            selected = {cp for cp, name in cmap.items() if rare(cp) and name != '.notdef'} - seen
        seen.update(selected)
        buckets = defaultdict(list)
        for cp in sorted(selected):
            buckets['sample' if cp in featured else f'{cp//1024:03x}'].append(cp)
        prefix = source.stem.lower().replace('tw-sung','sung').replace('-98_1','')
        jobs.extend((source, f'{prefix}-{label}', cps, out) for label, cps in buckets.items())
    assert featured <= seen, [hex(c) for c in featured - seen]
    assert all(not rare(cp) for cp in (ord('A'),0x4e2d,0x6587))
    with ProcessPoolExecutor(max_workers=5) as pool:
        result = list(pool.map(make, jobs))
    head = '/* 3WA Hardshow. Source: CNS11643 / Ministry of Digital Affairs. See font-license.txt. */\n'
    fallback = '.hardshow { font-family: "3WA Hardshow", var(--hardshow-fallback, system-ui), sans-serif; }\n'
    (a.out/'hardshow.css').write_text(head + '\n'.join(result) + '\n' + fallback, encoding='utf-8')
    print(f'{len(seen)} codepoints in {len(jobs)} WOFF2 files')

if __name__ == '__main__':
    main()