# LearnSpanish

LearnSpanish je aplikacija za učenje španskog vokabulara za govornike srpskog, izrađena u Laravelu. To je kopija aplikacije LearnRussian (`~/projects/learnrussian`) sa istom funkcionalnošću: reči se uče kroz situacije iz stvarnog života, svaka oblast ima pojmove sa primerima rečenica, kratku priču i sličicu. Interfejs i prevodi su dvojezični (srpski/engleski), a aplikacija radi i kao PWA.

**Status:** lokalno radi na http://localhost:8050. Još nije postavljena na internet (nema GitHub repozitorijuma, Render servisa ni baze), a prijava preko Googlea i Facebooka čeka nove ključeve.

## Sadržaj

Ima **200 oblasti po 50 pojmova** (10 000 pojmova, 200 priča). Lista oblasti, redosled i slug oznake isti su kao u ruskoj aplikaciji (od kuće i kuhinje do automobilizma), a srpski i engleski prevodi su preuzeti iz nje; španski su reči, rečenice i priče. Španski tekst nije pregledao izvorni govornik.

Razlike u odnosu na ruski:
- **Nema posebnih oznaka za naglasak.** Španski ima pisane akcente (á, é, í, ó, ú, ñ), koji su deo reči i ne uklanjaju se.
- **Imenice sa članom** (`la casa`, `el piso`). U pričama se prepoznaju i bez člana: `StoryMarkupParser::normalize` uklanja vodeći član (`el, la, los, las, un, una`) i velika slova, ali čuva akcente (`esta` i `está` su različite reči).
- **Članovi u pričama** imaju prevod „—“ (na srpskom nemaju pandan), na engleskom „the“.
- **Izgovor** koristi govor ugrađen u browser (`es-ES`). Ako uređaj nema španski glas, na kartici se pojavljuje poruka.
- **Pretraga** ignoriše velika slova, akcente i `ñ` (`cancion` pronalazi `canción`).
- **Sličice oblasti** su iste kao u ruskoj aplikaciji (iste teme, iste slug oznake), pa se kopiraju iz `learnrussian/public/images/topics/`.

## Pokretanje

```bash
cd ~/projects/learnspanish
vendor/bin/sail up -d
vendor/bin/sail artisan migrate --seed          # učitava oblasti (ContentSeeder) i pravi test nalog
vendor/bin/sail npm run build                   # ili: vendor/bin/sail npm run dev
```

Portovi (različiti od ostalih projekata): aplikacija `8050`, Vite `5213`, MySQL `3350`, Redis `6350`, Mailpit `1165` / `8165`.

## Kako se dodaje sadržaj

Svih 200 oblasti je gotovo, pa nov sadržaj treba samo za izmene ili dodatne oblasti. Postupak je bio: `.claude/lite_tools.py` iz ruskog JSON-a izvuče srpske i engleske pojmove (`prep`), španski deo se piše u kratkom `.lite` formatu (reč, rečenica, priča), a `convert` pravi izvorni `.txt` (glose reči u priči se dopunjuju iz `.claude/lexicon.tsv`).

Izvorni fajlovi oblasti su tekstualni (format je opisan na vrhu `.claude/build_topics.py`). Skripta ih proveri (50 pojmova, 6 polja, bez ćirilice, svaka reč priče mora biti token, najmanje 12 povezanih pojmova) i pravi `database/data/topics/NN-slug.json` plus `en/NN-slug.json`:

```bash
python3 .claude/build_topics.py IZVORI_DIR                       # samo provera
python3 .claude/build_topics.py IZVORI_DIR database/data/topics  # provera i pisanje JSON-a
vendor/bin/sail artisan db:seed --class=ContentSeeder --force
```

Sličica oblasti je `public/images/topics/<slug>.svg` (320×200). Sledeći broj za novu oblast je 201.

## Testovi

`vendor/bin/sail artisan test --compact` (115 testova). `ContentSeederTest` proverava kvalitet svih oblasti u `database/data/topics`.

## Šta još treba

1. GitHub repozitorijum, Render servis i TiDB baza (isti recept kao za LearnRussian, vidi `~/projects/radni-tokovi-i-alati.md`).
2. Novi OAuth klijenti za Google i Facebook i novi Brevo podaci (ne koristiti ključeve ruske aplikacije).
3. Pregled španskog teksta od strane izvornog govornika (neke rečenice prate rusku temu, jer su srpski i engleski prevodi preuzeti iz ruske aplikacije).
