<?php
/**
 * Textes français. Les textes du code sont en anglais, la langue de départ des
 * traductions de WordPress.org : sur un site (ou pour un utilisateur) en
 * français, ils sont remplacés par ceux du dictionnaire ci-dessous. Une
 * traduction déjà fournie par WordPress ou une extension de traduction reste
 * prioritaire.
 *
 * À compléter à chaque nouveau texte : tests/test-i18n.php échoue s'il en manque un.
 *
 * @package SaitoStoreLocator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * La langue affichée est-elle le français ? Dans l'administration, c'est celle du
 * profil de l'utilisateur ; sur le site, celle du site (WPML et Polylang compris).
 *
 * @return bool
 */
function saito_sl_is_french() {
	return 0 === strpos( determine_locale(), 'fr' );
}

add_filter( 'gettext', 'saito_sl_translate', 10, 3 );
/**
 * Traduit un texte du plugin.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $text        Texte d'origine.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_sl_translate( $translation, $text, $domain ) {
	if ( 'saito-store-locator' !== $domain || $translation !== $text || ! saito_sl_is_french() ) {
		return $translation;
	}
	$dictionary = saito_sl_dictionary_fr();
	return isset( $dictionary[ $text ] ) ? $dictionary[ $text ] : $translation;
}

add_filter( 'ngettext', 'saito_sl_translate_plural', 10, 5 );
/**
 * Traduit un texte au singulier ou au pluriel. En français, 0 et 1 sont au
 * singulier ; dans les autres langues, WordPress a déjà choisi la bonne forme.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $single      Singulier d'origine.
 * @param string $plural      Pluriel d'origine.
 * @param int    $number      Nombre.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_sl_translate_plural( $translation, $single, $plural, $number, $domain ) {
	if ( 'saito-store-locator' !== $domain || ! in_array( $translation, array( $single, $plural ), true ) || ! saito_sl_is_french() ) {
		return $translation;
	}
	$text = abs( (int) $number ) < 2 ? $single : $plural;
	return saito_sl_translate( $text, $text, $domain );
}

/**
 * Donne ses textes français à un script qui utilise wp.i18n.
 *
 * @param string $handle Script déjà enregistré, dépendant de wp-i18n.
 */
function saito_sl_translate_script( $handle ) {
	// Un fichier de traduction de WordPress reste prioritaire.
	if ( ! saito_sl_is_french() || load_script_textdomain( $handle, 'saito-store-locator' ) ) {
		return;
	}
	$dictionary = saito_sl_dictionary_fr();
	$data       = array(
		'' => array(
			'domain'       => 'saito-store-locator',
			'lang'         => 'fr',
			'plural_forms' => 'nplurals=2; plural=(n > 1);',
		),
	);
	foreach ( saito_sl_script_strings() as $single => $plural ) {
		$data[ $single ] = array( $dictionary[ $single ] );
		if ( '' !== $plural ) {
			$data[ $single ][] = $dictionary[ $plural ];
		}
	}
	wp_add_inline_script( $handle, 'wp.i18n.setLocaleData( ' . wp_json_encode( $data, JSON_HEX_TAG ) . ', "saito-store-locator" );', 'before' );
}

/**
 * Textes utilisés par les scripts.
 *
 * @return array<string,string> Texte (ou singulier) => pluriel, vide s'il n'y en a pas.
 */
