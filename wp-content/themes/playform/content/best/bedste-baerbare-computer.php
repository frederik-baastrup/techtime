<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-baerbare-computer',
	'keyword'  => 'bærbar computer',
	'title'    => 'Bærbar computer: Vores bud på de 5 bedste bærbare computere til arbejde, skole og hverdag',
	'excerpt'  => 'En god bærbar computer skal passe til det, du bruger den til. Her er vores bud på de 5 bedste bærbare computere fra de butikker, vi samarbejder med – fra MacBook til ThinkPad, Surface og Chromebook.',
	'more_cat' => 'baerbare',
	'intro'    => <<<'HTML'
<p>En bærbar computer er et af de køb, du bruger hver dag i flere år. Den skal kunne klare arbejde, mails, streaming og lidt mere, den skal være rar at have med, og den skal have et tastatur og en skærm, du kan sidde ved i timevis. Det lyder enkelt, men udvalget er stort, og de tekniske betegnelser hjælper ikke altid.</p><p>Her er fem bærbare, der dækker forskellige behov: en kraftig og lækker MacBook, en billigere Mac, en solid arbejdscomputer fra Lenovo, en Windows-computer med touchskærm og en Chromebook, der er hurtig til skole og webbrug. De er valgt, fordi de har forskellige styrker, så du kan finde den, der passer til dig.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0195950687255',
			'price'   => 11401,
			'name'    => 'Apple MacBook Air 13,6" M5',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => '13,6" MacBook Air med M5-chip, 16 GB RAM, 512 GB SSD, Liquid Retina-skærm, Wi-Fi 7 og dansk tastatur.',
			'why'     => <<<'HTML'
