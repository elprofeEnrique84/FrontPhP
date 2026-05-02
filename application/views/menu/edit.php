<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Menu  </h3>
            </div>
			<?php echo form_open('menu/edit/'.$menu['id_menu']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="id_perfil" class="control-label"><span class="text-danger">*</span>Perfil</label>
						<div class="form-group">
							<select name="id_perfil" class="form-control">
								<option value="">select perfil</option>
								<?php 
								foreach($all_perfil as $perfil)
								{
									$selected = ($perfil['id_perfil'] == $menu['id_perfil']) ? ' selected="selected"' : "";

									echo '<option value="'.$perfil['id_perfil'].'" '.$selected.'>'.$perfil['nombre_perfil'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_perfil');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="referencia" class="control-label"><span class="text-danger">*</span>Referencia</label>
						<div class="form-group">
							<input type="text" name="referencia" value="<?php echo ($this->input->post('referencia') ? $this->input->post('referencia') : $menu['referencia']); ?>" class="form-control" id="referencia" />
							<span class="text-danger"><?php echo form_error('referencia');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nombre_menu" class="control-label"><span class="text-danger">*</span>Nombre Menu</label>
						<div class="form-group">
							<input type="text" name="nombre_menu" value="<?php echo ($this->input->post('nombre_menu') ? $this->input->post('nombre_menu') : $menu['nombre_menu']); ?>" class="form-control" id="nombre_menu" />
							<span class="text-danger"><?php echo form_error('nombre_menu');?></span>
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