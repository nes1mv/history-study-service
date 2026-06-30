<?php
session_start();

unset($_SESSION['quiz_1_index']);
unset($_SESSION['quiz_1_score']);

header("Location: quiz1.php");
exit();