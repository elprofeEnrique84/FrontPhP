<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Menu Sub Menu  </h3>
            </div>
			<?php echo form_open('menu_sub_menu/edit/'.$menu_sub_menu['id_menu']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="mca_habilitacion" class="control-label"><span class="text-danger">*</span>Mca Habilitacion</label>
						<div class="form-group">
							<select name="mca_habilitacion" class="form-control">
								<option value="">select</option>
								<?php 
								$mca_habilitacion_values = array(
									'S'=>'Habilitado',
									'N'=>'InHabilitado',
								);

								foreach($mca_habilitacion_values as $value => $display_text)
								{
									$selected = ($value == $menu_sub_menu['mca_habilitacion']) ? ' selected="selected"' : "";

									echo '<option value="'.$value.'" '.$selected.'>'.$display_text.'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('mca_habilitacion');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="fecha_creacion" class="control-label"><span class="text-danger">*</span>Fecha Creacion</label>
						<div class="form-group">
							<input type="text" name="fecha_creacion" value="<?php echo ($this->input->post('fecha_creacion') ? $this->input->post('fecha_creacion') : $menu_sub_menu['fecha_creacion']); ?>" class="has-datetimepicker form-control" id="fecha_creacion" />
							<span class="text-danger"><?php echo form_error('fecha_creacion');?></span>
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