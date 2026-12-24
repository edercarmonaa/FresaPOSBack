#!/usr/bin/env bash
set -euo pipefail
tag=${1:?tag}
[[ $tag =~ ^v(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)$ ]]
commit=$(git rev-parse --verify "refs/tags/$tag^{commit}")
git merge-base --is-ancestor "$commit" origin/main
[[ $(git rev-parse HEAD) == "$commit" && v$(cat VERSION) == "$tag" ]]
out=$(mktemp -d)
git archive "$commit" app bootstrap config database Modules public resources routes deploy/azure \
    artisan VERSION composer.json composer.lock modules_statuses.json | tar -x -C "$out" --exclude='*/tests'
cd "$out"
mkdir -p bootstrap/cache storage/framework/{cache/data,sessions,views} storage/logs
composer validate --strict
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
composer check-platform-reqs --no-dev
php artisan route:list >/dev/null
printf '%s %s\n' "$tag" "$commit" > RELEASE
python3 deploy/azure/archive.py "$RUNNER_TEMP/release.zip"
