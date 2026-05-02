<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Sub Menu </h3>
            </div>
			<?php echo form_open('sub_menu/edit/'.$sub_menu['id_sub_menu']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="referencia_sub_menu" class="control-label"><span class="text-danger">*</span>Referencia Sub Menu</label>
						<div class="form-group">
							<input type="text" name="referencia_sub_menu" value="<?php echo ($this->input->post('referencia_sub_menu') ? $this->input->post('referencia_sub_menu') : $sub_menu['referencia_sub_menu']); ?>" class="form-control" id="referencia_sub_menu" />
							<span class="text-danger"><?php echo form_error('referencia_sub_menu');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nombre_sub_menu" class="control-label"><span class="text-danger">*</span>Nombre Sub Menu</label>
						<div class="form-group">
							<input type="text" name="nombre_sub_menu" value="<?php echo ($this->input->post('nombre_sub_menu') ? $this->input->post('nombre_sub_menu') : $sub_menu['nombre_sub_menu']); ?>" class="form-control" id="nombre_sub_menu" />
							<span class="text-danger"><?php echo form_error('nombre_sub_menu');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="tabla_system" class="control-label"><span class="text-danger">*</span>Tabla System</label>
						<div class="form-group">
							<input type="text" name="tabla_system" value="<?php echo ($this->input->post('tabla_system') ? $this->input->post('tabla_system') : $sub_menu['tabla_system']); ?>" class="form-control" id="tabla_system" />
							<span class="text-danger"><?php echo form_error('tabla_system');?></span>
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