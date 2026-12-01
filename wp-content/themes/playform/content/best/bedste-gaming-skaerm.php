<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-gaming-skaerm',
	'keyword'  => 'gaming skærm',
	'title'    => 'Gaming skærm: Vores bud på de 5 bedste gaming skærme til pc og konsol',
	'excerpt'  => 'En god gaming skærm giver flydende bevægelser og skarpe detaljer. Her er vores bud på de 5 bedste gaming skærme fra de butikker, vi samarbejder med – fra billig 200 Hz til QD-OLED, 4K og ultrawide.',
	'more_cat' => 'skaerme',
	'intro'    => <<<'HTML'
<p>Hvis du spiller på pc, er skærmen lige så vigtig som grafikkortet. Den afgør, hvor flydende bevægelserne ser ud, hvor hurtigt billedet reagerer, og hvor meget af spillets detaljer du faktisk får at se. En skærm med høj opdateringshastighed giver en tydelig fordel i hurtige spil, og et godt panel gør også film og serier bedre.</p><p>Her er fem gaming skærme, der dækker forskellige behov og budgetter: en billig 200 Hz-skærm til de første skridt, en QHD-skærm med bedste værdi, en QD-OLED til dig, der vil have de dybeste sorte, en 4K-skærm til detaljerne og en kurvet ultrawide til de medrivende spil.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4038986183130',
			'price'   => 2999,
			'name'    => 'AOC Q27G4ZDR 26,5" QD-OLED',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => '26,5" QD-OLED med QHD-opløsning på 2560 x 1440, 240 Hz og HDMI 2.1.',
			'why'     => <<<'HTML'
