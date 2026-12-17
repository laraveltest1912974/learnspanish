#!/usr/bin/env python3
"""Helpers for writing the Spanish topics quickly, reusing the Serbian and English texts of LearnRussian.

    python3 .claude/lite_tools.py prep FROM TO
        Print, for topics FROM..TO of the Russian app, the compact list to translate:
        "index|serbian word|english word|english sentence".

    python3 .claude/lite_tools.py convert LITE_DIR SOURCE_DIR
        Turn "lite" files (NN-name.lite) into full source files (NN-name.txt) for build_topics.py.

    python3 .claude/lite_tools.py seed SOURCE_DIR
    python3 .claude/lite_tools.py add "form|sr|lemma|en" ...   (add glosses to the lexicon)
        Add the glossed words of existing source files to the lexicon.

A lite file only has the Spanish parts:

    name_es: La cocina
    story_es: Título del cuento
    ---words
    la nevera|La leche está en la nevera.          (50 lines, same order as the Russian topic)
    ---story
    Mamá cocina{kuhinja|cocinar|cooks} en la cocina.   (plain Spanish text)

Serbian and English names, descriptions, word translations and sentence translations are taken from the Russian
topic with the same number (index by index). In the story every word needs a gloss: it is taken from the topic's
words, then from the lexicon (.claude/lexicon.tsv, grows by itself), or written inline as word{sr|lemma|en}.
Spanish words are matched case-insensitively and without a leading article.
"""
import json
import re
import sys
import unicodedata
from pathlib import Path

RUSSIAN = Path.home() / 'projects/learnrussian/database/data/topics'
HERE = Path(__file__).resolve().parent
LEXICON = HERE / 'lexicon.tsv'
WORD = re.compile(r'([^\W\d_]+(?:-[^\W\d_]+)*)(\{[^}]*\})?')
ARTICLE = re.compile(r'^(el|la|los|las|un|una)\s+')


def norm(text):
    return ARTICLE.sub('', unicodedata.normalize('NFC', text).strip().lower())


def first(text):
    return re.split(r'\s*[,;]\s*', text)[0].strip()


def russian_files():
    return {int(p.name.split('-')[0]): p for p in sorted(RUSSIAN.glob('*.json'))}


def load_lexicon():
    lexicon = {}
    if LEXICON.exists():
        for line in LEXICON.read_text(encoding='utf-8').splitlines():
            parts = line.split('\t')
            if len(parts) == 4:
                lexicon[parts[0]] = parts[1:]
    return lexicon


def save_lexicon(lexicon):
    lines = [f'{form}\t' + '\t'.join(values) for form, values in sorted(lexicon.items())]
    LEXICON.write_text('\n'.join(lines) + '\n', encoding='utf-8')


def prep(first_n, last_n):
    files = russian_files()
    for number in range(first_n, last_n + 1):
        path = files[number]
        sr = json.loads(path.read_text(encoding='utf-8'))
        en = json.loads((RUSSIAN / 'en' / path.name).read_text(encoding='utf-8'))
        print(f'## {number} {sr["slug"]} | {en["name"]} | story: {en["story"]["title"]} | {en["description"]}')
        for i, (word, e) in enumerate(zip(sr['words'], en['words']), 1):
            print(f'{i}|{first(word[1])}|{first(e[0])}|{e[1]}')


def parse_lite(path):
    text = unicodedata.normalize('NFC', path.read_text(encoding='utf-8'))
    head, _, rest = text.partition('---words')
    words_part, _, story = rest.partition('---story')
    meta = dict(line.partition(':')[::2] for line in head.strip().splitlines() if ':' in line)
    meta = {k.strip(): v.strip() for k, v in meta.items()}
    words = [line.split('|', 1) for line in words_part.strip().splitlines() if line.strip()]
    return meta, words, story.strip()


