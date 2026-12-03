<?php
namespace Playform\Feeds;

/**
 * Al opsætning for nichen ét sted: sitets navn, shops, kategoritræ, sorteringsregler og filtre.
 * Techtime (forbrugerelektronik). Samme kode som Kitzhen, Fitbase, Pizzalicious, Outdoorland, Koffee og Myappeal;
 * kun denne fil er særlig for nichen. Startede som kopi af Outdoorland 1. dec. 2026.
 */
final class Config {

	/** Sitets navn og kontaktoplysninger. Bruges af temaet (playform_site()) og importens tekster. */
	public static function site(): array {
		return [
			'name'     => 'Techtime',
			'domain'   => 'techtime.dk',
			'email'    => 'kontakt@techtime.dk',
			'niche'    => 'elektronik', // "Find elektronik fra …"
			'tagline'  => 'Høretelefoner, TV, computere, gaming og smart home fra de butikker, vi samarbejder med, samlet ét sted',
			'company'  => 'Mondae',
			'cvr'      => '37208329',
			'address'  => 'Rønnevej 19 B, kl., 5270 Odense N',
			'owner'    => 'Frederik Baastrup',
			'accent'   => '#008556', // logoets grønne (#00B876) gjort mørkere, så hvid tekst kan læses
		];
	}

	/** Nye, udsolgte varer oprettes ikke. Kendte varer bliver liggende som "ikke på lager". */
	public static function create_out_of_stock(): bool {
		return false;
	}

	/** Produkter, der ikke matcher en kategori, kommer slet ikke med. */
	public static function skip_uncategorized(): bool {
		return true;
	}

	/**
	 * Partner-ads feeds (partnerid 14854). Godkendt 1. dec. 2026. Venter på svar: Alabazar, CleanFriend, E-Gear,
	 * Enkl Sound, Paracon, Evermart, Føniks Computer, PixelGear, Preloved Electronics, Specialkamera, Wavell, WEBdanes.
	 * Netsound er godkendt, men har intet feed. Disconetto (scene-, DJ- og lysudstyr) er fravalgt.
	 * Kan overstyres med option 'playform_shops'.
	 */
	public static function shops(): array {
		$b        = 'https://www.partner-ads.com/dk/feed_udlaes.php?partnerid=14854';
		$defaults = [
			// Proshop: ca. 290.000 rækker (250 MB). Kun forbrugerkategorierne kommer med, og kun varer, vores regler kan placere.
			'proshop'         => [ 'name' => 'Proshop.dk', 'url' => "$b&bannerid=67757&feedid=1399", 'category_map' => self::proshop_map() ],
			'cilo'            => [ 'name' => 'Cilo', 'url' => "$b&bannerid=113769&feedid=3982" ],
			// MaxiPRO har kategorien "Hovedtelefoner" på alt (også tøj og knive) – kun vores regler afgør.
			'maxipro'         => [ 'name' => 'MaxiPRO', 'url' => "$b&bannerid=34242&feedid=292", 'category_map' => [ 'hovedtelefoner' => '?' ] ],
			'superprice'      => [ 'name' => 'Superprice.dk', 'url' => "$b&bannerid=49526&feedid=751" ],
			'powerbanken'     => [ 'name' => 'Powerbanken.dk', 'url' => "$b&bannerid=47361&feedid=673" ],
			'greenheroes'     => [ 'name' => 'Green Heroes', 'url' => "$b&bannerid=114950&feedid=4111" ],
			'pcservice'       => [ 'name' => 'PC Service Center', 'url' => "$b&bannerid=112353&feedid=3825" ],
			'hubshop'         => [ 'name' => 'Hubshop.dk', 'url' => "$b&bannerid=90209&feedid=2312" ],
			'droneland'       => [ 'name' => 'Droneland.dk', 'url' => "$b&bannerid=77664&feedid=1809" ],
			'robotteronline'  => [ 'name' => 'RobotterOnline.dk', 'url' => "$b&bannerid=99868&feedid=2853" ],
			'dalgaard'        => [ 'name' => 'Dalgaard-IT', 'url' => "$b&bannerid=102373&feedid=3024" ],
			'kreafunk'        => [ 'name' => 'Kreafunk', 'url' => "$b&bannerid=117289&feedid=4383" ],
			'soundliving'     => [ 'name' => 'Soundliving.dk', 'url' => "$b&bannerid=112626&feedid=3856" ],
			'flicks'          => [ 'name' => 'Flicks', 'url' => "$b&bannerid=116302&feedid=4256" ],
			'lippa'           => [ 'name' => 'Lippa.dk', 'url' => "$b&bannerid=103668&feedid=3115" ],
			'nordicprojektor' => [ 'name' => 'NordicProjektor', 'url' => "$b&bannerid=117248&feedid=4377" ],
			'screenbooster'   => [ 'name' => 'ScreenBooster.dk', 'url' => "$b&bannerid=113487&feedid=3953" ],
			'greylime'        => [ 'name' => 'GreyLime', 'url' => "$b&bannerid=90612&feedid=2334" ],
			// COMTEK (it-udstyr, godkendt 1. dec. 2026): meget erhverv – kun det, vores regler kan placere.
			'comtek'          => [ 'name' => 'COMTEK', 'url' => "$b&bannerid=74162&feedid=1643" ],
		];
		$custom = get_option( 'playform_shops' );
		return is_array( $custom ) && $custom ? $custom : $defaults;
	}

