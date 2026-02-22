<?php
session_start();
session_destroy();
header("Location: ../auth/seller_login.php");
