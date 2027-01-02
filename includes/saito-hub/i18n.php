<?php
/**
 * Saito Hub — textes anglais.
 *
 * Les textes du hub sont en français dans le code. Sur un site (ou pour un
 * utilisateur) en anglais, ils sont remplacés par ceux du dictionnaire
 * ci-dessous, quel que soit le plugin Saito dont la copie du hub est chargée.
 * Une traduction déjà fournie par WordPress ou une extension de traduction
 * reste prioritaire.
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
 * Traduit un texte du hub en anglais.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $text        Texte d'origine.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_hub_translate( $translation, $text, $domain ) {
	if ( SAITO_HUB_TEXT_DOMAIN !== $domain || $translation !== $text || 0 !== strpos( determine_locale(), 'en' ) ) {
		return $translation;
	}
	$dictionary = saito_hub_dictionary_en();
	return isset( $dictionary[ $text ] ) ? $dictionary[ $text ] : $translation;
}

/**
 * Dictionnaire français => anglais.
 *
 * @return array<string,string>
 */
function saito_hub_dictionary_en() {
	return array(
		'Bouton flottant : consentement cookies (Google Consent Mode V2), panier flottant, accessibilité et stories produit.' => 'Floating button: cookie consent (Google Consent Mode V2), floating cart, accessibility and product stories.',
		'Questions/réponses sur les articles, pages, produits et catégories de produits, avec schéma FAQPage.' => 'Questions and answers on posts, pages, products and product categories, with FAQPage schema.',
		'Calendrier de l\'Avent (ou tout calendrier à cases) relié aux produits et codes promo WooCommerce.' => 'Advent calendar (or any calendar with doors) linked to WooCommerce products and coupons.',
		'Carte des points de vente avec recherche, fiches magasin indexables, import CSV et synchronisation Google Sheets.' => 'Store map with search, indexable store pages, CSV import and Google Sheets sync.',
		'Swatches image, couleur ou icône pour les variations WooCommerce, prix à l\'unité et badge de rupture de stock.' => 'Image, color or icon swatches for WooCommerce variations, unit price and out of stock badge.',
		'Mini-panier WooCommerce : barre de livraison gratuite, produits recommandés et boutons personnalisés.' => 'WooCommerce mini-cart: free shipping bar, recommended products and custom buttons.',
		'Mentions « généré ou modifié par IA » sur les articles, pages, produits et images.' => '"AI-generated or modified" notices on posts, pages, products and images.',
		'Essayage du maquillage sur son propre visage, à la caméra ou sur une photo, puis ajout au panier WooCommerce.' => 'Try makeup on your own face, live on camera or on a photo, then add it to the WooCommerce cart.',
		'Tableau de bord' => 'Dashboard',
		'Documentation' => 'Documentation',
		'Les plugins Saito installés sur ce site, et ceux qui peuvent l\'être.' => 'The Saito plugins installed on this site, and those that can be.',
		'Actif — version %s' => 'Active — version %s',
		'Non installé ou inactif' => 'Not installed or inactive',
		'Réglages' => 'Settings',
		'Offrir un café' => 'Buy me a coffee',
		'Voir sur WordPress.org' => 'View on WordPress.org',
		'Saito : le CSS additionnel de l\'ancienne page Saito > Outils a été déplacé dans le CSS additionnel de WordPress (Apparence > Personnaliser > CSS additionnel, ou Éditeur > Styles).' => 'Saito: the additional CSS from the former Saito > Tools page has been moved to the WordPress additional CSS (Appearance > Customize > Additional CSS, or Editor > Styles).',
		'Saito : le JavaScript additionnel n\'est plus ajouté à votre site.' => 'Saito: the additional JavaScript is no longer added to your site.',
		'La page Saito > Outils a été retirée : les règles de WordPress.org n\'autorisent plus les plugins à enregistrer du code libre. Recopiez ce code là où vous gérez vos scripts (thème enfant, Google Tag Manager, extension dédiée), puis supprimez-le d\'ici.' => 'The Saito > Tools page has been removed: WordPress.org rules no longer allow plugins to store arbitrary code. Copy this code to wherever you manage your scripts (child theme, Google Tag Manager, dedicated plugin), then delete it from here.',
		'Ancien JavaScript additionnel' => 'Former additional JavaScript',
		'Je l\'ai recopié : le supprimer' => 'I have copied it: delete it',
		'Action non autorisée.' => 'Action not allowed.',
		'Plugin' => 'Plugin',
		'Code source' => 'Source code',
		'Notion' => 'Notion',
		'WordPress.org' => 'WordPress.org',
		'Actif sur ce site' => 'Active on this site',
		'Non installé' => 'Not installed',
		'Site de documentation' => 'Documentation site',
		'Page du plugin' => 'Plugin page',
	);
}
