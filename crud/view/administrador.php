<?php
    session_start();
    if ($_SESSION['descripcion'] == 'cliente') {
        header("Location:cliente");
    }
?>

<nav class="navbar navbar-expand-lg" style="background-color: #ffffff;">
    <div class="container">
        <ul class="tab nav">
            <span class="navbar-brand">Navbar</span>
            <li class="nav-item">
                <button class="tablinks" onclick="openCity(event, 'inicio')" id="defaultOpen">Inicio</button>
            </li>
            <li class="nav-item">
                <button class="tablinks" onclick="openCity(event, 'Dispositivos')">Mis Dispositivos</button>
            </li>
            <li class="nav-item">
                <button class="tablinks" onclick="openCity(event, 'Tokyo')">Reportes Soportes</button>
            </li>
            <li class="nav-item">
                <button class="tablinks" onclick="openCity(event, 'mexico')">Usuarios</button>
            </li>
            <li class="nav-item">
                <button class="tablinks" onclick="openCity(event, 'japon')">Asignacion</button>
            </li>
            <li class="nav-item">
                <button class="tablinks" onclick="openCity(event, 'rusia')">Reportes</button>
            </li
        </ul>
    </div>
</nav>

<div class="container mt-5 text-center">
    <div id="inicio" class="tabcontent"> 
        <h3>Agregar Nuevo Usuario</h3>
        <div class="row row-cols-2 row-cols-lg-3 g-2 g-lg-3 mt-3">
            <div class="col">
                <input type="text" id="recolecta_paterno" class="form-control text-center" placeholder="Paterno">
            </div>
            <div class="col">
                <input type="text" id="recolecta_materno" class="form-control text-center" placeholder="Materno">
            </div>
            <div class="col">
                <input type="text" id="recolecta_nombre" class="form-control text-center" placeholder="Nombre">
            </div>
            <div class="col">
                <input type="date" id="recolecta_fecha_nacimiento" class="form-control text-center" placeholder="Fecha de Nacimiento">
            </div>
            <div class="col">
                <input type="text" id="recolecta_genero" class="form-control text-center" placeholder="Genero">
            </div>
            <div class="col">
                <input type="number" id="recolecta_teléfono" class="form-control text-center" placeholder="Teléfono">
            </div>
            <div class="col">
                <input type="email"  id="recolecta_correo" class="form-control text-center"  placeholder="Email" >
            </div>
            <div class="col">
                <input type="text" id="recolecta_usuario" class="form-control text-center" placeholder="Usuario">
            </div>
            <div class="col">
                <input type="text" id="recolecta_password" class="form-control text-center" placeholder="Contraseña">
            </div>
        </div>
            <select id="recolecta_rol" class="form-select text-center mt-3" >
                <option disabled selected value="" hidden> Rol de usuario</option>
                <option value="1">Admin</option>
                <option value="2">Cliente</option>
            </select>
            <div   class="form-control text-center mt-3">
                <textarea type="text" id="recolecta_ubicacion" class="form-control text-center" placeholder="Describir ubicación"></textarea>
            </div>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end" >
                <button class="btn btn-primary" id="btn_nuevo_usuario" type="button">Agregar nuevo</button>
            </div>
    </div>
    
    
    
    <div id="Dispositivos" class="tabcontent">
        <h3>Mis Dispositivos</h3>
        <p>hola.</p> 
    </div>

    <div id="Tokyo" class="tabcontent">
        <h3>Reporte Soporte</h3>
        <p>Tokyo is the capital of Japan.</p>
    </div>
    <div id="mexico" class="tabcontent">
        <h3>Usuarios</h3>
        <p>Tokyo is the capital of Japan.</p>
    </div>
    
</div>

<script src="manager/manager_nuevo_usuario.js"></script>


<script>
    function openCity(evt, cityName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(cityName).style.display = "block";
        evt.currentTarget.className += " active";
    }

    document.getElementById('defaultOpen').click();

</script>
