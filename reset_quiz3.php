<?php
session_start();

unset($_SESSION['quiz_3_index']);
unset($_SESSION['quiz_3_score']);

header("Location: quiz3.php");
exit();