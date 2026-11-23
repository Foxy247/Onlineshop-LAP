# Architecture – PHP Online-Shop

## Zweck dieser Datei

Diese Datei beschreibt die aktuelle technische Struktur des Online-Shops.

Sie beginnt bewusst klein und wird nur erweitert, wenn im Projekt eine technische Entscheidung tatsächlich getroffen und umgesetzt wurde.

Fachliche Shopregeln gehören in `SHOP_DESIGN.md`. Lernziele gehören in `LEARNING_GOALS.md`.

## Aktuelle technische Struktur

`index.php` ist der Einstiegspunkt und enthält vorläufig Datenmodell, Beispieldaten und HTML-Darstellung. Diese Verantwortlichkeiten werden im weiteren Verlauf schrittweise getrennt.

Die lokale Ausführung erfolgt über Apache und PHP aus XAMPP. Die Startanleitung steht in `README.md`.

Der aktuelle Ablauf ist:

```text
Browser → HTTP Request → Apache / PHP → index.php → HTTP Response mit HTML → Browser
```

PHP wird auf dem Server ausgeführt. Der Browser erhält das erzeugte HTML. Lernfortschritt und Quest-Status stehen in `PROGRESS.md`.

## Technologie-Stack

Am 17.11.2026 wurde Laravel als Backend-Framework gewählt. Die Entscheidung beschreibt die Zielarchitektur; der aktuelle Code in `index.php` ist noch keine Laravel-Anwendung.

Für den Kernshop sind vorgesehen:

- PHP
- objektorientiertes PHP
- Laravel als Backend-Framework
- Composer für PHP-Abhängigkeiten und Autoloading
- HTML
- CSS
- Blade für serverseitige HTML-Views
- MySQL
- SQL
- Laravel Query Builder und Eloquent für Datenzugriffe
- Laravel-Sessions
- Git und GitHub

JavaScript und zusätzliche Frontend-Frameworks gehören nicht zum notwendigen Kernshop. PDO bleibt als Datenzugriffsgrundlage und mögliche kleine Lernübung relevant; eine eigene PDO-Verbindungsklasse wird für den Laravel-Shop nicht parallel entwickelt.

## Vorbereitung der Laravel-Umgebung

Am 17.11.2026 lokal geprüft:

- XAMPP-CLI: PHP 8.0.28
- PHP im Terminal: 8.5.12 über `~/.config/herd-lite/bin/php`
- Composer: 2.8.12 über `~/.config/herd-lite/bin/composer`

Ziel ist Laravel 13; laut offizieller Dokumentation benötigt es mindestens PHP 8.3. Die konkrete Version sowie Erweiterungen und Abhängigkeiten werden während der Einrichtung geprüft. Die vorhandene XAMPP-PHP-Laufzeit reicht dafür nicht aus. Die separate Terminal-Laufzeit ändert nicht automatisch die Apache-Konfiguration.

Für die erste Laravel-Ausführung ist der Entwicklungsserver mit der neueren CLI vorgesehen. Falls Apache später verwendet wird, muss er eine passende PHP-Version nutzen und ausschließlich Laravels öffentliches Verzeichnis ausliefern. Konfiguration und Zugangsdaten dürfen nicht über den Webserver erreichbar sein.

Laravel ist noch nicht installiert. Installationsort, Erhalt des bisherigen Übungsstands und konkrete Startbefehle werden gemeinsam vor der Einrichtung festgelegt. Erst danach wird die tatsächlich entstandene Struktur dokumentiert.