	/** Proshops forbrugerkategorier. Alt andet (toner, kabler, server, værktøj, legetøj, bøger …) kommer ikke med. */
	private static function proshop_map(): array {
		$cats = [ 'Hovedtelefonerheadset2', 'Baerbare Fest Hoejtalere', 'HiFi hoejtaler', 'Hjemmebio', 'Forstaerker', 'HiFi AV ReceiverAmplifier', 'Pladespiller', 'DAB netvaerks og clockradio', 'Mikrofon',
			'Fladskaerms TV', 'Projektor', 'Projektorlaerred',
			'Baerbar', 'Stationaer PC Mac', 'Stationaer Mini PC Barebone', 'Stationaer All In One', 'Skaerm', 'Tastatur', 'Mus', 'Webcam', 'Dockingstation', 'Harddisk Ekstern', 'NAS Server', 'Grafikkort',
			'Spillekonsol', 'Controller', 'Gamer Stol', 'VR', 'Spil tilbehoer',
			'Mobil', 'Tablet', 'Smartwatch Sportsur Aktivitetstracker', 'Powerbank',
			'Smart Home', 'Robotstoevsuger', 'Netvaerkskamera',
			'Kamera', 'Objektiv', 'Action kamera', 'Droner Helikopter',
			'Router firewall', 'Netvaerksudstyr Forlaenger til traadloes', 'Access Point' ];
		return array_fill_keys( array_map( 'mb_strtolower', $cats ), '?' );
	}

