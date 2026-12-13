"""
Fixit Remote sənədləri saytda: məxfilik siyasəti, lisenziya müqaviləsi və
istifadəçi təlimatı.

Mənbə Fixit-Remote reposundadır (Markdown, üç dil):

    docs/legal/privacy-policy.az.md, privacy-policy.md, privacy-policy.ru.md
    docs/legal/eula.az.md, eula.md, eula.ru.md
    docs/guide/user-guide.az.md, user-guide.md, user-guide.ru.md

Bu skript onları HTML parçalarına çevirir (fixit-theme/inc/remote-docs/) və
təlimatın ekran şəkillərini WebP kimi temaya qoyur
(fixit-theme/assets/img/remote-guide/<dil>/). Şablonlar
(template-remote-privacy.php, template-remote-eula.php,
template-remote-user-guide.php) bu parçaları dilə görə göstərir.

    python tools/remote-docs.py --shots C:\\temp\\guide-shots

--shots: Fixit-Remote\\scripts\\guide-shots.ps1-in çıxış qovluğu. Verilməsə,
yalnız mətnlər yenilənir.

Mətn dəyişəndə skripti yenidən işlədin, sonra versiyanı artırıb reliz edin.
"""

import argparse
import html
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
THEME = os.path.join(HERE, '..', 'fixit-theme')
OUT = os.path.join(THEME, 'inc', 'remote-docs')
IMG = os.path.join(THEME, 'assets', 'img', 'remote-guide')

LANG_FILES = {'az': '{}.az.md', 'en': '{}.md', 'ru': '{}.ru.md'}
DOCS = {
    'privacy': ('legal', 'privacy-policy'),
    'license': ('legal', 'eula'),
    'guide': ('guide', 'user-guide'),
}


def slug(text, used):
    base = re.sub(r'[^0-9a-zA-Z\u0400-\u04ff\u00c0-\u024f]+', '-', text.lower()).strip('-') or 'b'
    m = re.match(r'^(\d+)', text)
    if m:
        base = 's' + m.group(1)
    name, n = base, 2
    while name in used:
        name = '{}-{}'.format(base, n)
        n += 1
    used.add(name)
    return name


def inline(text):
    out = html.escape(text, quote=False)
    out = re.sub(r'\*\*(.+?)\*\*', r'<strong>\1</strong>', out)
    out = re.sub(r'\[([^\]]+)\]\((https?://[^)\s]+)\)', r'<a href="\2">\1</a>', out)
    # Bare addresses and e-mails become links (not inside an existing tag).
    out = re.sub(r'(?<![">/])(https://[^\s<)]+[^\s<).,;:])', r'<a href="\1">\1</a>', out)
    out = re.sub(r'(?<![\w.:>/-])([\w.+-]+@[\w-]+\.[\w.]+\w)', r'<a href="mailto:\1">\1</a>', out)
    return out


def convert(md, lang, shots):
    """Markdown → HTML. Returns (title, lead, html, toc)."""
    lines = md.replace('\r\n', '\n').split('\n')
    title = ''
    lead = ''
    parts, toc, used = [], [], set()
    para, items, list_tag, table = [], [], None, []

    def flush():
        nonlocal para, items, list_tag, table
        if para:
            parts.append('<p>' + inline(' '.join(para)) + '</p>')
            para = []
        if items:
            parts.append('<{0}>{1}</{0}>'.format(list_tag, ''.join('<li>' + inline(i) + '</li>' for i in items)))
            items, list_tag = [], None
        if table:
            rows = [r for r in table if not re.match(r'^\|\s*-', r)]
            cells = [[c.strip() for c in r.strip().strip('|').split('|')] for r in rows]
            head = ''.join('<th>' + inline(c) + '</th>' for c in cells[0])
            body = ''.join('<tr>' + ''.join('<td>' + inline(c) + '</td>' for c in r) + '</tr>' for r in cells[1:])
            parts.append('<div class="doc-table"><table><thead><tr>{}</tr></thead><tbody>{}</tbody></table></div>'.format(head, body))
            table = []

    for line in lines:
        s = line.rstrip()
        if not s.strip():
            flush()
            continue
        if s.startswith('# '):
            flush()
            title = s[2:].strip()
            continue
        m = re.match(r'^(#{2,3}) (.+)$', s)
        if m:
            flush()
            level = len(m.group(1))
            text = m.group(2).strip()
            anchor = slug(text, used)
            if level == 2:
                toc.append((anchor, text))
            parts.append('<h{0} id="{1}">{2}</h{0}>'.format(level, anchor, inline(text)))
            continue
        m = re.match(r'^!\[([^\]]*)\]\(([\w.-]+)\)$', s.strip())
        if m:
            flush()
            alt, name = m.group(1), m.group(2)
            size = shots.get((lang, name))
            dims = ' width="{}" height="{}"'.format(*size) if size else ''
            parts.append(
                '<figure class="doc-shot"><img src="{{{{IMG}}}}/{lang}/{name}.webp" alt="{alt}"{dims} '
                'loading="lazy" decoding="async"><figcaption>{cap}</figcaption></figure>'.format(
                    lang=lang, name=name, alt=html.escape(alt), dims=dims, cap=html.escape(alt)))
            continue
        if s.startswith('|'):
            if para or items:
                flush()
            table.append(s)
            continue
        m = re.match(r'^(\s*)(?:[-*]|(\d+)\.) (.+)$', s)
        if m:
            tag = 'ol' if m.group(2) else 'ul'
            if para or table or (items and list_tag != tag):
                flush()
            list_tag = tag
            items.append(m.group(3).strip())
            continue
        if items and line.startswith('  '):
            items[-1] += ' ' + s.strip()
            continue
        if items or table:
            flush()
        para.append(s.strip())
    flush()

    # The first paragraph (date or introduction) goes into the page header.
    if parts and parts[0].startswith('<p>'):
        lead = re.sub(r'^<p>|</p>$', '', parts.pop(0))
    return title, lead, '\n'.join(parts), toc


