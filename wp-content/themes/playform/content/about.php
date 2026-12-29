<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Fitbase samler træningsudstyr fra danske butikker, så du kan sammenligne pris og specifikationer. Mød personen bag, og se, hvordan siden drives.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Fitbase er et samlet overblik over træningsudstyr til hjemmet. Her kan du sammenligne løbebånd, romaskiner, vægte og meget andet fra flere danske butikker på én side.</p>

<h2>Hvad er Fitbase?</h2>
<p>Fitbase er lavet til dig, der vil træne derhjemme og gerne vil finde det rigtige udstyr uden at skulle gennem ti forskellige webshops. Vi samler varerne fra <a href="/vores-butikker/">de butikker, vi samarbejder med</a>, og sætter dem op, så du kan sammenligne pris, størrelse og funktioner.</p>
<p>Udvalget går fra store træningsmaskiner til kettlebells, bænke, yogamåtter, elastikker og udstyr til restitution. Du kan filtrere på det, der betyder noget hjemme hos dig, fx om et løbebånd kan foldes sammen, eller hvor meget det kan bære. Priser og lagerstatus bliver opdateret hver dag.</p>

<h2>Guider til dit næste køb</h2>
<p>I vores <a href="/koebsguide/">købsguider</a> får du hjælp til at vælge. De forklarer, hvad du skal kigge efter, og giver nogle få konkrete bud til forskellige behov og budgetter. Under Viden finder du artikler om træning, udstyr og indretning af et hjemmegym.</p>

<h2>Hvem står bag?</h2>
{WHO}
<p>Fitbase er stiftet af Frederik Jensen, som er redaktør på siden og ejer af virksomheden Mondae. Tanken er enkel: Det skal være let at komme i gang med at træne hjemme, og det begynder med udstyr, der passer til dig og din bolig.</p>

<h2>Sådan fungerer det</h2>
<p>Når du har fundet det rigtige, klikker du videre og handler direkte hos butikken. Fitbase er gratis at bruge, og vi får provision fra butikken, hvis du køber. Læs mere om, <a href="/saadan-vaelger-vi-produkter/">hvordan vi vælger produkter</a>, og <a href="/saadan-tjener-vi-penge/">hvordan vi tjener penge</a>.</p>

<h2>Kontakt</h2>
<p>Har du et spørgsmål, et forslag eller en rettelse, så skriv til {MAIL}. Vi hører gerne fra dig.</p>
{FACTS}
HTML,
];
