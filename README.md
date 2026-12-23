# LearningCommons: Library Management System

A web-based library information system built with Laravel for the IT 110 final project. Library staff use it to manage the book catalogue and library members, and to record borrowings and returns. Admins can also manage user accounts and delete records.

**Repository:** `Final-Lara-Proj-AIGO1-Dionson-Abbu-Cafe`
**Section:** AIGO1

## Group members and modules

| Member | Name | Module | Branch |
|---|---|---|---|
| Member 1 (Group Leader) | Ralph Dionson | Authentication, roles, Dashboard, User Management, shared layout and navigation | `dev-member1-Dionson` |
| Member 2 | Shayna Cafe | Books (main records module) | `dev-member2-Cafe` |
| Member 3 | Jemuel Abbu | Borrowings (transaction module) and Members | `dev-member3-Abbu` |

All work was merged into `main` through Pull Requests.

## Features

### Member 1: Authentication, Dashboard, and Integration
- Login and registration with Laravel Breeze. Every page except login and registration requires an account.
- Two roles, **Admin** and **Staff**. New registrations are Staff. Only an Admin can delete records.
- Dashboard with 6 summary cards and 2 Chart.js bar charts (book titles per category, borrowings per month). Cards link to the matching filtered list.
- User Management (Admin only): list and search accounts, create Admin or Staff accounts, change roles, reset a forgotten password, delete accounts.
- Shared layout and navigation used by every module.

### Member 2: Books
- Full CRUD: list, add, view, edit and delete books, each with authors and a category.
- Search by title, ISBN or publisher, with pagination.
- A book that has borrowing history cannot be deleted.
- JavaScript: delete confirmation before a book is removed.

### Member 3: Borrowings and Members
- Borrowings: full CRUD linked to Books and Members. Dropdowns select the book and member when recording a borrowing, and available copies update automatically.
- Search by member or book, and filter by status (Borrowed, Overdue, Returned), with pagination.
- A "Mark returned" button on the list and details page returns a book in one click with today's date.
- Fines: a book returned after its due date is charged ₱5.00 for each day late. The borrowing's details page shows the fine (or the amount building up on a book still out) and lets staff mark it as paid. The Borrowings list has a Fine column and an "Unpaid fine" filter that shows who still owes money. The dashboard's Unpaid fines card shows the total still owed and links to that filtered list.
- Members: full CRUD with search, status filter (Active, Suspended) and pagination. Each member's page shows their borrowing history.
- JavaScript: delete confirmation modal, auto-computed due date from the loan days, today's date filled in when a loan is marked returned, and member numbers typed in capital letters.

### Roles

| Action | Admin | Staff |
|---|---|---|
| View, add and edit books, members and borrowings | Yes | Yes |
| Delete books, members and borrowings | Yes | No |
| Manage user accounts | Yes | No |

## ERD

![Entity Relationship Diagram](docs/erd.png)

Main relationships:
- A **category** has many **books**. A book may have no category.
- **Authors** and **books** are many-to-many through the `author_book` table.
- A **book** has many **borrowings**, and a **member** has many **borrowings**.
- A **user** (`issued_by`) records many **borrowings**.
- A **borrowing** can have many **fines**.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- MySQL, or SQLite (the default in `.env.example`)

## Setup

The Laravel project is in the `IT_110_FinalProject` folder.

1. Clone the repository and open the project folder:
   ```bash
   git clone https://github.com/soxeeyeppeo/Final-Lara-Proj-AIGO1-Dionson-Abbu-Cafe.git
   cd Final-Lara-Proj-AIGO1-Dionson-Abbu-Cafe/IT_110_FinalProject
   ```
2. Install the PHP packages:
   ```bash
   composer install
   ```
3. Create the `.env` file:
   ```bash
   cp .env.example .env
   ```
   On Windows Command Prompt, use `copy .env.example .env`.
4. Generate the application key:
   ```bash
   php artisan key:generate
   ```
5. Set up the database.
   - **SQLite (default):** create an empty file named `database/database.sqlite`.
   - **MySQL:** create an empty database, then edit `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_database_name
     DB_USERNAME=root
     DB_PASSWORD=
     ```
6. Create the tables and load the sample data:
   ```bash
   php artisan migrate --seed
   ```
7. Install the front-end packages and start Vite:
   ```bash
   npm install
   npm run dev
   ```
8. In a second terminal, start the Laravel server:
   ```bash
   php artisan serve
   ```
9. Open http://127.0.0.1:8000 and log in with one of the accounts below.

## Default login accounts

These accounts are created by `database/seeders/RoleUserSeeder.php` when you run `php artisan migrate --seed`.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@library.test` | `password` |
| Staff | `staff@library.test` | `password` |

The seeders also add 123 books in 11 categories, 12 members and 12 borrowings, so every module has data to demo.

## Screenshots

### Login
![Login page](docs/screenshots/01-login.png)

### Dashboard (Member 1)
![Dashboard with summary cards and charts](docs/screenshots/02-dashboard.png)

### User Management (Member 1, Admin only)
![User Management page](docs/screenshots/07-user-management.png)

### Books (Member 2)
![Books list as Admin](docs/screenshots/03-books.png)

Signed in as Staff, the Delete buttons are hidden:

![Books list as Staff](docs/screenshots/08-books-staff-view.png)

### Members (Member 3)
![Members list](docs/screenshots/04-members.png)

### Borrowings (Member 3)
![Borrowings list](docs/screenshots/05-borrowings.png)

![New borrowing form with book and member dropdowns](docs/screenshots/06-borrowing-create.png)

## Running the tests

```bash
cd IT_110_FinalProject
php artisan test
```

## Built with

- Laravel 13 and Laravel Breeze
- Blade, Tailwind CSS and Alpine.js
- Chart.js
- MySQL or SQLite
