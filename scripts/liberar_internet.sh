#!/bin/bash
log "ERRO: IP inválido: $IP"
exit 1
fi


# Validar cada octeto
OCTETS=(${IP//./ })
for o in "${OCTETS[@]}"; do
if [ "$o" -lt 0 ] || [ "$o" -gt 255 ]; then
echo "IP inválido: $IP" >&2
log "ERRO: IP inválido (octeto fora do intervalo): $IP"
exit 1
fi
done


# Função fallback: registrar em storage do Laravel (liberados.txt)
register_local() {
# Usa storage_path equivalente: aqui assumimos /var/www/html/storage/app/liberados.txt
# Ajuste conforme o seu ambiente
LOCAL_FILE="/var/www/html/storage/app/liberados.txt"
if [ ! -d "$(dirname "$LOCAL_FILE")" ]; then
mkdir -p "$(dirname "$LOCAL_FILE")"
chown www-data:www-data "$(dirname "$LOCAL_FILE")" || true
fi
touch "$LOCAL_FILE" || true
grep -xF "$IP" "$LOCAL_FILE" >/dev/null 2>&1 || echo "$IP" >> "$LOCAL_FILE"
log "IP registrado localmente em: $LOCAL_FILE"
}


# Método IPtables
do_iptables() {
log "Tentando liberar via iptables para $IP"


# Cria uma chain dedicada para controle de captive portal (se não existir)
if ! iptables -L CAPTIVE_PORTAL >/dev/null 2>&1; then
iptables -N CAPTIVE_PORTAL || true
# Exemplos: fazer jump da chain FORWARD para CAPTIVE_PORTAL se necessário
# iptables -I FORWARD -j CAPTIVE_PORTAL
fi


# Remover regra duplicada se já existir
if iptables -C CAPTIVE_PORTAL -s "$IP" -j ACCEPT >/dev/null 2>&1; then
log "Regra iptables já existe para $IP"
else
iptables -I CAPTIVE_PORTAL -s "$IP" -j ACCEPT
log "Adicionada regra iptables para $IP"
fi


# Em alguns setups, também bloqueia por NAT uma lista — aqui só registramos a ação
echo "OK: $IP (iptables)"
}


# Método Mikrotik via API (suporta RouterOS API via HTTP cliente se existir um endpoint)
# Nota: Mikrotik oficial tem API TCP; para usar via HTTP é comum ter um proxy ou RouterOS webfig API.
# Aqui implementamos uma chamada genérica via curl para um endpoint REST que você deve ter configurado
# Alternativamente, pode usar 'expect' ou ferramentas como 'routeros-api-php' rodando em servidor.
do_mikrotik() {
log "Tentando liberar via Mikrotik API para $IP"


if [ -z "${MIKROTIK_HOST:-}" ] || [ -z "${MIKROTIK_USER:-}" ] || [ -z "${MIKROTIK_PASS:-}" ]; then
log "Mikrotik credenciais não configuradas (MIKROTIK_HOST/USER/PASS)"
echo "
