<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card" style="width: 18rem;">
        <img src="raw/img/hd.png" class="card-img-top" alt="...">
        <div class="card-body">
            <div class="row row-cols-1 row-cols-lg-1 g-2 g-lg-3">
                <div class="col">
                    <input type="text" id="recolecta_usuario" class="form-control text-center" placeholder="Usuario">
                </div>
                <div class="col">
                    <input type="password" id="recolecta_password" class="form-control text-center" placeholder="Contraseña">
                </div>
                <div class="col d-grid gap-2 mt-4">
                    <button class="btn btn-info" id="btn_enviar_datos" style="color:#ffffff;" type="button">Entrar</button>
                </div>
                <div class="col text-center mt-5">
                    <a href="#" class="card-link" data-bs-toggle="modal" data-bs-target="#exampleModal">Contactar con el administrador</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="manager/manager_login.js"></script>

<?php require_once "view/modal.php";?>