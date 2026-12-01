# Shop Design – PHP Online-Shop

## Zweck des Shops

Der Online-Shop ist ein Lernprojekt.

Er soll die wichtigsten Abläufe eines einfachen Shops verständlich darstellen. Er ist nicht für den echten Verkauf, ein Unternehmen oder reale Zahlungen vorgesehen.

Der Kernshop soll nach ausreichender Übung innerhalb von sechs Stunden programmiert werden können.

## Referenz für den vollständigen Shop

Die von Emanuel am 27.11.2026 festgelegte Aufgabenreferenz ist [ToDo.docx](references/ToDo.docx). Ihre vollständige Checkliste steht in [TODO.md](TODO.md). Alle darin enthaltenen Punkte gehören zum geplanten Gesamtumfang dieses PHP-Projekts.

Die folgenden Kernregeln beschreiben den ersten funktionsfähigen Shop und den kleineren Sechs-Stunden-Übungskern. Frühere Bezeichnungen wie „optional“ oder „spätere Erweiterung“ schließen die Punkte der To-do-Referenz nicht mehr aus dem Gesamtprojekt aus. Administration, E-Mail-Verifizierung, Kontoeinstellungen, Adressauswahl, Zahlungsartauswahl, Rechnungen/PDF, Auswertungen und weitere Bestellstatus sind eingeplant. Details und offene Begriffe werden vor der jeweiligen Quest geklärt und hier ergänzt. Echte Verkäufe und Zahlungen sind weiterhin nicht vorgesehen.

## Verbindlicher Mindestumfang

Zum Kern gehören Produktliste, Session-Warenkorb mit Mengenänderung und Entfernen, serverseitige Summen, Registrierung, Login und Logout, einfache Bestellungen mit Bestellpositionen und historischen Preisen sowie die Anzeige eigener Bestellungen.

Produkte im Katalog gelten im Kernshop als bestellbar. Bestände, Lagerverwaltung und zusätzliche Produktstatus sind Erweiterungen. Eine Mengenangabe muss trotzdem eine positive ganze Zahl innerhalb eines serverseitig festgelegten zulässigen Bereichs sein.

Erweiterungen werden erst nach einem funktionierenden und geprüften Kern betrachtet. Ob der Mindestumfang in sechs Stunden umsetzbar ist, wird anhand von Übungsdurchläufen überprüft und bei Bedarf gemeinsam neu abgegrenzt.

## Benutzerrollen

### Gast

Ein Gast darf:

- Produkte ansehen
- Produkte in den Warenkorb legen
- den Warenkorb ansehen und verändern
- ein Benutzerkonto erstellen
- sich anmelden

Ein Gast darf keine Bestellung abschließen.

### Eingeloggter Kunde

Ein eingeloggter Kunde darf:

- alle Funktionen eines Gasts verwenden
- eine Bestellung aus dem Warenkorb erstellen
- die eigenen Bestellungen ansehen
- sich abmelden

Ein Kunde darf keine fremden Bestellungen ansehen oder verändern.

### Administrator

Ein vollständiger Administrationsbereich gehört nicht automatisch zum Sechs-Stunden-Kern.

Für das Gesamtprojekt ist der Administrationsbereich gemäß `TODO.md` eingeplant: Benutzer- und Produktverwaltung, Benutzerprüfung, Auswertungen, Bestellübersicht sowie die Status „Delivered“ und „Canceled“. Die genauen Berechtigungen und Regeln werden vor der Umsetzung gemeinsam festgelegt.

## Produktübersicht

Die Produktübersicht zeigt die Produkte des Katalogs.

Ein Produkt besitzt aus Kundensicht:

- einen Namen
- eine Beschreibung
- einen Preis

Nicht vorhandene Produkte dürfen nicht in den Warenkorb gelegt werden.

Eine eigene Produktdetailseite ist eine spätere Erweiterung.

## Warenkorb

Produkte können mit einer gewünschten Menge in den Warenkorb gelegt werden.

Im Warenkorb kann ein Benutzer:

- ausgewählte Produkte sehen
- die Menge eines Produkts verändern
- ein Produkt entfernen
- den Gesamtpreis sehen

Der Warenkorb gilt nur für die aktuelle Sitzung im Browser. Eine dauerhafte Speicherung über mehrere Geräte gehört nicht zum Kernshop.

## Fachliche Warenkorbregeln