def build_shots(src):
    from PIL import Image
    sizes = {}
    for lang in ('az', 'en', 'ru'):
        folder = os.path.join(src, lang)
        if not os.path.isdir(folder):
            continue
        dest = os.path.join(IMG, lang)
        os.makedirs(dest, exist_ok=True)
        for name in sorted(os.listdir(folder)):
            if not name.lower().endswith('.png'):
                continue
            img = Image.open(os.path.join(folder, name)).convert('RGB')
            if img.width > 1000:
                img = img.resize((1000, round(img.height * 1000 / img.width)), Image.LANCZOS)
            stem = name[:-4]
            img.save(os.path.join(dest, stem + '.webp'), 'WEBP', quality=86, method=6)
            sizes[(lang, stem)] = img.size
    return sizes


def existing_sizes():
    sizes = {}
    try:
        from PIL import Image
    except ImportError:
        return sizes
    for lang in ('az', 'en', 'ru'):
        folder = os.path.join(IMG, lang)
        if not os.path.isdir(folder):
            continue
        for name in os.listdir(folder):
            if name.endswith('.webp'):
                with Image.open(os.path.join(folder, name)) as img:
                    sizes[(lang, name[:-5])] = img.size
    return sizes


def php_string(value):
    return "'" + value.replace('\\', '\\\\').replace("'", "\\'") + "'"


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--repo', default=r'C:\Fixit-Remote')
    ap.add_argument('--shots', default='')
    args = ap.parse_args()

    shots = build_shots(args.shots) if args.shots else {}
    if not shots:
        shots = existing_sizes()

    os.makedirs(OUT, exist_ok=True)
    meta = []
    for key, (folder, stem) in DOCS.items():
        for lang, pattern in LANG_FILES.items():
            path = os.path.join(args.repo, 'docs', folder, pattern.format(stem))
            with open(path, encoding='utf-8') as f:
                title, lead, body, toc = convert(f.read(), lang, shots)
            if '\u2014' in body:
                sys.exit('Long dash in {}'.format(path))
            missing = re.findall(r'\{\{IMG\}\}/(\w+)/([\w.-]+)\.webp', body)
            for l, n in missing:
                if not os.path.exists(os.path.join(IMG, l, n + '.webp')):
                    sys.exit('Missing picture {}/{} ({})'.format(l, n, path))
            with open(os.path.join(OUT, '{}-{}.html'.format(key, lang)), 'w', encoding='utf-8', newline='\n') as f:
                f.write(body + '\n')
            toc_php = 'array(' + ', '.join('array({}, {})'.format(php_string(a), php_string(t)) for a, t in toc) + ')'
            meta.append("\t'{}-{}' => array( 'title' => {}, 'lead' => {}, 'toc' => {} ),".format(
                key, lang, php_string(title), php_string(lead), toc_php))
            print('{}-{}: {} sections'.format(key, lang, len(toc)))

    with open(os.path.join(OUT, 'meta.php'), 'w', encoding='utf-8', newline='\n') as f:
        f.write("<?php\n// GENERATED by tools/remote-docs.py - do not edit by hand.\n"
                "if ( ! defined( 'ABSPATH' ) ) {\n\texit;\n}\nreturn array(\n" + '\n'.join(meta) + '\n);\n')


if __name__ == '__main__':
    main()
