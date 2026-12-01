# PHP Online Shop – Learning Project

In this project, I am developing a simple browser-based online shop using PHP and MySQL. My goal is not only to build a functioning shop, but also to understand and explain its data flows, structure, and security rules.

I am building the core shop in plain PHP first.

There is no time limit for the learning phase. After enough practice, I should be able to build the defined core shop again within six hours. This is not a shop for real sales or payments.

## Run Locally

Open the project folder under XAMPP's `htdocs` in VS Code. Start Apache in XAMPP and open [the local shop](http://localhost/Onlineshop-LAP/). The current exercise runs from `index.php`.

## Planned Core Shop

- display catalog products from MySQL
- manage products in a session-based shopping cart
- change quantities, remove products, and calculate totals on the server
- register customers and allow them to log in
- store a simple order with order items
- display a customer's own orders

The binding minimum scope and business rules are documented in `docs/SHOP_DESIGN.md`. Optional features are deferred so the core can be practised within the six-hour budget, including testing and debugging. Timed practice will determine whether the scope fits. Basic security and data integrity remain required.

## Full Project Scope and To-do Reference

The complete planned shop follows the supplied [ToDo.docx](docs/references/ToDo.docx). A verbatim checklist with the original hierarchy, milestone mapping and open questions is available in [docs/TODO.md](docs/TODO.md).

The full scope includes administration, verification, account settings, addresses, payment method selection, invoices/PDF, analytics and further order statuses. These are planned milestones beyond the smaller six-hour practice core. The project remains a learning shop without real payments. Checklist items are completed only after implementation, testing and an understanding check.

The reference was copied unchanged from the local LAP2025 folder on 27 November 2026. It is a project snapshot, not an automatically synchronised link. This scope applies to the PHP project; the parallel Laravel project has its own harness.

## Working Method

I program the features myself. Codex supports me with small mini-quests, graduated hints, code reviews, and questions that check my understanding. A quest is only completed after the implementation has been reviewed and I can explain the essential concepts.

Before each quest, we discuss a concrete problem and I propose the next small step. I also practise using search engines and documentation so I can eventually implement the core without AI assistance. Bootstrap may be used for presentation.

The working rules for Codex are documented in `AGENTS.md`. The current status and next task are documented in `PROGRESS.md`.

## Project Documents

- `docs/references/ToDo.docx` – supplied reference for the full planned feature scope
- `docs/TODO.md` – complete checklist, milestone mapping and open questions
- `AGENTS.md` – collaboration with Codex
- `ROADMAP.md` – major development and learning chapters
- `PROGRESS.md` – current verified status
- `docs/SHOP_DESIGN.md` – business behavior of the shop
- `docs/ARCHITECTURE.md` – current technical structure and architectural goals
- `docs/LEARNING_GOALS.md` – knowledge and skills I want to acquire and be able to explain
