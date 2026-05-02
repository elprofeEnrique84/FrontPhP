<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado de Perfil </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('perfil/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Identificador Perfil</th>
						
						<th>Nombre Perfil</th>
						<th>Descripcion</th>
						<th>Habilitado</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($perfil as $p){ ?>
                    <tr>
						<td><?php echo $p['id_perfil']; ?></td>
						
						<td><?php echo $p['nombre_perfil']; ?></td>
						
						<td><?php echo $p['descripcion']; ?></td>
						<td><?php echo $p['mca_habilitada']; ?></td>
						<td>
                            <a href="<?php echo site_url('perfil/edit/'.$p['id_perfil']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('perfil/remove/'.$p['id_perfil']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
