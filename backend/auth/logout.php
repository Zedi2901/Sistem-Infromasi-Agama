<?php
// backend/auth/logout.php
require_once __DIR__ . '/../helpers/functions.php';
session_start();
session_unset();
session_destroy();
redirect('frontend/auth/login.php');
