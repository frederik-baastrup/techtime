<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-router',
	'keyword'  => 'router',
	'title'    => 'Router: Vores bud på de 5 bedste routere til hjemmet – fra budget til Wi-Fi 7',
	'excerpt'  => 'Hvilken router skal du vælge? Her er vores bud på de 5 bedste routere fra de butikker, vi samarbejder med – fra prisvenlig Wi-Fi 6 til Wi-Fi 7 med tri-band.',
	'more_cat' => 'routere',
	'intro'    => <<<'HTML'
<p>Routeren er hjertet i dit hjemmenetværk. Den sender internettet videre til telefoner, tv, computere og smarte enheder, og en dårlig router kan gøre selv det hurtigste abonnement langsomt. Mange sidder stadig med den router, de fik af internetudbyderen for mange år siden, og en ny kan give mærkbar forskel i dækning og stabilitet.</p><p>Her er fem routere, der dækker forskellige behov: en prisvenlig Wi-Fi 6, en billig Wi-Fi 7, en kraftigere Wi-Fi 6 til store boliger, en tri-band Wi-Fi 6E og en topmodel med Wi-Fi 7. Vi gennemgår også, hvad du skal vide om Wi-Fi-standarder, porte og placering.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4897098687215',
			'price'   => 999,
			'name'    => 'TP-Link Archer AX72',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Wi-Fi 6-router AX5400 med dual band, 4-port switch og gigabit-porte.',
			'why'     => <<<'HTML'
