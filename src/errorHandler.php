<?php
// src/errorHandler.php
// Deals with any error that the page did not handle itself.

set_exception_handler(function (Throwable $error): void {
    // Write the technical details to the server's log, for the developer.
    error_log($error->getMessage());

    // 500 means "something went wrong on the server".
    if (!headers_sent()) {
        http_response_code(500);
    }

    // Visitors only see a polite message.
    echo "<p>Sorry, something went wrong. Please try again later.</p>";
});