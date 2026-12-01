<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-refurbished-baerbare',
	'keyword'  => 'brugt bærbar',
	'title'    => 'Brugt bærbar: Vores bud på de 5 bedste brugte bærbare computere til arbejde, studie og hjemmekontor',
	'excerpt'  => 'En brugt bærbar giver dig meget computer for pengene. Her er vores bud på de 5 bedste brugte bærbare computere fra de butikker, vi samarbejder med – fra den billige arbejdshest til den istandsatte MacBook.',
	'more_cat' => 'brugte-computere',
	'intro'    => <<<'HTML'
<p>En ny bærbar med de samme egenskaber som en solid erhvervsmodel koster hurtigt det dobbelte. Derfor vælger mange en brugt bærbar i stedet: du får en computer bygget til hverdagens arbejde, ofte med god skærm, godt tastatur og tilstrækkelig hukommelse, til en pris der er til at forstå. Samtidig er det en fornuftig ting at give en computer et nyt liv frem for at lade den ligge.</p><p>Det gælder om at kende forskel på de brugte bærbare. En istandsat erhvervsmodel, som er renset, kontrolleret og leveret med styresystem, er noget helt andet end en tilfældig computer fra en annonce. Her kigger vi på fem istandsatte modeller, der dækker forskellige behov: den prisvenlige, den alsidige, modellen til kontoret, den fra Apple og den med den store skærm.</p><p>Til sidst i guiden finder du en gennemgang af, hvad du skal kigge efter, når du køber brugt: processor, hukommelse, lager, kosmetisk stand og garanti.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5713552044891',
			'price'   => 3699,
			'name'    => 'Lenovo ThinkPad X13 G2',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Kompakt 13,3" erhvervsbærbar med Core i5, 16 GB RAM, 512 GB SSD og Windows 11 Pro i kosmetisk stand A.',
			'why'     => <<<'HTML'
