<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-mobiltelefon',
	'keyword'  => 'mobiltelefon',
	'title'    => 'Mobiltelefon: Vores bud på de 5 bedste mobiltelefoner – fra budgetvenlig til topmodel',
	'excerpt'  => 'Hvilken mobiltelefon skal du vælge? Her er vores bud på de 5 bedste mobiltelefoner fra de butikker, vi samarbejder med – iPhone, Pixel og en robust 5G-model med kæmpe batteri.',
	'more_cat' => 'mobiltelefoner',
	'intro'    => <<<'HTML'
<p>En mobiltelefon er den ting, du har i hånden flere timer hver dag. Den er kamera, navigation, bankkort, kalender og fotoalbum i ét, og derfor betaler det sig at bruge lidt tid på at vælge den rigtige. Prisforskellen mellem modellerne er stor, men det er ikke altid den dyreste telefon, der passer bedst til dit liv.</p><p>Her har vi samlet fem mobiltelefoner, der dækker hver sit behov: den velafbalancerede iPhone til de fleste, en prisvenlig Pixel, en billigere iPhone, en Android-topmodel med kraftigt kamera og en robust 5G-telefon med gigantisk batteri. Læs videre, så finder du den, der passer til din hverdag og dit budget.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0195950643510',
			'eans'    => [ '0195950644111', '0195950643718', '0195950643916', '0195950644319' ],
			'price'   => 8499,
			'name'    => 'Apple iPhone 17 256 GB',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => '6,3" OLED-skærm med 120 Hz, Apple A19-chip, 256 GB lager og dobbelt kamerasystem på 48 megapixel.',
			'why'     => <<<'HTML'
