<?php
session_start();
session_destroy();
header("Location: login.html"); // إعادة التوجيه إلى login.html
exit();
?>
