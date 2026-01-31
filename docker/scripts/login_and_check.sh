#!/usr/bin/env bash
set -euo pipefail

# login_and_check.sh — robust CURL login & page fetch helper
# Usage: ./docker/scripts/login_and_check.sh <login_email> <login_password> <path>
# Example: ./docker/scripts/login_and_check.sh luis.gularte@unila.edu.br teste123 /dods

if [ "$#" -lt 3 ]; then
  echo "Usage: $0 <email> <password> <path-to-fetch>" >&2
  exit 2
fi

EMAIL=$1
PASS=$2
PATH_TO_FETCH=$3

# tmp files
COOKIEJAR=$(mktemp -t cookiejar.XXXXXX)
LOGIN_HTML=$(mktemp -t login.html.XXXXXX)
LOGIN_HEADERS=$(mktemp -t login_headers.XXXXXX)
FETCH_OUT=$(mktemp -t fetch_out.XXXXXX)
FETCH_HEADERS=$(mktemp -t fetch_headers.XXXXXX)

cleanup(){
  rm -f "$COOKIEJAR" "$LOGIN_HTML" "$LOGIN_HEADERS" "$FETCH_OUT" "$FETCH_HEADERS"
}
trap cleanup EXIT

set +u
# Get login page
curl -sS -c "$COOKIEJAR" "http://localhost:8000/login" -o "$LOGIN_HTML"

# Extract csrf token (robustly)
CSRF=$(grep -oP 'name="_token" value="\K[^"]+' "$LOGIN_HTML" || true)
if [ -z "$CSRF" ]; then
  echo "Error: CSRF token not found in login page" >&2
  exit 3
fi

# Post login (with timeout to avoid hanging)
curl --max-time 15 -sS -D "$LOGIN_HEADERS" -b "$COOKIEJAR" -c "$COOKIEJAR" -X POST \
  -d "_token=${CSRF}&email=${EMAIL}&password=${PASS}" \
  "http://localhost:8000/login" -o /dev/null || true

# Fetch path (again with timeout)
curl --max-time 15 -sS -D "$FETCH_HEADERS" -b "$COOKIEJAR" -o "$FETCH_OUT" "http://localhost:8000${PATH_TO_FETCH}" || true

# Print first lines of headers+body safely
sed -n '1,200p' "$FETCH_HEADERS" || true
sed -n '1,200p' "$FETCH_OUT" || true

exit 0
