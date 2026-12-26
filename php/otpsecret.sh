#!/usr/bin/env bash

handle_sigint() {
    printf "\n"
    exit 1
}

start_spinner() {
    while true; do
        echo -n "."
        sleep 1
    done
}

trap handle_sigint SIGINT

FILE_PATH="/setup/.env"

if [ ! -f "$FILE_PATH" ]; then
    echo -e "\x1b[1;31m[ERROR]\x1b[0m File .env not found!"
    exit 1
fi

if grep -q "^OTPSECRET=[^[:space:]]" "$FILE_PATH"; then
    echo -e "\x1b[1;31m[ERROR]\x1b[0m Please remove OTPSECRET from the .env file before running this script!"
    exit 1
fi

start_spinner &

PID="$!"

SECRET="$(openssl rand -hex 32)"

EXIT="$?"

kill "$PID" 2> /dev/null
wait "$PID" 2> /dev/null
printf "\n"

if [[ "$EXIT" -ne 0 ]]; then
    echo -e "\x1b[1;31m[ERROR]\x1b[0m Failed generating OTPSECRET!"
    exit 1
fi

CONTENT="$(grep -v "^OTPSECRET=" "$FILE_PATH")"

if ! printf "%s\nOTPSECRET=%s\n" "$CONTENT" "$SECRET" > "$FILE_PATH"; then
    echo -e "\x1b[1;31m[ERROR]\x1b[0m Failed writing OTPSECRET to the .env file!"
    exit 1
fi

echo -e "\x1b[1;32m[SUCCESS]\x1b[0m Added OTPSECRET to the .env file!"
