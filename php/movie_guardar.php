<?php
    require_once "../inc/session_start.php";
    require_once "main.php";

    /*== Almacenando datos ==*/
    $titulo = limpiar_cadena($_POST['pelicula_titulo']);
    $genero = isset($_POST['pelicula_genero']) ? limpiar_cadena($_POST['pelicula_genero']) : '';
    $precio = limpiar_cadena($_POST['pelicula_precio_ticket']);
    $duracion = isset($_POST['pelicula_duracion']) ? limpiar_cadena($_POST['pelicula_duracion']) : '';
    $stock = isset($_POST['pelicula_stock_entradas']) ? limpiar_cadena($_POST['pelicula_stock_entradas']) : '0';

    /*== Verificando campos obligatorios ==*/
    if($titulo=="" || $precio=="" ){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Ocurrió un error inesperado!</strong><br>
                Falta completar campos obligatorios
            </div>
        ';
        exit();
    }

    /*== Validaciones básicas ==*/
    if(verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,$#\\-\\/ ]{1,255}", $titulo)){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Error!</strong><br>
                El TÍTULO no coincide con el formato solicitado
            </div>
        ';
        exit();
    }

    if($genero!="" && verificar_datos("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ, ]{1,100}", $genero)){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Error!</strong><br>
                El GÉNERO no coincide con el formato solicitado
            </div>
        ';
        exit();
    }

    if(verificar_datos("[0-9.]{1,25}", $precio)){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Error!</strong><br>
                El PRECIO no coincide con el formato solicitado
            </div>
        ';
        exit();
    }

    if($duracion!="" && verificar_datos("[0-9]{1,5}", $duracion)){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Error!</strong><br>
                La DURACIÓN no coincide con el formato solicitado
            </div>
        ';
        exit();
    }

    if(verificar_datos("[0-9]{1,11}", $stock)){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Error!</strong><br>
                El STOCK no coincide con el formato solicitado
            </div>
        ';
        exit();
    }

    /*== Generar código automáticamente (siempre) ==*/
    $conexion = conexion();
    $maxAttempts = 10;
    $attempt = 0;
    do {
        $generated = 'MOV'.time().mt_rand(100,999);
        $check = $conexion->prepare("SELECT pelicula_codigo FROM pelicula WHERE pelicula_codigo = ?");
        $check->execute([$generated]);
        $exists = $check->rowCount() > 0;
        $attempt++;
    } while($exists && $attempt < $maxAttempts);

    if($exists){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Error!</strong><br>
                No se pudo generar un código único para la película, intenta nuevamente
            </div>
        ';
        exit();
    }

    $codigo = $generated;

    /*== Verificando título duplicado ==*/
    $check2=conexion();
    $check2=$check2->prepare("SELECT pelicula_titulo FROM pelicula WHERE pelicula_titulo = ?");
    $check2->execute([$titulo]);
    if($check2->rowCount()>0){
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Ocurrió un error!</strong><br>
                El TÍTULO ingresado ya está registrado
            </div>
        ';
        exit();
    }
    $check2=null;

    /* Directorio de imagenes (img/pelicula) */
    $img_dir = '../img/pelicula/';

    /*== Manejo de la imagen ==*/
    if(isset($_FILES['pelicula_foto']) && $_FILES['pelicula_foto']['name']!="" && $_FILES['pelicula_foto']['size']>0){

        if(!file_exists($img_dir)){
            if(!mkdir($img_dir,0777)){
                echo '
                    <div class="notification is-danger is-light">
                        <strong>¡Ocurrió un error!</strong><br>
                        Error al crear el directorio de imágenes
                    </div>
                ';
                exit();
            }
        }

        if(mime_content_type($_FILES['pelicula_foto']['tmp_name'])!="image/jpeg" && mime_content_type($_FILES['pelicula_foto']['tmp_name'])!="image/png"){
            echo '
                <div class="notification is-danger is-light">
                    <strong>¡Ocurrió un error!</strong><br>
                    Formato de imagen no permitido
                </div>
            ';
            exit();
        }

        if(($_FILES['pelicula_foto']['size']/1024) > 3072){
            echo '
                <div class="notification is-danger is-light">
                    <strong>¡Ocurrió un error!</strong><br>
                    La imagen supera el límite de peso permitido (3MB)
                </div>
            ';
            exit();
        }

        switch(mime_content_type($_FILES['pelicula_foto']['tmp_name'])){
            case 'image/jpeg':
              $img_ext = ".jpg";
            break;
            case 'image/png':
              $img_ext = ".png";
            break;
        }

        @chmod($img_dir,0777);
        $img_nombre = renombrar_fotos($titulo);
        $foto = $img_nombre.$img_ext;

        if(!move_uploaded_file($_FILES['pelicula_foto']['tmp_name'], $img_dir.$foto)){
            echo '
                <div class="notification is-danger is-light">
                    <strong>¡Ocurrió un error!</strong><br>
                    No se pudo subir la imagen en este momento
                </div>
            ';
            exit();
        }

    }else{
        $foto = "";
    }

    /*== Guardando datos en pelicula ==*/
    $guardar=conexion();
    $guardar=$guardar->prepare("INSERT INTO pelicula(pelicula_codigo,pelicula_titulo,pelicula_genero,pelicula_precio_ticket,pelicula_duracion,pelicula_foto,pelicula_stock_entradas,usuario_id) VALUES(:codigo,:titulo,:genero,:precio,:duracion,:foto,:stock,:usuario)");

    $marcadores = [
        ":codigo" => $codigo,
        ":titulo" => $titulo,
        ":genero" => $genero,
        ":precio" => $precio,
        ":duracion" => $duracion,
        ":foto" => $foto,
        ":stock" => $stock,
        ":usuario" => isset($_SESSION['id'])?$_SESSION['id']:null
    ];

    $guardar->execute($marcadores);

    if($guardar->rowCount()==1){
        echo '
            <div class="notification is-info is-light">
                <strong>¡PELÍCULA REGISTRADA!</strong><br>
                La película se registró con éxito
            </div>
        ';
    }else{
        if(is_file($img_dir.$foto) && $foto!=""){
            @chmod($img_dir.$foto,0777);
            @unlink($img_dir.$foto);
        }
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Ocurrió un error inesperado!</strong><br>
                No se pudo registrar la película, intenta nuevamente
            </div>
        ';
    }
    $guardar = null;
