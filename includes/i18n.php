<?php
/**
 * Textes anglais. Les textes du code sont en français : sur un site (ou pour un
 * utilisateur) en anglais, ils sont remplacés par ceux du dictionnaire ci-dessous.
 * Une traduction déjà fournie par WordPress ou une extension de traduction reste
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
 * La langue affichée est-elle l'anglais ? Dans l'administration, c'est celle du
 * profil de l'utilisateur ; sur le site, celle du site (WPML et Polylang compris).
 *
 * @return bool
 */
function saito_sl_is_english() {
	return 0 === strpos( determine_locale(), 'en' );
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
	if ( 'saito-store-locator' !== $domain || $translation !== $text || ! saito_sl_is_english() ) {
		return $translation;
	}
	$dictionary = saito_sl_dictionary_en();
	return isset( $dictionary[ $text ] ) ? $dictionary[ $text ] : $translation;
}

add_filter( 'ngettext', 'saito_sl_translate_plural', 10, 5 );
/**
 * Traduit un texte au singulier ou au pluriel. En anglais, 0 est au pluriel.
 *
 * @param string $translation Traduction trouvée par WordPress, ou texte d'origine.
 * @param string $single      Singulier d'origine.
 * @param string $plural      Pluriel d'origine.
 * @param int    $number      Nombre.
 * @param string $domain      Text domain.
 * @return string
 */
function saito_sl_translate_plural( $translation, $single, $plural, $number, $domain ) {
	if ( 'saito-store-locator' !== $domain || ! in_array( $translation, array( $single, $plural ), true ) ) {
		return $translation;
	}
	$text = 1 === (int) $number ? $single : $plural;
	return saito_sl_translate( $text, $text, $domain );
}

/**
 * Donne ses textes anglais à un script qui utilise wp.i18n.
 *
 * @param string $handle Script déjà enregistré, dépendant de wp-i18n.
 */
