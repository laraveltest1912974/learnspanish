# LearnSpanish — izvod sesije (ažurirano 2026-12-17)

Aplikacija za učenje španskog vokabulara za govornike srpskog. Napravljena kao kopija aplikacije LearnRussian (`~/projects/learnrussian`), sa istom strukturom, pa je tamošnja dokumentacija (`.claude/learnrussian-session.md`) dobra referenca za sve što ovde nije posebno navedeno. Zajednički priručnik: `~/projects/radni-tokovi-i-alati.md`.

## Stanje

- Lokalno: http://localhost:8050 (Sail; portovi 8050 / 5213 / 3350 / 6350 / 1165 / 8165).
- **10 oblasti** (500 pojmova, 10 priča). Plan: ista lista tema kao kod ruskog (200).
- Git: lokalni repozitorijum (`main`), bez udaljenog. Render, TiDB, GitHub, OAuth i Brevo nisu podešeni.
- 115 testova prolazi, Pint čist.

## Šta je prilagođeno u odnosu na LearnRussian

- Kolone i polja: `russian` → `spanish`, `name_ru` → `name_es`, `title_ru` → `title_es`; u JS/Blade `word.ru` → `word.es`; `lang="es"`, govor `es-ES`, `window.speakSpanish`.
- `StoryMarkupParser::normalize`: mala slova i uklanjanje vodećeg člana; akcenti ostaju. `TopicSearch::normalize` i dalje uklanja akcente i `ñ`.
- U pričama su članovi i predlozi tokeni, sa prevodom „—“ kada na srpskom nemaju pandan.
- Logo „Ñ“ (sidebar, prijava, offline stranica) i PWA ikone (crveni gradijent kao kod ruskog); ikone su pravljene PHP GD skriptom (obrisana).
- `lang/sr.json`: ruski → španski; sličice oblasti se kopiraju iz `learnrussian/public/images/topics/` (iste slug oznake).
- Testovi: ćirilični primeri zamenjeni španskim, `ContentSeederTest` traži latinicu u španskom polju, dodat test za člane u `normalize`.

## Generator sadržaja

`.claude/build_topics.py` je u repozitorijumu (kod ruske aplikacije je bio samo u privremenom folderu i izgubio se). Format izvornog fajla, validacija i komande su opisani na vrhu skripte i u README. Izvorni `.txt` fajlovi su se pisali u privremenom folderu sesije i nisu u repozitorijumu, pa je izvor istine JSON u `database/data/topics`.

Pravila za pisanje: 50 pojmova po oblasti (`es|sr|en|rečenica es|rečenica sr|rečenica en`), imenice sa članom, svaka reč priče kao token `reč{sr|lemma|en}`, članovi `la{—|el|the}`, najmanje 12 povezanih pojmova, ekavica u srpskom.

## Oblasti

- **1–10:** La casa, La cocina, La tienda, El camping, La familia, La ciudad y el transporte, El restaurante, La salud, El trabajo, El viaje.

## Sledeći koraci

1. Oblasti 11–200 (iste teme kao u ruskoj aplikaciji, istim redosledom, da se mogu preuzeti sličice).
2. Postavka na internet (GitHub, Render, TiDB, OAuth, Brevo) tek kad korisnik odluči.
3. Pregled španskog teksta od strane izvornog govornika.