<p>MacBook Air med M5-chip er den bærbare, der passer til de fleste, som vil have en computer, der bare virker. Du får 16 GB RAM og 512 GB SSD, hvilket er et godt udgangspunkt til både dokumenter, billedredigering og mange faner på én gang. Skærmen er en 13,6" Liquid Retina med True Tone, så den er skarp og behagelig at kigge på.</p>
<p>M5-chippen er en 10-kerners CPU med 8-kerners GPU, og Wi-Fi 7 sikrer, at computeren er klar til de nyeste netværk. Modellen har dansk tastaturlayout. Den er et oplagt valg, hvis du allerede bruger en iPhone, og du vil have, at tingene fungerer sammen.</p>
HTML,
			'good'    => [ 'Arbejde, studie og kreative opgaver', 'Dig, der har en iPhone', 'Lang tids brug' ],
			'less'    => [ 'Dig, der er afhængig af Windows-programmer' ],
		],
		[
			'ean'     => '0195950853551',
			'price'   => 6196,
			'name'    => 'Apple MacBook Neo 13"',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => '13" MacBook Neo med A18 Pro-chip, 8 GB RAM, 256 GB SSD og Liquid Retina-skærm – med dansk tastatur.',
			'why'     => <<<'HTML'
<p>MacBook Neo er vejen til en ny Mac, uden at budgettet bliver sprængt. Den har en A18 Pro-chip med 6-kerners CPU og 5-kerners GPU samt 8 GB RAM og 256 GB SSD, hvilket rækker til hverdagens opgaver som web, mail, dokumenter og streaming.</p>
<p>Skærmen er en 13" Liquid Retina, og computeren har Wi-Fi 6E og dansk tastatur. Den er et godt valg til dig, der vil have macOS og Apples byggekvalitet, men som ikke har brug for den kraft, der koster ekstra i MacBook Air og MacBook Pro.</p>
HTML,
			'good'    => [ 'Dig, der vil have en ny Mac til et lavere budget', 'Skole og studie', 'Web, mail og streaming' ],
			'less'    => [ 'Tung videoredigering', 'Dig, der vil have mere end 8 GB RAM' ],
		],
		[
			'ean'     => '0199276775566',
			'price'   => 10285,
			'name'    => 'Lenovo ThinkPad E14 Gen 8',
			'role'    => 'Bedst til arbejde',
			'reviews' => [],
			'verdict' => '14" Copilot+ PC med AMD Ryzen AI 5 330, 16 GB RAM og 512 GB SSD – nordisk tastatur.',
			'why'     => <<<'HTML'
<p>Lenovo ThinkPad E14 Gen 8 er en arbejdscomputer, der er designet til mobil produktivitet og sikkert forretningsarbejde. ThinkPad-serien er kendt for solide tastaturer, og modellen her har nordisk tastaturlayout. Du får en AMD Ryzen AI 5 330-processor, 16 GB RAM og 512 GB SSD, hvilket er en god kombination til mange faner, regneark og videomøder.</p>
<p>Som Copilot+ PC er den lavet til AI-assisteret multitasking i Windows. Det er et godt valg, hvis du vil have en bærbar til jobbet, der kan klare både skrivebordet og rejsen.</p>
HTML,
			'good'    => [ 'Kontorarbejde og videomøder', 'Dig, der skriver meget', 'Windows-programmer' ],
			'less'    => [ 'Meget lavt budget' ],
		],
		[
			'ean'     => '0196388277063',
			'price'   => 10970,
			'name'    => 'Microsoft Surface Laptop 7 13,8"',
			'role'    => 'Bedst med touchskærm',
			'reviews' => [],
			'verdict' => '13,8" Surface Laptop 7 med Snapdragon X Plus, 16 GB RAM, 256 GB SSD, Windows 11 Pro og 120 Hz touchskærm.',
			'why'     => <<<'HTML'
<p>Microsoft Surface Laptop 7 er en Windows-computer med touchskærm, der giver en smidig oplevelse. Skærmen er 13,8" med en opløsning på 2304x1536 og 120 Hz, så den virker flydende at scrolle og skrive på. Under motorhjelmen sidder en Snapdragon X Plus, og du får 16 GB RAM og 256 GB SSD.</p>
<p>Computeren leveres med Windows 11 Pro, Wi-Fi 7 og nordisk tastaturlayout. Den er et godt valg til dig, der vil have en elegant bærbar med touchskærm, og som ikke har brug for den største lagerplads.</p>
HTML,
			'good'    => [ 'Touchskærm og skarp skærm', 'Windows 11 Pro til arbejde', 'Dig, der vil have en elegant bærbar' ],
			'less'    => [ 'Dig, der vil have meget lagerplads' ],
		],
		[
			'ean'     => '4711636249829',
			'price'   => 7173,
			'name'    => 'ASUS Chromebook Plus CX34',
			'role'    => 'Bedst til Chrome OS',
			'reviews' => [],
			'verdict' => '14" Chromebook Plus med Intel Core 5 120U, 16 GB RAM, 256 GB SSD og 180° hængsel.',
			'why'     => <<<'HTML'
<p>ASUS Chromebook Plus CX34 er en bærbar computer med Chrome OS, der passer til dig, der arbejder meget i browseren og i nettet. Den har en Intel Core 5 120U, som kan køre op til 5 GHz, samt 16 GB RAM og 256 GB SSD, hvilket er mere end mange Chromebooks har.</p>
<p>Skærmen er en 14" Full HD, og det 180° hængsel gør, at du kan folde den helt flad, hvis du vil dele skærmen med andre. Wi-Fi 6E er med. Den er et oplagt valg til skolearbejde, skrivning og web, hvor du ikke har brug for Windows-programmer eller macOS.</p>
HTML,
			'good'    => [ 'Skole og skrivearbejde', 'Web og skyen', 'Dig, der vil have en enkel bærbar' ],
			'less'    => [ 'Windows- og Mac-programmer', 'Tunge opgaver' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en bærbar computer</h2><p>Det rigtige valg afhænger af, hvad du skal bruge den til, og hvilket system du er vant til. Her er de vigtigste ting at kigge på.</p>
<h3>Styresystem: Windows, macOS eller Chrome OS</h3><p>Windows har det største udvalg af programmer og passer til de fleste arbejdspladser. macOS er Apples system og fungerer godt sammen med iPhone og iPad. Chrome OS er enkelt og hurtigt, men det kører mest webbaserede programmer. Tjek altid, at de programmer, du bruger, findes til det system, du vælger.</p>
<h3>Processor og RAM</h3><p>Processoren afgør, hvor hurtigt computeren arbejder. Apples M-chips, Intel Core og AMD Ryzen er alle gode, men til almindelig brug er forskellen mindre end prisen antyder. RAM er arbejdshukommelsen, og 8 GB er et minimum, mens 16 GB giver mere luft, hvis du har mange faner og programmer åbne. Til videoredigering og tunge opgaver bør du vælge mere.</p>
<h3>Lagerplads og skærm</h3><p>256 GB SSD er nok til mange, men gemmer du mange billeder og film, er 512 GB eller mere bedre. En SSD er meget hurtigere end en gammel harddisk. Til skærmen er Full HD en god standard, og en højere opløsning giver skarpere tekst. Panelets lysstyrke og antirefleks har betydning, hvis du arbejder i lyse omgivelser.</p>
<h3>Størrelse, batteri og tilbehør</h3><p>13 til 14 tommer er let at have med, mens 15 til 16 tommer giver mere plads på skærmen. Batteritiden varierer, så sammenlign, hvor mange timer batteriet rækker til ved almindelig brug. En <a href="/computer/dockingstationer/">dockingstation</a> gør det nemt at tilslutte skærm og tastatur derhjemme, og en ekstra <a href="/computer/skaerme/">skærm</a> giver mere plads at arbejde på. Skal du bruge computeren til studiet, kan du se vores guide til <a href="/bedste-baerbare-til-studiet/">bærbar til studiet</a>. Hele udvalget af <a href="/computer/baerbare/">bærbare computere</a> finder du her.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste bærbare computer?', 'Det afhænger af, hvad du bruger den til. MacBook Air med M5 er et stærkt allround-valg, mens Lenovo ThinkPad E14 er solid til arbejde, og en Chromebook er god til skole og web.' ],
		[ 'Hvor meget RAM skal en bærbar have?', '8 GB er et minimum til almindelig brug, men 16 GB er et bedre valg, hvis du har mange faner og programmer åbne. Til videoredigering og tunge programmer bør du vælge mere.' ],
		[ 'Hvor meget lagerplads skal jeg have i en bærbar?', '256 GB er nok til mange, især hvis du bruger skyen. Gemmer du mange billeder og film, er 512 GB eller mere bedre.' ],
		[ 'Er en MacBook bedre end en Windows-computer?', 'Ikke nødvendigvis. MacBook er enkel, har lang batteritid og fungerer godt med iPhone, mens Windows har flere programmer og et bredere udvalg af priser og modeller.' ],
		[ 'Hvad er en Chromebook, og hvem passer den til?', 'En Chromebook kører Chrome OS og er lavet til webbaseret arbejde. Den passer til skole, skrivning og surfing, men ikke til Windows- eller Mac-programmer.' ],
		[ 'Hvad betyder Copilot+ PC?', 'Copilot+ PC er Microsofts betegnelse for Windows-computere med en kraftig AI-processor, der understøtter AI-funktioner direkte i computeren.' ],
		[ 'Hvad er forskellen på SSD og harddisk?', 'En SSD er meget hurtigere og mere støjsvag end en klassisk harddisk. Næsten alle moderne bærbare bruger SSD, hvilket giver hurtig opstart og programmer.' ],
		[ 'Hvilken skærmstørrelse skal jeg vælge?', '13 til 14 tommer er let at have med, mens 15 til 16 tommer giver mere plads til arbejde. Vælg efter, om du flytter computeren meget.' ],
		[ 'Kan en bærbar erstatte en stationær?', 'Ja, til de fleste opgaver. Tilslut en ekstra skærm, tastatur og mus derhjemme, så får du en fuld arbejdsplads, og du kan stadig tage computeren med.' ],
		[ 'Hvor længe holder en bærbar computer?', 'En god bærbar kan holde i fem år eller mere. Vælg gerne lidt mere RAM og lagerplads, end du tror, du har brug for, så holder computeren længere.' ],
	],
];
