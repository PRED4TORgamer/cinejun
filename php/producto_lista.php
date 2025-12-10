<?php
    $inicio = ($pagina>0) ? (($pagina * $registros)-$registros) : 0;
    $tabla="";

    // Adaptado para usar tabla producto_comida (alias para mantener plantilla)
    $campos="pc.comida_id AS producto_id, pc.comida_codigo AS producto_codigo, pc.comida_nombre AS producto_nombre, pc.comida_precio AS producto_precio, pc.comida_stock AS producto_stock, '' AS producto_ingreso, pc.comida_foto AS producto_foto, 0 AS categoria_id, pc.usuario_id AS usuario_id, usuario.usuario_id, usuario.usuario_nombre, usuario.usuario_apellido";

    $conexion=conexion();

    if(isset($busqueda) && $busqueda!=""){

        $consulta_datos="SELECT $campos FROM producto_comida pc LEFT JOIN usuario ON pc.usuario_id=usuario.usuario_id WHERE pc.comida_codigo LIKE '%$busqueda%' OR pc.comida_nombre LIKE '%$busqueda%' ORDER BY pc.comida_nombre ASC LIMIT $inicio,$registros";

        $consulta_total="SELECT COUNT(comida_id) FROM producto_comida WHERE comida_codigo LIKE '%$busqueda%' OR comida_nombre LIKE '%$busqueda%'";

    }elseif($categoria_id>0){
        // No hay categoría relacionada en producto_comida; ignoramos filtro por categoría
        $consulta_datos="SELECT $campos FROM producto_comida pc LEFT JOIN usuario ON pc.usuario_id=usuario.usuario_id ORDER BY pc.comida_nombre ASC LIMIT $inicio,$registros";
        $consulta_total="SELECT COUNT(comida_id) FROM producto_comida";
    }else{
        $consulta_datos="SELECT $campos FROM producto_comida pc LEFT JOIN usuario ON pc.usuario_id=usuario.usuario_id ORDER BY pc.comida_nombre ASC LIMIT $inicio,$registros";

        $consulta_total="SELECT COUNT(comida_id) FROM producto_comida";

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
                        if(is_file("./img/producto/".$rows['producto_foto'])){
                        $tabla.='<img src="./img/producto/'.$rows['producto_foto'].'">';
                        }else{
                        $tabla.='<img src="./img/producto.png">';
                        }
               $tabla.='</p>
                    </figure>
                    <div class="media-content">
                        <div class="content">
                          <p>
                            <strong>'.$contador.' - '.$rows['producto_nombre'].'</strong><br>
                            <strong>CODIGO:</strong> '.$rows['producto_codigo'].', <strong>PRECIO:</strong> $'.$rows['producto_precio'].', <strong>STOCK:</strong> '.$rows['producto_stock'].', <strong>INGRESO:</strong> '.$rows['producto_ingreso'].', <strong>CATEGORIA:</strong> - , <strong>REGISTRADO POR:</strong> '.$rows['usuario_nombre'].' '.$rows['usuario_apellido'].'
                          </p>
                        </div>
                        <div class="has-text-right">
                            <a href="index.php?vista=product_img&product_id_up='.$rows['producto_id'].'" class="button is-link is-rounded is-small">Imagen</a>
                            <a href="index.php?vista=product_ingreso&product_id_up='.$rows['producto_id'].'" class="button is-info is-rounded is-small">Ingreso</a>
                            <a href="index.php?vista=product_update&product_id_up='.$rows['producto_id'].'" class="button is-success is-rounded is-small">Actualizar</a>
                            <a href="'.$url.$pagina.'&product_id_del='.$rows['producto_id'].'" class="button is-danger is-rounded is-small">Eliminar</a>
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
        $tabla.='<p class="has-text-right">Mostrando productos <strong>'.$pag_inicio.'</strong> al <strong>'.$pag_final.'</strong> de un <strong>total de '.$total.'</strong></p>';
    }

    $conexion=null;
    echo $tabla;

    if($total>=1 && $pagina<=$Npaginas){
        echo paginador_tablas($pagina,$Npaginas,$url,7);
    }
