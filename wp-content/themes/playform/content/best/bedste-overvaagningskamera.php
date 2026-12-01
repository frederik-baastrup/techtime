<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-overvaagningskamera',
	'keyword'  => 'overvågningskamera',
	'title'    => 'Overvågningskamera: Vores bud på de 5 bedste overvågningskameraer til hjem og grund',
	'excerpt'  => 'Hvilket overvågningskamera skal du vælge til dit hjem? Her er vores bud på de 5 bedste overvågningskameraer fra de butikker, vi samarbejder med – ude, inde, med solcelle og med netværkskabel.',
	'more_cat' => 'overvaagningskameraer',
	'intro'    => <<<'HTML'
<p>Et overvågningskamera giver ro i maven, når du er væk hjemmefra, og gør det nemt at se, hvem der kommer og går ved indkørslen eller hoveddøren. Nutidens kameraer kobles på dit wifi, sender besked til din telefon, når de ser bevægelse, og viser skarpe billeder, selv når det er mørkt.</p><p>Her er fem overvågningskameraer, der passer til forskellige behov: et alsidigt udendørskamera, et billigt til indkørslen, en solcelledrevet model uden strømkabel, et indendørskamera til stuen og et professionelt kamera til dig, der vil bygge et fast system. Husk, at kameraer kun må pege på din egen bolig og grund – se vores afsnit nedenfor om privatliv.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8885020624984',
			'price'   => 499,
			'name'    => 'TP-Link Tapo C530WS',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Udendørs wifi-kamera med 3K-opløsning, pan/tilt, indbyggede spotlights og stjernelyssensor til farvebilleder i svagt lys.',
			'why'     => <<<'HTML'
