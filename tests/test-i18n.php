<?php
/**
 * Textes français : chaque texte du code doit avoir sa traduction dans
 * includes/i18n.php, avec les mêmes marqueurs (%s, {amount}, balises).
 * Sans WordPress : php tests/test-i18n.php
 *
 * @package SaitoStoreLocator
 */

define( 'ABSPATH', __DIR__ . '/' );

$locale = 'fr_FR';

function add_filter() {}
function determine_locale() {
	return $GLOBALS['locale'];
}

$root = dirname( __DIR__ );
require dirname( __DIR__ ) . '/includes/i18n.php';

// Fichiers du plugin, sans les tests ni le code recopié d'ailleurs.
function saito_sl_test_files( $root, $extension, $skip ) {
	$files = array();
	foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
		$path = str_replace( '\\', '/', $file->getPathname() );
		if ( $extension === $file->getExtension() && ! preg_match( $skip, substr( $path, strlen( $root ) ) ) ) {
			$files[] = $path;
		}
	}
	return $files;
}

// Textes passés à __(), esc_html_e(), _n()... : un tableau d'un ou deux textes par appel.
function saito_sl_test_strings( $file ) {
	$functions = array( '__', '_e', 'esc_html__', 'esc_html_e', 'esc_attr__', 'esc_attr_e', '_n' );
	$tokens    = array();
	foreach ( token_get_all( file_get_contents( $file ) ) as $token ) {
		if ( ! is_array( $token ) || ! in_array( $token[0], array( T_WHITESPACE, T_COMMENT, T_DOC_COMMENT ), true ) ) {
			$tokens[] = $token;
		}
	}
	$calls = array();
	foreach ( $tokens as $i => $token ) {
		if ( ! is_array( $token ) || T_STRING !== $token[0] || ! in_array( $token[1], $functions, true ) || '(' !== ( $tokens[ $i + 1 ] ?? '' ) ) {
			continue;
		}
		$call = array();
		foreach ( '_n' === $token[1] ? array( 2, 4 ) : array( 2 ) as $offset ) {
			$argument = $tokens[ $i + $offset ] ?? null;
			if ( is_array( $argument ) && T_CONSTANT_ENCAPSED_STRING === $argument[0] ) {
				$body   = substr( $argument[1], 1, -1 );
				$call[] = "'" === $argument[1][0] ? str_replace( array( "\\'", '\\\\' ), array( "'", '\\' ), $body ) : stripcslashes( $body );
			}
		}
		// Textes de WooCommerce (domaine « woocommerce ») : traduits par WooCommerce.
		$domain = $tokens[ $i + 4 ] ?? null;
		if ( '_n' !== $token[1] && is_array( $domain ) && "'woocommerce'" === $domain[1] ) {
			continue;
		}
		if ( $call ) {
			$calls[] = $call;
		}
	}
	return $calls;
}

function saito_sl_test_placeholders( $text ) {
	preg_match_all( '#%(?:\d\$)?[sd]|\{\w+\}|<[^>]+>|\[\w+#', $text, $found );
	sort( $found[0] );
	return $found[0];
}

$skip         = '#/(includes/saito-hub|tests|vendor|node_modules|build)/#';
$dictionary   = saito_sl_dictionary_fr();
$failures     = array();
$used         = array();
$plural_pairs = array();
$js_checked   = 0;

foreach ( saito_sl_test_files( $root, 'php', $skip ) as $file ) {
	foreach ( saito_sl_test_strings( $file ) as $call ) {
		foreach ( $call as $string ) {
			$used[ $string ] = true;
		}
		if ( 2 === count( $call ) ) {
			$plural_pairs[] = $call;
		}
	}
}

