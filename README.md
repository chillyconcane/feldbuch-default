# Feldbuch Default

Schlankes Block-Theme im Erdton-Design (Sand, Waldgrün) für Seiten mit dem Plugin [Feldbuch](https://github.com/chillyconcane/feldbuch-plugin).

- Block-Theme (Full Site Editing), ab WordPress 6.4
- Seitenvorlage **"Feldbuch (volle Breite)"**: Kopfleiste und die Feldbuch-App auf ganzer Breite, ohne Seitentitel
- **Stile** unter Design > Editor > Stile: Wald (Standard), Wald & Rot, Weinrot, Nacht, Kornfeld. Das Feldbuch-Plugin übernimmt die Farben des gewählten Stils.
- Aktualisiert sich selbst aus GitHub-Releases (Repo muss öffentlich sein)

## Installation
ZIP-Datei hochladen unter Design > Themes > Theme hinzufügen, aktivieren. Auf der Seite mit `[feldbuch]` unter Seiten-Einstellungen die Vorlage "Feldbuch (volle Breite)" wählen.

## Release
Workflow "Release veröffentlichen" (Actions) mit Version und "freigeben" starten. `style.css` (Version) und `functions.php` (FELDBUCH_DEFAULT_VERSION) müssen übereinstimmen.

## 0.3.0

- Kopfleiste: Logo und Titel, Hauptmenü (im Editor pflegbar), Anmelden/Abmelden mit Nutzername (`[fbd_account]`), Handy-Menü. Auf der Vorlage „Feldbuch (volle Breite)" kommt eine schmale Kopfleiste mit Menü hinter dem Symbol.
- Akzentfarbe sichtbar (Kopfleiste, Menü, Knöpfe), in „Wald & Rot" rot.
- Vorschaubild `screenshot.png`.

## 0.4.0 – agridoc

Logo (hell/dunkel; „Nacht" zeigt die dunkle Variante) in der Kopfleiste, Favicon, Muster „agridoc Startseite" mit Illustration (im Editor unter Muster einfügen). Der Theme-Slug `feldbuch-default` bleibt.

## 0.16.0 – Versionsgleichstand und Hilfe im Konto-Menü

`fbd_account` zeigt angemeldeten Benutzern „Hilfe“ direkt vor „Abmelden“. Der Link öffnet die App mit `#hilfe`; ohne App-Seite führt er zur statischen Kurzhilfe des Plugins. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.15.6 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.15.5 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.15.0 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.13.0 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen ab jetzt dieselbe Versionsnummer.

## 0.6.0 – zwei Menüs

Besucher-Menü (abgemeldet: Willkommen, Funktionen, Vorteile …) und Mitglieder-Menü (angemeldet: Mein Betrieb und Arbeitsseiten). Zuordnung unter Design > Menüs > Positionen (Block-Theme: Menü im Editor anlegen und einer Position zuweisen). Ohne Zuordnung gilt automatisch: Besucher sehen Startseite und alle Seiten ohne App, Mitglieder nur die Seiten mit `[feldbuch]`. Funktionen und Vorteile bleiben per Adresse für alle aufrufbar.
