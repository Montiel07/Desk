<?php
    session_start();
    if ($_SESSION['descripcion'] == 'admin') {
        header("Location:administrador");
    }
?>


<h1>cliente</h1>