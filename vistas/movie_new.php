<?php
// Formulario para agregar película (sin campo código)
?>
<div class="container is-fluid mb-6">
    <h1 class="title">Películas</h1>
    <h2 class="subtitle">Agregar Película</h2>
</div>

<div class="container pb-6 pt-6">
    <?php require_once "./php/main.php"; ?>

    <div class="form-rest mb-6 mt-6"></div>

    <form action="./php/movie_guardar.php" method="POST" class="FormularioAjax" autocomplete="off" enctype="multipart/form-data" >
        <div class="columns">
            <div class="column">
                <div class="control">
                    <label>Título</label>
                    <input class="input" type="text" name="pelicula_titulo" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ().,$#\-\/ ]{1,255}" maxlength="255" required >
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column">
                <div class="control">
                    <label>Género</label>
                    <input class="input" type="text" name="pelicula_genero" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ, ]{0,100}" maxlength="100" >
                </div>
            </div>

            <div class="column">
                <div class="control">
                    <label>Precio ticket</label>
                    <input class="input" type="text" name="pelicula_precio_ticket" pattern="[0-9.]{1,25}" maxlength="25" required >
                </div>
            </div>

            <div class="column">
                <div class="control">
                    <label>Duración (min)</label>
                    <input class="input" type="text" name="pelicula_duracion" pattern="[0-9]{1,5}" maxlength="5" >
                </div>
            </div>

            <div class="column">
                <div class="control">
                    <label>Asientos disponibles de la sala</label>
                    <input class="input" type="text" name="pelicula_stock_entradas" pattern="[0-9]{1,11}" maxlength="11" value="0" >
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column">
                <label>Foto o póster</label><br>
                <div class="file is-small has-name">
                    <label class="file-label">
                        <input class="file-input" type="file" name="pelicula_foto" accept=".jpg, .png, .jpeg" >
                        <span class="file-cta">
                            <span class="file-label">Imagen</span>
                        </span>
                        <span class="file-name">JPG, JPEG, PNG. (MAX 3MB)</span>
                    </label>
                </div>
            </div>
        </div>

        <p class="has-text-centered">
            <button type="submit" class="button is-info is-rounded">Guardar</button>
        </p>
    </form>
</div>
