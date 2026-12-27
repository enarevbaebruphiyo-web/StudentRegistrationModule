<?php
// src/sidebar.php: the side menu shared by all pages.

// The file name of the page being viewed, e.g. register.php
$page = basename($_SERVER["SCRIPT_NAME"]);
?>
<nav class="sidebar">
    <strong>Student Registration</strong>

    <!-- class="active" highlights the page you are on -->
    <a href="students.php" class="<?= $page === "students.php" ? "active" : "" ?>">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" style="vertical-align: -3px" aria-hidden="true">
            <circle cx="9" cy="8" r="4"/>
            <path d="M2 21c0-4 3-6 7-6s7 2 7 6M16 4a4 4 0 0 1 0 8M18 15c3 1 4 3 4 6"/>
        </svg>
        Registered students
    </a>

    <a href="register.php" class="<?= $page === "register.php" ? "active" : "" ?>">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" style="vertical-align: -3px" aria-hidden="true">
            <circle cx="9" cy="8" r="4"/>
            <path d="M2 21c0-4 3-6 7-6s7 2 7 6M19 8v6M16 11h6"/>
        </svg>
        Fill in student details
    </a>
</nav>