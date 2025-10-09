# 🏢 SYNAPTX AI - Ionos Datacenter Deployment Guide

## 📋 Ionos Hosting Optionen

### **1. Webhosting (Empfohlen für statische Seiten)**
- ✅ **Kosten:** Ab €1/Monat
- ✅ **SSL-Zertifikat:** Inklusive
- ✅ **Deutsche Server:** DSGVO-konform
- ✅ **FTP/SFTP Zugang**
- ✅ **Subdomain:** yourdomain.ionos.de

### **2. VPS (Virtual Private Server)**
- ✅ **Vollständige Kontrolle**
- ✅ **Node.js/Express möglich**
- ✅ **Docker Support**
- ✅ **Root-Zugang**

### **3. Cloud Server**
- ✅ **Skalierbar**
- ✅ **Load Balancing**
- ✅ **Auto-Scaling**

---

## 🚀 Deployment-Methoden

### **Methode 1: Webhosting (Einfachste Lösung)**

#### Schritt 1: Ionos Control Panel
1. **Login** in Ihr Ionos Control Panel
2. **Webhosting** → **Verwaltung** → **Dateimanager**
3. **Neuen Ordner erstellen:** `synaptx-ai` oder `public_html/synaptx-ai`

#### Schritt 2: Dateien hochladen
```bash
# Option A: FTP/SFTP (Empfohlen)
# FTP-Daten aus Ionos Control Panel holen
# Host: ftp.yourdomain.com
# Username: Ihr Ionos Username
# Password: Ihr Ionos Password

# Mit FileZilla oder ähnlichem Tool:
# 1. Verbindung zu FTP-Server
# 2. In Ordner /synaptx-ai/ wechseln
# 3. Alle Dateien hochladen
```

#### Schritt 3: Domain/Subdomain konfigurieren
```bash
# Option A: Subdomain erstellen
# synaptx.yourdomain.com → /synaptx-ai/

# Option B: Hauptdomain verwenden
# yourdomain.com → /public_html/
```

### **Methode 2: VPS/Cloud Server (Professionell)**

#### Schritt 1: Server Setup
```bash
# SSH Verbindung zu Ihrem Ionos VPS
ssh root@your-server-ip

# Nginx installieren
apt update
apt install nginx

# Node.js installieren (falls gewünscht)
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
apt-get install -y nodejs
```

#### Schritt 2: Dateien deployen
```bash
# Git Repository klonen
git clone https://github.com/your-username/synaptx-ai-website.git
cd synaptx-ai-website

# Oder Dateien per SCP hochladen
scp -r /Users/lukaskraus/ai-enterprise-website/* root@your-server-ip:/var/www/synaptx-ai/
```

#### Schritt 3: Nginx konfigurieren
```bash
# Nginx Config erstellen
nano /etc/nginx/sites-available/synaptx-ai

# Inhalt:
server {
    listen 80;
    server_name synaptx.yourdomain.com;
    root /var/www/synaptx-ai;
    index index.html;
    
    location / {
        try_files $uri $uri/ /index.html;
    }
    
    # SSL Redirect
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl;
    server_name synaptx.yourdomain.com;
    root /var/www/synaptx-ai;
    index index.html;
    
    # SSL Zertifikat (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/synaptx.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/synaptx.yourdomain.com/privkey.pem;
    
    location / {
        try_files $uri $uri/ /index.html;
    }
}

# Site aktivieren
ln -s /etc/nginx/sites-available/synaptx-ai /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

---

## 📁 Ionos-spezifische Dateistruktur

```
Ionos Webhosting:
├── public_html/                 # Hauptverzeichnis
│   ├── synaptx-ai/             # Ihr Projektordner
│   │   ├── index.html
│   │   ├── styles.css
│   │   ├── script.js
│   │   ├── logo.svg
│   │   └── .htaccess           # Apache Konfiguration
│   └── .htaccess               # Root .htaccess
```

---

## 🔧 Ionos Control Panel Konfiguration

### **1. SSL-Zertifikat aktivieren**
1. **Control Panel** → **SSL-Zertifikate**
2. **Let's Encrypt** aktivieren
3. **Domain hinzufügen:** synaptx.yourdomain.com

### **2. Subdomain erstellen**
1. **Control Panel** → **Domains & SSL**
2. **Subdomain hinzufügen**
3. **Name:** synaptx
4. **Verzeichnis:** /synaptx-ai/

### **3. DNS-Einstellungen**
```
# A-Record für Subdomain
synaptx.yourdomain.com → Ihre Server-IP

