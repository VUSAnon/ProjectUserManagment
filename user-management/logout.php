<?php
session_start();
require 'autoload.php';

use App\Services\AuthService;

$auth = new AuthService();
$user = $auth->currentUser(); // load before destroy
$auth->terminate($user);      // logs activity + destroys session

header('Location: login.php');
exit;
