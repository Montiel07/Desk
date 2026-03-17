$(document).ready(function() {

    $('#btn_nuevo_usuario').click(function(){

        if ($('#recolecta_paterno').val() == '') {
            Swal.fire({
                title: "error!",
                text: "Ingresa paterno!",
                icon: "error",
                showConfirmButton: false,
                timer: 1000
            });
            return false;

        }else if ($('#recolecta_materno').val() == '') {
            Swal.fire({
                title: "error!",
                text: "Ingresa materno!",
                icon: "error"
            });
            return false;
        } 

         recolecta_informacion = "paterno=" + $('#recolecta_paterno').val() +
                                 "&materno=" + $('#recolecta_materno').val() +
                                 "&nombre=" + $('#recolecta_nombre').val() +
                                 "&nacimiento=" + $('#recolecta_fecha_nacimiento').val() +
                                 "&genero=" + $('#recolecta_genero').val() +
                                 "&teléfono=" + $('#recolecta_teléfono').val() +
                                 "&correo=" + $('#recolecta_correo').val() +
                                 "&usuario=" + $('#recolecta_usuario').val() +
                                 "&password=" + $('#recolecta_password').val()+
                                 "&rol="      + $('#recolecta_rol').val()+
                                 "&ubicacion=" + $('#recolecta_ubicacion').val();




        // console.log("eso es de js " + recolecta_informacion);
        

        $.ajax({
            type: 'POST',
            url: 'controller/controller_nuevo_usuario.php',
            data: recolecta_informacion,
            success:function (r) {
                if(r == 1){
                    Swal.fire({
                        title: "Bien!",
                        text: "Datos registrados!",
                        icon: "success"
                    });
                }else{
                    Swal.fire({
                        title: "Error!",
                        text: "Datos no registrados!",
                        icon: "warning"
                    });
                }
            }
                
        });

    });

});