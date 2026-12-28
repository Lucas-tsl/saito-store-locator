<?php
/**
 * Géocodage : seules les vraies réponses du service sont gardées en mémoire.
 *
 * @package SaitoStoreLocator
 */

require __DIR__ . '/bootstrap.php';

$GLOBALS['saito_sl_test_transients'] = array();
$GLOBALS['saito_sl_test_http']       = array( 200, '' );
$GLOBALS['saito_sl_test_calls']      = 0;

function get_transient( $key ) {
	return array_key_exists( $key, $GLOBALS['saito_sl_test_transients'] ) ? $GLOBALS['saito_sl_test_transients'][ $key ] : false;
}
function set_transient( $key, $value ) {
	$GLOBALS['saito_sl_test_transients'][ $key ] = $value;
	return true;
}
function wp_safe_remote_get() {
	++$GLOBALS['saito_sl_test_calls'];
	return $GLOBALS['saito_sl_test_http'];
}
function is_wp_error( $value ) {
	return null === $value;
}
function wp_remote_retrieve_response_code( $response ) {
	return $response[0];
}
function wp_remote_retrieve_body( $response ) {
	return $response[1];
}

/**
 * Géocode une adresse avec une réponse simulée du service.
 *
 * @param string     $address  Adresse.
 * @param array|null $response Code et corps HTTP, null pour une erreur réseau.
 * @return array Résultat et nombre d'appels au service.
 */
function saito_sl_test_geocode( $address, $response ) {
	$GLOBALS['saito_sl_test_http']  = $response;
	$GLOBALS['saito_sl_test_calls'] = 0;
	$result                         = saito_sl_geocode( $address );
	return array( $result, $GLOBALS['saito_sl_test_calls'] );
}

$ok    = array( 200, '{"features":[{"geometry":{"coordinates":[2.35,48.85]},"properties":{"score":0.9}}]}' );
$empty = array( 200, '{"features":[]}' );
$paris = array( 48.85, 2.35 );

$failures = array(
	'service saturé (429)' => array( 429, '' ),
	'panne (500)'          => array( 500, '' ),
	'réponse illisible'    => array( 200, '<html>maintenance</html>' ),
	'erreur réseau'        => null,
);
foreach ( $failures as $label => $response ) {
	saito_sl_assert( $label . ' : pas de position', array( null, 1 ), saito_sl_test_geocode( $label, $response ) );
	saito_sl_assert( $label . ' : redemandé ensuite', array( $paris, 1 ), saito_sl_test_geocode( $label, $ok ) );
}

saito_sl_assert( 'position trouvée gardée en mémoire', array( $paris, 0 ), saito_sl_test_geocode( 'panne (500)', $empty ) );
saito_sl_assert( 'adresse inconnue : pas de position', array( null, 1 ), saito_sl_test_geocode( 'Nulle part', $empty ) );
saito_sl_assert( 'adresse inconnue gardée en mémoire', array( null, 0 ), saito_sl_test_geocode( 'Nulle part', $ok ) );

$GLOBALS['saito_sl_test_transients'][ 'saito_sl_geo_' . md5( 'ancienne' ) ] = array();
saito_sl_assert( 'ancien « introuvable » (avant 1.0.3) redemandé', array( $paris, 1 ), saito_sl_test_geocode( 'ancienne', $ok ) );

saito_sl_done();
