<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Turno </h3>
            </div>
			<?php echo form_open('turno/edit/'.$turno['id_turno']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_turno" class="control-label"><span class="text-danger">*</span>Nombre Turno</label>
						<div class="form-group">
							<input type="text" name="nombre_turno" value="<?php echo ($this->input->post('nombre_turno') ? $this->input->post('nombre_turno') : $turno['nombre_turno']); ?>" class="form-control" id="nombre_turno" />
							<span class="text-danger"><?php echo form_error('nombre_turno');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_equipo" class="control-label"><span class="text-danger">*</span>Cantidad Equipo</label>
						<div class="form-group">
							<input type="text" name="cantidad_equipo" value="<?php echo ($this->input->post('cantidad_equipo') ? $this->input->post('cantidad_equipo') : $turno['cantidad_equipo']); ?>" class="form-control" id="cantidad_equipo" />
							<span class="text-danger"><?php echo form_error('cantidad_equipo');?></span>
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