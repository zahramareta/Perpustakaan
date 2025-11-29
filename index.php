<?php
require_once __DIR__ . '/init.php';
if (!is_logged_in()) header('Location: /login.php');
$u = current_user();
if ($u['role'] === 'pustakawan') {
    header('Location: /librarian/books.php');
} else {
    header('Location: /borrower/books.php');
}
exit;
