# LearnSpanish

LearnSpanish je aplikacija za učenje španskog vokabulara za govornike srpskog, izrađena u Laravelu. Nastala je kao kopija aplikacije [LearnRussian](https://github.com/laraveltest1912974/learnrussian) sa istom funkcionalnošću i istim temama. Reči se uče kroz situacije iz stvarnog života: 200 oblasti (kuća, kuhinja, prodavnica, kamp, vreme, metro, bolnica, svemir, moda, banja…), svaka sa 50 pojmova (ukupno 10000), primerima rečenica, kratkom pričom i sličicom. Interfejs i prevodi su dvojezični (srpski/engleski), a aplikacija radi i kao PWA.

**Live:** https://learnspanish-mfmp.onrender.com (Render Free: servis se uspava nakon ~15 min neaktivnosti, pa prvi zahtev traje ~50 s)

## Funkcionalnosti

- Registracija emailom i lozinkom, prijava, reset lozinke i profil (Laravel Breeze)
- Prijava preko Googlea i Facebooka (Socialite); nalog se povezuje po emailu
- Mejl dobrodošlice posle registracije (na jeziku interfejsa)
- **200 oblasti**, svaka sa sličicom, listom od 50 pojmova (imenice sa članom: `la casa`, `el piso`), primerom rečenice i izgovorom (govor ugrađen u browser, `es-ES`)
- **Brojevi u meniju**: pored stavki „Oblasti" i „Priče" u sidebaru stoji ukupan broj u zagradama, npr. „Oblasti (200)" (računa `UserProgress::summary`, isto za sve korisnike)
- **Dva prikaza oblasti** na početnoj i na stranici Oblasti: **sličice** (kartice, podeljene na strane od po 12 oblasti, tj. tri reda) ili **lista** sa malim sličicama i trakom napretka (30 redova po strani). Izbor se pamti u kolačiću godinu dana
- **Pretraga** oblasti i pojmova, na početnoj stranici i na stranici Oblasti: po španskoj reči, srpskom ili engleskom prevodu i po imenu oblasti. Ne razlikuje velika i mala slova, pisane akcente, `ñ` ni srpske dijakritike (`cancion` pronalazi `canción`, `pozoriste` pronalazi `pozorište`). Rezultati su podeljeni na oblasti i pojmove (tačno poklapanje prvo), a klik na pojam vodi na njegovu oblast
- **Kartice** (okretanje, „Znam / Još ne znam") i **kviz** od 10 pitanja sa 4 ponuđena odgovora
- **Priče**: po jedna za svaku oblast, na španskom; prelaskom miša (ili dodirom) preko reči dobija se prevod i osnovni oblik. Reči iz vokabulara oblasti su podvučene tačkasto, a naučene zeleno
- **Napredak po korisniku**: označavanje naučenih pojmova i pročitanih priča, traka napretka na svakoj oblasti, na dashboardu i u meniju
- **Moj vokabular**: svi naučeni pojmovi po oblastima
- Dvojezičan interfejs i sadržaj (SR/EN) sa prebacivanjem jezika
- Svetla i tamna tema (prebacivač u gornjoj traci) sa sidebar navigacijom, prilagođena mobilnom prikazu
- PWA: manifest, service worker i offline stranica; može da se instalira na Androidu i računaru (ikona sa slovom „Ñ")
- Javna stranica `/privacy`

Aplikacija nema uloge ni admin deo: svaki korisnik vidi samo svoj napredak, a sadržaj se održava kroz JSON fajlove (vidi „Sadržaj").

### Razlike u odnosu na LearnRussian

- **Nema oznaka za naglasak.** Španski ima pisane akcente (`á é í ó ú`) i `ñ`, koji su deo reči i ne uklanjaju se u prikazu.
- **Imenice sa članom** (`la casa`, `el piso`). U pričama se reči prepoznaju i bez člana: `StoryMarkupParser::normalize` uklanja vodeći član (`el, la, los, las, un, una`) i velika slova, ali čuva akcente (`esta` i `está` su različite reči).
- **Članovi i predlozi u pričama** su tokeni sa prevodom „—" (na srpskom nemaju pandan), na engleskom „the".
- **Izgovor** koristi govor ugrađen u browser (`es-ES`, `window.speakSpanish`). Ako uređaj nema španski glas, na kartici se pojavljuje poruka.
- **Sličice oblasti** su iste kao u ruskoj aplikaciji (iste teme, iste slug oznake).
- **Srpski i engleski prevodi** pojmova i rečenica preuzeti su iz ruske aplikacije; španski su reči, rečenice i priče, pa neke rečenice prate rusku temu (npr. „rublja", „Moskva").

## Tehnologije

Laravel 13, PHP 8.5, MySQL, Blade, Tailwind CSS v4, Alpine.js, Vite, PHPUnit. Lokalni razvoj ide kroz Laravel Sail (Docker). Produkcija je na Renderu (Docker) sa TiDB Cloud bazom. Pomoćni paketi: Socialite (društvena prijava) i Laravel Boost (alati za Claude Code).

## Lokalno pokretanje

Potrebni su Docker i Composer.

```bash
cp .env.example .env
composer install
vendor/bin/sail up -d
vendor/bin/sail artisan key:generate
vendor/bin/sail artisan migrate --seed
vendor/bin/sail npm install
vendor/bin/sail npm run dev
```

`.env.example` sadrži portove koji se ne sudaraju sa ostalim projektima (`APP_PORT=8050`, `VITE_PORT=5213`, `FORWARD_DB_PORT=3350`, `FORWARD_REDIS_PORT=6350`, `FORWARD_MAILPIT_PORT=1165`, `FORWARD_MAILPIT_DASHBOARD_PORT=8165`) i `APP_LOCALE=sr`. Za MySQL iz Saila u `.env` treba `DB_CONNECTION=mysql`, `DB_HOST=mysql`, `DB_PORT=3306`, `DB_DATABASE=laravel`, `DB_USERNAME=sail`, `DB_PASSWORD=password` (u `.env.example` je podrazumevan SQLite).

| Servis | Adresa |
| --- | --- |
| Aplikacija | http://localhost:8050 |
| Mailpit (test mejlovi) | http://localhost:8165 |
| Vite dev server | http://localhost:5213 |
| MySQL (npr. TablePlus) | `127.0.0.1:3350`, korisnik `sail`, lozinka `password`, baza `laravel` |

`migrate --seed` učitava svih 200 oblasti (`ContentSeeder`, traje desetak sekundi lokalno) i pravi test nalog.

### Test nalog (seed)

| Email | Lozinka |
| --- | --- |
| `test@example.com` | `password` |

Ovaj nalog služi samo za lokalni razvoj.

### Social login

Za Google i Facebook prijavu popuni `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `FACEBOOK_CLIENT_ID` i `FACEBOOK_CLIENT_SECRET` u `.env`. Callback adrese su `/auth/google/callback` i `/auth/facebook/callback`, a moraju se poklapati sa onima podešenim kod provajdera (vidi „Spoljni servisi"). Posle izmene `.env` pokreni `vendor/bin/sail artisan config:clear`.

## Testovi i formatiranje

```bash
vendor/bin/sail artisan test --compact
vendor/bin/sail bin pint --format agent
```

Ima 115 testova. Posebno su važni `ContentSeederTest` (kvalitet sadržaja), `LocaleTest` (dvojezičnost), `TopicSearchTest` (pretraga) i `TopicLayoutTest` (sličice, lista, paginacija), jer čuvaju sadržaj i ponašanje od grešaka koje se ne vide na prvi pogled. `ContentSeederTest` prolazi kroz svih 200 oblasti, pa ceo skup traje nekoliko minuta. Još: `ThemeTest` (zabranjuje `bg-white`, koristi se semantička boja `bg-surface`), `PwaTest`, `WelcomeEmailTest`, `SidebarCountsTest`, `ProductionReadinessTest`, i jedinični testovi `StoryMarkupParser` (uključujući uklanjanje člana).

## Struktura

- `app/Http/Controllers`: `DashboardController`, `TopicController`, `StoryController`, `StoryReadController`, `WordLearnedController`, `VocabularyController`, `LocaleController`, `Auth/SocialLoginController` (ostalo je Breeze)
- `app/Models`: `Topic`, `Word`, `ExampleSentence`, `Story`, `SocialAccount`, `User`
- `app/Support/StoryMarkupParser.php`: pretvara tekst priče u tokene sa prevodom (normalizacija uklanja vodeći član)
- `app/Support/UserProgress.php`: zbirni napredak korisnika
- `app/Support/TopicSearch.php`: pretraga oblasti i pojmova (normalizacija teksta, filtriranje i redosled rezultata)
- `app/Support/TopicLayout.php`: prikaz oblasti (`grid`/`list`), pamćenje izbora u kolačiću i paginacija sličica (12 po strani)
- `app/Support/Localized.php`: bira srpski ili engleski tekst (sa rezervom na srpski)
- `app/Http/Middleware/SetLocale.php`: primenjuje izabrani jezik
- `app/Notifications/WelcomeNotification.php`, `app/Listeners/SendWelcomeEmail.php`: mejl dobrodošlice
- `database/data/topics/`: sadržaj (srpski fajlovi) i `database/data/topics/en/` (engleski prevodi)
- `database/seeders/ContentSeeder.php`: učitava sadržaj u bazu
- `public/images/topics/`: sličice oblasti (SVG)
- `resources/js/topic-page.js`: Alpine logika stranice oblasti (lista, kartice, kviz); `resources/js/app.js`: izgovor (`window.speakSpanish`) i registracija service workera
- `lang/`: prevodi (`sr.json` i `lang/sr/*.php`); `config/locales.php`: podržani jezici
- `resources/views`: Blade prikazi i komponente
- `public/sw.js` (`learnspanish-v1`), `public/manifest.webmanifest`, `public/offline.html`, `public/icons/`: PWA
- `Dockerfile`, `deploy/`, `render.yaml`: produkcioni deploy na Render
- `.claude/`: izvod sesije i alati za generisanje sadržaja (`build_topics.py`, `lite_tools.py`, `lexicon.tsv`)

### Rute

| Putanja | Pristup | Opis |
| --- | --- | --- |
| `/` | javno | Preusmerava na `/login` ili `/dashboard` |
| `/login`, `/register`, `/forgot-password`, `/auth/{provider}/…` | gosti | Prijava, registracija, reset lozinke, Google/Facebook |
| `/privacy`, `/locale/{locale}`, `/up` | javno | Politika privatnosti, promena jezika, health check |
| `/dashboard` | prijavljeni | Početna sa pretragom, oblastima i napretkom; `?layout=grid\|list`, `?page=N` |
| `/topics`, `/topics?q=…`, `/topics/{slug}` | prijavljeni | Lista oblasti (`?layout=grid\|list`, `?page=N`) ili rezultati pretrage (`q`: 2–50 znakova); pojmovi, kartice i kviz |
| `PUT/DELETE /words/{word}/learned` | prijavljeni | Označi / poništi naučen pojam |
| `/stories`, `/stories/{story}` | prijavljeni | Lista priča; čitač sa prevodom na hover |
| `PUT/DELETE /stories/{story}/read` | prijavljeni | Označi / poništi pročitanu priču |
| `/vocabulary`, `/profile` | prijavljeni | Naučeni pojmovi; profil |

## Sadržaj

Ceo sadržaj je u JSON fajlovima, pa se dopunjava bez menjanja koda. Redosled oblasti u aplikaciji je redosled fajlova (`01-…`, `02-…`, …, `99-…`, `100-…`, … `200-…`). Fajlovi se sortiraju prirodnim redom (`SORT_NATURAL`), pa `100-…` dolazi posle `99-…`, a pozicija oblasti je njen redni broj u tom redosledu (ulazi u hash, pa pogrešan redosled ponovo upisuje sve oblasti). Imena fajlova (`NN-slug`) su ista kao kod ruske aplikacije.

**Srpski fajl** (`database/data/topics/NN-slug.json`):

```json
{
    "slug": "porodica",
    "name_es": "La familia",
    "name_sr": "Porodica",
    "description": "Članovi porodice, rodbina i porodični život",
    "words": [
        ["la familia", "porodica", "Mi familia es muy unida.", "Moja porodica je veoma složna."]
    ],
    "story": {
        "title_es": "Mi familia",
        "title_sr": "Moja porodica",
        "text": "Mi{moja|mi} familia{porodica|familia} es{je|ser} grande{velika|grande}."
    }
}
```

Pojam je niz `[španski (imenice sa članom), srpski, rečenica na španskom, rečenica na srpskom]`.

**Markup priče:** svaka španska reč dobija prevod u vitičastim zagradama, a iza `|` osnovni oblik (lemma): `familia{porodica|familia}`. Sve izvan toga (razmaci, znaci interpunkcije, prelomi redova) ostaje običan tekst. Članovi i predlozi su tokeni kao i ostale reči (`la{—|el}`), a za izraz od više reči lemma mora biti ceo izraz (`Por{ujutru|por la mañana}`). Ako se osnovni oblik (ili sama reč) nalazi u vokabularu oblasti, token se povezuje sa pojmom (`word_id`), pa se u čitaču podvlači i prati da li je pojam naučen. Poređenje ne gleda velika slova i vodeći član, ali razlikuje akcente.

**Engleski fajl** (`database/data/topics/en/NN-slug.json`, isto ime):

```json
{
    "name": "The family",
    "description": "Family members, relatives and family life",
    "words": [["family", "My family is very close."]],
    "story": {
        "title": "My family",
        "text": "Mi{my} familia{family} es{is} grande{big}."
    }
}
```

Pojmovi idu istim redosledom i u istom broju kao u srpskom fajlu, a španske reči u priči se ponavljaju istim redosledom. `ContentSeeder` baca grešku ako se ne poklapaju, umesto da tiho pomeri sve prevode. Oblast bez engleskog fajla radi, ali se na engleskom prikazuje srpski prevod.

### Dodavanje nove oblasti

1. Napravi `database/data/topics/NN-slug.json` (sledeći broj je 201) i `database/data/topics/en/NN-slug.json`. Uobičajeno je 50 pojmova po oblasti (test traži najmanje 45), a svaka španska reč u priči mora imati prevod.
2. Nacrtaj sličicu `public/images/topics/slug.svg` (320×200, odnos 16:10; ostale su rađene u istom stilu).
3. `vendor/bin/sail artisan db:seed --class=ContentSeeder`
4. `vendor/bin/sail artisan test --compact`: `ContentSeederTest` proverava najmanje 45 pojmova, jednu rečenicu uz svaki pojam, latinicu u španskom polju, postojanje sličice, prevod svake reči u priči i da priča koristi najmanje 12 pojmova oblasti.
5. `git push`: Render pri startu sam učitava izmenjene oblasti (u pozadini).

`ContentSeeder` je bezbedan za ponavljanje: pamti hash fajlova u `topics.content_hash`, preskače oblasti koje se nisu menjale i ažurira izmenjene na licu mesta, pa napredak korisnika ostaje. Svaka oblast se upisuje u jednoj transakciji.

### Generator sadržaja (`.claude/`)

Svih 200 oblasti nastalo je pomoću alata koji su u repozitorijumu:

1. `python3 .claude/lite_tools.py prep OD DO` ispisuje za oblasti OD–DO srpske i engleske pojmove iz ruske aplikacije, plus naslov i opis.
2. Španski deo se piše u `.lite` fajl: zaglavlje `name_es` / `story_es`, `---words` (50 redova `španska reč sa članom|španska rečenica`) i `---story` (paragrafi sa tokenima).
3. `lite_tools.py convert` pravi izvorni `.txt`; glose reči u priči dolaze iz tokena, iz pojmova oblasti ili iz `.claude/lexicon.tsv` (`lite_tools.py add "oblik|sr|lemma|en"` dopunjuje rečnik).
4. `build_topics.py` proverava (tačno 50 pojmova, šest polja, bez ćirilice u španskom/srpskom/engleskom polju, bez duplikata posle skidanja člana, svaka reč priče je token, najmanje 12 povezanih pojmova) i piše JSON.

Česte greške koje validacija hvata: duplikat posle skidanja člana (`el policía` / `la policía`, `la mañana` / `mañana`, `el dulce` / `dulce`), priča sa manje od 12 povezanih pojmova, pogrešan broj pojmova.

## Dvojezičnost

- Jezik se bira prebacivačem **SR / EN** u gornjoj traci (i na stranicama za prijavu); izbor se čuva u sesiji (`GET /locale/{locale}`, `SetLocale` middleware). Podrazumevano je srpski (`APP_LOCALE=sr`).
- Tekstovi interfejsa pišu se na **engleskom** kroz `__()`, a srpski prevodi su u `lang/sr.json` (poseban `lang/en` ne postoji). Novi tekst znači novi ključ u `sr.json`. Srpski se piše ekavicom.
- Sadržaj ima kolone za oba jezika (`name_sr`/`name_en`, `serbian`/`english`, `title_sr`/`title_en`); tokeni priče nose `sr` i `en`. `Localized::pick()` vraća engleski tekst ako je jezik engleski i prevod postoji, a inače srpski.
- Mejl dobrodošlice se šalje na jeziku koji je korisnik koristio pri registraciji.
- Španski tekst nije pregledao izvorni govornik; moguće su greške u prirodnosti rečenica i izboru reči.

## Prikaz oblasti: sličice i lista

Komponenta `x-topic-browser` (`resources/views/components/topic-browser.blade.php`) prikazuje oblasti na početnoj stranici i na `/topics` (kad se ne traži). Sadrži prekidač (`x-topic-layout-toggle`), mrežu kartica (`x-topic-card`) ili listu redova (`x-topic-row`) i paginaciju.

- **Sličice (`grid`, podrazumevano):** `TopicLayout::PER_PAGE = 12` oblasti po strani (tri reda na širokom ekranu), uz navigaciju `resources/views/pagination/topics.blade.php` (prethodna, sledeća, brojevi strana; stilizovana temom, pa radi i u tamnoj). `?page=` van opsega prikazuje poslednju stranu.
- **Lista (`list`):** `TopicLayout::LIST_PER_PAGE = 30` redova po strani, ista navigacija; red ima malu sličicu, španski i srpski/engleski naziv i traku napretka. Promena prikaza vraća na prvu stranu.
- **Izbor:** `?layout=grid|list`. Ispravna vrednost se upisuje u kolačić `topics_layout` (godinu dana) i važi na obe stranice; nepoznata vrednost se ignoriše. Prekidač briše `page`, a linkovi strana čuvaju `layout`.
- Predlog „Nastavi" na početnoj bira se među svim oblastima, a ne samo među onima na trenutnoj strani. Rezultati pretrage ne koriste ovaj prikaz.
- Testovi: `TopicLayoutTest`.

## Pretraga

Polje za pretragu (komponenta `resources/views/components/topic-search.blade.php`) nalazi se na početnoj stranici i na stranici Oblasti. Obe strane šalju `GET /topics?q=…`, a `TopicController@index` poziva `App\Support\TopicSearch`.

- **Gde traži:** imena oblasti (`name_es`, `name_sr`, `name_en`) i pojmovi (`spanish`, `serbian`, `english`).
- **Normalizacija** (`TopicSearch::normalize`): mala slova, uklanjanje svih kombinujućih znakova (pisani akcenti i `ñ` → `n`, pa `canción` = `cancion`), `š č ć ž` postaju `s c c z`, a `đ` postaje `d`. Isti postupak se primenjuje na upit i na tekst u bazi.
- **Redosled pojmova:** 0 tačno poklapanje, 1 počinje upitom, 2 neka reč počinje upitom, 3 sadrži upit; unutar iste grupe ostaje redosled oblasti i pojmova.
- **Ograničenja:** upit ima 2–50 znakova, a prikazuje se najviše 60 pojmova (`TopicSearch::MAX_WORDS`), uz ukupan broj pogodaka.
- **Izvedba:** filtriranje se radi u PHP-u nad svim pojmovima, pa ne treba dodatna tabela, indeks ni migracija i radi isto u MySQL-u i TiDB-u. Ako sadržaj višestruko naraste, razmisliti o koloni sa normalizovanim tekstom ili `FULLTEXT` indeksu.
- Isti pojam može da se pojavi u više oblasti; svaki pogodak vodi na svoju oblast.

## Docker

Projekat koristi dve odvojene Docker konfiguracije: Sail za razvoj i produkcioni `Dockerfile` za Render.

### Razvoj: Laravel Sail (`compose.yaml`)

Servisi na zajedničkoj `sail` bridge mreži:

| Servis | Slika | Port (host) |
| --- | --- | --- |
| `laravel.test` | build iz `vendor/laravel/sail/runtimes/8.5` (PHP 8.5) | `APP_PORT` (8050), `VITE_PORT` (5213) |
| `mysql` | `mysql:8.4` | `FORWARD_DB_PORT` (3350) |
| `redis` | `redis:alpine` | `FORWARD_REDIS_PORT` (6350) |
| `mailpit` | `axllent/mailpit` | SMTP `FORWARD_MAILPIT_PORT` (1165), UI `FORWARD_MAILPIT_DASHBOARD_PORT` (8165) |

- Kod se mountuje u kontejner (`.:/var/www/html`), pa se izmene vide odmah.
- MySQL i Redis podaci su u imenovanim volumenima.
- Sve komande idu kroz `vendor/bin/sail ...`. Node 24 postoji unutar kontejnera, pa nije potreban lokalno.
- Portovi se menjaju u `.env`, jer su zadani često zauzeti drugim projektima.

### Produkcija: `Dockerfile` (multi-stage)

Jedan kontejner sa nginx-om i php-fpm-om, koji pokreće supervisor.

1. **`vendor`** (`composer:2`): `composer install --no-dev`, bez skripti i autoloadera.
2. **`assets`** (`node:24-alpine`): `npm ci` i `npm run build` (Vite, Tailwind v4). Kopira se i `app/`, jer Tailwind iz klasa u PHP-u gradi CSS, kao i Laravel pagination views iz `vendor`.
3. **`app`** (`php:8.5-fpm-alpine`): ekstenzije `pdo_mysql`, `intl` i `zip`, paketi `nginx`, `supervisor` i `ca-certificates`. Preuzima `vendor` iz prve faze i `public/build` iz druge, radi `composer dump-autoload --optimize` i `package:discover`, pravi `storage` i `bootstrap/cache` direktorijume i daje vlasništvo korisniku `www-data`.

Konfiguracija u `deploy/`:

| Fajl | Namena |
| --- | --- |
| `nginx.conf` | Šablon sa `__PORT__`; root je `public/`, PHP ide na php-fpm `127.0.0.1:9000`, `manifest.webmanifest` se servira kao `application/manifest+json`, skriveni fajlovi su zabranjeni |
| `supervisord.conf` | Pokreće `php-fpm -F` i `nginx` u foreground-u, sa `autorestart`; logovi idu na stdout/stderr |
| `php.ini` | Opcache postavke |
| `php-fpm.conf` | `clear_env = no` (da PHP vidi Render env varijable) i `catch_workers_output` |
| `start.sh` | Ulazna tačka kontejnera |

`start.sh` pri svakom startu, redom:

1. prekida rad ako `APP_KEY` nije postavljen;
2. u `nginx.conf` upisuje port iz `$PORT` (zadano 10000) i smešta ga u `/etc/nginx/http.d/`;
3. pokreće `php artisan migrate --force`;
4. **u pozadini** pokreće `php artisan db:seed --class=ContentSeeder --force` (preskače nepromenjene oblasti, greška ne zaustavlja start). Prvo učitavanje svih 200 oblasti u TiDB traje više minuta, pa bi sinhrono probilo Renderov limit od 15 minuta za otvaranje porta (prvi deploy je zbog toga pao);
5. keširanje: `config:cache`, `route:cache`, `view:cache`;
6. `exec supervisord`.

Zato novi sadržaj stiže na produkciju običnim pushom, a posle prvog deploya sadržaj se pojavljuje tek kad pozadinski seeder prođe sve oblasti (nekoliko minuta). `.dockerignore` isključuje `.env*` (osim `.env.production.example`), `vendor`, `node_modules`, `tests`, `public/build`, `public/hot`, `bootstrap/cache/*.php` i logove, pa razvojni provajderi i secreti ne ulaze u image.

Lokalna provera produkcionog image-a:

```bash
docker build -t learnspanish .
docker run --rm -p 10050:10000 --env-file .env -e APP_KEY=... -e APP_ENV=production learnspanish
```

Kontejner treba da dosegne bazu iz `.env` (npr. kroz mrežu `learnspanish_sail`).

## GitHub

- Repozitorijum: https://github.com/laraveltest1912974/learnspanish (**javan**), nalog `laraveltest1912974`.
- Remote `origin` je `https://github.com/laraveltest1912974/learnspanish.git`, a lokalna grana `main` prati `origin/main`.
- Autentikacija je preko GitHub CLI-ja (`gh`), HTTPS protokol; Git koristi token koji je `gh` podesio, pa nisu potrebni SSH ključevi.
- Render je povezan sa tim GitHub nalogom. Svaki push na `main` sam pokreće deploy (*Auto-Deploy*, oko 1–1,5 min).

## Deploy (Render + TiDB Cloud)

Render preko `render.yaml` (Blueprint) gradi Docker image iz `Dockerfile` i sam pokreće deploy pri svakom pushu na `main`. Pri startu `deploy/start.sh` pokreće migracije, učitavanje sadržaja (u pozadini) i keširanje konfiguracije. Secreti (`APP_KEY`, podaci za bazu, OAuth i SMTP kredencijali) upisuju se ručno u Render dashboard i ne ulaze u repo.

- Servis `learnspanish` (`srv-dcjqrjjncjis73asvc60`, Docker, Free, Frankfurt): https://dashboard.render.com/web/srv-dcjqrjjncjis73asvc60. Blueprint: `exs-dcjqpnbncjis73aspk5g`.
- Render nalog je vezan za Google nalog **Laravel Test** (*My Workspace*); prijava drugim Google nalogom otvara prazan radni prostor bez servisa.
- **TiDB Cloud:** Starter klaster `learnspanish` (`10157052758376483009`, AWS Frankfurt, limit $0), baza `learnspanish`, host `gateway01.eu-central-1.prod.aws.tidbcloud.com`, port 4000, korisnik `27p6HDqfvNCUXCT.root`. Nalog: xsaero@gmail.com (organizacija *Nikola's Org*). Lozinka je samo u Render Environment.
- `APP_URL` mora tačno da se poklapa sa adresom servisa (`https://learnspanish-mfmp.onrender.com`; Render dodaje sufiks u adresu), inače OAuth i https linkovi ne rade.

Napomene za Render Free:

- Baza je spoljna (TiDB Cloud, port 4000, obavezan TLS preko `MYSQL_ATTR_SSL_CA`).
- Nema queue workera ni crona, pa je `QUEUE_CONNECTION=sync`, a sesije i keš su u bazi.
- Mejlovi idu preko Brevo SMTP na portu 2525, jer su 587, 465 i 25 blokirani.
- `trustProxies` je podešen u `bootstrap/app.php`, jer Render završava TLS.
- **Blueprint ne pravi promenljive koje su `sync: false` a ostavljene prazne** (u ovom projektu `GOOGLE_*`, `FACEBOOK_*`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`). Dodaju se ručno: *Environment → Edit → Add variable → Save, rebuild, and deploy*.
- Posle izmene environment varijabli proveri da je izmena zaista sačuvana, npr. `curl -s -o /dev/null -w "%{redirect_url}" https://learnspanish-mfmp.onrender.com/auth/google/redirect` mora da sadrži `client_id=`.

## Spoljni servisi

| Servis | Čemu služi | Konzola |
| --- | --- | --- |
| **Google Auth Platform** (Google Cloud, projekat `learnrussian-514912`, **deljen sa LearnRussian**) | Prijava preko Googlea (OAuth 2.0) | https://console.cloud.google.com/auth/overview?project=learnrussian-514912 |
| **Meta for Developers** (aplikacija *LearnRussian*, **deljena**) | Prijava preko Facebooka (Facebook Login) | https://developers.facebook.com/apps/1495282665899649/ |
| **Brevo** (SMTP) | Slanje mejlova (reset lozinke, dobrodošlica) | https://app.brevo.com |
| **Render** | Hosting aplikacije (Docker, Free plan) | https://dashboard.render.com/ |
| **TiDB Cloud** (Starter, klaster `learnspanish`) | MySQL-kompatibilna baza u produkciji | https://tidbcloud.com/ |
| **GitHub** | Repozitorijum i okidač za Auto-Deploy | https://github.com/laraveltest1912974/learnspanish |
| **Bunny Fonts** | Font Inter (bez praćenja korisnika) | https://fonts.bunny.net |

**Google i Facebook su deljeni sa LearnRussian** (odluka korisnika 2026-12-20): Google projekat je dostigao kvotu projekata na nalogu, pa novi nije mogao da se napravi. Posledice: ekran pristanka i Facebook aplikacija nose ime *LearnRussian*, test korisnici (Google *Testing*) i uloge (Meta *Development*) su zajednički, a rotacija secreta pogađa obe aplikacije. Kasnije se može razdvojiti (novi Google projekat i nova Meta aplikacija).

### Google prijava

- OAuth klijent *LearnRussian* (Web application) ima redirect URI-je za obe aplikacije: `http://localhost:8040/auth/google/callback` i `https://learnrussian.onrender.com/auth/google/callback` (ruska), kao i `http://localhost:8050/auth/google/callback` i `https://learnspanish-mfmp.onrender.com/auth/google/callback` (španska). Moraju se poklapati tačno, uključujući port.
- Consent screen je u režimu **Testing** (External), pa se mogu prijaviti samo dodati test korisnici (najviše 100). Inače Google vraća `access_denied`. Za javnu upotrebu treba prebaciti u *In production*.
- `GOOGLE_CLIENT_ID` je isti kao kod ruske aplikacije; secret je kopiran iz njenog `.env` u Render Environment španske aplikacije kroz clipboard (bez ispisa).
- Client secret se prikazuje samo pri kreiranju; ako se izgubi, dodaje se novi u *Clients*.

### Facebook prijava

- Meta aplikacija *LearnRussian* (App ID `1495282665899649`, **Development**), use case Facebook Login, dozvole `public_profile` i `email`. Dozvola `email` je obavezna, jer `SocialLoginController` odbija prijavu bez emaila.
- U **Development** režimu mogu se prijaviti samo nalozi sa ulogom u aplikaciji (Admin, Developer, Tester). Nalog bez emaila (samo telefon) ne može da se prijavi.
- *Valid OAuth Redirect URIs* sadrži `https://learnrussian.onrender.com/auth/facebook/callback` i `https://learnspanish-mfmp.onrender.com/auth/facebook/callback`. `http://localhost` preusmeravanja su u Development režimu dozvoljena automatski.
- Za javnu upotrebu aplikacija mora u **Live** režim (privacy policy URL je `/privacy`, a moguć je App Review).
- App secret se vidi u *App settings → Basic*, a *Show* traži Facebook lozinku.
- Meta je pri prvom čuvanju vratila grešku („zatvorite i ponovo otvorite prozor"); pomoglo je osvežiti stranicu i ponoviti. Čuvanje potvrđuje poruka „Changes saved".

### Slanje mejlova (Brevo)

- Aplikacija šalje mejl za reset lozinke (Breeze) i mejl dobrodošlice. Lokalno mejlovi idu u Mailpit, a u produkciji preko Brevo SMTP-a.
- Postavke: `MAIL_MAILER=smtp`, `MAIL_HOST=smtp-relay.brevo.com`, `MAIL_PORT=2525` (iz `render.yaml`).
- Port **2525** je obavezan, jer su 587, 465 i 25 na Render Free planu blokirani (veza samo visi do timeout-a).
- Isti Brevo nalog kao ostale aplikacije. `MAIL_USERNAME` je poseban SMTP login (`bcc0cb001@smtp-brevo.com`, vidi se u *SMTP & API*), a ne email adresa naloga. Za LearnSpanish je generisan **zaseban SMTP ključ** `learnspanish` (bez isteka; Brevo ga ukida posle 90 dana neaktivnosti). Pri generisanju Brevo traži verifikaciju kodom poslatim na mejl naloga, a ključ se prikazuje samo jednom.
- `MAIL_FROM_ADDRESS` (`laraveltest1912974@gmail.com`) mora biti postavljen, inače je pošiljalac `hello@example.com`.
- Dnevni limit besplatnog Brevo plana (300 mejlova) deli se sa ostalim aplikacijama na istom nalogu.
- Isporuku proveriti u Brevo *Transactional → Email → Logs*, a ne samo po tome što aplikacija nije vratila grešku.
- Za probu registracije koristi varijante adrese, npr. `ime+1@hotmail.com`: stiže u isto sanduče, a aplikacija ga vidi kao novog korisnika.

### Secreti

Svi kredencijali (`GOOGLE_*`, `FACEBOOK_*`, `DB_*`, `MAIL_*`, `APP_KEY`) idu samo u `.env` lokalno i u Render Environment u produkciji. Nikad ne ulaze u repo. `.env.production.example` navodi sve potrebne promenljive bez vrednosti. Secreti se u Render prenose kroz clipboard (bez ispisa u chat), a dužina i oblik se proveravaju pre čuvanja.

## Dijagrami

### Arhitektura i deploy

```mermaid
flowchart LR
    U["Browser / PWA"] -->|HTTPS| R

    subgraph Render["Render Free (Frankfurt)"]
        R["nginx"] --> P["php-fpm / Laravel"]
    end

    P -->|"TLS :4000"| DB[("TiDB Cloud<br/>MySQL")]
    P -->|"SMTP :2525"| B["Brevo"]
    U <-->|OAuth| G["Google / Facebook"]
    G -->|callback| P

    GH["GitHub main"] -->|"push, Auto-Deploy"| Render

    subgraph Local["Lokalno (Sail)"]
        L["laravel.test :8050"] --- M[("MySQL :3350")]
        L --- RE[("Redis :6350")]
        L --- MP["Mailpit :8165"]
    end
```

### Model podataka

```mermaid
erDiagram
    TOPICS ||--o{ WORDS : "ima"
    TOPICS ||--o| STORIES : "ima jednu"
    WORDS ||--o{ EXAMPLE_SENTENCES : "ima"
    USERS }o--o{ WORDS : "nauči (user_word)"
    USERS }o--o{ STORIES : "pročita (story_user)"
    USERS ||--o{ SOCIAL_ACCOUNTS : "povezuje"

    TOPICS {
        bigint id PK
        string slug UK
        string name_es
        string name_sr
        string name_en
        string thumbnail
        int position
        string content_hash
    }
    WORDS {
        bigint id PK
        bigint topic_id FK
        string spanish
        string serbian
        string english
        int position
    }
    EXAMPLE_SENTENCES {
        bigint id PK
        bigint word_id FK
        string spanish
        string serbian
        string english
    }
    STORIES {
        bigint id PK
        bigint topic_id FK
        string title_es
        string title_sr
        string title_en
        json tokens "t, sr, en, lemma, word_id"
    }
    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
    SOCIAL_ACCOUNTS {
        bigint id PK
        bigint user_id FK
        string provider "google, facebook"
        string provider_user_id
    }
```

### Sadržaj: od JSON fajla do čitača priče

```mermaid
flowchart TD
    SR["topics/NN-slug.json<br/>španski + srpski"] --> S["ContentSeeder"]
    EN["topics/en/NN-slug.json<br/>engleski"] --> S
    S --> H{"content_hash<br/>se promenio?"}
    H -->|Ne| X["Preskoči oblast"]
    H -->|Da| TR["Transakcija: oblast, pojmovi,<br/>rečenice, priča"]
    TR --> PA["StoryMarkupParser:<br/>tekst priče u tokene"]
    PA --> DB[("baza")]
    DB --> V["Čitač priče"]
    V --> TT["Oblačić na hover:<br/>prevod na jeziku interfejsa<br/>i osnovni oblik"]
```

### Prijava, registracija i mejl dobrodošlice

```mermaid
flowchart TD
    A["Stranica /login"] --> B{"Izbor"}
    B -->|"Email i lozinka"| C["POST /login"]
    B -->|"Napravi nalog pomoću emaila"| R["POST /register"]
    B -->|"Google ili Facebook"| P["Provajder"]
    P --> CB["/auth/provider/callback"]
    CB --> E1{"Greška ili<br/>prazan email?"}
    E1 -->|Da| F["Nazad na /login sa greškom"]
    E1 -->|Ne| K{"Poznat social_accounts red?"}
    K -->|Da| L["Prijavi tog korisnika"]
    K -->|Ne| E2{"User sa istim emailom?"}
    E2 -->|Da| LN["Poveži provajdera<br/>sa postojećim nalogom"]
    E2 -->|Ne| NU["Novi User + social_accounts red"]
    LN --> L
    C --> L
    R --> NU2["Novi User"]
    NU --> EV["Događaj Registered"]
    NU2 --> EV
    EV --> W["SendWelcomeEmail:<br/>WelcomeNotification<br/>na jeziku interfejsa"]
    EV --> L
    L --> D["/dashboard"]
```

Povezivanje po emailu je slabije za Facebook (ko ima Facebook nalog sa tuđom adresom može da preuzme postojeći nalog). Prihvatljivo za učenje i probu; za pravu produkciju treba tražiti potvrdu lozinke pre povezivanja. Pošto je Google/Facebook ovde deljen sa LearnRussian, isti email je ista osoba u obe aplikacije, ali su nalozi (i napredak) odvojeni jer svaka ima svoju bazu.

## Poznata ograničenja i otvorene stavke

- Španski tekst nije prošao pregled izvornog govornika. Srpski i engleski prevodi su preuzeti iz ruske aplikacije, pa neke rečenice prate rusku temu.
- Prijava preko Googlea i Facebooka je podešena i proveren je redirect (302 sa tačnim callback adresama), ali pravi login u browseru i slanje reset-mejla u produkciji treba potvrditi (Brevo *Logs*).
- Email nije potvrđen pri registraciji (`MustVerifyEmail` je isključen).
- Google aplikacija je u režimu Testing, a Meta aplikacija u Development: prijaviti se mogu samo test korisnici, odnosno nalozi sa ulogom u aplikaciji. Ekran pristanka kaže „LearnRussian".
- Nakon prvog deploya sadržaj se učitava u pozadini nekoliko minuta; u tom razdoblju oblasti se pojavljuju postepeno.
- Mejlovi o napretku i neaktivnosti ne postoje. Traže zakazan posao, a Render Free nema cron (moguće rešenje: GitHub Actions koji jednom dnevno poziva zaštićenu adresu), kao i podešavanje i odjavu u profilu.
- Pretraga nema isticanje pogođenog dela teksta ni predloge dok se kuca, a klik na pojam otvara celu oblast (ne skače na taj pojam).
- Moguća proširenja: ponavljanje sa razmakom (spaced repetition), niz dana učenja, kviz u obrnutom pravcu (srpski na španski), admin za unos sadržaja.

## Dokumentacija

- `.claude/learnspanish-session.md`: izvod sesije (linkovi, ID-jevi, komande, zamke, otvorene stavke)
- `CLAUDE.md`: pravila za rad sa Claude Code (Laravel Boost) i uvoz izvoda
- Referenca za sve što ovde nije posebno navedeno: dokumentacija ruske aplikacije (`~/projects/learnrussian/README.md` i `.claude/learnrussian-session.md`); zajednički priručnik: `~/projects/radni-tokovi-i-alati.md`
