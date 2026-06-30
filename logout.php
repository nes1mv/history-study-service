<?php
session_start();
session_destroy();
header("Location: title.php");
exit();
