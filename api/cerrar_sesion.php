<?php
    session_start();
    session_destroy();
    $_SESSION['session_iniciada'] = 0;
    header("location:../index.php");
?>