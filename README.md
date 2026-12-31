# Feldbuch Default

Schlankes Block-Theme im Erdton-Design (Sand, Waldgrün) für Seiten mit dem Plugin [Feldbuch](https://github.com/chillyconcane/feldbuch-plugin).

- Block-Theme (Full Site Editing), ab WordPress 6.4
- Seitenvorlage **"Feldbuch (volle Breite)"**: Kopfleiste und die Feldbuch-App auf ganzer Breite, ohne Seitentitel
- **Stile** unter Design > Editor > Stile: Wald (Standard), Wald & Rot, Weinrot, Nacht, Kornfeld. Das Feldbuch-Plugin übernimmt die Farben des gewählten Stils.
- **Einzelbeiträge** zeigen Beitragsbild, Titel, Datum und eine sichtbare Hinweisbox „Was bedeutet das?“.
- Aktualisiert sich selbst aus GitHub-Releases (Repo muss öffentlich sein)

## Installation
ZIP-Datei hochladen unter Design > Themes > Theme hinzufügen, aktivieren. Auf der Seite mit `[feldbuch]` unter Seiten-Einstellungen die Vorlage "Feldbuch (volle Breite)" wählen.

## Release
Workflow "Release veröffentlichen" (Actions) mit Version und "freigeben" starten. `style.css` (Version) und `functions.php` (FELDBUCH_DEFAULT_VERSION) müssen übereinstimmen.

## 1.0.1 – Einzelbeitrag zentriert

- **Einzelbeitragsseite:** Der Inhalt stand links am Rand, weil `.fbd-single` zwar eine Höchstbreite hatte, aber nicht zentriert war und keinen seitlichen Abstand bekam. Jetzt zentriert (`margin:auto`) mit 20 px Abstand links und rechts, auch auf schmalen Geräten. Betrifft alle Einzelbeiträge, nicht die Seiten.
- Keine Änderung an Vorlagen, Mustern oder Datenbank.

## 1.0.0 – Launch-Inhalte für agridoc.help

- **Startseite:** Das Muster „agridoc Startseite“ nennt das Free-Angebot (1 Benutzer und 2 verbundene Geräte je Betrieb) und verlinkt die PWA-Anleitung.
- **PWA-Anleitung:** Neues Muster „agridoc als App installieren“ mit Schritten für Android/Chrome, iPhone/iPad/Safari und Windows/macOS sowie Hinweisen zu Offline-Nutzung und Geräteverbindung.
- **Hilfe:** Die Hilfeseite verlinkt die PWA-Anleitung.
- Keine Datenbank- oder Plugin-Änderung.

## 0.3.0

- Kopfleiste: Logo und Titel, Hauptmenü (im Editor pflegbar), Anmelden/Abmelden mit Nutzername (`[fbd_account]`), Handy-Menü. Auf der Vorlage „Feldbuch (volle Breite)" kommt eine schmale Kopfleiste mit Menü hinter dem Symbol.
- Akzentfarbe sichtbar (Kopfleiste, Menü, Knöpfe), in „Wald & Rot" rot.
- Vorschaubild `screenshot.png`.

## 0.4.0 – agridoc

Logo (hell/dunkel; „Nacht" zeigt die dunkle Variante) in der Kopfleiste, Favicon, Muster „agridoc Startseite" mit Illustration (im Editor unter Muster einfügen). Der Theme-Slug `feldbuch-default` bleibt.

## 0.17.1 – Einzelbeitrag mit Bild und sichtbarer Hinweisbox

- Einzelbeiträge zeigen das Beitragsbild, den Titel, das Datum und den Inhalt.
- Die Hinweisbox „Was bedeutet das?“ ist auf Sand dunkel mit roter linker Kante sichtbar; alte Inline-Styles werden ebenfalls erfasst.
- Keine Datenbank- oder Plugin-Änderung.

## 0.17.0 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.16.7 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.16.6 – Versionsgleichstand

Keine Änderung am Aussehen. Theme und Plugin tragen dieselbe Versionsnummer.

## 0.16.5 – Ruhiger Header und klare An-/Abmeldebuttons

Die Kopfleiste hat nur noch eine feine 1-px-Trennlinie. Der aktive Hauptmenüpunkt ist mit einem 4-px-Balken über die ganze Linkbreite markiert; der Platz ist reserviert, damit die Navigation nicht springt. Bei Unterseiten wird der zugehörige Hauptpunkt markiert, ohne ihm ein falsches `aria-current` zu geben. Am Handy erscheint der Balken links im aufgeklappten Menü. Anmelden und Abmelden sind flächige Buttons in der Hauptfarbe mit weißem Text, 44-px-Ziel und sichtbarem Fokus; „Hilfe“ bleibt ein ruhiger Textlink.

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
