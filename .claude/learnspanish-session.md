# LearnSpanish — izvod sesije (ažurirano 2026-12-20)

Aplikacija za učenje španskog vokabulara za govornike srpskog: 200 oblasti iz svakodnevnog života, po 50 pojmova sa rečenicama, po jedna priča sa prevodom na hover, pretraga, praćenje napretka po korisniku. Napravljena kao kopija aplikacije LearnRussian (`~/projects/learnrussian`), sa istom strukturom, pa je tamošnja dokumentacija (`.claude/learnrussian-session.md`, `README.md`) dobra referenca za sve što ovde nije posebno navedeno. Zajednički priručnik: `~/projects/radni-tokovi-i-alati.md`.

> **Status: LIVE na https://learnspanish-mfmp.onrender.com** (Render Free + TiDB Starter) od 2026-12-20. Postavljeni: Google i Facebook prijava (deljeni sa LearnRussian), Brevo SMTP. Redirect ka Googleu/Facebooku proveren curl-om.
>
> **Preostalo:** pravi login Googleom i Facebookom u browseru, probni reset-mejl (Brevo *Logs*), instalacija PWA na telefonu, vizuelna provera mobilnog prikaza, pregled španskog teksta od strane izvornog govornika.
>
> **Jezik:** sve se piše **ekavicom** (globalni `~/.claude/CLAUDE.md`).

## Pristup

- App: http://localhost:8050 · Mailpit http://localhost:8165 · Vite `5213` · MySQL `127.0.0.1:3350` (`sail` / `password`, baza `laravel`) · Redis `6350`
- Test nalog (seed): `test@example.com` / `password`
- Sa Windows strane: `wsl -d Ubuntu --cd /home/nikola/projects/learnspanish -- vendor/bin/sail ...` (složene naredbe sa navodnicima: `.sh` fajl u scratchpadu pa `wsl -d Ubuntu -- bash /mnt/c/.../skripta.sh`)
- Git: grana `main`, remote `origin` = https://github.com/laraveltest1912974/learnspanish (javan). Push na `main` pokreće Render Auto-Deploy.
- `.env.example` ima iste portove (8050…); lokalni `.env` ima prazne `GOOGLE_*`/`FACEBOOK_*` (za lokalni login treba ih popuniti iz `learnrussian/.env`).

## Komande

```bash
vendor/bin/sail up -d
vendor/bin/sail artisan migrate:fresh --seed          # reset + sadržaj + test nalog
vendor/bin/sail artisan db:seed --class=ContentSeeder # samo osveži sadržaj (čuva napredak korisnika)
vendor/bin/sail artisan test --compact                # 115 testova, nekoliko minuta
vendor/bin/sail bin pint --dirty --format agent
vendor/bin/sail npm run build
```

## Stack i odluke

- Laravel 13, PHP 8.5, Sail (MySQL, Redis, Mailpit), Breeze + Blade, Tailwind v4, Alpine.js, PHPUnit, Socialite, Boost.
- Interfejs dvojezičan (SR/EN) kroz `__()` + `lang/sr.json`, podrazumevano srpski (`APP_LOCALE=sr`).
- Tema svetla/tamna, brend crvena; admin uloga ne postoji.

## Šta je prilagođeno u odnosu na LearnRussian

- Kolone i polja: `russian` → `spanish`, `name_ru` → `name_es`, `title_ru` → `title_es`; u JS/Blade `word.ru` → `word.es`; `lang="es"`, govor `es-ES`, `window.speakSpanish`.
- `StoryMarkupParser::normalize`: mala slova i uklanjanje vodećeg člana; akcenti ostaju. `TopicSearch::normalize` uklanja akcente i `ñ`.
- U pričama su članovi i predlozi tokeni, sa prevodom „—“ kada na srpskom nemaju pandan.
- Logo „Ñ“ (sidebar, prijava, offline stranica) i PWA ikone (crveni gradijent); ikone su pravljene PHP GD skriptom (obrisana). SW keš `learnspanish-v1`.
- `lang/sr.json`: ruski → španski; sličice oblasti kopirane iz `learnrussian/public/images/topics/` (iste slug oznake).
- Testovi: ćirilični primeri zamenjeni španskim, `ContentSeederTest` traži latinicu u španskom polju, dodat test za člane u `normalize`.

