<?php
/**
 * "Egner sig til dig, der …" på produktsiden (ejerens ønske 29. dec. 2026). Punkterne dannes ved visning ud fra
 * butikkens egne data (navn, beskrivelse, udtrukne egenskaber) og maskintypen – intet gættes. Uden mindst to
 * punkter vises boksen ikke. Indtil videre løbebånd, motionscykler, romaskiner og crosstrainere.
 */
defined( 'ABSPATH' ) || exit;

/** @return array{yes:string[],no:string[]} tom 'yes' = ingen boks. */
function playform_fits( string $category, string $name, string $desc, array $attrs, float $price ): array {
	$none = [ 'yes' => [], 'no' => [] ];
	if ( ! in_array( $category, [ 'lobebaand', 'motionscykler', 'romaskiner-crosstrainere' ], true ) || $price < 800 ) {
		return $none;
	}
	$n    = mb_strtolower( $name );
	$text = $n . ' ' . mb_strtolower( html_entity_decode( wp_strip_all_tags( $desc ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	// Tilbehør og reservedele i maskinkategorierne får ingen boks.
	if ( preg_match( '~underlag|måtte|olie|smøre|silikone|(?<!med )holder|cover|betræk|reservedel|sadelpude|\bsæde\b|brystrem|fodrem|\btil (løbebånd|motionscykel|spinningcykel|romaskine|crosstrainer|gåbånd)~u', $n ) ) {
		return $none;
	}
	$yes = [];
	$no  = [];
	$num = static fn( float $v ): string => str_replace( '.', ',', (string) round( $v, 1 ) );

	if ( 'lobebaand' === $category ) {
		// Højeste nævnte hastighed – "3 km/t til 18 km/t" må ikke blive til 3.
		$speed = 0.0;
		if ( preg_match_all( '~(\d{1,2}(?:[.,]\d)?)\s*km\s*/?\s*t(?!\p{L})~u', $text, $m ) ) {
			foreach ( $m[1] as $v ) {
				$v     = (float) str_replace( ',', '.', $v );
				$speed = ( $v >= 3 && $v <= 30 ) ? max( $speed, $v ) : $speed;
			}
		}
		$walker = (bool) preg_match( '~gåbånd|walking ?pad~u', $n );
		if ( preg_match( '~curved?\b|manuel(t)? løbebånd|curve ?runner~u', $n ) ) {
			$yes[] = 'vil have et bånd uden motor, hvor du selv bestemmer farten med benene';
			$no[]  = 'vil indstille en fast hastighed på et display';
		} elseif ( $walker ) {
			$yes[] = 'vil gå mere i hverdagen, fx derhjemme ved skrivebordet';
			if ( $speed > 0 && $speed <= 8 ) {
				$yes[] = 'har nok i gang i roligt eller rask tempo (op til ' . $num( $speed ) . ' km/t)';
				$no[]  = 'vil løbetræne';
			}
		} elseif ( $speed >= 16 ) {
			$yes[] = 'vil løbe og køre intervaller (op til ' . $num( $speed ) . ' km/t)';
		} elseif ( $speed > 12 ) {
			$yes[] = 'vil gå, jogge og løbe i moderat tempo (op til ' . $num( $speed ) . ' km/t)';
			$no[]  = 'vil lave hurtige intervaller';
		} elseif ( $speed > 8 ) {
			$yes[] = 'mest går og jogger (op til ' . $num( $speed ) . ' km/t)';
			$no[]  = 'vil løbe hurtigt eller lave intervaller';
		} elseif ( $speed > 0 ) {
			$yes[] = 'primært vil gå (op til ' . $num( $speed ) . ' km/t)';
			$no[]  = 'vil løbetræne';
		}
		if ( ! empty( $attrs['incline'] ) ) {
			$yes[] = 'vil kunne træne med stigning';
		} elseif ( array_key_exists( 'incline', $attrs ) ) {
			$no[] = 'vil træne med stigning';
		}
	} elseif ( 'motionscykler' === $category ) {
		if ( preg_match( '~pedaltræner|pedal ?trainer|minicykel|mini ?bike|under ?desk~u', $n ) ) {
			$yes[] = 'vil træde pedaler, mens du sidder på en almindelig stol';
			$no[]  = 'vil træne hårde konditionspas';
		} elseif ( preg_match( '~spinning|spin ?bike|indoor ?cycl|indendørscykel~u', $n ) ) {
			$yes[] = 'kan lide spinning og vil træne med høj puls derhjemme';
			$no[]  = 'vil sidde tilbagelænet med rygstøtte';
		} elseif ( preg_match( '~ryglæn|recumbent|liggecykel|siddecykel~u', $n ) ) {
			$yes[] = 'vil sidde med støtte i ryggen, mens du træder';
			$no[]  = 'vil træne stående i pedalerne';
		} elseif ( preg_match( '~air ?bike|assault|echo ?bike~u', $n ) ) {
			$yes[] = 'vil træne arme og ben på samme tid';
			$yes[] = 'kan lide korte, hårde intervaller';
			$no[]  = 'skal have en lydsvag maskine';
		} else {
			$yes[] = 'vil cykle dig i form hjemme i stuen';
		}
		if ( preg_match( '~magnetisk (modstand|bremse)|magnet-?modstand|magnetbremse|magnetsystem|magnetic resistance~u', $text ) ) {
			$yes[] = 'foretrækker magnetisk modstand, der typisk kører roligt';
		}
	} else {
		if ( preg_match( '~ski ?erg~u', $n ) ) {
			return $none;
		}
		if ( preg_match( '~crosstrainer|cross ?trainer|elliptical~u', $n ) ) {
			$yes[] = 'vil have arme og ben med i samme bevægelse';
			$yes[] = 'vil træne kondition uden de stød, der følger med løb';
		} elseif ( preg_match( '~romaskine|rower|rowing|roergometer~u', $n ) ) {
			$yes[] = 'vil træne ben, ryg og arme i samme bevægelse';
			if ( preg_match( '~vandmodstand|vand-?modstand|vandtank|water ?resistance|water ?rower|vandromaskine~u', $text ) ) {
				$yes[] = 'vil have modstand fra vand, så træk og lyd minder om rotur';
			} elseif ( preg_match( '~magnetisk (modstand|bremse)|magnet-?modstand|magnetbremse|magnetsystem|magnetic resistance~u', $text )
				&& ! preg_match( '~luftmodstand|air ?resistance|airmag~u', $text ) ) {
				$yes[] = 'foretrækker magnetisk modstand, der typisk kører roligt';
			} elseif ( preg_match( '~luftmodstand|luft-?modstand|air ?resistance~u', $text ) ) {
				$yes[] = 'vil have en modstand, der stiger, jo hårdere du trækker';
				$no[]  = 'skal have en lydsvag maskine';
			}
		} else {
			return $none;
		}
	}

	if ( ! empty( $attrs['foldable'] ) ) {
		$yes[] = 'vil kunne folde maskinen sammen efter træningen';
	}
	if ( ! empty( $attrs['max_weight'] ) && (int) $attrs['max_weight'] >= 60 && (int) $attrs['max_weight'] <= 250 ) {
		$yes[] = 'vejer højst ' . (int) $attrs['max_weight'] . ' kg';
		$no[]  = 'vejer mere end ' . (int) $attrs['max_weight'] . ' kg';
	}

	return ( ! $yes || count( $yes ) + count( $no ) < 2 ) ? $none : [ 'yes' => $yes, 'no' => $no ];
}
