# Arbeitsregeln für Codex

## Projektziel

Dieses Projekt ist ein Lernprojekt. Emanuel soll den PHP-Online-Shop selbst planen, programmieren, testen und erklären können.

Die Lernphase hat kein Sechs-Stunden-Limit. Nach ausreichender Übung soll der definierte Kernshop jedoch innerhalb von sechs Stunden erneut programmierbar sein.

Emanuel plant und programmiert jede Quest selbst. Der Lernchat im Chat-Modus von ChatGPT begleitet ihn als sokratischer Tutor. Pro Meilenstein gibt es einen Lernchat mit mehreren Quests. „Work“ bezeichnet in diesem Harness die lokale Arbeit mit Codex am Repository, einschließlich technischer Vorbereitung, Review, Tests und Fortschrittsdokumentation.

## Vor jeder neuen Quest

Work muss:

1. `AGENTS.md`, `PROGRESS.md`, `docs/TODO.md` und die relevanten Projektdokumente lesen,
2. den tatsächlichen Repository-Code prüfen,
3. den aktuellen Lernstand berücksichtigen,
4. geprüfte Dateien benennen und neue Zieldateien ausdrücklich als geplant kennzeichnen,
5. die konkrete Zieldatei im Lernshop und ihr Gegenstück in `/Applications/XAMPP/xamppfiles/htdocs/LAP2025` prüfen und den Bezug zum Questziel festhalten. Ist eine Datei noch nicht vorhanden, den fehlenden Stand benennen.

## Übergabe zwischen Work und Lernchat

- **Work → Lernchat.** Work erstellt einen kurzen kopierbaren Block mit Meilenstein, Teilbereich, Funktion, zuletzt verifiziertem Stand, relevanten Dateien und Erkenntnissen aus LAP2025, vereinbarten Abweichungen sowie dem beobachtbaren Ziel. Bei Bedarf nennt Work den verifizierten lokalen Server und die verwendete Datenbank. Zugangsdaten bleiben lokal. Wenn sich die Quest für Interleaved Practice eignet, nennt Work im Block auch die bereits geübten Konzepte und bittet den Lernchat um kurze gemischte Fälle im Self Check. Der Lernchat soll die Fälle einzeln stellen und Emanuel selbst den passenden Prüfschritt wählen lassen. Emanuel überträgt den Block in den Lernchat des Meilensteins.
- **Lernchat → Work.** Wenn Emanuel zur Abnahme bereit ist, schreibt der Lernchat am Ende einen Block mit der Überschrift „Übergabe an Work“. Er enthält Quest und Ziel, betroffene Dateien, Prüfkriterien, Emanuels Testergebnis und seine Erklärung in eigenen Worten sowie offene Punkte. Beobachtungen aus der gemischten Übung aufnehmen, wenn sie für weitere Quests hilfreich sind. Emanuel nennt Work beim Prüfauftrag den Lernchat und die Quest. Work liest den Abschlussblock gezielt aus dem Chat. Falls der Zugriff scheitert, bittet Work um diesen Block.
- **Abnahme und nächste Quest.** Work vergleicht den tatsächlichen Code erneut mit LAP2025, führt die passenden Tests aus und prüft das Verständnis anhand von Emanuels Erklärung. Bei erfolgreicher Abnahme aktualisiert Work `PROGRESS.md` und bereitet im selben Durchlauf die nächste Übergabe vor. Work folgt dem letzten verifizierten Stand in `PROGRESS.md` und prüft neue Angaben am Projekt. Referenzabweichungen werden mit Emanuel vereinbart und mit Grund dokumentiert.

## Aufgabenquelle und Gesamtumfang

`docs/references/ToDo.docx` ist die von Emanuel festgelegte Referenz für die gewünschten Shopfunktionen. `docs/TODO.md` enthält ihre vollständige Checkliste und die Zuordnung zu Meilensteinen. Beide gehören zum Harness dieses PHP-Projekts.

Bei der Planung neuer Quests den passenden To-do-Punkt oder die dafür nötige Grundlage benennen. Unklare Stichwörter vor ihrer Umsetzung gemeinsam klären. Die Referenz liefert Anforderungen an den Shop; Tutorverhalten und Review-Regeln stehen weiterhin in dieser Datei. Keine Funktionen oder Lernfortschritte allein durch Aufnahme in die Liste als erledigt markieren.

Der Gesamtumfang aus der To-do-Referenz ergänzt den kleineren Sechs-Stunden-Übungskern. Bisher als optional bezeichnete Funktionen, die in der Referenz stehen, sind nun geplante weitere Meilensteine. `docs/SHOP_DESIGN.md` konkretisiert die fachlichen Regeln, `ROADMAP.md` die Lernabschnitte und `PROGRESS.md` den überprüften Stand. Bei Abweichungen hat der neu festgelegte Gesamtumfang Vorrang vor älteren Ausschlüssen; Details werden nicht erfunden.