<p>Apple iPhone 17 er telefonen til dig, der vil have en komplet løsning uden at skulle tænke over detaljerne. Skærmen er en 6,3" OLED med 120 Hz og Dynamic Island, og den drives af Apple A19-chippen. Du får 256 GB lagerplads, som rækker langt til fotos, apps og video, før du løber tør.</p>
<p>Bagpå sidder et dobbelt kamerasystem med et 48 megapixel hovedkamera med optisk billedstabilisering og et 48 megapixel ultravidvinkelkamera. Telefonen understøtter 5G og dobbelt SIM med både nanoSIM og eSIM. Det er et sikkert valg, hvis du allerede bruger Apples univers med Mac, iPad eller Apple Watch.</p>
HTML,
			'good'    => [ 'Dig, der vil have én telefon til alt', 'Dig, der bruger andre Apple-produkter', 'Fotos og video i hverdagen' ],
			'less'    => [ 'Meget stramt budget' ],
		],
		[
			'ean'     => '0840353949737',
			'price'   => 5099,
			'name'    => 'Google Pixel 10a 128 GB',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => '6,3" pOLED-skærm med 120 Hz, Tensor G4, 8 GB RAM, 5G og 48 megapixel hovedkamera med OIS.',
			'why'     => <<<'HTML'
<p>Google Pixel 10a er til dig, der vil have en moderne Android-telefon uden at ramme topmodellernes priser. Skærmen er en 6,3" pOLED med 120 Hz og beskyttelse af Gorilla Glass 7i, og under motorhjelmen arbejder Googles Tensor G4-chip sammen med 8 GB RAM.</p>
<p>Kameraerne består af et 48 megapixel hovedkamera med optisk billedstabilisering og et 13 megapixel ultravidvinkelkamera, og frontkameraet er på 13 megapixel. Telefonen har 5G, dobbelt SIM og 128 GB lager. Det er en solid allrounder til dig, der bruger mest mobil til beskeder, sociale medier, navigation og fotos.</p>
HTML,
			'good'    => [ 'Dig, der vil spare penge', 'Android-brugere', 'Hverdagsfotos' ],
			'less'    => [ 'Dig, der gemmer mange videoer og fotos lokalt' ],
		],
		[
			'ean'     => '0195950051124',
			'price'   => 5999,
			'name'    => 'Apple iPhone 16e 128 GB',
			'role'    => 'Billigste vej til en ny iPhone',
			'reviews' => [],
			'verdict' => '6,1" OLED-skærm, Apple A18-chip, 5G, dobbelt SIM og 48 megapixel hovedkamera med OIS.',
			'why'     => <<<'HTML'
<p>Apple iPhone 16e er den mest overkommelige måde at få en nyere iPhone på. Du får en 6,1" Super Retina XDR OLED-skærm og den samme Apple A18-chip, som sidder i iPhone 16. Der er 128 GB lagerplads og understøttelse af 5G og dobbelt SIM med nanoSIM og eSIM.</p>
<p>Kameraet er et 48 megapixel hovedkamera med optisk billedstabilisering og 2x telefoto. Det er et godt valg, hvis du kommer fra en ældre iPhone og vil have en hurtigere telefon, uden at betale for alle de dyre ekstrafunktioner i de større modeller.</p>
HTML,
			'good'    => [ 'Dig, der skifter fra en ældre iPhone', 'Dig, der vil have iPhone til en lavere pris', 'Børn og unge' ],
			'less'    => [ 'Dig, der vil have flere kameraer' ],
		],
		[
			'ean'     => '0840353956520',
			'eans'    => [ '0840353957077', '0840353957022' ],
			'price'   => 9399,
			'name'    => 'Google Pixel 11 Pro 256 GB',
			'role'    => 'Bedst til kamera på Android',
			'reviews' => [],
			'verdict' => '6,3" LTPO OLED med 120 Hz, Tensor G6, 12 GB RAM, 256 GB og tre bagkameraer inklusive 5x telefoto.',
			'why'     => <<<'HTML'
<p>Google Pixel 11 Pro er Android-telefonen til dig, der går op i kameraet. Bagpå sidder tre kameraer: et 50 megapixel hovedkamera, et 48 megapixel ultravidvinkelkamera og et 48 megapixel telefotokamera med 5x zoom. Foran er der et 42 megapixel kamera til selfies.</p>
<p>Skærmen er en 6,3" LTPO OLED med 120 Hz og Gorilla Glass Victus 2, og telefonen drives af Googles Tensor G6-chip med 12 GB RAM og 256 GB lager. IP68-klassificeringen betyder, at den er beskyttet mod støv og kan tåle vand. En stærk topmodel, hvis du vil have det bedste fra Google.</p>
HTML,
			'good'    => [ 'Fotointeresserede', 'Dig, der vil have en topmodel med Android', 'Zoom og detaljer på afstand' ],
			'less'    => [ 'Stramt budget' ],
		],
		[
			'ean'     => '6931548323884',
			'price'   => 3399,
			'name'    => 'Blackview XPLORE 1 Rugged 5G',
			'role'    => 'Bedst til krævende miljøer',
			'reviews' => [],
			'verdict' => 'Robust 5G-smartphone med 6,78" skærm på 120 Hz, 20.000 mAh batteri, 12 GB RAM og 256 GB lager.',
			'why'     => <<<'HTML'
<p>Blackview XPLORE 1 er bygget til dig, der arbejder eller færdes steder, hvor en almindelig smartphone ikke klarer sig. Telefonen er robust og har et batteri på 20.000 mAh, som er markant større end i almindelige telefoner. Skærmen er på 6,78" med 120 Hz og FHD+-opløsning.</p>
<p>Du får 12 GB RAM og 256 GB lagerplads, og telefonen har 5G samt en indbygget lommelygte på 170 lumen. Det er et oplagt valg til håndværkere, friluftsfolk og alle, der hellere vil have en telefon, der holder i flere dage, end den slankeste model på markedet.</p>
HTML,
			'good'    => [ 'Håndværkere og friluftsliv', 'Dig, der vil have et kæmpe batteri', 'Dig, der taber telefonen tit' ],
			'less'    => [ 'Dig, der vil have en let og slank telefon' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en mobiltelefon</h2><p>Mobiltelefoner ligner hinanden udefra, men forskellene i skærm, chip, kamera og levetid er store. Her er de vigtigste ting at holde øje med.</p>
<h3>iPhone eller Android</h3><p>Det første valg er styresystemet. iPhone er enkel, sammenhængende og fungerer godt sammen med andre Apple-produkter. Android giver flere valgmuligheder, flere prisniveauer og større frihed til at tilpasse telefonen. Har du allerede en iPhone, er det ofte nemmest at blive i systemet, fordi dine apps, fotos og abonnementer følger med. Kommer du fra Android, kan Google Pixel være en god måde at få en ren Android-oplevelse på.</p>
<h3>Skærm, chip og lagerplads</h3><p>En OLED-skærm giver dybe sorte farver og skarp kontrast, og 120 Hz gør det mere flydende at scrolle. Chippen afgør, hvor hurtig telefonen føles, og hvor længe den bliver ved med at være brugbar. Til lagerplads er 128 GB nok, hvis du streamer det meste og bruger skyen, men 256 GB giver mere luft, hvis du optager meget video eller gemmer mange fotos og apps.</p>
<h3>Kamera</h3><p>Antallet af megapixel fortæller ikke hele historien. Optisk billedstabilisering giver skarpere billeder i svagt lys, og et telefotokamera lader dig zoome ind uden at miste detaljer. Ultravidvinkel er godt til landskaber og til at få hele gruppen med på billedet. Tænk over, hvad du faktisk fotograferer, før du betaler for ekstra kameraer.</p>
<h3>Batteri, 5G og robusthed</h3><p>Batteriets kapacitet i mAh siger noget, men softwaren og chippen betyder også meget for, hvor længe telefonen holder. 5G er standard på moderne telefoner og gør dig klar til fremtiden. Er du hård ved udstyret, kan en robust telefon som Blackview XPLORE 1 spare dig for dyre reparationer. IP-klassificering som IP68 fortæller, hvor godt telefonen er beskyttet mod støv og vand.</p>
<h3>Tilbehør og opladning</h3><p>Overvej et cover og en skærmbeskyttelse, så din nye telefon holder længere. Kør du meget, kan en <a href="/mobil-tablet/powerbanks/">powerbank</a> være en god ekstra. Kan du ikke afgøre dig, kan du se hele udvalget af <a href="/mobil-tablet/mobiltelefoner/">mobiltelefoner</a> eller kigge på <a href="/mobil-tablet/iphone/">iPhone</a> for sig.</p>
HTML,
	'faq'      => [
		[ 'Hvilken mobiltelefon er den bedste at købe lige nu?', 'Den bedste mobiltelefon afhænger af budget og behov, men iPhone 17 er et stærkt allround-valg, og Google Pixel 10a giver meget for pengene. Vælg efter, om du foretrækker iPhone eller Android.' ],
		[ 'Hvor meget lagerplads skal jeg have i en mobiltelefon?', '128 GB er nok til de fleste, hvis du streamer musik og film. Optager du meget video eller gemmer mange fotos, er 256 GB mere komfortabelt.' ],
		[ 'Er iPhone bedre end Android?', 'Ingen af dem er generelt bedre. iPhone er enkel og fungerer godt sammen med andre Apple-produkter, mens Android giver flere prisniveauer og mere frihed.' ],
		[ 'Hvad betyder OLED i en mobilskærm?', 'OLED betyder, at hver pixel lyser selv, så sort bliver rigtig sort. Det giver stærk kontrast og levende farver, og strømforbruget kan være lavere.' ],
		[ 'Hvad er forskellen på 60 Hz og 120 Hz?', 'Hz fortæller, hvor mange gange skærmen opdateres i sekundet. Ved 120 Hz føles det mere flydende at scrolle og spille end ved 60 Hz.' ],
		[ 'Hvor længe holder en mobiltelefon?', 'De fleste telefoner holder fint i tre til fem år. Det afhænger af, hvor længe producenten leverer opdateringer, og hvordan du passer på batteriet.' ],
		[ 'Er 5G nødvendigt?', '5G er ikke nødvendigt for at bruge telefonen, men det er standard på nye modeller og giver hurtigere forbindelse, hvor nettet er udbygget. Det gør telefonen mere fremtidssikker.' ],
		[ 'Hvad er eSIM?', 'Et eSIM er et indbygget SIM-kort, som du aktiverer digitalt hos din udbyder. Du slipper for fysisk SIM-kort, og mange telefoner kan have både eSIM og nanoSIM.' ],
		[ 'Skal jeg købe en robust mobiltelefon?', 'En robust telefon er et godt valg, hvis du arbejder udendørs eller ofte taber telefonen. Til almindelig brug er en normal telefon med cover som regel nok.' ],
		[ 'Hvordan får jeg mest ud af batteriet?', 'Sænk skærmens lysstyrke, luk apps du ikke bruger, og undgå at lade helt op og helt ned hver gang. Mange telefoner har også en strømbesparende tilstand.' ],
	],
];
