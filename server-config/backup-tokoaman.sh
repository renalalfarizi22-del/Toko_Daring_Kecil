#!/usr/bin/env bash
set -euo pipefail

BACKUP_DIR="/var/backups/tokoaman"
DB_SRC="/opt/app/data/tokoaman.db"
APP_STORAGE="/opt/app/tokoaman/storage/app"
PASS_FILE="/etc/tokoaman-backup/backup.pass"
TS="$(date +%Y%m%d-%H%M%S)"
WORK_DIR="$(mktemp -d)"
ARCHIVE_NAME="tokoaman-backup-${TS}.tar.gz"
ENC_PATH="${BACKUP_DIR}/${ARCHIVE_NAME}.enc"

cleanup() {
    rm -rf "${WORK_DIR}"
}
trap cleanup EXIT

# 1. Snapshot konsisten SQLite meski mode WAL aktif
sqlite3 "${DB_SRC}" ".backup '${WORK_DIR}/tokoaman.db'"
INTEGRITY="$(sqlite3 "${WORK_DIR}/tokoaman.db" 'PRAGMA integrity_check;')"
if [[ "${INTEGRITY}" != "ok" ]]; then
    echo "Integrity check gagal: ${INTEGRITY}" >&2
    exit 1
fi

# 2. Sertakan berkas storage/app (tanpa session files)
mkdir -p "${WORK_DIR}/storage-app"
if [[ -d "${APP_STORAGE}" ]]; then
    cp -a "${APP_STORAGE}/." "${WORK_DIR}/storage-app/"
fi

# 3. Arsipkan lalu enkripsi AES-256-CBC (PBKDF2)
tar -C "${WORK_DIR}" -czf "${WORK_DIR}/${ARCHIVE_NAME}" tokoaman.db storage-app
openssl enc -aes-256-cbc -salt -pbkdf2 -iter 100000 \
    -pass "file:${PASS_FILE}" \
    -in "${WORK_DIR}/${ARCHIVE_NAME}" \
    -out "${ENC_PATH}"

chmod 600 "${ENC_PATH}"
sha256sum "${ENC_PATH}" > "${ENC_PATH}.sha256"
chmod 600 "${ENC_PATH}.sha256"

echo "Backup selesai: ${ENC_PATH}"
