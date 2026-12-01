<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata og generel købsrådgivning. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-dab-radio',
	'keyword'  => 'DAB radio',
	'title'    => 'DAB radio: Vores bud på de 5 bedste DAB-radioer til køkken, stue og soveværelse',
	'excerpt'  => 'En god DAB radio giver klar lyd og masser af kanaler. Her er vores bud på de 5 bedste DAB radioer fra de butikker, vi samarbejder med – fra retro og trækabinet til bærbare og internetradioer.',
	'more_cat' => 'radioer',
	'intro'    => <<<'HTML'
<p>Radio er stadig en fast del af mange danskeres morgenrutine. Nyheder i køkkenet, musik i værkstedet og en blid lyd, når man falder i søvn. DAB-radioen er blevet standarden: Den giver klar lyd uden den susen, FM kan have, og et bredt udvalg af kanaler.</p><p>Her er fem DAB-radioer, der dækker forskellige rum: den kompakte i træ, den klassiske med sleep-timer, den billige retro, den bærbare til terrassen og internetradioen med tusindvis af stationer.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4711317998541',
			'eans'    => [ '4711317998541', '4711317998282' ],
			'price'   => 1499,
			'name'    => 'Sangean DDR-8',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Genopladelig DAB+/FM-RDS-radio i ægte træfiner med Bluetooth 5.2, OLED-display, alarm og op til 18 timers spilletid.',
			'why'     => <<<'HTML'