def convert(lite_dir, source_dir):
    files = russian_files()
    lexicon = load_lexicon()
    errors = []
    for lite in sorted(Path(lite_dir).glob('*.lite')):
        number = int(lite.name.split('-')[0])
        sr_data = json.loads(files[number].read_text(encoding='utf-8'))
        en_data = json.loads((RUSSIAN / 'en' / files[number].name).read_text(encoding='utf-8'))
        meta, words, story = parse_lite(lite)

        if len(words) != len(sr_data['words']):
            errors.append(f'{lite.name}: {len(words)} words, the Russian topic has {len(sr_data["words"])}')
            continue
        bad = [w for w in words if len(w) != 2 or not w[0].strip() or not w[1].strip()]
        if bad:
            errors.append(f'{lite.name}: bad word line {bad[0]}')
            continue

        by_headword = {}
        lines = []
        for (spanish, sentence), s, e in zip(words, sr_data['words'], en_data['words']):
            lines.append('|'.join([spanish.strip(), s[1], e[0], sentence.strip(), s[3], e[1]]))
            by_headword[norm(spanish)] = [first(s[1]), norm(spanish), first(e[0])]

        def replace(match):
            form, inline = match.group(1), match.group(2)
            key = form.lower()
            if inline:
                parts = (inline[1:-1].split('|') + ['', '', ''])[:3]
                sr, lemma, en = [p.strip() for p in parts]
                lexicon.setdefault(key, [sr, lemma, en])
                return f'{form}{{{sr}|{lemma}|{en}}}'
            if key in by_headword:
                sr, lemma, en = by_headword[key]
                return f'{form}{{{sr}||{en}}}'
            if key in lexicon:
                sr, lemma, en = lexicon[key]
                return f'{form}{{{sr}|{lemma}|{en}}}'
            errors.append(f'{lite.name}: no gloss for "{form}"')
            return form

        story_text = WORD.sub(replace, story)
        header = [
            f'slug: {sr_data["slug"]}',
            f'name_es: {meta["name_es"]}',
            f'name_sr: {sr_data["name_sr"]}',
            f'name_en: {en_data["name"]}',
            f'desc_sr: {sr_data["description"]}',
            f'desc_en: {en_data["description"]}',
            f'story_es: {meta["story_es"]}',
            f'story_sr: {sr_data["story"]["title_sr"]}',
            f'story_en: {en_data["story"]["title"]}',
        ]
        out = '\n'.join(header + ['---words'] + lines + ['---story', story_text]) + '\n'
        (Path(source_dir) / (lite.stem + '.txt')).write_text(out, encoding='utf-8')
    save_lexicon(lexicon)
    if errors:
        print('CONVERT ERRORS:')
        missing = sorted({e.split('"')[1] for e in errors if 'no gloss' in e})
        print('\n'.join(errors[:40]))
        if missing:
            print('missing forms:', ', '.join(missing))
        return 1
    print('converted OK')
    return 0


def seed(source_dir):
    lexicon = load_lexicon()
    token = re.compile(r'([^\W\d_]+(?:-[^\W\d_]+)*)\{([^}]*)\}')
    for path in Path(source_dir).glob('*.txt'):
        story = unicodedata.normalize('NFC', path.read_text(encoding='utf-8')).partition('---story')[2]
        for form, gloss in token.findall(story):
            parts = (gloss.split('|') + ['', '', ''])[:3]
            lexicon.setdefault(form.lower(), [p.strip() for p in parts])
    save_lexicon(lexicon)
    print(f'lexicon has {len(lexicon)} forms')


if __name__ == '__main__':
    command = sys.argv[1] if len(sys.argv) > 1 else ''
    if command == 'prep':
        prep(int(sys.argv[2]), int(sys.argv[3]))
    elif command == 'convert':
        sys.exit(convert(sys.argv[2], sys.argv[3]))
    elif command == 'add':
        lexicon = load_lexicon()
        for entry in sys.argv[2:]:
            form, sr, lemma, en = (entry.split('|') + ['', '', ''])[:4]
            lexicon[form.strip().lower()] = [sr.strip(), lemma.strip(), en.strip()]
        save_lexicon(lexicon)
        print(f'lexicon has {len(lexicon)} forms')
    elif command == 'seed':
        seed(sys.argv[2])
    else:
        print(__doc__)
