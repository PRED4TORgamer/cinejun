<?php
    $inicio = ($pagina>0) ? (($pagina * $registros)-$registros) : 0;
    $tabla="";

    $campos="p.pelicula_id, p.pelicula_codigo, p.pelicula_titulo, p.pelicula_genero, p.pelicula_precio_ticket, p.pelicula_duracion, p.pelicula_foto, p.pelicula_stock_entradas, p.usuario_id, u.usuario_id, u.usuario_nombre, u.usuario_apellido";

    $conexion=conexion();

    if(isset($busqueda) && $busqueda!=""){

        $consulta_datos="SELECT $campos FROM pelicula p LEFT JOIN usuario u ON p.usuario_id=u.usuario_id WHERE p.pelicula_codigo LIKE '%$busqueda%' OR p.pelicula_titulo LIKE '%$busqueda%' ORDER BY p.pelicula_titulo ASC LIMIT $inicio,$registros";

        $consulta_total="SELECT COUNT(pelicula_id) FROM pelicula WHERE pelicula_codigo LIKE '%$busqueda%' OR pelicula_titulo LIKE '%$busqueda%'";

    }elseif(isset($categoria_id) && $categoria_id>0){
        $consulta_datos="SELECT $campos FROM pelicula p LEFT JOIN usuario u ON p.usuario_id=u.usuario_id WHERE p.categoria_id = ".(int)$categoria_id." ORDER BY p.pelicula_titulo ASC LIMIT $inicio,$registros";
        $consulta_total="SELECT COUNT(pelicula_id) FROM pelicula WHERE categoria_id = ".(int)$categoria_id;
    }else{
        $consulta_datos="SELECT $campos FROM pelicula p LEFT JOIN usuario u ON p.usuario_id=u.usuario_id ORDER BY p.pelicula_titulo ASC LIMIT $inicio,$registros";
        $consulta_total="SELECT COUNT(pelicula_id) FROM pelicula";
    }

    $datos = $conexion->query($consulta_datos);
    $datos = $datos->fetchAll();

    $total = $conexion->query($consulta_total);
    $total = (int) $total->fetchColumn();

    $Npaginas =ceil($total/$registros);

    if($total>=1 && $pagina<=$Npaginas){
        $contador=$inicio+1;
        $pag_inicio=$inicio+1;
        foreach($datos as $rows){
            $tabla.='
                <article class="media">
                    <figure class="media-left">
                        <p class="image is-64x64">';
                        if(is_file("./img/pelicula/".$rows['pelicula_foto']) && $rows['pelicula_foto']!=""){
                            $tabla.='<img src="./img/pelicula/'.$rows['pelicula_foto'].'">';
                        }else{
                            $tabla.='<img src="./img/pelicula.png">';
                        }
               $tabla.='</p>
                    </figure>
                    <div class="media-content">
                        <div class="content">
                          <p>
                            <strong>'.$contador.' - '.htmlspecialchars($rows['pelicula_titulo']).'</strong><br>
                            <strong>CÓDIGO:</strong> '.htmlspecialchars($rows['pelicula_codigo']).', <strong>GÉNERO:</strong> '.htmlspecialchars($rows['pelicula_genero']).', <strong>PRECIO:</strong> $'.$rows['pelicula_precio_ticket'].', <strong>DURACIÓN:</strong> '.$rows['pelicula_duracion'].' min, <strong>STOCK:</strong> '.$rows['pelicula_stock_entradas'].', <strong>REGISTRADO POR:</strong> '.$rows['usuario_nombre'].' '.$rows['usuario_apellido'].'
                          </p>
                        </div>
                        <div class="has-text-right">
                            <a href="index.php?vista=movie_img&movie_id_up='.$rows['pelicula_id'].'" class="button is-link is-rounded is-small">Imagen</a>
                            <a href="index.php?vista=movie_update&movie_id_up='.$rows['pelicula_id'].'" class="button is-success is-rounded is-small">Actualizar</a>
                            <a href="'.$url.$pagina.'&movie_id_del='.$rows['pelicula_id'].'" class="button is-danger is-rounded is-small">Eliminar</a>
                        </div>
                    </div>
                </article>

                <hr>
            ';
            $contador++;
        }
        $pag_final=$contador-1;
    }else{
        if($total>=1){
            $tabla.='
                <p class="has-text-centered" >
                    <a href="'.$url.'1" class="button is-link is-rounded is-small mt-4 mb-4">
                        Haga clic acá para recargar el listado
                    </a>
                </p>
            ';
        }else{
            $tabla.='
                <p class="has-text-centered" >No hay registros en el sistema</p>
            ';
        }
    }

    if($total>0 && $pagina<=$Npaginas){
        $tabla.='<p class="has-text-right">Mostrando películas <strong>'.$pag_inicio.'</strong> al <strong>'.$pag_final.'</strong> de un <strong>total de '.$total.'</strong></p>';
    }

    $conexion=null;
    echo $tabla;

    if($total>=1 && $pagina<=$Npaginas){
        echo paginador_tablas($pagina,$Npaginas,$url,7);
    }
?>