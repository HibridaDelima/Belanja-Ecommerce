<?php
session_start();
session_unset();   // Hapus semua variabel session
session_destroy(); // Hancurkan session di server
header("Location: login.php");
exit();
