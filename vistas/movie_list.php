<?php
// vista: movie_list.php - placeholder para ver películas
?>
<section class="section">
  <div class="container is-fluid mb-6">
    <h1 class="title">Películas</h1>
    <h2 class="subtitle">Lista de películas</h2>
  </div>

  <div class="container pb-6 pt-6">
    <?php
        require_once "./php/main.php";

        # Eliminar película #
        if(isset($_GET['movie_id_del'])){
            require_once "./php/pelicula_eliminar.php";
        }

        if(!isset($_GET['page'])){
            $pagina=1;
        }else{
            $pagina=(int) $_GET['page'];
            if($pagina<=1){
                $pagina=1;
            }
        }

        $pagina=limpiar_cadena($pagina);
        $url="index.php?vista=movie_list&page=";
        $registros=15;
        $busqueda="";

        # Paginador película #
        require_once "./php/pelicula_lista.php";
    ?>
  </div>
</section>
