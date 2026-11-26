# Progress – PHP Online-Shop

## Aktueller Stand

- Kapitel: 2 – Produkte darstellen (Grundlagen werden weiter geübt)
- zuletzt überprüfte Quest: ein Produkt als Objekt
- Status: `COMPLETED`
- aktuell bearbeitetes Thema: sichere HTML-Ausgabe vorbereiten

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

Eine Produktübersicht mit drei Produkten schrittweise aufbauen: einzelne Werte, Produktobjekte, Array und Schleife.

Eine Datenbank wurde noch nicht angelegt.

## Nächste Quest

Die offene Quest zur sicheren HTML-Ausgabe gemeinsam vorbereiten: Emanuel untersucht das Beispiel mit HTML im tatsächlichen Produktnamen in `index.php` und überlegt, welches Verhalten gewünscht ist. Danach Umsetzung mit `htmlspecialchars()` und Tests festlegen. Die Quest ist noch nicht abgeschlossen.

## Vereinbarte Eingrenzung

Der Mindestumfang aus `docs/SHOP_DESIGN.md` hat Vorrang. Bestände und zusätzliche Produktstatus sind Erweiterungen. Vor neuen Quests wird der nächste Schritt gemeinsam erarbeitet. Der Kernshop wird zunächst ohne Backend-Framework umgesetzt.
