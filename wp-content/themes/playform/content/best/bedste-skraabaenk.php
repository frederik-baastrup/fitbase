<?php
/**
 * Ny købsguide: skråbænk. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-skraabaenk',
	'keyword'  => 'skråbænk',
	'title'    => 'Skråbænk: Vores bud på de 5 bedste',
	'excerpt'  => 'En skråbænk giver dig incline, decline og flad bænk til bænkpres, mavetræning og meget mere. Her er vores bud på de 5 bedste til hjemmet.',
	'more_cat' => 'traeningsbaenk',
	'intro'    => <<<'HTML'
<p>En skråbænk er en træningsbænk, hvor ryglænet kan stilles skråt – opad (incline), nedad (decline) eller fladt. Det gør den til en af de mest brugte redskaber i et hjemmegym: Du kan lave bænkpres i flere vinkler, skulderpres, flyes, sit-ups og rows, og du kan vælge den vinkel, der passer til dagens øvelse. Vil du have en skråbænk, der holder i mange år, er der dog flere ting at tage højde for: bæreevne, antal positioner, benrulle og pladsbehov.</p>
<p>Her har vi samlet vores bud på de 5 bedste skråbænke hos de butikker, vi samarbejder med lige nu. Der er en foldbar model til små hjem, to solide bænke til hjemmebrug, en bænk med transporthjul og en professionel skråbænk, der er bygget til kommercielt brug. Nederst finder du en guide til, hvordan du vælger den rigtige til netop dit behov.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714605003636',
			'price'   => 2195,
			'name'    => 'Peak Fitness Skråbænk FID',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Skråbænk i høj kvalitet med positioner fra decline over flat og incline til military.',
			'why'     => <<<'HTML'
<p>Peak Fitness FID er en skråbænk, der kan stilles i decline, flat, incline og military-position. Den er velegnet til hjemmebrug både sammen med et rack og til træning med frie vægte.</p>
<p>Det er den mest komplette allrounder på listen: Du får alle de vigtige vinkler uden at skulle betale for en professionel bænk. Skal du have én skråbænk til hjemmegymmet, er den en stærk kandidat.</p>
HTML,
			'good'    => [ 'Hjemmegymmet med frie vægte eller rack', 'Dig, der vil have alle de vigtige vinkler' ],
			'less'    => [ 'Dig, der skal bruge en bænk til kommercielt brug' ],
		],
		[
			'ean'     => '5714605005968',
			'price'   => 1495,
			'name'    => 'Peak Fitness NE170 Foldbar Skråbænk',
			'role'    => 'Bedst til lille plads',
			'reviews' => [],
			'verdict' => 'Alsidig, stærk og pladsbesparende foldbar skråbænk til homegym.',
			'why'     => <<<'HTML'
<p>NE170 er beskrevet som et alsidigt, stærkt og pladsbesparende valg til hjemmegymmet. Fordi den er foldbar, kan du gemme den væk, når du ikke bruger den – en stor fordel i lejligheder og hjem uden et fast træningsrum.</p>
<p>Prisen er den laveste blandt skråbænkene i guiden, så den er et oplagt sted at starte, hvis du vil have en skråbænk, der ikke fylder permanent.</p>
HTML,
			'good'    => [ 'Små rum og delt brug af plads', 'Dig, der vil have en skråbænk uden at bruge for meget' ],
			'less'    => [ 'Meget tunge løft og kommerciel brug' ],
		],
		[
			'ean'     => '5714241008521',
			'price'   => 1999,
			'name'    => 'Marbo-Sports Semi-Pro Dobbelt-justerbar Skråbænk/Træningsbænk',
			'role'    => 'Høj bæreevne',
			'reviews' => [],
			'verdict' => 'Dobbelt-justerbar skråbænk med stålramme og belastning op til 300 kg og 10 positioner på ryglænet.',
			'why'     => <<<'HTML'
<p>Marbo-Sports Semi-Pro er en dobbelt-justerbar skråbænk, der er lavet til dig, der vil tage hjemmetræningen op på et højere niveau. Stålrammen har en høj belastningskapacitet på op til 300 kg, og ryglænet har 10 justerbare positioner.</p>
<p>Det er et solidt valg til dig, der løfter tungt og vil have en stabil bænk. Den høje bæreevne giver ro, hvis flere i familien bruger bænken.</p>
HTML,
			'good'    => [ 'Tunge løft og mange vinkler', 'Hjemmegymmet, hvor flere træner' ],
			'less'    => [ 'Dig, der skal gemme bænken væk efter hver træning' ],
		],
		[
			'ean'     => '4005251387401',
			'price'   => 2495,
			'name'    => 'Finnlo Skråbænk Justerbar med Transporthjul',
			'role'    => 'Nem at flytte',
			'reviews' => [],
			'verdict' => 'Justerbar skråbænk fra let decline til 90 graders ryglæn, med transporthjul.',
			'why'     => <<<'HTML'
<p>Finnlo-bænken er justerbar fra let decline til et ryglæn på 90 grader og har transporthjul, så den er let at rulle ind og ud af hjørnet. Sædehøjden er 51 cm, og den er beskrevet som en topkvalitetsbænk til den kræsne private bruger eller til mindre motionsrum.</p>
<p>Hjulene er en lille detalje, der betyder meget, hvis bænken skal flyttes ofte – fx fra garagen til haven eller væk fra gulvet, når der skal gøres rent.</p>
HTML,
			'good'    => [ 'Dig, der flytter bænken ofte', 'Private brugere og mindre motionsrum' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
		[
			'ean'     => '5714237009303',
			'price'   => 3499,
			'name'    => 'Odin PRO Justerbar Skråbænk 1000',
			'role'    => 'Professionel kvalitet',
			'reviews' => [],
			'verdict' => 'Professionel skråbænk til kommercielle fitnesscentre og motionsrum.',
			'why'     => <<<'HTML'
<p>Odin PRO Justerbar Skråbænk er en professionel træningsbænk, der blandt andet er velegnet til kommercielle fitnesscentre og motionsrum. Den kraftige konstruktion i høj kvalitet gør den utroligt stabil, og den er lavet til at kunne holde til hyppig brug.</p>
<p>Den er den dyreste skråbænk i guiden, men også den, der er beregnet til professionelt brug. Det giver mening, hvis du træner meget eller deler bænken med mange.</p>
HTML,
			'good'    => [ 'Meget hyppig brug og tunge løft', 'Dig, der vil have en bænk til mange år' ],
			'less'    => [ 'Dig, der kun træner lidt af og til' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Hvad er en skråbænk?</h2>
<p>En skråbænk er en bænk, hvor ryglænet kan justeres i vinkel. Den kaldes også justerbar bænk eller incline/decline-bænk. I bund og grund er det den samme type bænk, men "skråbænk" bruges ofte om modeller, der kan stilles i decline, hvor hovedet er lavere end hofterne.</p>

<h2>Incline, flad og decline – hvad bruger du dem til?</h2>
<ul>
<li><strong>Incline:</strong> ryglænet peger opad. Bruges til skrå bænkpres, skulderpres og øvelser, der fokuserer på de øvre dele af brystet.</li>
<li><strong>Flad:</strong> den klassiske bænkpres, flyes og pullovers.</li>
<li><strong>Decline:</strong> hovedet lavere end hofterne. Bruges til bænkpres i decline og til maveøvelser som sit-ups, hvor en benrulle holder fødderne.</li>
</ul>
<p>Vil du kun lave almindelig bænkpres og skulderpres, er en almindelig <a href="/koebsguide/bedste-justerbar-traeningsbaenk/">justerbar træningsbænk</a> ofte nok. En skråbænk med decline-funktion giver dig til gengæld flere øvelser.</p>

<h2>Bæreevne og stabilitet</h2>
<p>Se efter bænkens maksimale belastning og husk, at den dækker både din kropsvægt og de vægte, du løfter. En stabil stålramme og en bred base betyder mere end mange justeringsmuligheder. Vil du presse tungt med vægtstang, bør bænken have en høj bæreevne og stå på gummifødder, så den ikke glider.</p>

<h2>Benrulle og sædehøjde</h2>
<p>En benrulle holder fødderne på plads, når du laver sit-ups eller decline-øvelser. Den bør kunne justeres, så den passer til din benlængde. Sædehøjden er vigtig for komforten: Du skal kunne have fødderne fast i gulvet, når du ligger på bænken.</p>

<h2>Foldbar eller fast skråbænk</h2>
<p>Er pladsen trang, kan en foldbar skråbænk gemmes væk bag en dør eller under sengen. En fast skråbænk er normalt mere stabil, men kræver et fast sted. Transporthjul gør det lettere at flytte en tungere bænk.</p>

<h2>Husk at tænke på sikkerheden</h2>
<p>Skal du løfte tungt på bænken, så brug et rack eller en makker til at sikre dig. Tjek, at alle bolte er spændt, og at rammen ikke vipper, før du lægger vægt på bænken. Start med lette vægte, når du prøver en ny vinkel.</p>
HTML,
	'faq'      => [
		[ 'Hvad er en skråbænk?', 'En skråbænk er en træningsbænk med justerbart ryglæn, som kan stilles skråt opad (incline), fladt eller nedad (decline). Den bruges til bl.a. bænkpres, skulderpres og maveøvelser.' ],
		[ 'Hvad er forskellen på en skråbænk og en træningsbænk?', 'Begge har justerbart ryglæn, men en skråbænk kan som regel også stilles i decline og har ofte benrulle. En enkel træningsbænk kan typisk kun stilles flad og i incline.' ],
		[ 'Hvilken skråbænk er bedst til hjemmet?', 'En foldbar eller kompakt model med stabil stålramme er normalt bedst til hjemmet. Vælg en bæreevne med margin til dine fremtidige vægte.' ],
		[ 'Kan man lave sit-ups på en skråbænk?', 'Ja, hvis bænken kan stilles i decline og har en benrulle, der holder fødderne på plads. Tjek, at rullen kan justeres.' ],
		[ 'Hvor meget skal en skråbænk kunne bære?', 'Den skal kunne bære din kropsvægt plus de vægte, du løfter, med en god margin. Til hjemmebrug er 150–300 kg et almindeligt niveau.' ],
		[ 'Er det nødvendigt med decline?', 'Nej, mange klarer sig fint med flad og incline. Decline er en fordel, hvis du vil lave maveøvelser eller bænkpres i decline.' ],
		[ 'Hvordan beskytter jeg gulvet under bænken?', 'Brug en gummimåtte eller et stykke gummi under bænkens fødder. Det beskytter gulvet og forhindrer, at bænken glider.' ],
		[ 'Kan en skråbænk bruges til rack og vægtstang?', 'Ja, hvis bænken er stabil og har høj nok bæreevne. Brug et rack eller sikkerhedsstativ til tunge løft.' ],
		[ 'Skal en skråbænk samles selv?', 'De fleste leveres delvist samlet eller i dele og samles derhjemme med de medfølgende bolte. Afsæt lidt tid, og spænd alle bolte godt.' ],
	],
];
