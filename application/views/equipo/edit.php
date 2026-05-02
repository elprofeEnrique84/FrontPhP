<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Equipo  </h3>
            </div>
			<?php echo form_open('equipo/edit/'.$equipo['id_equipo']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="mca_habilitada" class="control-label"><span class="text-danger">*</span>Mca Habilitada</label>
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
									$selected = ($value == $equipo['mca_habilitada']) ? ' selected="selected"' : "";

									echo '<option value="'.$value.'" '.$selected.'>'.$display_text.'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('mca_habilitada');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nombre_equipo" class="control-label"><span class="text-danger">*</span>Nombre Equipo</label>
						<div class="form-group">
							<input type="text" name="nombre_equipo" value="<?php echo ($this->input->post('nombre_equipo') ? $this->input->post('nombre_equipo') : $equipo['nombre_equipo']); ?>" class="form-control" id="nombre_equipo" />
							<span class="text-danger"><?php echo form_error('nombre_equipo');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="descripcion" class="control-label">Descripcion</label>
						<div class="form-group">
							<textarea name="descripcion" class="form-control" id="descripcion"><?php echo ($this->input->post('descripcion') ? $this->input->post('descripcion') : $equipo['descripcion']); ?></textarea>
							<span class="text-danger"><?php echo form_error('descripcion');?></span>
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