	/**
	 * Techtimes kategorier. 'match' testes først mod produktnavnet, derefter mod butikkens kategori.
	 * Rækkefølgen betyder noget: den første kategori, der matcher, vinder (gaming før lyd, så "gaming headset" lander
	 * under Gaming; smart home før foto, så "overvågningskamera" ikke bliver et kamera). Slugs må aldrig starte med "bedste-".
	 */
	public static function categories(): array {
		return [
			'gaming'        => [ 'name' => 'Gaming', 'match' => 'playstation|\\bps5\\b|xbox|nintendo|switch 2|steam deck|spillekonsol|konsol\\b|controller|gamepad|joystick|racerrat|racing ?wheel|gaming ?(headset|stol|chair|mus|mouse|tastatur|keyboard|skærm|monitor|bærbar|laptop|pc)|gamerstol|gamer ?stol|\\bvr\\b|meta quest|virtual reality|grafikkort|geforce|radeon', 'not' => 'spil til|\\bspil\\b(?!.*konsol)|cover|etui|taske|stand\\b|ladestation(?!.*controller)|skin\\b|sticker|kabel' ],
			'lyd'           => [ 'name' => 'Lyd', 'match' => 'høretelefon|hovedtelefon|headphone|earbuds?|earphones?|in-?ear|over-?ear|on-?ear|airpods|true wireless|højttaler|hoejtaler|speaker|soundbar|subwoofer|pladespiller|turntable|forstærker|amplifier|receiver|dac\\b|streamer|hifi|hi-fi|dab|radio\\b|clockradio|stereoanlæg|mikrofon|microphone', 'not' => 'kabel|cable|stik\\b|standere?|stander|beslag|vægbeslag|holder|ophæng|pude|ørepude|ear ?pads?|tonearm|headshell|nål\\b|pickup|slipmat|motorophæng|rengøring|bilradio|walkie|babyalarm|høreværn|sikkerhed' ],
			'tv-projektor'  => [ 'name' => 'TV & projektor', 'match' => '\\btv\\b|fladskærm|smart ?tv|google tv|android tv|projektor|projector|projektorlærred|lærred|streamingboks|chromecast|apple tv|fire tv', 'not' => 'beslag|vægbeslag|holder|stander|kabel|fjernbetjening|tv-?bord|tv-?møbel|antenne|lampe|pære' ],
			'computer'      => [ 'name' => 'Computer', 'match' => '^\\d{2}([.,]\\d)?\\s?("|”|″|&quot;)\\s|bærbar|laptop|notebook|macbook|chromebook|thinkpad|elitebook|surface|stationær|desktop|all-?in-?one|mini ?pc|imac|mac mini|skærm\\b|monitor|computerskærm|tastatur|keyboard|\\bmus\\b|mouse|webcam|dockingstation|docking station|ekstern harddisk|external (hdd|ssd)|portable ssd|\\bnas\\b', 'not' => 'taske|sleeve|cover|etui|oplader|adapter|batteri|kabel|skærmfilter|skærmbeskytter|beskyttelsesglas|rengøring|musemåtte|håndledsstøtte|skærmholder|monitorarm|beslag|toner|blæk|pc reparation|office|software' ],
			'mobil-tablet'  => [ 'name' => 'Mobil & tablet', 'match' => 'iphone|samsung galaxy|smartphone|mobiltelefon|\\bpixel \\d|oneplus|xiaomi|motorola|ipad|tablet|galaxy tab|e-?bogslæser|kindle|kobo|smartwatch|apple watch|galaxy watch|smartur|powerbank', 'not' => 'cover|etui|case\\b|skærmbeskytter|beskyttelsesglas|panserglas|holder|rem\\b|strap|armbånd|oplader(?!.*powerbank)|kabel|adapter|stylus|pen\\b|tastatur til|sportsur|pulsur|løbeur|cykelcomputer' ],
			'smart-home'    => [ 'name' => 'Smart home', 'match' => 'robotstøvsuger|robot ?vacuum|robotmoppe|smart home|smarthome|\\bhue\\b|smart ?(pære|lampe|stik|plug|lås|lock|termostat)|zigbee|matter|videodørklokke|video ?doorbell|dørklokke|overvågningskamera|netværkskamera|ip-?kamera|sikkerhedskamera|security camera|surveillance|udendørs ?kamera|indendørs ?kamera|wi-?fi[- ]?kamera|pan[/-]?tilt|\\bptz\\b|\\barlo\\b|\\beufy|tapo c\\d|unifi (camera|protect)|doorbell camera|babyalarm med video|google nest|amazon echo|homepod|smart ?display', 'not' => 'reservedel|filter|børste|sidebørste|støvpose|moppeklud|rampe|batteri til|kabel|beslag|monteringskit|hukommelseskort|sd-?kort' ],
			'foto-drone'    => [ 'name' => 'Foto & drone', 'match' => 'kamera\\b|camera\\b|spejlrefleks|systemkamera|mirrorless|kompaktkamera|instant ?kamera|instax|polaroid|objektiv|\\blens\\b|actionkamera|action cam|gopro|insta360|osmo|gimbal|drone|\\bdji\\b|quadcopter', 'not' => 'taske|bag\\b|rem\\b|strap|filter|objektivdæksel|batteri|lader|oplader|kabel|stativ(?!.*gimbal)|hukommelseskort|sd-?kort|propel|reservedel|landing gear|skærmbeskytter|bilkamera|dashcam|webcam|vildtkamera|wildlife|trail ?cam|overvågning|netværkskamera|surveillance|udendørs|indendørs|wi-?fi|pan[/-]?tilt|\\bptz\\b|arlo|eufy|tapo|unifi|doorbell' ],
			'netvaerk'      => [ 'name' => 'Netværk', 'match' => 'router|mesh|wifi ?(6|7|system|forstærker|extender)|wi-?fi ?(6|7|system|forstærker|extender)|access ?point|repeater|range extender|powerline|4g ?router|5g ?router', 'not' => 'rack|switch\\b|kabel|patch|antenne|beslag|firewall licens|licens' ],
		];
	}

