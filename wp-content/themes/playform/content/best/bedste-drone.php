<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-drone',
	'keyword'  => 'drone',
	'title'    => 'Drone: Vores bud på de 4 bedste droner til begyndere og til dig, der vil mere',
	'excerpt'  => 'Hvilken drone skal du vælge? Her er vores bud på de 4 bedste droner fra de butikker, vi samarbejder med – fra kompakt kameradrone til FPV-oplevelse og håndfri optagelse.',
	'more_cat' => 'droner',
	'intro'    => <<<'HTML'
<p>En drone åbner for helt nye vinkler på ferieturen, familiefesten eller den lokale skov. Fra luften ser selv kendte steder anderledes ud, og med en god kameradrone kan du optage billeder og video, som ellers ville kræve en helikopter. Nye modeller er blevet lettere at flyve, og mange har indbyggede sikkerhedsfunktioner, der hjælper begyndere.</p><p>Her er fire droner, der dækker forskellige ønsker: en kompakt allrounder til begyndere, en FPV-drone til dig, der vil mærke hastigheden, en håndfri kameradrone og en billig drone til de første flyvninger. Læs også vores råd om regler og sikkerhed nedenfor, før du letter første gang.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '6937224131767',
			'eans'    => [ '6937224131736' ],
			'price'   => 1890,
			'name'    => 'DJI Neo 2',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Kompakt kameradrone på 151 g med 4K-optagelser og styring med gestus eller stemme.',
			'why'     => <<<'HTML'
