#!/usr/bin/env bash
# Builds dist/al-aseel-child.zip (the folder inside the zip must be named al-aseel-child).
set -euo pipefail
cd "$(dirname "$0")/../.."
mkdir -p al-aseel-child/dist
rm -f al-aseel-child/dist/al-aseel-child.zip
zip -rq al-aseel-child/dist/al-aseel-child.zip al-aseel-child \
  -x 'al-aseel-child/tools/*' 'al-aseel-child/dist/*' '*/.DS_Store'
unzip -l al-aseel-child/dist/al-aseel-child.zip | tail -1
