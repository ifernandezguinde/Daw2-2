<?php

declare(strict_types=1);
?>
<!--Inicio HTML -->
<div class="card shadow mb-4">
    <form method="post" action="">
        <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary"><?php echo $titulo ?>></h6>
        </div>
        <!-- Card Body -->
        <div class="card-body">
            <!--<form action="./?sec=formulario" method="post">                   -->
            <div class="row">
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="cif">CIF:</label>
                        <input type="text" class="form-control"
                               name="cif" id="cif"
                               value="<?php
                               echo $input['cif'] ?? ''; ?>"
                               maxlength="9"
                               placeholder="A1234567B"
                        />
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="codigo">Código:</label>
                        <input type="text" class="form-control"
                               name="codigo" id="codigo"
                               value="<?php
                               echo $input['codigo'] ?? ''; ?>"
                               maxlength="10"
                               placeholder="PRV02345"
                        />
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control"
                               name="nombre" id="nombre"
                               value="<?php
                               echo $input['nombre'] ?? ''; ?>"
                               maxlength="255"
                               placeholder="Proveedor S.L."
                        />
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="direccion">Dirección:</label>
                        <input type="text" class="form-control"
                               name="direccion" id="direccion"
                               value="<?php
                               echo $input['direccion'] ?? ''; ?>"
                               maxlength="255"
                               placeholder=""
                        />
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="text" class="form-control"
                               name="email" id="email"
                               value="<?php
                               echo $input['email'] ?? ''; ?>"
                               maxlength="255"
                               placeholder="no-reply@proveedor.com"
                        />
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="number" class="form-control"
                               name="telefono" id="telefono"
                               value="<?php
                               echo $input['telefono'] ?? ''; ?>"
                               maxlength="9"
                               placeholder="tlf"
                        />
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="form-group">
                        <label for="website">Website:</label>
                        <input type="url" class="form-control"
                               name="website" id="website"
                               value="<?php
                               echo $input['website'] ?? ''; ?>"
                               maxlength="50"
                               placeholder="website"
                        />
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="form-group">
                        <label for="id_country">País:</label>
                        <select name="id_country" id="id_country" class="form-control select2">
                            <option value="">-</option>
                            <?php foreach ($countries as $pais) {
                                ?>
                                <option value="<?php echo $pais['id'] ?>" <?php echo (isset($input['pais']) && $pais['id'] == $input['pais']) ? 'selected' : ''; ?>><?php echo ucfirst($pais['country_name']); ?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <p class="text-danger small"><?php echo $errors['pais'] ?? ''; ?></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="col-12 text-right">
                <a href="/proveedores" class="btn btn-danger">Cancelar</a>
                <input type="submit" value="Guardar" class="btn btn-primary ml-2"/>
            </div>
        </div>
    </form>
</div>
<!--Fin HTML -->