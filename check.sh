#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

case "${1:-}" in
    lab07|lab08|lab09|lab10|lab11|lab12)
        "${SCRIPT_DIR}/tests/smoke.sh"
        ;;
    *)
        printf 'usage: %s labNN\n' "$0" >&2
        printf 'available now: lab07 lab08 lab09 lab10 lab11 lab12\n' >&2
        exit 2
        ;;
esac