<p>DJI Neo 2 er dronen for dig, der vil i luften uden besvær. Den vejer kun 151 g og er kompakt, smart og sikker for alle, uanset om du er ny til droner eller har erfaring. Du kan optage cinematiske 4K-videoer og styre dronen med gestus eller stemme.</p>
<p>Den lette vægt og den enkle styring gør den god til selfies, rejser og familieture. Den findes både som drone alene og i en Fly More Combo med ekstra tilbehør, og begge versioner passer til dig, der vil prøve at flyve drone for første gang.</p>
HTML,
			'good'    => [ 'Begyndere', 'Rejser og familieture', 'Selfies og små videoer' ],
			'less'    => [ 'Professionel filmproduktion' ],
		],
		[
			'ean'     => '6941565980090',
			'price'   => 3290,
			'name'    => 'DJI Avata 2',
			'role'    => 'Bedst til FPV',
			'reviews' => [],
			'verdict' => 'FPV-drone på 377 g med 155° synsfelt og 4K-optagelser til tætte, dynamiske billeder.',
			'why'     => <<<'HTML'
<p>DJI Avata 2 er dronen for dig, der vil have en fordybende FPV-oplevelse. FPV betyder, at du ser verden gennem dronens kamera, som om du selv sidder i den. Avata 2 giver forbedret billedkvalitet, sikkerhed og batterilevetid.</p>
<p>Med et 155° synsfelt og 4K-optagelser kan du lave tætte, dynamiske optagelser fra små steder, ved træer, trapper og i bevægelse. Dronen vejer 377 g. Den er et oplagt valg til dig, der vil mærke fart og opleve noget anderledes, og som er klar til at øve dig.</p>
HTML,
			'good'    => [ 'FPV-oplevelser', 'Dynamiske optagelser', 'Dig, der vil mærke hastighed' ],
			'less'    => [ 'Rene begyndere uden flyveerfaring' ],
		],
		[
			'ean'     => '6977791921453',
			'price'   => 5598,
			'name'    => 'HOVERAir X1 Pro',
			'role'    => 'Bedst til håndfri optagelse',
			'reviews' => [],
			'verdict' => 'Sammenklappelig kameradrone på 191,5 g med håndflade-start, op til 4K 60 fps og fuldt propelbur.',
			'why'     => <<<'HTML'
<p>HOVERAir X1 Pro er til dig, der ikke vil have en fjernbetjening i hånden. Dronen starter fra din håndflade og optager automatiske, dynamiske optagelser med mere end ti flyvetilstande. Videoen er op til 4K ved 60 fps.</p>
<p>Dronen er sammenklappelig og vejer 191,5 g, og den har et fuldt propelbur, som beskytter både propeller og omgivelser. Den er designet til håndfri optagelse, så den passer godt til dig, der vil filme dig selv under sport, ture og aktiviteter.</p>
HTML,
			'good'    => [ 'Håndfri optagelse', 'Sport og ture', 'Dig, der ikke vil flyve manuelt' ],
			'less'    => [ 'Dig, der vil have fuld manuel kontrol' ],
		],
		[
			'ean'     => '5706751048197',
			'price'   => 467,
			'name'    => 'Denver DCH-350',
			'role'    => 'Billigste indgang',
			'reviews' => [],
			'verdict' => 'Drone med indbygget HD-kamera og stor batterikapacitet til dig, der vil prøve at flyve.',
			'why'     => <<<'HTML'
<p>Denver DCH-350 er til dig, der vil prøve droneflyvning uden at bruge mange penge. Dronen har et indbygget HD-kamera, en stor batterikapacitet og avancerede flyvefunktioner, så du kan tage luftbilleder og videoer.</p>
<p>Det er en god model til de første flyveture, hvor du øver dig i at styre og få fornemmelsen for, hvordan en drone opfører sig. Vil du senere have bedre kameraer og mere automatik, kan du opgradere til en større model.</p>
HTML,
			'good'    => [ 'De første flyvninger', 'Lille budget', 'Dig, der vil prøve en drone' ],
			'less'    => [ 'Krævende video- og fotoopgaver' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en drone</h2><p>Droner varierer meget i pris, størrelse og funktioner. Det rigtige valg afhænger af, hvad du vil bruge dronen til, og hvor meget du vil lære.</p>
<h3>Størrelse og vægt</h3><p>Små og lette droner er lettere at tage med og kræver færre formaliteter, men de kan have sværere ved blæst. Større droner er mere stabile og har ofte bedre kameraer. Vægten har også betydning for de regler, der gælder for dig som flyver.</p>
<h3>Kamera og billedkvalitet</h3><p>Se efter 4K-video, hvis du vil have skarpe optagelser. En gimbal eller stabilisering holder billedet roligt, også når dronen bevæger sig. Hvis du kun vil filme til sociale medier, er en kompakt drone med 4K rigeligt. Til mere seriøst arbejde skal du have et større kamera og en stabil gimbal.</p>
<h3>Batteritid og flyvetid</h3><p>Flyvetiden er typisk kort, ofte under en halv time pr. batteri. Et ekstra batteri eller en Fly More Combo med flere batterier gør, at du kan filme længere. Husk også, at kulde og blæst kan forkorte flyvetiden.</p>
<h3>Sikkerhed og automatiske funktioner</h3><p>Sensorer, propelbur og automatisk hjemflyvning hjælper dig, især som begynder. Start med at øve dig på et åbent område langt fra mennesker, bygninger og træer. Læs vejledningen, før du flyver første gang.</p>
<h3>Regler for droneflyvning</h3><p>Der gælder regler for droneflyvning i Danmark. Tjek Trafikstyrelsens regler for registrering og krav til flyveren, og find ud af, hvor der er flyveforbud, før du flyver. Undgå at flyve over mennesker og private haver, og tag hensyn til naboers og andres privatliv.</p>
<h3>Mere udstyr til billeder og video</h3><p>Vil du have et kamera, der kan tages med på ture, kan du læse vores guide til <a href="/bedste-actionkamera/">actionkameraer</a>. Se også alle <a href="/foto-drone/droner/">droner</a> og andet i <a href="/foto-drone/">foto og drone</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilken drone er bedst til begyndere?', 'En kompakt, let drone med automatiske funktioner og sikkerhedssensorer er bedst. DJI Neo 2 er et godt valg til begyndere.' ],
		[ 'Skal jeg registrere min drone?', 'Der gælder regler for registrering og krav til flyveren afhængigt af dronens vægt og kamera. Tjek Trafikstyrelsens regler, før du flyver.' ],
		[ 'Hvor længe kan en drone flyve?', 'De fleste kameradroner flyver ti til tredive minutter pr. batteri. Det varierer med model, vejr og flyvestil.' ],
		[ 'Hvad er en FPV-drone?', 'FPV betyder first person view. Du ser dronens kamerabillede direkte, som om du sidder i den, og det giver en fordybende flyveoplevelse.' ],
		[ 'Kan jeg flyve med drone over alt?', 'Nej, der er flyveforbudszoner, blandt andet ved lufthavne, og regler om afstand til mennesker og bygninger. Tjek altid, hvor du må flyve.' ],
		[ 'Hvad er en Fly More Combo?', 'Det er en pakke, der typisk indeholder ekstra batterier og tilbehør. Den giver længere flyvetid, før du skal lade op.' ],
		[ 'Hvad skal jeg være opmærksom på ved en billig drone?', 'Billige droner har ofte enklere kameraer og færre sikkerhedsfunktioner. De er gode til at øve sig, men giver ikke samme billedkvalitet som dyrere modeller.' ],
		[ 'Kan en drone flyve i regn og blæst?', 'De fleste droner er ikke beregnet til regn og kraftig vind. Flyv kun i roligt vejr og tjek producentens anbefaling.' ],
		[ 'Kan jeg flyve en drone indendørs?', 'Små droner med propelbur kan flyves indendørs, hvis du har plads. Pas på mennesker, kæledyr og skrøbelige ting.' ],
		[ 'Skal jeg have en forsikring til min drone?', 'Det er en god idé at undersøge, om din indboforsikring eller en ansvarsforsikring dækker droneflyvning, før du flyver.' ],
	],
];
