<?php
/**
 * Ny købsguide: bedste motionscykel. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-motionscykel',
	'keyword'  => 'motionscykel',
	'title'    => 'Bedste motionscykel: Vores bud på de 5 bedste',
	'excerpt'  => 'Motionscykel til hjemmet: Her er vores bud på de 5 bedste, fra den foldbare begyndercykel til den app-klare model – og en guide til svinghjul, modstand og komfort.',
	'more_cat' => 'motionscykler',
	'intro'    => <<<'HTML'
<p>En motionscykel er en af de nemmeste måder at få pulsen op hjemme. Du sidder ned, belastningen på leddene er lille, og du kan træne, mens du ser fjernsyn eller lytter til en podcast. Derfor er den et godt valg både for dig, der er ny i træning, og for dig, der vil supplere løb eller styrke med noget skånsomt.</p>
<p>Udvalget er dog stort, og forskellen på en enkel cykel og en med apps og mange programmer kan være flere tusinde kroner. Her er vores bud på de 5 bedste motionscykler hos de butikker, vi samarbejder med lige nu: en foldbar og billig, en prisvenlig med magnetisk modstand, en solid allround-cykel, en med anderledes oprejst stilling og en teknisk model med Bluetooth og mange programmer. Nederst får du en gennemgang af, hvad du skal kigge efter, og svar på de spørgsmål, de fleste stiller.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714237003745',
			'price'   => 3999,
			'name'    => 'Odin B600 Motionscykel',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Stabil motionscykel med 9 kg svinghjul, der giver en jævn og behagelig træning.',
			'why'     => <<<'HTML'
<p>Odin B600 er en stabil motionscykel, udstyret med et 9 kg svinghjul. Et tungt svinghjul giver en mere jævn bevægelse, hvor pedalerne ikke føles hakkende, og det er netop det, der gør forskellen mellem en cykel, du gider køre på, og en, der kun står i vejen.</p>
<p>Prisen ligger i midten af feltet, og du får en maskine, der er tænkt til regelmæssig brug i hjemmet. Derfor er den vores førstevalg til de fleste.</p>
HTML,
			'good'    => [ 'Regelmæssig hjemmetræning', 'Dig, der vil have en jævn og stabil cykel' ],
			'less'    => [ 'Dig, der vil have apps og mange programmer' ],
		],
		[
			'ean'     => '5704796045621',
			'price'   => 1499,
			'name'    => 'ASG Velofit 100 Motionscykel',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => '6 kg svinghjul, 8 magnetiske modstandsniveauer, justerbar sadel, håndpulsmåling og Bluetooth til apps.',
			'why'     => <<<'HTML'
<p>ASG Velofit 100 giver meget for en lav pris. Du får et svinghjul på 6 kg og 8 magnetiske modstandsniveauer, som gør det muligt at variere træningen fra let motion til hårdere intervaller. Sadlen er justerbar, og der er håndpulsmåling.</p>
<p>Cyklen er Bluetooth App Ready og kompatibel med Kinomap og Zwift, så du kan køre virtuelle ruter, hvis du har lyst. Den maksimale brugervægt er 100 kg, så tjek, at det passer til dig.</p>
HTML,
			'good'    => [ 'Begyndere, der vil i gang uden at bruge for meget', 'Dig, der vil prøve virtuelle ruter' ],
			'less'    => [ 'Tungere brugere, da brugervægten er 100 kg' ],
		],
		[
			'ean'     => '5714237003691',
			'price'   => 999,
			'name'    => 'Odin B100 Foldbar Motionscykel',
			'role'    => 'Bedst til lille plads',
			'reviews' => [],
			'verdict' => 'Pladsbesparende foldbar cykel med 8 modstandsniveauer til en lav pris.',
			'why'     => <<<'HTML'
<p>Odin B100 er en pladsbesparende motionscykel, som du kan folde sammen, når træningen er slut. Du får 8 modstandsniveauer, som du let kan indstille, og det er nok til at variere belastningen fra let motion til noget mere krævende.</p>
<p>Den er den billigste i vores udvalg og et godt første skridt, hvis du ikke ved, om du kommer til at bruge en motionscykel. Til meget hård eller daglig træning er en tungere model mere stabil.</p>
HTML,
			'good'    => [ 'Små rum og lejligheder', 'Dig, der vil prøve motionscykel af uden stor udgift' ],
			'less'    => [ 'Hård og daglig træning' ],
		],
		[
			'ean'     => '5714605005838',
			'price'   => 3495,
			'name'    => 'Peak Fitness B2.0 Motionscykel',
			'role'    => 'Bedst til oprejst stilling',
			'reviews' => [],
			'verdict' => 'Stabil cykel med unikt styr, der giver mange grebsmuligheder og lader dig sidde oprejst, og med et 9 kg tungt svinghjul.',
			'why'     => <<<'HTML'
<p>Peak Fitness B2.0 har et unikt styr, der giver mange grebsmuligheder og gør det muligt at sidde oprejst. Det kan være en fordel, hvis du ikke bryder dig om at læne dig langt frem, eller hvis du vil skifte stilling undervejs i en lang træning.</p>
<p>Svinghjulet vejer 9 kg, og cyklen er beskrevet som en stabil motionscykel med tekniske egenskaber i top. Det er et godt valg til dig, der prioriterer komfort og variation i grebet.</p>
HTML,
			'good'    => [ 'Dig, der vil sidde mere oprejst', 'Lange træningspas, hvor du vil skifte greb' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
		[
			'ean'     => '8717842036686',
			'price'   => 5999,
			'name'    => 'Tunturi Signature E40 Motionscykel',
			'role'    => 'Til den teknisk interesserede',
			'reviews' => [],
			'verdict' => '32 modstandsniveauer, 25 programmer, Bluetooth AI-display med Zwift-integration, lav indstigning og vægtbalancerede pedaler.',
			'why'     => <<<'HTML'
<p>Tunturi Signature E40 har 32 modstandsniveauer og 25 programmer, så du kan variere træningen meget. Displayet er et Bluetooth AI-display med Tunturi Routes og Zwift-integration, som lader dig køre virtuelle ruter og følge programmer.</p>
<p>Den lave indstigning og de vægtbalancerede pedaler gør cyklen velegnet til alle træningsniveauer, også hvis det er svært at løfte benet højt. Det er den dyreste cykel i udvalget, men også den med flest muligheder.</p>
HTML,
			'good'    => [ 'Dig, der vil have mange programmer og apps', 'Brugere, der har brug for lav indstigning' ],
			'less'    => [ 'Dig, der blot vil have en enkel cykel til let motion' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Svinghjul og modstand</h2>
<p>Svinghjulets vægt er den vigtigste faktor for, hvor jævnt cyklen kører. Et tungere svinghjul giver en mere flydende bevægelse, men fylder også mere. Modstanden kan være magnetisk eller mekanisk. Magnetisk modstand er næsten lydløs, mens mekanisk modstand med friktion kan slide mere. De fleste moderne hjemmecykler bruger magneter og niveauer, du indstiller manuelt eller elektronisk. Flere niveauer giver finere justering.</p>

<h2>Komfort: sadel, styr og stilling</h2>
<p>Du kommer til at sidde på cyklen i lang tid, så sadlen og styret skal kunne justeres, så de passer til din højde. En for lav sadel belaster knæene, og en for høj kan give ondt i ryggen. Vil du sidde mere oprejst, kan du se vores guide til <a href="/koebsguide/siddecykel/">siddecykel</a>, der har ryglæn og mere støtte. Ældre brugere kan også finde inspiration i vores guide til <a href="/koebsguide/motionscykel-til-aeldre/">motionscykel til ældre</a>.</p>

<h2>Display, puls og apps</h2>
<p>Et simpelt display viser tid, afstand og kalorier, mens et mere avanceret kan tilsluttes apps som Zwift og Kinomap via Bluetooth. Har du brug for at følge pulsen, så se efter håndpulsmåling eller muligheden for at bruge et pulsbælte. Kan du lide at køre med film eller virtuelle ruter, er Bluetooth en god investering. Læs mere i vores guide til <a href="/koebsguide/motionscykel-med-bluetooth/">motionscykel med Bluetooth</a>.</p>

<h2>Foldbar eller fast</h2>
<p>Foldbare motionscykler fylder lidt, når de ikke er i brug, og er gode i små boliger. De er sjældent så stabile som faste modeller, så vælg fast, hvis du vil træne hårdt og ofte. Vil du se flere modeller, så se vores guide til <a href="/koebsguide/sammenklappelig-motionscykel/">sammenklappelig motionscykel</a>.</p>

<h2>Brugervægt og stabilitet</h2>
<p>Tjek den maksimale brugervægt, og vælg en cykel med god margin. En stabil ramme og brede fødder gør, at cyklen ikke vipper under hård træning. Flyttehjul gør det nemt at trille cyklen rundt, og justerbare fødder sikrer, at den står plant.</p>

<h2>Spinning eller motionscykel?</h2>
<p>En spinningcykel har ofte en mere fremadlænet stilling og fast hjul, mens en motionscykel er mere afslappet. Overvejer du den hårde variant, kan du læse vores guide til <a href="/koebsguide/spinningcykel/">spinningcykel</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste motionscykel til hjemmet?', 'Den bedste motionscykel til hjemmet er en stabil model med et tungt svinghjul og justerbar sadel. Vælg efter plads, budget og hvor meget du vil bruge den.' ],
		[ 'Hvor tungt skal et svinghjul være?', 'Et svinghjul på 6–9 kg giver en jævn bevægelse, der fungerer godt for de fleste. Jo tungere svinghjul, jo mere flydende føles pedaltrækket.' ],
		[ 'Er magnetisk modstand bedre end mekanisk?', 'Ja, magnetisk modstand er mere støjsvag og kræver mindre vedligehold, fordi der ikke er friktion mod svinghjulet.' ],
		[ 'Kan jeg se tv, mens jeg cykler på motionscykel?', 'Ja, motionscyklen er en af de nemmeste maskiner at bruge sammen med fjernsyn, film eller en podcast, fordi bevægelsen er rolig. Har cyklen en tabletholder, kan du have skærmen lige foran dig.' ],
		[ 'Hvordan indstiller jeg sadlen på en motionscykel?', 'Stil sadlen i en højde, hvor dit ben er næsten strakt, når pedalen står længst nede, men uden at du skal vippe i hoften. Juster derefter styret, så du sidder behageligt.' ],
		[ 'Er en foldbar motionscykel et godt valg?', 'Ja, en foldbar motionscykel er god til små rum og let motion. Til hård træning er en fast model mere stabil.' ],
		[ 'Kan jeg bruge Zwift på en motionscykel?', 'Ja, hvis cyklen har Bluetooth og er kompatibel med appen. Tjek produktbeskrivelsen for, hvilke apps der understøttes.' ],
		[ 'Hvad er forskellen på motionscykel og spinningcykel?', 'En spinningcykel har en mere sportslig stilling og fast hjul, mens en motionscykel er mere afslappet og ofte har en bredere sadel.' ],
		[ 'Hvilke apps kan jeg bruge sammen med en motionscykel?', 'Er cyklen Bluetooth-klar, kan du ofte bruge apps som Kinomap og Zwift. Tjek altid produktbeskrivelsen for, hvilke apps den understøtter.' ],
		[ 'Hvor meget plads skal en motionscykel bruge?', 'De fleste faste cykler fylder omkring en kvadratmeter og lidt fri plads omkring. Foldbare modeller fylder langt mindre, når de er foldet sammen.' ],
	],
];