	/**
	 * Underkategorier = egne landingssider, fx /lyd/hoeretelefoner/. 'match' testes mod produktnavnet,
	 * 'not' udelukker ud fra navnet. Et produkt kan ligge i flere.
	 */
	public static function subcategories(): array {
		return [
			'lyd' => [
				'hoeretelefoner'      => [ 'name' => 'Høretelefoner', 'match' => 'høretelefon|hovedtelefon|headphone|earbuds?|earphones?|in-?ear|over-?ear|on-?ear|airpods', 'not' => 'forstærker|forst\\b|amplifier|\\bamp\\b|\\bdac\\b|discman|cd-?afspiller|stander|stand\\b' ],
				'traadloese-hoeretelefoner' => [ 'name' => 'Trådløse høretelefoner', 'match' => '^(?=.*(høretelefon|hovedtelefon|headphone|earbuds?|in-?ear|over-?ear|airpods)).*(trådløs|wireless|bluetooth|\\btws\\b|airpods)' ],
				'in-ear'              => [ 'name' => 'In-ear høretelefoner', 'match' => 'in-?ear|earbuds?|true wireless|airpods(?! max)|\\btws\\b' ],
				'over-ear'            => [ 'name' => 'Over-ear høretelefoner', 'match' => 'over-?ear|around-?ear|airpods max|on-?ear' ],
				'noise-cancelling'    => [ 'name' => 'Noise cancelling høretelefoner', 'match' => 'noise ?cancel|\\banc\\b|støjreduc|støjdæmp' ],
				'bluetooth-hoejttalere' => [ 'name' => 'Bluetooth-højttalere', 'match' => '^(?=.*(højttaler|speaker)).*(bluetooth|trådløs|wireless|bærbar|portable|party|fest)' ],
				'soundbars'           => [ 'name' => 'Soundbars', 'match' => 'soundbar' ],
				'hifi-hoejttalere'    => [ 'name' => 'Hifi-højttalere', 'match' => '^(?=.*(højttaler|speaker)).*(stereo|regal|bookshelf|gulv|floor|standhøjttaler|kompakt|aktiv|passiv|par\\b)|hifi' , 'not' => 'bluetooth|party|fest|bærbar|portable' ],
				'subwoofere'          => [ 'name' => 'Subwoofere', 'match' => 'subwoofer' ],
				'pladespillere'       => [ 'name' => 'Pladespillere', 'match' => 'pladespiller|turntable' ],
				'forstaerkere'        => [ 'name' => 'Forstærkere & receivere', 'match' => 'forstærker|amplifier|receiver|\\bdac\\b|streamer' ],
				'radioer'             => [ 'name' => 'Radioer & DAB', 'match' => 'radio|\\bdab\\b' ],
				'mikrofoner'          => [ 'name' => 'Mikrofoner', 'match' => 'mikrofon|microphone' ],
			],
			'tv-projektor' => [
				'tv'                  => [ 'name' => 'TV', 'match' => '\\btv\\b|fladskærm|smart ?tv', 'not' => 'projektor|streamingboks|chromecast|apple tv|fire tv' ],
				'oled-tv'             => [ 'name' => 'OLED TV', 'match' => '^(?=.*\\btv\\b|.*fladskærm).*oled' ],
				'55-tommer-tv'        => [ 'name' => '55" TV', 'match' => '^(?=.*(\\btv\\b|fladskærm)).*\\b55\\s?("|”|tommer|inch|\\b)' ],
				'65-tommer-tv'        => [ 'name' => '65" TV', 'match' => '^(?=.*(\\btv\\b|fladskærm)).*\\b65\\s?("|”|tommer|inch|\\b)' ],
				'projektorer'         => [ 'name' => 'Projektorer', 'match' => 'projektor|projector', 'not' => 'lærred|screen' ],
				'projektorlaerreder'  => [ 'name' => 'Projektorlærreder', 'match' => 'lærred|projection screen' ],
				'streaming'           => [ 'name' => 'Streamingbokse', 'match' => 'streamingboks|chromecast|apple tv|fire tv|google tv streamer|nvidia shield' ],
			],
			'computer' => [
				'baerbare'            => [ 'name' => 'Bærbare computere', 'match' => 'bærbar|laptop|notebook|macbook|chromebook|thinkpad|elitebook|surface (laptop|pro)' ],
				'macbook'             => [ 'name' => 'MacBook', 'match' => 'macbook' ],
				'brugte-computere'    => [ 'name' => 'Brugte computere', 'match' => 'brugt|refurb|renoveret|grade [abc]\\b' ],
				'stationaere'         => [ 'name' => 'Stationære computere', 'match' => 'stationær|desktop|all-?in-?one|mini ?pc|imac|mac mini|tower' ],
				'skaerme'             => [ 'name' => 'Skærme', 'match' => '^\\d{2}([.,]\\d)?\\s?("|”|″|&quot;)\\s|skærm\\b|monitor|computerskærm', 'not' => '\\btv\\b|fladskærm|bærbar|laptop|notebook' ],
				'tastaturer'          => [ 'name' => 'Tastaturer', 'match' => 'tastatur|keyboard' ],
				'mus'                 => [ 'name' => 'Mus', 'match' => '\\bmus\\b|mouse' ],
				'webcams'             => [ 'name' => 'Webcams', 'match' => 'webcam' ],
				'dockingstationer'    => [ 'name' => 'Dockingstationer', 'match' => 'docking' ],
				'ekstern-lagring'     => [ 'name' => 'Ekstern harddisk & NAS', 'match' => 'ekstern|external|portable ssd|\\bnas\\b' ],
			],
			'gaming' => [
				'konsoller'           => [ 'name' => 'Spillekonsoller', 'match' => 'playstation 5|\\bps5\\b(?!.*controller)|xbox series|nintendo switch|switch 2|steam deck|spillekonsol|konsol\\b', 'not' => 'controller|headset|ladestation' ],
				'controllere'         => [ 'name' => 'Controllere', 'match' => 'controller|gamepad|joystick|dualsense' ],
				'gaming-headsets'     => [ 'name' => 'Gaming headsets', 'match' => 'headset' ],
				'gamerstole'          => [ 'name' => 'Gamerstole', 'match' => 'stol|chair' ],
				'racerrat'            => [ 'name' => 'Rat & pedaler', 'match' => 'racerrat|racing ?wheel|\\brat\\b|pedal' ],
				'vr'                  => [ 'name' => 'VR-briller', 'match' => '\\bvr\\b|meta quest|virtual reality' ],
				'grafikkort'          => [ 'name' => 'Grafikkort', 'match' => 'grafikkort|geforce|radeon|rtx|\\bgpu\\b' ],
			],
			'mobil-tablet' => [
				'mobiltelefoner'      => [ 'name' => 'Mobiltelefoner', 'match' => 'iphone|galaxy [saz]\\d|galaxy (fold|flip)|smartphone|mobiltelefon|\\bpixel \\d|oneplus|xiaomi|motorola', 'not' => 'ipad|tab\\b|watch' ],
				'iphone'              => [ 'name' => 'iPhone', 'match' => 'iphone' ],
				'tablets'             => [ 'name' => 'Tablets', 'match' => 'ipad|tablet|galaxy tab' ],
				'e-bogslaesere'       => [ 'name' => 'E-bogslæsere', 'match' => 'e-?bogslæser|kindle|kobo' ],
				'smartwatches'        => [ 'name' => 'Smartwatches', 'match' => 'smartwatch|apple watch|galaxy watch|smartur|\\bwatch\\b' ],
				'powerbanks'          => [ 'name' => 'Powerbanks', 'match' => 'powerbank' ],
			],
			'smart-home' => [
				'robotstoevsugere'    => [ 'name' => 'Robotstøvsugere', 'match' => 'robotstøvsuger|robot ?vacuum|robotmoppe|roborock|roomba|ecovacs|dreame' ],
				'overvaagningskameraer' => [ 'name' => 'Overvågningskameraer', 'match' => 'overvågning|netværkskamera|ip-?kamera|sikkerhedskamera|security camera|kamera', 'not' => 'dørklokke|doorbell' ],
				'videodoerklokker'    => [ 'name' => 'Videodørklokker', 'match' => 'dørklokke|doorbell' ],
				'smart-belysning'     => [ 'name' => 'Smart belysning', 'match' => 'pære|lampe|lys\\b|light|\\bhue\\b|led' ],
				'smarte-hoejttalere'  => [ 'name' => 'Smarte højttalere', 'match' => 'google nest|amazon echo|homepod|smart ?display|alexa' ],
			],
			'foto-drone' => [
				'kameraer'            => [ 'name' => 'Kameraer', 'match' => 'kamera\\b|camera\\b|spejlrefleks|systemkamera|mirrorless|kompaktkamera', 'not' => 'action|gopro|insta360|instax|polaroid|instant|drone' ],
				'objektiver'          => [ 'name' => 'Objektiver', 'match' => 'objektiv|\\blens\\b' ],
				'actionkameraer'      => [ 'name' => 'Actionkameraer', 'match' => 'action|gopro|insta360|osmo action' ],
				'instant-kameraer'    => [ 'name' => 'Instant-kameraer', 'match' => 'instax|polaroid|instant' ],
				'droner'              => [ 'name' => 'Droner', 'match' => 'drone|quadcopter|\\bdji (mini|air|mavic|avata|neo|flip)' ],
				'gimbals'             => [ 'name' => 'Gimbals', 'match' => 'gimbal|osmo mobile|\\brs ?\\d' ],
			],
			'netvaerk' => [
				'routere'             => [ 'name' => 'Routere', 'match' => 'router', 'not' => 'mesh' ],
				'mesh-wifi'           => [ 'name' => 'Mesh-wifi', 'match' => 'mesh|deco|eero|orbi|velop' ],
				'wifi-forstaerkere'   => [ 'name' => 'Wifi-forstærkere', 'match' => 'forstærker|extender|repeater|powerline' ],
				'access-points'       => [ 'name' => 'Access points', 'match' => 'access ?point' ],
				'mobilt-bredbaand'    => [ 'name' => '4G/5G-routere', 'match' => '[45]g' ],
			],
		];
	}

