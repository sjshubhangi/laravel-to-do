Task Management App (Laravel + Basecoat UI)
===========================================

A clean and functional task management application built using Laravel, Blade, and Basecoat UI. 
This project demonstrates CRUD operations, inline editing, validation, filtering, and clean RESTful routing.

------------------------------------------------------------
Features
------------------------------------------------------------

1. Add Tasks
   - Description (required)
   - Optional due date (must be today or later)
   - Validation with clear error messages

2. Edit Tasks
   - Inline editing inside the task list
   - Update description and due date
   - Past due dates allowed if unchanged
   - Prevents Add form from receiving old() values

3. Mark Tasks as Done
   - Separate PATCH route
   - Clean UI button
   - Completed tasks crossed out

4. Filter Tasks
   - All
   - Open
   - Overdue

5. UI
   - Built using Basecoat components
   - Multiline textarea for long descriptions
   - Clean spacing and layout

------------------------------------------------------------
Tech Stack
------------------------------------------------------------

- Laravel 10
- Blade Templates
- Basecoat UI
- MySQL / SQLite
- PHP 8+

------------------------------------------------------------
Installation
------------------------------------------------------------

1. Clone the repository:
   git clone https://github.com/technotwist/laravel-to-do-app-sjshubhangi.git

2. Install dependencies:
   composer install

3. Create environment file:
   cp .env.example .env

4. Generate app key:
   php artisan key:generate

5. Run migrations:
   php artisan migrate

6. Start the server:
   php artisan serve

Visit the app at:
http://127.0.0.1:8000

------------------------------------------------------------
Routes Overview
------------------------------------------------------------

GET     /                     List tasks + filter
POST    /tasks                Add new task
PATCH   /tasks/{task}         Update task details
PATCH   /tasks/{task}/done    Mark task as done

------------------------------------------------------------
Validation Rules
------------------------------------------------------------

Add Task:
- new_description: required
- new_due_date: nullable, date, after_or_equal:today

Edit Task:
- edit_description: required
- edit_due_date: nullable, date, after_or_equal:today (only if changed)

------------------------------------------------------------
Code Quality Highlights
------------------------------------------------------------

- Separate Request classes for Add and Edit
- Clean RESTful routes
- Manual mapping of edit fields to DB columns
- Prevents Add form from being filled during Edit errors
- Inline edit UI with proper error handling
- Past due dates allowed when unchanged

------------------------------------------------------------
Author
------------------------------------------------------------

Shubhangi
Senior Software Engineer (Laravel, PHP, MySQL)
