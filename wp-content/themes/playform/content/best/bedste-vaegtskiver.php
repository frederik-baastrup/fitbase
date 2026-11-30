<?php
/**
 * Ny købsguide: bedste vægtskiver. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-vaegtskiver',
	'keyword'  => 'vægtskiver',
	'title'    => 'Bedste vægtskiver: Vores bud på de 5 bedste',
	'excerpt'  => 'Jern, plast eller urethane – 30 mm eller 50 mm hul? Her er vores bud på de 5 bedste vægtskiver og en guide til at vælge de rigtige til din stang.',
	'more_cat' => 'vaegtskiver',
	'intro'    => <<<'HTML'
<p>Vægtskiver ser ens ud, indtil du står med de forkerte i hånden. Hullet passer ikke til stangen, skiverne larmer, eller gulvet får buler. Det rigtige valg handler om tre ting: hulstørrelsen, materialet og hvor meget du skal kunne bygge op i små trin.</p>
<p>Her er vores bud på de 5 bedste vægtskiver hos de butikker, vi samarbejder med lige nu – fra den simple plastskive til 30 mm-stænger til olympiske skiver i jern, gummi og urethane. Nederst finder du en guide til, hvilke skiver der passer til hvilken stang, og hvordan du sammensætter et sæt, der kan vokse med dig.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714237016264',
			'price'   => 68,
			'name'    => 'Odin Jern Vægtskive 2,5 kg / 50 mm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Klassisk olympisk jernskive med 50 mm hul – robust, enkel og lavet til seriøs styrketræning.',
			'why'     => <<<'HTML'
<p>Dette er den gode, gammeldags vægtskive: jern, 50 mm hul og ingen mærkværdigheder. Den passer til olympiske vægtstænger og er beskrevet som robust og slidstærk, skabt til seriøs styrketræning.</p>
<p>Fordi den fås i flere vægte i samme serie, kan du bygge din samling op trin for trin. Den sælges enkeltvis (1 stk), så du køber præcis det antal, du skal bruge – og får et sæt, der ser ens ud, uanset hvilke vægte du ender med.</p>
HTML,
			'good'    => [ 'Olympiske stænger og hjemmegym', 'Dig, der vil bygge sit sæt op gradvist' ],
			'less'    => [ 'Dig, der vil kunne slippe skiverne på gulvet' ],
		],
		[
			'ean'     => '5714237002946',
			'price'   => 78,
			'name'    => 'Odin Basic Vægtskive 5 kg / 30 mm',
			'role'    => 'Bedst til 30 mm-stænger',
			'reviews' => [],
			'verdict' => 'Klassisk 30 mm-skive i kraftig plast, der passer til alle 30 mm-stænger.',
			'why'     => <<<'HTML'
<p>Har du en almindelig 30 mm-stang, er Basic-skiven et enkelt og billigt valg. Den er lavet i kraftig plastik og passer til alle stænger med 30 mm diameter, så du hurtigt kan øge vægten på stangen.</p>
<p>Plast er lettere at håndtere end jern og skåner både gulv og nerver. Til begynderen, der træner hjemme uden at løfte rekord-tungt, er det en praktisk løsning. Skal du senere opgradere til en olympisk stang, skal du dog have nye skiver.</p>
HTML,
			'good'    => [ 'Hjemmetræning med en 30 mm-stang', 'Begyndere med lille budget' ],
			'less'    => [ 'Olympiske stænger – hullet er for småt' ],
		],
		[
			'ean'     => '5714241006497',
			'price'   => 149,
			'name'    => 'Wohlstand Olympisk Vægtskive 5 kg med greb',
			'role'    => 'Bedst med greb',
			'reviews' => [],
			'verdict' => 'Olympisk 50 mm-skive i sort metal med greb, så den er lettere at løfte og sætte på.',
			'why'     => <<<'HTML'
<p>Grebene i skiven gør en reel forskel, når du skal skifte vægte midt i en træning. Du får et solidt tag og slipper for at stikke fingrene ind mellem skive og gulv. Skiven er i sort metal og har 50 mm hul, så den passer til olympiske stænger.</p>
<p>Den er kompakt og beskrevet som robust, og den er ideel, hvis du vil øge træningsbelastningen uden at fylde meget. En fin skive til hjemmegymmet med en olympisk stang.</p>
HTML,
			'good'    => [ 'Dig, der skifter vægte ofte', 'Hjemmegym med olympisk stang' ],
			'less'    => [ 'Dig, der vil have gummi eller urethane udenpå' ],
		],
		[
			'ean'     => '5714605000772',
			'price'   => 175,
			'name'    => 'Peak Fitness 50 mm Urethane Vægtskive 5 kg',
			'role'    => 'Premium',
			'reviews' => [],
			'verdict' => 'Olympisk skive med polyurethan-belægning, der er robust og behagelig at gribe fat i.',
			'why'     => <<<'HTML'
<p>Her er skiven med den lidt finere finish. Overfladen er belagt med polyurethan (PU), som er en meget robust belægning. Skiven er lavet til 50 mm-stænger og er beskrevet som lækker at se på og gribe fat i.</p>
<p>Den koster mere end jern og plast, men du får en skive, der ser pæn ud i et gennemført hjemmegym og føles mere finpudset i hånden. Til dig, der vil have sin træningsplads til at se ud, som den skal.</p>
HTML,
			'good'    => [ 'Dig, der vil have et pænt og slidstærkt sæt', 'Hjemmegym, der skal se godt ud' ],
			'less'    => [ 'Den allerbilligste løsning' ],
		],
		[
			'ean'     => '5714237004919',
			'price'   => 28,
			'name'    => 'Odin Olympic Vægtskive 0,5 kg',
			'role'    => 'Til finjustering',
			'reviews' => [],
			'verdict' => 'Lille olympisk skive med gummi om jernet – til de små trin, der gør forskellen.',
			'why'     => <<<'HTML'
<p>De små skiver er de mest undervurderede. Med en 0,5 kg-skive på hver side kan du hæve vægten et lille trin ad gangen, når de store hop bliver for store. Den har et hul på 50 mm og er lavet af jern betrukket med hård gummi.</p>
<p>Gummien gør, at skiven falder blødere ved et tab og mindsker risikoen for skader på gulvet. Den er billig, fylder ingenting og er et smart tillæg til enhver stang.</p>
HTML,
			'good'    => [ 'Små, jævne vægtøgninger', 'Dig, der træner efter progression' ],
			'less'    => [ 'Dig, der skal bruge store vægte hurtigt' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>30 mm eller 50 mm hul?</h2>
<p>Det første spørgsmål er altid hullet. Standardstænger til hjemmetræning har 30 mm diameter, mens olympiske stænger har 50 mm. Skiverne kan ikke byttes: en 30 mm-skive passer ikke på en olympisk stang og omvendt. Kig derfor altid efter hulmålet på stangen, før du bestiller. Vil du have mulighed for at opgradere senere, er det klogt at købe olympisk fra start. Se også vores guide til <a href="/koebsguide/vaegtsaet/">vægtsæt</a>.</p>

<h2>Materialer: jern, plast, gummi og urethane</h2>
<ul>
<li><strong>Jern:</strong> tung, kompakt og klassisk. Mange vægte får plads på stangen.</li>
<li><strong>Plast:</strong> let og skånsom mod gulvet – fint til begyndere og moderate vægte.</li>
<li><strong>Gummi:</strong> et lag om jernet dæmper lyd og beskytter gulv og skive.</li>
<li><strong>Urethane:</strong> en robust belægning, der giver en pæn finish og føles solid.</li>
</ul>

<h2>Skiver med eller uden greb</h2>
<p>Greb gør det lettere at løfte og montere skiverne, især de tungere. Til hjemmebrug er det en komfort, mange sætter pris på. Skiver uden greb er til gengæld ofte billigere og mere kompakte at opbevare.</p>

<h2>Hvor mange skiver skal du bruge?</h2>
<p>Tænk på, hvad du vil løfte. Til nybegyndere er et sæt fra 1,25 til 10 kg ofte nok. Vil du løfte tungt på sigt, så regn med at købe flere store skiver løbende. Små skiver er guld værd til finjustering, fordi de lader dig øge belastningen i små, jævne trin. Husk at tjekke, om en vare sælges enkeltvis eller som par.</p>

<h2>Spændelåse og stangens kapacitet</h2>
<p>Skiverne skal holdes på plads med låse. Brug altid låse, når du løfter. Tjek også stangens maksimale belastning, så du ikke lægger mere på, end den kan klare. Har du en stang, der er skabt til en lavere vægt, bør du begrænse dig til det.</p>

<h2>Opbevaring</h2>
<p>Skiver er tunge, så giv dem en fast plads: et skivetræ, et stativ eller en hylde i en stabil højde. Det sparer ryggen og beskytter gulvet. Er du i gang med at bygge et sted at træne, kan du læse om et <a href="/koebsguide/power-rack/">power rack</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvilke vægtskiver passer til min vægtstang?', 'Det afhænger af stangens diameter. Standardstænger har 30 mm hul, og olympiske stænger har 50 mm. Skiverne kan ikke byttes.' ],
		[ 'Hvad er forskellen på 30 mm og 50 mm vægtskiver?', 'Forskellen er hullets diameter. 30 mm er til almindelige hjemmestænger, 50 mm er til olympiske stænger, og skiverne passer kun på deres egen type.' ],
		[ 'Hvilket materiale er bedst til vægtskiver?', 'Jern er det klassiske valg og giver mest vægt på mindst plads. Gummi og urethane skåner gulvet og ser pænere ud, mens plast er et skånsomt valg til lettere vægte.' ],
		[ 'Skal jeg vælge vægtskiver med greb?', 'Greb er en fordel, hvis du skifter vægte ofte eller løfter tungt, fordi de er lettere at tage fat i. De er ikke nødvendige, men mange foretrækker dem.' ],
		[ 'Hvor mange kilo vægtskiver har jeg brug for?', 'Til de fleste begyndere er et sæt op til 40–50 kg nok i starten. Vil du løfte tungere, kan du udvide løbende med flere store skiver.' ],
		[ 'Kan man bruge bumper plates i stedet for almindelige skiver?', 'Ja, bumper plates har samme hulmål på 50 mm og kan bruges på olympiske stænger. De er tykkere og er lavet til at blive sluppet på gulvet.' ],
		[ 'Er billige vægtskiver sikre?', 'Ja, hvis de passer til stangen, sidder fast med låse og er hele og uden skader. Se efter tydelig vægtangivelse og et solidt finish.' ],
		[ 'Hvordan opbevarer jeg vægtskiver?', 'Brug et skivetræ eller et stativ, så de står stabilt og ikke ridser gulvet. Undgå at stable dem løst op ad en væg.' ],
		[ 'Kan jeg blande mærker af vægtskiver?', 'Ja, så længe hulmålet passer til din stang. Tykkelsen kan dog variere, så tjek, at der er plads på stangen til de skiver, du vil bruge.' ],
		[ 'Hvorfor skal jeg bruge låse på stangen?', 'Låse holder skiverne på plads, så de ikke glider af, hvis stangen kommer skævt. Brug dem altid, når du løfter.' ],
	],
];
