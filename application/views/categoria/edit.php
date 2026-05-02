<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Categoria</h3>
            </div>
			<?php echo form_open('categoria/edit/'.$categoria['id_categoria']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="nombre_categoria" class="control-label"><span class="text-danger">*</span>Nombre Categoria</label>
						<div class="form-group">
							<input type="text" name="nombre_categoria" value="<?php echo ($this->input->post('nombre_categoria') ? $this->input->post('nombre_categoria') : $categoria['nombre_categoria']); ?>" class="form-control" id="nombre_categoria" />
							<span class="text-danger"><?php echo form_error('nombre_categoria');?></span>
						</div>
					</div>
				</div>
			</div>
			<div class="box-footer">
            	<button type="submit" class="btn btn-success">
					<i class="fa fa-check"></i> Save
				</button>
	        </div>				
			<?php echo form_close(); ?>
		</div>
    </div>
</div>