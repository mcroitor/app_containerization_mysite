#!/usr/bin/env bash
set -euo pipefail

IMAGE="${IMAGE:-mysite-nginx:dev}"
NAME="${NAME:-mysite-nginx}"
PORT="${PORT:-8080}"

docker rm -f "${NAME}" >/dev/null 2>&1 || true

MSYS_NO_PATHCONV=1 docker run -d \
    --name "${NAME}" \
    -p "${PORT}:80" \
    -v "${PWD}/site/static:/usr/share/nginx/html:ro" \
    -e APP_ENV=lab04 \
    "${IMAGE}"

printf 'Container %s is running on http://localhost:%s\n' "${NAME}" "${PORT}"

