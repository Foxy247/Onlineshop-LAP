# To-dos und Meilensteine – PHP Online-Shop

## Grundlage und Verbindlichkeit

Emanuel hat am 27.11.2026 die Aufgaben aus `ToDo.docx` als gewünschten Gesamtumfang für seinen PHP-Online-Shop festgelegt. Alle unten aufgeführten Punkte sind eingeplant; sie sind nicht auf den bisherigen Sechs-Stunden-Kern beschränkt.

- Projektinterne Referenz: [ToDo.docx](references/ToDo.docx), unveränderte Kopie vom 27.11.2026.
- Ursprüngliche Quelle: `/Applications/XAMPP/xamppfiles/htdocs/LAP2025/ToDo.docx`.
- Diese Checkliste übernimmt die englischen Bezeichnungen, Reihenfolge und Einrückung der Quelle. Die Reihenfolge ist keine zwingende Implementierungsreihenfolge.
- Die Kopie ist ein dokumentierter Stand und synchronisiert sich nicht automatisch mit der ursprünglichen Datei. Bei einer neuen Fassung Quelle, Checkliste und betroffene Harness-Dateien gemeinsam abgleichen; Änderungen nicht stillschweigend übernehmen.

Die Referenz beschreibt gewünschte Shopfunktionen. Sie ist keine Anweisung, fertigen Code aus LAP2025 zu übernehmen oder das Tutorverhalten zu ändern. Die Arbeitsweise steht in `../AGENTS.md`; Emanuel programmiert die Funktionen selbst in PHP ohne Backend-Framework. Das separate Laravel-Projekt hat seinen eigenen Harness.

## Checkliste aus der Referenz

Alle Kästchen bleiben zunächst offen: Die Aufnahme eines Ziels bestätigt weder eine fertige Implementierung noch das Verständnis. Ein Punkt wird erst nach Codeprüfung, Funktionstest und Verständnisprüfung abgehakt. Der überprüfte Lernstand und die aktuelle Quest stehen weiterhin in `../PROGRESS.md`. Ein Oberpunkt ist erst abgeschlossen, wenn auch seine Unterpunkte geprüft sind.

- [ ] User Auth
  - [ ] Login
  - [ ] Logout
  - [ ] Register
    - [ ] Email Verification
- [ ] Administrator
  - [ ] CRUD User
    - [ ] User Verification
  - [ ] CRUD Products
  - [ ] Analytics
  - [ ] Orders View
    - [ ] Delivered
    - [ ] Canceled
- [ ] Home Page
  - [ ] Products
    - [ ] Add to cart
- [ ] Account
  - [ ] Settings
    - [ ] Address
    - [ ] Password
    - [ ] General Information
  - [ ] Orders
    - [ ] Invoice (PDF)
- [ ] Cart
  - [ ] Remove
  - [ ] Update
- [ ] Checkout
  - [ ] Email
  - [ ] Select
    - [ ] Delivery Address
    - [ ] Invoice Address
    - [ ] Payment Method
  - [ ] Generate Invoice
  - [ ] Status in progress

## Zuordnung zu Meilensteinen

Die folgende Zuordnung ergänzt die Quelle um eine Lernplanung. Die Kapitel stehen in `../ROADMAP.md`; vor jeder Umsetzung entsteht daraus gemeinsam eine kleine Quest.

| Bereich aus der Quelle | Lern- und Entwicklungsabschnitt |
| --- | --- |
| Home Page, Products, Add to cart | Kapitel 2–5: Darstellung, MySQL/PDO, MVC und Warenkorb |
| Cart, Remove, Update | Kapitel 5: Warenkorb verändern und Summen berechnen |
| User Auth, Login, Logout, Register | Kapitel 6: Benutzerkonto und Anmeldung |
| Email Verification | Kapitel 10: E-Mail-Verifizierung |
| Account, Settings, Address, Password, General Information | Kapitel 10: Kontoeinstellungen |
| Account, Orders | Kapitel 7: eigene Bestellungen |
| Invoice (PDF) | Kapitel 11: eigene Rechnungen abrufen |
| Checkout, Email, Select, Delivery Address, Invoice Address, Payment Method, Generate Invoice, Status in progress | Kapitel 7 als Grundlage; vollständiger Ablauf in Kapitel 11 |
| Administrator, CRUD User, User Verification, CRUD Products, Analytics, Orders View, Delivered, Canceled | Kapitel 12: Administration und Auswertungen |

Kapitel 8 begleitet alle Funktionen mit Sicherheits- und Qualitätsprüfungen. Kapitel 9 bleibt ein gesonderter Übungsdurchlauf des kleineren Kernshops. Seine Zeitgrenze streicht keine Punkte aus diesem Gesamtumfang.

## Vor den jeweiligen Quests zu klären

Die Quelle enthält Stichwörter, keine vollständigen fachlichen Regeln. Offene Details werden vor der betreffenden Quest gemeinsam entschieden und anschließend in `SHOP_DESIGN.md` festgehalten:

- **Email Verification / User Verification:** Wie unterscheiden sich E-Mail-Bestätigung und administrative Benutzerprüfung? Welche Rechte gelten vor einer Bestätigung?
- **Analytics:** Welche Kennzahlen und Zeiträume sollen angezeigt werden?
- **Account / Settings:** Welche allgemeinen Daten und wie viele Adressen werden benötigt?
- **Checkout / Email:** Ist damit eine Kontaktadresse, eine Bestellbestätigung per E-Mail oder beides gemeint?
- **Payment Method:** Welche Zahlungsarten sollen auswählbar sein? Eine Auswahl bedeutet noch keine Integration eines echten Zahlungsanbieters; das Projekt bleibt ein Übungsshop ohne echte Zahlungen.
- **Generate Invoice / Invoice (PDF):** Welche Rechnungsdaten und welcher Zeitpunkt gelten für Erstellung und Download? Kunde und Administrator benötigen passende Zugriffsrechte.
- **Status in progress / Delivered / Canceled:** Welche Übergänge sind erlaubt und wer darf sie auslösen? Der bisherige Kernstatus `pending` muss bei dieser Erweiterung ausdrücklich zugeordnet oder ersetzt werden.
- **CRUD User / CRUD Products:** CRUD bedeutet Anlegen, Lesen, Ändern und Löschen. Vor dem Löschen muss geklärt werden, wie bestehende Bestellungen und historische Daten erhalten bleiben.

Diese offenen Fragen blockieren die laufende Grundlagen-Quest nicht. Sie sind keine bereits getroffenen technischen Entscheidungen.
