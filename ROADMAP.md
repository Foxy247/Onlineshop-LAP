# Roadmap – PHP Online-Shop

## Ziel

Dieses Projekt dient dazu, einen einfachen browserbasierten Online-Shop selbst zu planen, zu programmieren, zu testen und zu verstehen.

Die Lernphase darf länger dauern. Nach ausreichender Übung soll der definierte Kernshop innerhalb von sechs Stunden erneut programmiert werden können.

Die Roadmap beschreibt große Lern- und Entwicklungsabschnitte. Konkrete Mini-Quests entstehen jeweils aus dem aktuellen Projektstand.

Der gewünschte Gesamtumfang steht in `docs/TODO.md` auf Grundlage von `docs/references/ToDo.docx`. Der Mindestumfang aus `docs/SHOP_DESIGN.md` wird als erster Kern aufgebaut; anschließend folgen die weiteren geplanten Meilensteine der Referenz. Nach Übungsdurchläufen werden Zeitbedarf und Umfang überprüft. Das Sechs-Stunden-Ziel umfasst auch Tests und Fehlersuche. Bei Zeitproblemen werden optionale Funktionen zurückgestellt. Grundlegende Sicherheit und Datenintegrität bleiben erforderlich.

Vor jeder Mini-Quest werden Problem, mögliche Lösungswege und der nächste kleine Schritt gemeinsam besprochen.

Der Shop wird zunächst in PHP ohne Backend-Framework aufgebaut. Er dient als Übungsbeispiel für Kenntnisse, die sich auf andere Webanwendungen übertragen lassen. Die sechs Stunden sind ein internes Übungsziel.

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

## Kapitel 3 – MySQL und PDO

- Datenbank und Produkttabelle erstellen
- Primärschlüssel und passende Datentypen verstehen
- PDO-Verbindung herstellen
- Produkte mit SQL speichern und auslesen
- Prepared Statements verwenden
- Datenbankfehler systematisch untersuchen

## Kapitel 4 – Einfache MVC-Struktur

- Request Flow nachvollziehen
- Model, View und Controller unterscheiden
- Darstellung, Steuerung und Datenzugriff trennen
- bestehende Produktdarstellung schrittweise strukturieren
- nur notwendige Abstraktionen einführen

## Kapitel 5 – Warenkorb

- Session starten und verstehen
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
- Passwörter mit `password_hash()` speichern
- Login mit `password_verify()` prüfen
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

- Projektgrundlage und PDO-Verbindung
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

Danach werden kleine abweichende Aufgabenstellungen geübt, beispielsweise Kursanmeldungen oder eigene Inserate. Schwerpunkt ist die selbstständige Übertragung von Datenmodellierung, Rechten und Abläufen.

## Kapitel 10 – Verifizierung und Kontoeinstellungen

- E-Mail-Verifizierung nach der Registrierung planen und umsetzen
- Kontoeinstellungen für Adresse, Passwort und allgemeine Informationen entwickeln
- Änderungsrechte und Validierung prüfen
- Einzelheiten vor den Quests gemeinsam festlegen

## Kapitel 11 – Vollständiger Checkout und Rechnungen

- Bedeutung von „Email“ im Checkout klären und umsetzen
- Lieferadresse, Rechnungsadresse und Zahlungsart auswählen
- Rechnung erzeugen und als PDF bei den eigenen Bestellungen abrufen
- Bestellstatus „in progress“ festlegen und zum bisherigen `pending` abgrenzen
- historische Bestelldaten und Zugriffsschutz erhalten

## Kapitel 12 – Administration und Auswertungen

- Benutzer anlegen, anzeigen, ändern und löschen (CRUD) sowie „User Verification“ konkretisieren
- Produkte verwalten (CRUD)
- Bestellungen administrativ anzeigen
- Status „Delivered“ und „Canceled“ mit erlaubten Übergängen umsetzen
- gewünschte Analytics-Kennzahlen klären und darstellen
- Adminrechte serverseitig prüfen und bestehende Bestelldaten bei Änderungen schützen

Diese Kapitel sind feste Ziele des Gesamtprojekts aus `docs/TODO.md`. Ihre Reihenfolge kann nach Lernstand und Abhängigkeiten angepasst werden. Der vollständige Shop ist erst nach Prüfung aller vereinbarten To-dos erreicht; Kapitel 9 prüft lediglich den kleineren Übungskern.

## Weitere Funktionen außerhalb des Übungskerns

Diese Funktionen gehören nicht automatisch zum Sechs-Stunden-Kern. Die in `docs/TODO.md` aufgeführten Funktionen (insbesondere Adressen, Passwortänderung und Administration) sind bereits für das Gesamtprojekt eingeplant. Nur die übrigen Punkte dieser Liste bleiben optional:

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

Für alle weiteren Funktionen werden Nutzen, Umfang und Voraussetzungen vor der jeweiligen Quest erklärt. Geplante To-dos dürfen nicht aufgrund ihrer früheren Einstufung als Erweiterung entfallen.
