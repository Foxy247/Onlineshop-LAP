# PHP Online Shop – Learning Project

In this project, I am developing a simple browser-based online shop using PHP and MySQL, with Laravel selected as the backend framework. My goal is not only to build a functioning shop, but also to understand and explain its data flows, structure, and security rules.

There is no time limit for the learning phase. After enough practice, I should be able to build the defined core shop again within six hours. This is not a shop for real sales or payments.

## Current Implementation and Laravel Transition

The current implementation is a small plain-PHP exercise in `index.php`. Laravel has been selected but is not installed in this repository yet. The transition will be introduced through small learning tasks, preserving the existing exercise and verified progress.

The planned Laravel application will use server-rendered Blade views, MySQL, Laravel's query builder, and Eloquent. PHP, SQL, HTTP, and security remain learning goals. A small direct-PDO exercise may help explain database access; a separate custom database layer is not required for the Laravel shop.

The existing exercise runs through XAMPP Apache at `http://localhost/Onlineshop-LAP/` when Apache is running. XAMPP's checked PHP CLI is 8.0.28. A separate PHP 8.5.12 CLI and Composer 2.8.12 are available through `~/.config/herd-lite/bin`. These are different runtimes; the terminal version does not prove which PHP version Apache uses.

Laravel 13 is the setup target and requires PHP 8.3 or later according to the [official requirements](https://laravel.com/framework/docs/13.x/deployment#server-requirements). The actual dependency and extension requirements will be checked during installation. Laravel's development server can use the newer CLI; an Apache setup would need a compatible PHP runtime and a document root pointing to Laravel's public directory. The new launch procedure will be documented after setup is verified.

## Planned Core Shop

- display catalog products from MySQL
- manage products in a session-based shopping cart
- change quantities, remove products, and calculate totals on the server
- register customers and allow them to log in
- store a simple order with order items
- display a customer's own orders

The binding minimum scope and business rules are documented in `docs/SHOP_DESIGN.md`. Optional features are deferred so the core can be practised within the six-hour budget, including testing and debugging. Timed practice will determine whether the scope fits. Basic security and data integrity remain required.

## Working Method

I program the features myself. Codex supports me with small mini-quests, graduated hints, code reviews, and questions that check my understanding. A quest is only completed after the implementation has been reviewed and I can explain the essential concepts.

Before each quest, we discuss a concrete problem and I propose the next small step. I also practise using search engines and documentation so I can eventually implement the core without AI assistance. Bootstrap may be used for presentation.

The working rules for Codex are documented in `AGENTS.md`. The current status and next task are documented in `PROGRESS.md`.

## Project Documents

- `AGENTS.md` – collaboration with Codex
- `ROADMAP.md` – major development and learning chapters
- `PROGRESS.md` – current verified status
- `docs/SHOP_DESIGN.md` – business behavior of the shop
- `docs/ARCHITECTURE.md` – current technical structure and architectural goals
- `docs/LEARNING_GOALS.md` – knowledge and skills I want to acquire and be able to explain
