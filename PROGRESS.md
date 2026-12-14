# Progress – PHP Online-Shop

## Aktueller Stand

- Kapitel: 3 – MySQL und PDO
- zuletzt abgeschlossene Quest: PHP über PDO mit der Shop-Datenbank verbinden (`COMPLETED`)
- Stand am 08.12.2026: DrawDB-Diagramm, SQL-Export und Import geprüft. Der Referenzabgleich mit LAP2025 ist noch offen.
- aktuelle Programmierquest: Produkte aus der Datenbank abrufen (offen)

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
- Composer-Autoloading für `Model` und `Controller` eingerichtet. Die Startseite zeigt drei Produktobjekte aus `ProductController::userIndex()` per `foreach` an. PHP-Ausführung geprüft.
- Produktnamen und Beschreibungen werden bei der HTML-Ausgabe mit `htmlspecialchars()` maskiert.
- ER-Diagramm in DrawDB anhand von LAP2025 erstellt. Die sechs Tabellen sind `users`, `products`, `orders`, `order_products`, `addresses` und `activation_token`.
- Datenbank `onlineshop-lap` in phpMyAdmin angelegt. Der SQL-Export wurde separat in MariaDB getestet. Der Import ins Projekt wurde in phpMyAdmin und anhand der tatsächlichen Datenbankstruktur überprüft. Sechs Tabellen, 34 Spalten und fünf Fremdschlüssel entsprechen dem geprüften Export.
- Eine Kardinalität wurde in DrawDB anders dargestellt. Die tatsächlichen Fremdschlüssel und die Eindeutigkeit von `activation_token.user_id` wurden im SQL-Export und in MariaDB geprüft.
- Sechs Tabellen und fünf Fremdschlüssel im SQL-Entwurf `Controller/CORE/sql/tables.sql` geprüft. Die Token-Tabelle verknüpft `user_id` eindeutig mit `users.id`. Im SQL-Entwurf sind auch die Länge von `users.password` und `addresses.zip` korrigiert.
- Am 13.12.2026 die PDO-Verbindung in `Model/DB.php` abgenommen. `SELECT DATABASE()` bestätigte `onlineshop-lap` auf XAMPP-MariaDB (Port 3310). Der Konstruktor gibt keinen Testtext mehr aus. Die Startseite antwortete über Apache mit HTTP 200 und zeigte alle drei bisherigen Produkte.
- Der Verbindungsaufbau folgt LAP2025. Datenbankname und Verbindungsparameter sind lokal angepasst. Host und Port werden als getrennte Angaben im PDO-DSN gesetzt.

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
- Entitäten und Attribute modellieren, Primär- und Fremdschlüssel unterscheiden und Kardinalitäten (1:1, 1:n, n:m) lesen.
- n:m-Beziehungen mit Zwischentabellen abbilden und Bestellpositionen einer Bestellung und einem Produkt zuordnen.
- Datentypen und Constraints wie `UNSIGNED`, `NOT NULL`, `UNIQUE` und `AUTO_INCREMENT` vergleichen. Verstehen, wie ein Aktivierungstoken einem Benutzer zugeordnet wird.
- Konstruktor und Instanziierung, statische und normale Properties, Sichtbarkeit und Vererbung, Zugriff mit `self::` und `$this->` sowie PDO-DSN, Verkettung und Exceptions.

## Benötigt noch Übung

- fachliche Anforderungen selbst formulieren
- technische Entscheidungen anhand konkreter Probleme treffen
- Pflichtfelder fachlich bestimmen und mit `NOT NULL` abbilden
- Datentypen und Bedingungen verwenden
- Request und Response genauer nachvollziehen

## Nächster Meilenstein

Die Produktliste aus der Tabelle `products` laden und an die Startseite übergeben.

## Nächste Quest

Produkte zunächst in `Model/Product.php` über die bestehende PDO-Verbindung abrufen. Emanuel hat `SELECT * FROM products` bereits selbst gefunden. Danach die Abfrage für die Startseite auf aktive Produkte eingrenzen und Controller sowie Ausgabe auf die Datenbankergebnisse umstellen.

Beim Test am 09.12.2026 war die Projektdatenbank auf Homebrew-MySQL (Port 3306) nicht vorhanden. Der Import und der aktuelle PDO-Test sind auf XAMPP-MariaDB (Port 3310) verifiziert.

## Offener Referenzabgleich

Abweichungen zu LAP2025 gemeinsam klären und bewusste Unterschiede dokumentieren. Im importierten Schema ist `products.description` ein `MEDIUMTEXT` (durch den Export als `TEXT(65535)`) und in LAP2025 ein `TEXT`. `products.image` hat die Länge 512 gegenüber 510. `addresses.house_number` ist `VARCHAR(255)` gegenüber `INT`. Einige Spalten sind zusätzlich als `NOT NULL` definiert.

## Aufgabenreferenz und Gesamtumfang

Am 27.11.2026 wurde `docs/references/ToDo.docx` als Referenz aufgenommen. Die vollständige Aufgabenliste und Meilenstein-Zuordnung stehen in `docs/TODO.md`. Die Liste erweitert das Gesamtziel unter anderem um Administration, Verifizierung, Kontoeinstellungen, Adressen und Rechnungen. Die Aufnahme ist eine Planungsänderung; keine zusätzliche Programmierquest wurde dadurch abgeschlossen.

## Vereinbarte Eingrenzung

Der Mindestumfang aus `docs/SHOP_DESIGN.md` bildet den ersten Kern und den späteren Sechs-Stunden-Übungsdurchlauf. Danach folgen die weiteren geplanten Meilensteine aus `docs/TODO.md`. Bestände und zusätzliche Produktstatus sind weiterhin optionale Erweiterungen; die Bestellstatus aus der To-do-Referenz sind dagegen eingeplant. Vor neuen Quests wird der nächste Schritt gemeinsam erarbeitet. Fragen und Hinweise unterstützen das sokratische Lernen. Der Shop wird in PHP ohne Backend-Framework für Österreich umgesetzt. LAP2025 dient als technische Referenz.