## Sadržaj: 200 oblasti, 10 000 pojmova, 200 priča

Isti popis i redosled kao kod ruskog (`database/data/topics/NN-slug.json`, `NN` = 01–200; spisak oblasti vidi u `learnrussian-session.md`). Prva je La casa, poslednja (200) El automovilismo. Sledeći broj za novu oblast je 201. Redosled = prirodan redosled fajlova (`SORT_NATURAL`). Španski tekst nije pregledao izvorni govornik; srpski i engleski primeri su preuzeti iz ruske aplikacije, pa neke rečenice prate rusku temu (npr. „rublja“, „Moskva“).

### Generator sadržaja (alati u `.claude/`, za razliku od ruskog su u repou)

Pravila: 50 pojmova po oblasti (`es|sr|en|rečenica es|rečenica sr|rečenica en`), imenice sa članom, svaka reč priče kao token `reč{sr|lemma|en}`, članovi `la{—|el|the}`, najmanje 12 povezanih pojmova, ekavica u srpskom.

1. `python3 .claude/lite_tools.py prep OD DO` ispisuje srpske i engleske pojmove iz ruskog JSON-a (`indeks|sr|en|en rečenica`), plus naslov i opis.
2. Španski deo se piše u `.lite` fajl: zaglavlje `name_es` / `story_es`, `---words` (50 redova `španska reč sa članom|španska rečenica`), `---story` (paragrafi sa tokenima).
3. `lite_tools.py convert` pravi izvorni `.txt` (glose iz tokena, iz pojmova oblasti ili iz `.claude/lexicon.tsv`; `lite_tools.py add "oblik|sr|lemma|en"` dopunjuje rečnik), a `build_topics.py` proverava i piše JSON.
4. Česte greške koje validacija hvata: broj pojmova različit od 50, duplikat posle skidanja člana (`el policía` / `la policía`, `la mañana` / `mañana`, `el dulce` / `dulce`), priča sa manje od 12 povezanih pojmova (za izraze od više reči lemma mora biti ceo izraz, npr. `por{ujutru|por la mañana|…}`), ćirilica u srpskim glosama.
5. Gotove oblasti idu u `database/data/topics` (+ `en/`); izvorni `.txt`/`.lite` fajlovi nisu u repou, izvor istine je JSON.

## Zamke

- **Seeder mora u pozadini** (`deploy/start.sh`, `( ... ) &`): prvo učitavanje 200 oblasti u TiDB preko mreže traje mnogo minuta i sinhrono je probilo Renderov limit od 15 min za otvaranje porta („Port scan timeout reached“, prvi deploy pao, popravljeno commit-om `964cf80`). Transakcija je po temi, pa se prekinuto učitavanje nastavlja.
- **Render Blueprint ne pravi prazne `sync: false` promenljive** (`GOOGLE_*`, `FACEBOOK_*`, `MAIL_USERNAME/PASSWORD/FROM_ADDRESS`): dodaju se ručno (Environment → Edit → Add variable → Save, rebuild, and deploy). Posle izmene proveriti redirect: `curl -s -o /dev/null -w "%{redirect_url}" https://learnspanish-mfmp.onrender.com/auth/google/redirect` mora sadržati `client_id`.
- **Render polja za env:** običan `ctrl+a` + kucanje nije menjalo vrednost (`APP_URL` se dopisao); radi JS `focus()` + `select()` pa kucanje. „Add variable“, pa Tab sa ključa na vrednost.
- **Meta čuvanje:** prvi „Save Changes“ vratio opštu grešku; osvežiti stranicu, ponoviti URI, sačuvati („Changes saved“). Na `developers.facebook.com` snimci ekrana nisu dozvoljeni.
- **Koordinate:** viewport 1920, screenshot okvir 1568 — koristiti `find`/JS klik umesto koordinata.
- **Render adresa ima sufiks** (`learnspanish-mfmp`), pa `APP_URL` mora biti tačno `https://learnspanish-mfmp.onrender.com`.
- Skripte u scratchpadu: `check.sh` (curl `/up /login /privacy /manifest.webmanifest /offline.html`), `envclip.sh VAR` (kopira promenljivu iz `learnrussian/.env` u clipboard, ispisuje samo dužinu).

