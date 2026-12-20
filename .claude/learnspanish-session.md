# LearnSpanish — izvod sesije (ažurirano 2026-12-17)

Aplikacija za učenje španskog vokabulara za govornike srpskog. Napravljena kao kopija aplikacije LearnRussian (`~/projects/learnrussian`), sa istom strukturom, pa je tamošnja dokumentacija (`.claude/learnrussian-session.md`) dobra referenca za sve što ovde nije posebno navedeno. Zajednički priručnik: `~/projects/radni-tokovi-i-alati.md`.

## Stanje

- Lokalno: http://localhost:8050 (Sail; portovi 8050 / 5213 / 3350 / 6350 / 1165 / 8165).
- **200 oblasti** (10 000 pojmova, 200 priča), iste teme, redosled i sličice kao kod ruskog. Sledeći broj za novu oblast je 201.
- **LIVE (od 2026-12-20): https://learnspanish-mfmp.onrender.com** (Render Free, Frankfurt, servis `srv-dcjqrjjncjis73asvc60`, Blueprint `exs-dcjqpnbncjis73aspk5g`; Auto-Deploy na svaki push u `main`).
- GitHub (javan): https://github.com/laraveltest1912974/learnspanish
- TiDB Cloud: Starter klaster `learnspanish` (`10157052758376483009`, nalog xsaero@gmail.com, org Nikola's Org), baza `learnspanish`, host `gateway01.eu-central-1.prod.aws.tidbcloud.com`, port 4000, korisnik `27p6HDqfvNCUXCT.root`. Lozinka je samo u Renderu (nije u repou).
- Provera posle deploya: `/up`, `/login`, `/privacy`, manifest (`application/manifest+json`) — sve 200; u bazi 200 tema / 10 000 reči / 200 priča.
- **Seeder u `deploy/start.sh` radi u pozadini** (`( ... ) &`): prvo učitavanje svih 200 tema preko mreže traje mnogo minuta i sinhrono je probijalo Renderov limit od 15 min za otvaranje porta (deploy je zato pao jednom). Transakcija je po temi, pa se prekinuto učitavanje nastavlja.
- **Google i Facebook prijava (2026-12-20): koriste ISTI OAuth klijent i Meta aplikaciju kao LearnRussian** (odluka korisnika; Google projekat `learnrussian-514912` je dostigao limit projekata, pa novi nije mogao). U Google klijentu dodate redirect adrese `https://learnspanish-mfmp.onrender.com/auth/google/callback` i `http://localhost:8050/auth/google/callback`, u Meta aplikaciji `https://learnspanish-mfmp.onrender.com/auth/facebook/callback`. `GOOGLE_*`/`FACEBOOK_*` su postavljeni u Renderu (secreti kroz clipboard). Posledice: ekran odobravanja kaže „LearnRussian“, test korisnici/uloge su deljeni (Google *Testing*, Meta *Development*), rotacija secreta pogađa obe aplikacije. Redirect proveren (302 ka Googleu/Facebooku sa tačnim callback adresama); pravi login u browseru još nije testiran.
- **Brevo SMTP (2026-12-20):** isti Brevo nalog kao ostale aplikacije; SMTP login `bcc0cb001@smtp-brevo.com`, novi SMTP ključ `learnspanish` (bez isteka; ističe posle 90 dana neaktivnosti), `MAIL_HOST`/`MAIL_PORT=2525` iz `render.yaml`, `MAIL_FROM_ADDRESS=laraveltest1912974@gmail.com`. `MAIL_USERNAME`/`MAIL_PASSWORD`/`MAIL_FROM_ADDRESS` su u Renderu. Brevo traži verifikaciju kodom na mejl pri generisanju ključa. Deploy prošao; slanje pravog reset-mejla još nije probano. Render ne pravi promenljive koje su `sync: false` i prazne pri Blueprint-u, pa se dodaju ručno (Environment → Edit → Add variable).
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

### Postupak kojim je nastalo 200 oblasti (alati u `.claude/`)

1. `python3 .claude/lite_tools.py prep OD DO` ispisuje za oblasti OD–DO srpske i engleske pojmove iz ruskog JSON-a (`indeks|sr|en|en rečenica`), plus naslov i opis.
2. Španski deo se piše u `.lite` fajl: zaglavlje `name_es` / `story_es`, `---words` (50 redova `španska reč sa članom|španska rečenica`), `---story` (paragrafi sa tokenima `reč{sr|lemma|en}`, članovi `la{—|el|the}`).
3. `lite_tools.py convert` pravi izvorni `.txt` (sr/en polja iz ruskog JSON-a, glose reči u priči iz tokena, iz pojmova oblasti ili iz `.claude/lexicon.tsv`; `lite_tools.py add "oblik|sr|lemma|en"` dopunjuje rečnik), a `build_topics.py` proverava i piše JSON.
4. Česte greške koje validacija hvata: broj pojmova različit od 50, duplikat posle skidanja člana (`el policía` / `la policía`, `la mañana` / `mañana`, `el dulce` / `dulce`), priča sa manje od 12 povezanih pojmova (za izraze od više reči lemma mora biti ceo izraz, npr. `por{ujutru|por la mañana|…}`).
5. Gotove oblasti idu u `database/data/topics` (+ `en/`), sličice se kopiraju iz `learnrussian/public/images/topics/` po slug oznaci.

Napomena o kvalitetu: srpski i engleski primeri su preuzeti iz ruske aplikacije, pa neke rečenice prate rusku temu (npr. „rublja“, „Moskva“); španski tekst nije pregledao izvorni govornik.

## Oblasti

Isti popis i redosled kao kod ruskog (`database/data/topics/NN-slug.json`, `NN` = 01–200): prvih deset su La casa, La cocina, La tienda, El camping, La familia, La ciudad y el transporte, El restaurante, La salud, El trabajo, El viaje; poslednja (200) je El automovilismo.

## Sledeći koraci

1. Google i Facebook prijava (novi OAuth klijenti, redirect `https://learnspanish-mfmp.onrender.com/auth/{google,facebook}/callback`) i Brevo SMTP (port 2525, poseban SMTP login) — tek kad korisnik odluči.
2. Pregled španskog teksta od strane izvornog govornika.
