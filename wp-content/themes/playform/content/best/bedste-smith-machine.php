<?php
/**
 * Ny købsguide: bedste smith machine. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-smith-machine',
	'keyword'  => 'smith machine',
	'title'    => 'Bedste smith machine: Vores bud på de 5 bedste',
	'excerpt'  => 'Smith machine til hjemmegymmet: Her er vores bud på de 5 bedste, fra det enkle stativ til den komplette multistation – og en guide til bæreevne, kabler og pladsbehov.',
	'more_cat' => 'styrke-baenke',
	'intro'    => <<<'HTML'
<p>En smith machine er stangen, der glider på skinner, og som gør knæbøjninger og bænkpres meget mere overskuelige at træne alene. Stangen følger en fast bane, og de indbyggede sikkerhedsstop kan gribe, hvis kræfterne slipper op midt i et sæt. Derfor er den populær i hjemmegymmet, hvor der sjældent står en makker klar.</p>
<p>Men en smith machine er også en stor investering, og prisforskellen er enorm. Nogle modeller er rene stativer med stang og sikkerhedsanlæg, andre er komplette multistationer med kabeltræk, chin-up og plads til vægtskiver. Her er vores bud på de 5 bedste smith machines hos de butikker, vi samarbejder med lige nu – udvalgt, så der er et bud til både det lille budget, hjemmegymmet med alt og den, der vil have et solidt stykke udstyr til hård brug. Nederst finder du svar på de spørgsmål, de fleste stiller, før de bestiller.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8029975992983',
			'price'   => 6499,
			'name'    => 'Toorx WLX-70 Smith-stativ',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Smith-stativ med integreret sikkerhedsanlæg, chin-up-stang og en maksimal belastning på 300 kg – meget udstyr for pengene.',
			'why'     => <<<'HTML'
<p>Toorx WLX-70 samler det, de fleste faktisk bruger en smith machine til: en stang på skinner med integreret sikkerhedsanlæg, så du kan træne knæbøjninger og bænkpres uden at skulle forlade dig på en makker. Dertil kommer en chin-up-stang til ryg, arme og core, så du også kan lave pull-ups uden at købe ekstra udstyr.</p>
<p>Den maksimale belastning på 300 kg giver en god buffer, også når du begynder at løfte tungt. Det er et stativ, der ikke prøver at være alt muligt, men som gør de vigtige ting godt til en pris, der stadig er til at forholde sig til. Derfor er det vores førstevalg.</p>
HTML,
			'good'    => [ 'Hjemmegym, hvor du træner mest alene', 'Dig, der også vil lave chin-ups' ],
			'less'    => [ 'Dig, der vil have kabeltræk i samme maskine' ],
		],
		[
			'ean'     => '5714241009160',
			'price'   => 4999,
			'name'    => 'Marbo-Sports Semi Pro Smith Squat / Bænkpres Stativ',
			'role'    => 'Bedst til budgettet',
			'reviews' => [],
			'verdict' => 'Det billigste bud i guiden: et semi-pro stativ til squat og bænkpres, der dækker både over- og underkrop.',
			'why'     => <<<'HTML'
<p>Her får du et smith-stativ, der er beskrevet som en vej ind i effektiv hjemmetræning, og som lader dig udføre en bred vifte af øvelser for både øvre og nedre del af kroppen. Det gør det til et fornuftigt udgangspunkt, hvis du vil have smith-princippet uden at betale for en hel multistation.</p>
<p>Det er ikke den mest udstyrsfyldte løsning, og netop derfor er det en god måde at komme i gang på. Skal du bare lave knæbøjninger og bænkpres på en fast bane, er der ingen grund til at betale for kabler og ekstra stationer, du ikke får brug for.</p>
HTML,
			'good'    => [ 'Dig, der vil i gang med et begrænset budget', 'Fokus på squat og bænkpres' ],
			'less'    => [ 'Dig, der vil have en komplet multistation' ],
		],
		[
			'ean'     => '5714237012440',
			'price'   => 9999,
			'name'    => 'Odin Ragnarok Smith Rack Multistation 144 kg',
			'role'    => 'Bedst som multistation',
			'reviews' => [],
			'verdict' => 'Smith rack og multistation i ét, der er beskrevet som velegnet til både begyndere og erfarne.',
			'why'     => <<<'HTML'
<p>Odin Ragnarok er beskrevet som en avanceret træningsstation til både begyndere og erfarne, og den er tænkt som et helt træningscenter derhjemme. Du får smith-funktionen samlet med en multistation, så du kan skifte mellem tunge basisøvelser og mere varierede øvelser uden at flytte rundt på udstyr.</p>
<p>Det er løsningen, hvis du ikke har plads eller lyst til at fylde garagen med flere maskiner. Prisen ligger et stykke over de enkle stativer, men du får til gengæld mere variation i træningen fra ét sted.</p>
HTML,
			'good'    => [ 'Hjemmegym med begrænset plads til flere maskiner', 'Både begyndere og øvede' ],
			'less'    => [ 'Dig, der kun skal bruge en stang på skinner' ],
		],
		[
			'ean'     => '8717842027981',
			'price'   => 12499,
			'name'    => 'Tunturi SM80 Smith Stativ',
			'role'    => 'Mest komplet',
			'reviews' => [],
			'verdict' => 'Leveres med en 7 kg vægtstang og har højt og lavt træk, pressefunktion, chinningstang og opbevaring til skiver.',
			'why'     => <<<'HTML'
<p>Tunturi SM80 er pakket med funktioner. Der følger en vægtstang på 7 kg med, du har både højt og lavt træk samt en pressefunktion, og så sidder der en chinningstang og opbevaring til skiver på stativet. Det betyder, at du får både smith-træning, kabelbevægelser og pull-ups i samme enhed.</p>
<p>At der er plads til at opbevare skiverne på selve maskinen gør også hverdagen lettere, fordi udstyret ikke flyder rundt på gulvet. Det er et solidt valg til dig, der vil træne hele kroppen fra ét punkt.</p>
HTML,
			'good'    => [ 'Alsidig træning af hele kroppen', 'Dig, der vil have kabeltræk og smith samlet' ],
			'less'    => [ 'Dig, der vil spare penge og kun skal bruge stangen' ],
		],
		[
			'ean'     => '5714237009426',
			'price'   => 22499,
			'name'    => 'Odin PRO Smith Rack',
			'role'    => 'Til hård brug',
			'reviews' => [],
			'verdict' => 'Professionelt smith rack i kraftig rammekonstruktion, beskrevet som velegnet til kommercielle fitnesscentre.',
			'why'     => <<<'HTML'
<p>Odin PRO Smith Rack er bygget til at blive brugt meget. Racket er beskrevet som velegnet til kommercielle fitnesscentre og motionsrum på grund af den kraftige rammekonstruktion og stabile opbygning, men det er samtidig et enkelt stativ, der er nemt at bruge.</p>
<p>Hjemme giver det mening, hvis du ved, at du kommer til at træne hårdt og regelmæssigt i mange år, eller hvis flere i familien deler gymmet. Prisen er høj, men du betaler for en robust ramme frem for ekstra funktioner.</p>
HTML,
			'good'    => [ 'Hård og regelmæssig træning', 'Gym, der deles af flere' ],
			'less'    => [ 'Dig, der blot vil prøve smith-træning af' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Hvad er en smith machine, og hvorfor vælge den?</h2>
<p>I en smith machine sidder stangen fast i skinner, så den kun kan bevæge sig op og ned. Det gør bevægelsen mere stabil end med en fri vægtstang, og de fleste modeller har sikkerhedsstop, som du kan dreje stangen ind i, hvis du ikke kan presse mere. Den fri stang kræver mere balance og stabilisering, mens smith machinen lader dig koncentrere dig om selve løftet. Mange bruger den til knæbøjninger, bænkpres, skulderpres og udfald. Vil du have mere frihed i bevægelserne, kan du i stedet se vores guide til <a href="/koebsguide/power-rack/">power rack</a>.</p>

<h2>Bæreevne og stabilitet</h2>
<p>Tjek altid den maksimale belastning, og husk at lægge din egen kropsvægt til, hvis du laver øvelser, hvor du hænger i maskinen. Et tungt stativ i kraftige rør står mere stille under et tungt sæt end et let. Stå gerne på gulvet med plads til, at stativet står plant, så ingen af benene vipper. Bor eller skruer du i gulvet, så følg monteringsvejledningen nøje.</p>

<h2>Kabeltræk og ekstra stationer</h2>
<p>Nogle smith machines er rene stativer, mens andre er multistationer med højt og lavt træk, lat pulldown og benpresse. Mere udstyr giver flere øvelser, men også en større maskine, der fylder mere og koster mere. Spørg dig selv, om du faktisk kommer til at bruge kablerne. Er svaret nej, er et enkelt stativ ofte den bedste investering. Er du nysgerrig på et samlet system, kan du læse mere i vores guide til <a href="/koebsguide/multistation/">multistation</a>.</p>

<h2>Plads, loftshøjde og gulv</h2>
<p>Mål rummet, før du bestiller. Husk at der skal være plads til at løfte, til at lægge skiver på og til at komme rundt om maskinen. Loftshøjden betyder noget, hvis du presser over hovedet eller laver chin-ups. Et kraftigt gummigulv eller en træningsmåtte beskytter gulvet og dæmper lyden. Tjek også, hvor tung pakken er, og hvor den skal ind ad døren.</p>

<h2>Skiver, stang og tilbehør</h2>
<p>Ikke alle modeller leveres med vægtskiver eller stang, så tjek, hvad der følger med. Du skal regne med at købe skiver, en bænk og evt. et stativ til opbevaring. Passer skiverne til stangens diameter, er det nemt at udvide løbende. En justerbar bænk er et oplagt næste skridt, og kan du ikke vente med at udvide samlingen, kan du se vores guide til <a href="/koebsguide/bedste-justerbar-traeningsbaenk/">justerbar træningsbænk</a>.</p>

<h2>Sikkerhed derhjemme</h2>
<p>Sæt sikkerhedsstoppene i den rigtige højde, før du går i gang, og vær sikker på, at stangen kan drejes ind og ud, mens du holder den. Start med lette vægte, så du lærer banen at kende. En smith machine kan give et falsk billede af sikkerhed, hvis du løfter for tungt, så gå ikke på kompromis med teknikken.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste smith machine til hjemmet?', 'Den bedste smith machine til hjemmet er en, der passer til dit rum og dine øvelser. Et enkelt stativ med sikkerhedsanlæg er nok til de fleste, mens en multistation giver kabler og flere stationer, hvis du har plads.' ],
		[ 'Er en smith machine godt for begyndere?', 'Ja, en smith machine er et godt udgangspunkt for begyndere, fordi stangen følger en fast bane og har indbyggede sikkerhedsstop. Du lærer stadig teknikken bedst med let vægt og gerne hjælp fra en træner.' ],
		[ 'Hvad er forskellen på en smith machine og et power rack?', 'En smith machine har en stang på skinner, mens et power rack bruger en fri vægtstang med sikkerhedsarme. Smith machinen er mere stabil, mens racket giver en mere naturlig bevægelse.' ],
		[ 'Kan man få store muskler med en smith machine?', 'Ja, du kan træne hele kroppen og bygge muskler med en smith machine, så længe du udfordrer musklerne med progressiv belastning. Mange kombinerer den med frie vægte for at få en mere varieret træning.' ],
		[ 'Hvor meget plads skal en smith machine bruge?', 'Du skal regne med både maskinens bundareal og fri plads rundt om den til at løfte og lægge skiver på. Mål rummet, og husk loftshøjden, hvis du vil lave chin-ups.' ],
		[ 'Følger der vægtskiver med en smith machine?', 'Det varierer. Nogle modeller leveres med en stang, men de fleste kræver, at du selv køber skiver. Tjek produktbeskrivelsen, før du bestiller.' ],
		[ 'Hvilke øvelser kan jeg lave i en smith machine?', 'Du kan lave knæbøjninger, bænkpres, skulderpres, udfald og rækkeøvelser. Har maskinen kabeltræk eller chin-up-stang, kan du også træne træk og pull-ups.' ],
		[ 'Er en smith machine sikker at træne alene?', 'Den er mere sikker end en fri stang, fordi du kan dreje stangen ind i sikkerhedsstoppene. Sæt stoppene i den rigtige højde, og undgå at løfte tungere, end du kan styre.' ],
		[ 'Skal en smith machine skrues fast i gulvet?', 'Det afhænger af modellen. Følg altid producentens monteringsvejledning, og sørg for, at stativet står stabilt på et plant gulv.' ],
		[ 'Hvad koster en god smith machine?', 'Priserne spænder fra få tusinde kroner for enkle stativer til tocifrede tusinder for komplette multistationer. Vælg ud fra, hvilke funktioner du faktisk bruger.' ],
	],
];
