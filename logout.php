<?php

session_start();


// Futa taarifa zote za session
session_unset();


// Haribu session
session_destroy();


// Rudisha kwenye login
header("Location: login.php");

exit();

?>
