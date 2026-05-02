<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Actividad</h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('actividad/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Identificador Actividad</th>
						<th style="color:white">Nombre Actividad</th>
						<th> </th>
                    </tr>
                    <?php foreach($actividad as $a){ ?>
                    <tr>
						<td><?php echo $a['id_actividad']; ?></td>
						<td><?php echo $a['nombre_actividad']; ?></td>
						<td>
                            <a href="<?php echo site_url('actividad/edit/'.$a['id_actividad']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('actividad/remove/'.$a['id_actividad']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
