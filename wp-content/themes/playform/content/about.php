<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Fitbase samler træningsudstyr fra danske butikker, så du kan sammenligne pris og specifikationer. Mød personen bag, og se, hvordan siden drives.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Et løbebånd kan koste 3.000 kr. eller 30.000 kr., og forskellen er sjældent til at se på et billede. Fitbase er lavet for at gøre den til at få øje på, før du bruger pengene.</p>

<h2>Det kan du bruge Fitbase til</h2>
<p>Her finder du løbebånd, romaskiner, vægte, bænke, yogaudstyr og meget andet fra <a href="/vores-butikker/">de butikker, vi samarbejder med</a>. Du kan filtrere på det, der betyder noget derhjemme, fx om maskinen kan foldes, og hvor meget den kan bære. Finder du noget, du vil have, køber du det hos butikken. Vi har hverken lager eller kasse.</p>
<p>Er du ikke kommet så langt endnu, så start med <a href="/koebsguide/">købsguiderne</a>. De forklarer, hvad tallene betyder i praksis, og peger på nogle få modeller i stedet for hundrede.</p>

<h2>Hvem står bag?</h2>
{WHO}
<p>Fitbase er stiftet af Frederik Jensen, som også er redaktør. Siden ejes af Mondae, Frederiks egen virksomhed, der har arbejdet med websites siden 2018. Fitbase er ikke ejet af en butik eller en producent.</p>

<h2>Hvad vi er, og hvad vi ikke er</h2>
<ul>
<li>Vi er ikke et testlaboratorium. Vi har ikke løbet på maskinerne, og det skriver vi også i guiderne. <a href="/saadan-vaelger-vi-produkter/">Sådan vælger vi produkter</a>.</li>
<li>Vi bruger AI til at skrive guider og produkttekster. Tallene bliver kontrolleret mod butikkens data, og Frederik har ansvaret for det, der står.</li>
<li>Vi lever af provision, når du handler via vores links. Du betaler det samme, som hvis du selv var gået ind hos butikken. <a href="/saadan-tjener-vi-penge/">Sådan tjener vi penge</a>.</li>
</ul>

<h2>Kontakt</h2>
<p>Har du fundet en forkert pris, en fejl i en guide eller et produkt, der mangler? Skriv til {MAIL}. Handler det om en ordre, levering eller retur, er det butikken, der kan hjælpe dig.</p>
{FACTS}
HTML,
];
