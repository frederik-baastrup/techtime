<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata og generel købsrådgivning. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-forstaerker',
	'keyword'  => 'forstærker',
	'title'    => 'Forstærker: Vores bud på de 5 bedste hifi-forstærkere og stereoreceivere',
	'excerpt'  => 'Forstærkeren er hjertet i et hifi-anlæg. Her er vores bud på de 5 bedste forstærkere fra de butikker, vi samarbejder med – fra den kompakte til den streamende og den klassiske receiver.',
	'more_cat' => 'forstaerkere',
	'intro'    => <<<'HTML'
<p>Forstærkeren er anlæggets knudepunkt. Her kobler du kilderne på, her styrer du lydstyrken, og her får højttalerne den strøm, de skal bruge. En god forstærker er ikke spektakulær at se på, men den afgør, hvor roligt og kontrolleret musikken lyder.</p><p>Valget afhænger af dine kilder. Skal du bruge den til pladespiller, streaming, tv eller en blanding? Og skal den kunne klare store højttalere eller små reolmodeller? Her er fem forstærkere, der dækker forskellige scenarier: den klassiske hifi-forstærker, den billige og kompakte, den smarte med wifi, streamingforstærkeren og den komplette stereoreceiver.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5055300418012',
			'price'   => 3495,
			'name'    => 'Cambridge AX A35',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Hifi-forstærker med 4 x RCA, phono-indgang og minijack, og fem stjerner fra What Hi-Fi.',
			'why'     => <<<'HTML'
