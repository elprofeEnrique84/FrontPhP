<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Herramienta  </h3>
            </div>
			<?php echo form_open('herramienta/edit/'.$herramienta['id_herramienta']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_herramienta" class="control-label"><span class="text-danger">*</span>Nombre Herramienta</label>
						<div class="form-group">
							<input type="text" name="nombre_herramienta" value="<?php echo ($this->input->post('nombre_herramienta') ? $this->input->post('nombre_herramienta') : $herramienta['nombre_herramienta']); ?>" class="form-control" id="nombre_herramienta" />
							<span class="text-danger"><?php echo form_error('nombre_herramienta');?></span>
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