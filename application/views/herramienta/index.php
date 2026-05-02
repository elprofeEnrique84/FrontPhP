<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">Listado de Herramienta </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('herramienta/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr>
						<th>Id Herramienta</th>
						<th>Nombre Herramienta</th>
						<th>Actions</th>
                    </tr>
                    <?php foreach($herramienta as $h){ ?>
                    <tr>
						<td><?php echo $h['id_herramienta']; ?></td>
						<td><?php echo $h['nombre_herramienta']; ?></td>
						<td>
                            <a href="<?php echo site_url('herramienta/edit/'.$h['id_herramienta']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('herramienta/remove/'.$h['id_herramienta']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
