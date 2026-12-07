<?php
/**
 * Ny købsguide: boksesæk. Produktvalg fra feeddata hos de butikker, vi samarbejder med. Fakta kun fra produktdata. Ingen påstand om egen afprøvning.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-boksesaek',
	'keyword'  => 'boksesæk',
	'title'    => 'Bedste boksesæk: Vores bud på de 5 bedste',
	'excerpt'  => 'Her er vores bud på de 5 bedste boksesække til hjemmet: hængende, fritstående og vand/luft. Plus en guide til vægt, højde, fyld og ophæng.',
	'more_cat' => 'boksning',
	'intro'    => <<<'HTML'
<p>En boksesæk er den bedste måde at komme i gang med boksetræning hjemme: du kan slå, sparke og træne kondition, når det passer dig. Men en boksesæk er også et stort køb, og det er let at ende med en, der er for tung, for stor eller for svær at hænge op. Der er hængende sække, fritstående modeller og sække fyldt med vand og luft.</p>
<p>Her er vores bud på de 5 bedste boksesække hos de butikker, vi samarbejder med lige nu. Vi har valgt modeller til forskellige behov og budgetter, fra en sæk uden fyld til en fritstående pude, der ikke kræver ophæng. Valgene bygger på produktdata og generel købsrådgivning, og vi har ikke afprøvet dem selv. Nederst finder du en guide til vægt, højde, fyld og ophæng.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714241010814',
			'price'   => 1099,
			'name'    => 'Boksepude 27 kg, Sort',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Boksepude på 27 kg, 90 cm lang og 33 cm i diameter, til både begyndere og erfarne.',
			'why'     => <<<'HTML'
<p>Denne sorte boksepude vejer 27 kg, er 90 cm lang og har en diameter på 33 cm. Størrelsen og vægten gør den til et solidt valg til både begyndere og erfarne, der vil træne slag og sparketeknik hjemme.</p>
<p>Puden er lavet af slidstærkt materiale, og vægten betyder, at den står imod, når du slår. Det er et fornuftigt midtpunkt mellem en billig sæk og de dyre modeller. Husk, at du skal have et solidt ophæng, der kan bære vægten.</p>
HTML,
			'good'    => [ 'Dig, der vil have en solid sæk', 'Begyndere og øvede', 'Slag og spark' ],
			'less'    => [ 'Dig, der ikke kan montere et ophæng' ],
		],
		[
			'ean'     => '5714241007661',
			'price'   => 399,
			'name'    => 'Marbo Boksepude 150|45 uden fyld',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Boksepude på 150 cm og 45 cm i diameter, leveres uden fyld, så du selv bestemmer vægten.',
			'why'     => <<<'HTML'
<p>Marbo Boksepude Ø150|45 leveres uden fyld, og det er det, der gør prisen lav. Der følger en blå sandsæk med, og du kan fylde den med for eksempel gammelt tøj, klude eller tørt sand.</p>
<p>Den store størrelse på 150 cm giver plads til både slag og spark. Du bestemmer selv vægten, så du kan starte let og øge, efterhånden som du bliver stærkere. Det kræver lidt arbejde at fylde den, men det betaler sig, hvis du vil spare penge.</p>
HTML,
			'good'    => [ 'Dig, der vil holde prisen nede', 'Dig, der selv vil bestemme vægten', 'Dig, der gerne vil have en stor sæk' ],
			'less'    => [ 'Dig, der vil have en færdig sæk uden besvær' ],
		],
		[
			'ean'     => '8720088976982',
			'price'   => 995,
			'name'    => 'Super Pro Boksesæk med Vand og Luft, 100 cm',
			'role'    => 'Bedst til at flytte',
			'reviews' => [],
			'verdict' => 'Boksesæk på 100 cm fyldt med vand og luft, hvor du selv justerer hårdheden – nem at transportere.',
			'why'     => <<<'HTML'
<p>Super Pro Vand/Luft er en boksesæk, der fyldes med vand og luft. Du bestemmer selv hårdheden ved at fylde mere eller mindre luft i, så du kan tilpasse den til dit niveau og din træning.</p>
<p>Den er nem at transportere, fordi du kan tømme den og have den med. Det gør den til et godt valg, hvis du bor til leje, skal flytte den ofte eller ikke har plads til en fast sæk.</p>
HTML,
			'good'    => [ 'Dig, der skal flytte sækken', 'Dig, der vil justere hårdheden', 'Dig, der bor til leje' ],
			'less'    => [ 'Dig, der vil have en klassisk, tung sæk' ],
		],
		[
			'ean'     => '0009283625429',
			'price'   => 1399,
			'name'    => 'Everlast Core Polycanvas Boksepude, 102 cm, 31 kg',
			'role'    => 'Bedst med ophængsstropper',
			'reviews' => [],
			'verdict' => 'Boksepude i polycanvas på 102 cm og 31 kg med stødabsorberende fyld, nylonstropper og D-ringe.',
			'why'     => <<<'HTML'
<p>Everlast Core Polycanvas er en hængende boksepude på 102 cm og 31 kg. Materialet er slidstærkt polycanvas, der er lavet til gentagen brug, og fyldet er stødabsorberende, så det beskytter dine hænder.</p>
<p>Nylonstropper og D-ringe gør, at puden er klar til at hænge op med det samme. Everlast er et velkendt mærke inden for boksning, og modellen passer til dig, der vil have en færdig sæk, som du kan sætte op og begynde at træne på.</p>
HTML,
			'good'    => [ 'Dig, der vil have en færdig sæk', 'Dig, der vil have et kendt mærke', 'Dig, der træner mange gange om ugen' ],
			'less'    => [ 'Dig, der ikke har et solidt loft eller en væg at hænge den på' ],
		],
		[
			'ean'     => '0009283595081',
			'price'   => 1999,
			'name'    => 'Everlast Powercore Fritstående Boksepude',
			'role'    => 'Bedst uden ophæng',
			'reviews' => [],
			'verdict' => 'Fritstående boksepude med højdejustering fra 132 til 165 cm, Powertransfer-ring og afrundet pude.',
			'why'     => <<<'HTML'
<p>Everlast Powercore er en fritstående boksepude, så du ikke behøver at bore i loftet. Højden kan justeres fra 132 til 165 cm, så den passer til både høje og lavere brugere og forskellige slag.</p>
<p>En Powertransfer-ring skal reducere vibrationer, og den afrundede pude giver adgang fra alle sider i 360 grader. Det er den dyreste model på listen, men den er en god løsning, hvis du bor i lejlighed eller ikke kan hænge noget op.</p>
HTML,
			'good'    => [ 'Dig, der ikke kan bore i loft eller væg', 'Dig, der vil justere højden', 'Lejligheden' ],
			'less'    => [ 'Dig, der vil holde prisen nede' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige boksesæk</h2>
<p>Størrelse, vægt og ophæng afgør, hvor godt en boksesæk passer til dig og dit hjem.</p>
<h3>Hængende, fritstående eller vand/luft</h3>
<p>Hængende sække er klassikeren og giver den bedste følelse, men kræver et solidt ophæng i loft eller væg. Fritstående modeller står selv og kan flyttes, men er ofte dyrere og lidt mindre naturlige at slå på. Sække med vand og luft kan tømmes og flyttes, så de passer til lejere og små rum.</p>
<h3>Vægt og højde</h3>
<p>Som tommelfingerregel bør sækken veje cirka halvdelen af din kropsvægt, så den ikke svinger for meget. En sæk på 100–120 cm er god til slag, mens 150–180 cm også giver plads til lave spark. Er du ny, så start med en let sæk, og gå op, når du bliver stærkere.</p>
<h3>Med eller uden fyld</h3>
<p>Sække uden fyld er billigere, men du skal selv fylde dem, for eksempel med gammelt tøj, klude eller tørt sand. Færdige sække sparer dig for arbejdet, men er dyrere og tungere at sende.</p>
<h3>Materiale</h3>
<p>Polycanvas, PU og læder er de mest almindelige. Læder holder længe, men koster mere. Polycanvas og PU er lettere at holde rene og billigere.</p>
<h3>Ophæng og montering</h3>
<p>Boksesække er tunge og giver kraftige stød, så ophænget skal være solidt og fastgjort i en bærende konstruktion. Brug monteringsudstyr, der kan klare vægten, og spørg en fagmand, hvis du er i tvivl. Husk, at du også skal bruge kæder eller stropper, der passer til din sæk.</p>
<h3>Husk handsker</h3>
<p>Boksehandsker beskytter dine hænder. Læs vores guide til de <a href="/koebsguide/bedste-boksehandsker/">bedste boksehandsker</a>, og se alt <a href="/tilbehor/boksning/">boksningsudstyr</a>. Har du en skade eller en sygdom, så tal med din læge, før du starter.</p>
HTML,
	'faq'      => [
		[ 'Hvor tung skal en boksesæk være?', 'Som tommelfingerregel bør den veje cirka halvdelen af din kropsvægt. Er du begynder, kan en lettere sæk være fin, og du kan gå op senere.' ],
		[ 'Hvilken boksesæk er bedst til hjemmet?', 'En hængende sæk giver den bedste følelse, hvis du kan hænge den op. Har du ikke mulighed for det, er en fritstående sæk eller en sæk med vand og luft et godt alternativ.' ],
		[ 'Kan man have en boksesæk i en lejlighed?', 'Ja, hvis du vælger en fritstående model eller en sæk med vand og luft, der ikke kræver at du borer i loftet. Husk at tage hensyn til støj og naboer.' ],
		[ 'Hvordan hænger jeg en boksesæk op?', 'Fastgør den i en bærende konstruktion med monteringsudstyr, der kan klare vægten. Brug kæder eller stropper, og spørg en fagmand, hvis du er i tvivl om loftet eller væggen.' ],
		[ 'Hvad skal jeg fylde i en boksesæk uden fyld?', 'Mange bruger gammelt tøj, klude eller tørt sand. Bland materialerne, så vægten fordeles jævnt, og undgå, at sækken bliver for hård.' ],
		[ 'Skal jeg bruge boksehandsker til en boksesæk?', 'Ja, boksehandsker og gerne håndbind beskytter hænder og håndled. Slå ikke på sækken med bare hænder.' ],
		[ 'Hvor stor skal en boksesæk være?', '100–120 cm er fint til slag, mens 150–180 cm giver plads til både slag og lave spark. Vælg efter den plads, du har i rummet.' ],
		[ 'Er en fritstående boksesæk god?', 'Ja, den er nem at placere og kræver ikke ophæng. Den kan være dyrere, og følelsen af slagene er lidt anderledes end på en hængende sæk.' ],
		[ 'Hvor længe holder en boksesæk?', 'Det afhænger af materialet og hvor meget du træner. Læder og solid polycanvas holder typisk længst, og du kan forlænge levetiden ved at hænge den tørt.' ],
	],
];
