# Multi-stage build für optimale Performance
FROM node:18-alpine AS builder

WORKDIR /app

# Package.json kopieren und Dependencies installieren
COPY package*.json ./
RUN npm ci --only=production

# Anwendung kopieren
COPY . .

# Production stage
FROM nginx:alpine

# Nginx Konfiguration kopieren
COPY nginx.conf /etc/nginx/nginx.conf

# Statische Dateien kopieren
COPY --from=builder /app /usr/share/nginx/html

# Port freigeben
EXPOSE 80

# Nginx starten
CMD ["nginx", "-g", "daemon off;"]