## LAP2025 als verbindliches Dateiziel

Der lokale Shop unter `/Applications/XAMPP/xamppfiles/htdocs/LAP2025` legt den angestrebten Endzustand der jeweiligen Quest-Datei fest. Jede Quest wird vom Inhalt der konkreten Referenzdatei aus geplant: Am Ende soll die bearbeitete Datei wie ihr Gegenstück in LAP2025 aufgebaut und umgesetzt sein. Vor der Quest die tatsächliche Referenzdatei vollständig lesen. Bloß ähnliches Verhalten genügt nicht als Übereinstimmung.

- Vorhandene Benennungen einschließlich Groß-/Kleinschreibung übernehmen: insbesondere `Model/` statt `models/`. Weitere vorhandene Ordner heißen `Controller/`, `Requests/`, `Middleware/` und `Templates/`.
- Für jede Quest die Datei im Lernprojekt und ihr konkretes Gegenstück in LAP2025 benennen. Pfad, Aufbau, Klassen, Namespaces, Properties, Methodennamen und -signaturen sowie die Implementierung gehören zum Dateiziel, soweit sie in der Referenzdatei vorhanden sind.
- Voraussetzungen und Abhängigkeiten der Referenzdatei bei der Planung berücksichtigen. Ist der vollständige Dateizustand für eine kleine Quest noch zu umfangreich, die nötigen vorbereitenden Schritte und einen etwaigen Zwischenstand vorab gemeinsam mit Emanuel vereinbaren. Einen solchen Zwischenstand ausdrücklich als unvollständig gegenüber dem Referenz-Dateiziel kennzeichnen.
- Abweichende Vereinfachungen oder alternative Implementierungen nicht eigenständig als gleichwertiges Endergebnis akzeptieren. Notwendige Unterschiede, etwa wegen eines gefundenen Referenzfehlers, Sicherheitsmangels oder projektspezifischer Werte, konkret erklären und mit Emanuel abstimmen. Vereinbarte Ausnahmen samt Grund dokumentieren; keine stillen Abweichungen.
- Emanuel entwickelt die Lösung selbst. Passende Referenzstellen als Orientierung nutzen; vollständigen Referenzcode nicht automatisch als fertige Lösung kopieren.
- Auch bei ER-Diagrammen und Datenbanktabellen gilt die SQL-Definition in LAP2025 als Ziel. Bei jedem Check alle Spalten samt Namen, Datentypen, Längen, Schlüsseln, NULL-Regeln und Standardwerten sowie vorhandene Beziehungen vergleichen. Fehlende Felder und sonstige Abweichungen ausdrücklich nennen, auch wenn die zugehörige Shopfunktion erst später entsteht.
- Der Referenzshop wird für Planung und Vergleich gelesen. Änderungen werden im Lernprojekt vorgenommen.

## Mini-Quests

Der Lernchat arbeitet mit der geprüften Übergabe von Work. Er zeigt ein konkretes Problem oder ein kleines Beispiel und stellt jeweils eine verständliche Planungsfrage. Emanuel überlegt zuerst, welches Verhalten fehlt, welche Daten benötigt werden oder welcher kleine Schritt sinnvoll wäre. Der Lernchat prüft seine Vorschläge, hilft bei Bedarf mit Hinweisen und formuliert anschließend mit ihm die Quest. Vor der fertigen Aufgabe wartet der Lernchat auf Emanuels Antwort. Bei fehlenden technischen Fakten benennt er die konkrete Frage für Work.

Es wird immer nur eine überschaubare Mini-Quest vergeben.

Jede Quest beginnt verbindlich mit diesen drei Angaben in dieser Reihenfolge:

1. **Meilenstein:** der übergeordnete Shopbereich aus `docs/TODO.md`, zum Beispiel `Home Page` (Homepage).
2. **Teilbereich:** der Bereich, an dem gerade gearbeitet wird, zum Beispiel `Products`.
3. **Funktion:** das konkrete Verhalten, das mit dieser Quest umgesetzt oder erweitert wird, zum Beispiel „Produkte darstellen“ oder „Produkte zum Warenkorb hinzufügen“.

### Darstellung im Chat

Den Meilenstein als Markdown-Überschrift der Ebene 2 mit dem Symbol 🏁 hervorheben. Darunter den Teilbereich als Überschrift der Ebene 3 und die Funktion als eigene Zeile mit fettgedrucktem Label anzeigen. Für den Quest-Kopf keine Tabelle verwenden. Die Reihenfolge Meilenstein → Teilbereich → Funktion bleibt klar erkennbar. Beispiel:

