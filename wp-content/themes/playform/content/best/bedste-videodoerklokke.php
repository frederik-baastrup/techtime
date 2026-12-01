<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-videodoerklokke',
	'keyword'  => 'videodørklokke',
	'title'    => 'Videodørklokke: Vores bud på de 5 bedste videodørklokker til hoveddøren',
	'excerpt'  => 'Hvilken videodørklokke skal du vælge? Her er vores bud på de 5 bedste videodørklokker fra de butikker, vi samarbejder med – kablet, med batteri og til dit smarte hjem.',
	'more_cat' => 'videodoerklokker',
	'intro'    => <<<'HTML'
<p>En videodørklokke lader dig se og tale med den, der står ved din dør, direkte fra telefonen. Du kan åbne for en pakkebud, når du er på arbejde, eller afvise sælgere uden at rejse dig fra sofaen. Mange modeller giver også besked, når der er bevægelse ved døren, og gemmer korte videoklip.</p><p>Her er fem videodørklokker, der dækker forskellige situationer: en prisvenlig og enkel løsning, en med lang batteritid, en uden månedlige gebyrer, en med batteri og 2K-billede og en til dit Hue-system. Vi giver også gode råd om kablet og trådløs installation og om privatliv, så du undgår at pege kameraet forkert.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0194644016975',
			'price'   => 699,
			'name'    => 'Eufy Video Doorbell S220',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => '2K-videodørklokke med Sony-sensor, lokal datalagring uden månedlige gebyrer og batteri eller kabelstrøm.',
			'why'     => <<<'HTML'
