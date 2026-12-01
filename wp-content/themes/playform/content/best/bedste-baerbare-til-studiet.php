<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-baerbare-til-studiet',
	'keyword'  => 'bærbar til studiet',
	'title'    => 'Bærbar til studiet: Vores bud på de 5 bedste bærbare computere til studerende',
	'excerpt'  => 'Studiet kræver en computer, der kan skrive, google, holde til forelæsninger og passe i budgettet. Her er vores bud på de 5 bedste bærbare til studiet fra de butikker, vi samarbejder med – nye og brugte.',
	'more_cat' => 'baerbare',
	'intro'    => <<<'HTML'
<p>Som studerende skal din computer kunne næsten alt: tage noter i timen, skrive opgaver, afholde videomøder, streame forelæsninger og holde til en dag på biblioteket uden at du leder efter en stikkontakt. Samtidig har de fleste et stramt budget, så det handler om at få mest muligt for pengene uden at ende med en computer, der er for langsom efter to semestre.</p><p>Vi har valgt fem bærbare, der alle holder sig inden for et studiebudget. Du finder en ny Mac, to Chromebooks i forskellige størrelser og to brugte computere, hvor du får mere hardware for pengene. Hver har sine styrker, og vi fortæller, hvem de passer til, så du kan vælge ud fra dit fag og dine vaner.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0195950853551',
			'price'   => 6196,
			'name'    => 'Apple MacBook Neo 13"',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Ny 13" MacBook Neo med A18 Pro, 8 GB RAM, 256 GB SSD og dansk tastatur.',
			'why'     => <<<'HTML'