Offizielle Grundlagen: [Installation](https://laravel.com/framework/docs/13.x/installation), [Systemvoraussetzungen](https://laravel.com/framework/docs/13.x/deployment#server-requirements).

## Architekturziel

Der Shop soll schrittweise Laravels MVC-Struktur verwenden. Die bisherige Produktdarstellung wird in kleinen Lernschritten übertragen; ein vollständiger Shop wird nicht automatisch erzeugt.

MVC steht für:

- Model
- View
- Controller

Die Trennung soll verständlich und praktisch bleiben. Zusätzliche Architekturmuster werden nur eingeführt, wenn sie ein konkretes Problem im aktuellen Shop lösen.

## Geplanter Request Flow

Der grundsätzliche Ablauf einer Anfrage soll später so aussehen:

```text
Browser
→ HTTP Request
→ Laravel-Webroute und Middleware
→ Controller
→ Eloquent-Model oder Query Builder bei benötigtem Datenzugriff
→ Datenbank bei benötigtem Datenzugriff
→ Controller
→ Blade-View
→ HTTP Response
→ Browser
```

Dieser Ablauf ist ein Zielbild. Die tatsächlich vorhandenen Schritte werden erst dokumentiert, wenn sie implementiert wurden.

## Controller

Ein Controller ist verantwortlich für:

- Requests entgegennehmen
- Eingaben lesen
- Eingaben validieren oder eine Validierung anstoßen
- Models beziehungsweise Geschäftslogik aufrufen
- die nächste View oder Response auswählen
- Weiterleitungen koordinieren

Ein Controller soll keine umfangreiche Geschäftslogik und keine HTML-Darstellung enthalten.

## Model

Ein Model ist verantwortlich für:

- fachliche Daten
- fachliche Regeln
- benötigte Datenbankzugriffe
- Zustandsänderungen der Anwendung

Models sollen keine HTML-Ausgabe erzeugen.

Wie Models und Datenbankzugriffe im Detail getrennt werden, wird erst entschieden, wenn der vorhandene Code ein konkretes Problem zeigt.

## View

Eine View ist verantwortlich für:

- HTML-Struktur
- Darstellung übergebener Daten
- Formulare
- verständliche Rückmeldungen für Benutzer
- sichere Ausgabe dynamischer Werte

Views enthalten keine SQL-Abfragen.

## Datenbankzugriff

Der geplante Datenbankzugriff erfolgt über Laravel mit Query Builder und Eloquent. Eloquent ordnet Datenbankdatensätze PHP-Objekten zu (Object-Relational Mapping, ORM). Eine Datenbankanbindung ist noch nicht implementiert.

MySQL und SQL bleiben eigenständige Lernziele. Laravel verwendet PDO für den Datenbankzugriff; die Anwendung benötigt dafür keine zusätzliche eigene Verbindungsklasse. Eine kleine direkte PDO-Übung kann Parameterbindung und SQL verdeutlichen.

Dabei gelten folgende Grundsätze:

- Zugangsdaten werden über Laravels Konfiguration und Umgebungsvariablen verwaltet; `.env` wird nicht committed.
- Query Builder und Eloquent verwenden Parameterbindung für Werte. Bei eigenen SQL-Abfragen Werte binden, nicht in den SQL-Text einsetzen; dynamische Spaltennamen müssen separat zugelassen werden.
- Datenbankfehler werden während der Entwicklung nachvollziehbar untersucht.
- Verbindungen und Abfragen werden an einer klar erkennbaren Stelle organisiert.
- Tabellenbeziehungen werden mit geeigneten Schlüsseln und Constraints abgesichert.
- Tabellenänderungen werden mit Migrationen nachvollziehbar verwaltet.
- Zusammengehörige Bestellvorgänge verwenden später eine Transaktion.

Die konkrete Konfiguration, Migrationen und Models entstehen erst in den jeweiligen Quests.

## Sessions

Sessions werden für zustandsbezogene Funktionen verwendet, insbesondere für:

- Warenkorb
- angemeldeten Benutzer
- gegebenenfalls kurzlebige Rückmeldungen

In einer Laravel-Webanwendung übernimmt die Session-Middleware den Lebenszyklus. Der Anwendungscode verwendet Laravels Session-Funktionen statt zusätzlich `session_start()` und direkten Zugriff auf `$_SESSION` einzuführen. Der Unterschied zum manuellen PHP-Ablauf gehört zu den Lernzielen.

## Vertrauensgrenze

Der Browser ist keine vertrauenswürdige Datenquelle.

Der Browser darf beispielsweise anfordern:

```text
product_id = 42
quantity = 2
```

Der Browser darf jedoch nicht verbindlich bestimmen:

```text
price = 1.00
total = 2.00
discount = 90%
```

Preise, Summen, das Vorhandensein von Produkten, Benutzerrechte und Bestellzugehörigkeit werden von der Anwendung anhand vertrauenswürdiger Daten bestimmt. Falls später Bestände oder zusätzliche Produktstatus ergänzt werden, gelten dafür dieselben serverseitigen Prüfregeln.

## Sicherheitsgrundsätze

Von Beginn an gelten:

- Eingaben validieren
- dynamische HTML-Ausgaben escapen
- Prepared Statements verwenden
- Passwörter sicher hashen und prüfen
- Benutzer authentifizieren
- Berechtigungen und Eigentum serverseitig prüfen
- zustandsverändernde Formulare gegen CSRF absichern
- keine vertraulichen Daten im Repository speichern

Im Laravel-Teil werden dafür die vorgesehenen Framework-Funktionen genutzt: Validierung, standardmäßig escapte Blade-Ausgaben mit `{{ ... }}`, CSRF-Schutz für Webformulare, Hashing, Authentifizierung und Autorisierung. Die fachlichen Berechtigungen und Regeln müssen trotzdem ausdrücklich umgesetzt werden. Ungeescapte Blade-Ausgabe mit `{!! ... !!}` ist für untrusted Produkt- oder Benutzerdaten ungeeignet.

Sicherheit wird nicht erst am Projektende ergänzt, sondern in den jeweils relevanten Quests berücksichtigt.

## Fehlerbehandlung

Während der Entwicklung werden Fehler sichtbar und systematisch untersucht.

Dabei werden unterschieden:

- Syntaxfehler
- Laufzeitfehler
- Validierungsfehler
- Datenbankfehler
- fachliche Fehler
- Berechtigungsfehler

Benutzer erhalten verständliche Fehlermeldungen. Interne technische Details sollen später nicht öffentlich ausgegeben werden.

## Sechs-Stunden-Grenze

Die Architektur muss einfach genug bleiben, damit der Kernshop nach ausreichender Übung innerhalb von sechs Stunden programmiert werden kann.

PHP-Grundlagen und Laravels vorhandene MVC-, Datenbank- und Sicherheitsfunktionen bilden die Grundlage. Kein vollständiger Eigenbau muss vor der Laravel-Einführung abgeschlossen werden. Zusätzliche technische Bausteine benötigen einen konkreten Nutzen für den aktuellen Kernablauf. Der fachliche Mindestumfang steht in `SHOP_DESIGN.md`.

Bootstrap darf für Layout und fertige HTML-/CSS-Komponenten verwendet werden; es ist optional und noch nicht eingebunden. Fachliche Regeln bleiben unabhängig von der Darstellung serverseitig umgesetzt.

Verwendete Konzepte sollen mit üblichen Begriffen in offizieller Dokumentation und über Suchmaschinen nachvollziehbar sein. Gefundene Beispiele werden auf Verständlichkeit, Sicherheit und Kompatibilität mit der eingesetzten PHP-Version geprüft.

Deshalb werden nicht automatisch eingeführt:

- weitere Backend- oder Frontend-Frameworks
- komplexes Routing
- eigene Dependency-Injection-Container zusätzlich zu Laravel
- Repository Pattern
- Service Layer
- Event-Systeme
- unnötige Interfaces oder Vererbungshierarchien

Vor jeder neuen Abstraktion wird gefragt:

> Welches konkrete Problem im aktuellen Shop löst dieses Konzept?

## Aktuelle Projektstruktur

```text
Onlineshop-LAP/
├── AGENTS.md
├── README.md
├── ROADMAP.md
├── PROGRESS.md
├── index.php
└── docs/
    ├── SHOP_DESIGN.md
    ├── ARCHITECTURE.md
    └── LEARNING_GOALS.md
```

Die Übersicht zeigt die Anwendungs- und Harness-Dateien. Sie wird bei tatsächlichen Strukturänderungen aktualisiert.

## Noch nicht entschieden

Folgende technische Entscheidungen sind bewusst noch offen:

- Installations- und Übertragungsschritte für die Laravel-Anwendung
- konkrete Laravel-Version und geprüfte lokale Startkonfiguration
- konkrete Shoprouten, Controller, Models und Migrationen innerhalb der Laravel-Konventionen
- konkrete Authentifizierungsumsetzung und gegebenenfalls Einsatz eines Starter-Kits
- weiterführender Testablauf
- CSS-Struktur

Composer-Autoloading und Namespaces werden mit Laravel eingeführt; eine eigene PDO-Verbindungsklasse ist nicht geplant. Die noch offenen Entscheidungen werden schrittweise anhand des tatsächlichen Projektstands getroffen.
