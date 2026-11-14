#!/usr/bin/env bash
set -euo pipefail

# ============================================================
# Script per creare i secret GitHub Actions necessari al deploy
# ============================================================

KEY_FILE="/Users/marco/DATI/Sviluppo/Laravel/github-actions-deploy"

# Valori di default per questo progetto
DEFAULT_HOST="167.235.31.97"
DEFAULT_PORT="22"
DEFAULT_USER="ploi"
DEFAULT_PATH="/home/ploi/santodelgiorno.marcointroini.it"

echo "=== Configurazione secret GitHub Actions ==="

# Verifica che gh sia installato
if ! command -v gh &> /dev/null; then
    echo "Errore: gh CLI non trovato."
    echo "Installalo da: https://cli.github.com/"
    exit 1
fi

# Verifica che l'utente sia autenticato
if ! gh auth status &> /dev/null; then
    echo "Errore: non sei autenticato su gh."
    echo "Esegui: gh auth login"
    exit 1
fi

# Verifica che siamo in un repository GitHub
REPO_INFO=$(gh repo view --json nameWithOwner --jq .nameWithOwner 2>/dev/null || true)
if [[ -z "$REPO_INFO" ]]; then
    echo "Errore: non sono in un repository GitHub."
    echo "Esegui questo script dalla root del repository."
    exit 1
fi

echo "Repository rilevato: ${REPO_INFO}"

# Verifica che esista la chiave privata
if [[ ! -f "$KEY_FILE" ]]; then
    echo "Errore: chiave privata non trovata in ${KEY_FILE}"
    echo "Generala prima con:"
    echo "  ssh-keygen -t ed25519 -f ~/.ssh/github-actions-deploy -C \"github-actions-deploy\" -N \"\""
    exit 1
fi

# Verifica che la chiave sia una chiave privata valida
if ! grep -q "BEGIN OPENSSH PRIVATE KEY" "$KEY_FILE"; then
    echo "Errore: ${KEY_FILE} non sembra una chiave privata OpenSSH valida."
    exit 1
fi

# Chiedi conferma dei valori
echo ""
echo "Controlla i valori che verranno salvati:"
echo "  SSH_PRIVATE_KEY: $(wc -c < "$KEY_FILE") byte dalla chiave ${KEY_FILE}"
echo "  SSH_HOST:        ${DEFAULT_HOST}"
echo "  SSH_PORT:        ${DEFAULT_PORT}"
echo "  SSH_USER:        ${DEFAULT_USER}"
echo "  DEPLOY_PATH:     ${DEFAULT_PATH}"
echo ""

read -r -p "Vuoi procedere? [Y/n] " CONFIRM
if [[ "$CONFIRM" =~ ^[Nn]$ ]]; then
    echo "Operazione annullata."
    exit 0
fi

# Funzione per impostare un secret
set_secret() {
    local name=$1
    local value=$2

    gh secret set "$name" --body "$value"

    echo "OK ${name} creato/aggiornato"
}

# Verifica se esistono gia secret
EXISTING=$(gh secret list --json name --jq '.[].name' 2>/dev/null || true)

for SECRET_NAME in SSH_PRIVATE_KEY SSH_HOST SSH_PORT SSH_USER DEPLOY_PATH; do
    if echo "$EXISTING" | grep -qx "$SECRET_NAME"; then
        echo "Attenzione: ${SECRET_NAME} esiste gia. Verra sovrascritto."
    fi
done

echo ""

# Codifica la chiave privata in base64 per evitare problemi di newline
PRIVATE_KEY_B64=$(base64 < "$KEY_FILE")

# Crea i secret
set_secret "SSH_PRIVATE_KEY" "$PRIVATE_KEY_B64"
set_secret "SSH_HOST" "$DEFAULT_HOST"
set_secret "SSH_PORT" "$DEFAULT_PORT"
set_secret "SSH_USER" "$DEFAULT_USER"
set_secret "DEPLOY_PATH" "$DEFAULT_PATH"

echo ""
echo "=== Tutti i secret sono stati creati con successo ==="
echo ""
echo "Puoi verificarli con:"
echo "  gh secret list"