// Textes des scripts (wp.i18n) : la liste de saito_sl_script_strings() doit les couvrir.
$script_strings = saito_sl_script_strings();
foreach ( saito_sl_test_files( $root, 'js', $skip ) as $file ) {
	$source = file_get_contents( $file );
	$quoted = "'((?:[^'\\\\]|\\\\.)*)'";
	preg_match_all( '#\b__\(\s*' . $quoted . '\s*,\s*\'saito-store-locator\'#', $source, $simple, PREG_SET_ORDER );
	preg_match_all( '#\b_n\(\s*' . $quoted . '\s*,\s*' . $quoted . '#', $source, $plurals, PREG_SET_ORDER );
	foreach ( array_merge( $simple, $plurals ) as $match ) {
		$single = stripslashes( $match[1] );
		$plural = isset( $match[2] ) ? stripslashes( $match[2] ) : '';
		++$js_checked;
		if ( ! isset( $script_strings[ $single ] ) || $script_strings[ $single ] !== $plural ) {
			$failures[] = 'script, texte absent de la liste : ' . $single;
		}
		$used[ $single ] = true;
		$used[ $plural ] = true;
	}
}
foreach ( array_diff( array_keys( $script_strings ), array_keys( $used ) ) as $string ) {
	$failures[] = 'script, texte plus utilisé : ' . $string;
}
if ( ! $js_checked ) {
	$failures[] = 'aucun texte trouvé dans les scripts';
}

// Description du plugin : WordPress la traduit sur la page Extensions.
preg_match( '/^[ *]*Description:\s*(.+?)\s*$/m', file_get_contents( $root . '/saito-store-locator.php' ), $header );
$used[ $header[1] ] = true;

unset( $used[''] );
foreach ( array_keys( $used ) as $string ) {
	if ( ! isset( $dictionary[ $string ] ) ) {
		$failures[] = 'sans traduction : ' . $string;
	}
}
foreach ( $dictionary as $english => $french ) {
	if ( ! isset( $used[ $english ] ) ) {
		$failures[] = 'plus utilisé dans le code : ' . $english;
	}
	if ( saito_sl_test_placeholders( $french ) !== saito_sl_test_placeholders( $english ) ) {
		$failures[] = 'marqueurs différents : ' . $english;
	}
}

// Le filtre ne traduit qu'en français, que ce text domain, et laisse passer une autre traduction.
$english = array_key_first( array_diff_assoc( $dictionary, array_combine( array_keys( $dictionary ), array_keys( $dictionary ) ) ) );
$french  = $dictionary[ $english ];
$cases   = array(
	array( 'en_US', $english, 'saito-store-locator', $english ),
	array( 'fr_FR', $english, 'saito-store-locator', $french ),
	array( 'fr_CA', $english, 'saito-store-locator', $french ),
	array( 'de_DE', $english, 'saito-store-locator', $english ),
	array( 'fr_FR', $english, 'autre-domaine', $english ),
	array( 'fr_FR', 'Autre traduction', 'saito-store-locator', 'Autre traduction' ),
);
foreach ( $cases as $case ) {
	$locale = $case[0];
	if ( saito_sl_translate( $case[1], $english, $case[2] ) !== $case[3] ) {
		$failures[] = 'filtre : ' . implode( ' | ', $case );
	}
}

$locale = 'fr_FR';
foreach ( array( 0 => 'singulier', 1 => 'singulier', 2 => 'pluriel' ) as $number => $form ) {
	foreach ( $plural_pairs as $pair ) {
		$source   = $number < 2 ? $pair[0] : $pair[1];
		$expected = $dictionary[ $source ] ?? null;
		if ( saito_sl_translate_plural( $source, $pair[0], $pair[1], $number, 'saito-store-locator' ) !== $expected ) {
			$failures[] = "$form attendu pour $number : " . $pair[0];
		}
	}
}

// Hors du français, la forme choisie par WordPress ne change pas : « 0 items » en anglais.
foreach ( array( 'en_US', 'de_DE' ) as $locale ) {
	foreach ( $plural_pairs as $pair ) {
		foreach ( array( $pair[1], $pair[0], $pair[1] ) as $number => $source ) {
			if ( saito_sl_translate_plural( $source, $pair[0], $pair[1], $number, 'saito-store-locator' ) !== $source ) {
				$failures[] = "$locale, forme modifiée pour $number : " . $pair[0];
			}
		}
	}
}

if ( $failures ) {
	fwrite( STDERR, implode( "\n", $failures ) . "\n\n" . count( $failures ) . " échec(s).\n" );
	exit( 1 );
}
echo 'OK : ' . count( $used ) . " textes traduits en français.\n";
