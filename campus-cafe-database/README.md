# Campus Cafe Database Project

Our project is a database and staff-facing web app for a campus cafe. It tracks staff accounts, customers, menu items, cafe orders, items included in orders, and payments.

## Data Model

The database uses six tables. Each table shows its columns, data types, primary key (PK), and foreign keys (FK) in this Mermaid ER diagram.

```mermaid
erDiagram
    staff {
        INT staff_id PK
        VARCHAR username
        VARCHAR staff_name
        VARCHAR password_hash
        DATETIME created_at
    }

    customers ||--o{ cafe_orders : places
    cafe_orders ||--o{ order_items : contains
    menu_items ||--o{ order_items : included_in
    cafe_orders ||--o| payments : has

    customers {
        INT customer_id PK
        TINYTEXT customer_name
        TINYTEXT email
        TINYTEXT phone
    }

    menu_items {
        INT menu_item_id PK
        TINYTEXT item_name
        TINYTEXT category
        DECIMAL price
        BOOLEAN is_available
    }

    cafe_orders {
        INT order_id PK
        INT customer_id FK
        DATETIME order_date
        TINYTEXT order_status
    }

    order_items {
        INT order_item_id PK
        INT order_id FK
        INT menu_item_id FK
        INT quantity
        DECIMAL unit_price
    }

    payments {
        INT payment_id PK
        INT order_id FK
        DATETIME payment_date
        TINYTEXT payment_method
        DECIMAL amount
        TINYTEXT payment_status
    }
```

### Tables and what they track

| Table | Purpose | Primary key | Foreign keys |
| --- | --- | --- | --- |
| `staff` | Staff login names and password hashes | `staff_id` | None |
| `customers` | Customer names and contact information | `customer_id` | None |
| `menu_items` | Food and drink items, categories, prices, and availability | `menu_item_id` | None |
| `cafe_orders` | Customer orders, dates, and order status | `order_id` | `customer_id` -> `customers` |
| `order_items` | Specific menu items and quantities in each order | `order_item_id` | `order_id` -> `cafe_orders`; `menu_item_id` -> `menu_items` |
| `payments` | Payment details and payment status | `payment_id` | `order_id` -> `cafe_orders` |

### Relationship rules

- **One customer** can place **zero or many cafe orders**; each order belongs to exactly one customer.
- **One cafe order** can contain **zero or many order items**; each order item belongs to exactly one order.
- **One menu item** can appear in **zero or many order items**; each order item refers to exactly one menu item.
- **One cafe order** can have **zero or one payment**; each payment refers to exactly one order. A `UNIQUE` constraint on `payments.order_id` enforces this.
- `cafe_orders` and `menu_items` have a **many-to-many relationship** resolved by the `order_items` junction table.

The SQL file uses `TINYTEXT` for most text columns and `DECIMAL(8,2)` for monetary values. It also applies primary key, foreign key, `NOT NULL`, `UNIQUE`, and `CHECK` constraints. All six tables use InnoDB so MariaDB enforces foreign keys.

## Create the Database

1. On our Debian LAMP server, open phpMyAdmin (`http://<VM-IP>/phpmyadmin`, or `http://localhost:8080/phpmyadmin` if using VirtualBox NAT port forwarding).
2. Log in with a MariaDB user that has permission to create tables and databases.
3. Use the **Import** tab at server level to import [`database/schema.sql`](database/schema.sql), or paste its contents into the **SQL** tab and click **Go**.
4. Confirm the **campus_cafe** database shows six tables: `staff`, `customers`, `menu_items`, `cafe_orders`, `order_items`, and `payments`.
5. Optional: import [`database/sample_data.sql`](database/sample_data.sql) once to add practice records and a sample staff login.
6. Save an actual phpMyAdmin screenshot in [`screenshots/`](screenshots/) showing `campus_cafe` expanded with all six tables.

If upgrading an existing database, run [`database/schema.sql`](database/schema.sql) again to create the new `staff` table before opening the app. Existing table data is preserved.

### Staff sign-in

The sample data creates the development account `admin` with password `password`. Change or remove this sample account before deploying; the database stores a PHP `password_hash()`-compatible hash, never the clear-text password.

For a quick check in phpMyAdmin, run:

```sql
USE campus_cafe;
SHOW TABLES;
```

## Project Files

- `README.md` — campus cafe description, Mermaid ER diagram, and project check-ins.
- `database/schema.sql` — complete CREATE DATABASE and six CREATE TABLE statements.
- `database/sample_data.sql` — optional sample records for testing.
- `app/` — PHP web application (PDO connection to MariaDB).
- `screenshots/` — phpMyAdmin and web app screenshots.

## Submission

Push these files and the phpMyAdmin screenshot to the team's GitHub repository. Add all team members as collaborators. Submit the **GitHub repository link** in Canvas.

