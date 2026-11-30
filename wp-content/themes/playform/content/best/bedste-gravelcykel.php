<?php
/**
 * Ny købsguide: bedste gravelcykel. Fakta om produkterne kommer kun fra butikkernes produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-gravelcykel',
	'keyword'  => 'gravelcykel',
	'title'    => 'Bedste gravelcykel: Vores bud på de 5 bedste',
	'excerpt'  => 'Gravelcykel til grusveje, skovstier og asfalt: Her er vores bud på de 5 bedste og en guide til gear, dæk, bremser og stel, så du vælger den rigtige.',
	'more_cat' => 'herrecykler',
	'intro'    => <<<'HTML'
<p>Gravelcyklen er cyklen til dig, der ikke vil vælge mellem landevej og skovsti. Brede dæk giver tryghed og komfort på grus, mens stellet og styret stadig gør den hurtig nok på asfalt. Den kan bruges til pendling om mandagen og en længere tur ad skovveje i weekenden.</p>
<p>Udvalget er dog stort, og der er stor forskel på de mere hybridprægede modeller med fladt styr og de mere sportslige med flere gear. Her er vores bud på de 5 bedste gravelcykler hos de butikker, vi samarbejder med lige nu – fra den prisvenlige dame-gravel til modeller med 1x11 gear og en hybrid med 18 gear. Nederst i guiden gennemgår vi, hvad du skal tænke på ved gear, dæk, bremser og stel, og vi svarer på de spørgsmål, de fleste stiller.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5712700028745',
			'price'   => 6699,
			'name'    => 'Principia Gravel H20 Herre 1x11g',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Alsidig gravelcykel med brede dæk, fladt MTB-styr og en sportslig køreposition – 1x11 gear giver et enkelt setup.',
			'why'     => <<<'HTML'
<p>Principia Gravel H20 er en alsidig gravelcykel til dig, der vil have én cykel, som klarer både hverdag og eventyr. De brede dæk giver tryghed og stabilitet på grus, skovstier og landevej året rundt, mens det flade MTB-styr og den sportslige køreposition giver kontrol.</p>
<p>Med 1x11 gear har du kun ét kædeblad foran, så skiftet bliver enkelt og overskueligt. Det er et godt udgangspunkt, hvis du vil have en cykel, der kan bruges til det meste, uden at du skal bruge mange penge. Derfor er den vores førstevalg.</p>
HTML,
			'good'    => [ 'Dig, der vil have én cykel til både hverdag og ture', 'Enkelt gearsystem' ],
			'less'    => [ 'Dig, der vil have et traditionelt buet racerstyr' ],
		],
		[
			'ean'     => '5707965303560',
			'price'   => 4399,
			'name'    => 'MBK Octane Gravel Urban Dame 7g',
			'role'    => 'Bedst til budgettet',
			'reviews' => [],
			'verdict' => 'Allround-cykel til både hverdag og fritid, der kombinerer gravelcyklens offroad-egenskaber med komfort fra en sportscykel.',
			'why'     => <<<'HTML'
<p>MBK Octane Gravel Urban er en allround-cykel til brug hele året, både i hverdagen og i fritiden. Den kombinerer gravelcyklens offroad-egenskaber med komfort fra en sportscykel, og det gør den til en god første gravelcykel.</p>
<p>Den har 7 gear, hvilket er nok til de fleste ture i fladt terræn. Prisen er den laveste i guiden, og den er en dame-model.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve gravel uden stor udgift', 'Hverdagsbrug og weekendture i fladt terræn' ],
			'less'    => [ 'Dig, der vil have mange gear og en mere sportslig cykel' ],
		],
		[
			'ean'     => '5707965339040',
			'price'   => 6699,
			'name'    => 'Principia Gravel H10 Dame 2x9g',
			'role'    => 'Bedst til damer',
			'reviews' => [],
			'verdict' => 'Alsidig dame-gravelcykel til hverdag, pendling og fritidskørsel med brede dæk og fladt MTB-styr.',
			'why'     => <<<'HTML'
<p>Principia Gravel H10 er en alsidig gravelcykel til dig, der vil have én cykel, der kan det hele: hverdag, pendling og fritidskørsel. De brede dæk giver tryghed og kontrol på alt fra grus og skovstier til asfalt og cykelstier året rundt.</p>
<p>Med 2x9 gear har du to kædeblade foran og ni bagpå, så du får et bredere gearområde at vælge imellem, når terrænet skifter. Den findes som dame-model.</p>
HTML,
			'good'    => [ 'Pendling og weekendture i varieret terræn', 'Dig, der vil have et bredere gearområde' ],
			'less'    => [ 'Dig, der foretrækker et enkelt gearsystem' ],
		],
		[
			'ean'     => '5712700025249',
			'price'   => 6999,
			'name'    => 'Principia Gravel H10 18g Acera',
			'role'    => 'Bedst til hverdagen',
			'reviews' => [],
			'verdict' => 'Gravel-hybrid med brede dæk og fladt MTB-styr, der kombinerer citybikens komfort med gravelcyklens egenskaber.',
			'why'     => <<<'HTML'
<p>Principia Gravel Hybrid kombinerer komforten fra en citybike med egenskaberne fra en gravelcykel. Med brede dæk, fladt MTB-styr og et alsidigt setup klarer den både hverdag og eventyr – året rundt, på både asfalt og grus.</p>
<p>18 gear og Acera-gruppen giver et bredt gearområde, så du har det, du skal bruge, når du møder modvind eller lidt stejlere stykker. Det er et godt valg, hvis du vil bruge cyklen til pendling og samtidig have mulighed for at tage de små veje.</p>
HTML,
			'good'    => [ 'Daglig pendling med mulighed for grusveje', 'Dig, der foretrækker en mere afslappet køreposition' ],
			'less'    => [ 'Sportsrytteren, der vil have det helt lette og hurtige setup' ],
		],
		[
			'ean'     => '5712700028660',
			'price'   => 8995,
			'name'    => 'Principia Gravel H10 Herre 2x9g',
			'role'    => 'Til længere ture',
			'reviews' => [],
			'verdict' => 'Gravelcykel med 2x9 gear og brede dæk, der giver tryghed og kontrol på grus, skovstier og asfalt.',
			'why'     => <<<'HTML'
<p>Principia Gravel H10 Herre er en alsidig gravelcykel til dig, der vil have én cykel til både hverdag, pendling og fritidskørsel. De brede dæk giver tryghed og kontrol på alt fra grus og skovstier til asfalt og cykelstier året rundt.</p>
<p>2x9 gear giver dig et bredt udvalg af gear, så du kan køre både stejle stigninger og lange flade strækninger. Prisen er højere end H10-modellen med dame-stel, så sammenlign de to, før du vælger.</p>
HTML,
			'good'    => [ 'Længere ture med varierede terræn', 'Dig, der vil have flere gear at vælge imellem' ],
			'less'    => [ 'Dig, der vil have det billigste valg' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Hvad er en gravelcykel?</h2>
<p>En gravelcykel er bygget til at køre på grus, skovstier og asfalt. Dækkene er bredere end på en racer, så de giver mere komfort og greb, og stellet har plads til dem. Mange modeller har fladt MTB-styr, mens de mest sportslige har et buet styr som på en racer. Gravelcyklen ligger et sted mellem en landevejscykel, en mountainbike og en citybike.</p>

<h2>Gear: 1x, 2x eller flere</h2>
<p>1x-systemer har ét kædeblad foran og er enkle at bruge og vedligeholde. 2x-systemer har to kædeblade og et bredere gearområde, så de er bedre, hvis du kører i bakkede områder. Antallet af gear bagpå afgør, hvor finjusteret du kan ramme et tempo. Mange hybridcykler har flere gear, mens de mere sportslige modeller har færre, men tættere gear.</p>

<h2>Dæk og bremser</h2>
<p>Brede dæk giver mere komfort og greb, men er tungere. Kan du justere dæktrykket, kan du tilpasse cyklen til underlaget: lavt tryk på grus, højere på asfalt. Skivebremser giver bedre bremsekraft i regn og mudder end fælgbremser. Tjek, at cyklen har den type bremse, du ønsker, før du bestiller.</p>

<h2>Stel og størrelse</h2>
<p>En gravelcykel skal passe til din højde. En for stor eller for lille cykel gør den ubehagelig at køre på. Se producentens størrelsesguide, og vælg gerne en cykel, hvor du kan sætte begge fødder i jorden. Dame-modeller har typisk en lavere overligger, så indstigningen er nemmere.</p>

<h2>Bagagebærer og udstyr</h2>
<p>Skal du pendle eller på længere ture, så tjek, om cyklen har plads til bagagebærer, skærme og lygter. En gravelcykel kan med få tilføjelser blive en fuldt udstyret turcykel. Er du i tvivl om, om en gravelcykel er det rigtige, kan du sammenligne med vores guide til <a href="/koebsguide/bedste-citybike-til-dame/">citybike til dame</a> eller <a href="/koebsguide/citybike-til-herre/">citybike til herre</a>.</p>

<h2>Vedligehold</h2>
<p>Grus og mudder sliber hårdere på kæde og gear end asfalt. Rengør og smør kæden jævnligt, og tjek bremserne, især efter vådt føre. Få cyklen efterset inden sæsonen starter, så den er klar.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste gravelcykel til hverdag og weekend?', 'Den bedste gravelcykel til hverdag og weekend er en alsidig model med brede dæk og et gearsystem, der passer til dit terræn. Vælg et fladt MTB-styr, hvis du vil sidde mere oprejst.' ],
		[ 'Hvad er forskellen på en gravelcykel og en mountainbike?', 'En gravelcykel har smallere dæk og er mere effektiv på asfalt, mens en mountainbike har bredere dæk og ofte affjedring til teknisk terræn.' ],
		[ 'Hvad er forskellen på gravel og landevejscykel?', 'En gravelcykel har bredere dæk og mere komfortabel geometri end en landevejscykel, så den klarer grus og skovstier bedre.' ],
		[ 'Kan jeg bruge en gravelcykel til pendling?', 'Ja, mange bruger en gravelcykel til pendling, fordi den er hurtig på asfalt og samtidig kan tage små veje og stier. Tjek, om den kan monteres med skærme og bagagebærer.' ],
		[ 'Hvor mange gear skal en gravelcykel have?', 'Det afhænger af terrænet. 1x11 er enkelt og tilstrækkeligt i det meste fladt land, mens 2x9 eller 18 gear giver et bredere område til bakker.' ],
		[ 'Hvor brede dæk skal en gravelcykel have?', 'Brede dæk giver mere komfort og greb på grus. Tjek stellets maksimale dækbredde, før du skifter.' ],
		[ 'Er skivebremser bedre end fælgbremser?', 'Skivebremser giver generelt bedre bremsekraft i regn og mudder. Fælgbremser er lettere at vedligeholde.' ],
		[ 'Kan en gravelcykel køre på asfalt?', 'Ja, en gravelcykel er velegnet til både asfalt, grus og skovstier. Brede dæk er lidt langsommere end smalle, men giver mere komfort.' ],
		[ 'Hvilken størrelse gravelcykel skal jeg vælge?', 'Vælg efter din højde og indvendige benlængde. Se producentens størrelsesguide, og vælg en størrelse, hvor du kan stå sikkert over stangen.' ],
		[ 'Hvad koster en god gravelcykel?', 'Priserne starter omkring få tusinde kroner for hybridmodeller og stiger markant for sportslige modeller med letvægtsstel. Vælg efter, hvor ofte og hvor langt du vil cykle.' ],
	],
];
