<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Registro de Avance Faena </h3>
            	<!-- <div class="box-tools">
                    <a href="<?php //echo site_url('bitacora_mantencion/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div> -->
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Id Folio</th>
						<th style="color:white">Equipo Mantenci&oacuten</th>
						<th style="color:white">Responsable</th>
						<th style="color:white">Actividad</th>
						<th style="color:white">Turno Mantenci&oacuten</th>
						<th style="color:white">Fecha Proceso</th>
						<th style="color:white">Fecha Trabajo</th>
						<th style="color:white">Id Proyecto Mantenci&oacuten</th>
						<th style="color:white">Nombre Mantenci&oacuten</th>
						<th style="color:white">Hora Trabajo</th>
						<th style="color:white">Desmontaje</th>
						<th style="color:white">Montaje</th>
						<th style="color:white">Comentario Trabajo</th>
						<th></th>
                    </tr>
                    <?php foreach($bitacora_mantencion as $b){ ?>
                    <tr>
						<td><?php echo $b['id_folio']; ?></td>
						<td><?php echo $b['id_configequipo_mantencion']; ?></td>
						<td><?php echo $b['id_responsable']; ?></td>
						<td><?php echo $b['id_actividad']; ?></td>
						<td><?php echo $b['idconfig_turno_mantencion']; ?></td>
						<td><?php echo $b['fecha_proceso']; ?></td>
						<td><?php echo $b['fecha_trabajo']; ?></td>
						<td><?php echo $b['id_mantencion']; ?></td>
						<td><?php echo $b['nombre_mantencion']; ?></td>
						<td><?php echo $b['hora_trabajo']; ?></td>
						<td><?php echo $b['cantidad_piezas_desmontar_real']; ?></td>
						<td><?php echo $b['cantidad_piezas_montar_real']; ?></td>
						<td><?php echo $b['comentario_trabajo']; ?></td>
						<td>
                            <a href="<?php echo site_url('bitacora_mantencion/edit/'.$b['id_folio']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('bitacora_mantencion/remove/'.$b['id_folio']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
