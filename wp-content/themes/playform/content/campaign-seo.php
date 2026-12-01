<?php
/**
 * SEO-tekst nederst på kampagnesiderne. {cat:slug} og {cat:slug|tekst} bliver til kategorilinks.
 * Lov aldrig mere, end tilbuddene holder: ingen bestemte rabatter eller priser – tilbuddene er butikkernes egne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'black-friday' => <<<'HTML'
<h2>Black Friday på elektronik</h2>
<p>Elektronik er en af de varegrupper, hvor Black Friday mærkes mest. Mange butikker sætter {cat:hoeretelefoner|høretelefoner}, {cat:tv|fjernsyn}, {cat:baerbare|bærbare computere} og {cat:konsoller|spillekonsoller} ned i løbet af november, og den samme model kan ligge til forskellige priser hos forskellige forhandlere. Her har vi samlet de tilbud, som de butikker, vi samarbejder med, selv har oprettet, så du kan sammenligne dem på én side. Når du har fundet det rette, handler du hos butikken.</p>
<h3>Sådan læser du et elektroniktilbud</h3>
<p>Se på modelnummeret og ikke kun navnet. Producenterne laver tit en særudgave til en enkelt kæde eller sælger sidste års model side om side med den nye, og forskellen kan være en anden chip, færre porte eller en kortere softwaresupport. Står varen hos flere butikker med samme EAN-nummer, viser produktsiden prisen hos dem alle, og prisgrafen fortæller, hvordan prisen har bevæget sig.</p>
<h3>Førpris og 14-dagesreglen</h3>
<p>Vi viser kun tilbud, der er højst 14 dage gamle. Har vi selv målt prisen hos butikken i de 30 dage før tilbuddet, viser vi den laveste af dem som førpris. Ellers står butikkens egen førpris, tydeligt mærket som butikkens. Så kan du selv vurdere, om rabatten er reel.</p>
HTML,
];
