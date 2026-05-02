<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Actividad</h3>
            </div>
			<?php echo form_open('actividad/edit/'.$actividad['id_actividad']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_actividad" class="control-label"><span class="text-danger">*</span>Nombre Actividad</label>
						<div class="form-group">
							<input type="text" name="nombre_actividad" value="<?php echo ($this->input->post('nombre_actividad') ? $this->input->post('nombre_actividad') : $actividad['nombre_actividad']); ?>" class="form-control" id="nombre_actividad" />
							<span class="text-danger"><?php echo form_error('nombre_actividad');?></span>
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