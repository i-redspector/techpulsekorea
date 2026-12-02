#!/usr/bin/env bash
# Build the two upload-ready zip files into ./dist
#   naejip.zip       → Appearance → Themes → Upload Theme
#   naejip-core.zip  → Plugins → Add New → Upload Plugin
set -euo pipefail
cd "$(dirname "$0")/.."
mkdir -p dist
rm -f dist/naejip.zip dist/naejip-core.zip
(cd wp-content/themes && zip -qr ../../dist/naejip.zip naejip -x '*.DS_Store')
(cd wp-content/plugins && zip -qr ../../dist/naejip-core.zip naejip-core -x '*.DS_Store')
ls -lh dist/*.zip
