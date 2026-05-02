<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Estado  </h3>
            </div>
			<?php echo form_open('estado/edit/'.$estado['id_estado']); ?>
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
									$selected = ($value == $estado['mca_habilitada']) ? ' selected="selected"' : "";

									echo '<option value="'.$value.'" '.$selected.'>'.$display_text.'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('mca_habilitada');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nombre_estado" class="control-label"><span class="text-danger">*</span>Nombre Estado</label>
						<div class="form-group">
							<input type="text" name="nombre_estado" value="<?php echo ($this->input->post('nombre_estado') ? $this->input->post('nombre_estado') : $estado['nombre_estado']); ?>" class="form-control" id="nombre_estado" />
							<span class="text-danger"><?php echo form_error('nombre_estado');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="descripcion_estado" class="control-label"><span class="text-danger">*</span>Descripcion Estado</label>
						<div class="form-group">
							<input type="text" name="descripcion_estado" value="<?php echo ($this->input->post('descripcion_estado') ? $this->input->post('descripcion_estado') : $estado['descripcion_estado']); ?>" class="form-control" id="descripcion_estado" />
							<span class="text-danger"><?php echo form_error('descripcion_estado');?></span>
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