<?php
echo "PHP Configuration: ";
echo php_ini_loaded_file();

echo "<br><br>Sendmail Path: ";
echo ini_get("sendmail_path");

echo "<br><br>SMTP Host: ";
echo ini_get("SMTP");

echo "<br>SMTP Port: ";
echo ini_get("smtp_port");
?> 