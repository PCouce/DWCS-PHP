<!--Inicio HTML -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="get" action="">
                <input type="hidden" name="order" value="<?php echo $intOrder; ?>"/>
                <div
                        class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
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
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="pais">País:</label>
                                <select name="pais" id="pais" class="form-control select2">
                                    <option value="">-</option>
                                    <?php foreach ($paises as $pais) {
                                        ?>
                                        <option value="<?php echo $pais['id'] ?>" <?php echo (isset($input['pais']) && $pais['id'] == $input['pais']) ? 'selected' : ''; ?>><?php echo ucfirst($pais['country_name']); ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <p class="text-danger small"><?php echo $errors['pais'] ?? ''; ?></p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="num_productos_min">Num. Productos:</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="text" class="form-control" name="num_productos_min" id="num_productos_min" value="<?php echo $input['num_productos_min'] ?? '' ?>" placeholder="Mínimo" />
                                    </div>
                                    <div class="col-6">
                                        <input type="text" class="form-control" name="num_productos_max" id="num_productos_max" value="<?php echo $input['num_productos_max'] ?? ''?>" placeholder="Máximo" />
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="<?php echo strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?>" class="btn btn-danger">Reiniciar
                            filtros</a>
                        <input type="submit" value="Aplicar filtros" class="btn btn-primary ml-2"/>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php
    if ($proveedores !== []) {
        ?>
        <div class="col-12">
            <div class="card shadow mb-4">
                <div
                        class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <div class="col-6">
                        <h6 class="m-0 font-weight-bold text-primary"><?php echo $titulo; ?></h6>
                    </div>
                    <div class="col-6 text-right">

                        <a href="/proveedores/new" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Alta
                            proveedor</a>
                    </div>
                </div>
                <!-- Card Body -->
                <div class="card-body" id="card_table">
                    <div id="button_container" class="mb-3"></div>
                    <!--<form action="./?sec=formulario" method="post">                                   -->
                    <table id="tabladatos" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th>
                                <a href="<?php echo $urlOrder ?>&order=<?php echo ($intOrder === 1) ? '-' : ''; ?>1">CIF <?php echo (abs($intOrder) === 1) ? '<i class="fas fa-sort-amount-' . ($intOrder > 0 ? 'down' : 'up') . '-alt"></i>' : ''; ?></a>
                            </th>
                            <th><a href="<?php echo $urlOrder ?>&order=<?php echo ($intOrder === 2) ? '-' : ''; ?>2">Código <?php echo (abs($intOrder) === 2) ? '<i class="fas fa-sort-amount-' . ($intOrder > 0 ? 'down' : 'up') . '-alt"></i>' : ''; ?></a>
                            </th>
                            <th><a href="<?php echo $urlOrder ?>&order=<?php echo ($intOrder === 3) ? '-' : ''; ?>3">Nombre <?php echo (abs($intOrder) === 3) ? '<i class="fas fa-sort-amount-' . ($intOrder > 0 ? 'down' : 'up') . '-alt"></i>' : ''; ?></a>
                            </th>
                            <th><a href="<?php echo $urlOrder ?>&order=<?php echo ($intOrder === 4) ? '-' : ''; ?>4">Teléfono <?php echo (abs($intOrder) === 5) ? '<i class="fas fa-sort-amount-' . ($intOrder > 0 ? 'down' : 'up') . '-alt"></i>' : ''; ?></a>
                            </th>
                            <th><a href="<?php echo $urlOrder ?>&order=<?php echo ($intOrder === 5) ? '-' : ''; ?>5">País <?php echo (abs($intOrder) === 6) ? '<i class="fas fa-sort-amount-' . ($intOrder > 0 ? 'down' : 'up') . '-alt"></i>' : ''; ?></a>
                            </th>
                            <th><a href="<?php echo $urlOrder ?>&order=<?php echo ($intOrder === 6) ? '-' : ''; ?>6">Productos <?php echo (abs($intOrder) === 6) ? '<i class="fas fa-sort-amount-' . ($intOrder > 0 ? 'down' : 'up') . '-alt"></i>' : ''; ?></a>
                            </th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        foreach ($proveedores as $proveedor) {
                            ?>
                            <tr>
                                <td><?php echo $proveedor['cif'] ?></td>
                                <td><?php echo $proveedor['codigo'] ?></td>
                                <td><?php echo $proveedor['nombre'] ?></td>
                                <td><?php echo $proveedor['telefono'] ?? "-"?></td>
                                <td><?php echo $proveedor['country_name'] ?></td>
                                <td><?php echo $proveedor['num_productos'] ?></td>
                                <td>
                                    <?php
                                    if (!empty($proveedor['website'])):
                                    ?>
                                    <a href="<?php echo $proveedor['website'] ?>" class="btn btn-info"><i
                                                class="fa fa-globe-europe"></i></a>
                                    <?php
                                    endif;
                                    if (!empty($proveedor['email'])):
                                    ?>
                                    <a href="mailto:<?php echo $proveedor['email'] ?>" class="btn btn-primary"><i
                                                class="fa fa-envelope"></i></a>
                                    <?php endif; ?>

                                    <a href="/proveedores/edit/<?php echo $proveedor['cif'] ?>"
                                       class="btn btn-success ml-3"><i class="fa fa-edit"></i></a>

                                    <a href="/proveedores/delete/<?php echo $proveedor['cif'] ?>"
                                       class="btn btn-danger"><i class="fa fa-trash"></i></a>

                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <nav aria-label="Navegacion por paginas">
                        <ul class="pagination justify-content-center">
                            <?php
                            if ($currentPage > 1) {
                                ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo $urlPage ?>&page=1" aria-label="First">
                                        <span aria-hidden="true">&laquo;</span>
                                        <span class="sr-only">First</span>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link"
                                       href="<?php echo $urlPage ?>&page=<?php echo $currentPage - 1; ?>"
                                       aria-label="Previous">
                                        <span aria-hidden="true">&lt;</span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                </li>
                                <?php
                            }
                            ?>
                            <li class="page-item active"><a class="page-link" href="#"><?php echo $currentPage ?></a>
                            </li>
                            <?php
                            if ($currentPage < $maxPage) {
                                ?>
                                <li class="page-item">
                                    <a class="page-link"
                                       href="<?php echo $urlPage ?>&page=<?php echo $currentPage + 1; ?>"
                                       aria-label="Next">
                                        <span aria-hidden="true">&gt;</span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo $urlPage ?>&page=<?php echo $maxPage; ?>"
                                       aria-label="Last">
                                        <span aria-hidden="true">&raquo;</span>
                                        <span class="sr-only">Last</span>
                                    </a>
                                </li>
                                <?php
                            }
                            ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <?php
    } else {
        ?>
        <div class="col-12">
            <div class="callout callout-warning">
                <h5>No existen proveedores que cumplan los requisitos</h5>
                <p>Realice otra búsqueda o reinicie el listado para ver resultados.</p>
            </div>
        </div>
        <?php
    }
    ?>
</div>
<!--Fin HTML -->