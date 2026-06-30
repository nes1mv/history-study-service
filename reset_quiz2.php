<?php
session_start();

unset($_SESSION['quiz_2_index']);
unset($_SESSION['quiz_2_score']);

header("Location: quiz2.php");
exit();