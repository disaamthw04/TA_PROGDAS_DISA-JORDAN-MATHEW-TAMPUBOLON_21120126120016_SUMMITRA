<?php
require_once '../config/koneksi.php';
if(!empty($_SESSION['admin_id'])) redirect('dashboard.php');
redirect('login.php');