	/** Mærker, der kun laver nichens udstyr: deres produkter uden et kategoriord i navnet lander her. */
	public static function brand_categories(): array {
		return [ 'sonos' => 'lyd', 'bose' => 'lyd', 'jabra' => 'lyd', 'sennheiser' => 'lyd', 'bang & olufsen' => 'lyd', 'b&o' => 'lyd', 'marshall' => 'lyd', 'jbl' => 'lyd', 'kreafunk' => 'lyd', 'pro-ject' => 'lyd', 'dali' => 'lyd', 'audio pro' => 'lyd', 'dji' => 'foto-drone', 'gopro' => 'foto-drone', 'roborock' => 'smart-home', 'ecovacs' => 'smart-home', 'philips hue' => 'smart-home' ];
	}

	/** EAN'er fra købsguiderne (content/best/*.php): de kommer altid med, også under mindsteprisen (Importer::too_cheap()). */
	public static function guide_eans(): ?array {
		static $eans = null;
		if ( null === $eans ) {
			$eans = [];
			foreach ( glob( WP_CONTENT_DIR . '/themes/playform/content/best/*.php' ) ?: [] as $f ) {
				if ( preg_match_all( "~'eans?'\s*=>\s*(?:\[([^\]]*)\]|'(\d{8,14})')~", (string) file_get_contents( $f ), $m, PREG_SET_ORDER ) ) {
					foreach ( $m as $x ) {
						preg_match_all( '~\d{8,14}~', ( $x[1] ?? '' ) . ' ' . ( $x[2] ?? '' ), $d );
						foreach ( $d[0] as $e ) {
							$eans[ ltrim( $e, '0' ) ] = true;
						}
					}
				}
			}
		}
		return $eans;
	}