# CNAME für www
www.synaptx.yourdomain.com → synaptx.yourdomain.com
```

---

## 🚀 Automatisiertes Deployment Script

### **Deploy Script für Ionos**
```bash
#!/bin/bash
# deploy-to-ionos.sh

# Konfiguration
FTP_HOST="ftp.yourdomain.com"
FTP_USER="your-username"
FTP_PASS="your-password"
REMOTE_DIR="/synaptx-ai/"

# Lokaler Pfad
LOCAL_DIR="/Users/lukaskraus/ai-enterprise-website/"

echo "🚀 Deploying SYNAPTX AI to Ionos..."

# FTP Upload
lftp -u $FTP_USER,$FTP_PASS $FTP_HOST << EOF
cd $REMOTE_DIR
mirror -R $LOCAL_DIR . --exclude-glob .git* --exclude-glob node_modules*
quit
EOF

echo "✅ Deployment completed!"
echo "🌐 Website: https://synaptx.yourdomain.com"
```

### **Verwendung:**
```bash
chmod +x deploy-to-ionos.sh
./deploy-to-ionos.sh
```

---

## 📊 Performance Optimierung für Ionos

### **1. CDN aktivieren**
1. **Control Panel** → **Performance**
2. **CDN aktivieren**
3. **Caching-Regeln** konfigurieren

### **2. Gzip Compression**
- ✅ Bereits in `.htaccess` konfiguriert
- ✅ Automatische Kompression aktiviert

### **3. Browser Caching**
- ✅ Statische Assets: 1 Jahr
- ✅ HTML: 1 Stunde
- ✅ CSS/JS: 1 Monat

---

## 🔒 DSGVO-Compliance auf Ionos

### **1. Deutsche Server**
- ✅ **Standort:** Deutschland
- ✅ **DSGVO-konform**
- ✅ **Keine Datenweitergabe** außerhalb EU

### **2. SSL-Verschlüsselung**
- ✅ **HTTPS-Forcing** in .htaccess
- ✅ **Let's Encrypt** kostenlos
- ✅ **HSTS Headers**

### **3. Datenschutz-Headers**
- ✅ **CSP Headers** konfiguriert
- ✅ **X-Frame-Options**
- ✅ **Referrer-Policy**

---

## 🎯 Empfohlene Vorgehensweise

### **Für schnellen Start:**
1. **Webhosting** verwenden (€1/Monat)
2. **FTP-Upload** der Dateien
3. **Subdomain** erstellen: synaptx.yourdomain.com
4. **SSL aktivieren**

### **Für professionelle Nutzung:**
1. **VPS** verwenden (€5-10/Monat)
2. **Nginx** konfigurieren
3. **Docker** deployment
4. **Monitoring** einrichten

---

## 📞 Ionos Support

### **Kontakt:**
- **Telefon:** 0800 246 246 0
- **E-Mail:** support@ionos.de
- **Live-Chat:** Im Control Panel

### **Dokumentation:**
- **Hilfe-Center:** help.ionos.de
- **API-Dokumentation:** developer.ionos.com

---

## 🚨 Troubleshooting

### **Häufige Probleme:**

1. **404 Fehler**
   - Lösung: `.htaccess` richtig konfiguriert?

2. **SSL-Probleme**
   - Lösung: Let's Encrypt neu generieren

3. **Performance**
   - Lösung: CDN aktivieren, Caching prüfen

4. **FTP-Verbindung**
   - Lösung: Passive Mode aktivieren

---

**Nächste Schritte:**
1. **Ionos Control Panel** öffnen
2. **Neuen Ordner** erstellen
3. **Dateien hochladen**
4. **Subdomain** konfigurieren
5. **SSL aktivieren**
6. **Live gehen!** 🚀
