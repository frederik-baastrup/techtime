<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-powerbank',
	'keyword'  => 'powerbank',
	'title'    => 'Powerbank: Vores bud på de 5 bedste powerbanks til mobil, tablet og bærbar',
	'excerpt'  => 'En god powerbank sørger for, at telefonen ikke løber tør midt på dagen. Her er vores bud på de 5 bedste powerbanks fra de butikker, vi samarbejder med – fra den store 20.000 mAh til den magnetiske til iPhone og den kraftige til laptop.',
	'more_cat' => 'powerbanks',
	'intro'    => <<<'HTML'
<p>Telefonen løber tør for strøm på det værst tænkelige tidspunkt: på toget, til koncerten, på ferien eller når du venter på en vigtig besked. Med en powerbank i tasken eller lommen er problemet løst, og du kan lade både telefon, høretelefoner og tablet op, uanset hvor du er.</p><p>Der findes hundredvis af powerbanks, og de ser ens ud, men er meget forskellige. Nogle er små og lette, andre store og kraftige nok til at lade en laptop. Nogle lader trådløst og sidder på bagsiden af telefonen med magnet, andre har kabler indbygget. Her er fem powerbanks, der dækker de mest almindelige behov: den alsidige, den med meget kapacitet, den magnetiske til iPhone, den til laptop og den med indbygget stander.</p><p>I guiden gennemgår vi også, hvad mAh og watt betyder, og hvordan du vælger den rigtige størrelse.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5713661003826',
			'eans'    => [ '5713661003826', '5713661003819', '5713661003796' ],
			'price'   => 599,
			'name'    => 'GreyLime Power Stone II 20.000 mAh',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Powerbank med 20.000 mAh, tre porte og USB-C PD 30 W – nok til mange opladninger af mobilen.',
			'why'     => <<<'HTML'