## Postavka na internet

- **Live:** https://learnspanish-mfmp.onrender.com — Render Free, Frankfurt, servis `srv-dcjqrjjncjis73asvc60` (https://dashboard.render.com/web/srv-dcjqrjjncjis73asvc60), Blueprint `exs-dcjqpnbncjis73aspk5g`, Auto-Deploy na svaki push u `main`. Nalog je vezan za Google nalog *Laravel Test* (*My Workspace*).
- **Repo:** https://github.com/laraveltest1912974/learnspanish (javan). U repou: `Dockerfile`, `.dockerignore`, `deploy/`, `render.yaml`, `.env.production.example`, `trustProxies(at: '*')`, javna `/privacy`.
- **TiDB Cloud:** Starter klaster `learnspanish` (`10157052758376483009`), nalog xsaero@gmail.com (org Nikola's Org), baza `learnspanish`, host `gateway01.eu-central-1.prod.aws.tidbcloud.com`, port 4000, korisnik `27p6HDqfvNCUXCT.root`, TLS preko `MYSQL_ATTR_SSL_CA`. Lozinka je samo u Renderu.
- **Provera posle deploya:** `/up`, `/login`, `/privacy`, `/offline.html` = 200, manifest `application/manifest+json`; u bazi 200 tema / 10 000 reči / 200 priča.
- **Google OAuth (2026-12-20):** koristi se ISTI klijent kao LearnRussian (projekat `learnrussian-514912`; novi projekat nije mogao zbog limita). Dodati redirect URI-ji `https://learnspanish-mfmp.onrender.com/auth/google/callback` i `http://localhost:8050/auth/google/callback`. Režim *Testing*, test korisnik xsaero@gmail.com. `GOOGLE_*` u Renderu (secret kroz clipboard).
- **Facebook OAuth (2026-12-20):** ISTA Meta aplikacija *LearnRussian* (App ID `1495282665899649`, Development). Dodat `https://learnspanish-mfmp.onrender.com/auth/facebook/callback`. `FACEBOOK_*` u Renderu.
- **Posledice deljenja:** ekran pristanka kaže „LearnRussian“, test korisnici/uloge su zajednički, rotacija secreta pogađa obe aplikacije. Kasnije se može razdvojiti.
- **Brevo SMTP:** isti nalog kao ostale aplikacije; login `bcc0cb001@smtp-brevo.com`, novi SMTP ključ `learnspanish` (bez isteka; ukida se posle 90 dana neaktivnosti; generisanje traži kod poslat na mejl, ključ se prikazuje jednom). `MAIL_HOST=smtp-relay.brevo.com`, `MAIL_PORT=2525` (587/465/25 blokirani na Renderu). `MAIL_FROM_ADDRESS=laraveltest1912974@gmail.com` (adresa nije proverena u Brevo *Senders*). Dnevni limit od 300 mejlova deli se sa ostalim aplikacijama. `MAIL_USERNAME/PASSWORD/FROM_ADDRESS` su u Renderu.
- **PWA:** manifest, `sw.js` (`learnspanish-v1`), offline stranica i ikone postoje i prolaze `PwaTest`.

## Nije urađeno / naredni koraci

1. Pravi login Googleom (xsaero@gmail.com) i Facebookom na produkciji; probni reset lozinke i potvrda u Brevo *Logs* (proveriti i da je pošiljalac prihvaćen).
2. Pregled španskog teksta od strane izvornog govornika; ispravka srpskih/engleskih rečenica koje prate rusku temu.
3. Instalacija PWA na telefonu; vizuelna provera mobilnog prikaza i tamne teme.
4. Po želji: razdvojiti Google projekat i Meta aplikaciju za LearnSpanish.
5. Ideje (kao kod ruskog): isticanje pogotka u pretrazi, spaced repetition, niz dana učenja, kviz sr → es, admin za sadržaj.
