<?php
// Initialize the session
session_start();
 unset($_SESSION["mp_loggedin"]);

unset($_SESSION["mp_session"]);
unset($_SESSION["mp_username"]);
unset($_SESSION["mp_password"]);
unset($_SESSION["mp_userid"]);
unset($_SESSION["mp_usergroup"]);
unset($_SESSION["mp_usercomp"]);
unset($_SESSION["mp_procurement_token"]);
unset($_SESSION["mp_comp_name"]);
unset($_SESSION["mp_comp_sname"]);
unset($_SESSION["mp_comp_state"]);
unset($_SESSION["mp_comp_conv_value"]);

// Redirect to login page
header("location: index.php");
exit;
?>