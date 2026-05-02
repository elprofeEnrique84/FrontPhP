<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Responsable </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('responsable/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Identificador Responsable</th>
						<th style="color:white">Nombre Responsable</th>
						<th> </th>
                    </tr>
                    <?php foreach($responsable as $r){ ?>
                    <tr>
						<td><?php echo $r['id_responsable']; ?></td>
						<td><?php echo $r['nombre_responsable']; ?></td>
						<td>
                            <a href="<?php echo site_url('responsable/edit/'.$r['id_responsable']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('responsable/remove/'.$r['id_responsable']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