<p>Cambridge AX A35 er forstærkeren for dig, der vil have en klassisk hifi-forstærker med god byggekvalitet. Den har fire RCA-indgange, en phono-indgang til pladespilleren og et minijack, så du kan tilslutte både cd-afspiller, tv og telefon.</p><p>Forstærkeren har modtaget fem stjerner af What Hi-Fi, og byggekvaliteten beskrives som lækker. Den er et solidt valg til stuen og til en pladespiller, hvis du vil have et anlæg, der kan holde i mange år.</p>
HTML,
			'good'    => [ 'Pladespiller og cd', 'Dem, der vil have en klassisk forstærker', 'Langsigtet anlæg' ],
			'less'    => [ 'Dem, der vil streame direkte uden ekstra udstyr' ],
		],
		[
			'ean'     => '3700795191637',
			'price'   => 1999,
			'name'    => 'Elipson Connect 250 Mini',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Mini-forstærker med wifi, Bluetooth, AUX ind og ud og 2 x 50 watt i klasse D.',
			'why'     => <<<'HTML'
<p>Elipson Connect 250 Mini er en kompakt forstærker med wifi og Bluetooth, hvilket gør den til en enkel måde at få streaming ind i anlægget. Den leverer 2 x 50 watt i klasse D og har AUX både ind og ud.</p><p>Den fylder lidt og passer til mindre stuer, kontorer og køkkener med et par reolhøjttalere. Forstærkere i klasse D er kendt for at være effektive og køre koldt.</p>
HTML,
			'good'    => [ 'Streaming', 'Små rum', 'Reolhøjttalere' ],
			'less'    => [ 'Store højttalere i store rum' ],
		],
		[
			'ean'     => '9120035829375',
			'price'   => 1499,
			'name'    => 'Pro-Ject Receiver Box S',
			'role'    => 'Billigst og kompakt',
			'reviews' => [],
			'verdict' => 'Smart kompakt forstærker med FM-tuner og fjernbetjening.',
			'why'     => <<<'HTML'
<p>Pro-Ject Receiver Box S er en kompakt forstærker med indbygget FM-tuner. Der følger en fjernbetjening med, så du kan styre lydstyrken fra sofaen.</p><p>Den er et godt første skridt ind i hifi, hvis du vil have en lille og enkel enhed til et par højttalere. Brug den, hvor pladsen er trang, eller hvor du vil have en samlet enhed med radio.</p>
HTML,
			'good'    => [ 'Små rum', 'Dem, der vil have radio', 'Første forstærker' ],
			'less'    => [ 'Dem, der vil have streaming indbygget' ],
		],
		[
			'ean'     => '0602581806080',
			'eans'    => [ '0602581806080', '0795847057231' ],
			'price'   => 3099,
			'name'    => 'WiiM Amp',
			'role'    => 'Til streaming',
			'reviews' => [],
			'verdict' => 'Streamingforstærker til multirum med understøttelse af en række avancerede teknologier og tilslutningsmuligheder.',
			'why'     => <<<'HTML'
<p>WiiM Amp er en streamingforstærker, der kan forvandle et par højttalere til et moderne musiksystem. Den er lavet til multirum, så du kan have musik flere steder i hjemmet og styre det hele fra en app.</p><p>Den passer til dig, der primært lytter via streaming, og som vil have en forstærker, der er klar til netværket fra start. Tilslutningsmulighederne gør den fleksibel til både stuen og andre rum.</p>
HTML,
			'good'    => [ 'Streaming', 'Multirum', 'Dem, der bruger telefonen som kilde' ],
			'less'    => [ 'Dem, der vil have en klassisk forstærker med mange analoge indgange' ],
		],
		[
			'ean'     => '5055300418104',
			'price'   => 4795,
			'name'    => 'Cambridge AX R100',
			'role'    => 'Komplet stereoreceiver',
			'reviews' => [],
			'verdict' => 'Hifi-receiver med analoge og digitale indgange, FM-radio og Bluetooth.',
			'why'     => <<<'HTML'
<p>Cambridge AX R100 er en stereoreceiver, der samler forstærker, radio og Bluetooth i én enhed. Den har både analoge og digitale indgange, så du kan koble tv, cd-afspiller og andre kilder til.</p><p>Med FM-radio og Bluetooth indbygget er den et komplet centrum i stuen. Den passer til dig, der vil have et anlæg, der kan det hele, uden at du skal købe en masse ekstra enheder.</p>
HTML,
			'good'    => [ 'Komplet anlæg', 'Radio og Bluetooth', 'Tv og cd' ],
			'less'    => [ 'Lavt budget' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en forstærker</h2><p>Forstærkere ligner hinanden udefra, men der er klare forskelle på funktion og pasform til dit setup.</p>
<h3>Integreret forstærker, receiver eller streamer</h3><p>En integreret forstærker samler for- og effektforstærker og er den klassiske hifi-forstærker. En stereoreceiver har desuden radio. En streamingforstærker har netværk og wifi og afspiller musik fra apps og tjenester. Vælg efter, hvad du lytter til.</p>
<h3>Indgange</h3><p>Tæl dine kilder: pladespiller (kræver phono-indgang, hvis forstærkeren skal forstærke signalet), cd-afspiller, tv og streamer. Optiske og digitale indgange er praktiske til tv. Tjek, at forstærkeren har nok til dit behov.</p>
<h3>Effekt og højttalere</h3><p>Effekten i watt skal passe til højttalerne. Små reolhøjttalere i mindre rum har sjældent brug for stor effekt, mens større højttalere i store rum kan kræve mere. Højttalerens følsomhed og impedans spiller også ind.</p>
<h3>Klasse A/B og klasse D</h3><p>Klasse A/B er den klassiske opbygning. Klasse D er effektiv og kompakt og er blevet meget udbredt. Begge kan lyde fremragende i gode designs.</p>
<p>Til forstærkeren skal du bruge højttalere: se vores guide til <a href="/bedste-hifi-hoejttalere/">hifi højttalere</a>. Til vinyl kan du læse om <a href="/bedste-pladespiller/">pladespillere</a>. Se alle <a href="/lyd/forstaerkere/">forstærkere og receivere</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste forstærker?', 'Cambridge AX A35 er vores bud på det bedste samlede valg: en klassisk hifi-forstærker med god byggekvalitet.' ],
		[ 'Hvad er forskellen på forstærker og receiver?', 'En receiver har forstærker og radio i samme enhed, hvor en forstærker kun forstærker.' ],
		[ 'Skal jeg have phono-indgang?', 'Kun hvis du skal bruge en pladespiller uden indbygget phono-forstærker. Ellers er det ikke nødvendigt.' ],
		[ 'Hvor mange watt skal en forstærker have?', 'Det afhænger af højttalere og rum. Små rum med reolhøjttalere klarer sig med moderat effekt.' ],
		[ 'Hvad er klasse D?', 'Klasse D er en effektiv forstærkeropbygning, der fylder lidt og afgiver lidt varme.' ],
		[ 'Kan jeg streame via en forstærker?', 'Ja, hvis den har wifi eller Bluetooth som f.eks. Elipson Connect 250 Mini eller WiiM Amp.' ],
		[ 'Kan jeg koble tv til en forstærker?', 'Ja, via optisk, RCA eller HDMI ARC, afhængigt af forstærkerens indgange.' ],
		[ 'Hvad er en integreret forstærker?', 'En integreret forstærker kombinerer for- og effektforstærker i én enhed og er den mest almindelige hifi-forstærker.' ],
		[ 'Skal forstærkeren passe til mine højttalere?', 'Ja, tjek effekt, følsomhed og impedans, så de arbejder godt sammen.' ],
		[ 'Kan jeg bruge en forstærker uden højttalere?', 'Nej, højttalere skal tilsluttes, ellers kan forstærkeren tage skade. Brug høretelefoner eller højttalere.' ],
	],
];