<p>AOC Q27G4ZDR kombinerer QD-OLED-billedkvalitet med hurtig og responsiv ydeevne, og det gør den til et stærkt valg til både konkurrencespil og medrivende spil. Panelet er QD-OLED, så sorte nuancer bliver rigtig sorte, og kontrasten er langt dybere end på en almindelig LCD-skærm.</p>
<p>Opløsningen er QHD (2560 x 1440), og opdateringshastigheden er 240 Hz, hvilket giver meget flydende bevægelser i hurtige spil. HDMI 2.1 er med, så du også kan tilslutte en moderne konsol. Den er et godt valg til dig, der vil have OLED til gaming uden at betale for en endnu større skærm.</p>
HTML,
			'good'    => [ 'Hurtige og medrivende spil', 'Dig, der vil have dyb kontrast', 'Pc og konsol' ],
			'less'    => [ 'Meget lyse rum', 'Kontorarbejde med statiske vinduer hele dagen' ],
		],
		[
			'ean'     => '0199273698066',
			'price'   => 999,
			'name'    => 'Lenovo LOQ 24-10 24"',
			'role'    => 'Billigste',
			'reviews' => [],
			'verdict' => '23,8" Full HD IPS-skærm med 200 Hz og lav MPRT-responstid.',
			'why'     => <<<'HTML'
<p>Lenovo LOQ 24-10 er skabt til flydende gaming og daglig brug. Panelet er et hurtigt Full HD IPS-panel med stabile betragtningsvinkler, og opdateringshastigheden er 200 Hz. En lav MPRT-responstid hjælper med at reducere slør i hurtige bevægelser.</p>
<p>På 23,8 tommer passer den til et almindeligt skrivebord, og den er et godt valg til dig, der vil prøve en høj opdateringshastighed uden at bruge mange penge. Den er især god til hurtige spil, hvor billedet skal være roligt.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Hurtige spil', 'Lille skrivebord' ],
			'less'    => [ 'Dig, der vil have høj opløsning' ],
		],
		[
			'ean'     => '6941948709072',
			'price'   => 1249,
			'name'    => 'Xiaomi G27Qi 2026 27"',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => '27" QHD IPS-skærm med 200 Hz, 1 ms responstid, 178° betragtningsvinkler og Adaptive-Sync/AMD FreeSync Premium.',
			'why'     => <<<'HTML'
<p>Xiaomi G27Qi giver skarpe QHD-billeder på et 27" IPS-panel med 200 Hz opdateringshastighed og 1 ms responstid. Opløsningen på 2560 x 1440 er et fornuftigt kompromis for de fleste grafikkort, og bredere betragtningsvinkler på 178° gør, at farverne holder sig, selv når du ikke sidder lige foran.</p>
<p>Adaptive-Sync og AMD FreeSync Premium hjælper mod rykkede billeder, når billedhastigheden skifter. Den er et godt valg, hvis du vil have QHD og høj opdateringshastighed til en pris, der ligger markant under OLED.</p>
HTML,
			'good'    => [ 'QHD og 200 Hz til en fornuftig pris', 'Spil på pc', 'Dig, der også arbejder på skærmen' ],
			'less'    => [ 'Dig, der vil have OLED' ],
		],
		[
			'ean'     => '4038986682688',
			'price'   => 3298,
			'name'    => 'AOC G4 U27G4R 27" 4K',
			'role'    => 'Bedst til 4K',
			'reviews' => [],
			'verdict' => '27" 4K Ultra HD-skærm med 3840 x 2160 pixel, 1 ms responstid og indbygget USB-hub.',
			'why'     => <<<'HTML'
<p>AOC G4 U27G4R er en 27 tommer gaming skærm med 4K Ultra HD-opløsning på 3840 x 2160 pixel. Så høj en opløsning giver ekstra skarpe detaljer i spil, der kan trække den, og tekst og grafik ser skarpere ud, også når du arbejder.</p>
<p>Responstiden er 1 ms, og skærmen har et indbygget USB-hub, som gør det nemt at tilslutte tastatur, mus og headset. Husk, at 4K stiller store krav til grafikkortet, så den passer bedst til en kraftig pc eller til dig, der også ser meget film og serier.</p>
HTML,
			'good'    => [ 'Skarp grafik i 4K', 'Film, serier og spil', 'Dig, der har et kraftigt grafikkort' ],
			'less'    => [ 'Dig, der prioriterer højeste billedhastighed' ],
		],
		[
			'ean'     => '4711377392426',
			'price'   => 2190,
			'name'    => 'MSI MAG 342CQRF E20 34"',
			'role'    => 'Bedst til ultrawide',
			'reviews' => [],
			'verdict' => '34" kurvet gaming-skærm med UWQHD 3440 x 1440, 200 Hz, Rapid VA, 1 ms og HDR.',
			'why'     => <<<'HTML'
<p>MSI MAG 342CQRF E20 er en 34 tommer kurvet ultrawide med UWQHD-opløsning på 3440 x 1440 og 200 Hz opdateringshastighed. Panelet er et Rapid VA med 1 ms responstid og 300 cd/m², og kurven omslutter dig, så spil føles mere medrivende.</p>
<p>Skærmen har 2 x HDMI og DisplayPort. Ultrawide er især godt til racerspil, rollespil og simulationer, hvor du vil have et bredt synsfelt, og det er også praktisk, hvis du arbejder på samme skærm om dagen.</p>
HTML,
			'good'    => [ 'Racerspil og rollespil', 'Medrivende oplevelser', 'Dig, der også arbejder på skærmen' ],
			'less'    => [ 'Lille skrivebord', 'Konkurrencespil, hvor et smalt billede er en fordel' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en gaming skærm</h2><p>Der er mange tal på en gaming skærm, og de betyder ikke lige meget. Her er de ting, der gør størst forskel.</p>
<h3>Opdateringshastighed: Hz</h3><p>Opdateringshastigheden fortæller, hvor mange gange i sekundet billedet opdateres. 60 Hz er standard, men 144 Hz og derover giver en tydeligt blødere oplevelse i hurtige spil. For at udnytte det skal din pc kunne levere nok billeder i sekundet, så tænk også på grafikkortet.</p>
<h3>Opløsning: Full HD, QHD eller 4K</h3><p>Full HD er til de mindre skærme og de svagere grafikkort. QHD (2560 x 1440) er det gode kompromis på 27 tommer, og 4K giver mest detalje, men kræver et kraftigt grafikkort. Til ultrawide er 3440 x 1440 en udbredt opløsning.</p>
<h3>Paneltype: IPS, VA og OLED</h3><p>IPS har gode farver og betragtningsvinkler, VA har høj kontrast og ofte lavere pris, og OLED har selvlysende pixels med dybe sorte nuancer og meget hurtig respons. OLED giver det smukkeste billede til spil, men er sjældent så lyst som LCD og kan få indbrænding, hvis statiske billeder står på skærmen i meget lang tid.</p>
<h3>Responstid, Sync og tilslutning</h3><p>Lav responstid giver mindre slør i hurtige scener. G-Sync og FreeSync synkroniserer skærmen med grafikkortet og hjælper mod rykkede billeder. Spiller du på konsol, så tjek, at skærmen har HDMI 2.1. Se også vores guide til <a href="/bedste-computerskaerm/">computerskærm</a>, hvis du også arbejder på skærmen, og find tilbehør som <a href="/bedste-gaming-mus/">gaming mus</a> og <a href="/computer/tastaturer/">tastaturer</a>. Hele udvalget af <a href="/computer/skaerme/">skærme</a> finder du her.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste gaming skærm?', 'Det afhænger af dit budget og dit grafikkort. AOC Q27G4ZDR med QD-OLED er et stærkt valg, mens Xiaomi G27Qi giver QHD og 200 Hz til en lavere pris.' ],
		[ 'Hvor mange Hz skal en gaming skærm have?', '144 Hz er et godt udgangspunkt, og 200 til 240 Hz giver endnu blødere bevægelser. Husk, at din pc skal levere nok billeder i sekundet for at udnytte det.' ],
		[ 'Er QHD bedre end Full HD til gaming?', 'QHD (2560 x 1440) giver mere detalje og skarphed end Full HD, især på 27 tommer. Til gengæld kræver det et stærkere grafikkort.' ],
		[ 'Er 4K gaming værd det?', 'Hvis du har et kraftigt grafikkort, giver 4K meget skarpe billeder. Ellers er QHD med høj opdateringshastighed ofte en bedre kombination.' ],
		[ 'Hvad er forskellen på IPS, VA og OLED?', 'IPS har gode farver, VA har høj kontrast, og OLED har dybe sorte nuancer og meget hurtig respons. OLED er ofte dyrere og mindre lys end LCD.' ],
		[ 'Er en kurvet skærm bedre til gaming?', 'En kurvet skærm kan føles mere medrivende, især på ultrawide. Den er ikke bedre til alle spil, men er populær til racerspil og rollespil.' ],
		[ 'Hvad betyder FreeSync og G-Sync?', 'Det er teknologier, der synkroniserer skærmens opdateringshastighed med grafikkortets billedhastighed. De hjælper mod rykkede og revnede billeder i spil.' ],
		[ 'Kan jeg bruge en gaming skærm til konsol?', 'Ja, mange gaming skærme virker fint med konsol. Tjek, at skærmen har HDMI 2.1, hvis du vil have 120 Hz og 4K fra en moderne konsol.' ],
		[ 'Kan en OLED skærm få indbrænding?', 'Ja, i teorien kan statiske billeder, der står i meget lang tid, give skygger. Ved almindelig brug med spil og film er det sjældent et problem.' ],
		[ 'Hvilken størrelse gaming skærm skal jeg vælge?', 'Til skrivebordet passer 24 til 27 tommer bedst, mens 32 tommer og ultrawide på 34 tommer giver mere plads og medrivende spil, hvis skrivebordet kan rumme dem.' ],
	],
];
