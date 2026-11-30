<?php
/**
 * Ny købsguide: bedste olympisk vægtstang. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-olympisk-vaegtstang',
	'keyword'  => 'olympisk vægtstang',
	'title'    => 'Bedste olympisk vægtstang: Vores bud på de 5 bedste',
	'excerpt'  => '20 kg eller 15 kg, 220 cm eller kortere, hex bar eller konkurrence? Her er vores bud på de 5 bedste olympiske vægtstænger og en guide til at vælge den rigtige.',
	'more_cat' => 'vaegtstaenger',
	'intro'    => <<<'HTML'
<p>Vægtstangen er hjertet i ethvert hjemmegym. Den bærer dine squats, dødløft, bænkpres og skulderpres, og den skal tåle hver eneste kilo, du lægger på. Derfor betaler det sig at vælge med omtanke. En olympisk stang har 50 mm hylser, hvor skiverne sidder, og den findes i flere længder og vægte.</p>
<p>Her er vores bud på de 5 bedste olympiske vægtstænger hos de butikker, vi samarbejder med lige nu – fra en billig kort stang til pladsbesparende hjemmegym, til klassiske 20 kg-modeller og en hex bar til dødløft. I guiden nederst går vi i dybden med længde, lejer, belastning og de øvrige ting, der adskiller en god stang fra en dårlig.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714237003455',
			'price'   => 1299,
			'name'    => 'Odin Olympic Vægtstang 220 cm, 20 kg',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Klassisk olympisk stang på 220 cm og 20 kg med en maksimal belastning på 450 kg.',
			'why'     => <<<'HTML'
<p>Det er den klassiske olympiske vægtstang: 220 cm lang, 20 kg og med 50 mm hylser. Stangen er et optimalt træningsredskab til hjemmegymmet eller fitnesscentret og har en maksimal belastning på 450 kg. Alle 50 mm olympiske vægtskiver passer til den.</p>
<p>Til squat, dødløft, bænkpres og skulderpres er det præcis den stang, du ville møde i et fitnesscenter. Prisen er fornuftig, når man tænker på, hvad en stang skal klare.</p>
HTML,
			'good'    => [ 'Squat, dødløft og bænkpres derhjemme', 'Dig, der vil have en standardstang med stor kapacitet' ],
			'less'    => [ 'Meget små rum eller lave lofter' ],
		],
		[
			'ean'     => '5714237005145',
			'price'   => 899,
			'name'    => 'Odin Olympic Vægtstang 180 cm, 15 kg',
			'role'    => 'Bedst til lille plads',
			'reviews' => [],
			'verdict' => 'Kort olympisk stang på 180 cm og 15 kg, der fylder mindre end standardstangen.',
			'why'     => <<<'HTML'
<p>Med 180 cm er den kortere end standardstangen på 220 cm, og den vejer 15 kg i stedet for 20. Hylserne har stadig 50 mm, så du bruger de samme olympiske skiver som til de store stænger.</p>
<p>Den er et godt valg, hvis hjemmegymmet ligger i et lille rum, en kælder eller et hjørne, hvor en lang stang ikke kan svinges. Det er også den billigste stang i vores udvalg, så den er et fint sted at starte.</p>
HTML,
			'good'    => [ 'Små rum og lejligheder', 'Dig, der vil starte billigt' ],
			'less'    => [ 'Dig, der skal bruge rack med standardbredde' ],
		],
		[
			'ean'     => '5714237003479',
			'price'   => 1799,
			'name'    => 'Odin PRO Olympic Vægtstang 201 cm, 15 kg',
			'role'    => 'Bedst til lettere løft',
			'reviews' => [],
			'verdict' => 'PRO-udgave på 201 cm og 15 kg, der er kortere og lettere end den klassiske stang.',
			'why'     => <<<'HTML'
<p>Stangen på 201 cm vejer 15 kg og er 5 kg lettere end den klassiske 220 cm-stang. Det gør den brugbar for flere brugere og især for dem, der finder 20 kg-stangen for stor eller tung i hånden.</p>
<p>PRO-udgaven ligger i den dyrere ende, og er dermed et valg for dig, der vil have en stang med lidt mere finish end basismodellen. Den er kortere end standard, så den fylder mindre i hjemmegymmet.</p>
HTML,
			'good'    => [ 'Brugere, der foretrækker en lettere stang', 'Hjemmegym med begrænset plads' ],
			'less'    => [ 'Dig, der vil have en standardstang på 220 cm' ],
		],
		[
			'ean'     => '8029975993768',
			'price'   => 2499,
			'name'    => 'Toorx Olympic Hex Bar 175 cm',
			'role'    => 'Bedst til dødløft',
			'reviews' => [],
			'verdict' => 'Hex bar med to ergonomiske greb og en maksimal belastning på 300 kg.',
			'why'     => <<<'HTML'
<p>Hex baren er en sekskantet stang, du stiller dig inde i. Den har to ergonomiske greb med 25 mm diameter, og den giver en skånsom lodret trækbevægelse. Stangen har 50 mm hylser og tåler op til 300 kg.</p>
<p>Mange oplever dødløft med hex bar som mere naturligt end med lige stang, og den er en rigtig god måde at lære bevægelsen på. Den er dyr, så den kræver, at du virkelig vil bruge den som et supplement til din almindelige stang.</p>
HTML,
			'good'    => [ 'Dødløft og shrugs', 'Dig, der vil have en nem måde at lære bevægelsen på' ],
			'less'    => [ 'Dig, der kun vil have én stang til alt' ],
		],
		[
			'ean'     => '5714237003462',
			'price'   => 2499,
			'name'    => 'Odin Competition Olympic Vægtstang 220 cm, 20 kg',
			'role'    => 'Premium',
			'reviews' => [],
			'verdict' => 'Stang til centerbrug med otte nållejer, der giver spin og balance.',
			'why'     => <<<'HTML'
<p>Competition-stangen er til dig, der vil have en stang i topklassen i vores udvalg. Den er egnet til centerbrug, hvor stangen er under konstant belastning, og har otte nållejer, der giver optimalt spin og balance. Længde og vægt er standard: 220 cm og 20 kg.</p>
<p>Lejerne gør en mærkbar forskel ved hurtige løft, fordi stangen kan rotere frit i hylserne. Den er dyr, men hvis du løfter olympisk eller træner meget, er det en stang, du får glæde af i mange år.</p>
HTML,
			'good'    => [ 'Olympiske løft og hård træning', 'Dig, der vil investere i en stang til mange år' ],
			'less'    => [ 'Dig, der blot vil have en enkel stang til hobbybrug' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>20 kg eller 15 kg?</h2>
<p>En standard olympisk herrestang vejer 20 kg og måler 220 cm. En kortere og lidt lettere stang på cirka 15 kg og omkring 200 cm kaldes ofte en dame- eller teknikstang, men den kan bruges af alle, der foretrækker den. Vælg efter din størrelse, din kropsbygning og din plads. Skal stangen sidde i et rack, så tjek, at længden passer til det.</p>

<h2>Længde og plads</h2>
<p>Mål dit rum op, før du køber. Regn med, at stangen skal have et par ekstra decimeter i hver side til skiver og luft. Er loftet lavt, eller er rummet smalt, så er en kortere stang et godt valg. Se også vores guide til <a href="/koebsguide/power-rack/">power rack</a>, hvor du kan se, hvad en stang bør være i forhold til racket.</p>

<h2>Lejer eller bøsninger</h2>
<p>Hylserne, hvor skiverne sidder, kan dreje på lejer eller bøsninger. Nållejer, som den dyre Competition-stang har, giver en jævn og hurtig rotation og passer til olympiske løft. Bøsninger er enklere og billigere og fungerer fint til styrketræning med squat, dødløft og bænkpres.</p>

<h2>Maksimal belastning</h2>
<p>Stangens maksimale belastning er den vægt, du maksimalt må lægge på. Den ene stang har 450 kg, hex baren 300 kg. Brug aldrig mere, end stangen er lavet til, og husk, at kvaliteten af stålet er afgørende for, om stangen holder til års brug.</p>

<h2>Knurling og greb</h2>
<p>Knurling er den ru overflade, der giver hånden greb. Er den grov, sidder stangen fast, men kan slide på huden; er den fin, er den mere skånsom. Til de fleste i hjemmegymmet er en moderat knurling den bedste kompromisløsning.</p>

<h2>Skiver, låse og opbevaring</h2>
<p>Alle skiver med 50 mm hul passer. Se vores guide til <a href="/koebsguide/bedste-vaegtskiver/">vægtskiver</a> og <a href="/koebsguide/bedste-bumper-plates/">bumper plates</a>. Brug altid låse, og opbevar stangen vandret i et stativ eller på krogene i racket, så den ikke bøjer.</p>
HTML,
	'faq'      => [
		[ 'Hvad vejer en olympisk vægtstang?', 'En standard olympisk vægtstang vejer 20 kg og er 220 cm lang. Kortere modeller kan veje 15 kg.' ],
		[ 'Hvad er den bedste olympiske vægtstang til hjemmegym?', 'En 220 cm-stang på 20 kg med 50 mm hylser er det mest alsidige valg. Har du lidt plads, er en kortere stang på 180–201 cm et godt alternativ.' ],
		[ 'Hvad er forskellen på en olympisk og en almindelig vægtstang?', 'En olympisk stang har 50 mm hylser og passer til olympiske skiver. Almindelige stænger har 30 mm og kan ikke bruge de samme skiver.' ],
		[ 'Hvor meget kan en olympisk vægtstang bære?', 'Det afhænger af modellen. En af vores stænger har en maksimal belastning på 450 kg. Tjek altid den angivne grænse.' ],
		[ 'Skal jeg vælge en stang med nållejer?', 'Nållejer giver bedre rotation og er en fordel til olympiske løft og hård brug. Til almindelig styrketræning er bøsninger tit nok.' ],
		[ 'Hvad er en hex bar, og er den bedre til dødløft?', 'En hex bar er en sekskantet stang, du står inde i. Mange oplever den som mere naturlig til dødløft end en lige stang.' ],
		[ 'Passer alle olympiske skiver til alle olympiske stænger?', 'Ja, hylserne har samme diameter på 50 mm, så skiverne kan bruges på tværs. Tjek, at der er plads på hylsens længde til de skiver, du vil bruge.' ],
		[ 'Hvordan opbevarer jeg en vægtstang?', 'Læg den vandret i et stativ eller på rack-krogene. Undgå at lade den stå skråt op ad en væg i længere tid.' ],
		[ 'Kan en vægtstang ruste?', 'Ja, hvis den står fugtigt. Tør den af og opbevar den tørt.' ],
		[ 'Skal jeg købe stang og skiver samlet?', 'Det kan være en fordel, hvis du vil have et sæt, der passer sammen. Læs vores guide til vægtsæt for at se mulighederne.' ],
	],
];
