**Project Title**
This project is a simple content management system built with Laravel 12. It demonstrates essential CRUD (Create, Read, Update, Delete) operations for managing categories and creating courses with multiple modules and content.

**Getting Started**
These instructions will get you a copy of the project up and running on your local machine for development and testing purposes.

**Prerequisites**
Ensure you have the following installed on your system:

    . PHP (version compatible with Laravel 12)
    . Composer (latest version)
    . Node.js (latest version)
    . MySQL or another compatible database

**Installation**
Clone the repository:

Bash
git clone <https://github.com/SourvePaul/course-creator-app>
Navigate into the project directory:

Bash
cd <course-creator-app>

**Install PHP dependencies:**

Bash
composer install

**Install Node.js dependencies:**

Bash
npm install
Create a .env file:
Copy the .env.example file and rename it to .env.

Bash
cp .env.example .env
Configure your database:
Update the database credentials in the .env file.

Code snippet

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ourse_creator_db
DB_USERNAME=root
DB_PASSWORD=

Run database migrations and seeders:

Bash
php artisan migrate --seed
Generate application key:

Bash
php artisan key:generate
Link storage (if needed):

Bash
php artisan storage:link
Run the development server:

Bash
php artisan serve

Compile assets:

Bash
npm run dev
(or npm run build for production)

**Project Features**
**Category Management:**

Create new categories.
    . View a list of all existing categories.
    . Edit and delete categories.

Course Creation:
    . Create a new course.
    . Add multiple modules to a course.
    . Add multiple content items to each module.

**Access Credentials**
Use the following credentials to log in and test the application's features:

**Username**: admin@gmail.com
**Password**: 12341234

Technologies Used
Backend: Laravel 12
Frontend: HTML, CSS, JavaScript
Database: MySQL

Contact
For any questions or issues, please contact.
