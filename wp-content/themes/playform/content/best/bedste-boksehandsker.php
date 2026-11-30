<?php
/**
 * Ny købsguide: boksehandsker. Produktvalg fra feeddata hos de butikker, vi samarbejder med. Fakta kun fra produktdata. Ingen påstand om egen afprøvning.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-boksehandsker',
	'keyword'  => 'boksehandsker',
	'title'    => 'Bedste boksehandsker: Vores bud på de 5 bedste',
	'excerpt'  => 'Her er vores bud på de 5 bedste boksehandsker: fra billige til begyndere til modeller med ekstra støddæmpning. Plus en guide til ounces, størrelse og materiale.',
	'more_cat' => 'boksning',
	'intro'    => <<<'HTML'
<p>Gode boksehandsker beskytter dine hænder og håndled, når du slår på pude eller sæk, og de gør træningen mere behagelig. Men valget er stort: forskellige størrelser i ounces, materialer, lukninger og polstring. Det er let at ende med et par handsker, der er for små, for hårde eller ikke egner sig til den træning, du vil lave.</p>
<p>Her er vores bud på de 5 bedste boksehandsker hos de butikker, vi samarbejder med lige nu. Vi har valgt handsker fra forskellige mærker og prisniveauer, fra en billig model til begyndere til en handske med tre lag støddæmpende skum. Valgene bygger på produktdata og generel købsrådgivning, og vi har ikke afprøvet dem selv. Nederst finder du en købsguide til ounces, størrelse og materiale.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '0009283611972',
			'eans'    => [ '0009283611965', '0009283611989', '0009283611996' ],
			'price'   => 349,
			'name'    => 'Everlast Powerlock 2R Boksehandsker',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Boksehandsker med Powerlock-støtte til hånd og håndled, justerbar lukning og åndbar mesh.',
			'why'     => <<<'HTML'
<p>Everlast Powerlock 2R har en Powerlock-støtte, der giver ekstra støtte til hånd og håndled. Lukningen er en justerbar turn-back-and-loop-lukning, så du kan stramme handsken, så den sidder fast, når du slår.</p>
<p>Handskerne er lavet af slidstærkt syntetisk læder og åndbar mesh, så der er luft til hånden. De findes i flere ounces, så du kan vælge efter din vægt og træningsform. Det er et godt valg til dig, der vil have en handske, der kan bruges til det meste.</p>
HTML,
			'good'    => [ 'Dig, der vil have god støtte om håndleddet', 'Dig, der vil have en alsidig handske', 'Pudetræning og sækketræning' ],
			'less'    => [ 'Dig, der vil have den billigste løsning' ],
		],
		[
			'ean'     => '0009283608743',
			'eans'    => [ '0009283608736', '0009283608729', '0009283608712' ],
			'price'   => 149,
			'name'    => 'Everlast Core 2 Boksehandsker',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Lette boksehandsker i slidstærkt syntetisk læder med blød foring og justerbar velcrolukning.',
			'why'     => <<<'HTML'
<p>Everlast Core 2 er den billigste handske på listen. Den er lavet af let og slidstærkt syntetisk læder, har en blød foring i polyester og nylon og en justerbar velcrolukning ved håndleddet. Den findes i størrelserne S/M og L/XL, så du vælger efter din hånd.</p>
<p>Det er et godt valg, hvis du vil prøve boksning, eller hvis du skal bruge en handske til lette sessioner på sæk eller pude. Til meget hård og lang træning kan en dyrere handske give mere støddæmpning.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve boksning', 'Lette pude- og sækketræning', 'Dig, der vil holde prisen nede' ],
			'less'    => [ 'Dig, der træner hårdt og ofte' ],
		],
		[
			'ean'     => '0885652010412',
			'eans'    => [ '0885652010405', '0885652010429', '0885652010436' ],
			'price'   => 290,
			'name'    => 'Reebok Boksehandsker Begynder',
			'role'    => 'Bedst til begyndere',
			'reviews' => [],
			'verdict' => 'Boksehandsker til begyndere fra Reebok, med fokus på komfort, holdbarhed og beskyttelse.',
			'why'     => <<<'HTML'
<p>Reebok Boksehandsker Begynder er lavet til dig, der er ny i boksning, og de lægger vægt på komfort, holdbarhed og beskyttelse. Handskerne sælges i flere størrelser i ounces, så du kan vælge den vægt, der passer til dig.</p>
<p>Som begynder er det en fordel at have et mærke, der er let at kende og købe igen, og som dækker de grundlæggende behov. Handskerne passer til træning på pude og sæk i hverdagen.</p>
HTML,
			'good'    => [ 'Dig, der lige er startet', 'Dig, der vil have et kendt mærke', 'Træning på pude og sæk' ],
			'less'    => [ 'Dig, der skal bruge dem til sparring på højt niveau' ],
		],
		[
			'ean'     => '4005251953101',
			'eans'    => [ '4005251953088' ],
			'price'   => 329,
			'name'    => 'Hammer Fitness X-Shock Boksehandsker',
			'role'    => 'Bedst i PU-læder',
			'reviews' => [],
			'verdict' => 'Boksehandsker i slidstærkt PU-læder fra Hammer Fitness.',
			'why'     => <<<'HTML'
<p>Hammer Fitness X-Shock er lavet af slidstærkt PU-læder, som er et lag polyurethan oven på et læder. Det beskytter materialet og gør handskerne lette at holde rene. Handskerne findes i flere ounces.</p>
<p>Hammer er et mærke, der er kendt for træningsudstyr, og handskerne er et godt valg, hvis du vil have en solid, afvaskelig handske, der kan klare almindelig træning.</p>
HTML,
			'good'    => [ 'Dig, der vil have en afvaskelig handske', 'Almindelig træning', 'Dig, der vil have noget andet end Everlast' ],
			'less'    => [ 'Dig, der vil have mesh og meget luft' ],
		],
		[
			'ean'     => '0009283623715',
			'eans'    => [ '0009283623708', '0009283623722' ],
			'price'   => 449,
			'name'    => 'Everlast Elite 2 Boksehandsker',
			'role'    => 'Bedst støddæmpning',
			'reviews' => [],
			'verdict' => 'Boksehandsker med tre lag skum, ergonomisk greb, fastgjort tommelfinger og EverCool-mesh.',
			'why'     => <<<'HTML'
<p>Everlast Elite 2 har tre lag skum, der giver støddæmpning, så hånden bliver skånet ved hårde slag. Grebet er ergonomisk, og tommelfingeren er fastgjort til handsken, hvilket hjælper med at undgå, at du rammer dig selv.</p>
<p>EverCool-mesh i håndfladen giver ventilation, så hånden ikke bliver for varm. Det er den dyreste handske på listen, men også dem, der passer til dig, der træner ofte og gerne vil have noget ekstra fra din handske.</p>
HTML,
			'good'    => [ 'Dig, der træner ofte', 'Dig, der vil have meget støddæmpning', 'Dig, der vil have god ventilation' ],
			'less'    => [ 'Dig, der leder efter en billig handske' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du de rigtige boksehandsker</h2>
<p>Boksehandsker ligner hinanden, men størrelse, polstring og lukning gør stor forskel for komforten.</p>
<h3>Ounces: hvor tunge skal handskerne være?</h3>
<p>Ounces (oz) viser handskens vægt og polstring. Som tommelfingerregel bruges 8–10 oz til let pudetræning og mindre hænder, 12 oz til almindelig træning og 14–16 oz til sparring eller tungere personer. Jo flere ounces, jo mere beskyttelse til både dig og din makker. Vælg efter vægt, træningsform og hvad din træner anbefaler.</p>
<h3>Størrelse og pasform</h3>
<p>Nogle handsker sælges i ounces, andre i S/M og L/XL. Handsken skal sidde tæt uden at klemme, og du skal kunne lukke hånden i en knytnæve. Tjek, at der er plads til håndbind, hvis du bruger dem.</p>
<h3>Materiale</h3>
<p>Syntetisk læder og PU-læder er lette at holde rene og passer til de fleste. Ægte læder er dyrere og holder ofte længere. Mesh i håndfladen giver ventilation, så hånden ikke bliver for varm.</p>
<h3>Lukning</h3>
<p>Velcro er den mest almindelige og nem at tage på og af. Justerbare lukninger som turn-back-and-loop stramme omkring håndleddet og giver støtte. Snørede handsker er mest til konkurrence og kræver hjælp til at tage dem på.</p>
<h3>Til pude, sæk eller sparring</h3>
<p>Til sæk og pude passer de fleste almindelige handsker. Til sparring skal du bruge handsker med mere polstring og som regel flere ounces, så du beskytter din makker.</p>
<h3>Pleje</h3>
<p>Lad handskerne lufttørre efter brug, og undgå at lade dem ligge i en lukket taske. Tør dem af med en fugtig klud. Det forlænger levetiden og holder lugten væk.</p>
<p>Se alt <a href="/tilbehor/boksning/">boksningsudstyr</a>, og læs vores guide til de <a href="/koebsguide/bedste-boksesaek/">bedste boksesække</a>, hvis du også skal bruge noget at slå på. Har du en skade eller en sygdom, så tal med din læge, før du starter med boksning.</p>
HTML,
	'faq'      => [
		[ 'Hvor mange ounces skal mine boksehandsker være?', 'De fleste vælger 10–12 oz til almindelig træning på pude og sæk og 14–16 oz til sparring. Din vægt og hvad din træner anbefaler, spiller også ind.' ],
		[ 'Hvad betyder oz på boksehandsker?', 'Oz står for ounce og viser handskens vægt og polstring. Flere ounces betyder mere polstring og mere beskyttelse.' ],
		[ 'Hvilke boksehandsker er bedst til begyndere?', 'Vælg handsker i 10–12 oz med god polstring og justerbar velcrolukning. De er lette at tage på og passer til de fleste former for træning.' ],
		[ 'Skal jeg bruge håndbind under boksehandsker?', 'Mange bruger håndbind til at give ekstra støtte og holde handsken ren indvendigt. Tjek, at handskerne har plads til dem.' ],
		[ 'Er boksehandsker i syntetisk læder eller ægte læder bedst?', 'Syntetisk læder er billigere og nemmere at holde rent, mens ægte læder ofte holder længere. Til almindelig træning er syntetisk læder helt fint.' ],
		[ 'Kan jeg bruge de samme handsker til sæk og sparring?', 'Ja, mange gør, men sparring kræver handsker med mere polstring og som regel flere ounces. Mange bruger lette handsker til sæk og tungere til sparring.' ],
		[ 'Hvordan finder jeg den rigtige størrelse?', 'Handsken skal sidde tæt uden at klemme, og du skal kunne lukke hånden. Følg producentens størrelsesguide, hvis der er en.' ],
		[ 'Hvordan fjerner jeg lugt fra boksehandsker?', 'Lad dem lufttørre efter hver træning, og tør dem af indvendig med en fugtig klud. Opbevar dem ikke i en lukket taske.' ],
		[ 'Hvor længe holder boksehandsker?', 'Det afhænger af, hvor ofte du træner, og hvordan du passer dem. Udskift dem, når polstringen er blevet tynd, eller sømmene går op.' ],
	],
];
