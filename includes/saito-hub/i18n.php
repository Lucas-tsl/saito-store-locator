<?php
/**
 * Saito Hub — textes français.
 *
 * Les textes du hub sont en anglais dans le code, la langue de départ des
 * traductions de WordPress.org. Sur un site (ou pour un utilisateur) en
 * français, ils sont remplacés par ceux du dictionnaire ci-dessous, quel que
 * soit le plugin Saito dont la copie du hub est chargée. Une traduction déjà
 * fournie par WordPress ou une extension de traduction reste prioritaire.
 *
 * À compléter à chaque nouveau texte : tests/test-i18n.php échoue s'il en manque un.
 *
 * @package SaitoHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Remplacé par le text domain du plugin (bin/sync.sh), comme dans hub.php.
define( 'SAITO_HUB_TEXT_DOMAIN', 'saito-store-locator' );

add_filter( 'gettext', 'saito_hub_translate', 10, 3 );
/**
 * Traduit un texte du hub en français.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $text        Texte d'origine.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_hub_translate( $translation, $text, $domain ) {
	if ( SAITO_HUB_TEXT_DOMAIN !== $domain || $translation !== $text || 0 !== strpos( determine_locale(), 'fr' ) ) {
		return $translation;
	}
	$dictionary = saito_hub_dictionary_fr();
	return isset( $dictionary[ $text ] ) ? $dictionary[ $text ] : $translation;
}

/**
 * Dictionnaire anglais => français.
 *
 * @return array<string,string>
 */
function saito_hub_dictionary_fr() {
	return array(
		'Floating button: cookie consent (Google Consent Mode V2), floating cart, accessibility and product stories.' => 'Bouton flottant : consentement cookies (Google Consent Mode V2), panier flottant, accessibilité et stories produit.',
		'Questions and answers on posts, pages, products and product categories, with FAQPage schema.' => 'Questions/réponses sur les articles, pages, produits et catégories de produits, avec schéma FAQPage.',
		'Advent calendar (or any calendar with doors) linked to WooCommerce products and coupons.' => 'Calendrier de l\'Avent (ou tout calendrier à cases) relié aux produits et codes promo WooCommerce.',
		'Store map with search, indexable store pages, CSV import and Google Sheets sync.' => 'Carte des points de vente avec recherche, fiches magasin indexables, import CSV et synchronisation Google Sheets.',
		'Image, color or icon swatches for WooCommerce variations, unit price and out of stock badge.' => 'Swatches image, couleur ou icône pour les variations WooCommerce, prix à l\'unité et badge de rupture de stock.',
		'WooCommerce mini-cart: free shipping bar, recommended products and custom buttons.' => 'Mini-panier WooCommerce : barre de livraison gratuite, produits recommandés et boutons personnalisés.',
		'"AI-generated or modified" notices on posts, pages, products and images.' => 'Mentions « généré ou modifié par IA » sur les articles, pages, produits et images.',
		'Try makeup on your own face, live on camera or on a photo, then add it to the WooCommerce cart.' => 'Essayage du maquillage sur son propre visage, à la caméra ou sur une photo, puis ajout au panier WooCommerce.',
		'Dashboard' => 'Tableau de bord',
		'Documentation' => 'Documentation',
		'The Saito plugins installed on this site, and those that can be.' => 'Les plugins Saito installés sur ce site, et ceux qui peuvent l\'être.',
		'Active — version %s' => 'Actif — version %s',
		'Not installed or inactive' => 'Non installé ou inactif',
		'Settings' => 'Réglages',
		'Buy me a coffee' => 'Offrir un café',
		'View on WordPress.org' => 'Voir sur WordPress.org',
		'Saito: the additional CSS from the former Saito > Tools page has been moved to the WordPress additional CSS (Appearance > Customize > Additional CSS, or Editor > Styles).' => 'Saito : le CSS additionnel de l\'ancienne page Saito > Outils a été déplacé dans le CSS additionnel de WordPress (Apparence > Personnaliser > CSS additionnel, ou Éditeur > Styles).',
		'Saito: the additional JavaScript is no longer added to your site.' => 'Saito : le JavaScript additionnel n\'est plus ajouté à votre site.',
		'The Saito > Tools page has been removed: WordPress.org rules no longer allow plugins to store arbitrary code. Copy this code to wherever you manage your scripts (child theme, Google Tag Manager, dedicated plugin), then delete it from here.' => 'La page Saito > Outils a été retirée : les règles de WordPress.org n\'autorisent plus les plugins à enregistrer du code libre. Recopiez ce code là où vous gérez vos scripts (thème enfant, Google Tag Manager, extension dédiée), puis supprimez-le d\'ici.',
		'Former additional JavaScript' => 'Ancien JavaScript additionnel',
		'I have copied it: delete it' => 'Je l\'ai recopié : le supprimer',
		'Action not allowed.' => 'Action non autorisée.',
		'Plugin' => 'Plugin',
		'Source code' => 'Code source',
		'Notion' => 'Notion',
		'WordPress.org' => 'WordPress.org',
		'Active on this site' => 'Actif sur ce site',
		'Not installed' => 'Non installé',
		'Documentation site' => 'Site de documentation',
		'Plugin page' => 'Page du plugin',
	);
}
