<?php
/**
 * Ny købsguide: sjippetov. Produktvalg fra feeddata hos de butikker, vi samarbejder med. Fakta kun fra produktdata. Ingen påstand om egen afprøvning.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-sjippetov',
	'keyword'  => 'sjippetov',
	'title'    => 'Bedste sjippetov: Vores bud på de 5 bedste',
	'excerpt'  => 'Her er vores bud på de 5 bedste sjippetove: speed rope, stålwire, tæller og tungt sjippetov. Plus en guide til længde, håndtag og vægt.',
	'more_cat' => 'sjippetov',
	'intro'    => <<<'HTML'
<p>Et sjippetov er et af de billigste og mest effektive konditionsredskaber, du kan eje. Det fylder næsten ingenting, du kan bruge det alle steder, og det giver hurtigt puls. Men der er stor forskel på et let speed rope til hurtige spring, et stålwire-tov til udendørs brug og et tungt tov til styrke og kondition.</p>
<p>Her er vores bud på de 5 bedste sjippetove hos de butikker, vi samarbejder med lige nu. Vi har valgt modeller til forskellige formål og prisniveauer, fra et helt billigt til et tungt tov. Valgene bygger på produktdata og generel købsrådgivning, og vi har ikke afprøvet dem selv. Nederst finder du en guide til længde, håndtag og vægt.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714237001154',
			'price'   => 49,
			'name'    => 'Odin Stålwire Sjippetov, Sort',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Sjippetov med gummibelagt stålwire og justerbar længde – holdbart, også udendørs.',
			'why'     => <<<'HTML'
<p>Odin Stålwire Sjippetov har en stålwire med gummibelægning, som er lavet for at holde til slid, også når du sjipper udendørs på asfalt og fliser. Længden kan justeres, så tovet passer til din højde.</p>
<p>Det er et alsidigt tov til både kondition og almindelig motion, og prisen er lav. Hvis du vil have ét godt sjippetov, der kan klare det meste, er det et sted at starte.</p>
HTML,
			'good'    => [ 'Dig, der vil sjippe udendørs', 'Dig, der vil have et holdbart tov', 'Dig, der vil have en lav pris' ],
			'less'    => [ 'Dig, der vil have et ultralet speed rope' ],
		],
		[
			'ean'     => '5714237003165',
			'price'   => 15,
			'name'    => 'Odin Speed Rope Sjippetov, Rød',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Let speed rope på 80 gram og 300 cm med justerbar længde.',
			'why'     => <<<'HTML'
<p>Odin Speed Rope er det billigste valg på listen og vejer kun 80 gram. Det er et let tov på 300 cm, hvor længden let kan justeres, så det passer til din højde.</p>
<p>Fordi det er så let, giver det en hurtig rotation og ligger godt i hånden. Det er et oplagt første sjippetov, hvis du vil prøve, om sjipning er noget for dig, uden at bruge mange penge.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve sjipning', 'Børn og teenagere', 'Dig, der vil holde prisen helt nede' ],
			'less'    => [ 'Dig, der vil have et tov til meget hård brug' ],
		],
		[
			'ean'     => '5714241009801',
			'price'   => 129,
			'name'    => 'Speedrope PRO med Aluminiumsgreb, Sort',
			'role'    => 'Bedst til double unders',
			'reviews' => [],
			'verdict' => 'Speedrope med plastbelagt stålwire og aluminiumsgreb, lavet til hurtige spring og double unders.',
			'why'     => <<<'HTML'
<p>Speedrope PRO i sort er lavet til seriøs træning, hvor fart og kontrol er i fokus. Den plastbelagte stålwire skærer rent gennem luften og giver en stabil, hurtig rotation. Aluminiumsgrebene er faste og giver et sikkert greb.</p>
<p>Tovet er beskrevet som velegnet til double unders, intervaller og intensiv konditionstræning, så det passer til dig, der træner crossfit eller vil lære de hurtige spring.</p>
HTML,
			'good'    => [ 'Dig, der vil lære double unders', 'Intervaller og crossfit', 'Dig, der vil have aluminiumsgreb' ],
			'less'    => [ 'Børn og dig, der lige er startet' ],
		],
		[
			'ean'     => '8717842025222',
			'price'   => 129,
			'name'    => 'Tunturi Justerbart Sjippetov med Digital Tæller, 300 cm',
			'role'    => 'Bedst med tæller',
			'reviews' => [],
			'verdict' => 'Sjippetov på 300 cm og 135 g med LCD, der viser spring, tid og estimerede kalorier.',
			'why'     => <<<'HTML'
<p>Tunturi Justerbart Sjippetov har et LCD-display, der viser antal spring, tid og estimerede kalorier. Det gør det nemt at holde styr på, hvor meget du har sprunget, og at sætte mål, du kan slå næste gang.</p>
<p>Tovet er 300 cm langt, kan justeres og vejer kun 135 g. Det passer til dig, der kan lide at følge din fremgang og gerne vil have tallene lige foran dig.</p>
HTML,
			'good'    => [ 'Dig, der vil følge sin fremgang', 'Dig, der træner efter mål', 'Dig, der vil have et let tov' ],
			'less'    => [ 'Dig, der vil have det billigste tov' ],
		],
		[
			'ean'     => '5714237007712',
			'price'   => 180,
			'name'    => 'Odin HeavyRope Sjippetov, 420 g Light',
			'role'    => 'Bedst til hård træning',
			'reviews' => [],
			'verdict' => 'Tungt sjippetov på 420 gram, som giver en hårdere træning end et almindeligt tov.',
			'why'     => <<<'HTML'
<p>Odin HeavyRope Light vejer 420 gram, og det kræver langt flere kræfter at svinge. Tovet findes i flere sværhedsgrader, og denne er den letteste i serien. Vægten giver en hårdere træning for skuldre, arme og kondition.</p>
<p>Det er et godt valg, hvis du allerede kan sjippe og vil udfordre dig selv, eller hvis du vil have et alternativ til de lette speed ropes. Til de hurtige spring er et let tov bedre.</p>
HTML,
			'good'    => [ 'Dig, der vil have hårdere træning', 'Dig, der vil træne skuldre og arme', 'Dig, der allerede kan sjippe' ],
			'less'    => [ 'Begyndere og hurtige spring' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du det rigtige sjippetov</h2>
<p>Alle sjippetove kan bruges til at få pulsen op, men form, vægt og materiale afgør, hvad de er bedst til.</p>
<h3>Speed rope, stålwire eller tungt tov</h3>
<p>Speed ropes er lette og hurtige og passer til kondition og tricks. Stålwire-tove holder til slid og er gode til udendørs brug. Tunge tove på flere hundrede gram giver mere modstand og træner overkroppen, men kræver mere kraft og er sværere at sjippe hurtigt med.</p>
<h3>Længde</h3>
<p>Længden skal passe til din højde. En tommelfingerregel er, at du skal kunne træde på midten af tovet, og at håndtagene skal nå til omkring armhulerne. De fleste tove kan justeres, og mange er på cirka tre meter, så de fleste voksne kan bruge dem efter at have klippet eller rullet overskuddet af.</p>
<h3>Håndtag</h3>
<p>Aluminiumsgreb er faste og lette, mens skumgreb er blødere og komfortable, hvis du sjipper i lang tid. Kuglelejer i håndtagene gør, at tovet drejer lettere og mere jævnt.</p>
<h3>Vægt</h3>
<p>Et let tov, på under 100 gram, er hurtigt og kræver lidt kraft. Jo tungere tovet er, jo mere arbejder skuldre og arme. Begyndere kan med fordel starte med et let tov og senere prøve et tungt.</p>
<h3>Underlag</h3>
<p>Sjip på et underlag med lidt eftergivenhed, som en gulvmåtte, træ eller gummi, hvis du kan. Hård asfalt og beton belaster led og tov mere. Brug sko med god støddæmpning.</p>
<h3>Tæller og ekstra funktioner</h3>
<p>Nogle tove har en indbygget tæller, der viser spring, tid og estimerede kalorier. Det er en rar ekstra, hvis du vil følge din fremgang, men ikke nødvendigt for at få en god træning.</p>
<p>Se alle <a href="/tilbehor/sjippetov/">sjippetove</a>, og læs om <a href="/koebsguide/bedste-traeningselastik/">træningselastik</a>, hvis du vil have mere udstyr til hjemmetræning. Har du en skade eller en sygdom, så tal med din læge, før du starter.</p>
HTML,
	'faq'      => [
		[ 'Hvilket sjippetov er bedst til begyndere?', 'Et let, justerbart sjippetov i enten PVC eller stålwire er et godt udgangspunkt. Vælg et med justerbar længde, så det passer til din højde.' ],
		[ 'Hvor langt skal et sjippetov være?', 'Du skal kunne stå på midten af tovet, så håndtagene når til omkring armhulerne. De fleste tove er cirka 300 cm og kan justeres.' ],
		[ 'Hvad er forskellen på speed rope og et almindeligt sjippetov?', 'Et speed rope er lettere og hurtigere og bruges til kondition og tricks som double unders. Et almindeligt tov kan være tungere og mere robust og passer til almindelig motion.' ],
		[ 'Er et tungt sjippetov bedre?', 'Et tungt tov giver en hårdere træning for skuldre og arme, men det er langsommere. Til hurtige spring og kondition er et let tov bedre.' ],
		[ 'Hvor mange kalorier forbrænder man ved at sjippe?', 'Det afhænger af din vægt, tempo og varighed. Sjipning er en intensiv aktivitet, men tal på en tæller er kun et estimat.' ],
		[ 'Kan jeg sjippe indendørs?', 'Ja, men du skal bruge lidt plads og have loftshøjde nok. Sjip på en gulvmåtte eller et underlag, der ikke er for hårdt, og tag højde for at et tov slår mod gulvet.' ],
		[ 'Hvor ofte kan jeg sjippe?', 'Mange sjipper to til tre gange om ugen i korte intervaller. Start med få minutter og byg gradvist op, og hold pause, hvis noget gør ondt.' ],
		[ 'Hvad er forskellen på stålwire og PVC?', 'Stålwire er holdbart og hurtigt og passer til udendørs brug. PVC er blødere og mere skånsomt og kan være lettere for begyndere.' ],
		[ 'Hvordan lærer jeg at sjippe hurtigt?', 'Start med et let tov, og øv dig i en rolig rytme med små spring. Når du er stabil, kan du øge tempoet og prøve tricks som double unders.' ],
	],
];