function saito_sl_script_strings() {
	return array(
		'Others' => '',
		'Open · closes at %s' => '',
		'Closed · opens at %s' => '',
		'Closed · opens tomorrow at %s' => '',
		'Closed · opens %1$s at %2$s' => '',
		'Closed' => '',
		'GET DIRECTIONS' => '',
		'Get directions: choose the directions app to %s' => '',
		'Directions with' => '',
		'Directions to %1$s with %2$s (new tab)' => '',
		'Zoom in' => '',
		'Zoom out' => '',
		'%d stores' => '',
		'Use ⌘ + scroll to zoom the map' => '',
		'Use Ctrl + scroll to zoom the map' => '',
		'Use two fingers to move the map' => '',
		'List (%d)' => '',
		'List' => '',
		'Stores' => '',
		'All' => '',
		'No stores match these filters.' => '',
		'Unable to load the store list. Please try again later.' => '',
		'View store' => '',
		'View %s' => '',
		'No stores are available at the moment.' => '',
		'near you' => '',
		'near %s' => '',
		'Your last search: %s' => '',
		'%s (show on map)' => '',
		'See more stores' => '',
		'Search this area' => '',
		'this area' => '',
		'in this area' => '',
		'No stores in this area. Zoom out or move the map.' => '',
		'%d displayed.' => '',
		'%s away' => '',
		'Address' => '',
		'Phone' => '',
		'Opening hours' => '',
		'Services' => '',
		'Website' => '',
		'%1$s: address, opening hours and phone number – %2$s' => '',
		'Search is temporarily unavailable.' => '',
		'No results. Try a postcode or a nearby city.' => '',
		'Store · %s' => '',
		'Finding your location…' => '',
		'Your location' => '',
		'You are here!' => '',
		'your location' => '',
		'Location access was denied. Enter your city or postcode above.' => '',
		'Your location could not be determined. Enter your city or postcode above.' => '',
		'%d store' => '%d stores',
		'%d store matches these filters.' => '%d stores match these filters.',
		'The store nearest to your location.' => 'The %d stores nearest to your location.',
		'The store nearest to %2$s.' => 'The %1$d stores nearest to %2$s.',
		'%d store displayed.' => '%d stores displayed.',
		'%d store in this area.' => '%d stores in this area.',
		'Apple Maps' => '',
	);
}

/**
 * Dictionnaire anglais => français.
 *
 * @return array<string,string>
 */
