# 🚀 SYNAPTX AI Website - Deployment Guide

## Schnellstart - Lokaler Server

### Option 1: Mit Node.js (Empfohlen)
```bash
# 1. In den Projektordner wechseln
cd /Users/lukaskraus/ai-enterprise-website

# 2. Dependencies installieren
npm install

# 3. Server starten
npm start
# oder
npm run dev
```

### Option 2: Mit Python (Falls Node.js nicht installiert)
```bash
# Python 3
python3 -m http.server 3000

# Python 2
python -m SimpleHTTPServer 3000
```

### Option 3: Mit PHP
```bash
php -S localhost:3000
```

---

## 🌐 Live Deployment Optionen

### 1. **Netlify (Kostenlos & Empfohlen)**

#### Methode A: Drag & Drop
1. Gehen Sie zu [netlify.com](https://netlify.com)
2. Ziehen Sie den Ordner `ai-enterprise-website` in den Drop-Bereich
3. Ihre Seite ist sofort live!

#### Methode B: GitHub Integration
```bash
# 1. GitHub Repository erstellen
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/username/synaptx-ai-website.git
git push -u origin main

# 2. Netlify mit GitHub verbinden
# 3. Automatisches Deployment bei jedem Push
```

**Vorteile:**
- ✅ Kostenlos
- ✅ Automatische HTTPS
- ✅ CDN
- ✅ Custom Domain
- ✅ Form-Handling

### 2. **Vercel**

```bash
# 1. Vercel CLI installieren
npm i -g vercel

# 2. Deployen
vercel --prod

# 3. Custom Domain hinzufügen (optional)
vercel domains add your-domain.com
```

### 3. **GitHub Pages**

```bash
# 1. Repository erstellen
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/username/synaptx-ai-website.git
git push -u origin main

# 2. GitHub Pages aktivieren:
# - Repository Settings → Pages
# - Source: Deploy from a branch
# - Branch: main
# - Folder: / (root)
```

**URL:** `https://username.github.io/synaptx-ai-website`

### 4. **Firebase Hosting**

```bash
# 1. Firebase CLI installieren
npm install -g firebase-tools

# 2. Login
firebase login

# 3. Projekt initialisieren
firebase init hosting

# 4. Deployen
firebase deploy
```

### 5. **AWS S3 + CloudFront**

```bash
# 1. AWS CLI installieren
# 2. Bucket erstellen
aws s3 mb s3://synaptx-ai-website

# 3. Dateien hochladen
aws s3 sync . s3://synaptx-ai-website --delete

# 4. Website hosting aktivieren
aws s3 website s3://synaptx-ai-website --index-document index.html
```

---

## 🐳 Docker Deployment

### Lokal mit Docker
```bash
# 1. Docker Image bauen
docker build -t synaptx-ai-website .

# 2. Container starten
docker run -p 80:80 synaptx-ai-website

# 3. Öffnen: http://localhost
```

### Docker Hub
```bash
# 1. Image taggen
docker tag synaptx-ai-website username/synaptx-ai-website

# 2. Zu Docker Hub pushen
docker push username/synaptx-ai-website

# 3. Auf Server deployen
docker run -p 80:80 username/synaptx-ai-website
```

---

## ☁️ Cloud Provider

### **Heroku**
```bash
# 1. Heroku CLI installieren
# 2. App erstellen
heroku create synaptx-ai-website

# 3. Deployen
git push heroku main
```

### **DigitalOcean App Platform**
1. GitHub Repository verbinden
2. Build Command: `npm run build`
3. Run Command: `npm start`
4. Deploy!

### **Google Cloud Run**
```bash
# 1. Google Cloud CLI installieren
# 2. Projekt konfigurieren
gcloud config set project YOUR_PROJECT_ID

# 3. Deployen
gcloud run deploy --source .
```

---

## 🔧 Production Optimierungen

### 1. **Performance**
- ✅ Gzip Compression (bereits in nginx.conf)
- ✅ Browser Caching
- ✅ Minification (optional)
- ✅ CDN (automatisch bei Netlify/Vercel)

### 2. **SEO**
- ✅ Meta Tags
- ✅ Open Graph
- ✅ Sitemap (optional)
- ✅ Google Analytics (optional)

### 3. **Security**
- ✅ HTTPS (automatisch bei modernen Hostern)
- ✅ Security Headers (in nginx.conf)
- ✅ CSP Headers

---

## 📊 Monitoring & Analytics

### Google Analytics hinzufügen
```html
<!-- In index.html vor </head> einfügen -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

### Uptime Monitoring
- **UptimeRobot** (kostenlos)
- **Pingdom**
- **StatusCake**

---

## 🚨 Troubleshooting

### Häufige Probleme:

1. **404 Fehler bei direkten Links**
   - Lösung: `try_files $uri $uri/ /index.html;` in nginx.conf

2. **CORS Fehler**
   - Lösung: Proper CORS Headers setzen

3. **SSL Zertifikat**
   - Lösung: Let's Encrypt oder automatisch bei Netlify/Vercel

4. **Performance**
   - Lösung: CDN, Gzip, Browser Caching

---

## 📞 Support

Bei Problemen:
1. Logs überprüfen
2. Browser DevTools
3. Network Tab analysieren
4. GitHub Issues erstellen

---

**Empfohlener Workflow:**
1. **Entwicklung:** Lokaler Server (`npm run dev`)
2. **Testing:** Netlify Preview
3. **Production:** Netlify/Vercel mit Custom Domain
4. **Monitoring:** Google Analytics + UptimeRobot
