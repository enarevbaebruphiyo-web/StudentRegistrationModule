# Student Registration Module

A simple PHP and MySQL application for registering and managing students.

## Features
- Welcome page with a button to register a student
- Register, view and update students
- Student list sorted by admission number
- Validation of mandatory fields, age and other invalid input
- Duplicate admission numbers are blocked
- Friendly message when something goes wrong
- Purple design that also fits small screens
- Automated tests

## Requirements
- XAMPP with PHP 8.2
- Git

## Setup
1. In Git Bash, download the project:

       cd /c/xampp/htdocs
       git clone https://github.com/enarevbaebruphiyo-web/StudentRegistrationModule.git Student_Registration_Module
       cd Student_Registration_Module

2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, click the SQL tab,
   paste the contents of `database/schema.sql`, and click Go.
4. The database login is in `config/database.php`
   (default: user `root`, no password).
5. Open http://localhost/Student_Registration_Module/

## Running the tests
MySQL must be running. In Git Bash, inside the project folder:

    mkdir -p tools
    curl -L -o tools/phpunit.phar https://phar.phpunit.de/phpunit-11.phar
    /c/xampp/php/php.exe tools/phpunit.phar

The validator tests are unit tests. The duplicate and update tests
are integration tests that use the database and undo their changes.

## Project structure
- Main folder: the web pages
- `assets`: the style file
- `src`: validation, database queries, error handling and side menu
- `config`: database connection
- `database`: table definition
- `tests`: automated tests

## Assumptions
- The system is for secondary school students aged 10 to 20.
- Admission number, first name, last name, date of birth,
  gender and class are mandatory. Email and guardian phone are optional.
- Admission numbers are unique and ignore letter case
  (`adm001` and `ADM001` are the same).
- Gender is recorded as Female or Male.
- Class is typed as free text.
- One trusted user runs the system locally.

## Limitations
- There is no login.
- Students cannot be deleted.
- The Lato font needs an internet connection.