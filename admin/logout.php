<?php
require_once '../config/koneksi.php';
$_SESSION=[]; session_destroy();
redirect('login.php');
