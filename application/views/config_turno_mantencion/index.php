<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado Turno por Faena </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('config_turno_mantencion/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Turno Mantencion</th>
						<th>Mantencion</th>
						<th>Turno</th>
						<th>Cantidad Movimientos Porturno</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($config_turno_mantencion as $c){ ?>
                    <tr>
						<td><?php echo $c['idConfig_turno_Mantencion']; ?></td>
						<td><?php echo $c['id_mantencion']; ?></td>
						<td><?php echo $c['Id_turno']; ?></td>
						<td><?php echo $c['cantidad_movimientos_porturno']; ?></td>
						<td>
                            <a href="<?php echo site_url('config_turno_mantencion/edit/'.$c['idConfig_turno_Mantencion']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('config_turno_mantencion/remove/'.$c['idConfig_turno_Mantencion']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