<p>ThinkPad X13 G2 er den brugte bærbar, der rammer de fleste behov uden at give tabt på noget væsentligt. Du får en Intel Core i5-1145G7, 16 GB RAM og en 512 GB SSD, og det er en kombination, der er god nok til tekstbehandling, regneark, mange faner i browseren og videomøder på samme tid. Skærmen er på 13,3" med en opløsning på 1920x1200, så du får lidt mere højde at arbejde i end på en almindelig Full HD-skærm.</p>
<p>Computeren leveres med Windows 11 Pro, WiFi 6 og Bluetooth, og den er sat i kosmetisk stand A, som er den bedste. Den lille størrelse gør den let at have med i tasken, og den har det nordiske tastaturlayout. Det er et oplagt valg til dig, der skal bruge computeren hver dag og vil have noget, der ikke er for stort.</p>
HTML,
			'good'    => [ 'Arbejde og hjemmekontor', 'Dig, der tager computeren med', 'Dig, der vil have god plads til filer' ],
			'less'    => [ 'Dig, der vil have en stor skærm' ],
		],
		[
			'ean'     => '5711603074521',
			'price'   => 2399,
			'name'    => 'Lenovo ThinkPad T14 G1',
			'role'    => 'Billigste gode valg',
			'reviews' => [],
			'verdict' => 'Prisvenlig 14" erhvervsbærbar med Core i5, 16 GB RAM, 256 GB SSD og IPS-skærm i Full HD.',
			'why'     => <<<'HTML'
<p>ThinkPad T14 G1 er til dig, der vil have en brugbar bærbar til en lav pris. Den har en Intel Core i5-10310U, 16 GB RAM og en 256 GB SSD, og 16 GB er mere, end man ofte ser i de billigste modeller. Skærmen er en 14" IPS i Full HD, som giver gode betragtningsvinkler og en skarp visning af tekst og billeder.</p>
<p>Computeren leveres med Windows 10 Pro, men er markeret som klar til Windows 11, så du kan opgradere. Den har WiFi 6, Bluetooth og nordisk tastatur. Kosmetisk stand er BARGA1N, så der kan være synlige mærker på kabinettet, og det er en del af grunden til den lave pris. Til skolearbejde, mails og almindeligt kontorarbejde er den et solidt udgangspunkt.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Studie og skolearbejde', 'Mail, dokumenter og browser' ],
			'less'    => [ 'Dig, der går op i en pæn overflade' ],
		],
		[
			'ean'     => '5713552030207',
			'price'   => 3967,
			'name'    => 'HP EliteBook 840 G8',
			'role'    => 'Til kontoret og møderne',
			'reviews' => [],
			'verdict' => 'Istandsat 14" erhvervsbærbar med Core i5, 16 GB RAM, 256 GB SSD, Windows 11 Pro og Gigabit Ethernet.',
			'why'     => <<<'HTML'
<p>HP EliteBook 840 G8 er en erhvervsbærbar til dig, der arbejder meget på kontoret eller til møder. Den har en Intel Core i5-1145G7 med Iris Xe-grafik, 16 GB RAM og en 256 GB SSD, og skærmen er en 14" i Full HD. Det giver en computer, der kan klare et almindeligt arbejdsliv med mange åbne programmer.</p>
<p>Den har Gigabit Ethernet, så du kan koble den direkte til et netværk, hvis trådløst ikke er nok, og den leveres med Windows 11 Pro og nordisk tastatur. Kosmetisk stand er Grade B, så den kan have brugsspor. Det er et godt valg, hvis du vil have et andet mærke end ThinkPad og værdsætter netværksstikket.</p>
HTML,
			'good'    => [ 'Kontor og møder', 'Dig, der bruger netværkskabel', 'Alt-i-et til hverdagens arbejde' ],
			'less'    => [ 'Dig, der vil have den pæneste stand' ],
		],
		[
			'ean'     => '5713552043108',
			'price'   => 5397,
			'name'    => 'Apple MacBook Pro 13" M1',
			'role'    => 'Til Mac-brugeren',
			'reviews' => [],
			'verdict' => 'Istandsat MacBook Pro 13" med Apple M1, 8 GB RAM, 256 GB SSD og 2560 x 1600-skærm.',
			'why'     => <<<'HTML'
<p>MacBook Pro 13" med Apples M1-chip er for dig, der hører til Mac-verdenen eller gerne vil derhen. Den har 8 GB RAM, 256 GB SSD og en 13" skærm med opløsningen 2560 x 1600, så billeder og tekst står skarpt. Den er sat i space grey og har nordisk tastatur.</p>
<p>Computeren er istandsat og sat i Grade B, så kabinettet kan have mærker. Prisen er højere end for en brugt erhvervsbærbar med Windows, men du får et system, der er velkendt for kreative og for dem, der bruger en iPhone i hverdagen. Husk at 8 GB RAM og 256 GB lager er det, du får, og at det ikke kan udvides senere, så vælg den, hvis det passer til dit brug.</p>
HTML,
			'good'    => [ 'Dig, der bruger en iPhone', 'Skarp skærm til billeder og tekst', 'Skole, kreativt arbejde og hverdag' ],
			'less'    => [ 'Dig, der skal have meget lagerplads', 'Lavt budget' ],
		],
		[
			'ean'     => '0196800175861',
			'price'   => 3300,
			'name'    => 'Lenovo ThinkPad E15 Gen 4',
			'role'    => 'Med stor skærm og taltastatur',
			'reviews' => [],
			'verdict' => 'Brugt ThinkPad med Core i5-1235U, 8 GB RAM, 256 GB SSD, stor skærm og fuldt tastatur med taltastatur – Grade A.',
			'why'     => <<<'HTML'
<p>ThinkPad E15 Gen 4 er valget, hvis du vil have en stor skærm og et fuldt tastatur med taltastatur uden at betale for en ny computer. Den er udstyret med en Intel Core i5-1235U, 8 GB RAM og en 256 GB SSD og er solgt i Grade A.</p>
<p>Taltastaturet gør den oplagt, hvis du arbejder meget med tal, som i regnskab og bogholderi, og den store skærm giver plads til flere vinduer ved siden af hinanden. Den passer til kontoret og hjemmearbejdspladsen, hvor computeren mest står på skrivebordet. Er du meget på farten, er en mindre model som X13 mere bekvem at slæbe rundt med.</p>
HTML,
			'good'    => [ 'Regneark og bogholderi', 'Hjemmearbejdsplads', 'Dig, der vil have stor skærm' ],
			'less'    => [ 'Dig, der skal have computeren med hver dag' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en brugt bærbar</h2><p>En brugt bærbar kan være en rigtig god handel, hvis du ved, hvad du skal kigge efter. Her er de vigtigste punkter, inden du beslutter dig.</p>
<h3>Erhvervsmodeller holder bedst</h3><p>De mest populære brugte bærbare er erhvervsmodeller som ThinkPad og EliteBook. De er bygget til at blive brugt hver dag i mange år, har ofte gode tastaturer og en solid konstruktion, og der findes mange af dem på markedet, så priserne er lave. Det er derfor, de fylder så meget i guider som denne.</p>
<h3>Processor, hukommelse og lager</h3><p>For almindeligt arbejde er en Core i5 fra de seneste generationer et godt udgangspunkt. 8 GB RAM er det mindste, vi vil anbefale i dag, og 16 GB giver mere luft, hvis du har mange faner og programmer åbne. Til lager er en SSD en nødvendighed, fordi den gør opstart og programmer markant hurtigere end en gammel harddisk. 256 GB rækker til de fleste, men gemmer du mange billeder og videoer, bør du kigge efter 512 GB.</p>
<h3>Kosmetisk stand og garanti</h3><p>Butikkerne bruger forskellige betegnelser for, hvor pæn en computer er. Grade A er typisk den pæneste og Grade B har flere brugsspor, men det er kun en vejledning, og systemerne er ikke ens fra butik til butik. Tjek altid, hvad der menes, og om der følger garanti med. En computer, der er klargjort og renset af en forhandler, er tryggere end en privat annonce.</p>
<h3>Styresystem og batteri</h3><p>Kontrollér, at computeren leveres med et styresystem, og at det kan opdateres. Windows 11 Pro er det mest fremtidssikrede, men mange computere med Windows 10 kan opgraderes. Batteriets levetid er altid lidt kortere på en brugt computer end på en ny, så regn med, at du skal have strømforsyningen med. Skal du have en ny computer og vil se på det store udvalg, kan du se vores oversigt over <a href="/computer/brugte-computere/">brugte computere</a> og <a href="/computer/baerbare/">bærbare computere</a>. Skal du bruge ekstra lagerplads, kan du læse vores guide til <a href="/bedste-ekstern-harddisk/">ekstern harddisk</a>.</p>
HTML,
	'faq'      => [
		[ 'Er det en god idé at købe en brugt bærbar?', 'Ja, det er ofte en god idé. Du får en computer af højere kvalitet, end du kan få nyt til samme pris, og du skåner både miljø og pengepung. Vælg en istandsat model, så den er renset og klar til brug.' ],
		[ 'Hvad betyder refurbished?', 'Refurbished betyder, at computeren er brugt, men istandsat. Den er typisk renset, kontrolleret og leveret med styresystem. Kvaliteten afhænger af forhandleren, så læs altid beskrivelsen.' ],
		[ 'Hvilken brugt bærbar er bedst til skolearbejde?', 'En erhvervsbærbar som ThinkPad T14 eller X13 med Core i5, 8–16 GB RAM og en SSD er et godt valg. De kan klare tekstbehandling, mails, fremlæggelser og videomøder uden besvær.' ],
		[ 'Hvor meget RAM skal en brugt bærbar have?', 'Mindst 8 GB, hvis du vil have en computer, der føles hurtig i dag. 16 GB er bedre, hvis du arbejder med mange faner og programmer samtidig, og du slipper for at skulle opgradere senere.' ],
		[ 'Hvad betyder Grade A og Grade B?', 'Det er en betegnelse for den kosmetiske stand. Grade A er typisk den pæneste, mens Grade B har flere brugsspor. Betegnelserne varierer mellem butikker, så tjek forklaringen hos den forhandler, du køber hos.' ],
		[ 'Kan en brugt bærbar køre Windows 11?', 'Mange kan, men ikke alle. Computere med en nyere processor kan typisk opgraderes eller leveres med Windows 11 fra start. Se i beskrivelsen, hvilket system der følger med.' ],
		[ 'Hvor længe holder en brugt bærbar?', 'En velholdt erhvervsmodel kan holde i flere år endnu. Batteriet er den del, der slides mest, men det kan i mange tilfælde udskiftes, hvis det bliver nødvendigt.' ],
		[ 'Er en brugt MacBook en god idé?', 'Ja, hvis du kan lide macOS, og den har nok lager til dig. Husk, at RAM og lager ikke kan udvides på en MacBook, så vælg en model, der passer til dit behov fra starten.' ],
		[ 'Hvad skal jeg tjekke, når jeg køber en brugt bærbar?', 'Tjek processor, RAM, lager, skærmstørrelse, styresystem og kosmetisk stand. Se også efter, om der følger oplader og garanti med, og hvor længe garantien gælder.' ],
		[ 'Skal jeg vælge en med SSD?', 'Ja. En SSD gør computeren markant hurtigere i opstart og daglig brug end en traditionel harddisk, og det er derfor en SSD, vi anbefaler i alle valg her.' ],
	],
];
