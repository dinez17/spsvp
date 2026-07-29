<?php
include 'check_token.php';

 $_SESSION["mp_session"] = $_POST['sess'];
 echo $_SESSION["mp_session"];
?>