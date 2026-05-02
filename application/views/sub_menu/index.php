<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado de Sub Menu </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('sub_menu/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Id Sub Menu</th>
						<th>Referencia Sub Menu</th>
						<th>Nombre Sub Menu</th>
						<th>Tabla System</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($sub_menu as $s){ ?>
                    <tr>
						<td><?php echo $s['id_sub_menu']; ?></td>
						<td><?php echo $s['referencia_sub_menu']; ?></td>
						<td><?php echo $s['nombre_sub_menu']; ?></td>
						<td><?php echo $s['tabla_system']; ?></td>
						<td>
                            <a href="<?php echo site_url('sub_menu/edit/'.$s['id_sub_menu']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('sub_menu/remove/'.$s['id_sub_menu']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
