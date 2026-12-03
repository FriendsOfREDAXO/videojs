#!/bin/sh
# Copies the core (klxm/videojs_base) into the addon: PHP into lib/videojs_base, the bundle into assets/dist.
# Usage: tools/update-core.sh /path/to/videojs_base   (a checkout of the release tag)
set -e
CORE="${1:?path to videojs_base}"
cd "$(dirname "$0")/.."
rm -rf lib/videojs_base assets/dist
mkdir -p lib/videojs_base assets/dist
cp -R "$CORE/src/." lib/videojs_base/
rm -rf lib/videojs_base/Testing lib/videojs_base/SelfTest.php
cp -R "$CORE/dist/." assets/dist/
cp "$CORE/THIRD-PARTY-NOTICES.md" .
grep -o "VERSION = '[^']*'" lib/videojs_base/Ports.php
