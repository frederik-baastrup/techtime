<?php
/**
 * Ny købsguide (1. dec. 2026). Fakta kun fra butikkernes produktdata. Ingen påstand om egne afprøvninger.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-robotstoevsuger',
	'keyword'  => 'robotstøvsuger',
	'title'    => 'Robotstøvsuger: Vores bud på de 5 bedste robotstøvsugere til hjemmet',
	'excerpt'  => 'Hvilken robotstøvsuger skal du vælge? Her er vores bud på de 5 bedste robotstøvsugere fra de butikker, vi samarbejder med – fra den prisvenlige til modeller med selvrensende station.',
	'more_cat' => 'robotstoevsugere',
	'intro'    => <<<'HTML'
<p>En robotstøvsuger tager hverdagens støvsugning og gulvvask ud af din kalender. Du trykker start eller lader den køre efter skema, og så klarer den gulvene, mens du laver noget andet. Det er især rart i hjem med børn, kæledyr eller lange hår, hvor gulvet hurtigt bliver beskidt igen.</p><p>Udvalget spænder fra enkle modeller til robotter med station, der selv tømmer støvbeholderen og vasker moppepuderne. Her er fem robotstøvsugere, der dækker forskellige behov og budgetter: en alsidig favorit, en prisvenlig model, en med selvrensende moppe, en kraftig topmodel og en kompakt station-robot til mindre hjem.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '6936905906915',
			'price'   => 2799,
			'name'    => 'Roborock Qrevo 2 Pro',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Robotstøvsuger og moppe med 25.000 Pa sugekraft og dock, der vasker moppepuderne med 75 °C varmt vand.',
			'why'     => <<<'HTML'
<p>Roborock Qrevo 2 Pro er robotten for dig, der vil have mest muligt klaret uden at røre ved den. Sugekraften er på 25.000 Pa, så den tager både hår, krummer og støv. En roterende sidebørste gør rengøringen af hjørner bedre, og de anti-filtrede børster mindsker behovet for at klippe hår ud af børsterne.</p>
<p>Docken vasker moppepuderne med 75 °C varmt vand, og robotten returnerer moppepuderne til docken, når den støvsuger tæpper. Det betyder, at tæpperne ikke bliver våde. Det er et stærkt valg til hjem med både hårde gulve og tæpper, hvor du vil have en automatisk løsning.</p>
HTML,
			'good'    => [ 'Hjem med både tæpper og hårde gulve', 'Dig, der vil have en selvbetjent løsning', 'Hjem med kæledyr eller lange hår' ],
			'less'    => [ 'Lille budget' ],
		],
		[
			'ean'     => '6936905901217',
			'price'   => 1490,
			'name'    => 'Roborock Q7 TF',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => '10.000 Pa sugestyrke, moppefunktion med justerbare vandtilstande og selv-rensende anti-filter børste.',
			'why'     => <<<'HTML'
<p>Roborock Q7 TF er til dig, der vil have en rigtig robotstøvsuger uden at betale for en station. Med 10.000 Pa sugestyrke tager den almindeligt støv og snavs, og den kan også moppe med justerbare vandtilstande, så du kan tilpasse fugten efter gulvet.</p>
<p>Robotten har en tilpasset rengøring af tæpper, og den kan gemme separate kort til forskellige etager. Den selv-rensende anti-filter børste gør vedligeholdelsen lettere. Det er et godt første valg, hvis du aldrig har haft en robot, og vil se, hvordan den passer ind i din hverdag.</p>
HTML,
			'good'    => [ 'Første robotstøvsuger', 'Mindre budget', 'Flere etager' ],
			'less'    => [ 'Dig, der vil have automatisk tømning og moppevask' ],
		],
		[
			'ean'     => '0194644209216',
			'price'   => 3499,
			'name'    => 'Eufy Omni C28',
			'role'    => 'Bedst til gulvvask',
			'reviews' => [],
			'verdict' => '5-i-1 robot med HydroJet selvrensende rullemoppe, DuoSpiral filterfri børste og 15.000 Pa.',
			'why'     => <<<'HTML'
<p>Eufy Omni C28 er valget, hvis gulvvask er lige så vigtigt som støvsugning. Den selvrensende rullemoppe renser sig selv i realtid, så den ikke bare smører snavs rundt. Robotten leverer 15.000 Pa sugekraft og har en DuoSpiral-børste, som er filterfri, så hår ikke sætter sig fast.</p>
<p>Der er indbygget AI-forhindringsgenkendelse, der hjælper robotten med at undgå ting på gulvet, og det hele er samlet i en 5-i-1-robot. Det er en alsidig robot til dig, der vil have rene gulve med mindre vedligeholdelse.</p>
HTML,
			'good'    => [ 'Hjem med mange hårde gulve', 'Dig, der vil have mindre manuel vask', 'Gulve med ting, der skal undgås' ],
			'less'    => [ 'Mange tykke tæpper' ],
		],
		[
			'ean'     => '6979181920657',
			'eans'    => [ '6979181920640' ],
			'price'   => 5199,
			'name'    => 'Dreame L50 Ultra AE',
			'role'    => 'Kraftfuld topmodel',
			'reviews' => [],
			'verdict' => '28.000 Pa sugeevne, 100 °C ThermoHub til moppepuder og TriCut-børste mod hårfiltring.',
			'why'     => <<<'HTML'
<p>Dreame L50 Ultra AE er til dig, der vil have en topmodel med kraftig sugeevne. Den leverer 28.000 Pa, og basestationen vasker moppepuderne ved 100 °C med ThermoHub. Det giver en hygiejnisk moppe, og stationen har en selvrensende DryBoard.</p>
<p>TriCut-børsten reducerer hårfiltring, og den ekstra rækkevidde med Dual Flex Arm hjælper i hjørner og langs kanter. Pathfinder-teknologien hjælper robotten med at navigere. En stærk robot til store hjem og travle familier, hvor gulvene bliver brugt meget.</p>
HTML,
			'good'    => [ 'Store hjem', 'Travle familier', 'Dig, der vil have kraft og automatik' ],
			'less'    => [ 'Lille budget' ],
		],
		[
			'ean'     => '6970135036530',
			'price'   => 2399,
			'name'    => 'Ecovacs Deebot mini',
			'role'    => 'Bedst til mindre hjem',
			'reviews' => [],
			'verdict' => 'Kompakt robot med all-in-one OMNI-station, 9.000 Pa sugekraft og roterende moppesystem.',
			'why'     => <<<'HTML'
<p>Ecovacs Deebot mini er en kompakt robot, som kommer med en mini All-in-One OMNI-station. Sugekraften er på op til 9.000 Pa, og robotten har en roterende moppe, der vasker gulvet. ZeroTangle 2.0 hjælper mod filtrede hår på børsten, og TrueMapping 2.0 kortlægger hjemmet.</p>
<p>Støvbeholderen er på 1,8 liter, vandtanken på 260 ml, og lydniveauet er 55 dB. Det er en god løsning til lejligheder og mindre hjem, hvor du vil have en station, men ikke har plads til en stor robot.</p>
HTML,
			'good'    => [ 'Lejligheder', 'Dig, der vil have station i lille format', 'Stille drift' ],
			'less'    => [ 'Meget store boliger' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en robotstøvsuger</h2><p>Robotstøvsugere fås i mange udgaver, og de sælges ofte med lange lister af funktioner. Her er de ting, der gør forskellen i hverdagen.</p>
<h3>Sugekraft og børster</h3><p>Sugekraften måles i Pa (pascal), og højere tal giver bedre evne til at samle snavs fra tæpper og sprækker. Til hårde gulve er 5.000–10.000 Pa ofte nok, mens tæpper og kæledyrshår drager nytte af mere. Børstens udformning er mindst lige så vigtig: En børste, der modvirker hårfiltring, sparer dig for meget klipning og rengøring.</p>
<h3>Støvsuger eller støvsuger og moppe</h3><p>Mange robotter kan både suge og vaske gulv. Moppefunktionen er god til at fjerne fine støvlag og pletter på fliser, parket og laminat. Husk, at en robot ikke erstatter en grundig gulvvask en gang imellem. Har du mange tæpper, så vælg en model, der kan løfte moppen eller undgå tæpper, når den vasker.</p>
<h3>Station eller ingen station</h3><p>En station med automatisk tømning og moppevask betyder, at du sjældent skal røre ved robotten. Stationer fylder mere og koster mere, men sparer tid. En robot uden station er billigere og passer fint, hvis du er okay med at tømme støvbeholderen manuelt.</p>
<h3>Navigation og apps</h3><p>Robotter med laser eller kamera kortlægger hjemmet og kører systematisk i rækker, i stedet for at ramle rundt. Appen lader dig sætte skemaer, vælge rum og lave forbudte zoner. Mulighed for flere kort er en fordel, hvis du bor på flere etager. Vil du udbygge dit smarte hjem, kan du se vores udvalg af <a href="/smart-home/robotstoevsugere/">robotstøvsugere</a> og andre smarte løsninger i <a href="/smart-home/">smart home</a>.</p>
<h3>Lyd og vedligeholdelse</h3><p>Lydniveauet er vigtigt, hvis robotten kører, mens du er hjemme. Regn med at skifte filtre, børster og moppepuder med jævne mellemrum. Ryd gulvet for kabler og små genstande, før robotten kører, så undgår du, at den sidder fast.</p>
HTML,
	'faq'      => [
		[ 'Hvilken robotstøvsuger er bedst?', 'Den bedste robotstøvsuger afhænger af dit hjem og budget, men Roborock Qrevo 2 Pro er et stærkt allround-valg. Til et mindre budget er Roborock Q7 TF et godt udgangspunkt.' ],
		[ 'Hvor mange Pa skal en robotstøvsuger have?', 'Til hårde gulve er 5.000–10.000 Pa ofte nok. Har du tæpper eller kæledyr, giver 15.000 Pa og derover bedre rengøring.' ],
		[ 'Kan en robotstøvsuger erstatte en almindelig støvsuger?', 'Den kan klare den daglige støvsugning, men hjørner, trapper og polstrede møbler kræver stadig en almindelig støvsuger af og til.' ],
		[ 'Skal jeg have en robot med moppefunktion?', 'Det er en fordel, hvis du har mange hårde gulve, fordi robotten fjerner fint støv og lette pletter. Har du mest tæpper, har du mindre gavn af moppen.' ],
		[ 'Hvad er en selvtømmende station?', 'Stationen tømmer robottens støvbeholder, så du ikke skal gøre det efter hver tur. Mange stationer vasker og tørrer også moppepuderne.' ],
		[ 'Kan en robotstøvsuger tage hår fra kæledyr?', 'Ja, men vælg en model med børste, der modvirker hårfiltring, og med høj sugekraft. Tøm beholderen jævnligt, hvis du har meget hår.' ],
		[ 'Kan en robotstøvsuger køre på tæpper?', 'De fleste kan køre på almindelige tæpper. Høje og lange tæpper kan være en udfordring, og franser kan sætte sig fast, så tjek producentens anbefalinger.' ],
		[ 'Hvor ofte skal jeg rengøre en robotstøvsuger?', 'Tøm støvbeholderen efter behov og rens børster og sensorer en gang om ugen. Skift filtre og moppepuder efter producentens anvisning.' ],
		[ 'Er en robotstøvsuger høj i lyd?', 'Lyden varierer efter model og sugekraft. De fleste har en stille tilstand, og du kan lade robotten køre, når du er ude.' ],
		[ 'Kan en robotstøvsuger køre på flere etager?', 'Ja, hvis den kan gemme flere kort. Du bærer robotten op, og den genkender etagen via sit kort.' ],
	],
];
