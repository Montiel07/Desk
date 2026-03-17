$(document).ready(function() {
   
    $('#btn_enviar_datos').click(function(){

        recolecta_informacion = "usuario=" + $('#recolecta_usuario').val() +
                                "&pass=" + $('#recolecta_password').val();

        // console.log(recolecta_informacion);
        
        $.ajax({
            type: 'POST',
            url: 'controller/controller_login.php',
            data: recolecta_informacion,
            success:function (r) {
                if(r == 1){
                    window.location = "administrador";
                }else{
                    console.log('acceso denegado');
                    
                }
                
            }

        });



    });
    
});