function saito_sl_translate_script( $handle ) {
	if ( ! saito_sl_is_english() ) {
		return;
	}
	$dictionary = saito_sl_dictionary_en();
	$data       = array(
		'' => array(
			'domain'       => 'saito-store-locator',
			'lang'         => 'en',
			'plural_forms' => 'nplurals=2; plural=(n != 1);',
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
		'Autres' => '',
		'Ouvert · ferme à %s' => '',
		'Fermé · ouvre à %s' => '',
		'Fermé · ouvre demain à %s' => '',
		'Fermé · ouvre %1$s à %2$s' => '',
		'Fermé' => '',
		'J\'Y VAIS' => '',
		'J\'y vais : choisir l\'application d\'itinéraire vers %s' => '',
		'Itinéraire avec' => '',
		'Itinéraire vers %1$s avec %2$s (nouvel onglet)' => '',
		'Zoomer' => '',
		'Dézoomer' => '',
		'%d points de vente' => '',
		'Utilisez ⌘ + molette pour zoomer sur la carte' => '',
		'Utilisez Ctrl + molette pour zoomer sur la carte' => '',
		'Utilisez deux doigts pour déplacer la carte' => '',
		'Liste (%d)' => '',
		'Liste' => '',
		'Points de vente' => '',
		'Tous' => '',
		'Aucun point de vente ne correspond à ces filtres.' => '',
		'Impossible de charger la liste des points de vente. Veuillez réessayer plus tard.' => '',
		'Voir la fiche' => '',
		'Voir la fiche de %s' => '',
		'Aucun point de vente n\'est disponible pour le moment.' => '',
		'autour de vous' => '',
		'près de %s' => '',
		'Votre dernière recherche : %s' => '',
		'%s — afficher sur la carte' => '',
		'Voir plus de points de vente' => '',
		'Rechercher dans cette zone' => '',
		'cette zone' => '',
		'dans cette zone' => '',
		'Aucun point de vente dans cette zone. Dézoomez ou déplacez la carte.' => '',
		'%d affichés.' => '',
		'à %s' => '',
		'Adresse' => '',
		'Téléphone' => '',
		'Horaires' => '',
		'Services' => '',
		'Site web' => '',
		'%1$s : adresse, horaires et téléphone – %2$s' => '',
		'La recherche est momentanément indisponible.' => '',
		'Aucun résultat. Essayez un code postal ou une ville voisine.' => '',
		'Magasin · %s' => '',
		'Localisation en cours…' => '',
		'Votre position' => '',
		'Vous êtes ici !' => '',
		'votre position' => '',
		'La géolocalisation a été refusée. Saisissez votre ville ou votre code postal ci-dessus.' => '',
		'Votre position n\'a pas pu être déterminée. Saisissez votre ville ou votre code postal ci-dessus.' => '',
		'%d point de vente' => '%d points de vente',
		'%d point de vente correspond à ces filtres.' => '%d points de vente correspondent à ces filtres.',
		'Le point de vente le plus proche de votre position.' => 'Les %d points de vente les plus proches de votre position.',
		'Le point de vente le plus proche de %2$s.' => 'Les %1$d points de vente les plus proches de %2$s.',
		'%d point de vente affiché.' => '%d points de vente affichés.',
		'%d point de vente dans cette zone.' => '%d points de vente dans cette zone.',
		'Apple Plans' => '',
	);
}

/**
 * Dictionnaire français => anglais.
 *
 * @return array<string,string>
 */
function saito_sl_dictionary_en() {
	return array(
		'Points de vente' => 'Stores',
		'Général' => 'General',
		'Paramètres' => 'Settings',
		'Onglets des points de vente' => 'Store tabs',
		'Magasins' => 'Stores',
		'La carte utilise les tuiles d\'OpenStreetMap, prévues pour un usage modéré. Pour un site très fréquenté, renseignez une clé MapTiler (offre gratuite disponible).' => 'The map uses OpenStreetMap tiles, intended for moderate use. For a high-traffic site, enter a MapTiler key (free plan available).',
		'Échec de la dernière synchronisation automatique :' => 'The last automatic sync failed:',
		'Vous n\'avez pas les droits suffisants pour effectuer cette action.' => 'You do not have sufficient permissions to perform this action.',
		'Choisissez un fichier CSV avant de cliquer sur « Analyser le fichier ».' => 'Choose a CSV file before clicking "Analyze file".',
		'Le fichier n\'a pas pu être envoyé (code ' => 'The file could not be uploaded (code ',
		'Le fichier n\'est pas au format CSV.' => 'The file is not in CSV format.',
		'Le fichier dépasse 5 Mo.' => 'The file is larger than 5 MB.',
		'L\'analyse a expiré : relancez l\'import.' => 'The analysis has expired: start the import again.',
		'Cet import contient une erreur bloquante et ne peut pas être appliqué.' => 'This import contains a blocking error and cannot be applied.',
		'%d magasins sont maintenant en ligne. L\'ancienne liste a été sauvegardée.' => '%d stores are now live. The previous list has been backed up.',
		'Import annulé : la liste en ligne n\'a pas été modifiée.' => 'Import canceled: the live list has not been changed.',
		'La sauvegarde a été restaurée. La liste remplacée a elle-même été sauvegardée.' => 'The backup has been restored. The list it replaced has also been backed up.',
		'%1$s à %2$s' => '%1$s at %2$s',
		'import CSV' => 'CSV import',
		'synchronisation Google Sheets' => 'Google Sheets sync',
		'restauration d\'une sauvegarde' => 'backup restore',
		'<strong>%s</strong> magasin en ligne' => '<strong>%s</strong> store live',
		'<strong>%s</strong> magasins en ligne' => '<strong>%s</strong> stores live',
		'Dernière mise à jour le %1$s (%2$s).' => 'Last updated on %1$s (%2$s).',
		'Dernière mise à jour le %s.' => 'Last updated on %s.',
		'Télécharger la liste en CSV' => 'Download the list as CSV',
		'Synchroniser avec Google Sheets' => 'Sync with Google Sheets',
		'Récupère directement la feuille des magasins, sans téléchargement manuel. Un rapport s\'affiche avant toute mise en ligne.' => 'Fetches the store sheet directly, with no manual download. A report is displayed before anything goes live.',
		'Dernière synchronisation le %1$s : %2$s' => 'Last sync on %1$s: %2$s',
		'Synchronisation automatique quotidienne activée — prochaine le %s.' => 'Daily automatic sync enabled. Next one on %s.',
		'Synchronisation automatique quotidienne activée.' => 'Daily automatic sync enabled.',
		'Synchroniser maintenant' => 'Sync now',
		'Renseignez l\'adresse de la feuille dans les <a href="%s">paramètres</a> pour mettre à jour les magasins en un clic, voire automatiquement chaque jour.' => 'Enter the sheet address in the <a href="%s">settings</a> to update stores in one click, or even automatically every day.',
		'Importer un fichier CSV' => 'Import a CSV file',
		'Ouvrez le tableur des magasins et faites vos ajouts/modifications. <strong>Ne modifiez jamais la 1ère ligne</strong> (noms des colonnes).' => 'Open the store spreadsheet and make your additions/changes. <strong>Never change the first row</strong> (column names).',
		'Exportez-le au format CSV (Google Sheets : Fichier > Télécharger > Valeurs séparées par des virgules).' => 'Export it as CSV (Google Sheets: File > Download > Comma-separated values).',
		'Choisissez ce fichier ci-dessous puis cliquez sur « Analyser le fichier ».' => 'Choose this file below, then click "Analyze file".',
		'Vérifiez le rapport, puis validez la mise en ligne.' => 'Check the report, then confirm to go live.',
		'Colonnes reconnues : id_store, active, name, address1, address2, postcode, city, country, phone, website, latitude, longitude, icone (valeurs « signature » ou « rouge »), enseigne, services (séparés par des virgules), horaires (ex. « Lundi-Samedi 10h-19h ; Dimanche fermé »). Si la latitude/longitude d\'un magasin français est vide, elle est calculée à partir de l\'adresse.' => 'Recognized columns: id_store, active, name, address1, address2, postcode, city, country, phone, website, latitude, longitude, icone (values "signature" or "rouge"), enseigne, services (separated by commas), horaires (e.g. "Lundi-Samedi 10h-19h ; Dimanche fermé"). If the latitude/longitude of a store in France is empty, it is calculated from the address.',
		'Analyser le fichier' => 'Analyze file',
		'Intégration' => 'Integration',
		'Ajoutez le shortcode <code>[saito_store_locator]</code> dans une page. Options : <code>[saito_store_locator results="6"]</code> pour afficher 6 magasins au lieu de %d.' => 'Add the <code>[saito_store_locator]</code> shortcode to a page. Options: <code>[saito_store_locator results="6"]</code> to display 6 stores instead of %d.',
		'Le shortcode <code>[saito_store_locator_list]</code> affiche la liste complète des magasins en HTML, par pays et par ville (utile pour le référencement).' => 'The <code>[saito_store_locator_list]</code> shortcode displays the full list of stores in HTML, by country and city (useful for SEO).',
		'Rapport d\'import — %s' => 'Import report: %s',
		'La liste en ligne n\'a pas été modifiée.' => 'The live list has not been changed.',
		'<strong>%d</strong> magasins prêts à être mis en ligne' => '<strong>%d</strong> stores ready to go live',
		'<strong>%d</strong> inactifs (colonne active ≠ 1), non affichés' => '<strong>%d</strong> inactive (active column ≠ 1), not displayed',
		'<strong>%d</strong> lignes ignorées' => '<strong>%d</strong> rows skipped',
		'<strong>%d</strong> positions calculées depuis l\'adresse' => '<strong>%d</strong> positions calculated from the address',
		'Attention : ce fichier contient %1$d magasins contre %2$d actuellement en ligne. Vérifiez qu\'il est complet avant de valider.' => 'Warning: this file contains %1$d stores compared with %2$d currently live. Check that it is complete before confirming.',
		'Détail (%d)' => 'Details (%d)',
		'Ligne' => 'Row',
		'Magasin' => 'Store',
		'Problème' => 'Issue',
		'Aperçu (%1$d sur %2$d)' => 'Preview (%1$d of %2$d)',
		'Nom' => 'Name',
		'Adresse' => 'Address',
		'Pays' => 'Country',
		'Position' => 'Position',
		'Mettre en ligne les %d magasins valides' => 'Publish the %d valid stores',
		'Mettre en ligne les %d magasins' => 'Publish the %d stores',
		'Annuler' => 'Cancel',
		'Sauvegardes' => 'Backups',
		'Aucune sauvegarde pour l\'instant. La liste en ligne est sauvegardée automatiquement avant chaque import (%d dernières versions conservées).' => 'No backups yet. The live list is backed up automatically before each import (last %d versions kept).',
		'Remplacée le' => 'Replaced on',
		'Restaurer cette version' => 'Restore this version',
		'Remplacer la liste en ligne par cette sauvegarde ?' => 'Replace the live list with this backup?',
		'Carte' => 'Map',
		'Clé API MapTiler (facultative)' => 'MapTiler API key (optional)',
		'Sans clé, la carte utilise les tuiles d\'OpenStreetMap. Avec une clé (compte gratuit sur maptiler.com), elle utilise celles de MapTiler, adaptées aux sites très fréquentés. La clé est visible publiquement dans les pages du site (c\'est normal pour une carte) : limitez-la à votre domaine dans votre compte MapTiler (Account > API keys > Allowed HTTP origins).' => 'Without a key, the map uses OpenStreetMap tiles. With a key (free account on maptiler.com), it uses MapTiler tiles, suited to high-traffic sites. The key is publicly visible in the site\'s pages (this is normal for a map): restrict it to your domain in your MapTiler account (Account > API keys > Allowed HTTP origins).',
		'Thème' => 'Theme',
		'Clair : fond blanc, texte noir (recommandé)' => 'Light: white background, black text (recommended)',
		'Sombre : fond noir, texte blanc' => 'Dark: black background, white text',
		'Le store locator n\'utilise que du noir, du blanc et des gris : boutons et marqueurs suivent le thème. Le thème clair reprend la police de votre site et se fond dans la page. Modifiable page par page : <code>[saito_store_locator theme="dark"]</code>.' => 'The store locator only uses black, white and grays: buttons and markers follow the theme. The light theme uses your site\'s font and blends into the page. Can be changed page by page: <code>[saito_store_locator theme="dark"]</code>.',
		'Magasins affichés après une recherche' => 'Stores displayed after a search',
		'Filtres' => 'Filters',
		'Filtres par enseigne et service' => 'Filters by chain and service',
		'Afficher les filtres au-dessus de la carte' => 'Display the filters above the map',
		'Enseignes' => 'Chains',
		'Une enseigne par ligne. Un magasin dont le nom commence par une enseigne lui est rattaché (ex. « MAISON DUPONT PESSAC » → Maison Dupont). Les autres sont regroupés dans « Autres ». Une colonne <code>enseigne</code> dans le fichier est prioritaire. Les services viennent de la colonne <code>services</code> (séparés par des virgules).' => 'One chain per line. A store whose name starts with a chain is linked to it (e.g. "MAISON DUPONT PESSAC" → Maison Dupont). The others are grouped under "Others". An <code>enseigne</code> column in the file takes priority. Services come from the <code>services</code> column (separated by commas).',
		'Magasins mis en avant' => 'Featured stores',
		'Conseil personnalisé' => 'Personalized advice',
		'Les magasins dont la colonne <code>icone</code> vaut « signature » ont un marqueur distinct. Indiquez ici le service qu\'ils proposent : il est ajouté à leur fiche et aux filtres. Laisser vide pour n\'afficher que le marqueur.' => 'Stores whose <code>icone</code> column is set to "signature" have a distinct marker. Enter the service they offer here: it is added to their page and to the filters. Leave empty to display only the marker.',
		'Google Sheets' => 'Google Sheets',
		'Adresse de la feuille' => 'Sheet address',
		'Collez simplement l\'adresse de la feuille (copiée depuis le navigateur). Elle doit être partagée en lecture : Partager > Accès général > « Tous les utilisateurs disposant du lien ». L\'onglet utilisé est celui affiché dans l\'adresse (gid).' => 'Simply paste the sheet address (copied from the browser). It must be shared for viewing: Share > General access > "Anyone with the link". The tab used is the one shown in the address (gid).',
		'Synchronisation automatique' => 'Automatic sync',
		'Mettre à jour les magasins chaque jour depuis la feuille' => 'Update stores from the sheet every day',
		'Par sécurité, la mise à jour automatique est bloquée si la feuille contient moins de la moitié des magasins actuellement en ligne.' => 'For safety, the automatic update is blocked if the sheet contains fewer than half of the stores currently live.',
		'E-mail d\'alerte' => 'Alert email',
		'Prévenu si la synchronisation automatique échoue (feuille inaccessible, colonnes modifiées, feuille vidée…). Au plus un e-mail par jour. Laisser vide pour ne pas être alerté.' => 'Notified if the automatic sync fails (sheet unreachable, columns changed, sheet emptied…). At most one email per day. Leave empty to receive no alerts.',
		'Référencement' => 'SEO',
		'Données structurées' => 'Structured data',
		'Décrire les magasins aux moteurs de recherche (JSON-LD schema.org/Store) sur la page du store locator' => 'Describe the stores to search engines (JSON-LD schema.org/Store) on the store locator page',
		'Marque vendue' => 'Brand sold',
		'Chaque revendeur est déclaré aux moteurs de recherche comme vendant les produits de cette marque (offre schema.org) : c\'est ce qui permet de répondre à « où acheter %s près de chez moi ». Vide : nom du site.' => 'Each retailer is declared to search engines as selling this brand\'s products (schema.org offer): this is what makes it possible to answer "where to buy %s near me". Empty: site name.',
		'Enregistrer' => 'Save',
		'les contributeurs OpenStreetMap' => 'OpenStreetMap contributors',
		'Autres' => 'Others',
		'Trouver un point de vente' => 'Find a store',
		'Ville, code postal ou nom d\'un magasin' => 'City, postcode or store name',
		'Suggestions' => 'Suggestions',
		'Autour de moi' => 'Near me',
		'Affichage' => 'Display',
		'Liste' => 'List',
		'Filtrer les points de vente' => 'Filter stores',
		'Carte des points de vente' => 'Store map',
		'Liste des points de vente' => 'Store list',
		'Masquer la liste' => 'Hide the list',
		'Saisissez votre ville ou utilisez « Autour de moi » pour trouver les points de vente les plus proches.' => 'Enter your city or use "Near me" to find the nearest stores.',
		'Points de vente les plus proches' => 'Nearest stores',
		'Afficher la liste' => 'Show the list',
		'Fermer la fiche' => 'Close store details',
		'Activez JavaScript pour afficher la carte des points de vente.' => 'Enable JavaScript to display the store map.',
		'J\'y vais : choisir l\'application d\'itinéraire vers %s' => 'Get directions: choose the directions app to %s',
		'J\'Y VAIS' => 'GET DIRECTIONS',
		'Itinéraire avec' => 'Directions with',
		'Itinéraire vers %1$s avec %2$s (nouvel onglet)' => 'Directions to %1$s with %2$s (new tab)',
		'Téléphone' => 'Phone',
		'Horaires' => 'Opening hours',
		'Fermé' => 'Closed',
		'Services' => 'Services',
		'Site web' => 'Website',
		'Points de vente %s' => '%s stores',
		'Le fichier est vide.' => 'The file is empty.',
		'Le contenu reçu est une page web et non un CSV : vérifiez que la feuille Google Sheets est partagée en lecture (« Tous les utilisateurs disposant du lien »).' => 'The content received is a web page, not a CSV: check that the Google Sheets sheet is shared for viewing ("Anyone with the link").',
		'Impossible de lire la ligne d\'en-tête.' => 'Unable to read the header row.',
		'Colonnes obligatoires absentes de la 1ère ligne : %s. La première ligne du fichier ne doit pas être modifiée.' => 'Required columns missing from the first row: %s. The first row of the file must not be changed.',
		'Ligne ignorée : plus de colonnes que l\'en-tête (virgule ou guillemet en trop ?).' => 'Row skipped: more columns than the header (extra comma or quotation mark?).',
		'Ligne ignorée : nom du magasin manquant.' => 'Row skipped: store name missing.',
		'Horaires affichés tels quels (format non reconnu pour le calcul « Ouvert maintenant ») : ' => 'Opening hours displayed as is (format not recognized for the "Open now" calculation): ',
		'Ligne ignorée : coordonnées manquantes ou invalides, et adresse introuvable automatiquement.' => 'Row skipped: coordinates missing or invalid, and address could not be found automatically.',
		'Ligne ignorée : coordonnées manquantes ou invalides (géocodage automatique disponible uniquement pour la France).' => 'Row skipped: coordinates missing or invalid (automatic geocoding only available for France).',
		'Coordonnées calculées automatiquement à partir de l\'adresse (%1$s, %2$s) : vérifiez la position sur la carte.' => 'Coordinates calculated automatically from the address (%1$s, %2$s): check the position on the map.',
		'Ligne ignorée : doublon de la ligne ' => 'Row skipped: duplicate of row ',
		'Code postal ou ville manquant : le magasin ne sera pas trouvé par la recherche sur sa commune.' => 'Postcode or city missing: the store will not be found when searching for its town.',
		'Aucun magasin valide dans le fichier.' => 'No valid stores in the file.',
		'%s : adresse, horaires et téléphone' => '%s: address, opening hours and phone number',
		'Horaires : %s.' => 'Opening hours: %s.',
		'Tél. %s.' => 'Phone: %s.',
		'Revendeur %s : itinéraire et informations pratiques.' => '%s retailer: directions and practical information.',
		'L\'adresse de la feuille Google Sheets doit être une URL https valide.' => 'The Google Sheets address must be a valid https URL.',
		'L\'adresse e-mail d\'alerte n\'est pas valide.' => 'The alert email address is not valid.',
		'Aucun magasin valide : la liste actuelle a été conservée.' => 'No valid stores: the current list has been kept.',
		'Impossible d\'encoder les magasins en JSON.' => 'Unable to encode the stores as JSON.',
		'Impossible de sauvegarder la liste actuelle : import annulé.' => 'Unable to back up the current list: import canceled.',
		'Impossible d\'écrire le fichier des magasins (droits d\'écriture sur wp-content/uploads ?).' => 'Unable to write the stores file (write permissions on wp-content/uploads?).',
		'Sauvegarde invalide.' => 'Invalid backup.',
		'Cette sauvegarde est introuvable ou vide.' => 'This backup cannot be found or is empty.',
		'Lundi' => 'Monday',
		'Mardi' => 'Tuesday',
		'Mercredi' => 'Wednesday',
		'Jeudi' => 'Thursday',
		'Vendredi' => 'Friday',
		'Samedi' => 'Saturday',
		'Dimanche' => 'Sunday',
		'Aucune feuille Google Sheets n\'est configurée (onglet Paramètres).' => 'No Google Sheets sheet is configured (Settings tab).',
		'Impossible de joindre la feuille Google Sheets : ' => 'Unable to reach the Google Sheets sheet: ',
		'Vérifiez que la feuille est partagée en lecture (« Tous les utilisateurs disposant du lien »).' => 'Check that the sheet is shared for viewing ("Anyone with the link").',
		'La feuille Google Sheets a répondu avec le code %d.' => 'The Google Sheets sheet responded with code %d.',
		'[%s] Échec de la synchronisation des magasins' => '[%s] Store sync failed',
		'La mise à jour automatique des magasins depuis la feuille Google Sheets a échoué.' => 'The automatic update of stores from the Google Sheets sheet failed.',
		'Raison : %s' => 'Reason: %s',
		'La liste actuellement en ligne n\'a pas été modifiée.' => 'The list currently live has not been changed.',
		'Voir le détail et relancer la synchronisation : %s' => 'View details and run the sync again: %s',
		'Vous recevrez au plus une alerte par jour tant que le problème persiste.' => 'You will receive at most one alert per day while the problem persists.',
		'La liste actuelle a été conservée.' => 'The current list has been kept.',
		'La feuille ne contient plus que %1$d magasins valides contre %2$d actuellement : synchronisation automatique bloquée par sécurité. Vérifiez la feuille puis lancez « Synchroniser maintenant » pour valider manuellement.' => 'The sheet now contains only %1$d valid stores compared with %2$d currently: automatic sync blocked for safety. Check the sheet, then click "Sync now" to confirm manually.',
		'%1$d magasins importés, %2$d lignes ignorées (lancez « Synchroniser maintenant » pour voir le détail).' => '%1$d stores imported, %2$d rows skipped (click "Sync now" to see the details).',
		'%d magasins importés.' => '%d stores imported.',
		'Ouvert · ferme à %s' => 'Open · closes at %s',
		'Fermé · ouvre à %s' => 'Closed · opens at %s',
		'Fermé · ouvre demain à %s' => 'Closed · opens tomorrow at %s',
		'Fermé · ouvre %1$s à %2$s' => 'Closed · opens %1$s at %2$s',
		'Zoomer' => 'Zoom in',
		'Dézoomer' => 'Zoom out',
		'%d points de vente' => '%d stores',
		'Utilisez ⌘ + molette pour zoomer sur la carte' => 'Use ⌘ + scroll to zoom the map',
		'Utilisez Ctrl + molette pour zoomer sur la carte' => 'Use Ctrl + scroll to zoom the map',
		'Utilisez deux doigts pour déplacer la carte' => 'Use two fingers to move the map',
		'Liste (%d)' => 'List (%d)',
		'Tous' => 'All',
		'Aucun point de vente ne correspond à ces filtres.' => 'No stores match these filters.',
		'Impossible de charger la liste des points de vente. Veuillez réessayer plus tard.' => 'Unable to load the store list. Please try again later.',
		'Voir la fiche' => 'View store',
		'Voir la fiche de %s' => 'View %s',
		'Aucun point de vente n\'est disponible pour le moment.' => 'No stores are available at the moment.',
		'autour de vous' => 'near you',
		'près de %s' => 'near %s',
		'Votre dernière recherche : %s' => 'Your last search: %s',
		'%s — afficher sur la carte' => '%s (show on map)',
		'Voir plus de points de vente' => 'See more stores',
		'Rechercher dans cette zone' => 'Search this area',
		'cette zone' => 'this area',
		'dans cette zone' => 'in this area',
		'Aucun point de vente dans cette zone. Dézoomez ou déplacez la carte.' => 'No stores in this area. Zoom out or move the map.',
		'%d affichés.' => '%d displayed.',
		'à %s' => '%s away',
		'%1$s : adresse, horaires et téléphone – %2$s' => '%1$s: address, opening hours and phone number – %2$s',
		'La recherche est momentanément indisponible.' => 'Search is temporarily unavailable.',
		'Aucun résultat. Essayez un code postal ou une ville voisine.' => 'No results. Try a postcode or a nearby city.',
		'Magasin · %s' => 'Store · %s',
		'Localisation en cours…' => 'Finding your location…',
		'Votre position' => 'Your location',
		'Vous êtes ici !' => 'You are here!',
		'votre position' => 'your location',
		'La géolocalisation a été refusée. Saisissez votre ville ou votre code postal ci-dessus.' => 'Location access was denied. Enter your city or postcode above.',
		'Votre position n\'a pas pu être déterminée. Saisissez votre ville ou votre code postal ci-dessus.' => 'Your location could not be determined. Enter your city or postcode above.',
		'%d point de vente' => '%d store',
		'%d point de vente correspond à ces filtres.' => '%d store matches these filters.',
		'%d points de vente correspondent à ces filtres.' => '%d stores match these filters.',
		'Le point de vente le plus proche de votre position.' => 'The store nearest to your location.',
		'Les %d points de vente les plus proches de votre position.' => 'The %d stores nearest to your location.',
		'Le point de vente le plus proche de %2$s.' => 'The store nearest to %2$s.',
		'Les %1$d points de vente les plus proches de %2$s.' => 'The %1$d stores nearest to %2$s.',
		'%d point de vente affiché.' => '%d store displayed.',
		'%d points de vente affichés.' => '%d stores displayed.',
		'%d point de vente dans cette zone.' => '%d store in this area.',
		'%d points de vente dans cette zone.' => '%d stores in this area.',
		'Apple Plans' => 'Apple Maps',
		'Carte des points de vente : recherche par ville, code postal, nom ou position, fiches magasin indexables, import CSV et synchronisation Google Sheets.' => 'Store map: search by city, postcode, name or location, indexable store pages, CSV import and Google Sheets sync.',
	);
}