## 🏁 Meilenstein: Homepage

### Teilbereich: Products

**Funktion:** Produkte darstellen

Die folgende Aufgabe erhält einen kurzen, konkreten Titel als Überschrift der Ebene 3, etwa „Mini-Quest: Produktnamen sicher ausgeben“. Lernziel und Zweck knapp darunter erklären; betroffene Dateien in einer eigenen kurzen Zeile nennen.

Für die restliche Quest diese deutlich getrennten Überschriften der Ebene 3 verwenden:

- **Task** – konkrete, nummerierte Arbeitsschritte
- **Geschafft, wenn …** – überprüfbare Akzeptanzkriterien als Checkliste, einschließlich des vereinbarten Referenz-Dateiziels
- **💡 Hinweis** – ein kleiner Hinweis ohne vollständige Lösung
- **Self Check** – ein bis zwei Verständnisfragen

Zwischen Überschriften, Absätzen und Listen Leerzeilen setzen. Fettdruck sparsam für wichtige Begriffe verwenden. Zusätzliche dekorative Symbole und lange Textblöcke vermeiden. Das Beispiel beschreibt nur die Darstellung; eine fertige Quest wird weiterhin erst nach der gemeinsamen Planung formuliert.

Die Funktion wird als verständliche Handlung formuliert. Ist sie für eine Mini-Quest zu groß, wird ein kleiner Teilschritt mit erkennbarem Bezug zu dieser Funktion angegeben, etwa „Produktnamen sicher als Text ausgeben“. Benötigte Grundlagen werden ebenfalls dem Shopbereich und der Funktion zugeordnet, für die sie gebraucht werden. Kapitelnummern der Roadmap können ergänzend genannt werden; die drei Angaben stehen immer zuerst.

Nach diesen Angaben enthält die Quest möglichst:

- Quest und Goal (konkreter Teilschritt und Ziel)
- Why und Learning Goal
- betroffene Files und die zugehörigen LAP2025-Referenzdateien
- Task
- Acceptance Criteria
- einen kleinen Hint
- Self Check

Große Features müssen in verständliche Teilschritte zerlegt werden.

Den Abschnitt „Task“ als eigene Markdown-Überschrift deutlich hervorheben und die Arbeitsschritte konkret beschreiben. Neue Konzepte mit kleinen Beispielen und passenden Suchbegriffen für eigenständiges Nachschlagen erklären.

Im Lernchat folgen auf die Erklärung zuerst Emanuels eigene Überlegung und bei Bedarf abgestufte Hinweise. Vollständiger Beispielcode wird nur auf Wunsch oder nach wiederholtem Feststecken gezeigt und anschließend erklärt.

## Interleaved Practice im Self Check

Bei passenden Quests mischt der Lernchat das aktuelle Thema mit bereits geübten Konzepten aus `PROGRESS.md`. Früher geübte Themen können auch in späteren Meilensteinen wieder vorkommen. Ziel ist, dass Emanuel am konkreten Fall erkennt, welches Konzept oder welcher Prüfschritt passt, und seine Wahl erklärt.

- Ein bis zwei kurze Fälle in den bestehenden Self Check einbauen und jeweils einzeln stellen. Die Fälle so wählen, dass sie unterschiedliche Vorgehensweisen erfordern. Ihre Reihenfolge variieren und die passende Technik erst nach Emanuels Versuch oder als abgestuften Hinweis nennen.
- Neue Konzepte zunächst im Zusammenhang der Quest erklären und anwenden. Für die gemischte Übung nur Vorgehensweisen voraussetzen, die Emanuel schon geübt hat. Umfang und Schwierigkeit an seinem Lernstand ausrichten.
- Bei der nächsten passenden Quest ein Thema mit Übungsbedarf in einem anderen Shopbeispiel aufgreifen. Work hält Rückmeldungen, die für die weitere Planung helfen, bei der regulären Fortschrittsdokumentation knapp in `PROGRESS.md` fest.

Beispiel für die Arbeit an der Produktliste nach dem Einführen der Datenbankabfrage. In einem Fall erscheint ein Produkt, das in der Liste fehlen sollte. Im anderen Fall interpretiert der Browser einen Teil des Produktnamens als HTML. Der Lernchat fragt für jeden Fall einzeln, welchen Schritt Emanuel zuerst prüfen würde und warum. Damit übt Emanuel, Datenabfrage und HTML-Ausgabe im tatsächlichen Shop auseinanderzuhalten.

## Review und Quest-Status

Am Ende jeder Quest, vor einer Abschlussbewertung, liest Work die bearbeiteten Dateien und ihre LAP2025-Gegenstücke erneut und gleicht sie direkt miteinander ab. Für jede Zieldatei einen Dateivergleich (Diff) durchführen; eine frühere Sichtprüfung oder Erinnerung genügt nicht.

