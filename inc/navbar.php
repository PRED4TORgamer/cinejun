<nav class="navbar" role="navigation" aria-label="main navigation">

    <div class="navbar-brand">
        <a class="navbar-item" href="index.php?vista=home">
        <img src="./img/logo.png" width="100" height="100">
        </a>

        <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarBasicExample">
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        <span aria-hidden="true"></span>
        </a>
    </div>

    <div id="navbarBasicExample" class="navbar-menu">
        <div class="navbar-start">

            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">Usuarios</a>
                <div class="navbar-dropdown">
                    <a href="index.php?vista=user_new" class="navbar-item">Nuevo</a>
                    <a href="index.php?vista=user_list" class="navbar-item">Lista</a>
                    <a href="index.php?vista=user_search" class="navbar-item">Buscar</a>
                </div>
            </div>

            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">Categorías</a>
                <div class="navbar-dropdown">
                    <a href="index.php?vista=category_new" class="navbar-item">Nueva</a>
                    <a href="index.php?vista=category_list" class="navbar-item">Lista</a>
                    <a href="index.php?vista=category_search" class="navbar-item">Buscar</a>
                </div>
            </div>

            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">Productos (Comida)</a>
                <div class="navbar-dropdown">
                    <a href="index.php?vista=product_new" class="navbar-item">Nuevo (Comida)</a>
                    <a href="index.php?vista=product_list" class="navbar-item">Lista (Comida)</a>
                    <a href="index.php?vista=product_search" class="navbar-item">Buscar (Comida)</a>
                </div>
            </div>

            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">Películas</a>
                <div class="navbar-dropdown">
                    <a href="index.php?vista=movie_new" class="navbar-item">Agregar Película</a>
                    <a href="index.php?vista=movie_list" class="navbar-item">Ver Películas</a>
                    <a href="index.php?vista=movie_search" class="navbar-item">Buscar Películas</a>
                </div>
            </div>

            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">Ventas</a>
                <div class="navbar-dropdown">
                    <a href="index.php?vista=ticket_sales" class="navbar-item">Venta de entradas</a>
                    <a href="index.php?vista=food_sales" class="navbar-item">Venta de comida</a>
                </div>
            </div>

            <div class="navbar-item has-dropdown is-hoverable">
                <a class="navbar-link">PDF´s</a>
                <div class="navbar-dropdown">
                    <a href="vistas/product_list_pdf.php?type=pelicula" target="_blank" class="navbar-item">Películas</a>
                    <a href="php/entradas_pdf.php" target="_blank" class="navbar-item">Entradas vendidas</a>
                    <a href="php/ventas_comida_pdf.php" target="_blank" class="navbar-item">Ventas de comida</a>
                </div>
            </div>

        </div>

        <div class="navbar-end">
            <div class="navbar-item">
                <div class="buttons">
                    <button id="dark-toggle" class="button is-rounded" type="button" title="Alternar modo oscuro">🌙</button>

                    <a href="index.php?vista=user_update&user_id_up=<?php echo isset($_SESSION['id'])?$_SESSION['id']:''; ?>" class="button is-primary is-rounded">
                        Mi cuenta
                    </a>

                    <a href="index.php?vista=logout" class="button is-link is-rounded">
                        Salir
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
