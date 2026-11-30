<?php
/**
 * Ny købsguide: stepbænk. Fakta om produkterne kommer kun fra butikkernes produktdata. Ingen påstand om egen afprøvning.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-stepbaenk',
	'keyword'  => 'stepbænk',
	'title'    => 'Bedste stepbænk: Vores bud på de 5 bedste til hjemmet',
	'excerpt'  => 'En stepbænk giver dig puls, ben og baller med få kvadratmeter og lidt opbevaring. Her er vores bud på de 5 bedste stepbænke og en guide til højde, belastning og skridsikkerhed.',
	'more_cat' => 'tilbehor',
	'intro'    => <<<'HTML'
<p>En stepbænk er et af de mest ligefremme redskaber, du kan have i hjemmet. Den fylder lidt, kan gemmes bag en dør, og alligevel rummer den alt fra aerobic og step-ups til udfald, hop og armstrækninger med hævede hænder. Det er et redskab, der vokser med dig: Start lavt, og byg højden op, efterhånden som du bliver stærkere.</p>
<p>Men stepbænke er ikke ens. Højdeniveauerne, den maksimale belastning, overfladen og fladens størrelse varierer, og det har betydning for, hvor trygt og afvekslende du kan træne. Vi har gennemgået udvalget hos de butikker, vi samarbejder med, og samlet vores bud på de 5 bedste stepbænke lige nu: en alsidig allrounder, en solid klassiker, en billig model til hold og hjemmetræning, en kompakt til små rum og en mini med høj belastning. Nederst finder du en købsguide, der hjælper dig med at vælge.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8717842020104',
			'price'   => 1199,
			'name'    => 'Tunturi Aerobic Stepbænk',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Stepbænk med tre højder (16, 20 og 25 cm), skridsikker overflade og en maksimal brugervægt på 120 kg.',
			'why'     => <<<'HTML'
<p>Tunturi Aerobic Stepbænk er valget, hvis du vil have en stepbænk, der kan følge dig fra de første rolige step-ups til hurtige kombinationer med armene. Tre højder på 16, 20 og 25 cm giver dig plads til at skrue op for sværhedsgraden uden at skifte redskab, og den strukturerede, skridsikre overflade giver fodfæste, også når tempoet stiger.</p>
<p>Med en maksimal brugervægt på 120 kg er den bygget til regelmæssig brug. Det er en model, der passer lige så godt til en rolig morgenrutine som til et hold derhjemme, og som du kan blive ved med at bruge, selv når formen bliver bedre. Den er dyrere end de enkleste modeller, men du får til gengæld de tre højder og den stabile ramme.</p>
HTML,
			'good'    => [ 'Dig, der vil have en alsidig stepbænk i flere år', 'Aerobic, step-ups og styrkeøvelser med kropsvægt', 'Brugere op til 120 kg' ],
			'less'    => [ 'Dig, der kun skal bruge en stepbænk et par gange og vil have den billigste løsning' ],
		],
		[
			'ean'     => '5055436115595',
			'price'   => 690,
			'name'    => 'Reebok Stepbænk The Original',
			'role'    => 'Klassikeren',
			'reviews' => [],
			'verdict' => 'Justerbar og skridsikker stepbænk med tre højder (15, 20 og 25 cm) og en maksimal belastning på 120 kg.',
			'why'     => <<<'HTML'
<p>Reebok Stepbænk The Original bygger på det design, mange forbinder med aerobic, og den er beskrevet som egnet til både kondition, styrke og HIIT. De tre højdeniveauer på 15, 20 og 25 cm gør det nemt at tilpasse træningen, uanset om du er nybegynder eller øvet.</p>
<p>Belastningen på op til 120 kg og den skridsikre overflade gør den til et trygt valg, når du hopper op og ned i tempo. Prisen ligger midt i feltet, så du får et kendt mærke og et gennemprøvet udtryk uden at betale for ekstra funktioner, du ikke skal bruge.</p>
HTML,
			'good'    => [ 'Dig, der kender stepbænken fra hold og vil have samme følelse hjemme', 'Konditions- og HIIT-træning', 'Dig, der vil have tre højder til en mellempris' ],
			'less'    => [ 'Dig, der leder efter en meget kompakt model til lille opbevaring' ],
		],
		[
			'ean'     => '5714237006883',
			'price'   => 248,
			'name'    => 'Odin Aerobic Step',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Skridsikker stepbænk med mulighed for højdejustering til en lav pris.',
			'why'     => <<<'HTML'
<p>Odin Aerobic Step er en enkel stepbænk med skridsikker overflade og mulighed for at justere højden. Den passer til dig, der vil i gang med steptræning uden at bruge mange penge, og som godt kan nøjes med det vigtigste.</p>
<p>Stepbænken egner sig til holdtræning og til hjemmetræning, både med og uden vægte i hænderne. Det er et oplagt valg som første stepbænk, eller hvis du gerne vil have en ekstra til en træningspartner. Husk at tjekke belastningen i butikken, hvis du er tung eller planlægger meget hoppetræning.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve steptræning uden stor investering', 'Hjemmetræning med eller uden håndvægte', 'Dig, der har brug for en stepbænk mere' ],
			'less'    => [ 'Dig, der vil have flere faste højdetrin og en robust ramme til hård træning' ],
		],
		[
			'ean'     => '8717842019573',
			'price'   => 349,
			'name'    => 'Tunturi Kompakt Stepbænk',
			'role'    => 'Bedst til lille plads',
			'reviews' => [],
			'verdict' => 'Kompakt platform på 80 x 30 cm med tre højder (10, 15 og 20 cm) og en maksimal belastning på 100 kg.',
			'why'     => <<<'HTML'
<p>Tunturi Kompakt Stepbænk har en platform på 80 x 30 cm, og den er derfor nem at stille væk i en lille lejlighed, et hjørne i stuen eller bag en reol. Højderne på 10, 15 og 20 cm er lavere end på de store modeller, hvilket er en fordel, hvis du er nybegynder, har kortere ben eller vil træne mere skånsomt.</p>
<p>Maksimal brugervægt er 100 kg. Den smalle flade kræver lidt mere balance end en bredere stepbænk, så den passer bedst til dig, der vil træne rolige step-ups, udfald og opvarmning i stedet for vilde hoppekombinationer.</p>
HTML,
			'good'    => [ 'Små boliger og rum, hvor alt skal kunne gemmes væk', 'Begyndere, der vil starte lavt', 'Opvarmning og skånsom træning' ],
			'less'    => [ 'Dig, der vil have en bred flade og høje trin til intens aerobic' ],
		],
		[
			'ean'     => '5714605006026',
			'price'   => 195,
			'name'    => 'Peak Fitness Stepbænk Mini',
			'role'    => 'Højeste belastning til prisen',
			'reviews' => [],
			'verdict' => 'Kompakt mini-stepbænk til steptræning, aerobic og opvarmning med en maksimal belastning på 150 kg.',
			'why'     => <<<'HTML'
<p>Peak Fitness Stepbænk Mini er den billigste i vores udvalg, og alligevel har den en maksimal belastning på 150 kg. Det gør den til et godt valg, hvis du er tungere bygget og vil have en stepbænk, der ikke giver efter.</p>
<p>Den pladsbesparende udformning passer til steptræning, aerobic, opvarmning og funktionelle øvelser derhjemme. Fordi den er lav og kompakt, er den især oplagt som supplement til din øvrige træning, fx til step-ups, balanceøvelser og kropsvægtstræning.</p>
HTML,
			'good'    => [ 'Dig, der vil have høj belastning til en lav pris', 'Opvarmning og funktionel træning', 'Små rum' ],
			'less'    => [ 'Dig, der vil have høje trin til hård aerobic' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige stepbænk</h2>
<p>Alle stepbænke ligner hinanden på billedet, men i brug mærker du forskellen. Her er de ting, der betyder mest.</p>

<h3>Højde og justering</h3>
<p>Højden er det, der afgør, hvor hårdt du arbejder. Jo højere trin, desto mere skal lår og baller løfte din kropsvægt, og desto højere puls får du. De fleste stepbænke har to eller tre indstillinger, typisk mellem 10 og 25 cm. Som nybegynder er det klogt at starte på det laveste niveau og først gå op, når bevægelserne føles trygge. Har du lange ben eller tidligere knæproblemer, så vær ekstra opmærksom på ikke at vælge for højt et trin i starten.</p>
<p>Højdeindstillingen sker som regel med stigere, der klikkes under platformen. Tjek, at de sidder fast, og at alle fire ender er ens, så bænken står stabilt.</p>

<h3>Maksimal belastning</h3>
<p>Belastningen fortæller, hvor mange kilo bænken er bygget til. Tag udgangspunkt i din egen vægt, og læg lidt ekstra oveni, hvis du hopper, eller hvis du holder håndvægte. En model på 100 kg er fin til mange, mens 120 eller 150 kg giver et større sikkerhedsmargin.</p>

<h3>Skridsikker overflade og fødder</h3>
<p>Det vigtigste for sikkerheden er, at hverken fødderne eller bænken glider. Kig efter en struktureret, skridsikker overflade og gummifødder under bænken. På glatte gulve som fliser og trægulve er skridsikre fødder særligt vigtige. Brug eventuelt en træningsmåtte under for at beskytte gulvet og dæmpe lyden.</p>

<h3>Størrelse og opbevaring</h3>
<p>Standard-stepbænke har en bred flade, der giver plads til hele foden og til sidelæns bevægelser. Kompakte modeller fylder mindre, men kræver lidt mere balance. Tænk på, hvor du vil opbevare bænken: I et lille hjem er en smal platform en fordel, mens du på et hold eller i en større træningskrog får mere ud af den brede flade.</p>

<h3>Hvad kan du bruge en stepbænk til?</h3>
<ul>
<li><strong>Aerobic og step:</strong> Rytmiske kombinationer op og ned af bænken, som giver puls og koordination.</li>
<li><strong>Step-ups:</strong> Et ben ad gangen op på bænken, med eller uden håndvægte.</li>
<li><strong>Udfald og split squat:</strong> Bagerste fod på bænken giver mere bevægelsesudslag.</li>
<li><strong>Armstrækninger og dips:</strong> Hænderne på bænken gør armstrækninger lettere, mens fødderne på bænken gør dem sværere.</li>
<li><strong>Opvarmning og mobilitet:</strong> Lave trin er en blid måde at få kroppen i gang på.</li>
</ul>
<p>Vil du træne mere med vægte, kan du læse vores guide til <a href="/koebsguide/foldbar-traeningsbaenk/">foldbar træningsbænk</a>, som er et godt næste skridt.</p>

<h3>Stepbænk eller træningsbænk?</h3>
<p>En stepbænk er lav, let og primært til konditionstræning og kropsvægtsøvelser. En træningsbænk er højere, tungere og designet til at ligge eller sidde på med vægte. Mange har gavn af begge dele, men skal du kun vælge én til en enkel start, er stepbænken den billigste og mest pladsbesparende.</p>

<h3>Budget</h3>
<p>De billigste stepbænke giver dig det vigtigste: en platform og et par højder. Betaler du lidt mere, får du ofte flere højdetrin, højere belastning og mere stabile ben og fødder. Til jævnlig brug og til hoppetræning er det værd at gå efter modellerne i midten og toppen af prisskalaen.</p>
HTML,
	'faq'      => [
		[ 'Hvilken højde skal en stepbænk have?', 'Til nybegyndere er 10 til 15 cm et godt udgangspunkt, mens øvede ofte vælger 20 til 25 cm. Vælg en model med flere trin, så du kan skrue op, når formen kommer.' ],
		[ 'Hvad er den bedste stepbænk til hjemmet?', 'Den bedste stepbænk til hjemmet har flere højdetrin, skridsikker overflade og en belastning, der passer til din vægt. Tunturi Aerobic Stepbænk er vores bud, hvis du vil have en alsidig model.' ],
		[ 'Hvad kan man bruge en stepbænk til?', 'Du kan bruge den til aerobic, step-ups, udfald, armstrækninger, dips og opvarmning. Den er et af de mest alsidige redskaber, du kan have på lidt plads.' ],
		[ 'Hvor meget skal en stepbænk kunne holde?', 'Den bør kunne holde mere, end du vejer, med lidt ekstra til hop og håndvægte. Mange modeller er bygget til 100 til 150 kg.' ],
		[ 'Er en stepbænk god for knæene?', 'Lave trin og rolige bevægelser er skånsomme for de fleste, men hopper du, belaster du leddene mere. Start lavt, og har du tidligere skader, så tal med en fagperson, før du øger intensiteten.' ],
		[ 'Kan man træne med vægte på en stepbænk?', 'Ja, du kan holde håndvægte i hænderne under step-ups og udfald. Tjek, at bænkens belastning dækker både din vægt og vægtene.' ],
		[ 'Skal en stepbænk have gummifødder?', 'Ja, gummifødder og en skridsikker overflade er vigtige, så bænken ikke glider på gulvet. Det gælder især på fliser og trægulve.' ],
		[ 'Hvor meget plads fylder en stepbænk?', 'En standard stepbænk er omkring en meter lang, og kompakte modeller er endnu mindre. De kan stilles på højkant ved en væg, når de ikke er i brug.' ],
		[ 'Kan man tabe sig ved at træne på en stepbænk?', 'Steptræning kan give høj puls og bruge mange kalorier, men vægttab afhænger af din samlede kost og træning. Vælg en rutine, du kan holde fast i over tid.' ],
		[ 'Er en stepbænk det samme som et stepbræt?', 'Ja, begge ord bruges om den samme lave platform med justerbar højde. Stepbænk bruges især om modeller til hjemmet, mens stepbræt er et ord fra aerobic-hold.' ],
	],
];
