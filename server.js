const express = require('express');
const path = require('path');
const app = express();
const PORT = process.env.PORT || 3000;

// Statische Dateien servieren
app.use(express.static(path.join(__dirname)));

// Alle Routen zur index.html weiterleiten (für SPA)
app.get('*', (req, res) => {
  res.sendFile(path.join(__dirname, 'index.html'));
});

// Server starten
app.listen(PORT, () => {
  console.log(`🚀 SYNAPTX AI Website läuft auf Port ${PORT}`);
  console.log(`📱 Öffnen Sie: http://localhost:${PORT}`);
  console.log(`🌐 Für externe Zugriffe: http://0.0.0.0:${PORT}`);
});

// Graceful Shutdown
process.on('SIGTERM', () => {
  console.log('🛑 Server wird heruntergefahren...');
  process.exit(0);
});
