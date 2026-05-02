<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Planta</h3>
            </div>
			<?php echo form_open('planta/edit/'.$planta['id_tipo_planta']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="tipo_planta" class="control-label"><span class="text-danger">*</span>Tipo Planta</label>
						<div class="form-group">
							<input type="text" name="tipo_planta" value="<?php echo ($this->input->post('tipo_planta') ? $this->input->post('tipo_planta') : $planta['tipo_planta']); ?>" class="form-control" id="tipo_planta" />
							<span class="text-danger"><?php echo form_error('tipo_planta');?></span>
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