<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Responsable </h3>
            </div>
			<?php echo form_open('responsable/edit/'.$responsable['id_responsable']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_responsable" class="control-label"><span class="text-danger">*</span>Nombre Responsable</label>
						<div class="form-group">
							<input type="text" name="nombre_responsable" value="<?php echo ($this->input->post('nombre_responsable') ? $this->input->post('nombre_responsable') : $responsable['nombre_responsable']); ?>" class="form-control" id="nombre_responsable" />
							<span class="text-danger"><?php echo form_error('nombre_responsable');?></span>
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