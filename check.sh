#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# ztmt-0a27
