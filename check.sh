#!/usr/bin/env bash
# Functional checks for the reference application.
# Lab goal checks live in the course repository (app_containerization_ru/checks).
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

exec "${SCRIPT_DIR}/tests/smoke.sh"
