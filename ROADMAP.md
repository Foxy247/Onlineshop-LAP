# Roadmap – PHP Online-Shop

## Ziel

Dieses Projekt dient dazu, einen einfachen browserbasierten Online-Shop selbst zu planen, zu programmieren, zu testen und zu verstehen.

Die Lernphase darf länger dauern. Nach ausreichender Übung soll der definierte Kernshop innerhalb von sechs Stunden erneut programmiert werden können.

Die Roadmap beschreibt große Lern- und Entwicklungsabschnitte. Konkrete Mini-Quests entstehen jeweils aus dem aktuellen Projektstand.

Der Mindestumfang aus `docs/SHOP_DESIGN.md` hat Vorrang vor Erweiterungen. Nach Übungsdurchläufen werden Zeitbedarf und Umfang überprüft; die Machbarkeit in sechs Stunden wird nicht vorausgesetzt. Tests und Fehlersuche gehören zum Zeitbudget. Bei Zeitproblemen werden optionale Funktionen zurückgestellt, nicht grundlegende Sicherheit oder Datenintegrität.

Vor jeder Mini-Quest werden Problem, mögliche Lösungswege und der nächste kleine Schritt gemeinsam besprochen.

Laravel ist seit dem 17.11.2026 als Backend-Framework gewählt. PHP-Grundlagen bleiben Teil des Lernwegs; der bisherige Übungscode wird schrittweise übertragen. Laravel ist noch nicht installiert. Der Shop dient zugleich als Übungsbeispiel für übertragbare Webanwendungs-Kenntnisse; die konkrete LAP-Aufgabe muss kein Shop sein. Die sechs Stunden bleiben ein internes Übungsziel und keine hier bestätigte Prüfungszeit.

## Kapitel 0 – Agent Harness und Projektgrundlagen

- Arbeitsregeln für Codex festlegen
- Lernziele und Shopumfang dokumentieren
- Fortschrittsdatei vorbereiten
- Entwicklungsumgebung prüfen
- Git-Grundlagen anwenden

## Kapitel 1 – PHP und der erste Request

- erste PHP-Seite im Browser ausführen
- PHP-Ausgabe verstehen
- Variablen und Datentypen verwenden
- Bedingungen, Schleifen und Funktionen einsetzen
- HTTP Request und HTTP Response kennenlernen

## Kapitel 2 – Produkte darstellen

- ein Produkt objektorientiert beschreiben
- mehrere Produkte verwalten
- Produktdaten mit PHP ausgeben
- Produktübersicht darstellen
- dynamische Werte sicher in HTML ausgeben

## Übergang nach Kapitel 2 – Laravel kennenlernen

- PHP-Laufzeiten, Composer und die Laravel-Voraussetzungen unterscheiden und prüfen
- bestehenden Übungsstand erhalten und die Laravel-Projektstruktur gemeinsam vorbereiten
- Laravel einrichten und lokal mit einer passenden PHP-Version ausführen
- tatsächlich erzeugte Dateien und den Einstiegspunkt der Anwendung untersuchen
- Artisan, Namespaces und Composer-Autoloading am konkreten Beispiel kennenlernen
- eine einfache Webroute und eine Blade-View verstehen
- Daten an eine View übergeben und dynamische Werte sicher ausgeben
- Produktdarstellung schrittweise in Route, Controller und View übertragen

## Kapitel 3 – MySQL, SQL und Laravel-Datenzugriff

- Datenbank und Produkttabelle erstellen
- Primärschlüssel und passende Datentypen verstehen
- SQL-Abfragen selbst schreiben und erklären
- PDO und Prepared Statements bei Bedarf in einer kleinen Grundlagenübung nachvollziehen
- Laravel-Datenbankkonfiguration und Umgebungsvariablen verstehen; keine Zugangsdaten committen
- Produkttabelle mit einer Migration erstellen und Testdaten anlegen
- Produkte mit Query Builder und Eloquent speichern und auslesen
- Tabellenbeziehungen und Parameterbindung verstehen; SQL trotz ORM weiter üben
- Datenbankfehler systematisch untersuchen

