<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado de Menu  </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('menu/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Id Menu</th>
						<th>Id Perfil</th>
						<th>Referencia</th>
						<th>Nombre Menu</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($menu as $m){ ?>
                    <tr>
						<td><?php echo $m['id_menu']; ?></td>
						<td><?php echo $m['id_perfil']; ?></td>
						<td><?php echo $m['referencia']; ?></td>
						<td><?php echo $m['nombre_menu']; ?></td>
						<td>
                            <a href="<?php echo site_url('menu/edit/'.$m['id_menu']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('menu/remove/'.$m['id_menu']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
