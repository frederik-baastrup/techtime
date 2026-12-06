# Techtime – projektnoter til Claude

Techtime (techtime.dk) er en affiliate-side, der ligner en webshop og en prissammenligning. Den samler forbrugerelektronik – lyd, TV og projektor, computer, gaming, mobil og tablet, smart home, foto og drone samt netværk – fra de danske butikker, vi samarbejder med, via Partner-ads-produktfeeds. Man køber ikke på siden: "Gå til butik" sender brugeren videre via et affiliate-link.

Ejer: Frederik Baastrup (Mondae). Al tekst på siden er på dansk.

**Samme kodebase som Kitzhen, Fitbase, Pizzalicious, Outdoorland, Koffee og Myappeal.** Techtime startede som en kopi af Outdoorland 1. dec. 2026 (Outdoorlands Classifier, Importer og oprydning: `category_map` med '?', `min_price`, `category_min_price`, `create_out_of_stock`, `playform_purge_excluded`). Kodenavnene er bevidst de samme (`playform`, `playform-feeds`, `Playform\Feeds`, `playform_*`, `_pf_*`). Omdøb dem ikke.

Alt, der er særligt for nichen, ligger i `wp-content/plugins/playform-feeds/src/Config.php`. Temaet læser navn, domæne m.m. via `playform_site()`. Skriv aldrig "Techtime" eller "techtime.dk" direkte i en skabelon.

## Det særlige for Techtime