## Kapitel 4 – MVC in Laravel vertiefen

- Request Flow nachvollziehen
- Model, View und Controller unterscheiden
- Webrouten, Middleware, Controller, Eloquent-Models und Blade-Views zuordnen
- Darstellung, Steuerung und Datenzugriff trennen
- bestehende Produktdarstellung schrittweise strukturieren
- nur notwendige Abstraktionen einführen

## Kapitel 5 – Warenkorb

- Zweck und Lebenszyklus einer Session verstehen
- Laravel-Sessionzugriff verwenden und vom manuellen `session_start()` unterscheiden
- Produkt-ID und Menge entgegennehmen
- Eingaben serverseitig validieren
- Produkte zum Warenkorb hinzufügen
- Warenkorb anzeigen
- Mengen verändern
- Produkte entfernen
- Gesamtsumme serverseitig berechnen
- manipulierte Browserwerte erkennen und abwehren

## Kapitel 6 – Registrierung und Login

- Benutzer in der Datenbank speichern
- Registrierungsdaten validieren
- Laravels Authentifizierung und Hash-Funktionen verwenden und die zugrunde liegenden Passwortkonzepte erklären
- angemeldete Benutzer in der Session verwalten
- Authentifizierung und Autorisierung unterscheiden

## Kapitel 7 – Bestellung und Checkout

- Bestellungen und Bestellpositionen modellieren
- Warenkorbdaten vor dem Kauf erneut prüfen
- Produktpreise serverseitig laden
- historischen Bestellpreis speichern
- Bestellung und Bestellpositionen gemeinsam speichern
- Grundlagen von Datenbanktransaktionen anwenden
- nur eigene Bestellungen anzeigen

## Kapitel 8 – Sicherheit und Qualität

- Eingaben validieren
- Ausgaben gegen XSS absichern
- SQL Injection mit Prepared Statements verhindern
- zustandsverändernde Formulare gegen CSRF schützen
- Sessions sicher verwenden
- Benutzer- und Eigentumsrechte prüfen
- Fehler systematisch debuggen
- wichtige Abläufe manuell testen

## Kapitel 9 – Sechs-Stunden-Abschlussdurchlauf

Der Kernshop wird nach der Lernphase erneut von Grund auf umgesetzt.

Zum Kern gehören:

- Laravel-Projektgrundlage und MySQL-Anbindung
- Produktliste aus MySQL
- Session-Warenkorb
- Mengenänderung und Entfernen
- serverseitige Gesamtsumme
- Registrierung und Login
- einfache Bestellung
- Bestellpositionen mit historischem Preis
- grundlegende Validierung und Sicherheit
- abschließender Funktions- und Verständnischeck

Während des Abschlussdurchlaufs wird dokumentiert:

- welche Bereiche sicher beherrscht werden
- wo Zeit verloren geht
- welche Fehler wiederholt auftreten
- welche Konzepte noch geübt werden müssen

Danach werden kleine abweichende Aufgabenstellungen geübt, beispielsweise Kursanmeldungen oder eigene Inserate. Schwerpunkt ist die selbstständige Übertragung von Datenmodellierung, Rechten und Abläufen; ein kompletter zweiter Anwendungstyp gehört nicht automatisch zum Kernshop.

## Spätere Erweiterungen

Diese Funktionen gehören nicht automatisch zum Sechs-Stunden-Kern:

- Produktdetailseite
- Kategorien und Suche
- Produktbilder und Datei-Uploads
- mehrere Liefer- und Rechnungsadressen
- Passwortänderung
- Administrationsbereich
- Lagerverwaltung
- Bestandsprüfungen und zusätzliche Produktstatus
- Rabatte und Gutscheine
- E-Mail-Versand
- Zahlungsanbieter
- komplexeres Routing
- JavaScript- und Fetch-Erweiterungen

Erweiterungen werden nur eingeführt, wenn ihr konkreter Nutzen für den aktuellen Shop erklärt werden kann.
