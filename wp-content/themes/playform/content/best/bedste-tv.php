<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata og generel købsrådgivning. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-tv',
	'keyword'  => 'tv',
	'title'    => 'TV: Vores bud på de 5 bedste 55" tv i QLED, LED og OLED',
	'excerpt'  => 'Et nyt tv skal give et skarpt billede, flotte farver og fungere i mange år. Her er vores bud på de 5 bedste 55 tommer tv fra de butikker, vi samarbejder med – fra QLED til OLED.',
	'more_cat' => 'tv',
	'intro'    => <<<'HTML'
<p>Et nyt tv er en af de større tekniske investeringer, vi laver i hjemmet. Det skal stå i stuen i mange år, og det betyder noget, hvordan billedet ser ud i dagslys og i mørke, hvordan lyden er, og hvor nemt det er at bruge.</p><p>Tv-markedet er fyldt med forkortelser: LED, QLED, Mini LED, OLED, HDR10+, Dolby Vision. Vi har samlet fem 55-tommer tv, der dækker prisklasserne: fra QLED til lav pris over mellemklassen til Philips med Ambilight og to OLED-modeller. 55 tommer er en populær størrelse til de fleste stuer.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8718863056172',
			'price'   => 7499,
			'name'    => 'Philips 55OLED801',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => '55" OLED-tv med 4K Ambilight, 120 Hz OLED-skærm, P5 AI Perfect Picture Engine, Dolby Vision, Dolby Atmos og Titan OS.',
			'why'     => <<<'HTML'
