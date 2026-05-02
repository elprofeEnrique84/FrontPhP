<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Equipo  </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('equipo/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Identificador Equipo</th>
					
						<th style="color:white">Nombre Equipo</th>
						<th style="color:white">Descripción</th>
						<th style="color:white">Habilitado</th>
						<th> </th>
                    </tr>
                    <?php foreach($equipo as $e){ ?>
                    <tr>
						<td><?php echo $e['id_equipo']; ?></td>
						
						<td><?php echo $e['nombre_equipo']; ?></td>
						<td><?php echo $e['descripcion']; ?></td>
						<td><?php echo $e['mca_habilitada']; ?></td>
						<td>
                            <a href="<?php echo site_url('equipo/edit/'.$e['id_equipo']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('equipo/remove/'.$e['id_equipo']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
