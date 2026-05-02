<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="14" alt=""> <h3 class="box-title">Listado de Clientes </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('empresacliente/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Identificador Cliente</th>
						<th style="color:white">Nombre Cliente</th>
						<th> </th>
                    </tr>
                    <?php foreach($empresacliente as $e){ ?>
                    <tr>
						<td><?php echo $e['id_cliente']; ?></td>
						<td><?php echo $e['nombre_cliente']; ?></td>
						<td>
                            <a href="<?php echo site_url('empresacliente/edit/'.$e['id_cliente']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('empresacliente/remove/'.$e['id_cliente']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
