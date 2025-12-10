<?php
    /*== Almacenando datos ==*/
    $movie_id_del = limpiar_cadena($_GET['movie_id_del']);

    /*== Verificando película ==*/
    $check_pelicula = conexion();
    $check_pelicula = $check_pelicula->prepare("SELECT * FROM pelicula WHERE pelicula_id = ?");
    $check_pelicula->execute([$movie_id_del]);

    if($check_pelicula->rowCount()==1){

        $datos = $check_pelicula->fetch();

        $eliminar = conexion();
        $eliminar = $eliminar->prepare("DELETE FROM pelicula WHERE pelicula_id = :id");
        $eliminar->execute([":id"=>$movie_id_del]);

        if($eliminar->rowCount()==1){

            if(is_file("./img/pelicula/".$datos['pelicula_foto']) && $datos['pelicula_foto']!=""){
                @chmod("./img/pelicula/".$datos['pelicula_foto'], 0777);
                @unlink("./img/pelicula/".$datos['pelicula_foto']);
            }

            echo '
                <div class="notification is-info is-light">
                    <strong>¡PELÍCULA ELIMINADA!</strong><br>
                    Los datos de la película se eliminaron con éxito
                </div>
            ';
        }else{
            echo '
                <div class="notification is-danger is-light">
                    <strong>¡Ocurrió un error inesperado!</strong><br>
                    No se pudo eliminar la película, por favor intente nuevamente
                </div>
            ';
        }
        $eliminar = null;
    }else{
        echo '
            <div class="notification is-danger is-light">
                <strong>¡Ocurrió un error inesperado!</strong><br>
                La PELÍCULA que intenta eliminar no existe
            </div>
        ';
    }
    $check_pelicula = null;