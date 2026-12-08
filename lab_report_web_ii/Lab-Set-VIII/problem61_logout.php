
<?php
session_start();

session_unset();
session_destroy();

header("Location: problem61_login.php");
exit();
?>
