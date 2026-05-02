<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Cliente</h3>
            </div>
			<?php echo form_open('empresacliente/edit/'.$empresacliente['id_cliente']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_empresacliente" class="control-label"><span class="text-danger">*</span>Nombre Cliente</label>
						<div class="form-group">
							<input type="text" name="nombre_cliente" value="<?php echo ($this->input->post('nombre_cliente') ? $this->input->post('nombre_cliente') : $empresacliente['nombre_cliente']); ?>" class="form-control" id="nombre_cliente" />
							<span class="text-danger"><?php echo form_error('nombre_cliente');?></span>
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