- Techtime.dk var et af ejerens PBN-sites på hans SSD Nodes-VPS. Live på SiteGround fra 3. dec. 2026: domænet er flyttet til Simply.com (registrar), navneservere ns1/ns2.siteground.net (DNS-zonen ligger hos SiteGround; Simplys zone bruges ikke). Search Console: domæneejendom techtime.dk (TXT i SiteGrounds DNS), sitemap /wp-sitemap.xml indsendt 3. dec. 2026.
- De 13 artikler under 3 år fra det gamle techtime.dk er flyttet 1:1 (samme adresse, titel, tekst og links; Annonce), via `playform_import_legacy_posts()` (REST API, som Myappeal). Ældre artikler svarer 410.
- Købsguidernes EAN'er kommer altid med, også under 500 kr (`Config::guide_eans()`, `Importer::in_guide()`, som Myappeal).
- **Mindstepris 500 kr** (`Config::min_price()`, ejerens valg 1. dec. 2026): kabler, covers og småtilbehør holdes ude, så CPU og database holder. Tilbud under 500 kr tæller stadig med. `create_out_of_stock()` = false.
- Kategorier (rækkefølgen betyder noget – gaming før lyd, så gaming-headsets lander under Gaming; smart home før foto, så overvågningskameraer ikke bliver kameraer): `gaming`, `lyd`, `tv-projektor`, `computer`, `mobil-tablet`, `smart-home`, `foto-drone`, `netvaerk` – med mange long-tail-underkategorier (fx `in-ear`, `noise-cancelling`, `55-tommer-tv`, `oled-tv`, `macbook`, `brugte-computere`, `iphone`, `mesh-wifi`).
- Udelukket: forbrugsvarer (toner, blæk, papir), erhverv/server/infrastruktur, scene/DJ/lys, tilbehør (covers, kabler, opladere, beslag, hukommelseskort), og alt uden for nichen fra de brede butikker. Pulsure og sportsure hører til Fitbase, køkkenapparater til Kitzhen, hårstylere til Myappeal.
- Shops (partnerid 14854), godkendt 1. dec. 2026: Proshop (kun forbrugerkategorierne via `proshop_map()` + vores regler; 250 MB-feed, læses højst én gang i døgnet), Cilo, MaxiPRO (kategorien "Hovedtelefoner" på alt – kun vores regler), Superprice, Powerbanken, Green Heroes, PC Service Center, Hubshop, Droneland, RobotterOnline, Dalgaard-IT, Kreafunk, Soundliving, Flicks, Lippa, NordicProjektor, ScreenBooster, GreyLime. COMTEK (godkendt 1. dec. 2026, 85 varer). Geekd er godkendt, men feedet var ikke klar. Ansøgt 1. dec. 2026 (venter): Alabazar, CleanFriend, E-Gear, Enkl Sound, Paracon, Evermart, Føniks Computer, PixelGear, Preloved Electronics, Specialkamera, Wavell, WEBdanes. Netsound er godkendt, men har intet feed. Disconetto er fravalgt (scene/DJ).
- Testet på feedsne 1. dec. 2026 (`php -d memory_limit=3G dev/test-feeds.php [--list=<kategori|underkategori>] <feedmappe>`): ca. 4.800 produkter – lyd 1.200, gaming 830, computer 790, foto-drone 660, smart home 500, mobil-tablet 420, TV 280, netværk 100.
- Design: accent `#008556` (logoets grønne #00B876 gjort mørkere til hvid tekst), hover `#006B45`, sidefod og topbar næsten sort (`#141716`). Logo `assets/img/logo.svg` (ejerens, 228×28, "techtime | DK"); `logo-white.svg` hvid tekst; favicon = hvidt "t" fra logoet på grønt.
- Menuikoner: headphones, tv, laptop, gamepad, phone, smarthome, camera, wifi (`playform_icon()` i `inc/helpers.php`).
- Kategoribilleder fra Pexels (`cat-<slug>.jpg` 1600×1100, `-800`, `th-` 240×240): lyd 7241444, tv-projektor 1827054, computer 7888648, gaming 5961235, mobil-tablet 377718, smart-home 36326800, foto-drone 17721107, netvaerk 29711663. Underkategorier bruger forælderens billede.
- Kategoritekster til alle 67 kategorier (min. 690 ord, `content/category-texts.php`, 1. dec. 2026).
- 38 købsguides (1. dec. 2026, `content/best/`), alle "vores vurdering". Guides skrives efter prisgruppe/brug ("bedste høretelefoner under 1000 kr"), så de ikke forældes med hver ny model.
- Søgemaskiner er slået fra på det midlertidige domæne (`playform_launch()`).

## Vigtige regler

Samme som Kitzhen og Fitbase: butikkernes egne tilbud (højst 14 dage), AI må aldrig opfinde fakta, affiliate-links med `rel="sponsored nofollow"` gennem `playform_aff_url()`, ingen produkter uden billede, ingen tredjepartskald fra den offentlige side, redaktørens rettelser vinder, guides påstår aldrig egen test ("testvinder", "bedst i test" aldrig; "<søgeord> test" kun i afsnittet nederst, der siger, at det ikke er en test). Skriv aldrig, at vi dækker alle danske butikker – kun "de butikker, vi samarbejder med". Ingen duplicate content med søstersitesne. Mærkenavne med stort begyndelsesbogstav.

## Udrulning

Hvert push til `main` udrulles via GitHub Actions (FTPS) til SiteGround: `techtime.dk/public_html` (før frederikb18.sg-host.com). Secrets `FTP_SERVER` (ftp.frederikb18.sg-host.com), `FTP_USERNAME` (frederik@frederikb18.sg-host.com), `FTP_PASSWORD`. Når domænet skiftes til techtime.dk, finder udrulningen selv mappen og FTP-kontoen.

Cronjobs på SiteGround:

```
40 5 * * *   cd /home/customer/www/techtime.dk/public_html && wp playform import --quiet
*/5 * * * *  cd /home/customer/www/techtime.dk/public_html && wp cron event run --due-now --quiet
```

**Købsguides (ejerens ønske 6. dec. 2026):** 3–7 modeller pr. guide, afhængigt af hvad der giver mening for emnet. Titlen gentager ikke søgeordet (`playform_guide_subtitle()`: "Bedste knivblok: Vores bud på de 5 bedste", ikke "… bedste knivblokke").