<p>Sangean DDR-8 er en kompakt radio i ægte træfiner, der ser pæn ud i både køkken og stue. Den kan DAB+ og FM med RDS og har Bluetooth 5.2, så du også kan streame musik fra telefonen.</p><p>OLED-displayet er nemt at aflæse, og alarmfunktionen gør den til en god vækkeur. Batteriet giver op til 18 timers spilletid, så du kan flytte den rundt i hjemmet.</p>
HTML,
			'good'    => [ 'Køkken og stue', 'Soveværelse med alarm', 'Dem, der vil flytte radioen rundt' ],
			'less'    => [ 'Dem, der vil have stereolyd' ],
		],
		[
			'ean'     => '5038301309930',
			'eans'    => [ '5038301309930', '5038301309695' ],
			'price'   => 1499,
			'name'    => 'Roberts Revival Uno BT',
			'role'    => 'Til sengebordet',
			'reviews' => [],
			'verdict' => 'DAB, DAB+ og FM-radio med Bluetooth, dobbelt alarm, snooze og sleep-timer.',
			'why'     => <<<'HTML'
<p>Roberts Revival Uno BT er radioen til sengebordet. Den modtager FM, DAB og DAB+ og har Bluetooth, så du også kan afspille lyd fra din telefon. Den har dobbelt alarm, snooze og sleep-timer, så den både vækker dig og kan falde i søvn med dig.</p><p>Roberts er kendt for klassiske radioer, og Revival-serien bygger videre på det. Det er et godt valg til dig, der vil have en enkel radio, der gør det, den skal.</p>
HTML,
			'good'    => [ 'Soveværelse', 'Dobbelt alarm', 'Dem, der vil have klassisk radio' ],
			'less'    => [ 'Dem, der vil have internetradio' ],
		],
		[
			'ean'     => '4895229163287',
			'price'   => 899,
			'name'    => 'Philips TAV2000DB "The Janet"',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Bærbar retroradio med DAB+/FM, Bluetooth 5.4 og varm monolyd fra en 6,35 cm fuldtonehøjttaler.',
			'why'     => <<<'HTML'
<p>Philips TAV2000DB, kaldet The Janet, kombinerer 1950’er-inspireret design med digital FM/DAB+-tuning. Den er en bærbar retroradio og streamer også via Bluetooth 5.4.</p><p>Lyden kommer fra en 6,35 cm fuldtonehøjttaler og er mono, hvilket giver en varm og enkel lyd. Den passer til køkkenet eller kontoret, hvor du vil have en pæn radio til en lav pris.</p>
HTML,
			'good'    => [ 'Køkken og kontor', 'Retrostil', 'Lavt budget' ],
			'less'    => [ 'Dem, der vil have stereolyd' ],
		],
		[
			'ean'     => '0850070430456',
			'eans'    => [ '0850070430456', '0850070430494', '0850070430470', '0850070430487' ],
			'price'   => 1999,
			'name'    => 'Tivoli Audio PAL+ BT',
			'role'    => 'Til terrassen',
			'reviews' => [],
			'verdict' => 'Bærbar Bluetooth-højttaler med vejrbestandigt kabinet, over 10 timers afspilning, USB-C-opladning og DAB/DAB+/DMB/FM-tuner.',
			'why'     => <<<'HTML'
<p>Tivoli Audio PAL+ BT er en bærbar radio og højttaler i ét. Kabinettet er vejrbestandigt, så den kan stå på terrassen eller i haven, og den har over 10 timers afspilning og hurtigopladning via USB-C.</p><p>Den har digital DAB/DAB+/DMB/FM-tuner, og Bluetooth 5.0 lader dig streame fra telefonen. Det rene, minimalistiske design holder betjeningen enkel.</p>
HTML,
			'good'    => [ 'Terrasse og have', 'Dem, der vil have flytbar lyd', 'Enkel betjening' ],
			'less'    => [ 'Dem, der vil have stereolyd' ],
		],
		[
			'ean'     => '4711317996974',
			'eans'    => [ '4711317996974', '4711317996950', '4711317996967' ],
			'price'   => 1999,
			'name'    => 'Sangean WFR-28BT',
			'role'    => 'Til internetradio',
			'reviews' => [],
			'verdict' => 'Bærbar internetradio med DAB+/FM, Bluetooth, Spotify Connect og over 15.000 stationer.',
			'why'     => <<<'HTML'
<p>Sangean WFR-28BT er til dig, der vil have mere end de lokale stationer. Den er en bærbar internetradio med DAB+/FM og kan hente over 15.000 stationer fra hele verden via wifi. Dual-band wifi-understøttelsen giver en stabil forbindelse.</p><p>Bluetooth og Spotify Connect gør den til en alsidig højttaler, og avancerede EQ-indstillinger lader dig tilpasse lyden efter smag og rum.</p>
HTML,
			'good'    => [ 'Internetradio', 'Spotify Connect', 'Dem, der vil have mange stationer' ],
			'less'    => [ 'Lavt budget' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en DAB radio</h2><p>Digital radio er enkelt at bruge, men det er værd at vide, hvad forskellene er.</p>
<h3>DAB eller DAB+</h3><p>DAB+ er den nyere og mere effektive standard. En radio, der kun kan DAB, kan ikke modtage DAB+-udsendelser. Vælg derfor en radio, der understøtter DAB+, og gerne også FM.</p>
<h3>Netstrøm, batteri og bærbarhed</h3><p>Nogle radioer kører på netstrøm, andre har indbygget batteri, så du kan flytte dem rundt. Bærbare modeller er praktiske i haven og i køkkenet.</p>
<h3>Bluetooth og internetradio</h3><p>Bluetooth gør radioen til en højttaler for din telefon. Internetradio giver adgang til tusindvis af stationer via wifi og kan afspille podcasts og streaming. Det er en stor fordel, hvis du vil lytte til udenlandske stationer.</p>
<h3>Lyd, display og alarm</h3><p>Mono er fint til tale og radio, mens stereo giver mere lyd til musik. Et tydeligt display og en god alarmfunktion er praktisk, især hvis radioen skal stå ved sengen. Antennen kan betyde meget for modtagelsen.</p>
<p>Leder du efter en stor lyd, kan du se vores guides til <a href="/bedste-bluetooth-hoejttaler/">bluetooth højttalere</a> eller <a href="/bedste-forstaerker/">forstærkere</a>. Se alle <a href="/lyd/radioer/">radioer og DAB</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste DAB radio?', 'Sangean DDR-8 er vores bud på det bedste samlede valg: kompakt, i træ og med Bluetooth og batteri.' ],
		[ 'Hvad er forskellen på DAB og DAB+?', 'DAB+ er den nyere standard med bedre lyd og effektivitet. En DAB-radio kan ikke modtage DAB+-udsendelser.' ],
		[ 'Skal jeg bruge en DAB radio, hvis jeg har FM?', 'Mange stationer sendes digitalt, så en DAB+-radio giver flere muligheder og bedre lyd.' ],
		[ 'Kan jeg høre radio uden internet?', 'Ja, DAB+ og FM kræver ikke internet. Kun internetradio gør.' ],
		[ 'Hvad er en internetradio?', 'En internetradio henter stationer via wifi og giver adgang til tusindvis af kanaler fra hele verden.' ],
		[ 'Kan en DAB radio spille musik fra telefonen?', 'Ja, hvis den har Bluetooth, kan du streame musik fra telefonen.' ],
		[ 'Hvordan får jeg bedre modtagelse?', 'Træk antennen helt ud, flyt radioen nærmere et vindue og prøv at dreje den.' ],
		[ 'Er mono eller stereo bedst?', 'Mono er fint til tale og nyheder. Stereo giver mere lyd til musik.' ],
		[ 'Hvor længe holder batteriet?', 'Det afhænger af model og lydstyrke. Sangean DDR-8 giver op til 18 timers spilletid.' ],
		[ 'Kan en DAB radio bruges som vækkeur?', 'Ja, mange modeller har alarm, snooze og sleep-timer, som Roberts Revival Uno BT.' ],
	],
];
