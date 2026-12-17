#!/usr/bin/env python3
"""Turn topic source files (.txt) into the JSON files the ContentSeeder reads.

Usage:
    python3 .claude/build_topics.py SOURCE_DIR              # dry run: validate only
    python3 .claude/build_topics.py SOURCE_DIR OUT_DIR      # validate and write JSON (OUT_DIR = database/data/topics)

Source file NN-name.txt:

    slug: kuca
    name_es: La casa
    name_sr: Kuća
    name_en: The house
    desc_sr: Kratak opis na srpskom
    desc_en: A short description in English
    story_es: Título del cuento
    story_sr: Naslov priče
    story_en: Story title
    ---words
    la casa|kuća|house|Esta es nuestra casa.|Ovo je naša kuća.|This is our house.     (50 lines: es|sr|en|es sentence|sr sentence|en sentence)
    ---story
    Nuestra{naša|nuestro|our} casa{kuća|casa|house} es{je|ser|is} grande{velika|grande|big}.   (word{sr|lemma|en}, lemma may be empty)

Every word of the story must be written as a token, otherwise the seeder test fails. The number in the file name
sets the order of the topics, the file NN-name.txt becomes NN-slug.json (and en/NN-slug.json).
"""
import json
import re
import sys
import unicodedata
from pathlib import Path

WORDS_PER_TOPIC = 50
MIN_LINKED = 12
TOKEN = re.compile(r'([^\W\d_]+(?:-[^\W\d_]+)*)\{([^}]*)\}')
ARTICLE = re.compile(r'^(el|la|los|las|un|una)\s+')
CYRILLIC = re.compile(r'[Ѐ-ӿ]')
HEADER_KEYS = ['slug', 'name_es', 'name_sr', 'name_en', 'desc_sr', 'desc_en', 'story_es', 'story_sr', 'story_en']


def normalize(text):
    return ARTICLE.sub('', unicodedata.normalize('NFC', text).strip().lower())


def parse(path):
    text = unicodedata.normalize('NFC', path.read_text(encoding='utf-8'))
    head, _, rest = text.partition('---words')
    words_part, _, story = rest.partition('---story')
    meta = {}
    for line in head.strip().splitlines():
        key, _, value = line.partition(':')
        meta[key.strip()] = value.strip()
    words = [line.split('|') for line in words_part.strip().splitlines() if line.strip()]
    return meta, words, story.strip()


def story_markup(story):
    """Split the source story into the Spanish/Serbian markup and the English markup."""
    sr_parts, en_parts, offset = [], [], 0
    linked_words = []
    for match in TOKEN.finditer(story):
        plain = story[offset:match.start()]
        sr_parts.append(plain)
        en_parts.append(plain)
        parts = match.group(2).split('|')
        sr, lemma, en = (parts + ['', '', ''])[:3]
        sr_parts.append(match.group(1) + '{' + sr.strip() + ('|' + lemma.strip() if lemma.strip() else '') + '}')
        en_parts.append(match.group(1) + '{' + en.strip() + '}')
        linked_words.append((match.group(1), sr.strip(), lemma.strip(), en.strip()))
        offset = match.end()
    tail = story[offset:]
    sr_parts.append(tail)
    en_parts.append(tail)
    return ''.join(sr_parts), ''.join(en_parts), linked_words, ''.join(story[i:j] for i, j in _gaps(story))


def _gaps(story):
    offset = 0
    for match in TOKEN.finditer(story):
        yield offset, match.start()
        offset = match.end()
    yield offset, len(story)


def validate(path, meta, words, story):
    errors = []
    name = path.name
    for key in HEADER_KEYS:
        if not meta.get(key):
            errors.append(f'{name}: header "{key}" is missing')
    if len(words) != WORDS_PER_TOPIC:
        errors.append(f'{name}: {len(words)} words instead of {WORDS_PER_TOPIC}')
    seen = set()
    for number, fields in enumerate(words, 1):
        if len(fields) != 6:
            errors.append(f'{name}: word line {number} has {len(fields)} fields: {"|".join(fields)[:70]}')
            continue
        if any(not field.strip() for field in fields):
            errors.append(f'{name}: empty field in line {number}: {fields[0]}')
        if any(CYRILLIC.search(field) for field in fields):
            errors.append(f'{name}: Cyrillic letters in line {number}: {fields[0]}')
        if not re.search(r'[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]', fields[0]):
            errors.append(f'{name}: no Latin letters in the Spanish word of line {number}')
        key = normalize(fields[0])
        if key in seen:
            errors.append(f'{name}: duplicate word "{fields[0]}"')
        seen.add(key)

    sr, en, linked, plain = story_markup(story)
    if re.search(r'[^\W\d_]', plain):
        leftovers = sorted(set(re.findall(r'[^\W\d_]+', plain)))[:12]
        errors.append(f'{name}: story words without a token: {", ".join(leftovers)}')
    for spanish, translation, lemma, english in linked:
        if not translation or not english:
            errors.append(f'{name}: empty translation in token "{spanish}"')
    headwords = {normalize(fields[0]) for fields in words if len(fields) == 6}
    linked_headwords = {normalize(lemma or spanish) for spanish, _, lemma, _ in linked} & headwords
    if len(linked_headwords) < MIN_LINKED:
        errors.append(f'{name}: only {len(linked_headwords)} story words link to headwords, {MIN_LINKED} needed')
    return errors, len(linked_headwords), sorted(headwords - linked_headwords)


def build(path):
    meta, words, story = parse(path)
    errors, linked_count, unused = validate(path, meta, words, story)
    if errors:
        return errors, None, linked_count, unused
    sr_text, en_text, _, _ = story_markup(story)
    main = {
        'slug': meta['slug'],
        'name_es': meta['name_es'],
        'name_sr': meta['name_sr'],
        'description': meta['desc_sr'],
        'words': [[w[0], w[1], w[3], w[4]] for w in words],
        'story': {'title_es': meta['story_es'], 'title_sr': meta['story_sr'], 'text': sr_text},
    }
    english = {
        'name': meta['name_en'],
        'description': meta['desc_en'],
        'words': [[w[2], w[5]] for w in words],
        'story': {'title': meta['story_en'], 'text': en_text},
    }
    return [], (main, english), linked_count, unused


def dump(data):
    # Same layout as the existing files: 4 spaces, one word per line.
    return json.dumps(data, ensure_ascii=False, indent=4) + '\n'


def main():
    if len(sys.argv) < 2:
        print(__doc__)
        return 2
    source = Path(sys.argv[1])
    out = Path(sys.argv[2]) if len(sys.argv) > 2 else None
    all_errors = []
    for path in sorted(source.glob('*.txt')):
        errors, result, linked, unused = build(path)
        print(f'{path.name}: linked {linked} headwords' + (f', unused: {", ".join(unused[:8])}' if unused else ''))
        all_errors += errors
        if result and out:
            number = path.name.split('-')[0]
            main_data, english = result
            (out / 'en').mkdir(parents=True, exist_ok=True)
            file_name = f'{number}-{main_data["slug"]}.json'
            (out / file_name).write_text(dump(main_data), encoding='utf-8')
            (out / 'en' / file_name).write_text(dump(english), encoding='utf-8')
            print(f'   wrote {file_name}')
    if all_errors:
        print('ERRORS:')
        print('\n'.join(all_errors))
        return 1
    print('OK')
    return 0


if __name__ == '__main__':
    sys.exit(main())
