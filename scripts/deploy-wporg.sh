#!/usr/bin/env bash
# Envoie le plugin assemblé par build-wporg-release.sh vers son dépôt SVN
# WordPress.org : trunk/, tags/<version>/ et assets/ en un seul commit.
#
# Usage : ./scripts/deploy-wporg.sh SLUG [--publish]
#   sans --publish : simulation, liste ce qui changerait et n'envoie rien.
#   --publish      : envoie. Demande SVN_USERNAME et SVN_PASSWORD
#                    (dans la CI : environnement GitHub « wordpress-org »).
#
# Variables facultatives :
#   RELEASE_TAG  tag Git publié ; doit valoir v<version>.
#   SVN_URL      autre dépôt SVN (tests).
#
# Même fichier dans tous les plugins Saito.

set -euo pipefail

SLUG="${1:?Usage : deploy-wporg.sh SLUG [--publish]}"
PUBLISH=0
case "${2:-}" in
    '') ;;
    --publish) PUBLISH=1 ;;
    *) echo "Argument inconnu : $2" >&2; exit 1 ;;
esac

cd "$(dirname "${BASH_SOURCE[0]}")/.."
SOURCE="$PWD/build/$SLUG"
ASSETS="$PWD/.wordpress-org/assets"
SVN_URL="${SVN_URL:-https://plugins.svn.wordpress.org/$SLUG}"

fail() { echo "Erreur : $*" >&2; exit 1; }
# Résultat lu par le workflow : oui, non.
output() { if [ -n "${GITHUB_OUTPUT:-}" ]; then echo "a_envoyer=$1" >> "$GITHUB_OUTPUT"; fi; }

[ -f "$SOURCE/readme.txt" ] || fail "$SOURCE absent, lancer d'abord build-wporg-release.sh."

# --- Versions -------------------------------------------------------------
MAIN_FILE=$(grep -lE '^ \* Plugin Name:' "$SOURCE"/*.php | head -n 1)
VERSION=$(sed -nE 's/^ \* Version:[[:space:]]*([^[:space:]]+).*/\1/p' "$MAIN_FILE" | head -n 1)
STABLE=$(sed -nE 's/^Stable tag:[[:space:]]*([^[:space:]]+).*/\1/p' "$SOURCE/readme.txt" | head -n 1)

[[ "$VERSION" =~ ^[0-9]+(\.[0-9]+)+$ ]] || fail "version illisible dans $(basename "$MAIN_FILE") : « $VERSION »."
[ "$STABLE" = "$VERSION" ] || fail "Stable tag ($STABLE) différent de la version ($VERSION)."
grep -qE "define\( '[A-Z_]+VERSION', '${VERSION//./\\.}' \)" "$MAIN_FILE" || fail "la constante de version ne vaut pas $VERSION."
grep -qF "= $VERSION =" "$SOURCE/readme.txt" || fail "pas d'entrée $VERSION dans le changelog de readme.txt."
if [ -n "${RELEASE_TAG:-}" ] && [ "$RELEASE_TAG" != "v$VERSION" ]; then
    fail "le tag $RELEASE_TAG ne correspond pas à la version $VERSION."
fi

# --- Dépôt SVN ------------------------------------------------------------
WORK=$(mktemp -d)
trap 'rm -rf "$WORK"' EXIT

if ! INFO=$(svn info --non-interactive "$SVN_URL" 2>&1); then
    if grep -qE '[EW]170000' <<<"$INFO"; then
        echo "$SLUG n'a pas encore de dépôt SVN sur WordPress.org : rien à envoyer."
        output non
        if [ "$PUBLISH" -eq 1 ]; then exit 1; fi
        exit 0
    fi
    fail "SVN injoignable : $INFO"
fi

svn checkout -q --non-interactive --depth immediates "$SVN_URL" "$WORK/svn"
cd "$WORK/svn"
svn update -q --non-interactive --set-depth infinity trunk assets
svn update -q --non-interactive --set-depth immediates tags

if [ -e "tags/$VERSION" ]; then
    echo "La version $VERSION est déjà sur WordPress.org : rien à envoyer."
    output non
    if [ -n "${RELEASE_TAG:-}" ] || [ "$PUBLISH" -eq 1 ]; then
        fail "augmenter la version avant de publier."
    fi
    exit 0
fi

LATEST=$(find tags -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | sort -V | tail -n 1)
if [ -n "$LATEST" ] && [ "$(printf '%s\n%s\n' "$LATEST" "$VERSION" | sort -V | tail -n 1)" != "$VERSION" ]; then
    fail "la version $VERSION est plus ancienne que $LATEST, déjà en ligne."
fi

# --- Préparation du commit ------------------------------------------------
mkdir -p trunk assets tags
rsync -rc --delete --exclude='.svn' "$SOURCE/" trunk/
# Les visuels retirés du dépôt Git restent en ligne : à supprimer à la main.
if [ -d "$ASSETS" ]; then rsync -rc "$ASSETS/" assets/; fi

svn add -q --force --no-ignore trunk assets tags
svn status | sed -n 's/^!.\{7\}//p' | while IFS= read -r path; do
    svn delete -q --force "$path@"
done
# Sans type MIME, WordPress.org propose les images en téléchargement.
find assets -type f -name '*.png' -exec svn propset -q svn:mime-type image/png {} +
svn copy -q trunk "tags/$VERSION"

echo "==> $SLUG : ${LATEST:-aucune version} en ligne, $VERSION à envoyer"
svn status | grep -vE "^A  \+ +tags/|^.{8}tags/$VERSION/" || true

if [ "$PUBLISH" -eq 0 ]; then
    echo "==> Simulation : rien n'a été envoyé."
    output oui
    exit 0
fi

# --- Envoi ----------------------------------------------------------------
[ -n "${SVN_USERNAME:-}" ] && [ -n "${SVN_PASSWORD:-}" ] || fail "SVN_USERNAME ou SVN_PASSWORD manquant."
printf '%s' "$SVN_PASSWORD" | svn commit --non-interactive --no-auth-cache \
    --username "$SVN_USERNAME" --password-from-stdin \
    -m "Version $VERSION"
echo "==> $SLUG $VERSION envoyé."
