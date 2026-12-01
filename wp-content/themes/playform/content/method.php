<?php
/**
 * Siden "Sådan vælger vi produkter" (metode for købsguides), skrevet til Techtime.
 * Formuleringen er bevidst en anden end på søstersitesne.
 */

defined( 'ABSPATH' ) || exit;

return [
	'title'   => 'Sådan vælger vi produkter',
	'excerpt' => 'Hvordan vi udvælger høretelefoner, TV, computere og andet elektronik til købsguiderne, hvad der vejer tungest, og hvad vi ikke kan vurdere uden selv at have brugt produktet.',
	'html'    => <<<'HTML'
<p class="lead">Vi har ikke selv lyttet til høretelefonerne eller kørt benchmarks på computerne i vores guides. Valgene bygger på specifikationer, priser og uafhængige anmeldelser, hvor de findes. Her er fremgangsmåden.</p>

<h2>Grundkrav</h2>
<ul>
<li>Produktet sælges af en af <a href="/vores-butikker/">de butikker, vi samarbejder med</a>. Modeller, de ikke fører, kan ikke komme med – guiderne dækker altså ikke hele markedet.</li>
<li>Det var på lager og havde billede, da guiden blev skrevet. Derefter tjekkes pris og lager automatisk hver dag.</li>
<li>Det passer til emnet og budgettet. En guide til høretelefoner under 1.000 kr. viser høretelefoner, der koster under 1.000 kr.</li>
<li>Højst fem modeller pr. guide.</li>
</ul>

<h2>Det vejer tungest</h2>
<p><strong>Specifikationer, der mærkes i brug.</strong> For høretelefoner ser vi på støjreduktion, batteritid og pasform. For TV på paneltype, lysstyrke og opdateringshastighed. For bærbare på processor, skærm, vægt og batteri. Den model, der dækker de vigtigste behov bedst, bliver "bedst samlet".</p>
<p><strong>Pris i forhold til indhold.</strong> Kommer en billigere model tæt på, får den rollen som bud til prisen.</p>
<p><strong>Support og opdateringer.</strong> Elektronik lever af software. Producenter med lang opdateringsstøtte og et godt ry for netop den produkttype trækker op, når alt andet er lige.</p>
<p><strong>Hvem det passer til.</strong> En gaming-bærbar og en let studiecomputer kan begge være gode valg – til hver sin bruger. Derfor står der ved hvert produkt, hvad det er stærkt og mindre stærkt til.</p>

<h2>Anmeldelser</h2>
<p>Har et uafhængigt medie anmeldt præcis samme model, linker vi til det, og det vægter højt. Hvor vi ikke har fundet en anmeldelse, er valget mærket "Vores vurdering".</p>

<h2>Uden betydning for valget</h2>
<p>Provisionen, hvilken butik der sælger produktet, og betaling for en plads. Ingen kan købe sig ind i vores guides. Læs, <a href="/saadan-tjener-vi-penge/">hvordan vi tjener penge</a>.</p>

<h2>Sådan indgår AI</h2>
<p>Vi bruger AI til at gennemgå de mange tusinde produkter fra butikkerne, finde anmeldelser af præcis samme model og skrive guider og produkttekster. AI'en arbejder kun med butikkernes egne oplysninger og anmeldelserne og må ikke opfinde specifikationer; et automatisk faktatjek sikrer, at alle tal findes i butikkens data. Frederik Baastrup er ansvarlig redaktør og retter fejl, så snart vi hører om dem.</p>

<h2>Hvad vi ikke kan bedømme</h2>
<p>Hvordan lyden føles efter tre timer, om hængslet på en bærbar holder i fire år, og hvor godt en robotstøvsuger klarer netop dit gulv – det viser kun brug. Læs gerne andres erfaringer, og tjek altid pris og levering hos butikken, før du køber.</p>

<p>Har du brugt noget af det, vi anbefaler, og har en anden oplevelse, eller savner du en model? Skriv til os, så kigger vi på det.</p>
HTML,
];
