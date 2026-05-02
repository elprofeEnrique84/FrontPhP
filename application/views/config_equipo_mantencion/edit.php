<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Config Equipo Mantención  </h3>
            </div>
			<?php echo form_open('config_equipo_mantencion/edit/'.$config_equipo_mantencion['Id_configequipo_mantencion']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_pieza_fictisia" class="control-label"><span class="text-danger">*</span>Nombre Pieza Fictisia</label>
						<div class="form-group">
							<input type="text" name="nombre_pieza_fictisia" value="<?php echo ($this->input->post('nombre_pieza_fictisia') ? $this->input->post('nombre_pieza_fictisia') : $config_equipo_mantencion['nombre_pieza_fictisia']); ?>" class="form-control" id="nombre_pieza_fictisia" />
							<span class="text-danger"><?php echo form_error('nombre_pieza_fictisia');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_piezas_desmontar" class="control-label"><span class="text-danger">*</span>Cantidad Piezas Desmontar</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas_desmontar" value="<?php echo ($this->input->post('cantidad_piezas_desmontar') ? $this->input->post('cantidad_piezas_desmontar') : $config_equipo_mantencion['cantidad_piezas_desmontar']); ?>" class="form-control" id="cantidad_piezas_desmontar" />
							<span class="text-danger"><?php echo form_error('cantidad_piezas_desmontar');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_piezas_montar" class="control-label"><span class="text-danger">*</span>Cantidad Piezas Montar</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas_montar" value="<?php echo ($this->input->post('cantidad_piezas_montar') ? $this->input->post('cantidad_piezas_montar') : $config_equipo_mantencion['cantidad_piezas_montar']); ?>" class="form-control" id="cantidad_piezas_montar" />
							<span class="text-danger"><?php echo form_error('cantidad_piezas_montar');?></span>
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