<p>TP-Link Tapo C530WS er et alsidigt udendørskamera til dig, der vil have god billedkvalitet uden at gøre det besværligt. Kameraet har 3K-opløsning på 5 megapixel, og det kan dreje og vippe, så du kan dække et større område, end et fast kamera kan.</p>
<p>Indbyggede spotlights og en stjernelyssensor giver farverige billeder i svagt lys om natten. Det er et godt valg til indkørslen, haven eller facaden, hvor du vil kunne se detaljer, også efter mørkets frembrud.</p>
HTML,
			'good'    => [ 'Indkørsel og have', 'Dig, der vil dække et stort område', 'Farvebilleder om natten' ],
			'less'    => [ 'Steder uden wifi-dækning' ],
		],
		[
			'ean'     => '6935364010911',
			'price'   => 414,
			'name'    => 'TP-Link Tapo C310',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Udendørs wifi-kamera i 3 megapixel (2304 x 1296), vejrfast og støvsikkert, med farvenattesyn og lyd.',
			'why'     => <<<'HTML'
<p>TP-Link Tapo C310 er til dig, der vil have et billigt og enkelt udendørskamera. Kameraet har en opløsning på 3 megapixel, og det er bygget til at tåle vejr og støv. Det har farvenattesyn og lyd, så du kan høre, hvad der sker, og se billedet i mørket.</p>
<p>Kameraet er et fast kamera med netværksforbindelse via wifi og kabel, og det forsynes med strøm via en adapter. Det passer godt til hoveddøren, carporten eller bagdøren, hvor du bare vil holde øje med, hvad der sker.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Hoveddør og carport', 'Dig, der vil have det enkelt' ],
			'less'    => [ 'Steder uden strømstik i nærheden' ],
		],
		[
			'ean'     => '0194644146160',
			'price'   => 1115,
			'name'    => 'Eufy SoloCam S340',
			'role'    => 'Bedst uden strømkabel',
			'reviews' => [],
			'verdict' => 'Solcelledrevet sikkerhedskamera med dobbelt kamera, 3K-opløsning, 8× zoom og 15 meters klarhed.',
			'why'     => <<<'HTML'
<p>Eufy SoloCam S340 er til dig, der ikke vil trække strøm frem til kameraet. Den er solcelledrevet og har to kameraer, der giver ultraklar 3K-opløsning på op til 15 meter. Du kan zoome 8× ind for at se præcis, hvem der nærmer sig.</p>
<p>Den maksimale opløsning er 2K, når du bruger AI Tracking eller Dual Views. Det er en praktisk løsning til garage, skur, udhus eller steder, hvor det er besværligt at lægge kabler.</p>
HTML,
			'good'    => [ 'Steder uden strøm', 'Garage, skur og udhus', 'Dig, der vil zoome ind på detaljer' ],
			'less'    => [ 'Steder med meget lidt sol' ],
		],
		[
			'ean'     => '0840268952372',
			'price'   => 499,
			'name'    => 'Ring Pan-Tilt Indoor Cam',
			'role'    => 'Bedst til indendørs brug',
			'reviews' => [],
			'verdict' => 'Indendørs kamera med 360° pan, 169° tilt, 1080p, farvenattesyn, tovejssnak og privatlivsdæksel.',
			'why'     => <<<'HTML'
<p>Ring Pan-Tilt Indoor Cam er til dig, der vil holde øje med stuen, entréen eller kæledyret. Kameraet kan dreje 360° og vippe 169°, så du kan følge, hvad der sker i hele rummet. Billedet er 1080p HD, og kameraet har farvenattesyn og tovejssnak.</p>
<p>Et manuelt dæksel kan lukke for både lyd og billede, når du er hjemme og ikke vil optages. Kameraet strømforsynes via en adapter. Det er et godt valg til kæledyr eller til at se, om børnene er kommet hjem.</p>
HTML,
			'good'    => [ 'Stue og entré', 'Kæledyr', 'Dig, der vil have et privatlivsdæksel' ],
			'less'    => [ 'Udendørs brug' ],
		],
		[
			'ean'     => '0810084693575',
			'price'   => 839,
			'name'    => 'Ubiquiti UniFi Camera G5 Turret Ultra',
			'role'    => 'Til faste installationer',
			'reviews' => [],
			'verdict' => 'Netværkskamera til udendørs brug med 4 megapixel (2688 x 1512), lyd og strøm via PoE.',
			'why'     => <<<'HTML'
<p>Ubiquiti UniFi Camera G5 Turret Ultra er til dig, der vil bygge et fast overvågningssystem. Det er et netværkskamera, der er designet til udendørs brug og er vejrfast og misbrugssikret. Opløsningen er 4 megapixel, og kameraet har dag/nat-farvebillede og lyd.</p>
<p>Kameraet tilsluttes med netværkskabel og får strøm via PoE (Power over Ethernet), så du kun skal trække ét kabel. Det er bedst til dig, der kender lidt til netværk, eller som vil have en installation, der kører stabilt året rundt.</p>
HTML,
			'good'    => [ 'Faste installationer', 'Dig, der vil undgå wifi', 'Mere avancerede systemer' ],
			'less'    => [ 'Dig, der vil have en plug-and-play-løsning' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et overvågningskamera</h2><p>Der er stor forskel på overvågningskameraer, og det rigtige valg afhænger af, hvor det skal sidde, og hvordan det skal få strøm. Her er de vigtigste spørgsmål.</p>
<h3>Indendørs eller udendørs</h3><p>Et udendørskamera skal tåle regn, støv og temperaturudsving. Se efter en IP-klassificering eller en beskrivelse som vejrfast. Et indendørskamera er billigere og ofte mindre, men det må ikke sidde ude. Vælg det, der passer til stedet, og tænk på, om der er strøm og wifi i nærheden.</p>
<h3>Opløsning og nattesyn</h3><p>Opløsningen fortæller, hvor mange detaljer du kan se. 2K og 3K giver tydeligere billeder end 1080p, især når du zoomer ind. Nattesyn er vigtigt, fordi mange hændelser sker i mørke. Farvenattesyn med en lille lampe eller spotlight giver farvebilleder, mens infrarødt nattesyn giver sort-hvide billeder.</p>
<h3>Strøm: kabel, batteri eller solcelle</h3><p>Kameraer med strømadapter er pålidelige, men kræver et stik. Batteri- og solcellekameraer kan sættes op hvor som helst, men batteriet skal lades eller have sol. PoE bruger netværkskablet til både data og strøm og er populært til faste installationer.</p>
<h3>Lagring og abonnement</h3><p>Optagelser kan gemmes på et hukommelseskort, i skyen eller på en hub. Skylagring koster ofte et abonnement, mens et kort giver lokal lagring. Tjek, hvad kameraet kan uden abonnement, før du køber.</p>
<h3>Privatliv og regler</h3><p>Overvågningskameraer må kun bruges på din egen bolig og grund. Peg ikke kameraet mod naboens have, vinduer eller offentlig vej, og sæt gerne et skilt op, der gør opmærksom på overvågningen. Respektér naboernes privatliv, og sæt dig ind i de gældende regler om tv-overvågning, før du sætter kameraet op.</p>
<h3>Mere udstyr</h3><p>Overvej også en <a href="/bedste-videodoerklokke/">videodørklokke</a> til hoveddøren, og se hele udvalget af <a href="/smart-home/overvaagningskameraer/">overvågningskameraer</a> og andre produkter i <a href="/smart-home/">smart home</a>. Skal kameraerne have stabilt wifi, så læs vores guide til <a href="/bedste-mesh-wifi/">mesh wifi</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilket overvågningskamera er bedst til udendørs brug?', 'Et vejrfast kamera med god opløsning og nattesyn er bedst. TP-Link Tapo C530WS er et alsidigt valg med 3K-opløsning, pan/tilt og spotlights.' ],
		[ 'Må jeg overvåge min egen grund med kamera?', 'Ja, du må overvåge din egen bolig og grund, men kameraet må ikke pege mod naboer eller offentlig vej. Sæt dig ind i de gældende regler og sæt et skilt op.' ],
		[ 'Hvad er forskellen på wifi-kamera og PoE-kamera?', 'Et wifi-kamera forbindes trådløst og skal have strøm separat. Et PoE-kamera får både data og strøm gennem ét netværkskabel og er mere stabilt.' ],
		[ 'Kan et overvågningskamera køre på solcelle?', 'Ja, solcelledrevne kameraer som Eufy SoloCam S340 kan sættes op uden strømkabel, så længe de får lidt sol.' ],
		[ 'Hvor mange megapixel skal et overvågningskamera have?', '2–4 megapixel er rigeligt til de fleste hjem. Højere opløsning giver flere detaljer, men fylder mere ved lagring.' ],
		[ 'Er et abonnement nødvendigt til et overvågningskamera?', 'Det afhænger af modellen. Mange kameraer kan gemme optagelser lokalt uden abonnement, mens skylagring ofte koster et månedligt beløb.' ],
		[ 'Hvordan placerer jeg et overvågningskamera?', 'Sæt det i 2–3 meters højde, så det ikke er nemt at nå, og vend det mod indgangen eller indkørslen. Undgå direkte modlys.' ],
		[ 'Kan jeg bruge et indendørskamera udenfor?', 'Nej, indendørskameraer er ikke beskyttet mod vand og kulde. Brug et kamera, der er beregnet til udendørs brug.' ],
		[ 'Kan overvågningskameraer optage i mørke?', 'Ja, de fleste har nattesyn. Nogle bruger infrarødt lys og giver sort-hvide billeder, andre har spotlights, der giver farvebilleder.' ],
		[ 'Skal jeg have lyd på kameraet?', 'Lyd er praktisk, hvis du vil tale med bude eller kæledyr via kameraet. Husk, at optagelse af lyd også kan være omfattet af regler om privatliv.' ],
	],
];
