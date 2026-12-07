<?php
/**
 * Ny købsguide: multistation (multigym). Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'multistation',
	'keyword'  => 'multistation',
	'title'    => 'Multistation: Vores bud på de 5 bedste',
	'excerpt'  => 'En multistation samler styrketræning af hele kroppen i én maskine. Her er vores bud på de 5 bedste multistationer til hjemmet – og hvad du skal vælge ud fra.',
	'more_cat' => 'multigym',
	'intro'    => <<<'HTML'
<p>Én maskine, mange øvelser. Det er løftet fra en multistation: bryst, ryg, skuldre, arme og ofte også ben trænes på samme stativ, med vægtstak i stedet for løse skiver. Du skal ikke bygge vægte op og tage dem af, og du behøver ikke en træningsmakker til at spotte – du skifter bare pin og træner.</p>
<p>Derfor er multistationen et oplagt valg til dig, der vil have et komplet hjemmegym uden at skulle sætte dig ind i frie vægte. Her er vores bud på de 5 bedste multistationer hos de butikker, vi samarbejder med lige nu: fra den prisvenlige og kompakte model til en kraftig maskine med indbygget smith rack. Nederst finder du en købsguide til vægtstak, øvelser og plads.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714237018596',
			'price'   => 7299,
			'name'    => 'Odin Asgard Home Gym 100 kg',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Komplet multigym med 100 kg vægtstak, integreret fly-funktion og 3 justerbare armvinkler.',
			'why'     => <<<'HTML'
<p>Odin Asgard giver dig adgang til effektiv styrketræning af hele kroppen fra ét redskab. Vægtstakken på 100 kg rækker langt for de fleste hjemmetrænende, og den integrerede fly-funktion gør, at du kan træne brystet i en bevægelse, der ellers kræver en separat maskine.</p>
<p>De tre justerbare armvinkler gør, at du kan variere øvelserne, og maskinen dækker alt fra bryst og ryg og videre ud i resten af kroppen. Det er en multistation, der fungerer både som første hjemmegym og som en mere seriøs maskine at vokse ind i.</p>
HTML,
			'good'    => [ 'Dig, der vil træne hele kroppen i ét stativ', 'Dig, der vil have fly og varierede armvinkler', 'Hjemmegym med fokus på sikkerhed og enkel betjening' ],
			'less'    => [ 'Dig med meget lidt gulvplads' ],
		],
		[
			'ean'     => '5714237012280',
			'price'   => 3299,
			'name'    => 'Odin Valhalla Home Gym 67 kg',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Alsidig og kompakt multistation, der giver komplet styrketræning hjemme til en lav pris.',
			'why'     => <<<'HTML'
<p>Odin Valhalla Home Gym i 67 kg-udgaven er en kompakt og alsidig multistation, der giver dig mulighed for en komplet styrketræning derhjemme uden at gå på kompromis med kvaliteten. Den er velegnet til både begyndere og mere erfarne, der ønsker en enkel løsning.</p>
<p>Prisen er lav i forhold til, hvad du får, og vægtstakken på 67 kg er nok til at starte med – og til at holde ved, hvis du ikke skal løfte meget tungt. Vil du senere op i vægt, findes der også en 100 kg-version.</p>
HTML,
			'good'    => [ 'Dig, der vil have en billig og kompakt multistation', 'Begyndere og let til middel styrketræning', 'Dig, der vil have en komplet løsning uden frie vægte' ],
			'less'    => [ 'Dig, der allerede løfter tungt eller har store mål' ],
		],
		[
			'ean'     => '7051947229705',
			'price'   => 3749,
			'name'    => 'Abilica Multi 970',
			'role'    => 'Bedst til begyndere',
			'reviews' => [],
			'verdict' => 'Kompakt multigym med 68 kg vægtmagasin og effektiv helkropstræning på minimal plads.',
			'why'     => <<<'HTML'
<p>Abilica Multi 970 er et kompakt multigym til dig, der ikke har meget plads, men som vil have effektiv helkropstræning hjemme. Vægtmagasinet på 68 kg er rigeligt til at komme i gang og til at bygge styrke op over de første måneder.</p>
<p>Det er en enkel maskine til begyndere, og den er nem at forstå: Du vælger vægt, sætter dig, og træner. Er du ny i styrketræning, er det en god og tryg måde at lære øvelserne at kende.</p>
HTML,
			'good'    => [ 'Nybegyndere i styrketræning', 'Små rum og lejligheder', 'Dig, der vil have tryg og enkel betjening' ],
			'less'    => [ 'Dig, der vil have høj belastning eller mange avancerede øvelser' ],
		],
		[
			'ean'     => '5701000194922',
			'price'   => 6998,
			'name'    => 'Titan Life Home Gym II 75 kg',
			'role'    => 'Bedst til alle muskelgrupper',
			'reviews' => [],
			'verdict' => 'Multimaskine, hvor du kan træne alle kroppens muskelgrupper – overkrop, ben og arme – derhjemme.',
			'why'     => <<<'HTML'
<p>Titan Life Home Gym II er en multimaskine til dig, der vil træne alle kroppens muskelgrupper derhjemme. Maskinen er funktionel og giver en alsidig træning, hvor du kan fokusere på specifikke muskelgrupper – uanset om det er overkrop, ben eller arme.</p>
<p>Vægtstakken er på 75 kg, hvilket giver en god ramme for både begyndere og let øvede. Det er et godt bud, hvis du vil have en multimaskine i mellemklassen, der kan bruges af flere i familien.</p>
HTML,
			'good'    => [ 'Dig, der vil træne både ben, overkrop og arme', 'Hele familien i samme hjemmegym', 'Dig, der vil have en alsidig mellemklassemaskine' ],
			'less'    => [ 'Dig, der leder efter en maskine til tunge løft' ],
		],
		[
			'ean'     => '5714237012440',
			'price'   => 9999,
			'name'    => 'Odin Ragnarok Smith Rack Multistation 144 kg',
			'role'    => 'Mest kraftfulde',
			'reviews' => [],
			'verdict' => 'Multistation og smith rack i ét – til dig, der vil kunne løfte med stang og samtidig have multistationens øvelser.',
			'why'     => <<<'HTML'
<p>Odin Ragnarok Smith Rack Multistation i 144 kg-udgaven er den mest omfattende maskine i udvalget. Ud over multistationens øvelser får du et smith rack: en vægtstang, der kører på skinner, så du kan lave squat, bænkpres og skulderpres med stang uden en makker til at tage vægten.</p>
<p>Maskinen er lavet til både begyndere og erfarne, og kombinationen gør den til et helt hjemmegym, hvor du kan vokse fra de første øvelser til tungere løft. Den kræver til gengæld plads og et større budget end de øvrige multistationer her.</p>
HTML,
			'good'    => [ 'Dig, der vil have stangøvelser og multistation i samme maskine', 'Squat og bænkpres uden spotter', 'Dig, der vil have et hjemmegym at vokse ind i' ],
			'less'    => [ 'Dig med et mindre budget eller lidt plads' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige multistation</h2>
<p>En multistation erstatter flere maskiner, men den skal passe til dit rum, dit niveau og de øvelser, du vil lave.</p>
<h3>Vægtstak og belastning</h3>
<p>Vægtstakken er den samlede vægt, du kan vælge mellem. For begyndere er 60–70 kg ofte rigeligt, men er du trænet, eller vil du gradvist løfte mere, er 90–100 kg eller mere en fordel. Husk, at vægten i en multistation føles anderledes end frie vægte på grund af kabler og remskiver, så et tal kan ikke sammenlignes direkte.</p>
<h3>Hvilke øvelser kan den?</h3>
<p>De fleste multistationer har brystpres, nedtræk, roing og benøvelser. Nogle har også pec-dec, fly, preacher curl eller dips. Tænk over, hvad du vil træne, og tjek, at maskinen dækker det. Mangler du øvelser, kan du supplere med håndvægte eller en <a href="/koebsguide/foldbar-traeningsbaenk/">træningsbænk</a>.</p>
<h3>Plads og gulv</h3>
<p>En multistation fylder mere end de fleste tror. Mål gulv og højde, og husk, at du skal kunne bevæge dig rundt om maskinen og have plads til øvelserne. Tunge maskiner kræver et stabilt gulv, og en måtte under maskinen beskytter underlaget.</p>
<h3>Multistation eller power rack?</h3>
<p>Multistationen er mere enkel og sikker for begyndere, fordi du ikke kan miste en stang. Et <a href="/koebsguide/power-rack/">power rack</a> giver til gengæld frihed til frie vægte og tunge grundøvelser. Mange starter med en multistation og supplerer siden med frie vægte. Se også vores guide til <a href="/viden/hjemmegym-paa-et-budget/">hjemmegym på et budget</a>.</p>
<h3>Samling og vedligehold</h3>
<p>En multistation består af mange dele og kræver samling. Afsæt tid, og hav en makker, hvis du kan. Smør bevægelige dele og tjek kabler og skruer nu og da. Se alle <a href="/styrketraening/styrke-baenke/multigym/">multigyms</a> med aktuelle priser.</p>
HTML,
	'faq'      => [
		[ 'Hvad er forskellen på en multistation og et multigym?', 'Det er det samme. Begge ord bruges om en maskine med flere træningsstationer, som typisk bruger et vægtstak til belastningen.' ],
		[ 'Er en multistation god til begyndere?', 'Ja, den er enkel at bruge, og vægtstakken gør det sikkert at træne uden en makker. Start med lette vægte og lær bevægelserne rigtigt.' ],
		[ 'Kan man bygge muskler med en multistation?', 'Ja, hvis du belaster nok og træner regelmæssigt. Multistationer kan dog ikke altid matche tunge frie vægte, hvis du er meget avanceret.' ],
		[ 'Hvor meget plads skal jeg regne med?', 'Mål maskinens fodaftryk, og læg plads til at bevæge dig. Mange fylder lige så meget som et lille skrivebord eller mere.' ],
		[ 'Hvor mange øvelser kan man lave?', 'Det afhænger af modellen, men typisk brystpres, nedtræk, roing og benøvelser. Dyrere modeller kan have fly, pec-dec og mere.' ],
	],
];