<p>GreyLime Power Stone II er en solid og alsidig powerbank. Den har 20.000 mAh, og det er nok til 6–7 opladninger af en mobil, så den kan klare flere dage ude. Den har tre porte, heriblandt en USB-C med Power Delivery på 30 W og en USB-A, så du kan lade flere ting på én gang.</p>
<p>30 W er nok til at lade de fleste telefoner og tablets hurtigt og kan også hjælpe en mindre bærbar. Den er et godt valg, hvis du vil have én powerbank til det meste, uden at den bliver for stor eller for dyr.</p>
HTML,
			'good'    => [ 'Weekender og rejser', 'Telefon og tablet', 'Dig, der vil have én til alt' ],
			'less'    => [ 'Dig, der vil have en meget lille og let model' ],
		],
		[
			'ean'     => '5705730420634',
			'price'   => 548,
			'name'    => 'Sandberg Powerbank USB-C PD 127W 40000',
			'role'    => 'Mest kapacitet',
			'reviews' => [],
			'verdict' => 'Aluminiumspowerbank med 40.000 mAh og USB-C PD op til 127 W til hurtig opladning.',
			'why'     => <<<'HTML'
<p>Sandberg 40000 er en powerbank med meget kapacitet. Den er lavet i aluminium og har 40.000 mAh, så den kan forsyne dine enheder i lang tid, og den understøtter USB-C PD med op til 127 W til hurtig opladning.</p>
<p>Den høje effekt gør, at du kan lade næsten alle typer USB-C-enheder, herunder bærbare computere. Til gengæld er den større og tungere end de små powerbanks, så den hører hjemme i tasken og ikke i lommen. Den er et godt valg til lange rejser og til dig, der arbejder fra farten med flere enheder.</p>
HTML,
			'good'    => [ 'Lange rejser', 'Flere enheder', 'Bærbar og telefon' ],
			'less'    => [ 'Dig, der vil have en lille og let powerbank' ],
		],
		[
			'ean'     => '6973154655317',
			'eans'    => [ '6973154655317', '6973154655324' ],
			'price'   => 649,
			'name'    => 'SHARGE ICEMAG 3',
			'role'    => 'Bedst til iPhone',
			'reviews' => [],
			'verdict' => 'Magnetisk powerbank med 10.000 mAh, Qi2.2 25 W trådløs opladning, indbygget kabel og aktiv køling.',
			'why'     => <<<'HTML'
<p>SHARGE ICEMAG 3 er en magnetisk powerbank til dig, der gerne vil lade trådløst uden at rode med kabler. Den har 10.000 mAh og Qi2.2 trådløs opladning med 25 W, og den sidder fast på bagsiden af kompatible telefoner via magnet.</p>
<p>Den har aktiv køling og et indbygget kabel, og USB-C kan lade med op til 35 W i begge retninger. Den kan lade op til tre enheder samtidigt. Det er en praktisk powerbank til hverdagen, hvor du går rundt med telefonen i hånden og vil have den til at sidde fast.</p>
HTML,
			'good'    => [ 'iPhone og magnetisk opladning', 'Hverdagen', 'Tre enheder på en gang' ],
			'less'    => [ 'Meget lange rejser' ],
		],
		[
			'ean'     => '5291485019556',
			'price'   => 799,
			'name'    => 'Canyon OnPower 265 20.000 mAh 165 W',
			'role'    => 'Bedst til bærbar',
			'reviews' => [],
			'verdict' => 'Kraftig powerbank med 20.000 mAh, 165 W output og indbygget kabel til laptop, tablet og telefon.',
			'why'     => <<<'HTML'
<p>Canyon OnPower 265 er en mobil energistation til dig, der skal holde både laptop, tablet og telefon kørende på farten. Den har 20.000 mAh og et output på 165 W, og den har indbygget kabel, som du kan bruge uden at skulle finde et ekstra.</p>
<p>Den høje effekt er det, der gør, at den kan lade en bærbar computer, hvilket de små powerbanks ikke kan. Den fordeler strømmen på flere porte, så du kan lade flere ting samtidigt. Den er et godt valg til dig, der arbejder på farten, og til rejser, hvor stikkontakterne er langt væk.</p>
HTML,
			'good'    => [ 'Laptop og tablet', 'Arbejde på farten', 'Flere enheder samtidigt' ],
			'less'    => [ 'Dig, der kun skal lade en telefon' ],
		],
		[
			'ean'     => '4710343478560',
			'eans'    => [ '4710343478560', '4710343478584' ],
			'price'   => 599,
			'name'    => 'Adam Elements VIONTA D10 Qi2 10.000 mAh',
			'role'    => 'Med indbygget stander',
			'reviews' => [],
			'verdict' => 'Qi2-certificeret magnetisk powerbank med 10.000 mAh og foldbar stander.',
			'why'     => <<<'HTML'
<p>Adam Elements VIONTA D10 er en Qi2-certificeret powerbank på 10.000 mAh med MagSafe-kompatibel magnet og en foldbar stander. Når telefonen løber tør midt på dagen, sidder den fast på bagsiden og lader trådløst.</p>
<p>Den foldbare stander gør, at du kan stille telefonen op, mens den lader, og det er praktisk, når du ser film eller har et videomøde. Den har en pæn finish og er et godt valg, hvis du vil have en powerbank, der også fungerer som telefonstander på bordet.</p>
HTML,
			'good'    => [ 'Magnetisk opladning', 'Film og videomøder', 'Hverdagen' ],
			'less'    => [ 'Laptop og tunge enheder' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en powerbank</h2><p>En powerbank er en lille ting, men det er værd at vælge efter, hvad du vil lade, og hvor meget du skal bruge.</p>
<h3>Kapacitet og mAh</h3><p>mAh fortæller, hvor meget energi powerbanken kan rumme. 5.000 mAh er en lille nødløsning, 10.000 mAh er en god dagligdagsstørrelse, og 20.000 mAh eller mere er en god idé til rejser. Husk at du aldrig får hele kapaciteten ud, fordi noget går tabt ved opladningen, så regn med, at du får lidt mindre ud, end der står.</p>
<h3>Effekt og hurtig opladning</h3><p>Effekten måles i watt. Til telefonen er 20–30 W fint, til tablet er lidt mere en fordel, og skal du lade en bærbar, skal du bruge 60 W eller mere. Se efter Power Delivery, som er en udbredt standard til hurtig opladning via USB-C.</p>
<h3>Porte og kabler</h3><p>Tjek, hvilke porte der er: USB-C er standard i dag, men USB-A er stadig nyttig til ældre kabler. Indbyggede kabler er praktiske, så du ikke skal huske et ekstra. Flere porte betyder, at du kan lade flere enheder på én gang.</p>
<h3>Trådløs og magnetisk opladning</h3><p>Magnetiske powerbanks med Qi2 sidder fast på bagsiden af kompatible telefoner og lader uden kabel. Det er smart, men trådløs opladning er som regel langsommere end kabel. Se også vores guides til <a href="/bedste-tablet/">tablet</a> og <a href="/bedste-smartwatch/">smartwatch</a>, og find hele udvalget af <a href="/mobil-tablet/powerbanks/">powerbanks</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor stor skal en powerbank være?', 'Til dagligt er 10.000 mAh nok til de fleste. Skal du på rejse eller lade flere enheder, er 20.000 mAh eller mere et bedre valg.' ],
		[ 'Hvad betyder mAh på en powerbank?', 'mAh er milliampere-timer og viser, hvor meget energi powerbanken kan rumme. Jo højere tal, jo flere opladninger, men også jo større og tungere er den.' ],
		[ 'Hvor mange gange kan en powerbank lade en telefon?', 'Det afhænger af powerbankens kapacitet og telefonens batteri. En powerbank på 20.000 mAh kan typisk lade en mobil flere gange.' ],
		[ 'Kan en powerbank lade en bærbar computer?', 'Ja, hvis den har USB-C med høj effekt, typisk 60 W eller mere, og din computer kan lades via USB-C. Canyon OnPower 265 og Sandberg 127W er lavet til det.' ],
		[ 'Hvad er Power Delivery?', 'Power Delivery er en standard til hurtig opladning via USB-C. Den lader telefoner, tablets og laptops hurtigere, hvis både powerbank og enhed understøtter den.' ],
		[ 'Er magnetiske powerbanks gode?', 'Ja, de er praktiske, fordi de sidder fast på telefonen og lader uden kabel. Opladning med kabel er dog som regel hurtigere.' ],
		[ 'Må man tage en powerbank med i flyet?', 'Ja, men de skal normalt i håndbagagen og ikke i den indskrevne kuffert. Tjek flyselskabets regler for størrelse og kapacitet, før du rejser.' ],
		[ 'Hvor længe holder en powerbank?', 'Batterier slides med brug og tid. En god powerbank holder i flere år, men kapaciteten falder gradvist.' ],
		[ 'Skal jeg lade powerbanken helt op?', 'Ja, lad den op før du tager af sted, og gem den ikke helt tom i længere tid. Det er skånsomt for batteriet.' ],
		[ 'Kan en powerbank lade høretelefoner og smartwatch?', 'Ja, de fleste kan, så længe enheden kan lades via USB. Nogle ure kræver deres egen oplader, så tjek, hvad dit ur bruger.' ],
	],
];
