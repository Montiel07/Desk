<?php
    
    session_start();
    require_once "conexion.php";
    $objeto_conexion = conexion();

    $recibe_usuario = $_POST['usuario'];
    $recibe_password = $_POST['pass'];
    $resultado = '';

    $contenido_bd=mysqli_query($objeto_conexion," SELECT * FROM usuarios WHERE nombre='$recibe_usuario'");
  
  if($contenido_asociado=mysqli_fetch_assoc($contenido_bd)){
    
    if($recibe_password==$contenido_asociado['descripcion']){
      $_SESSION['id_rol']=$contenido_asociado['id_rol'];
      $_SESSION['nombre']=$contenido_asociado['nombre'];
      $_SESSION['descripcion']=$contenido_asociado['descripcion'];

      $resultado = mysqli_num_rows($contenido_bd);

    }
  }

  if($resultado == 1){
    echo 1;
  }else{
    echo 0;
  }

  $objeto_conexion->close();

?>