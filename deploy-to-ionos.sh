#!/bin/bash

# SYNAPTX AI - Ionos Deployment Script
# Automatisiertes Deployment zu Ihrem Ionos Datacenter

echo "🏢 SYNAPTX AI - Ionos Deployment"
echo "================================="

# Konfiguration - Bitte anpassen!
FTP_HOST="ftp.yourdomain.com"          # Ihr Ionos FTP-Host
FTP_USER="your-username"               # Ihr Ionos Username
FTP_PASS="your-password"               # Ihr Ionos Password
REMOTE_DIR="/synaptx-ai/"              # Zielordner auf Ionos
LOCAL_DIR="/Users/lukaskraus/ai-enterprise-website/"

# Farben für Output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Funktionen
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Prüfe ob lftp installiert ist
check_dependencies() {
    print_status "Prüfe Dependencies..."
    
    if ! command -v lftp &> /dev/null; then
        print_error "lftp ist nicht installiert!"
        echo "Installation:"
        echo "  macOS: brew install lftp"
        echo "  Ubuntu: sudo apt install lftp"
        echo "  CentOS: sudo yum install lftp"
        exit 1
    fi
    
    print_success "lftp ist verfügbar"
}

# Prüfe lokale Dateien
check_local_files() {
    print_status "Prüfe lokale Dateien..."
    
    if [ ! -f "$LOCAL_DIR/index.html" ]; then
        print_error "index.html nicht gefunden in $LOCAL_DIR"
        exit 1
    fi
    
    if [ ! -f "$LOCAL_DIR/styles.css" ]; then
        print_error "styles.css nicht gefunden in $LOCAL_DIR"
        exit 1
    fi
    
    if [ ! -f "$LOCAL_DIR/logo.svg" ]; then
        print_error "logo.svg nicht gefunden in $LOCAL_DIR"
        exit 1
    fi
    
    print_success "Alle erforderlichen Dateien gefunden"
}

# Teste FTP-Verbindung
test_ftp_connection() {
    print_status "Teste FTP-Verbindung zu $FTP_HOST..."
    
    lftp -u $FTP_USER,$FTP_PASS $FTP_HOST << EOF
ls
quit
EOF
    
    if [ $? -eq 0 ]; then
        print_success "FTP-Verbindung erfolgreich"
    else
        print_error "FTP-Verbindung fehlgeschlagen!"
        echo "Bitte prüfen Sie:"
        echo "  - FTP-Host: $FTP_HOST"
        echo "  - Username: $FTP_USER"
        echo "  - Password: $FTP_PASS"
        exit 1
    fi
}

# Erstelle Backup
create_backup() {
    print_status "Erstelle Backup der aktuellen Version..."
    
    BACKUP_DIR="/tmp/synaptx-ai-backup-$(date +%Y%m%d-%H%M%S)"
    mkdir -p $BACKUP_DIR
    
    lftp -u $FTP_USER,$FTP_PASS $FTP_HOST << EOF
cd $REMOTE_DIR
mirror -R . $BACKUP_DIR
quit
EOF
    
    if [ $? -eq 0 ]; then
        print_success "Backup erstellt: $BACKUP_DIR"
    else
        print_warning "Backup fehlgeschlagen - fahre trotzdem fort"
    fi
}

# Deploy Dateien
deploy_files() {
    print_status "Deploye Dateien zu Ionos..."
    
    lftp -u $FTP_USER,$FTP_PASS $FTP_HOST << EOF
cd $REMOTE_DIR
mirror -R $LOCAL_DIR . --exclude-glob .git* --exclude-glob node_modules* --exclude-glob .DS_Store --exclude-glob Thumbs.db
quit
EOF
    
    if [ $? -eq 0 ]; then
        print_success "Dateien erfolgreich hochgeladen"
    else
        print_error "Upload fehlgeschlagen!"
        exit 1
    fi
}

# Prüfe Deployment
verify_deployment() {
    print_status "Prüfe Deployment..."
    
    # Teste ob index.html erreichbar ist
    if curl -s -o /dev/null -w "%{http_code}" "https://$FTP_HOST/synaptx-ai/" | grep -q "200\|301\|302"; then
        print_success "Website ist erreichbar"
    else
        print_warning "Website möglicherweise nicht erreichbar - prüfen Sie manuell"
    fi
}

# Zeige Deployment-Info
show_deployment_info() {
    echo ""
    echo "🎉 Deployment abgeschlossen!"
    echo "=========================="
    echo "🌐 Website URL: https://$FTP_HOST/synaptx-ai/"
    echo "📁 Remote Directory: $REMOTE_DIR"
    echo "📅 Deployment Zeit: $(date)"
    echo ""
    echo "📋 Nächste Schritte:"
    echo "  1. Website testen: https://$FTP_HOST/synaptx-ai/"
    echo "  2. SSL-Zertifikat prüfen"
    echo "  3. Subdomain konfigurieren (optional)"
    echo "  4. DNS-Einstellungen prüfen"
    echo ""
    echo "🔧 Ionos Control Panel:"
    echo "  - SSL-Zertifikate aktivieren"
    echo "  - Subdomain erstellen"
    echo "  - CDN aktivieren (optional)"
}

# Hauptfunktion
main() {
    echo "Starte Deployment zu Ionos Datacenter..."
    echo ""
    
    # Prüfe Konfiguration
    if [ "$FTP_HOST" = "ftp.yourdomain.com" ]; then
        print_error "Bitte konfigurieren Sie die FTP-Daten im Script!"
        echo "Bearbeiten Sie die Variablen am Anfang des Scripts:"
        echo "  FTP_HOST, FTP_USER, FTP_PASS, REMOTE_DIR"
        exit 1
    fi
    
    # Führe Deployment-Schritte aus
    check_dependencies
    check_local_files
    test_ftp_connection
    create_backup
    deploy_files
    verify_deployment
    show_deployment_info
}

# Script ausführen
main "$@"
