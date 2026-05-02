<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado de Estado </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('estado/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Id Estado</th>
						<th>Mca Habilitada</th>
						<th>Nombre Estado</th>
						<th>Descripcion Estado</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($estado as $e){ ?>
                    <tr>
						<td><?php echo $e['id_estado']; ?></td>
						<td><?php echo $e['mca_habilitada']; ?></td>
						<td><?php echo $e['nombre_estado']; ?></td>
						<td><?php echo $e['descripcion_estado']; ?></td>
						<td>
                            <a href="<?php echo site_url('estado/edit/'.$e['id_estado']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('estado/remove/'.$e['id_estado']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
