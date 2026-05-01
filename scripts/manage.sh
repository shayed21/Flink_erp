#!/usr/bin/env bash
set -euo pipefail

PROJECT_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "${PROJECT_ROOT}"

COMPOSE="docker compose"
BACKUP_DIR="${PROJECT_ROOT}/backups"
TIMESTAMP="$(date +%Y%m%d_%H%M%S)"

usage() {
  cat <<'EOF'
Usage: ./scripts/manage.sh <command> [args]

Commands:
  build                 Build app images
  start                 Start stack in detached mode
  stop                  Stop and remove containers (keeps volumes)
  restart               Restart all running containers
  logs [service]        Follow logs for all or specific service
  migrate               Run safe SQL migration script inside app
  db-backup             Backup database into ./backups/
  db-restore <file.sql> Restore database from SQL file
  ssl-init              Issue first SSL certificate via certbot
  ssl-renew             Renew SSL certificate
EOF
}

require_env() {
  if [[ ! -f ".env" ]]; then
    echo "Missing .env file. Copy .env.example to .env and edit values first."
    exit 1
  fi
}

cmd="${1:-}"

case "${cmd}" in
  build)
    require_env
    ${COMPOSE} build --pull
    ;;
  start)
    require_env
    ${COMPOSE} up -d --build
    ;;
  stop)
    ${COMPOSE} down
    ;;
  restart)
    ${COMPOSE} restart
    ;;
  logs)
    service="${2:-}"
    if [[ -n "${service}" ]]; then
      ${COMPOSE} logs -f "${service}"
    else
      ${COMPOSE} logs -f
    fi
    ;;
  migrate)
    require_env
    ${COMPOSE} exec -T app php /var/www/html/run_migration.php
    ;;
  db-backup)
    require_env
    mkdir -p "${BACKUP_DIR}"
    # shellcheck disable=SC1091
    source ".env"
    ${COMPOSE} exec -T db sh -c "mysqldump -u\"${DB_USER}\" -p\"${DB_PASS}\" \"${DB_NAME}\"" > "${BACKUP_DIR}/db_${TIMESTAMP}.sql"
    echo "Backup created: ${BACKUP_DIR}/db_${TIMESTAMP}.sql"
    ;;
  db-restore)
    require_env
    file="${2:-}"
    if [[ -z "${file}" ]]; then
      echo "Usage: ./scripts/manage.sh db-restore <file.sql>"
      exit 1
    fi
    if [[ ! -f "${file}" ]]; then
      echo "SQL file not found: ${file}"
      exit 1
    fi
    # shellcheck disable=SC1091
    source ".env"
    ${COMPOSE} exec -T db sh -c "mysql -u\"${DB_USER}\" -p\"${DB_PASS}\" \"${DB_NAME}\"" < "${file}"
    echo "Restore completed from: ${file}"
    ;;
  ssl-init)
    require_env
    # shellcheck disable=SC1091
    source ".env"
    ${COMPOSE} --profile tools run --rm certbot certonly \
      --webroot -w /var/www/certbot \
      --email "admin@${DOMAIN_NAME}" \
      --agree-tos --no-eff-email \
      -d "${DOMAIN_NAME}" -d "${DOMAIN_WWW}"
    ${COMPOSE} restart nginx
    ;;
  ssl-renew)
    ${COMPOSE} --profile tools run --rm certbot renew
    ${COMPOSE} restart nginx
    ;;
  *)
    usage
    exit 1
    ;;
esac
