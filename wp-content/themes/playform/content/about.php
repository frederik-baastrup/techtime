<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Techtime sammenligner elektronik fra de butikker, vi samarbejder med: lyd, TV, computere, gaming og smart home. Læs om holdningen bag og hvem der driver siden.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Ny teknologi er fuld af forkortelser, og de fleste af dem behøver du ikke kende. Techtime oversætter de vigtigste og viser, hvad udstyret koster lige nu.</p>

<h2>Hvad laver Techtime?</h2>
<p>Vi samler høretelefoner, TV, computere, gamingudstyr, kameraer og smart home fra <a href="/vores-butikker/">en række danske butikker</a>. Forhandler flere af dem den samme model, viser vi priserne ved siden af hinanden. Du klikker videre til den butik, du foretrækker, og handler der.</p>
<p><a href="/koebsguide/">Købsguiderne</a> er skrevet efter behov og budget frem for efter nyeste model. Derfor finder du guides som høretelefoner under et bestemt beløb og ikke en ny artikel, hver gang en producent skifter et tal i navnet.</p>

<h2>Redaktøren</h2>
{WHO}
<p>Techtime redigeres af Frederik Jensen, der til daglig arbejder med webdesign i sin egen virksomhed, Mondae. Det er også Mondae, der ejer og udgiver Techtime.</p>

<h2>Spilleregler</h2>
<ul>
<li><strong>Ingen påståede test.</strong> Vi måler ikke lyd eller batteritid. Guiderne er en vurdering af specifikationer, pris og andres anmeldelser. <a href="/saadan-vaelger-vi-produkter/">Se fremgangsmåden</a>.</li>
<li><strong>AI er et værktøj, ikke en undskyldning.</strong> Vi bruger den til at skrive, men en fejl er stadig vores fejl.</li>
<li><strong>Reklame skal kunne ses.</strong> Links til butikkerne er reklamelinks, og betalte artikler er mærket "Annonce".</li>
<li><strong>Du betaler ikke for os.</strong> Vores indtægt er provision fra butikkerne. <a href="/saadan-tjener-vi-penge/">Sådan hænger økonomien sammen</a>.</li>
</ul>

<h2>Fejl, forslag og spørgsmål</h2>
<p>Skriv til {MAIL}. Vi kan rette det, der står på Techtime, men har ikke adgang til din ordre. Garanti, levering og fortrydelse går gennem butikken.</p>
{FACTS}
HTML,
];
