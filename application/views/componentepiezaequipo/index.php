<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Componente Pieza Equipo </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('componentepiezaequipo/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Identificador Componente</th>
						<th style="color:white">Nombre Equipo</th>
						<th style="color:white">Ubicacion Dentro del Equipo</th>
						<th style="color:white">Nombre Componente</th>
						<th style="color:white">Cantidad Piezas (Default)</th>
						<th></th>
                    </tr>
                    <?php foreach($componentepiezaequipo as $c){ ?>
                    <tr>
						<td><?php echo $c['id_componente_pieza_equipo']; ?></td>
						<td><?php echo $c['nombre_equipo']; ?></td>
						<td><?php echo $c['ubicacion_equipo']; ?></td>
						<td><?php echo $c['nombre_componente']; ?></td>
						<td><?php echo $c['cantidad_piezas']; ?></td>
						<td>
                            <a href="<?php echo site_url('componentepiezaequipo/edit/'.$c['id_componente_pieza_equipo']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('componentepiezaequipo/remove/'.$c['id_componente_pieza_equipo']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
                <div class="pull-right">
                    <?php echo $this->pagination->create_links(); ?>                    
                </div>                
            </div>
        </div>
    </div>
</div>
