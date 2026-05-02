<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Mantención Faena  </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('mantencion_faena/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Id Mantenci&oacuten</th>
						<th style="color:white">Equipo</th>
						<th style="color:white">Cliente</th>
						<th style="color:white">Estado</th>
						<th style="color:white">Planta</th>
						<th style="color:white">Faena</th>
						<th style="color:white">Nombre Mantenci&oacuten</th>
						<th style="color:white">Hora Mantenci&oacuten Inicial</th>
						<th style="color:white">Fecha Inicio</th>
						<th style="color:white">Hora Inicio</th>
						<th style="color:white">Fecha Termino</th>
						<th style="color:white">Hora Termino</th>
						<th></th>
                    </tr>
                    <?php foreach($mantencion_faena as $m){ ?>
                    <tr>
						<td><?php echo $m['id_mantencion']; ?></td>
						<td><?php echo $m['id_equipo']; ?></td>
						<td><?php echo $m['id_usuario']; ?></td>
						<td><?php echo $m['id_estado']; ?></td>
						<td><?php echo $m['id_planta']; ?></td>
						<td><?php echo $m['id_faena']; ?></td>
						<td><?php echo $m['nombre_mantencion']; ?></td>
						<td><?php echo $m['hora_mantencion_inicial']; ?></td>
						<td><?php echo $m['fecha_inicio']; ?></td>
						<td><?php echo $m['hora_inicio']; ?></td>
						<td><?php echo $m['fecha_termino']; ?></td>
						<td><?php echo $m['hora_termino']; ?></td>
						<td>
                            <a href="<?php echo site_url('mantencion_faena/edit/'.$m['id_mantencion']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('config_turno_mantencion/addconfigturno/'.$m['id_mantencion']); ?>" class="btn btn-warning btn-xs"><span class="fa fa-pencil"></span> Add Turno</a>
                            <a onclick="javascript:deleteConfirm('<?php echo base_url().'mantencion_faena/remove/'.$m['id_mantencion']; ?>');" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
                            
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
