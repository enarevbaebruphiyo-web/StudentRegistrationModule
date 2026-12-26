<?php
// config/database.php
// The one place where we set up the database connection.

/**
 * Connect to the database and return the connection.
 */
function getConnection(): PDO
{
    // Where the database is and how to log in.
    // These are XAMPP's default settings, for local learning only.
    $host     = "localhost";
    $dbName   = "student_registration";
    $username = "root";
    $password = "";   // XAMPP's root user has no password by default

    // The DSN tells PDO which kind of database to use and where it is.
    $dsn = "mysql:host=$host;dbname=$dbName;charset=utf8mb4";

    $options = [
        // Report database errors as exceptions, so they aren't ignored.
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        // Return each row with column names, e.g. $row["first_name"].
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

        // Use the database's real prepared statements (safer queries).
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    return new PDO($dsn, $username, $password, $options);
}