<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Faena  </h3>
            </div>
			<?php echo form_open('faena/edit/'.$faena['id_faena']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_faena" class="control-label"><span class="text-danger">*</span>Nombre Faena</label>
						<div class="form-group">
							<input type="text" name="nombre_faena" value="<?php echo ($this->input->post('nombre_faena') ? $this->input->post('nombre_faena') : $faena['nombre_faena']); ?>" class="form-control" id="nombre_faena" />
							<span class="text-danger"><?php echo form_error('nombre_faena');?></span>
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