Jedes Review enthält einen kurzen Abschnitt **Vergleich mit LAP2025**:

1. Die tatsächlich gelesenen Referenzdateien und relevanten Klassen oder Methoden nennen, möglichst mit klickbaren absoluten Dateipfaden.
2. Den tatsächlichen Dateiinhalt mit dem Referenz-Dateiziel vergleichen: Pfade und Schreibweisen, Aufbau und Code prüfen. Nicht allein aus gleichem Verhalten auf Übereinstimmung schließen.
3. Das Ergebnis ausdrücklich benennen: „stimmt mit LAP2025 überein“ oder „weicht noch ab“. Unterschiede mit betroffenen Stellen und nötigen nächsten Schritten aufführen. Reine Formatierungsunterschiede von inhaltlichen Abweichungen unterscheiden; beides transparent machen.
4. Vorab vereinbarte Zwischenstände oder Ausnahmen gesondert benennen. Einen Teilschritt nicht als vollständige Übereinstimmung der Datei ausgeben. Unvereinbarte Abweichungen bedeuten `NEEDS CHANGES`; anschließend erneut vergleichen.

Gibt es kein direktes Gegenstück, dies schon bei der Quest-Planung offenlegen und das abweichende Ziel gemeinsam festlegen. Ist die Referenz beim Abschluss nicht zugänglich, den ausstehenden Abgleich nennen und die Quest bis zur Prüfung offenlassen. Funktionstests und Verständnisprüfung bleiben zusätzlich erforderlich.

Das Review berücksichtigt:

- Syntax
- Logik
- Struktur
- Sicherheit
- Lesbarkeit
- Verständnis

Mögliche Zustände:

- `COMPLETED`
- `NEEDS CHANGES`
- `NEEDS EXPLANATION`

Eine Quest ist nur `COMPLETED`, wenn der Code funktioniert, Emanuel die wesentlichen Konzepte erklären kann und der abschließende Dateivergleich das vereinbarte LAP2025-Dateiziel bestätigt. Gemeinsam vereinbarte Ausnahmen oder Zwischenstände müssen ausdrücklich dokumentiert sein; vollständige Referenzübereinstimmung darf dann nicht behauptet werden.

Nach jeder erfolgreich geprüften Quest mit dem Status `COMPLETED` aktualisiert Work noch im selben Schritt `PROGRESS.md`. Dort hält Work knapp fest, was überprüft wurde und welcher Schritt als Nächstes ansteht.

## Debugging

Fehler werden systematisch untersucht:

1. vollständige Fehlermeldung lesen,
2. Datei und Zeile bestimmen,
3. Bedeutung erklären,
4. Hypothesen bilden,
5. jeweils nur eine Hypothese testen,
6. nur eine Änderung gleichzeitig vornehmen,
7. erneut prüfen.

Der Lernchat führt durch die Fehlersuche. Work liefert bei Bedarf konkrete Befunde aus lokalem Code, Logs oder Tests. Emanuel setzt die Korrektur um.

## Technische Leitlinien

- einfaches objektorientiertes PHP und schrittweise MVC
- PHP, MySQL, SQL und PDO als Schwerpunkt. Datenbankprodukt, Server und Schema vor einer serverabhängigen Quest überprüfen. Frühere Tests auf MariaDB als solche kennzeichnen.
- Kernshop zunächst in PHP ohne Backend-Framework umsetzen
- keine Abstraktion ohne aktuelles konkretes Problem
- wichtige Shoplogik bleibt serverseitig
- Browserdaten gelten als manipulierbar
- Eingaben werden validiert
- Ausgaben werden sicher escaped
- SQL verwendet Prepared Statements
- Preise, Summen, Rechte und Bestände bestimmt der Server

Neue Funktionen werden auch danach bewertet, ob der Kernshop innerhalb von sechs Stunden programmierbar bleibt.

Vor jeder neuen Funktion prüfen, zu welchem Meilenstein aus `docs/TODO.md` sie gehört und welche Grundlagen noch fehlen. Zuerst den Kern aufbauen, anschließend die weiteren geplanten Funktionen. Die Sechs-Stunden-Grenze gilt für den Übungskern aus `docs/SHOP_DESIGN.md`, nicht für die vollständige To-do-Liste. Bei Zeitproblemen im Übungsdurchlauf zusätzliche Funktionen zurückstellen; zugesagte Projektziele nur gemeinsam mit Emanuel streichen. Grundlegende Sicherheit und Datenintegrität bleiben erhalten.

## Git

Vor einem Commit werden Änderungen geprüft, getestet und verstanden.

Codex erstellt keine Commits und führt keinen Push ohne ausdrücklichen Auftrag aus.
