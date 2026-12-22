# Porzi Tech auf WordPress bei Hostpoint

## Einrichten (einmal, etwa 15 Minuten)

1. **WordPress installieren.** Hostpoint Control Panel > Webhosting > Websites > 1-Klick-Apps > WordPress. Sprache Deutsch.
   Am besten zuerst auf einer Subdomain (z. B. `neu.porzi-tech.ch`), damit die heutige Website bis zum Schluss läuft.
   Bitte ein frisches WordPress nehmen, kein bestehendes mit alten Seiten.
2. **Theme hochladen.** In WordPress: Design > Themes > Theme hinzufügen > Theme hochladen > `porzi-tech.zip` > Installieren > Aktivieren.
   Meldet WordPress «Der Link, dem du gefolgt bist, ist abgelaufen» oder die Datei sei zu gross: Im Control Panel bei den PHP-Einstellungen `upload_max_filesize` und `post_max_size` auf 64M stellen (die Datei hat rund 7 MB).
3. **Inhalte anlegen.** Links im Menü: Porzi Tech > Einrichtung > «Inhalte einrichten». Danach stehen alle Seiten, Bilder, Videos und Menüs in Deutsch und Englisch.
4. **Durchklicken.** Alle Seiten kurz anschauen, auch auf dem Handy.
5. **Suchmaschinen sperren, solange es ein Test ist.** Einstellungen > Lesen > «Suchmaschinen davon abhalten». Beim Umschalten auf die richtige Adresse unbedingt wieder ausschalten.

## Auf porzi-tech.ch umschalten

1. Von der alten Website und ihrer Datenbank ein Backup machen.
2. Im Control Panel die Domain auf das Verzeichnis der neuen Website zeigen lassen, SSL (Let's Encrypt) einschalten.
3. In WordPress unter Einstellungen > Allgemein beide Adressen auf `https://www.porzi-tech.ch` stellen.
4. Einstellungen > Permalinks öffnen und einmal speichern.
5. Haken bei «Suchmaschinen davon abhalten» entfernen.

Die E-Mail-Adressen sind davon nicht betroffen, solange die MX-Einträge der Domain unverändert bleiben.

## Inhalte ändern

- **Text oder Bild auf einer Seite:** Seiten > Seite öffnen > Abschnitt anklicken. Rechts erscheinen die Felder, links sieht man das Ergebnis. Oben rechts speichern.
- **Bildausschnitt:** Beim Bild den Punkt auf das Wichtigste ziehen.
- **Galerie, Schritte, Zeitachse, Kundenlogos:** Einträge lassen sich hinzufügen, verschieben und löschen.
- **Telefon, Adresse, Bürozeiten, AGB:** Porzi Tech > Firmendaten. Gilt überall.
- **Karten auf der Startseite:** Kommen von selbst aus den drei Leistungsseiten.
- **«So arbeiten wir» und das Kontaktband:** Auf allen Seiten gleich. Einmal ändern, gilt überall (Abschnitt anklicken > Original bearbeiten).
- **Google-Titel und Beschreibung:** Seite öffnen > rechts «Seite» > «Porzi Tech: Google und Sprache».
- **Englisch:** Eigene Seiten unter `/en/`. Eine Änderung auf Deutsch übersetzt sich nicht von selbst, die englische Seite muss man auch anpassen.

## Pflege

- Automatische Updates für WordPress eingeschaltet lassen, starkes Passwort und Zwei-Faktor-Anmeldung verwenden.
- Es braucht keine Plugins. Jedes zusätzliche macht die Seite langsamer und angreifbarer.

## Für Entwickler

`node wordpress/build.mjs` baut `wordpress/dist/porzi-tech.zip`. Texte und Bilder für die Ersteinrichtung kommen aus `src/lib/content.ts` und `public/`,
Styles aus `src/index.css`. Eine neue Version des Themes (Version in `wordpress/theme/style.css` erhöhen) einfach wieder hochladen, die Inhalte bleiben.
