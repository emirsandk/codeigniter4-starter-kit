#!/usr/bin/env bash
set -euo pipefail
dir=$(mktemp -d)
trap 'rm -rf "$dir"' EXIT
mkdir -p "$dir/app/Config"
touch "$dir/spark"
printf '<?php\n' > "$dir/app/Config/Routes.php"
php install.php "$dir"
test -f "$dir/public/starter/dashboard.css"
test -f "$dir/app/Controllers/StarterUsers.php"
grep -q StarterRoutes.php "$dir/app/Config/Routes.php"
php -l "$dir/app/Config/Routes.php"
if php install.php "$dir"; then
  echo 'Expected second installation to refuse overwrites'
  exit 1
fi
