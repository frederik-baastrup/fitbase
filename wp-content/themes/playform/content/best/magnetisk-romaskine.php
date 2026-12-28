<?php
/**
 * Overført fra det gamle fitbase.dk (/magnetisk-romaskine/) og omskrevet.
 * Fakta om produkterne kommer kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'magnetisk-romaskine',
	'title'    => 'Magnetisk romaskine: Vores bud på de 5 bedste',
	'excerpt'  => 'En magnetisk romaskine er stille, kompakt og nem at justere. Her er vores bud på de 5 bedste fra de butikker, vi samarbejder med – og hvad du skal kigge efter.',
	'more_cat' => 'romaskine-magnetisk',
	'intro'    => <<<'HTML'
<p>En magnetisk romaskine er det sikre valg til hjemmet: den er stille, den kræver ingen vedligeholdelse, og du skruer op og ned for modstanden med et tryk. Modstanden kommer fra magneter, der bremser et svinghjul, så den er den samme, uanset hvor hurtigt du trækker – derfor føles den lidt anderledes end en vand- eller luftromaskine, men den er til gengæld nem at styre præcist.</p>
<p>Herunder er vores bud på de 5 bedste magnetiske romaskiner hos de butikker, vi samarbejder med, lige nu. Nederst finder du en købsguide til modstand, plads, skærm og pris.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8029975805641',
			'price'   => 4999,
			'name'    => 'Toorx RWX-200',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Magnetmodstand kombineret med luft, 12 niveauer, skinne i aluminium og et stel, der kan foldes sammen – et godt allround-valg i mellemklassen.',
			'why'     => <<<'HTML'
<p>Toorx RWX-200 blander magnetmodstand med luftmodstand. Magneten giver dig 12 faste niveauer at vælge imellem, mens luften gør, at trækket bliver tungere, jo kraftigere du tager fat. Resultatet er en rooplevelse, der ligger tættere på en rigtig båd end en ren magnetmaskine, uden at du mister muligheden for at styre belastningen præcist.</p>
<p>Skinnen er i aluminium, og sædet kører på kuglelejer, hvilket er med til at give en jævn bevægelse frem og tilbage. Konsollen er en LCD-skærm, der kan bruges sammen med pulsmåling, og når du er færdig, kan maskinen foldes sammen, så den fylder mindre i stuen eller på værelset. Tjek skinnens længde og den maksimale brugervægt på produktsiden, hvis du er høj eller tung.</p>
HTML,
			'good'    => [ 'Dig, der vil have et træk, der minder om at ro på vandet', 'Dig, der vil kunne folde maskinen sammen efter brug' ],
			'less'    => [ 'Dig, der vil have den mest lydsvage løsning – luftmodstand giver et sus, som ren magnet ikke gør' ],
		],
		[
			'ean'     => '5714237003820',
			'slug'    => 'odin-r600-romaskine',
			'name'    => 'Odin R600',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Kompakt magnetisk romaskine med et 7 kg svinghjul til under 3.000 kr – et fornuftigt sted at starte.',
			'why'     => <<<'HTML'
<p>Odin R600 er lavet til dig, der vil træne effektivt hjemme uden at have en stor maskine stående. Den har et magnetisk bremsesystem med et svinghjul på 7 kg, som giver en god modstand og et flydende træk.</p>
<p>Til prisen er det en enkel romaskine, der gør det, den skal: giver dig helkropstræning og kondition på lidt plads. Vil du have app, stor skærm eller mange programmer, skal du et trin op i pris.</p>
HTML,
			'good'    => [ 'Begyndere og dig, der træner et par gange om ugen', 'Dig, der vil holde prisen nede', 'Små rum' ],
			'less'    => [ 'Dig, der træner hårdt og ofte og vil have mere modstand og stabilitet', 'Dig, der vil træne med app' ],
		],
		[
			'ean'     => '7051943005945',
			'slug'    => 'abilica-winrower-2-0-romaskine',
			'name'    => 'Abilica WinRower 2.0',
			'role'    => 'Bedst til lejlighed',
			'reviews' => [],
			'verdict' => 'Støjsvag romaskine med magnetisk modstand – til dig, der træner tidligt, sent eller med naboer tæt på.',
			'why'     => <<<'HTML'
<p>Abilica WinRower 2.0 er en støjsvag romaskine med god magnetisk modstand. Netop støjen er den største fordel ved magnetisk modstand: der er ingen vifte, der suser, og intet vand, der skvulper – kun lyden af sædet, der kører frem og tilbage.</p>
<p>Butikkens beskrivelse er kort, så tjek mål, maksimal brugervægt og skinnelængde på produktsiden, før du køber. Bor du i lejlighed, så læg også en gummimåtte under, så bump og vibrationer ikke går videre i gulvet.</p>
HTML,
			'good'    => [ 'Dig, der bor i lejlighed eller træner, mens andre sover', 'Dig, der vil have en enkel maskine uden vedligeholdelse' ],
			'less'    => [ 'Dig, der vil have alle specifikationer på plads på forhånd – beskrivelsen er sparsom' ],
		],
		[
			'ean'     => '5704796045645',
			'price'   => 3999,
			'name'    => 'ASG Flowrow 200',
			'role'    => 'Kompakt med 16 niveauer',
			'reviews' => [],
			'verdict' => 'Kompakt magnetisk romaskine på kun 18,5 kg med 16 modstandsniveauer og et svinghjul på 2,2 kg.',
			'why'     => <<<'HTML'
<p>ASG Flowrow 200 er til dig, der vil have mange modstandsniveauer i en let og kompakt maskine. Den vejer kun 18,5 kg, så den er nem at flytte rundt på og at finde plads til i en mindre bolig.</p>
<p>Med 16 magnetiske modstandsniveauer kan du finjustere træningen, fra en rolig opvarmning til hårde intervaller. Svinghjulet på 2,2 kg giver et kontrolleret træk, og som på andre magnetiske maskiner er modstanden stille, så du kan ro, mens andre sover eller ser tv.</p>
<p>Den maksimale brugervægt er 100 kg. Vejer du mere, bør du kigge på en af de kraftigere modeller i guiden.</p>
HTML,
			'good'    => [ 'Mindre boliger', 'Dig, der vil finjustere modstanden' ],
			'less'    => [ 'Brugere over 100 kg' ],
		],
		[
			'ean'     => '4044163024608',
			'price'   => 3999,
			'name'    => 'Top Sport RW 1000',
			'role'    => 'Bedst til app-træning',
			'reviews' => [],
			'verdict' => 'Magnetisk romaskine med 8 modstandsniveauer, der kan bruges med Kinomap og Fitshow – og trilles væk på transportruller.',
			'why'     => <<<'HTML'
<p>Top Sport RW 1000 er til dig, der bliver motiveret af at se, hvor du er på vej hen. Maskinen virker med apps som Kinomap og Fitshow, så du kan ro virtuelle ruter og følge din fremgang i stedet for at stirre på væggen.</p>
<p>Du har 8 modstandsniveauer at skrue på – nok til både rolige ture og hårdere pas. Den magnetiske modstand er stille og kræver ingen vedligeholdelse.</p>
<p>Designet er pladsbesparende, og transportrullerne gør det nemt at trille maskinen til side efter træningen. Den passer derfor godt ind i et hjem, hvor romaskinen ikke skal stå fremme hele tiden.</p>
HTML,
			'good'    => [ 'Træning med Kinomap og Fitshow', 'Dig, der flytter maskinen efter brug' ],
			'less'    => [ 'Dig, der vil have mange modstandsniveauer' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige magnetiske romaskine</h2>
<p>De fleste magnetiske romaskiner ligner hinanden på billedet, men der er stor forskel på, hvordan de føles efter et halvt år. Her er det, der betyder mest.</p>
<h3>Magnetisk, luft eller vand?</h3>
<p>Magnetisk modstand er den mest stille og den nemmeste at justere præcist. Luft- og vandmodstand stiger, jo hårdere du trækker, og føles derfor mere som en rigtig båd – til gengæld larmer luft mere, og vand kræver lidt vedligeholdelse. Mange nyere modeller kombinerer magnet med luft eller vand. Læs mere i vores guide <a href="/viden/romaskine-vand-luft-eller-magnet/">Romaskine med vand, luft eller magnet – hvilken skal du vælge?</a></p>
<h3>Manuel eller elektronisk modstand</h3>
<p>På de billigste modeller drejer du på et håndtag for at ændre modstanden. På dyrere modeller styres den elektronisk fra skærmen, og det gør det meget nemmere at lave intervaller eller følge et program, hvor modstanden skifter automatisk.</p>
<h3>Svinghjul og stabilitet</h3>
<p>Et tungere svinghjul giver typisk et blødere og mere jævnt træk. Kig også på, hvor solid rammen er, og på den maksimale brugervægt – den siger noget om, hvor kraftigt maskinen er bygget.</p>
<h3>Skinnens længde</h3>
<p>Er du høj, skal skinnen være lang nok til, at du kan strække benene helt ud uden at ramme enden. Det er en af de mest oversete ting og en af de mest irriterende at opdage efter købet.</p>
<h3>Skærm og app</h3>
<p>En enkel skærm med tid, distance, tempo og tag i minuttet er nok for mange. Vil du træne efter programmer eller ro virtuelle ruter, så kig efter Bluetooth og kompatibilitet med apps som Kinomap.</p>
<h3>Hvor meget skal du give?</h3>
<p>Hos de butikker, vi samarbejder med, koster magnetiske romaskiner fra ca. 2.000 kr. op til omkring 13.000 kr. Under 4.000 kr. får du en enkel maskine til let og moderat brug. Mellem 4.000 og 8.000 kr. får du typisk elektronisk modstand, bedre skærm og et mere stabilt stel. Se alle <a href="/traeningsmaskiner/romaskiner-crosstrainere/romaskine/romaskine-magnetisk/">magnetiske romaskiner</a> med aktuelle priser, eller sammenlign med <a href="/traeningsmaskiner/romaskiner-crosstrainere/romaskine/romaskine-vand/">romaskiner med vand</a>.</p>
HTML,
	'faq'      => [
		[ 'Er en magnetisk romaskine god?', 'Ja, især til hjemmet. Den er stille, kræver ingen vedligeholdelse og er nem at justere. Den føles dog ikke helt så naturlig som en vand- eller luftromaskine.' ],
		[ 'Larmer en magnetisk romaskine?', 'Meget lidt. Du hører primært sædet, der kører på skinnen. Det gør den til et godt valg i lejligheder.' ],
		[ 'Kræver en magnetisk romaskine strøm?', 'Det afhænger af modellen. Enkle modeller kører på batterier til skærmen, mens modeller med elektronisk styret modstand eller stor skærm ofte skal sluttes til stikkontakten.' ],
		[ 'Hvor længe skal man ro?', 'Et godt udgangspunkt er 20–30 minutter 2–4 gange om ugen. Start roligt, og fokuser på teknikken, før du skruer op for modstanden.' ],
	],
];
