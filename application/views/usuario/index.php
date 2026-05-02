<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15"> <h3 class="box-title">Listado de Usuario </h3>
            	<div class="box-tools">
                    <a href="<?php echo site_url('usuario/add'); ?>" class="btn btn-success btn-sm">Agregar</a> 
                </div>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Identificador Usuario</th>
						
						<!-- <th>Password</th> -->
						<th style="color:white">Nombre Usuario</th>
						<th style="color:white">Fecha Ingreso</th>
						<th style="color:white">Email Usuario</th>
						<th style="color:white">Perfil</th>
						<th style="color:white">Area</th>
						<th style="color:white">Cliente</th>
						<th style="color:white">Habilitado</th>
						<th></th>
                    </tr>
                    <?php foreach($usuario as $u){ ?>
                    <tr>
						<td><?php echo $u['id_usuario']; ?></td>
					
						<!-- <td><?php //echo $u['password']; ?></td> -->
						<td><?php echo $u['nombre_usuario']; ?></td>
						<td><?php echo $u['fecha_ingreso']; ?></td>
						<td><?php echo $u['email_usuario']; ?></td>
						<td><?php echo $u['nombre_perfil']; ?></td>
						<td><?php echo $u['area']; ?></td>
						<td><?php echo $u['nombre_cliente']; ?></td>
						<td><?php echo $u['mca_habilitada']; ?></td>
						<td>
                            <a href="<?php echo site_url('usuario/edit/'.$u['id_usuario']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                            <a href="<?php echo site_url('usuario/remove/'.$u['id_usuario']); ?>" class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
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