<p>MacBook Neo er den nye Mac, der gør det muligt at komme ind i Apples verden til en pris, der er til at overskue. Den har en A18 Pro-chip med 6-kerners CPU og 5-kerners GPU, 8 GB RAM og 256 GB SSD, hvilket er rigeligt til noter, opgaver, PDF-læsning, streaming og de fleste studieprogrammer.</p>
<p>Skærmen er en 13" Liquid Retina, så teksten står skarpt, og tastaturet er dansk. Computeren er ny, og den passer til dig, der vil have en bærbar, der skal følge dig gennem hele uddannelsen. Har du allerede en iPhone eller en iPad, fungerer tingene godt sammen.</p>
HTML,
			'good'    => [ 'Humaniora, samfundsfag og de fleste fag', 'Dig, der har en iPhone', 'Hele studietiden' ],
			'less'    => [ 'Fag, der kræver Windows-programmer' ],
		],
		[
			'ean'     => '4711636249829',
			'price'   => 7173,
			'name'    => 'ASUS Chromebook Plus CX34',
			'role'    => 'Bedst til skrivearbejde',
			'reviews' => [],
			'verdict' => '14" Chromebook Plus med Intel Core 5 120U, 16 GB RAM, 256 GB SSD og 180° hængsel.',
			'why'     => <<<'HTML'
<p>ASUS Chromebook Plus CX34 er til dig, der skriver meget, arbejder i Google Docs eller Office i browseren og læser artikler hele dagen. Med 16 GB RAM og en Intel Core 5 120U er den hurtigere end mange billige bærbare, og 14" Full HD-skærmen giver god plads til to vinduer ved siden af hinanden.</p>
<p>Chrome OS er enkelt at komme i gang med. Tjek dog, om dit studie kræver særlige programmer, som kun findes til Windows eller macOS, før du vælger en Chromebook.</p>
HTML,
			'good'    => [ 'Skrivearbejde og læsning', 'Cloud og Google-værktøjer', 'Dig, der vil have en enkel computer' ],
			'less'    => [ 'Fag med Windows- eller Mac-programmer' ],
		],
		[
			'ean'     => '4711636383196',
			'price'   => 3953,
			'name'    => 'ASUS Chromebook CZ12 Flip',
			'role'    => 'Billigste og mest kompakte',
			'reviews' => [],
			'verdict' => '12,2" Chromebook med flipdesign, berøringsskærm i 1920x1200, 4 GB RAM og 64 GB eMMC.',
			'why'     => <<<'HTML'
<p>ASUS Chromebook CZ12 Flip er den mest kompakte og billigste i udvalget, og den er til dig, der vil have noget at tage noter på i forelæsningen og ikke har brug for meget kraft. Skærmen er 12,2" med berøringsfunktion og kan klappes helt rundt, så du kan bruge den som tablet.</p>
<p>Chromebooken har 4 GB RAM og 64 GB lagerplads og kører Chrome OS, så den er bedst til skrivning, browsing og video. Den er en praktisk følgesvend i tasken, men den er ikke til tunge opgaver eller mange faner på én gang.</p>
HTML,
			'good'    => [ 'Noter og læsning', 'Dig, der vil have et lavt budget', 'Transport i tasken' ],
			'less'    => [ 'Mange programmer og faner', 'Tunge opgaver' ],
		],
		[
			'ean'     => '0196801388710',
			'price'   => 4599,
			'name'    => 'Lenovo ThinkPad T14 G3 (brugt)',
			'role'    => 'Bedst brugt til Windows',
			'reviews' => [],
			'verdict' => 'Brugt 14" ThinkPad med Core i5-1245U, 16 GB RAM, 256 GB SSD og Windows 11 Professionel.',
			'why'     => <<<'HTML'
<p>Lenovo ThinkPad T14 G3 er en brugt erhvervscomputer, der også passer fint til studiet. Du får en 14" skærm, en Intel Core i5-1245U, 16 GB RAM og 256 GB SSD, hvilket er en solid konfiguration til studiet.</p>
<p>Windows 11 Professionel er installeret, og computeren er til dig, der har brug for Windows-programmer og vil have god hukommelse for pengene. Fordi den er brugt, er det en god idé at læse produktbeskrivelsen om stand og garanti, før du bestiller.</p>
HTML,
			'good'    => [ 'Windows-programmer', 'Dig, der vil have mere RAM for pengene', 'Tekniske og samfundsfaglige fag' ],
			'less'    => [ 'Dig, der vil have en splinterny computer' ],
		],
		[
			'ean'     => '0194252049150',
			'price'   => 4299,
			'name'    => 'Apple MacBook Air 2020 M1 (brugt)',
			'role'    => 'Bedst brugt til Mac',
			'reviews' => [],
			'verdict' => 'Brugt 13" MacBook Air fra 2020 med M1-chip, 8 GB RAM og 256 GB SSD.',
			'why'     => <<<'HTML'
<p>MacBook Air fra 2020 med M1-chippen er et valg, som mange studerende overvejer, når de vil have en Mac til en lavere pris. Computeren er brugt, og den har 8 GB RAM og 256 GB SSD, hvilket rækker til noter, opgaver, streaming og de fleste studieprogrammer.</p>
<p>Fordi der er tale om en brugt model, varierer stand og lagerplads fra udbud til udbud. Er du villig til at gå på kompromis med alder for at få macOS og en anerkendt byggekvalitet, er den et godt bud til studiet.</p>
HTML,
			'good'    => [ 'Mac til et lavere budget', 'Noter og opgaver', 'Dig, der vil have macOS' ],
			'less'    => [ 'Dig, der vil have en splinterny computer' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en bærbar til studiet</h2><p>Studiecomputeren skal være billig nok til dit budget og stærk nok til at holde hele uddannelsen. Her er de ting, du bør kigge på.</p>
<h3>Hvilket system kræver dit studie?</h3><p>Tjek først, om dit studie kræver bestemte programmer. Nogle fag bruger programmer, der kun findes til Windows, andre køber du til Mac. Er du i tvivl, så spørg studiet, før du køber. Til almindelig skrivning, læsning og web fungerer både Windows, macOS og Chrome OS fint.</p>
<h3>RAM og lagerplads</h3><p>8 GB RAM er nok til de fleste studieopgaver, men 16 GB giver mere luft, hvis du har mange faner og programmer åbne. 256 GB SSD er nok til de fleste, især hvis du bruger skylagring til dokumenter. Er du i tvivl, så vælg mere RAM frem for mere lagerplads, for RAM kan ikke udvides på de fleste moderne bærbare.</p>
<h3>Batteri, vægt og skærm</h3><p>Du skal slæbe på computeren hele dagen, så vægten betyder noget. 13 til 14 tommer er et godt udgangspunkt. Batteriet bør række til en hel dag uden stikkontakt, og en skarp skærm gør det mere behageligt at læse i flere timer.</p>
<h3>Ny eller brugt</h3><p>En brugt computer giver ofte mere hardware for pengene, især hvis du vælger en erhvervsmodel som en ThinkPad. Til gengæld er batteriet slidt, og garantien kan være kortere. En ny computer koster mere, men du ved, hvad du får. Vil du se flere muligheder, så læs vores guide til <a href="/bedste-baerbare-computer/">bærbar computer</a>, se udvalget af <a href="/computer/brugte-computere/">brugte computere</a> eller find hele udvalget af <a href="/computer/baerbare/">bærbare computere</a>. Husk også en god <a href="/computer/mus/">mus</a> og et <a href="/computer/tastaturer/">tastatur</a>, hvis du læser hjemme.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste bærbare til studiet?', 'Det afhænger af dit fag og budget. MacBook Neo er et godt allround-valg, mens en brugt ThinkPad giver meget hardware for pengene, hvis du bruger Windows.' ],
		[ 'Hvor meget RAM skal jeg have i en studiecomputer?', '8 GB er nok til de fleste, men 16 GB er bedre, hvis du har mange faner åbne eller bruger tunge programmer. RAM kan sjældent udvides på moderne bærbare.' ],
		[ 'Kan jeg bruge en Chromebook til studiet?', 'Ja, hvis du primært skriver, læser og bruger webbaserede værktøjer. Tjek, at dit studie ikke kræver programmer, der kun findes til Windows eller macOS.' ],
		[ 'Skal jeg købe en MacBook eller en Windows-computer til studiet?', 'Vælg efter dine programmer og vaner. MacBook er enkel og har lang batteritid, mens Windows har flere programmer og et bredere prisudvalg.' ],
		[ 'Er en brugt bærbar en god idé til studiet?', 'Ja, især erhvervsmodeller som ThinkPad giver meget hardware for pengene. Læs om stand og garanti, og vær opmærksom på, at batteriet kan være slidt.' ],
		[ 'Hvor stor skal skærmen være på en studiecomputer?', '13 til 14 tommer er et godt kompromis mellem vægt og skærmplads. Kommer du sjældent ud af huset med computeren, kan 15 tommer også passe.' ],
		[ 'Hvor meget lagerplads skal en studiecomputer have?', '256 GB SSD er nok til de fleste, især hvis du bruger skylagring. Gemmer du mange store filer, som videoer og billeder, er 512 GB bedre.' ],
		[ 'Skal en studiecomputer have touchskærm?', 'Det er ikke et krav, men en touchskærm eller en computer, der kan klappes rundt, er praktisk til notetagning med en pen.' ],
		[ 'Hvor længe skal batteriet holde?', 'Vælg en computer, der kan klare en hel studiedag uden stikkontakt. Sammenlign batteritiden ved almindelig brug, ikke kun maksimale tal.' ],
		[ 'Findes der rabat til studerende?', 'Nogle butikker og producenter har studietilbud. Tjek de butikker, der er linket her, og dit studies indkøbsordning for aktuelle tilbud.' ],
	],
];
