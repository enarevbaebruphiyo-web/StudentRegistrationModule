# Student Registration Module

A simple PHP and MySQL application for registering and managing students.

## Features
- Register a student
- List and view students
- Update student details
- Mandatory field validation
- Duplicate admission numbers are blocked
- Automated tests for these business rules

## Requirements
- XAMPP with PHP 8.2
- Git

## Setup
1. In Git Bash, go to the web folder and download the project:

       cd /c/xampp/htdocs
       git clone https://github.com/enarevbaebruphiyo-web/StudentRegistrationModule.git Student_Registration_Module
       cd Student_Registration_Module

2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, click the SQL tab,
   paste the contents of `database/schema.sql`, and click Go.
4. The database login is in `config/database.php`
   (default: user `root`, no password).
5. Open http://localhost/Student_Registration_Module/students.php

## Running the tests
MySQL must be running. In Git Bash, inside the project folder:

    mkdir -p tools
    curl -L -o tools/phpunit.phar https://phar.phpunit.de/phpunit-11.phar
    /c/xampp/php/php.exe tools/phpunit.phar

## Business rules
1. Admission number, first name, last name, date of birth,
   gender and class are required.
2. No two students can have the same admission number.
3. A student can keep their own admission number when updated.

## Limitations
- There is no login, so it is for local learning only.
- Students cannot be deleted.
- The server does not fully check the format of dates, gender or email.