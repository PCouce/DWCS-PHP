<!--Inicio HTML -->
<div class="row">       
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="get" action="/proveedores">
                <input type="hidden" name="order" value="1"/>
                <div
                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>                                    
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <!--<form action="./?sec=formulario" method="post">                   -->
                    <div class="row">
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="cif">CIF:</label>
                                <input type="text" class="form-control" name="cif" id="cif" value="" />
                            </div>
                        </div>  
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="nombre">Nombre:</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="codigo">Código:</label>
                                <input type="text" class="form-control" name="codigo" id="codigo" value="" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="id_pais">País:</label>
                                <select name="id_pais" id="id_pais" class="form-control" data-placeholder="Pais">
                                    <option value="">-</option>
                                    <option value="1" >Europa</option>
                                    <option value="2" >Asia</option>                                                                            
                                </select>
                            </div>
                        </div>                        
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="productos">Nº Productos:</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="text" class="form-control" name="min_productos" id="min_productos" value="" placeholder="Mí­nimo" />
                                    </div>
                                    <div class="col-6">
                                        <input type="text" class="form-control" name="max_productos" id="max_productos" value="" placeholder="Máximo" />
                                    </div>
                                </div>
                            </div>
                        </div>                           
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">                     
                        <a href="/proveedores" value="" name="reiniciar" class="btn btn-danger">Reiniciar filtros</a>
                        <input type="submit" value="Aplicar filtros" name="enviar" class="btn btn-primary ml-2"/>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-12">
        <div class="card shadow mb-4">
            <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Proveedores</h6>                                    
            </div>
            <!-- Card Body -->
            <div class="card-body" id="card_table">
                <div id="button_container" class="mb-3"></div>
                <!--<form action="./?sec=formulario" method="post">                   -->
                <table id="tabladatos" class="table table-striped">                    
                    <thead>
                        <tr>
                            <th><a href="/proveedores?order=1">CIF</a> <i class="fas fa-sort-amount-down-alt"></i></th>
                            <th><a href="/proveedores?order=2">Código</a> </th>
                            <th><a href="/proveedores?order=3">Nombre</a> </th>
                            <th><a href="/proveedores?order=4">Teléfono</a> </th>
                            <th><a href="/proveedores?order=5">País</a> </th>
                            <th><a href="/proveedores?order=6">Nº Productos</a> </th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($proveedores as $proveedore):?>
                        <tr>
                            <td><?php echo $proveedore['cif']?></td>
                            <td><?php echo $proveedore['codigo'] ?? "-"?></td>
                            <td><?php echo $proveedore['nombre'] ?? "-"?></td>
                            <td><?php echo $proveedore['telefono'] ?? "-"?></td>
                            <td><?php echo $proveedore['country_name'] ?? "-"?></td>
                            <td><?php echo $proveedore['country_name'] ?? "-"?></td>
                            <td>
                                <?php
                                if (str_contains($_SESSION['permisos']['proveedores'], 'r')):
                                    ?>
                                    <?php if(isset($proveedore['email'])):?>
                                        <a href="<?php echo $proveedore['website'] ?>"
                                           class="btn btn-primary ml-2"><i class="fas fa-globe"></i></a>
                                    <?php
                                    endif;
                                    if(isset($proveedore['email'])):
                                        ?>
                                        <a href="mailto:<?php echo $proveedore['email'] ?>"
                                           class="btn btn-secondary"><i class="fas fa-envelope"></i></a>
                                <?php
                                    endif;
                                    endif;
                                    if (str_contains($_SESSION['permisos']['proveedores'], 'w')):
                                    ?>
                                    <a href="/proveedores/edit/<?php echo $proveedore['cif']?>"
                                       class="btn btn-success"><i class="fas fa-edit"></i></a>
                                <?php
                                endif;
                                if (str_contains($_SESSION['permisos']['proveedores'], 'd')):
                                    ?>
                                    <a href="/proveedores/delete/<?php echo $proveedore['cif']?>"
                                       class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>                    
                </table>
            </div>
            <div class="card-footer">
                <nav aria-label="Navegacion por paginas">
                    <ul class="pagination justify-content-center">
                        <li class="page-item">
                            <a class="page-link" href="/proveedores?page=1&order=1" aria-label="First">
                                <span aria-hidden="true">&laquo;</span>
                                <span class="sr-only">First</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="/proveedores?page=2&order=1" aria-label="Previous">
                                <span aria-hidden="true">&lt;</span>
                                <span class="sr-only">Previous</span>
                            </a>
                        </li>

                        <li class="page-item active"><a class="page-link" href="#">3</a></li>   
                        <li class="page-item">
                            <a class="page-link" href="/proveedores?page=4&order=1" aria-label="Next">
                                <span aria-hidden="true">&gt;</span>
                                <span class="sr-only">Next</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="/proveedores?page=8&order=1" aria-label="Last">
                                <span aria-hidden="true">&raquo;</span>
                                <span class="sr-only">Last</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>                        
</div>
<!--Fin HTML -->