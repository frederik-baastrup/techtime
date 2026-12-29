<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Techtime sammenligner elektronik fra de butikker, vi samarbejder med: lyd, TV, computere, gaming og smart home. Læs om holdningen bag og hvem der driver siden.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Techtime er din genvej til elektronik. Vi samler lyd, TV, computere, gaming og smart home fra flere danske butikker og gør det lettere at sammenligne.</p>

<h2>Hvad er Techtime?</h2>
<p>Der kommer hele tiden ny teknologi, og det kan være svært at følge med. På Techtime får du et overblik over, hvad der findes, og hvad det koster lige nu. Du behøver ikke være ekspert for at bruge siden.</p>
<p>Udvalget kommer fra <a href="/vores-butikker/">de butikker, vi samarbejder med</a>, og omfatter blandt andet høretelefoner, højttalere, fjernsyn, bærbare computere, tablets, kameraer og netværksudstyr. Sælger flere butikker den samme model, kan du se priserne samlet. De bliver opdateret hver dag.</p>

<h2>Guides i et sprog, man forstår</h2>
<p>Vores <a href="/koebsguide/">købsguides</a> tager udgangspunkt i, hvad du skal bruge udstyret til, og hvad du vil give for det. Vi forklarer de begreber, der har betydning, og ender med en kort liste over gode bud, så du kan komme videre med dagen.</p>

<h2>Mød redaktøren</h2>
{WHO}
<p>Techtime redigeres af Frederik Jensen, der til daglig arbejder med webdesign og digitale løsninger i sin egen virksomhed, Mondae. Mondae ejer og udgiver siden.</p>

<h2>Fra sammenligning til køb</h2>
<p>Har du fundet det rigtige, klikker du videre og køber direkte i butikken. Techtime koster ikke noget at bruge, fordi vi får provision af de køb, der begynder her. Læs om <a href="/saadan-vaelger-vi-produkter/">vores måde at vælge produkter på</a>, og <a href="/saadan-tjener-vi-penge/">hvordan vi tjener penge</a>.</p>

<h2>Kontakt Techtime</h2>
<p>Spørgsmål, idéer og rettelser er velkomne på {MAIL}.</p>
{FACTS}
HTML,
];
