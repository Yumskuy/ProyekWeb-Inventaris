<?php
require '../config/koneksi.php';
$_SESSION = [];
session_destroy();
pindah('login.php');
