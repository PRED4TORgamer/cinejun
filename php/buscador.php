<?php
require_once __DIR__ . '/../inc/session_start.php';
require_once __DIR__ . '/main.php';

function redirect_to($url, $status = 303){
    if(!headers_sent()){
        header("Location: $url", true, $status);
        exit();
    }else{
        $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        echo "<script>window.location.href='$safe';</script>";
        echo '<noscript><meta http-equiv="refresh" content="0;url='.$safe.'" /></noscript>';
        exit();
    }
}

$modulo_buscador = limpiar_cadena($_POST['modulo_buscador'] ?? '');

$modulos = ["usuario","categoria","producto","pelicula"];

if(in_array($modulo_buscador, $modulos)){

    $modulos_url = [
        "usuario" => "user_search",
        "categoria" => "category_search",
        "producto" => "product_search",
        "pelicula" => "movie_search"
    ];

    $modulos_url = $modulos_url[$modulo_buscador];

    $modulo_buscador = "busqueda_".$modulo_buscador;


    # Iniciar busqueda #
    if(isset($_POST['txt_buscador'])){

        $txt = limpiar_cadena($_POST['txt_buscador']);

        if($txt == ""){
            echo '
                <div class="notification is-danger is-light">
                    <strong>¡Ocurrio un error inesperado!</strong><br>
                    Introduce el termino de busqueda
                </div>
            ';
        }else{
            if(verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}", $txt)){
                echo '
                    <div class="notification is-danger is-light">
                        <strong>¡Ocurrio un error inesperado!</strong><br>
                        El termino de busqueda no coincide con el formato solicitado
                    </div>
                ';
            }else{
                $_SESSION[$modulo_buscador] = $txt;
                redirect_to("index.php?vista=$modulos_url");
            }
        }
    }


    # Eliminar busqueda #
    if(isset($_POST['eliminar_buscador'])){
        unset($_SESSION[$modulo_buscador]);
        redirect_to("index.php?vista=$modulos_url");
    }

}else{
    echo '
        <div class="notification is-danger is-light">
            <strong>¡Ocurrio un error inesperado!</strong><br>
            No podemos procesar la peticion
        </div>
    ';
}