function saito_sl_dictionary_fr() {
	return array(
		'Stores' => 'Points de vente',
		'General' => 'Général',
		'Settings' => 'Paramètres',
		'Store tabs' => 'Onglets des points de vente',
		'The map uses OpenStreetMap tiles, intended for moderate use. For a high-traffic site, enter a MapTiler key (free plan available).' => 'La carte utilise les tuiles d\'OpenStreetMap, prévues pour un usage modéré. Pour un site très fréquenté, renseignez une clé MapTiler (offre gratuite disponible).',
		'The last automatic sync failed:' => 'Échec de la dernière synchronisation automatique :',
		'You do not have sufficient permissions to perform this action.' => 'Vous n\'avez pas les droits suffisants pour effectuer cette action.',
		'Choose a CSV file before clicking "Analyze file".' => 'Choisissez un fichier CSV avant de cliquer sur « Analyser le fichier ».',
		'The file could not be uploaded (code ' => 'Le fichier n\'a pas pu être envoyé (code ',
		'The file is not in CSV format.' => 'Le fichier n\'est pas au format CSV.',
		'The file is larger than 5 MB.' => 'Le fichier dépasse 5 Mo.',
		'The analysis has expired: start the import again.' => 'L\'analyse a expiré : relancez l\'import.',
		'This import contains a blocking error and cannot be applied.' => 'Cet import contient une erreur bloquante et ne peut pas être appliqué.',
		'%d stores are now live. The previous list has been backed up.' => '%d magasins sont maintenant en ligne. L\'ancienne liste a été sauvegardée.',
		'Import canceled: the live list has not been changed.' => 'Import annulé : la liste en ligne n\'a pas été modifiée.',
		'The backup has been restored. The list it replaced has also been backed up.' => 'La sauvegarde a été restaurée. La liste remplacée a elle-même été sauvegardée.',
		'%1$s at %2$s' => '%1$s à %2$s',
		'CSV import' => 'import CSV',
		'Google Sheets sync' => 'synchronisation Google Sheets',
		'backup restore' => 'restauration d\'une sauvegarde',
		'<strong>%s</strong> store live' => '<strong>%s</strong> magasin en ligne',
		'<strong>%s</strong> stores live' => '<strong>%s</strong> magasins en ligne',
		'Last updated on %1$s (%2$s).' => 'Dernière mise à jour le %1$s (%2$s).',
		'Last updated on %s.' => 'Dernière mise à jour le %s.',
		'Download the list as CSV' => 'Télécharger la liste en CSV',
		'Sync with Google Sheets' => 'Synchroniser avec Google Sheets',
		'Fetches the store sheet directly, with no manual download. A report is displayed before anything goes live.' => 'Récupère directement la feuille des magasins, sans téléchargement manuel. Un rapport s\'affiche avant toute mise en ligne.',
		'Last sync on %1$s: %2$s' => 'Dernière synchronisation le %1$s : %2$s',
		'Daily automatic sync enabled. Next one on %s.' => 'Synchronisation automatique quotidienne activée — prochaine le %s.',
		'Daily automatic sync enabled.' => 'Synchronisation automatique quotidienne activée.',
		'Sync now' => 'Synchroniser maintenant',
		'Enter the sheet address in the <a href="%s">settings</a> to update stores in one click, or even automatically every day.' => 'Renseignez l\'adresse de la feuille dans les <a href="%s">paramètres</a> pour mettre à jour les magasins en un clic, voire automatiquement chaque jour.',
		'Import a CSV file' => 'Importer un fichier CSV',
		'Open the store spreadsheet and make your additions/changes. <strong>Never change the first row</strong> (column names).' => 'Ouvrez le tableur des magasins et faites vos ajouts/modifications. <strong>Ne modifiez jamais la 1ère ligne</strong> (noms des colonnes).',
		'Export it as CSV (Google Sheets: File > Download > Comma-separated values).' => 'Exportez-le au format CSV (Google Sheets : Fichier > Télécharger > Valeurs séparées par des virgules).',
		'Choose this file below, then click "Analyze file".' => 'Choisissez ce fichier ci-dessous puis cliquez sur « Analyser le fichier ».',
		'Check the report, then confirm to go live.' => 'Vérifiez le rapport, puis validez la mise en ligne.',
		'Recognized columns: id_store, active, name, address1, address2, postcode, city, country, phone, website, latitude, longitude, icone (values "signature" or "rouge"), enseigne, services (separated by commas), horaires (e.g. "Lundi-Samedi 10h-19h ; Dimanche fermé"). If the latitude/longitude of a store in France is empty, it is calculated from the address.' => 'Colonnes reconnues : id_store, active, name, address1, address2, postcode, city, country, phone, website, latitude, longitude, icone (valeurs « signature » ou « rouge »), enseigne, services (séparés par des virgules), horaires (ex. « Lundi-Samedi 10h-19h ; Dimanche fermé »). Si la latitude/longitude d\'un magasin français est vide, elle est calculée à partir de l\'adresse.',
		'Analyze file' => 'Analyser le fichier',
		'Integration' => 'Intégration',
		'Add the <code>[saito_store_locator]</code> shortcode to a page. Options: <code>[saito_store_locator results="6"]</code> to display 6 stores instead of %d.' => 'Ajoutez le shortcode <code>[saito_store_locator]</code> dans une page. Options : <code>[saito_store_locator results="6"]</code> pour afficher 6 magasins au lieu de %d.',
		'The <code>[saito_store_locator_list]</code> shortcode displays the full list of stores in HTML, by country and city (useful for SEO).' => 'Le shortcode <code>[saito_store_locator_list]</code> affiche la liste complète des magasins en HTML, par pays et par ville (utile pour le référencement).',
		'Import report: %s' => 'Rapport d\'import — %s',
		'The live list has not been changed.' => 'La liste en ligne n\'a pas été modifiée.',
		'<strong>%d</strong> stores ready to go live' => '<strong>%d</strong> magasins prêts à être mis en ligne',
		'<strong>%d</strong> inactive (active column ≠ 1), not displayed' => '<strong>%d</strong> inactifs (colonne active ≠ 1), non affichés',
		'<strong>%d</strong> rows skipped' => '<strong>%d</strong> lignes ignorées',
		'<strong>%d</strong> positions calculated from the address' => '<strong>%d</strong> positions calculées depuis l\'adresse',
		'Warning: this file contains %1$d stores compared with %2$d currently live. Check that it is complete before confirming.' => 'Attention : ce fichier contient %1$d magasins contre %2$d actuellement en ligne. Vérifiez qu\'il est complet avant de valider.',
		'Details (%d)' => 'Détail (%d)',
		'Row' => 'Ligne',
		'Store' => 'Magasin',
		'Issue' => 'Problème',
		'Preview (%1$d of %2$d)' => 'Aperçu (%1$d sur %2$d)',
		'Name' => 'Nom',
		'Address' => 'Adresse',
		'Country' => 'Pays',
		'Position' => 'Position',
		'Publish the %d valid stores' => 'Mettre en ligne les %d magasins valides',
		'Publish the %d stores' => 'Mettre en ligne les %d magasins',
		'Cancel' => 'Annuler',
		'Backups' => 'Sauvegardes',
		'No backups yet. The live list is backed up automatically before each import (last %d versions kept).' => 'Aucune sauvegarde pour l\'instant. La liste en ligne est sauvegardée automatiquement avant chaque import (%d dernières versions conservées).',
		'Replaced on' => 'Remplacée le',
		'Restore this version' => 'Restaurer cette version',
		'Replace the live list with this backup?' => 'Remplacer la liste en ligne par cette sauvegarde ?',
		'Map' => 'Carte',
		'MapTiler API key (optional)' => 'Clé API MapTiler (facultative)',
		'Without a key, the map uses OpenStreetMap tiles. With a key (free account on maptiler.com), it uses MapTiler tiles, suited to high-traffic sites. The key is publicly visible in the site\'s pages (this is normal for a map): restrict it to your domain in your MapTiler account (Account > API keys > Allowed HTTP origins).' => 'Sans clé, la carte utilise les tuiles d\'OpenStreetMap. Avec une clé (compte gratuit sur maptiler.com), elle utilise celles de MapTiler, adaptées aux sites très fréquentés. La clé est visible publiquement dans les pages du site (c\'est normal pour une carte) : limitez-la à votre domaine dans votre compte MapTiler (Account > API keys > Allowed HTTP origins).',
		'Theme' => 'Thème',
		'Light: white background, black text (recommended)' => 'Clair : fond blanc, texte noir (recommandé)',
		'Dark: black background, white text' => 'Sombre : fond noir, texte blanc',
		'The store locator only uses black, white and grays: buttons and markers follow the theme. The light theme uses your site\'s font and blends into the page. Can be changed page by page: <code>[saito_store_locator theme="dark"]</code>.' => 'Le store locator n\'utilise que du noir, du blanc et des gris : boutons et marqueurs suivent le thème. Le thème clair reprend la police de votre site et se fond dans la page. Modifiable page par page : <code>[saito_store_locator theme="dark"]</code>.',
		'Stores displayed after a search' => 'Magasins affichés après une recherche',
		'Filters' => 'Filtres',
		'Filters by chain and service' => 'Filtres par enseigne et service',
		'Display the filters above the map' => 'Afficher les filtres au-dessus de la carte',
		'Chains' => 'Enseignes',
		'One chain per line. A store whose name starts with a chain is linked to it (e.g. "MAISON DUPONT PESSAC" → Maison Dupont). The others are grouped under "Others". An <code>enseigne</code> column in the file takes priority. Services come from the <code>services</code> column (separated by commas).' => 'Une enseigne par ligne. Un magasin dont le nom commence par une enseigne lui est rattaché (ex. « MAISON DUPONT PESSAC » → Maison Dupont). Les autres sont regroupés dans « Autres ». Une colonne <code>enseigne</code> dans le fichier est prioritaire. Les services viennent de la colonne <code>services</code> (séparés par des virgules).',
		'Featured stores' => 'Magasins mis en avant',
		'Personalized advice' => 'Conseil personnalisé',
		'Stores whose <code>icone</code> column is set to "signature" have a distinct marker. Enter the service they offer here: it is added to their page and to the filters. Leave empty to display only the marker.' => 'Les magasins dont la colonne <code>icone</code> vaut « signature » ont un marqueur distinct. Indiquez ici le service qu\'ils proposent : il est ajouté à leur fiche et aux filtres. Laisser vide pour n\'afficher que le marqueur.',
		'Google Sheets' => 'Google Sheets',
		'Sheet address' => 'Adresse de la feuille',
		'Simply paste the sheet address (copied from the browser). It must be shared for viewing: Share > General access > "Anyone with the link". The tab used is the one shown in the address (gid).' => 'Collez simplement l\'adresse de la feuille (copiée depuis le navigateur). Elle doit être partagée en lecture : Partager > Accès général > « Tous les utilisateurs disposant du lien ». L\'onglet utilisé est celui affiché dans l\'adresse (gid).',
		'Automatic sync' => 'Synchronisation automatique',
		'Update stores from the sheet every day' => 'Mettre à jour les magasins chaque jour depuis la feuille',
		'For safety, the automatic update is blocked if the sheet contains fewer than half of the stores currently live.' => 'Par sécurité, la mise à jour automatique est bloquée si la feuille contient moins de la moitié des magasins actuellement en ligne.',
		'Alert email' => 'E-mail d\'alerte',
		'Notified if the automatic sync fails (sheet unreachable, columns changed, sheet emptied…). At most one email per day. Leave empty to receive no alerts.' => 'Prévenu si la synchronisation automatique échoue (feuille inaccessible, colonnes modifiées, feuille vidée…). Au plus un e-mail par jour. Laisser vide pour ne pas être alerté.',
		'SEO' => 'Référencement',
		'Structured data' => 'Données structurées',
		'Describe the stores to search engines (JSON-LD schema.org/Store) on the store locator page' => 'Décrire les magasins aux moteurs de recherche (JSON-LD schema.org/Store) sur la page du store locator',
		'Brand sold' => 'Marque vendue',
		'Each retailer is declared to search engines as selling this brand\'s products (schema.org offer): this is what makes it possible to answer "where to buy %s near me". Empty: site name.' => 'Chaque revendeur est déclaré aux moteurs de recherche comme vendant les produits de cette marque (offre schema.org) : c\'est ce qui permet de répondre à « où acheter %s près de chez moi ». Vide : nom du site.',
		'Save' => 'Enregistrer',
		'OpenStreetMap contributors' => 'les contributeurs OpenStreetMap',
		'Others' => 'Autres',
		'Find a store' => 'Trouver un point de vente',
		'City, postcode or store name' => 'Ville, code postal ou nom d\'un magasin',
		'Suggestions' => 'Suggestions',
		'Near me' => 'Autour de moi',
		'Display' => 'Affichage',
		'List' => 'Liste',
		'Filter stores' => 'Filtrer les points de vente',
		'Store map' => 'Carte des points de vente',
		'Store list' => 'Liste des points de vente',
		'Hide the list' => 'Masquer la liste',
		'Enter your city or use "Near me" to find the nearest stores.' => 'Saisissez votre ville ou utilisez « Autour de moi » pour trouver les points de vente les plus proches.',
		'Nearest stores' => 'Points de vente les plus proches',
		'Show the list' => 'Afficher la liste',
		'Close store details' => 'Fermer la fiche',
		'Enable JavaScript to display the store map.' => 'Activez JavaScript pour afficher la carte des points de vente.',
		'Get directions: choose the directions app to %s' => 'J\'y vais : choisir l\'application d\'itinéraire vers %s',
		'GET DIRECTIONS' => 'J\'Y VAIS',
		'Directions with' => 'Itinéraire avec',
		'Directions to %1$s with %2$s (new tab)' => 'Itinéraire vers %1$s avec %2$s (nouvel onglet)',
		'Phone' => 'Téléphone',
		'Opening hours' => 'Horaires',
		'Closed' => 'Fermé',
		'Services' => 'Services',
		'Website' => 'Site web',
		'%s stores' => 'Points de vente %s',
		'The file is empty.' => 'Le fichier est vide.',
		'The content received is a web page, not a CSV: check that the Google Sheets sheet is shared for viewing ("Anyone with the link").' => 'Le contenu reçu est une page web et non un CSV : vérifiez que la feuille Google Sheets est partagée en lecture (« Tous les utilisateurs disposant du lien »).',
		'Unable to read the header row.' => 'Impossible de lire la ligne d\'en-tête.',
		'Required columns missing from the first row: %s. The first row of the file must not be changed.' => 'Colonnes obligatoires absentes de la 1ère ligne : %s. La première ligne du fichier ne doit pas être modifiée.',
		'Row skipped: more columns than the header (extra comma or quotation mark?).' => 'Ligne ignorée : plus de colonnes que l\'en-tête (virgule ou guillemet en trop ?).',
		'Row skipped: store name missing.' => 'Ligne ignorée : nom du magasin manquant.',
		'Opening hours displayed as is (format not recognized for the "Open now" calculation): ' => 'Horaires affichés tels quels (format non reconnu pour le calcul « Ouvert maintenant ») : ',
		'Row skipped: coordinates missing or invalid, and address could not be found automatically.' => 'Ligne ignorée : coordonnées manquantes ou invalides, et adresse introuvable automatiquement.',
		'Row skipped: coordinates missing or invalid (automatic geocoding only available for France).' => 'Ligne ignorée : coordonnées manquantes ou invalides (géocodage automatique disponible uniquement pour la France).',
		'Coordinates calculated automatically from the address (%1$s, %2$s): check the position on the map.' => 'Coordonnées calculées automatiquement à partir de l\'adresse (%1$s, %2$s) : vérifiez la position sur la carte.',
		'Row skipped: duplicate of row ' => 'Ligne ignorée : doublon de la ligne ',
		'Postcode or city missing: the store will not be found when searching for its town.' => 'Code postal ou ville manquant : le magasin ne sera pas trouvé par la recherche sur sa commune.',
		'No valid stores in the file.' => 'Aucun magasin valide dans le fichier.',
		'%s: address, opening hours and phone number' => '%s : adresse, horaires et téléphone',
		'Opening hours: %s.' => 'Horaires : %s.',
		'Phone: %s.' => 'Tél. %s.',
		'%s retailer: directions and practical information.' => 'Revendeur %s : itinéraire et informations pratiques.',
		'The Google Sheets address must be a valid https URL.' => 'L\'adresse de la feuille Google Sheets doit être une URL https valide.',
		'The alert email address is not valid.' => 'L\'adresse e-mail d\'alerte n\'est pas valide.',
		'No valid stores: the current list has been kept.' => 'Aucun magasin valide : la liste actuelle a été conservée.',
		'Unable to encode the stores as JSON.' => 'Impossible d\'encoder les magasins en JSON.',
		'Unable to back up the current list: import canceled.' => 'Impossible de sauvegarder la liste actuelle : import annulé.',
		'Unable to write the stores file (write permissions on wp-content/uploads?).' => 'Impossible d\'écrire le fichier des magasins (droits d\'écriture sur wp-content/uploads ?).',
		'Invalid backup.' => 'Sauvegarde invalide.',
		'This backup cannot be found or is empty.' => 'Cette sauvegarde est introuvable ou vide.',
		'Monday' => 'Lundi',
		'Tuesday' => 'Mardi',
		'Wednesday' => 'Mercredi',
		'Thursday' => 'Jeudi',
		'Friday' => 'Vendredi',
		'Saturday' => 'Samedi',
		'Sunday' => 'Dimanche',
		'No Google Sheets sheet is configured (Settings tab).' => 'Aucune feuille Google Sheets n\'est configurée (onglet Paramètres).',
		'Unable to reach the Google Sheets sheet: ' => 'Impossible de joindre la feuille Google Sheets : ',
		'Check that the sheet is shared for viewing ("Anyone with the link").' => 'Vérifiez que la feuille est partagée en lecture (« Tous les utilisateurs disposant du lien »).',
		'The Google Sheets sheet responded with code %d.' => 'La feuille Google Sheets a répondu avec le code %d.',
		'[%s] Store sync failed' => '[%s] Échec de la synchronisation des magasins',
		'The automatic update of stores from the Google Sheets sheet failed.' => 'La mise à jour automatique des magasins depuis la feuille Google Sheets a échoué.',
		'Reason: %s' => 'Raison : %s',
		'The list currently live has not been changed.' => 'La liste actuellement en ligne n\'a pas été modifiée.',
		'View details and run the sync again: %s' => 'Voir le détail et relancer la synchronisation : %s',
		'You will receive at most one alert per day while the problem persists.' => 'Vous recevrez au plus une alerte par jour tant que le problème persiste.',
		'The current list has been kept.' => 'La liste actuelle a été conservée.',
		'The sheet now contains only %1$d valid stores compared with %2$d currently: automatic sync blocked for safety. Check the sheet, then click "Sync now" to confirm manually.' => 'La feuille ne contient plus que %1$d magasins valides contre %2$d actuellement : synchronisation automatique bloquée par sécurité. Vérifiez la feuille puis lancez « Synchroniser maintenant » pour valider manuellement.',
		'%1$d stores imported, %2$d rows skipped (click "Sync now" to see the details).' => '%1$d magasins importés, %2$d lignes ignorées (lancez « Synchroniser maintenant » pour voir le détail).',
		'%d stores imported.' => '%d magasins importés.',
		'Open · closes at %s' => 'Ouvert · ferme à %s',
		'Closed · opens at %s' => 'Fermé · ouvre à %s',
		'Closed · opens tomorrow at %s' => 'Fermé · ouvre demain à %s',
		'Closed · opens %1$s at %2$s' => 'Fermé · ouvre %1$s à %2$s',
		'Zoom in' => 'Zoomer',
		'Zoom out' => 'Dézoomer',
		'%d stores' => '%d points de vente',
		'Use ⌘ + scroll to zoom the map' => 'Utilisez ⌘ + molette pour zoomer sur la carte',
		'Use Ctrl + scroll to zoom the map' => 'Utilisez Ctrl + molette pour zoomer sur la carte',
		'Use two fingers to move the map' => 'Utilisez deux doigts pour déplacer la carte',
		'List (%d)' => 'Liste (%d)',
		'All' => 'Tous',
		'No stores match these filters.' => 'Aucun point de vente ne correspond à ces filtres.',
		'Unable to load the store list. Please try again later.' => 'Impossible de charger la liste des points de vente. Veuillez réessayer plus tard.',
		'View store' => 'Voir la fiche',
		'View %s' => 'Voir la fiche de %s',
		'No stores are available at the moment.' => 'Aucun point de vente n\'est disponible pour le moment.',
		'near you' => 'autour de vous',
		'near %s' => 'près de %s',
		'Your last search: %s' => 'Votre dernière recherche : %s',
		'%s (show on map)' => '%s — afficher sur la carte',
		'See more stores' => 'Voir plus de points de vente',
		'Search this area' => 'Rechercher dans cette zone',
		'this area' => 'cette zone',
		'in this area' => 'dans cette zone',
		'No stores in this area. Zoom out or move the map.' => 'Aucun point de vente dans cette zone. Dézoomez ou déplacez la carte.',
		'%d displayed.' => '%d affichés.',
		'%s away' => 'à %s',
		'%1$s: address, opening hours and phone number – %2$s' => '%1$s : adresse, horaires et téléphone – %2$s',
		'Search is temporarily unavailable.' => 'La recherche est momentanément indisponible.',
		'No results. Try a postcode or a nearby city.' => 'Aucun résultat. Essayez un code postal ou une ville voisine.',
		'Store · %s' => 'Magasin · %s',
		'Finding your location…' => 'Localisation en cours…',
		'Your location' => 'Votre position',
		'You are here!' => 'Vous êtes ici !',
		'your location' => 'votre position',
		'Location access was denied. Enter your city or postcode above.' => 'La géolocalisation a été refusée. Saisissez votre ville ou votre code postal ci-dessus.',
		'Your location could not be determined. Enter your city or postcode above.' => 'Votre position n\'a pas pu être déterminée. Saisissez votre ville ou votre code postal ci-dessus.',
		'%d store' => '%d point de vente',
		'%d store matches these filters.' => '%d point de vente correspond à ces filtres.',
		'%d stores match these filters.' => '%d points de vente correspondent à ces filtres.',
		'The store nearest to your location.' => 'Le point de vente le plus proche de votre position.',
		'The %d stores nearest to your location.' => 'Les %d points de vente les plus proches de votre position.',
		'The store nearest to %2$s.' => 'Le point de vente le plus proche de %2$s.',
		'The %1$d stores nearest to %2$s.' => 'Les %1$d points de vente les plus proches de %2$s.',
		'%d store displayed.' => '%d point de vente affiché.',
		'%d stores displayed.' => '%d points de vente affichés.',
		'%d store in this area.' => '%d point de vente dans cette zone.',
		'%d stores in this area.' => '%d points de vente dans cette zone.',
		'Apple Maps' => 'Apple Plans',
		'Store map: search by city, postcode, name or location, indexable store pages, CSV import and Google Sheets sync.' => 'Carte des points de vente : recherche par ville, code postal, nom ou position, fiches magasin indexables, import CSV et synchronisation Google Sheets.',
	);
}
