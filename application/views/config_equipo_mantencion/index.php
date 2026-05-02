<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado de Config Equipo Mantención </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('config_equipo_mantencion/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Id Configequipo Mantencion</th>
						<th>Equipo</th>
						<th>Componente Pieza Equipo</th>
						<th>Mantencion</th>
						<th>Nombre Pieza Fictisia</th>
						<th>Cantidad Piezas Desmontar</th>
						<th>Cantidad Piezas Montar</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($config_equipo_mantencion as $c){ ?>
                    <tr>
						<td><?php echo $c['Id_configequipo_mantencion']; ?></td>
						<td><?php echo $c['Id_equipo']; ?></td>
						<td><?php echo $c['Id_componente_pieza_equipo']; ?></td>
						<td><?php echo $c['id_mantencion']; ?></td>
						<td><?php echo $c['nombre_pieza_fictisia']; ?></td>
						<td><?php echo $c['cantidad_piezas_desmontar']; ?></td>
						<td><?php echo $c['cantidad_piezas_montar']; ?></td>
						<td>
                            <a href="<?php echo site_url('config_equipo_mantencion/edit/'.$c['Id_configequipo_mantencion']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('config_equipo_mantencion/remove/'.$c['Id_configequipo_mantencion']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
