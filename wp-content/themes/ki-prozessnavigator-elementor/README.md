# KI ProzessNavigator Elementor Theme

Dieses Theme bildet die aktuelle Landingpage von [ki-prozessnavigator.de](https://ki-prozessnavigator.de/) nach und ist so vorbereitet, dass die Inhalte bei Bedarf mit Elementor Pro weiterbearbeitet werden können.

## Installation

1. Das Verzeichnis `ki-prozessnavigator-elementor` als ZIP archivieren.
2. In WordPress unter `Design → Themes → Theme hochladen` das ZIP hochladen und aktivieren.
3. Optional ein Kind-Theme erstellen, wenn Core-Anpassungen nötig sind.

## Elementor-Nutzung

- Die Startseite verwendet automatisch die statische Vorlage aus dem Theme.
- Sobald die Seite mit Elementor bearbeitet und veröffentlicht wird, erkennt das Theme dies und zeigt stattdessen das Elementor-Layout an.
- Über den Theme Builder von Elementor können Header und Footer überschrieben werden (die Theme-Locations sind bereits registriert).

## Inhalte & Assets

- Styles: `assets/css/custom.css`
- JavaScript: `assets/js/custom.js`
- Bilder: `assets/images/`

## Hinweise

- Für die Kontakt-Schaltflächen existiert aktuell kein eigener Abschnitt – dieser kann problemlos via Elementor ergänzt werden.
- Die Texte sind als Übersetzungs-Strings hinterlegt (`Textdomain: ki-prozessnavigator`). Bei Bedarf können Übersetzungsdateien in `languages/` abgelegt werden.
- Nach der Aktivierung bitte die Menüs (`Design → Menüs`) den Positionen „Hauptnavigation“ und „Footer-Navigation“ zuweisen.
