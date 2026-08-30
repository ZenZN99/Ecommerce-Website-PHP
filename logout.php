<?php
require_once __DIR__ . '/config/functions.php';

$_SESSION = [];
session_destroy();
session_start();
setFlash('success', 'You have been logged out.');
redirect('index.php');
