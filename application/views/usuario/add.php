<html>
<body>
    
<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Agregar Usuario </h3>
            </div>
            <?php echo form_open('usuario/add'); ?>
          	<div class="box-body">
          		<div class="row clearfix">
          		    
          		    
          		    	<div class="col-md-6">
						<label for="nombre_usuario" class="control-label"><span class="text-danger">*</span>Nombre Usuario</label>
						<div class="form-group">
							<input type="text" name="nombre_usuario" value="<?php echo $this->input->post('nombre_usuario'); ?>" class="form-control" id="nombre_usuario" />
							<span class="text-danger"><?php echo form_error('nombre_usuario');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="email_usuario" class="control-label"><span class="text-danger">*</span>Email Usuario</label>
						<div class="form-group">
							<input type="text" name="email_usuario" value="<?php echo $this->input->post('email_usuario'); ?>" class="form-control" id="email_usuario" />
							<span class="text-danger"><?php echo form_error('email_usuario');?></span>
						</div>
					</div>
          		    
          		    
					<div class="col-md-6">
						<label for="id_perfil" class="control-label"><span class="text-danger">*</span>Asigne Perfil</label>
						<div class="form-group">
							<select name="id_perfil" class="form-control">
								<option value="">select perfil</option>
								<?php 
								foreach($all_perfil as $perfil)
								{
									$selected = ($perfil['id_perfil'] == $this->input->post('id_perfil')) ? ' selected="selected"' : "";

									echo '<option value="'.$perfil['id_perfil'].'" '.$selected.'>'.$perfil['nombre_perfil'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_perfil');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="mca_habilitada" class="control-label"><span class="text-danger">*</span>Habilitado</label>
						<div class="form-group">
							<select name="mca_habilitada" class="form-control">
								<option value="">select</option>
								<?php 
								$mca_habilitada_values = array(
									'S'=>'Habilitado',
									'N'=>'InHabilitado',
								);

								foreach($mca_habilitada_values as $value => $display_text)
								{
									$selected = ($value == $this->input->post('mca_habilitada')) ? ' selected="selected"' : "";

									echo '<option value="'.$value.'" '.$selected.'>'.$display_text.'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('mca_habilitada');?></span>
						</div>
					</div>
					
				
					<!-- <div class="col-md-6">
						<label for="fecha_ingreso" class="control-label"><span class="text-danger">*</span>Fecha Ingreso</label>
						<div class="form-group">
							<input type="text" name="fecha_ingreso" value="<?php //echo $this->input->post('fecha_ingreso'); ?>" class="has-datepicker form-control" id="fecha_ingreso" />
							<span class="text-danger"><?php //echo form_error('fecha_ingreso');?></span>
						</div>
					</div>
					-->
					
						<div class="col-md-6">
						<label for="area" class="control-label"><span class="text-danger">*</span>Area</label>
						<div class="form-group">
							<input type="text" name="area" value="<?php echo $this->input->post('area'); ?>" class="form-control" id="area" />
							<span class="text-danger"><?php echo form_error('area');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="id_cliente" class="control-label"><span class="text-danger">*</span>Empresa Cliente</label>
						<div class="form-group">
							<select name="id_cliente" class="form-control">
								<option value="">Selecciona cliente</option>
								<?php 
								foreach($all_cliente as $cliente)
								{
									$selected = ($cliente['id_cliente'] == $usuario['id_cliente']) ? ' selected="selected"' : "";

									echo '<option value="'.$cliente['id_cliente'].'" '.$selected.'>'.$cliente['nombre_cliente'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_cliente');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="password" class="control-label"><span class="text-danger">*</span>Password</label>
						<div class="form-group">
							<input type="password" name="password" value="<?php echo $this->input->post('password'); ?>" class="form-control" id="password" />
							<span class="text-danger"><?php echo form_error('password');?></span>
						</div>
					</div>
					
					
					
				</div>
			</div>
          	<div class="box-footer">
            	<button type="submit" class="btn btn-success">
            		<i class="fa fa-check"></i> Guardar
            	</button>
          	</div>
            <?php echo form_close(); ?>
      	</div>
    </div>
</div>
 

<script type="text/javascript">
        
    $(document).ready(function () {                    
    $('#fecha_ingreso').datepicker({
        format: "yyyy/mm/dd",
        clearBtn: true,
        language: "es",
        autoclose: true,
        keyboardNavigation: false,
        todayHighlight: true
    });              
});

</script> 
 
 
 </body>
</html>