- Eine Menge muss mindestens `1` betragen.
- Eine Menge muss eine ganze Zahl sein und im serverseitig festgelegten zulässigen Bereich liegen.
- Nicht vorhandene Produkte dürfen nicht hinzugefügt werden.
- Nicht mehr vorhandene Produkte dürfen nicht bestellt werden.
- Für die Berechnung gilt immer der aktuell gültige Produktpreis.
- Übermittelte oder manipulierte Preisangaben des Browsers werden nicht übernommen.

## Registrierung

Ein Gast kann ein einfaches Kundenkonto erstellen.

Für den Kernshop werden benötigt:

- E-Mail-Adresse
- Passwort

Die E-Mail-Adresse muss gültig sein und darf nicht bereits verwendet werden.

Das Passwort muss sicher gespeichert werden und darf später nicht im Klartext angezeigt werden.

Weitere Profildaten und Kontoeinstellungen sowie E-Mail-Verifizierung sind gemäß `TODO.md` für den vollständigen Shop eingeplant. Die benötigten Felder und Abläufe sind noch zu konkretisieren.

## Login und Logout

Ein registrierter Kunde kann sich mit E-Mail-Adresse und Passwort anmelden.

Bei ungültigen Zugangsdaten wird keine Anmeldung durchgeführt.

Ein angemeldeter Kunde kann sich wieder abmelden.

## Checkout

Nur ein angemeldeter Kunde kann den Checkout durchführen.

Vor dem Abschluss werden noch einmal geprüft:

- ob der Warenkorb Produkte enthält
- ob die Produkte noch im Katalog vorhanden sind
- ob die Mengen gültig sind
- welche Preise aktuell gelten

Der Kernshop verwendet keinen echten Zahlungsanbieter.

Der Checkout bestätigt lediglich eine Bestellung innerhalb des Lernprojekts.

## Bestellung

Eine Bestellung gehört genau zu dem Kunden, der sie erstellt hat.

Eine Bestellung enthält:

- den Zeitpunkt der Bestellung
- die bestellten Produkte
- die jeweilige Menge
- den beim Kauf gültigen Preis
- den Gesamtbetrag

Der beim Kauf gültige Preis bleibt Teil der Bestellung, auch wenn sich der Produktpreis später ändert.

Nach einer erfolgreichen Bestellung wird der Warenkorb geleert.

Ein Kunde darf ausschließlich seine eigenen Bestellungen ansehen.

## Bestellstatus

Für den Kernshop genügt ein einfacher Status:

- `pending` – die Bestellung wurde angelegt

Für den vollständigen Shop sieht `TODO.md` „in progress“, „Delivered“ und „Canceled“ vor. Vor der Umsetzung werden ihre Bedeutung, erlaubte Übergänge und die Zuordnung zum bisherigen `pending` gemeinsam festgelegt. Andere Zustände bleiben optional.

## Verhalten bei Fehlern

Wenn eine Aktion nicht durchgeführt werden kann, erhält der Benutzer eine verständliche Rückmeldung.

Beispiele:

- Produkt wurde nicht gefunden
- Menge ist ungültig
- E-Mail-Adresse wird bereits verwendet
- Zugangsdaten sind ungültig
- Warenkorb ist leer

Fehler dürfen keine Bestellung mit ungültigen oder unvollständigen Daten erzeugen.

## Nicht Teil des Kernshops

Die folgende Liste grenzt den kleineren Übungskern ab. Einträge, die auch in `TODO.md` stehen, sind verbindlich geplante weitere Meilensteine des Gesamtprojekts; die übrigen sind mögliche spätere Erweiterungen:

- Lagerbestand, Bestandsprüfungen und Lagerverwaltung
- zusätzliche Produktstatus wie aktiv oder inaktiv
- Produktdetailseiten
- Produktbilder und Datei-Uploads
- Kategorien
- Produktsuche
- Liefer- und Rechnungsadressen
- mehrere Adressen pro Kunde
- Passwortänderung
- Administrationsbereich
- Gutscheine und Rabatte
- Versandkosten
- Steuern
- Zahlungsanbieter
- E-Mail-Bestätigungen
- dauerhafter Warenkorb
- Bewertungen und Wunschlisten
- JavaScript-Aktualisierungen ohne Seitenreload

## Erfolgskriterien des Kernshops

Der Kernshop ist fachlich vollständig, wenn ein Benutzer:

1. Produkte des Katalogs ansehen kann,
2. Produkte mit gültiger Menge in den Warenkorb legen kann,
3. den Warenkorb verändern kann,
4. eine serverseitig bestimmte Gesamtsumme sieht,
5. sich registrieren und anmelden kann,
6. als angemeldeter Kunde eine Bestellung erstellen kann,
7. anschließend nur die eigenen Bestellungen ansehen kann.
