<?php
/**
 * Ny købsguide: bedste isbad. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-isbad',
	'keyword'  => 'isbad',
	'title'    => 'Bedste isbad: Vores bud på de 5 bedste',
	'excerpt'  => 'Isbad til haven eller terrassen: Her er vores bud på de 5 bedste, fra det oppustelige og foldbare til isbad med vandkøler – og en guide til størrelse, isolering og vandpleje.',
	'more_cat' => 'restitution',
	'intro'    => <<<'HTML'
<p>Isbad er gået fra nicheinteresse til noget, mange har stående på terrassen eller i garagen. Du fylder et kar med koldt vand, stiger i, og efter et par minutter er du ude igen. For nogle er det en fast del af ugen efter træning, for andre en daglig vane i haven.</p>
<p>Det store spørgsmål er, hvilken type isbad du skal vælge. De enkle oppustelige og foldbare modeller er billige og nemme at stille væk, mens modeller med vandkøler holder temperaturen nede, uden at du skal fylde is på hver gang. Her er vores bud på de 5 bedste isbade hos de butikker, vi samarbejder med lige nu – fra den prisvenlige tønde til løsningen med køler. Nederst i guiden gennemgår vi størrelse, isolering og vandpleje, så du ved, hvad du skal kigge efter.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '04010001',
			'price'   => 679,
			'name'    => 'Optima Sport Isbad Pro Oppusteligt og Foldbart',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Oppusteligt og foldbart isbad med forbedret isolering og mere holdbar konstruktion.',
			'why'     => <<<'HTML'
<p>Optima Sport Isbad Pro er en opgraderet model med forbedret isolering og en mere holdbar konstruktion. Det er et isbad, der kan pustes op, når du skal bruge det, og foldes sammen igen bagefter, så det ikke fylder i garagen hele vinteren.</p>
<p>Isolering er det vigtigste i et isbad, fordi den hjælper vandet med at holde temperaturen længere. Prisen er moderat, og du får en gennemarbejdet model fra et mærke, der også sælger tilbehør som termometer, måtte og neoprenhandsker til isbad. Derfor er det vores førstevalg.</p>
HTML,
			'good'    => [ 'Dig, der vil i gang med isbad uden stor investering', 'Opbevaring, hvor karret skal kunne foldes væk' ],
			'less'    => [ 'Dig, der vil have vandet automatisk kølet' ],
		],
		[
			'ean'     => '5704796039446',
			'price'   => 499,
			'name'    => 'Active Sports Gear Isbad 250–260 Liter',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Isbad på 250–260 liter med tre isolerende lag og termolåg – pumpe, reparationskit og taske følger med.',
			'why'     => <<<'HTML'
<p>Active Sports Gear Isbad har en kapacitet på 250–260 liter og en isolerende trelagskonstruktion, som er med til at holde temperaturen i vandet. Termolåget hjælper også, når karret står udendørs mellem dyppene.</p>
<p>Det, der gør det til et godt køb, er pakken: Pumpe, reparationskit og taske følger med, så du kan gå i gang med det samme og stadig have noget at tage fat i, hvis der skulle opstå et lille hul. Prisen er blandt de laveste i guiden.</p>
HTML,
			'good'    => [ 'Dig, der vil have det hele i én pakke', 'Begyndere med et lille budget' ],
			'less'    => [ 'Høje personer, der vil have mere plads' ],
		],
		[
			'ean'     => '8717842036877',
			'price'   => 499,
			'name'    => 'Tunturi IB30 Isbad 330 Liter',
			'role'    => 'Bedst til plads i karret',
			'reviews' => [],
			'verdict' => 'Ca. 330 liter, fem isolerende lag til udendørs brug, og sammenklappeligt med en vægt på 3,7 kg uden vand.',
			'why'     => <<<'HTML'
<p>Tunturi IB30 har en kapacitet på omkring 330 liter, og det giver mere plads, end de mindre modeller gør. Fem isolerende lag gør det velegnet til udendørs brug, hvor vandet skal holde sig koldt, selv om luften omkring det ikke er det.</p>
<p>Karret kan klappes sammen og vejer kun 3,7 kg uden vand, så det er nemt at tage med eller stille væk. Det er et godt valg, hvis du er høj eller vil have lidt ekstra plads til at sidde i.</p>
HTML,
			'good'    => [ 'Højere personer og dem, der vil have mere plads', 'Udendørs brug i kolde perioder' ],
			'less'    => [ 'Dig, der vil have en køler med' ],
		],
		[
			'ean'     => '04010002',
			'price'   => 1750,
			'name'    => 'Optima Sport Isbad Ultra Oppusteligt og Foldbart',
			'role'    => 'Til den seriøse',
			'reviews' => [],
			'verdict' => 'Optima Sports mest rummelige og robuste isbad, der kan pustes op og foldes sammen.',
			'why'     => <<<'HTML'
<p>Isbad Ultra er Optima Sports mest rummelige og robuste isbad til dato. Det er tænkt til dig, der bruger isbad ofte og vil have et kar med lidt ekstra plads og en mere solid konstruktion end de enkleste modeller.</p>
<p>Ligesom Pro-modellen kan det pustes op og foldes, men det er et større og mere robust kar. Prisen er højere, men du får et isbad, der er bygget til regelmæssig brug.</p>
HTML,
			'good'    => [ 'Regelmæssig brug hele året', 'Dig, der vil have mere plads og robusthed' ],
			'less'    => [ 'Dig, der blot vil prøve isbad af' ],
		],
		[
			'ean'     => '04020006',
			'price'   => 3899,
			'name'    => 'Optima Sport Vandkøler til Isbad 300 Liter',
			'role'    => 'Bedst med køling',
			'reviews' => [],
			'verdict' => 'Isbad med medfølgende vandkøler på 600 W og 300 liters kapacitet, hvor temperaturen kan justeres mellem 0 og 40 °C.',
			'why'     => <<<'HTML'
<p>Her får du isbad og vandkøler i én løsning. Den kraftige 600 W køler har en kapacitet på 300 liter og holder en konstant lav temperatur, og du kan justere temperaturen præcist mellem 0 og 40 °C. Der er også et filtersystem, som hjælper med at holde vandet rent.</p>
<p>Det er den dyreste løsning i guiden, men til gengæld slipper du for at købe is hver gang. Vælg den, hvis du vil have et fast isbad, der altid er klar.</p>
HTML,
			'good'    => [ 'Daglig brug og et fast opsat isbad', 'Dig, der vil styre temperaturen præcist' ],
			'less'    => [ 'Dig, der vil have noget, der nemt kan pakkes sammen' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Oppusteligt, foldbart eller fast isbad</h2>
<p>Oppustelige og foldbare isbade er de nemmeste at komme i gang med. De kan pakkes sammen og stilles væk, når sæsonen er slut, og de koster typisk mindre end faste løsninger. Faste kar er mere stabile og kan have et filtersystem, men fylder mere. Vælger du et fast kar med køler, skal du have plads til både kar og køler og en stikkontakt i nærheden.</p>

<h2>Størrelse og kapacitet</h2>
<p>Kapaciteten afgør, hvor meget plads du har, og hvor meget vand du skal bruge. Er du høj eller vil sidde godt, skal du vælge et større kar. Små kar fylder mindre og er hurtigere at fylde, men kan blive trangt. Mål dig selv og karret, før du køber, og husk at tjekke, hvor høj kanten er, så du nemt kan stige ind og ud.</p>

<h2>Isolering og temperatur</h2>
<p>Jo bedre isoleret karret er, desto længere holder vandet temperaturen. Modeller med flere isolerende lag og termolåg klarer sig bedst udendørs. Et termometer hjælper dig med at holde styr på temperaturen, og et låg skærmer for snavs, blade og sol. Vil du holde vandet koldt uden hele tiden at hælde is i, er en vandkøler et godt tilvalg.</p>

<h2>Vandpleje og rengøring</h2>
<p>Vandet skal skiftes eller renses regelmæssigt. Brug en rensesvamp til karret, og overvej klorfri tabletter eller filtersystem, hvis du genbruger vandet. Tør karret af efter brug, og lad det tørre helt, før du folder det sammen, så der ikke opstår lugt eller skimmel.</p>

<h2>Tilbehør, der gør det mere behageligt</h2>
<p>Neoprenhandsker og -sko kan gøre dyppet mere behageligt, en måtte under karret holder det rent, og en isterningebakke gør det nemt at holde vandet koldt. Efter dyppet er det rart at have et håndklæde og en varm kåbe liggende. Vil du kombinere isbadet med noget til musklerne efterfølgende, kan du kigge på vores guide til <a href="/koebsguide/massagepistol/">massagepistol</a>.</p>

<h2>Sikkerhed</h2>
<p>Hav gerne en anden i nærheden, når du prøver isbad første gang, og bliv ikke i vandet længere, end det føles rimeligt for dig. Er du i tvivl om, om isbad passer til dig, så spørg din læge.</p>
HTML,
	'faq'      => [
		[ 'Hvad er det bedste isbad til hjemmet?', 'Det bedste isbad til hjemmet er et, der er godt isoleret og passer til din højde. Et oppusteligt og foldbart kar er nemmest at komme i gang med, mens en model med køler er bedst til daglig brug.' ],
		[ 'Hvor stort skal et isbad være?', 'Et isbad på 250–330 liter er rummeligt nok til de fleste. Er du høj, skal du vælge et større kar, så du kan sidde behageligt.' ],
		[ 'Kan et oppusteligt isbad holde vandet koldt?', 'Ja, hvis det er godt isoleret og har et låg, holder det temperaturen i en rum tid. Flere isolerende lag giver bedre resultat.' ],
		[ 'Skal et isbad have vandkøler?', 'Nej, men en vandkøler gør det nemmere at holde en konstant lav temperatur. Uden køler kan du bruge is til at holde vandet koldt.' ],
		[ 'Hvor meget is skal jeg bruge i et isbad?', 'Det afhænger af vandtemperaturen og karrets størrelse. Brug et termometer, og tilsæt is, til du når den temperatur, du ønsker.' ],
		[ 'Hvor længe holder vandet i et isbad?', 'Vandet bør skiftes eller renses regelmæssigt. Bruger du filter eller rensemiddel, kan det holde længere end uden.' ],
		[ 'Kan et isbad stå udenfor om vinteren?', 'Ja, mange modeller er beregnet til udendørs brug. Tøm dem, hvis der er risiko for frost i vandet, og fold dem sammen bagefter.' ],
		[ 'Hvordan rengør jeg et isbad?', 'Tør karret af med en rensesvamp og rent vand efter brug, og lad det tørre helt, før du pakker det sammen. Klorfri tabletter kan holde vandet rent, hvis du genbruger det.' ],
		[ 'Hvad skal jeg have på i et isbad?', 'Mange bruger badetøj, og nogle tager neoprenhandsker og sko på for at gøre dyppet mere behageligt. Hav et håndklæde klar.' ],
		[ 'Er et isbad dyrt at drive?', 'Et enkelt isbad kræver kun vand og evt. is. En vandkøler bruger strøm, så tjek effekten, hvis det er vigtigt for dig.' ],
	],
];
