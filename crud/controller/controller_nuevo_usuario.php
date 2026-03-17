<?php
    
    require_once "conexion.php";
    $objeto_conexion = conexion();

    $recibe_paterno = $_POST['paterno'];
    $recibe_materno = $_POST['materno'];
    $recibe_nombre = $_POST['nombre'];
    $recibe_nacimiento = $_POST['nacimiento'];
    $recibe_genero = $_POST['genero'];
    $recibe_teléfono = $_POST['teléfono'];
    $recibe_correo = $_POST['correo'];
    $recibe_usuario = $_POST['usuario'];
    $recibe_password = $_POST['password'];
    $recibe_rol = $_POST['rol'];
    $recibe_ubicacion = $_POST['ubicacion'];

    $sql = "INSERT INTO nuevo_usuario (paterno,matero,nombre,nacimiento,genero,teléfono,correo,usuario,password,rol,ubicacion)VALUE('$recibe_paterno','$recibe_materno','$recibe_nombre','$recibe_nacimiento','$recibe_genero',
    '$recibe_telefono','$recibe_correo','$recibe_usuario','$recibe_password','$recibe_rol','$recibe_ubicacion')";
    
    $sql_2 = "INSERT INTO usuarios (nombre,rol) VALUE('$recibe_nambre',$recibe_rol)";

    echo $result = mysqli_query($objeto_conexion, $sql);
    

?>