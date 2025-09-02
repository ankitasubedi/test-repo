<?php
require_once '../classes/User.php';

$user = new User();
$result = $user->logout();

redirect('auth/login.php?message=logged_out');
?>
