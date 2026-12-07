<?php
/**
 * Ny købsguide: bedste løbebånd. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-loebebaand',
	'keyword'  => 'løbebånd',
	'title'    => 'Bedste løbebånd: Vores bud på de 5 bedste',
	'excerpt'  => 'Løbebånd til hjemmet: Her er vores bud på de 5 bedste, fra kompakte foldbare modeller til kraftige maskiner – og en guide til motor, løbeflade, hastighed og dæmpning.',
	'more_cat' => 'lobebaand',
	'intro'    => <<<'HTML'
<p>Et løbebånd er den mest brugte kardiomaskine i hjemmet, fordi den kræver så lidt af dig: Du stiller dig op, trykker på start og er i gang, uanset om det regner, er mørkt, eller børnene sover. Men mellem de helt enkle foldbare modeller og de kraftige maskiner med store skærme er forskellen stor – både i pris, i størrelse og i, hvad du kan bruge dem til.</p>
<p>Her er vores bud på de 5 bedste løbebånd hos de butikker, vi samarbejder med lige nu. Vi har valgt et bredt udsnit: en solid allround-maskine, en prisvenlig model, en pladsbesparende løsning, en walking pad, der også kan løbe, og en kraftig maskine til dig, der løber meget. Nederst i guiden gennemgår vi, hvordan du vælger motor, løbeflade og dæmpning, og vi svarer på de spørgsmål, de fleste stiller, før de køber.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714237003615',
			'price'   => 9999,
			'name'    => 'Odin T800 Løbebånd',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Solidt løbebånd med mange funktioner og tilslutning af tablet eller telefon, der passer til regelmæssig løbetræning hjemme.',
			'why'     => <<<'HTML'
<p>Odin T800 er designet til dig, der vil have et solidt løbebånd med mange funktioner. Du kan tilslutte tablet eller telefon, så du kan løbe med en serie, et program eller en app foran dig, og det gør det nemmere at holde motivationen oppe, når du løber de mange kilometer indendørs.</p>
<p>Det er en maskine i den øvre mellemklasse, der giver mere stabilitet og flere muligheder end de billigste modeller, uden at du behøver at betale for en kommerciel maskine. Derfor er den vores førstevalg til hjemmebrug.</p>
HTML,
			'good'    => [ 'Dig, der løber flere gange om ugen', 'Løb med tablet eller telefon foran dig' ],
			'less'    => [ 'Dig, der blot vil gå en tur eller har meget lidt plads' ],
		],
		[
			'ean'     => '5704796046215',
			'price'   => 7999,
			'name'    => 'ASG Smart Runner Løbebånd',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Billigt, foldbart løbebånd med hastighed op til 16 km/t, fire programmer og Bluetooth til apps.',
			'why'     => <<<'HTML'
<p>ASG Smart Runner viser, at du ikke behøver bruge mange penge for at komme i gang. Hastigheden går op til 16 km/t, så du kan både gå og løbe i et behageligt tempo, og de fire træningsprogrammer giver lidt variation, når du ikke selv vil bestemme intensiteten.</p>
<p>Foldet er løbebåndet kun 15 cm højt, så det kan stå ud af vejen mellem løbeturene. Bluetooth gør det kompatibelt med apps som FITT Home, Kinomap og Zwift, hvis du vil have virtuelle ruter på skærmen.</p>
HTML,
			'good'    => [ 'Begyndere med et begrænset budget', 'Dig, der vil have apps og virtuelle ruter' ],
			'less'    => [ 'Dig, der løber lange, hårde ture hver dag' ],
		],
		[
			'ean'     => '0885652035491',
			'price'   => 4499,
			'name'    => 'Reebok i-Run 4.5 Løbebånd',
			'role'    => 'Bedst til lille plads',
			'reviews' => [],
			'verdict' => 'Leveres færdigsamlet, foldes helt fladt og kan rulles ind under senge og sofaer på transporthjul.',
			'why'     => <<<'HTML'
<p>Reebok i-Run 4.5 er skabt til hjemmet, hvor god træning og praktisk opbevaring skal kunne fungere side om side. Løbebåndet leveres færdigsamlet, så du slipper for at bruge en aften på at skrue, og det foldes helt fladt.</p>
<p>Med transporthjulene kan du køre det ind under mange senge og sofaer, når træningen er slut. Det gør det til et oplagt valg i lejligheden eller i et rum, der også skal bruges til andet.</p>
HTML,
			'good'    => [ 'Lejligheder og små rum', 'Dig, der ikke gider samle udstyr' ],
			'less'    => [ 'Dig, der vil have en meget kraftig maskine til hård løbetræning' ],
		],
		[
			'ean'     => '4044163024400',
			'price'   => 2999,
			'name'    => 'Top Sport Walk Run Pro 2-i-1 Walking Pad og Løbebånd',
			'role'    => 'Bedst til gang og let løb',
			'reviews' => [],
			'verdict' => 'Walking pad og løbebånd i ét, med pladsbesparende design, Bluetooth og Kinomap.',
			'why'     => <<<'HTML'
<p>Top Sport Walk Run Pro er både walking pad og løbebånd, så du kan gå roligt ved skrivebordet eller skrue tempoet op og løbe. Det pladsbesparende design gør det nemt at opbevare, og Bluetooth og Kinomap giver adgang til interaktiv træning.</p>
<p>Det er en praktisk maskine, hvis hverdagens gåture er vigtigere for dig end de lange løbeintervaller. Vil du primært løbe hårdt og ofte, er en kraftigere model bedre.</p>
HTML,
			'good'    => [ 'Gang i hverdagen og lette løbeture', 'Små rum, hvor maskinen skal kunne gemmes' ],
			'less'    => [ 'Dig, der vil træne tunge intervaller' ],
		],
		[
			'ean'     => '0043619536485',
			'price'   => 25999,
			'name'    => 'NordicTrack C 1750 Løbebånd',
			'role'    => 'Til den ambitiøse',
			'reviews' => [],
			'verdict' => 'Kraftigt løbebånd med 4,25 HK motor, 16" HD-touchskærm, RunFlex-støddæmpning og iFIT.',
			'why'     => <<<'HTML'
<p>NordicTrack C 1750 er til dig, der vil have en maskine med ekstra power. Motoren er på 4,25 HK, og den store 16" HD-touchskærm og iFIT giver adgang til varierede træningsprogrammer. RunFlex-støddæmpningen er med til at gøre løbeturen mere skånsom for leddene.</p>
<p>Det er den dyreste maskine i vores udvalg, men også den, der er bygget til varieret hjemmetræning og intervaltræning. Overvej den, hvis du løber mange gange om ugen og vil have mere end blot et bånd og et display.</p>
HTML,
			'good'    => [ 'Ambitiøse løbere og intervaltræning', 'Dig, der vil have store skærme og programmer' ],
			'less'    => [ 'Små rum og et stramt budget' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Motoreffekt og hastighed</h2>
<p>Motoren afgør, hvor roligt og stabilt båndet kører. Til gang og let jogging er en mindre motor nok, men løber du hurtigere eller tungt, skal du have mere kraft. Kontinuerlig effekt er vigtigere end topeffekten: Den siger noget om, hvad motoren kan holde til over tid. Se også på den maksimale hastighed. 12–16 km/t er rigeligt til de fleste motionister, mens løbere, der træner hurtigt, kan have brug for mere.</p>

<h2>Løbefladens størrelse</h2>
<p>En bred og lang løbeflade giver mere plads til skridtet. Er du høj, har du et langt skridt eller løber hurtigt, skal fladen være lang nok til, at du ikke føler dig presset bagud. Er du kun til gang, kan en mindre flade sagtens gøre det. Prøv at forestille dig, hvor mange skridt du lægger på båndet, og hvor tæt du kommer på kanten.</p>

<h2>Dæmpning og leddene</h2>
<p>Dæmpningen gør løbebånd blødere end asfalt. Gode modeller har en dæmpning, som er afstemt til både tunge og lette løbere. Er du ny i løb eller kommer tilbage efter en pause, er dæmpning noget, du bør prioritere. Løber du på et hårdt gulv, hjælper en måtte under maskinen med at dæmpe lyd og vibrationer.</p>

<h2>Stigning og programmer</h2>
<p>Stigning gør træningen hårdere uden at øge hastigheden og efterligner bakker. Nogle modeller har manuel stigning, andre elektrisk. Programmerne kan give variation, og Bluetooth og apps som Kinomap giver virtuelle ruter. Læs mere om modeller med stigning i vores guide til <a href="/koebsguide/loebebaand-med-stigning/">løbebånd med stigning</a>.</p>

<h2>Foldbart eller fast</h2>
<p>Foldbare løbebånd er nemme at gemme, men er sjældent så kraftige som faste maskiner. Bor du småt, kan et foldbart løbebånd eller en walking pad være det eneste, der giver mening. Se vores guides til <a href="/koebsguide/foldbart-loebebaand/">foldbare løbebånd</a> og <a href="/koebsguide/lille-loebebaand/">små løbebånd</a>, hvis pladsen er afgørende.</p>

<h2>Vægt, stabilitet og brugervægt</h2>
<p>Tjek altid den maksimale brugervægt og maskinens egen vægt. En tungere maskine står mere stabilt, men er sværere at flytte. Husk, at løbebåndet skal gennem dørene og op ad trappen, så mål efter, før du bestiller. Samling kan tage tid, så vælg gerne en model, der leveres færdigsamlet, hvis du ikke har lyst til at skrue.</p>
HTML,
	'faq'      => [
		[ 'Hvad er det bedste løbebånd til hjemmet?', 'Det bedste løbebånd til hjemmet er et, der passer til din plads, dit budget og den måde, du løber på. Til regelmæssig løbetræning er en stabil maskine med kraftig motor bedst, mens en foldbar model passer til småt boende.' ],
		[ 'Hvor meget skal et godt løbebånd koste?', 'Du kan få et brugbart løbebånd til få tusinde kroner, mens kraftige maskiner til regelmæssig løbetræning koster markant mere. Betal for den motor og løbeflade, du faktisk har brug for.' ],
		[ 'Hvilken motor skal et løbebånd have?', 'Til gang er en mindre motor nok, men til løb bør du vælge en kraftigere motor med høj kontinuerlig effekt. Jo mere og hurtigere du løber, jo mere kraft skal maskinen have.' ],
		[ 'Hvor lang skal løbefladen være?', 'Løbefladen skal være lang nok til, at du kan løbe uden at føle dig presset bagud. Høje og hurtige løbere har brug for en længere flade end dem, der blot går.' ],
		[ 'Er foldbare løbebånd gode nok?', 'Ja, foldbare løbebånd er gode til gang og let løb, og de fylder meget lidt, når de er foldet. Til intensiv løbetræning er en fast maskine ofte mere stabil.' ],
		[ 'Er et løbebånd godt for leddene?', 'Et løbebånd med god dæmpning er mere skånsomt end asfalt, fordi båndet giver lidt efter. Dæmpningens kvalitet varierer, så se efter en model med dæmpning, hvis du løber meget.' ],
		[ 'Kan jeg bruge et løbebånd i lejligheden?', 'Ja, men vælg en model med god lydisolering og en måtte under, så naboerne ikke generes. En foldbar model gør det nemt at gemme maskinen af vejen.' ],
		[ 'Hvad er en walking pad?', 'En walking pad er et smalt, kompakt løbebånd, der typisk er beregnet til gang. Nogle modeller kan også løbe, hvis de er bygget til det.' ],
		[ 'Hvor meget strøm bruger et løbebånd?', 'Forbruget afhænger af motorens størrelse og din hastighed. Tjek maskinens effekt i produktbeskrivelsen, hvis strømforbruget er vigtigt for dig.' ],
		[ 'Skal jeg vælge løbebånd med stigning?', 'Ja, hvis du vil have mere variation og en hårdere træning uden at øge hastigheden. Stigning efterligner bakker og giver mere modstand.' ],
	],
];
