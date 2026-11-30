<?php
/**
 * Ny købsguide: massagebold. Fakta om produkterne kommer kun fra butikkernes produktdata. Ingen sundhedsløfter.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-massagebold',
	'keyword'  => 'massagebold',
	'title'    => 'Massagebold: Vores bud på de 5 bedste',
	'excerpt'  => 'En massagebold rammer præcist, hvor en foamroller ikke kan komme til. Her er vores bud på de 5 bedste massagebolde – og hvordan du vælger størrelse, materiale og hårdhed.',
	'more_cat' => 'foam-roller',
	'intro'    => <<<'HTML'
<p>Du læner ryggen mod væggen med en bold mellem skulderblad og mur, og med små bevægelser finder du lige det sted, der trænger til lidt pres. En massagebold er en af de mindste og billigste træningsgenstande, du kan eje – men den er også en af dem, der bliver brugt mest, fordi den kan komme til steder, hvor en foamroller er for stor: skulder, balle, fodsål og nakke.</p>
<p>Her er vores bud på de 5 bedste massagebolde hos de butikker, vi samarbejder med lige nu. Der er hårde lacrosse-bolde, dobbeltbolde til ryggen, kork og en stor bold til de store muskler. Nederst finder du en købsguide til størrelse, hårdhed og materiale.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5714241003915',
			'eans'    => [ '5714241003946' ],
			'price'   => 35,
			'name'    => 'Wohlstand Lacrossebold 6 cm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Hård lacrossebold på 6 cm, der giver en dybdegående massage og kan nå dybt ned i muskelvævet.',
			'why'     => <<<'HTML'
<p>Lacrosseboldens fordel er, at den er hård og lille. På 6 cm i diameter rammer den præcist, og den hårde konsistens betyder, at du kan lave et kraftigt, punktligt pres på skuldre, baller og lår.</p>
<p>Den passer til de fleste, den er billig, og den fylder næsten ingenting. Kort sagt er den den mest oplagte første massagebold, hvis du vil have noget, der virker, uden at betale mange penge.</p>
HTML,
			'good'    => [ 'Dig, der vil have en hård og præcis bold', 'Skuldre, baller og lår', 'Dig, der vil have noget billigt og alsidigt' ],
			'less'    => [ 'Dig, der vil have en blød og skånsom bold' ],
		],
		[
			'ean'     => '5714237006623',
			'price'   => 19,
			'name'    => 'Odin Massagebold Pigbold 6 cm',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Hård 6 cm massagebold med pigge, der giver en dybdegående massage.',
			'why'     => <<<'HTML'
<p>Odin Pigbold er den billigste måde at få en massagebold med et mere markant tryk. Den er hård og giver en dybdegående massage, og piggene giver en lidt anden følelse end den glatte bold.</p>
<p>Størrelsen er 6 cm, og den findes også i 8 og 10 cm, hvis du vil have en større bold til store muskler. Den er nem at lægge i tasken og koster stort set ingenting.</p>
HTML,
			'good'    => [ 'Dig, der vil have en billig bold med pigge', 'Dig, der vil have kraftigt tryk', 'Små områder som fod og hånd' ],
			'less'    => [ 'Dig, der er følsom og vil have blødt tryk' ],
		],
		[
			'ean'     => '5714237006906',
			'price'   => 39,
			'name'    => 'Odin Dual Massagebold 8 cm',
			'role'    => 'Bedst til ryggen',
			'reviews' => [],
			'verdict' => 'To sammenhængende massagebolde, der er gode til at massere langs rygraden.',
			'why'     => <<<'HTML'
<p>Odin Dual Massagebold består af to bolde, der sidder sammen. Den dobbelte form gør den særligt god til at massere langs rygraden, hvor de to bolde ligger på hver sin side af rygsøjlen og sparer dig for at ramme selve knoglerne.</p>
<p>Du lægger dig ned på den eller læner dig mod en væg og lader kropsvægten gøre arbejdet. Der findes en større version på 12 cm, hvis du vil have mere plads mellem boldene.</p>
HTML,
			'good'    => [ 'Dig, der vil massere langs ryggen', 'Nakke og skuldre', 'Dig, der vil have to bolde i ét' ],
			'less'    => [ 'Dig, der vil have en enkelt bold til punktmassage' ],
		],
		[
			'ean'     => '5704796049766',
			'price'   => 99,
			'name'    => 'Active Sports Gear Kork Massagebolde 2 stk.',
			'role'    => 'Bedst i kork',
			'reviews' => [],
			'verdict' => 'To massagebolde i naturlig kork i to størrelser: Ø5 og Ø6 cm.',
			'why'     => <<<'HTML'
<p>Active Sports Gear Kork Massagebolde kommer som et sæt med to størrelser: en på 5 cm og en på 6 cm i diameter. De vejer henholdsvis 20 og 47 g, så de er lette at tage med.</p>
<p>Kork giver et fast og alligevel behageligt tryk, og du får to forskellige størrelser til forskellige områder – den lille til fod og hånd, den større til skuldre og baller.</p>
HTML,
			'good'    => [ 'Dig, der vil have kork i stedet for gummi', 'Dig, der vil have to størrelser', 'Rejser og træningstasken' ],
			'less'    => [ 'Dig, der vil have en meget stor bold' ],
		],
		[
			'ean'     => '3700006350075',
			'price'   => 221,
			'name'    => 'Trigger Point MB5 Massagebold',
			'role'    => 'Bedst til store muskelgrupper',
			'reviews' => [],
			'verdict' => 'Stor massagebold på 12,7 cm i diameter til dybere massage af større muskelgrupper.',
			'why'     => <<<'HTML'
<p>Trigger Point MB5 er den store bold i feltet. Den har en diameter på 12,7 cm, og den store størrelse gør, at du kan lave en dybere massage på større muskelgrupper som lår og baller, end du kan med en foamroller.</p>
<p>Den er designet til at efterligne den massage, du ellers ville lave med hænderne, og den er et godt supplement, hvis du allerede har en foamroller og vil have en større bold til de store flader.</p>
HTML,
			'good'    => [ 'Lår, baller og store muskler', 'Dig, der vil have en stor og solid bold', 'Dig, der allerede har en foamroller' ],
			'less'    => [ 'Dig, der vil have noget lille til tasken' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige massagebold</h2>
<p>Massagebolde er enkle, men størrelse, hårdhed og form afgør, hvad de kan bruges til.</p>
<h3>Størrelse</h3>
<p>Små bolde på 5–6 cm er gode til fødder, hænder, skuldre og nakke, hvor du skal ramme præcist. Mellemstore bolde på 8–10 cm passer til lår, baller og ryg. Store bolde på over 12 cm dækker større flader og giver et bredere tryk. Du kan sagtens eje to størrelser.</p>
<h3>Hårdhed og materiale</h3>
<p>Lacrossebolde og gummibolde er hårde og giver punktligt pres. Blødere bolde i skum er mere skånsomme og bruges ofte som stressbolde eller til lette bevægelser. Kork er fast, men ikke så hård som gummi, og er et naturmateriale. Er du ny, så start med en bold, der ikke er for hård, og tag det roligt.</p>
<h3>Glat eller med pigge</h3>
<p>Glatte bolde giver et jævnt tryk. Bolde med pigge giver et mere varieret og intenst tryk og kan føles mere stimulerende på fodsål og hånd. Pigge passer ikke til alle, så vælg efter, hvad du kan lide.</p>
<h3>Enkelt eller dobbelt</h3>
<p>En dobbeltbold, hvor to bolde sidder sammen, er smart til rygsøjlen, fordi den lader begge sider af ryggen få pres, mens selve rygraden går fri. En enkelt bold er mere fleksibel og kan bruges alle steder.</p>
<h3>Sådan bruger du den</h3>
<p>Læg bolden mellem kroppen og en væg eller gulvet, og lad kropsvægten give trykket. Bevæg dig i små bevægelser, og bliv ikke for længe på ét sted. Undgå led og knogler, og hold pause, hvis det gør ondt.</p>
<h3>Massagebold eller foamroller</h3>
<p>En bold er til de små og præcise steder, en foamroller til de store flader. Læs vores guide til <a href="/bedste-foamroller/">foamrollere</a> og se <a href="/restitution/foam-roller/">alle foamrollere og massageruller</a> med aktuelle priser.</p>
HTML,
	'faq'      => [
		[ 'Hvad bruger man en massagebold til?', 'En massagebold bruges til selvmassage af små, målrettede områder som skuldre, baller, fodsåler og nakke. Du lægger kropsvægt på bolden og bevæger dig langsomt.' ],
		[ 'Hvilken størrelse massagebold skal jeg vælge?', 'En bold på 6 cm er et godt valg til de fleste områder. Vil du massere store muskler som lår og baller, kan en større bold på 8 cm eller mere passe bedre.' ],
		[ 'Er lacrossebold og massagebold det samme?', 'En lacrossebold er en hård gummibold, der bruges som massagebold. Den er en af de mest populære, fordi den er hård, lille og billig.' ],
		[ 'Hvad er en dobbelt massagebold?', 'En dobbelt massagebold er to bolde, der sidder sammen. Den er designet til at massere langs rygraden uden at presse direkte på selve rygsøjlen.' ],
		[ 'Er en massagebold bedre end en foamroller?', 'De løser to forskellige opgaver. Bolden rammer små områder præcist, mens foamrolleren dækker store flader hurtigt.' ],
		[ 'Hvor længe skal jeg massere med en massagebold?', 'Cirka 30 til 60 sekunder pr. område er et almindeligt udgangspunkt. Hold dig til korte omgange, og hold pause, hvis det bliver for ømt.' ],
		[ 'Kan jeg bruge en massagebold på fødderne?', 'Ja, mange triller en lille bold under fodsålen. Brug moderat tryk, og vælg en lidt blødere bold, hvis du er følsom.' ],
		[ 'Skal en massagebold være hård eller blød?', 'Det afhænger af, hvad du vil. En hård bold giver punktligt og kraftigt tryk, mens en blød bold er skånsom og bedre til let massage.' ],
		[ 'Kan jeg have en massagebold med på rejse?', 'Ja, massagebolde er små og lette, og de fylder næsten ingenting i tasken. Kork- og lacrossebolde er lette at tage med.' ],
	],
];