	/** Varer under denne pris kommer ikke med, medmindre de er på tilbud (ejerens valg 1. dec. 2026: elektronik fra 500 kr). */
	public static function min_price(): float {
		return 500;
	}

	/** Lavere mindstepris, hvor gode produkter ofte koster under 500 kr. Tilbud tæller stadig med. */
	public static function category_min_price(): array {
		return [];
	}

	/** Produkter, der aldrig skal med (navn eller butikkens kategori). */
	public static function exclude(): array {
		return [
			'gavekort|gift ?card|gebyr|fragt\\b|abonnement|forsikring|service ?(pakke|aftale)|garantiforlængelse|carepack|care pack|applecare|reparation|installation',
			'reservedel|spare ?part|replacement part|refill',
			// Forbrugsvarer og kontor
			'toner|blækpatron|blæk\\b|printerpatron|papir\\b|etiket|labelprinter|makulator|stregkode',
			// Erhverv, server og infrastruktur
			'server\\b|rack|\\b19"|\\bups\\b|switch \\d+ port|managed switch|poe switch|patchpanel|firewall|licens|\\bcal\\b|windows server|kvm|infoskærm|digital skiltning|videokonference|konferencesystem|interaktiv skærm|whiteboard',
			// Scene, DJ og lys (Disconetto-typen)
			'dmx|truss|scenelys|movinghead|moving head|røgmaskine|lyskanon|flightcase|road case|mixerpult|pa-?anlæg|line array',
			// Uden for nichen (MaxiPRO, Superprice, Powerbanken sælger meget andet)
			'luffe|handske|sokker|strømper|jakke|bukser|trøje|t-shirt|sko\\b|støvle|kniv\\b|knive\\b|pandelampe|lommelygte|kikkert|multimeter|kop\\b|krus\\b|drikkeflaske|termo|telt|sovepose|rygsæk|cykel|blender|køkkenmaskine|el-?tandbørste|barbermaskine|hårtørrer|(?<!robot)støvsuger(?!.*robot)|varmepanel|radiator|massage|legetøj(?!.*drone)|lego|figur|bog\\b|bøger',
			// Tilbehør, der ikke er selve produktet
			'skærmbeskytter|beskyttelsesglas|panserglas|cover\\b|etui|\\bcase\\b|sleeve|rem\\b|strap|kabel\\b|kabler|adapter\\b|hub\\b|oplader(?!.*powerbank)|lader\\b|batteri(?!.*(powerbank|drone))|hukommelseskort|sd-?kort|usb-?stik|vægbeslag|tv-?beslag|skærmholder|monitorarm|højttalerstand|hifi ?møbel|møbel|multi-?tool|wildlife|trail ?cam|vildtkamera|ørepuder|ear ?pads|tonearm|headshell|pickup\\b|nål til',
		];
	}

