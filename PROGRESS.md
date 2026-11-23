# Progress – PHP Online-Shop

## Aktueller Stand

- Kapitel: 2 – Produkte darstellen (Grundlagen werden weiter geübt)
- zuletzt überprüfte Quest: ein Produkt als Objekt
- Status: `COMPLETED`
- aktuell bearbeitetes Thema: Laravel-Übergang vorbereiten; sichere HTML-Ausgabe bleibt offen

## Erledigte Schritte

- Referenz-Repositories und lokalen LAP2025-Shop als Lernmaterial analysiert
- Sechs-Stunden-Kernshop eingegrenzt
- Lernphase und späteren Abschlussdurchlauf getrennt
- `AGENTS.md`, `ROADMAP.md` und `README.md` erstellt und überprüft
- `docs/SHOP_DESIGN.md`, `docs/ARCHITECTURE.md` und `docs/LEARNING_GOALS.md` erstellt und überprüft
- Projekt unter XAMPP-htdocs eingerichtet und Git-Verwaltung überprüft
- `index.php` mit HTML und PHP-Ausgabe erstellt und über Apache erfolgreich abgerufen
- erneute Browser-Anfrage beim Neuladen erklärt
- Shopname und Begrüßung aus Variablen ausgegeben; Code und Verständnis überprüft
- Bedingte Anzeige mit `if` / `else` umgesetzt; beide Zustände und Verständnis überprüft
- Ein Produkt mit Namen, Beschreibung und ganzzahligem Centpreis dargestellt
- Klasse `Product` mit drei typisierten Properties angelegt; Objekt erzeugt und Properties korrekt ausgegeben

## Geübte Konzepte

- Verantwortlichkeiten zwischen Harness-Dateien trennen
- große Kapitel von Mini-Quests unterscheiden
- fachliches Verhalten von technischer Architektur unterscheiden
- Lernziele getrennt von Funktionen beschreiben
- Kernfunktionen von späteren Erweiterungen abgrenzen
- Webserver und Datenbankserver unterscheiden
- PHP mit `echo` ausgeben
- Variablenname und Wert unterscheiden
- Zuweisung vor dem Auslesen erklären
- boolesche Werte und Auswahl eines `if`- oder `else`-Zweigs erklären
- Strings und ganze Zahlen unterscheiden; Preis mit einer Menge multiplizieren
- HTML mit PHP-Kurzausgabe und alternativer `if`-Syntax kombinieren
- Objekt und einzelne Property unterscheiden; Properties mit `->` setzen und auslesen

## Benötigt noch Übung

- fachliche Anforderungen selbst formulieren
- technische Entscheidungen anhand konkreter Probleme treffen
- Fortschritt nach überprüften Quests knapp dokumentieren
- Datentypen und Bedingungen verwenden
- Request und Response genauer nachvollziehen

## Nächster Meilenstein

Die Laravel-Entwicklungsumgebung gemeinsam vorbereiten und den bisherigen Produktablauf schrittweise in Laravel nachvollziehen. Die geplante Produktübersicht mit drei Produkten bleibt ein späterer Meilenstein.

Laravel und eine Datenbankanbindung sind noch nicht im Projekt eingerichtet. Die Datei `index.php` ist weiterhin der bisherige PHP-Übungsstand.

## Technologieentscheidung vom 17.11.2026

- Emanuel hat Laravel als Backend-Framework für den Online-Shop gewählt. PHP bleibt die Programmiersprache.
- Architektur, Roadmap und Lernziele berücksichtigen den schrittweisen Übergang zu Laravel mit serverseitigen Blade-Views, MySQL, Query Builder und Eloquent.
- Lokal geprüft: XAMPP-CLI verwendet PHP 8.0.28; im Terminal stehen PHP 8.5.12 und Composer 2.8.12 aus `~/.config/herd-lite/bin` zur Verfügung. Das bestätigt noch keine funktionsfähige Laravel-Installation oder passende Apache-Laufzeit.
- Ziel für die Einrichtung ist Laravel 13 mit mindestens PHP 8.3 laut offizieller Dokumentation. Abhängigkeiten, Erweiterungen und konkrete Version werden bei der Installation geprüft. XAMPPs bisherige PHP-Laufzeit genügt dafür nicht.
- Diese Entscheidung dokumentiert den neuen Lernweg, nicht neu nachgewiesene Laravel-Kenntnisse. Die zuletzt überprüfte Quest und ihr Status bleiben unverändert.

## Nächste Quest

Zunächst gemeinsam klären, welche PHP-Laufzeit die Laravel-Anwendung ausführen soll, wofür Composer benötigt wird und wie der bestehende Übungsstand beim Einrichten erhalten bleibt. Erst nach diesem Planungsgespräch die kleine Einrichtungsquest formulieren.

Die bisherige Quest zur sicheren HTML-Ausgabe bleibt offen: Emanuel soll das Verhalten von HTML im Produktnamen untersuchen und später auch Blades standardmäßig escapte Ausgabe erklären und testen können. Sie ist durch die Framework-Entscheidung nicht abgeschlossen.

## Vereinbarte Eingrenzung

Der Mindestumfang aus `docs/SHOP_DESIGN.md` hat Vorrang; Bestände und zusätzliche Produktstatus sind Erweiterungen. Vor neuen Quests wird der nächste Schritt gemeinsam erarbeitet. Diese Entscheidung ist kein Nachweis neuer Programmierkenntnisse.