<p>TP-Link Archer AX72 er routeren for dig, der vil have mere ydelse end basismodellen. Den leverer AX5400-hastighed med Wi-Fi 6 og dual band og har en 4-port switch med gigabit-porte.</p>
<p>Den har ekstra kapacitet til mange enheder og passer godt til familier med flere skærme, spil og streaming. Det er et godt valg, hvis du vil have en kraftig router, som ikke er den dyreste.</p>
HTML,
			'good'    => [ 'Familier', 'Gaming og streaming', 'Mange enheder' ],
			'less'    => [ 'Dig, der vil have Wi-Fi 7' ],
		],
		[
			'ean'     => '4897098683040',
			'price'   => 588,
			'name'    => 'TP-Link Archer AX55',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Wi-Fi 6-router AX3000 med dual band, 4-port switch og gigabit-forbindelse.',
			'why'     => <<<'HTML'
<p>TP-Link Archer AX55 er til dig, der vil have en moderne router til en fornuftig pris. Den understøtter Wi-Fi 6 med AX3000-hastighed og arbejder på dual band. Den har en 4-port switch med gigabit-porte, så du kan tilslutte tv, konsol og computer med kabel.</p>
<p>Det er en solid router til de fleste hjem, hvor der er flere telefoner, computere og smarte enheder på nettet. Den er et godt valg, hvis du vil opgradere fra en ældre router uden at betale for topmodellens funktioner.</p>
HTML,
			'good'    => [ 'Lejligheder og mindre huse', 'Streaming og hjemmearbejde', 'Lavt budget' ],
			'less'    => [ 'Meget store boliger' ],
		],
		[
			'ean'     => '4711636177474',
			'price'   => 614,
			'name'    => 'ASUS RT-BE55',
			'role'    => 'Billigste Wi-Fi 7',
			'reviews' => [],
			'verdict' => 'Wi-Fi 7-router med 4-port switch, 2,5 GbE-port og dual band.',
			'why'     => <<<'HTML'
<p>ASUS RT-BE55 er til dig, der vil have Wi-Fi 7 uden at betale topmodelpris. Routeren understøtter Wi-Fi 7 og har en 4-port switch med en 2,5 GbE-port og 1 GbE-porte. Den arbejder på dual band.</p>
<p>Wi-Fi 7 gør dig klar til nye enheder og højere hastigheder. 2,5 GbE-porten er praktisk, hvis du har et hurtigt internetabonnement eller en NAS, der kan udnytte den. Husk, at du får mest ud af Wi-Fi 7, når dine enheder understøtter det.</p>
HTML,
			'good'    => [ 'Fremtidssikring', 'Hurtigt internet', 'Dig, der vil have Wi-Fi 7 billigt' ],
			'less'    => [ 'Dig, der har enheder uden Wi-Fi 7' ],
		],
		[
			'ean'     => '4897098687482',
			'price'   => 1061,
			'name'    => 'TP-Link Archer AXE75',
			'role'    => 'Bedst til Wi-Fi 6E',
			'reviews' => [],
			'verdict' => 'Tri-band Wi-Fi 6E-router AXE5400 med gigabit og HomeShield-sikkerhedssystem.',
			'why'     => <<<'HTML'
<p>TP-Link Archer AXE75 er til dig, der vil have det nye 6 GHz-bånd. Det er en tri-band Wi-Fi 6E-router med AXE5400-hastighed, kraftigt chipsæt og HomeShield-sikkerhedssystem. Routeren er klar til AR/VR og andre krævende opgaver.</p>
<p>Det ekstra bånd giver mindre støj og mere plads til enheder, der understøtter Wi-Fi 6E. Det er et godt valg til dig, der har mange enheder, og som vil have en stabil forbindelse i travle områder med mange andre netværk.</p>
HTML,
			'good'    => [ 'Mange enheder', 'Travle områder', 'Dig, der vil have 6 GHz' ],
			'less'    => [ 'Lavt budget' ],
		],
		[
			'ean'     => '4895252500141',
			'price'   => 1899,
			'name'    => 'TP-Link Archer BE550',
			'role'    => 'Bedst til Wi-Fi 7 tri-band',
			'reviews' => [],
			'verdict' => 'Tri-band Wi-Fi 7-router BE9300 med op til 9,2 Gbps.',
			'why'     => <<<'HTML'
<p>TP-Link Archer BE550 er til dig, der vil have en kraftig Wi-Fi 7-router. Den leverer BE9300 med tri-band og op til 9,2 Gbps samlet hastighed. Den har hurtige kablede forbindelser og et nyt design.</p>
<p>Routeren er lavet til 4K- og 8K-streaming, AR- og VR-gaming og hjem med mange enheder. Det er et godt valg til dig, der har hurtigt internet og mange nye enheder, og som vil have en router, der kan følge med i årevis.</p>
HTML,
			'good'    => [ 'Hurtigt internet', 'Gaming og VR', 'Hjem med mange enheder' ],
			'less'    => [ 'Lille budget' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en router</h2><p>Alle routere sender internet til dine enheder, men forskellene i hastighed, dækning og funktioner er store. Her er det vigtigste at overveje.</p>
<h3>Wi-Fi-standard</h3><p>Wi-Fi 5 er ældre og nok til mindre behov. Wi-Fi 6 er standard i dag og er god til hjem med mange enheder. Wi-Fi 6E tilføjer et ekstra 6 GHz-bånd, og Wi-Fi 7 giver endnu højere hastigheder og lavere forsinkelse. Du får kun fuld glæde af en ny standard, hvis dine enheder også understøtter den.</p>
<h3>Hastighed og bånd</h3><p>Tal som AX3000 og AX5400 er samlede teoretiske hastigheder og ikke den, du får på en enkelt enhed. Dual band bruger 2,4 og 5 GHz, mens tri-band har et ekstra bånd, som giver mere kapacitet. Tænk mere på antal enheder og dækning end på det høje tal.</p>
<h3>Porte og kablet forbindelse</h3><p>Se efter gigabit-porte, hvis du vil forbinde tv, konsol eller computer med kabel. En 2,5 GbE-port er nyttig, hvis dit internet er hurtigere end gigabit, eller hvis du har en NAS. Kabel er altid mere stabilt end wifi.</p>
<h3>Dækning og placering</h3><p>Placer routeren centralt, højt og i åbne omgivelser, ikke i et skab eller bag tv. I store huse eller huse med tykke vægge kan en enkelt router ikke altid dække alt. Her er <a href="/bedste-mesh-wifi/">mesh wifi</a> en bedre løsning.</p>
<h3>Sikkerhed og opsætning</h3><p>Skift standardadgangskoden, brug en stærk wifi-adgangskode, og hold routerens software opdateret. Mange routere har en app, der gør opsætningen enkel og giver forældrekontrol og gæstenet.</p>
<h3>Mere netværk</h3><p>Se alle <a href="/netvaerk/routere/">routere</a> og andet i <a href="/netvaerk/">netværk</a>. Har du smart home-udstyr som kameraer og dørklokker, kan en stabil router gøre en stor forskel – læs også vores guide til <a href="/bedste-overvaagningskamera/">overvågningskameraer</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken router er bedst?', 'TP-Link Archer AX72 er et godt allround-valg med Wi-Fi 6 og AX5400. Til lavt budget er Archer AX55 et godt udgangspunkt, og til Wi-Fi 7 er ASUS RT-BE55 en prisvenlig mulighed.' ],
		[ 'Hvad er forskellen på Wi-Fi 6 og Wi-Fi 7?', 'Wi-Fi 7 er nyere og giver højere hastigheder og lavere forsinkelse. Wi-Fi 6 er rigeligt til de fleste, men Wi-Fi 7 er mere fremtidssikret.' ],
		[ 'Skal jeg købe en ny router?', 'Det kan betale sig, hvis din router er flere år gammel, eller hvis du har dårlig dækning eller mange enheder. En ny router giver ofte stabilere forbindelse.' ],
		[ 'Hvad betyder AX3000 og AX5400?', 'Det er samlede teoretiske hastigheder på routerens bånd. De fortæller om kapaciteten, ikke hvad en enkelt enhed får.' ],
		[ 'Hvad er dual band og tri-band?', 'Dual band bruger to frekvensbånd, 2,4 og 5 GHz. Tri-band har et tredje bånd, som giver mere plads til enheder.' ],
		[ 'Hvor skal jeg placere min router?', 'Centralt i hjemmet, højt og åbent. Undgå skabe, gulv og placering bag metal eller tv.' ],
		[ 'Kan jeg bruge min egen router med min internetudbyder?', 'De fleste udbydere tillader det, men tjek, om dit abonnement kræver bestemt udstyr. Du skal selv indtaste login, hvis det kræves.' ],
		[ 'Er en dyr router bedre?', 'Ikke altid. En dyrere router giver mere kapacitet og flere porte, men en billigere model dækker de fleste behov.' ],
		[ 'Hvornår skal jeg vælge mesh wifi i stedet for en router?', 'Hvis du har et stort hus, flere etager eller tykke vægge, hvor en enkelt router ikke dækker alt, er mesh wifi ofte bedre.' ],
		[ 'Hvordan gør jeg wifi mere sikkert?', 'Skift standardadgangskoden, brug en stærk wifi-adgangskode og opdater routerens software. Brug gerne gæstenet til besøgende.' ],
	],
];