	/** Butikskategorier, hvor kun vores egne regler må afgøre placeringen (de siger intet om produktet). */
	public static function meaningless_shop_categories(): array {
		return [ 'brands', 'mærker', 'tilbud', 'udsalg', 'nyheder', 'gaveideer', 'gaver', 'alle produkter', 'black friday', 'black month', 'diverse', 'kampagner', 'restsalg', 'outlet', 'julegaveideer', 'elektronik', 'andet', 'none', 'hovedtelefoner' ]; // MaxiPRO sætter 'Hovedtelefoner' på alt (også fotopapir);
	}

	/** Maskinkategorier, hvor tilbehør i stedet skal til 'accessory_target'. Techtime bruger det ikke. */
	public static function machine_categories(): array {
		return [];
	}

	public static function accessory_pattern(): string {
		return 'reservedel|tilbehør til';
	}

	public static function accessory_target(): string {
		return 'tilbehoer';
	}

	/** Filteregenskaber, som Attributes skal udtrække fra teksten. Techtime: ingen endnu. */
	public static function attributes(): array {
		return [];
	}

	/** Prisintervaller i filtre og mega-menu: nøgle => [ label, min, max ]. */
	public static function price_bands(): array {
		return [
			'0-1000'      => [ 'Under 1.000 kr', 0, 1000 ],
			'1000-2500'   => [ '1.000–2.500 kr', 1000, 2500 ],
			'2500-5000'   => [ '2.500–5.000 kr', 2500, 5000 ],
			'5000-10000'  => [ '5.000–10.000 kr', 5000, 10000 ],
			'10000-'      => [ 'Over 10.000 kr', 10000, PHP_INT_MAX ],
		];
	}

	public static function uncategorized_slug(): string {
		return 'ukategoriseret';
	}
}
