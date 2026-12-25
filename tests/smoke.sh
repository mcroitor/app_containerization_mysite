#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "${PROJECT_DIR}"

BASE_URL="${BASE_URL:-http://localhost:8080}"
COMPOSE_FILE="${COMPOSE_FILE:-compose.yaml}"
DB_NAME="${DB_NAME:-mysite}"
DB_USER="${DB_USER:-app}"
DB_PASSWORD="${DB_PASSWORD:-app_password}"

if [ -z "${DB_PASSWORD:-}" ] && [ -f "${PROJECT_DIR}/secrets/db_password.txt" ]; then
    DB_PASSWORD="$(tr -d '\r\n' < "${PROJECT_DIR}/secrets/db_password.txt")"
elif [ -f "${PROJECT_DIR}/secrets/db_password.txt" ]; then
    DB_PASSWORD="$(tr -d '\r\n' < "${PROJECT_DIR}/secrets/db_password.txt")"
fi

fail() {
    printf 'FAIL: %s\n' "$1" >&2
    exit 1
}

wait_for_http() {
    local deadline=$((SECONDS + 30))
    while [ "${SECONDS}" -lt "${deadline}" ]; do
        if curl --connect-timeout 2 --max-time 5 -fsS -o /dev/null \
            "${BASE_URL}/index.php?page=home"; then
            return 0
        fi
        sleep 2
    done
    return 1
}

wait_for_http || fail "frontend is not available at ${BASE_URL}"

check_page() {
    local page="$1"
    local marker="$2"
    local body
    body="$(curl --connect-timeout 2 --max-time 5 -fsS \
        "${BASE_URL}/index.php?page=${page}")" \
        || fail "page ${page} is not available"
    printf '%s' "${body}" | grep -qF -- "${marker}" \
        || fail "page ${page} does not contain expected marker"
}

check_page home "Добро пожаловать"
check_page about "О курсе"
check_page contacts "Контакты"

home_code="$(curl --connect-timeout 2 --max-time 5 -sS -o /dev/null \
    -w '%{http_code}' "${BASE_URL}/index.php?page=home")"
[ "${home_code}" = "200" ] || fail "home returned HTTP ${home_code}"

invalid_code="$(curl --connect-timeout 2 --max-time 5 -sS -o /dev/null \
    -w '%{http_code}' "${BASE_URL}/index.php?page=INVALID!")"
[ "${invalid_code}" = "400" ] || fail "invalid page returned HTTP ${invalid_code}, expected 400"

missing_code="$(curl --connect-timeout 2 --max-time 5 -sS -o /dev/null \
    -w '%{http_code}' "${BASE_URL}/index.php?page=missing-page")"
[ "${missing_code}" = "404" ] || fail "missing page returned HTTP ${missing_code}, expected 404"

curl --connect-timeout 2 --max-time 5 -fsS "${BASE_URL}/styles.css" \
    | grep -q "container" || fail "styles.css is not served"

page_count="$(
    docker compose -f "${COMPOSE_FILE}" exec -T \
        -e "MYSQL_PWD=${DB_PASSWORD}" \
        database mariadb \
        -u"${DB_USER}" \
        -N -B \
        "${DB_NAME}" \
        -e "SELECT COUNT(*) FROM pages;"
)"

[ "${page_count}" -ge 3 ] || fail "expected at least 3 pages, got ${page_count}"

printf 'OK: HTTP, 400, 404, static assets and MariaDB checks passed.\n'
