<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cajero automático</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body >
    <div class="container d-flex flex-column align-items-center justify-content-center border border-dark shadow p-3 mt-5 bg-white rounded w-75">
        <img src='imagenes/banco.png' style='width:60px' >
      <h1 class="mb-4">Bienvenido a PHP Bank</h1> 
        <form action="" method="post">
            <label for="PIN">Pin</label><br>
            <input type="password" name="pin" required class="mb-3 rounded-pill form-control">
            
            <label for="">Monto a retirar</label><br>
            <input type="number" name="monto" min="1" required class="mb-3 rounded-pill form-control">
            
            <button type="submit" value="Retirar" class="btn btn-success rounded-pill">Realizar retito</button>
            <button type="button" onclick="window.location.href='index.php'" class=" btn btn-outline-success rounded-pill">Finalizar</button>
            <!-- hacemos que la pagina se recargue sola -->
            
        </form>

        <?php
            
            //utilizamos las variables de entorno $_SERVER
            if($_SERVER["REQUEST_METHOD"]=="POST"){ //Preguntamos por el metodo de envio es post
                //capturamos las variables del formulario
                $pinIngresado = $_POST['pin'];
                $montoRetirar = $_POST['monto'];
                // echo " $pinIngresado ------ $montoRetirar"; lo hicimos para probar
                
                // simulamos que los datos esta en una BD
                $cliente="Aprendiz"; //string
                $saldoInicial=50000; //integer
                $pinCorrecto=1234; 
                // Lógica de la validación
                if($pinIngresado == $pinCorrecto){
                    if($montoRetirar <= $saldoInicial){
                        $nuevoSaldo = $saldoInicial-$montoRetirar;

                        echo "<br><div class='card  mx-auto'>
                               <div class='card-header '><h5>Transacción Exitosa</h5><div/>
                               <hr>
                                <div class='card-body'>
                                 <p class='text-primary'><i class='bi bi-cash-coin'></i> Tu saldo actual es: $saldoInicial</p>
                                 <hr>
                                 <p class='text-danger'><i class='bi bi-credit-card-2-front-fill'></i> Tu monto retirado es:$montoRetirar</p>
                                 <hr>
                                 <p class='text-success'><i class='bi bi-wallet'></i> Tu nuevo saldo es: $nuevoSaldo</p>
                                 
                                <div/>
                            <div/>"
                        ;

                    }
                    else{
                        echo "<br><div class='text-danger card  mx-auto text-center border border-danger'><div class='card-header'><p>Saldo insuficiente</p><img src='imagenes/lucro.png' style='width:50px'><div/>";
                    }
                }
                else{

                 echo "<br><div class='text-danger card  mx-auto text-center border border-danger'><div class='card-header'><p>Pin incorrecto!!</p><img src='imagenes/contraseñas.png' style='width:50px' ><div/>";
                }
            }
        ?>
    </div>



    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
