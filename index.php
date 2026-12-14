<?php
require 'config.php';

// Arahkan pengguna ke dashboard sesuai role
if (empty($_SESSION['role'])) {
    redirect('login.php');
}
redirect(strtolower($_SESSION['role']) . '/index.php');