## Current app features

- Staff sign-in uses hashed passwords and session-protected pages.
- Every submitted form includes a CSRF token that is checked before any POST action.
- The sales report shows paid revenue by day and best-selling items; cancelled orders are excluded.
- Cancelling an order also changes its payment status to `Cancelled`.
- The sample dataset now includes more customers, menu items, orders, and payments.

---

## Project Check-In 1 — November 10, 2026

### Project description

Campus Cafe is a staff-facing web app for running a campus cafe's ordering system. Staff sign in to manage menu items and customers, create orders, add food and drink items, track order status, record payments, cancel orders, and review sales reports. Everything is stored in the six-table `campus_cafe` MariaDB database, and the PHP pages read and write that data through PDO.

### Current features

All of these work right now against the live database:

- **Database connection check** — the dashboard (`index.php`) confirms PHP is connected to MariaDB and shows the database name and server version.
- **Dashboard** — row counts for all six tables, total paid revenue, and the five most recent orders with totals and payment status.
- **Menu management** (`menu.php`) — add, edit, and delete menu items; set category, price, and availability.
- **Customer management** (`customers.php`) — add, edit, and delete customers, with email validation and an order count for each customer.
- **Orders list** (`orders.php`) — every order with its customer, item count, total, and payment status, plus a filter by order status.
- **Create an order** — pick a customer to start a new order.
- **Order details** (`order.php`) — add menu items with a quantity, remove items, see the running total, and update the order status.
- **Payments** — record one payment per order (Cash, Card, or Meal Plan) for the order total.
- **Staff authentication** — hashed-password login protects each management page.
- **CSRF protection** — all forms include a token validated before POST requests are handled.
- **Sales report** — daily paid revenue and best-selling items, excluding cancelled orders.
- **Order cancellation** — atomically marks the order and any associated payment as Cancelled.
- **Database rules shown in the app:**
  - A customer with orders, or a menu item that's in an order, can't be deleted. The foreign key blocks it and the page shows a friendly message.
  - An order can only be paid once (`UNIQUE` on `payments.order_id`).
  - Items lock after payment.
  - Cancelled orders are locked from further edits and payment.
  - Unavailable menu items can't be added to orders.
- **Basic security:**
  - Every query uses prepared statements, so user input can't cause SQL injection.
  - All output is escaped with `htmlspecialchars`, so entered text can't inject HTML or scripts.
  - Staff passwords are checked with `password_verify`; session cookies are HTTP-only and SameSite.
  - Database credentials live in `config.php`, which is in `.gitignore` and never pushed.

### Database schema

The current schema includes a `staff` table for unique usernames and password hashes, as well as the ordering and payment tables in the ERD above. `order_items.unit_price` preserves historical totals: changing a menu price later doesn't change past orders.

```mermaid
erDiagram
    staff {
        INT staff_id PK
        VARCHAR username
        VARCHAR staff_name
        VARCHAR password_hash
        DATETIME created_at
    }

    customers ||--o{ cafe_orders : places
    cafe_orders ||--o{ order_items : contains
    menu_items ||--o{ order_items : included_in
    cafe_orders ||--o| payments : has

    customers {
        INT customer_id PK
        TINYTEXT customer_name
        TINYTEXT email
        TINYTEXT phone
    }

    menu_items {
        INT menu_item_id PK
        TINYTEXT item_name
        TINYTEXT category
        DECIMAL price
        BOOLEAN is_available
    }

    cafe_orders {
        INT order_id PK
        INT customer_id FK
        DATETIME order_date
        TINYTEXT order_status
    }

    order_items {
        INT order_item_id PK
        INT order_id FK
        INT menu_item_id FK
        INT quantity
        DECIMAL unit_price
    }

    payments {
        INT payment_id PK
        INT order_id FK "UNIQUE"
        DATETIME payment_date
        TINYTEXT payment_method
        DECIMAL amount
        TINYTEXT payment_status
    }
```

### Screenshots

**Database tables in phpMyAdmin**

![campus_cafe tables in phpMyAdmin](screenshots/phpmyadmin-tables.png)

**PHP connected to MariaDB** — the dashboard reads live data from all six tables

![Dashboard showing the database connection](screenshots/dashboard.png)

**Menu management**

![Menu page](screenshots/menu.png)

**Customer management**

![Customers page](screenshots/customers.png)

**Orders list**

![Orders page](screenshots/orders.png)

**Order details with items and payment**

![Order detail page](screenshots/order-detail.png)

### Running the app

1. Import `database/schema.sql` (and optionally `database/sample_data.sql`) in phpMyAdmin.
2. Copy the `app/` folder to the web server, for example `/var/www/html/campus-cafe/`.
3. In `app/`, copy `config.example.php` to `config.php` and enter your MariaDB username and password.
4. Open `http://localhost:8080/campus-cafe/` in a browser.