<p>Philips 55OLED801 kombinerer OLED-billede med Philips’ kendte Ambilight, der kaster farvet lys ud på væggen bag tv’et. Skærmen er en 120 Hz OLED, og P5 AI Perfect Picture Engine arbejder på billedet. OLED giver dybe sorte nuancer, fordi hver pixel lyser selv.</p><p>Dolby Vision og Dolby Atmos gør det til et godt valg til film, og Titan OS er det smarte tv-system. Det er det oplagte valg, hvis du vil have en OLED uden at betale topprisen.</p>
HTML,
			'good'    => [ 'Film og serier', 'Mørke stuer', 'Dem, der vil have Ambilight' ],
			'less'    => [ 'Meget lyse rum' ],
		],
		[
			'ean'     => '5901292528577',
			'price'   => 3197,
			'name'    => 'TCL 55T69C',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => '55" QLED 4K med Dolby Vision, Google TV, HDR, Quantum Dot og børstet metal.',
			'why'     => <<<'HTML'
<p>TCL 55T69C er et QLED-tv, hvilket betyder, at en quantum dot-film giver skarpere og mere mættede farver end et almindeligt LED-tv. Det er 4K Ultra HD, støtter HDR og Dolby Vision og bruger Google TV til apps og streaming.</p><p>Børstet metal i designet giver et mere værdigt udtryk end plastik. Det er et godt valg til dig, der vil have et moderne tv til en lav pris.</p>
HTML,
			'good'    => [ 'Stue og soveværelse', 'Streaming', 'Dem, der vil have meget for pengene' ],
			'less'    => [ 'Dem, der vil have OLED-sort' ],
		],
		[
			'ean'     => '6942351431307',
			'price'   => 3999,
			'name'    => 'Hisense 55Q7S',
			'role'    => 'Solid mellemklasse',
			'reviews' => [],
			'verdict' => '55" QLED 4K med Dolby Vision, Direct-LED-baggrundsbelysning og smart tv.',
			'why'     => <<<'HTML'
<p>Hisense 55Q7S er et QLED-tv med 4K-opløsning på 3840 x 2160 pixel og Dolby Vision. Baggrundsbelysningen er Direct-LED, hvor lysdioderne sidder bag skærmen og giver jævn belysning.</p><p>Det er et smart tv med de fleste streamingtjenester, og det er et godt valg til dig, der vil have et alsidigt tv i mellemklassen.</p>
HTML,
			'good'    => [ 'Stuen', 'Streaming', 'Film og sport' ],
			'less'    => [ 'Dem, der vil have Ambilight' ],
		],
		[
			'ean'     => '8718863051726',
			'price'   => 5999,
			'name'    => 'Philips 55PUS8001',
			'role'    => 'Til Ambilight',
			'reviews' => [],
			'verdict' => '55" LED 4K med HDR10+, Ambilight og Dolby Atmos-lyd optimeret af AI.',
			'why'     => <<<'HTML'
<p>Philips 55PUS8001 er et LED-tv med Ambilight, hvor lys på tv’ets bagside følger billedets farver og gør oplevelsen større. Dolby Atmos-lyden er optimeret af AI, og tv’et støtter HDR10+.</p><p>Det er et godt valg til dig, der elsker film og vil have Ambilight, men ikke vil have OLED.</p>
HTML,
			'good'    => [ 'Filmaftener', 'Dem, der vil have Ambilight', 'Sport' ],
			'less'    => [ 'Dem, der vil have OLED' ],
		],
		[
			'ean'     => '8806096685792',
			'price'   => 9237,
			'name'    => 'LG OLED55C61LA',
			'role'    => 'Til den kræsne',
			'reviews' => [],
			'verdict' => '55" OLED evo AI-tv fra C6-serien med webOS og 4K UHD.',
			'why'     => <<<'HTML'
<p>LG OLED55C61LA er et OLED-tv fra LG’s C6-serie. Skærmen er en OLED evo AI, og tv’et kører webOS, LG’s eget smart tv-system. Opløsningen er 4K UHD, og det støtter HDR.</p><p>OLED giver dybe sorte nuancer og stor kontrast, fordi pixels lyser selv. Det er et valg til dig, der vil have et tv i topklassen og er klar til at investere.</p>
HTML,
			'good'    => [ 'Film og serier', 'Mørke stuer', 'Dem, der vil have en topmodel' ],
			'less'    => [ 'Lavt budget' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et tv</h2><p>Et tv består af mange valg, og de vigtigste handler om skærmteknologi, størrelse og tilslutning.</p>
<h3>LED, QLED, Mini LED og OLED</h3><p>LED-tv har en baggrundsbelysning bag en LCD-skærm. QLED tilføjer en quantum dot-film for stærkere farver. Mini LED bruger mange små lysdioder og kan dæmpe områder for bedre kontrast. OLED har selvlysende pixels, så sort er helt sort, og kontrasten er stor. OLED er ofte bedst i mørke rum, mens LED og QLED kan lyse kraftigere i lyse stuer.</p>
<h3>Størrelse og afstand</h3><p>55" svarer til en diagonal på omkring 140 cm. Ved 4K kan du sidde forholdsvis tæt på. Mål afstanden fra sofaen og vælg en størrelse, der passer til rummet.</p>
<h3>HDR, Hz og tilslutninger</h3><p>HDR giver større forskel mellem lyse og mørke områder. HDR10, HDR10+ og Dolby Vision er de udbredte formater. 120 Hz giver glattere bevægelser, især til sport og gaming. Hvis du skal bruge en spillekonsol, så tjek HDMI-indgangene.</p>
<h3>Smart tv og lyd</h3><p>Operativsystemer som Google TV, webOS og Titan OS giver adgang til streaming. Tv’ets egne højttalere er sjældent imponerende, så overvej en soundbar eller et anlæg. Se vores guide til <a href="/bedste-forstaerker/">forstærkere</a>.</p>
<p>Se alle <a href="/tv-projektor/tv/">tv</a>, <a href="/tv-projektor/55-tommer-tv/">55" tv</a> og <a href="/tv-projektor/oled-tv/">OLED tv</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er det bedste tv?', 'Philips 55OLED801 er vores bud på det bedste samlede 55" tv: OLED med Ambilight, Dolby Vision og Atmos.' ],
		[ 'Hvad er forskellen på LED, QLED og OLED?', 'LED bruger baggrundsbelysning, QLED tilføjer quantum dots for bedre farver, og OLED har selvlysende pixels, der giver dyb kontrast.' ],
		[ 'Er OLED bedre end QLED?', 'OLED giver dybere sort og kontrast, mens QLED kan lyse kraftigere. Valget afhænger af rummet.' ],
		[ 'Hvilken størrelse tv skal jeg vælge?', '55" er populært til de fleste stuer. Mål afstanden til sofaen, og vælg størrelse efter den.' ],
		[ 'Hvad er HDR?', 'HDR giver større forskel mellem lyse og mørke områder i billedet. HDR10, HDR10+ og Dolby Vision er de udbredte formater.' ],
		[ 'Hvad betyder 120 Hz?', 'Skærmen opdateres 120 gange i sekundet, hvilket giver glattere bevægelser i sport og spil.' ],
		[ 'Er 4K nødvendigt?', 'Alle nyere tv er 4K, og meget streaming leveres i 4K. Det er standarden i dag.' ],
		[ 'Hvad er Ambilight?', 'Ambilight er Philips’ system, hvor lys bag tv’et følger billedets farver og kaster dem på væggen.' ],
		[ 'Skal jeg have en soundbar?', 'Tv’ets egne højttalere er ofte begrænsede, så en soundbar eller et anlæg giver bedre lyd.' ],
		[ 'Kan jeg bruge et tv som computerskærm?', 'Ja, hvis tv’et har HDMI. Tjek, at billedet ikke er for stort til afstanden.' ],
	],
];
