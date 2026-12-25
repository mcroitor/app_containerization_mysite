#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "${PROJECT_DIR}"

COMPOSE_FILE="${COMPOSE_FILE:-compose.prod.yaml}"
COMPOSE_PROJECT="${COMPOSE_PROJECT:-mysite-prodcheck}"
BASE_URL="${BASE_URL:-http://localhost:8080}"
DB_NAME="${DB_NAME:-mysite}"
DB_USER="${DB_USER:-app}"
SECRET_FILE="${PROJECT_DIR}/secrets/db_password.txt"

fail() {
    printf 'FAIL: %s\n' "$1" >&2
    exit 1
}

compose() {
    docker compose -p "${COMPOSE_PROJECT}" -f "${COMPOSE_FILE}" "$@"
}

cleanup() {
    compose down -v --remove-orphans >/dev/null 2>&1 || true
}
trap cleanup EXIT

[ -f "${SECRET_FILE}" ] || fail "secret file ${SECRET_FILE} is missing; run scripts/init-secrets.sh"
DB_PASSWORD="$(tr -d '\r\n' < "${SECRET_FILE}")"

sql() {
    compose exec -T -e "MYSQL_PWD=${DB_PASSWORD}" \
        database mariadb -u"${DB_USER}" -N -B "${DB_NAME}" -e "$1"
}

wait_for_http() {
    local deadline=$((SECONDS + 90))
    while [ "${SECONDS}" -lt "${deadline}" ]; do
        if curl --connect-timeout 2 --max-time 5 -fsS -o /dev/null \
            "${BASE_URL}/index.php?page=home" 2>/dev/null; then
            return 0
        fi
        sleep 2
    done
    return 1
}

http_code() {
    curl --connect-timeout 2 --max-time 10 -sS -o /dev/null -w '%{http_code}' \
        "${BASE_URL}/index.php?page=$1" 2>/dev/null || true
}

wait_for_503() {
    local deadline=$((SECONDS + 30))
    while [ "${SECONDS}" -lt "${deadline}" ]; do
        if [ "$(http_code 'home')" = "503" ]; then
            return 0
        fi
        sleep 2
    done
    return 1
}

compose up -d --pull never
wait_for_http || fail "production stack is not available at ${BASE_URL}"

for pair in "home:Добро пожаловать" "about:О курсе" "contacts:Контакты"; do
    page="${pair%%:*}"
    marker="${pair#*:}"
    body="$(curl --connect-timeout 2 --max-time 5 -fsS \
        "${BASE_URL}/index.php?page=${page}")" \
        || fail "page ${page} is not available"
    printf '%s' "${body}" | grep -qF -- "${marker}" \
        || fail "page ${page} does not contain its own content"
done

[ "$(http_code 'INVALID!')" = "400" ] || fail "invalid page did not return HTTP 400"
[ "$(http_code 'missing-page')" = "404" ] || fail "missing page did not return HTTP 404"

curl --connect-timeout 2 --max-time 5 -fsS "${BASE_URL}/styles.css" \
    | grep -q "container" || fail "styles.css is not served from the image"

page_count="$(sql 'SELECT COUNT(*) FROM pages;')"
[ "${page_count}" -ge 3 ] || fail "expected at least 3 pages, got ${page_count}"

uid="$(compose exec -T backend id -u | tr -d '\r')"
[ "${uid}" != "0" ] || fail "backend runs as root"

mounts="$(compose exec -T backend sh -c "awk '\$2 == \"/var/www/html\" {print}' /proc/mounts" | tr -d '\r')"
[ -z "${mounts}" ] || fail "application source is bind-mounted in production"

marker="prodcheck-$(date +%s)"
sql "INSERT INTO pages (slug, title, content) VALUES ('${marker}', 'Prod check', 'Persistence');" >/dev/null
compose restart database backend >/dev/null
wait_for_http || fail "stack did not recover after restart"
persisted="$(sql "SELECT COUNT(*) FROM pages WHERE slug='${marker}';")"
[ "${persisted}" = "1" ] || fail "data did not persist after restart"

compose stop database >/dev/null
wait_for_503 || fail "stack did not return HTTP 503 without the database"
compose start database >/dev/null
wait_for_http || fail "stack did not recover after the database restart"

printf 'OK: clean production deployment, secrets, non-root and persistence checks passed.\n'