### Progress summary

**Complete**

- Six-table database with primary keys, foreign keys, and `CHECK`/`UNIQUE` constraints.
- PHP connected to MariaDB with PDO and staff-only authentication.
- CSRF protection on every form.
- Full create, read, update, and delete for menu items and customers.
- Order workflow with payment, cancellation, and payment-status synchronization.
- Sales report, expanded sample records, and responsive page styling.

**Known limitations**

- **Status values are only checked in PHP.** `order_status`, `payment_method`, and `payment_status` are `TINYTEXT` in the database, so allowed values are enforced by the app.
- **No customer-facing ordering page yet.** The site is a staff tool.

---

## Project Check-In 2 — December 2, 2026

### Screenshots

**Dashboard:** PHP is connected to MariaDB and the dashboard shows live counts from the database.

![Updated dashboard](screenshots/dashboard-v2.jpg)

**Records in the database:** the `campus_cafe` tables in phpMyAdmin, with the number of rows in each table.

![campus_cafe tables with records in phpMyAdmin](screenshots/phpmyadmin-tables.png)

### CRUD workflow

We ran a full create, read, update and delete workflow on the **Customers** page.

**1. Create:** we filled in the add-customer form with a test customer.

![Add customer form filled in](screenshots/crud-1-create-form.jpg)

**2. Read:** after saving, the app confirms "Added customer Test Student," and the new customer (ID 4) shows up in the list.

![New customer in the list](screenshots/crud-2-created.jpg)

**3. Update:** we clicked **Edit** on Test Student and changed the email and phone number.

![Edit customer form](screenshots/crud-3-edit-form.jpg)

**4. Updated record:** after saving, the app confirms "Updated Test Student," and the list shows the new email and phone.

![Updated customer in the list](screenshots/crud-4-updated.jpg)

**5. Delete:** we clicked **Delete** and confirmed. The app shows "Customer deleted," and Test Student is gone from the list.

![Customer deleted](screenshots/crud-5-deleted.jpg)

### Validation and security
**Validation (checking what users type in)**
- **Required fields:** customer name is required on the customer form, and menu item name and price are required on the menu form. The forms mark them `required`, and the PHP checks them again on the server (including that the category is one of the allowed menu categories).
- **Input trimming:** `trim()` removes extra spaces from customer name, email, phone, menu item name and the login username before they are used.
- **Email check:** if an email is entered, `filter_var(..., FILTER_VALIDATE_EMAIL)` checks that it is a valid email format before saving.
- **Prices checked as numbers:** a menu price must pass `is_numeric()` and cannot be negative. The price field is also `type="number"` with `min="0"`.
- **IDs and quantities:** ids and quantities from forms and URLs are cast to integers with `(int)`.

**Security (protecting the app and its data)**
- **Prepared statements:** every query that uses user input is a PDO prepared statement with `?` placeholders, and emulated prepares are turned off, so user input cannot change the SQL.
- **Escaped output:** user-entered text is shown through the `e()` helper, which uses `htmlspecialchars`, so it cannot inject HTML or scripts (XSS).
- **Hashed passwords:** staff passwords are stored as bcrypt hashes in `staff.password_hash`, never as plain text. Login uses `password_verify()`, and the session id is regenerated after a successful login.
- **CSRF tokens:** every form includes a hidden random CSRF token (`csrf_field()`), and `verify_csrf_token()` checks it on every POST using `hash_equals()`. A bad or missing token gets a 403 error.
- **Staff-only access:** every page except login requires a staff sign-in, and session cookies are set `httponly` with `samesite=Lax`.
### Remaining tasks
- Deploy the latest code from GitHub to the VM and re-run `schema.sql` so the `staff` table exists. The VM still runs an older version without the login page and sales report.
- Take screenshots of the login page and sales report once they are deployed.
- Test every page end to end in the VM: login, menu, customers, orders, order detail with payment, and the sales report.
- Decide on a customer-facing ordering page, or explain in the presentation that the site is a staff tool.
- Move the allowed values for order status, payment method and payment status into the database so they are not only checked in PHP.
- Change or remove the sample `admin` login before the final demo.
- Prepare the final presentation and demo walkthrough.
- Final README cleanup, then `git pull` and push.

### Known issues
- **Status values are only checked in PHP.** `order_status`, `payment_method`, and `payment_status` are `TINYTEXT` in the database, so allowed values are enforced by the app.
- **No customer-facing ordering page yet.** The site is a staff tool.
- **The VM is behind GitHub.** The copy of the app on our VM is an older version, so it has no login page or sales report yet, and its database has five tables (no `staff` table).
- **Sample login still exists.** The sample data creates a development account with username `admin` and password `password`. It should be changed or removed before real use.