<p>Eufy Video Doorbell S220 er til dig, der vil have en videodørklokke uden løbende udgifter. Den har en Sony 2K-sensor, der giver skarpe billeder, og den gemmer optagelser lokalt, så du ikke betaler månedligt for at se dem igen.</p>
<p>Du kan vælge mellem batteridrift, hvor en opladning holder cirka et halvt år, eller konstant strøm via kabel. Det gør den fleksibel at montere, uanset om der allerede ligger en dørklokkeledning ved din dør.</p>
HTML,
			'good'    => [ 'Dig, der vil undgå abonnement', 'Hus og lejlighed', 'Skarpe billeder' ],
			'less'    => [ 'Dig, der vil have integration med et bestemt smart home-system' ],
		],
		[
			'ean'     => '0840080581354',
			'price'   => 499,
			'name'    => 'Ring Video Doorbell Wired',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Kablet videodørklokke til din eksisterende dørklokkeledning med livevideo og tovejssnak.',
			'why'     => <<<'HTML'
<p>Ring Video Doorbell Wired er til dig, der allerede har en dørklokkeledning og vil have en billig og pålidelig løsning. Den tilsluttes de eksisterende ledninger, så den får konstant strøm og ikke skal lades.</p>
<p>Du kan se, høre og tale med besøgende via livevideo og tovejssnak. Det er en enkel måde at få en videodørklokke på, og den passer godt til dig, der vil have noget, der bare virker.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Dig med eksisterende ledning', 'Enkel opsætning' ],
			'less'    => [ 'Dørklokker uden ledning' ],
		],
		[
			'ean'     => '4897098688069',
			'price'   => 649,
			'name'    => 'TP-Link Tapo D210',
			'role'    => 'Bedst til batteritid',
			'reviews' => [],
			'verdict' => 'Dørklokkekamera med 2K-video, 160° synsfelt og op til 6 måneders batteritid på en opladning.',
			'why'     => <<<'HTML'
<p>TP-Link Tapo D210 er til dig, der ikke vil lade batteriet hele tiden. Batteriet holder op til seks måneder på en enkelt opladning, så du sjældent skal tænke på det. Videoen er i 2K, og det 160° brede synsfelt viser både besøgende og pakker på jorden.</p>
<p>De udvidede top-til-tå-visninger gør det nemmere at se, hvem der står foran døren. Batteridriften betyder, at du ikke behøver at trække ledning, og den passer derfor godt til lejere og steder uden dørklokkeledning.</p>
HTML,
			'good'    => [ 'Lejere', 'Steder uden ledning', 'Pakker ved døren' ],
			'less'    => [ 'Dig, der vil have konstant strøm' ],
		],
		[
			'ean'     => '0840414681798',
			'eans'    => [ '0840414653450' ],
			'price'   => 818,
			'name'    => 'Ring Battery Video Doorbell Retinal 2K',
			'role'    => 'Bedst til zoom',
			'reviews' => [],
			'verdict' => 'Trådløs videodørklokke med 2K-opløsning, 6× zoom, tovejskommunikation og indbygget batteri.',
			'why'     => <<<'HTML'
<p>Ring Battery Video Doorbell med Retinal 2K er til dig, der vil have en trådløs dørklokke med godt billede. Den har 2K-opløsning og 6× zoom, så du kan se detaljer ved døren, og den har tovejskommunikation, så du kan tale med den besøgende.</p>
<p>Dørklokken er trådløs med indbygget batteri og er lavet til gør-det-selv-installation. Der følger en gratis prøveperiode på 30 dage med Ring-abonnement, og de gemte klip kræver et abonnement efter prøveperioden.</p>
HTML,
			'good'    => [ 'Gør-det-selv-installation', 'Dig, der vil have zoom', 'Trådløs montering' ],
			'less'    => [ 'Dig, der vil undgå abonnement' ],
		],
		[
			'ean'     => '8720169342200',
			'price'   => 1106,
			'name'    => 'Philips Hue Secure videodørklokke (Wired)',
			'role'    => 'Bedst til Hue-hjem',
			'reviews' => [],
			'verdict' => 'Kablet videodørklokke med kamera i Hue Secure-serien til intelligent hjemmesikkerhed.',
			'why'     => <<<'HTML'
<p>Philips Hue Secure videodørklokke er til dig, der allerede bruger Philips Hue og vil have sikkerhed i samme system. Den er en kablet dørklokke med kamera, der sikrer, at du ikke misser en gæst eller en pakkelevering.</p>
<p>Den er en del af Hue Secure-serien, så du kan samle belysning og sikkerhed i samme app. Det er et godt valg, hvis du allerede har Hue-pærer og vil have en samlet løsning til dit smarte hjem.</p>
HTML,
			'good'    => [ 'Hue-brugere', 'Samlet smart home', 'Kablet strøm' ],
			'less'    => [ 'Dig, der vil have et billigt valg' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en videodørklokke</h2><p>En videodørklokke skal passe til din dør, dit netværk og din hverdag. Her er de vigtigste ting at overveje.</p>
<h3>Kablet eller batteri</h3><p>En kablet dørklokke sluttes til din eksisterende dørklokkeledning og får konstant strøm. Du slipper for at lade, men skal have ledning ved døren. En batteridrevet dørklokke kan sættes op alle steder, men batteriet skal lades. Nogle modeller kan begge dele.</p>
<h3>Opløsning og synsfelt</h3><p>2K giver skarpere billeder end 1080p, især når du zoomer ind på ansigter eller pakker. Et bredt synsfelt og en visning fra top til tå gør, at du kan se både besøgende og pakker på jorden.</p>
<h3>Lagring og abonnement</h3><p>Nogle dørklokker gemmer optagelser lokalt, andre i skyen mod et abonnement. Tjek, hvad du får uden abonnement, og hvor længe du kan gemme klip. Lokal lagring er praktisk, hvis du vil undgå månedlige udgifter.</p>
<h3>Wifi og strøm</h3><p>En videodørklokke har brug for stabilt wifi ved døren. Er signalet svagt, kan <a href="/bedste-mesh-wifi/">mesh wifi</a> løse problemet. Husk også en kompatibel ringeklokke inde i huset, hvis du vil høre dørklokken, og tjek, at dørklokken passer til din dørkarm.</p>
<h3>Privatliv</h3><p>Videodørklokken bør pege mod din egen dør og indgang, ikke mod naboens dør, fællesarealer eller offentlig vej. Respektér naboernes privatliv, og sæt dig ind i de gældende regler, før du installerer den. Bor du i lejlighed eller andelsbolig, bør du spørge udlejer eller bestyrelsen først.</p>
<h3>Mere sikkerhed</h3><p>Vil du have kameraer rundt om huset, kan du læse vores guide til <a href="/bedste-overvaagningskamera/">overvågningskameraer</a>. Se også alle <a href="/smart-home/videodoerklokker/">videodørklokker</a> og andre produkter i <a href="/smart-home/">smart home</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken videodørklokke er bedst?', 'Eufy Video Doorbell S220 er et godt allround-valg med 2K-billede og lokal lagring uden månedlige gebyrer. Ring Video Doorbell Wired er en enkel og billig kablet løsning.' ],
		[ 'Skal en videodørklokke have ledning?', 'Nej, der findes både kablede og batteridrevne modeller. Kablede får konstant strøm, mens batteridrevne kan sættes op uden ledning.' ],
		[ 'Kan jeg installere en videodørklokke selv?', 'Ja, de fleste kan monteres selv med skruer og en skruetrækker. Kablede modeller kræver, at du tilslutter dig dørklokkeledningen.' ],
		[ 'Kræver en videodørklokke abonnement?', 'Det afhænger af modellen. Nogle gemmer optagelser lokalt uden abonnement, andre kræver abonnement for at gemme klip i skyen.' ],
		[ 'Hvor længe holder batteriet i en videodørklokke?', 'Det varierer meget. Nogle modeller holder op til seks måneder på en opladning, men det afhænger af brug og temperatur.' ],
		[ 'Kan en videodørklokke se i mørke?', 'Ja, de fleste har nattesyn, så du kan se, hvem der står ved døren, også efter solnedgang.' ],
		[ 'Hvad betyder 2K i en videodørklokke?', '2K betyder, at billedet har højere opløsning end almindelig 1080p. Det giver flere detaljer, især når du zoomer ind.' ],
		[ 'Må jeg have en videodørklokke, der optager naboen?', 'Dørklokken bør kun pege mod din egen dør. Optag ikke naboens indgang eller offentlig vej, og tjek de gældende regler.' ],
		[ 'Hvor højt skal jeg montere en videodørklokke?', 'Cirka 120–140 cm over jorden er normalt, så du får ansigter i billedet. Tjek producentens anbefaling for din model.' ],
		[ 'Fungerer en videodørklokke uden wifi?', 'Nej, de fleste kræver wifi for at sende video til din telefon. Svagt signal ved døren kan forbedres med en mesh-løsning eller en repeater.' ],
	],
];
