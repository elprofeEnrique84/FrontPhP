<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Backend Admin - WVG</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <!-- Bootstrap 3.3.6 -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/bootstrap.min.css');?>">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/font-awesome.min.css');?>">
        <!-- Ionicons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
        <!-- Datetimepicker -->
        <!-- <link rel="stylesheet" href="<?php //echo site_url('resources/css/bootstrap-datetimepicker.min.css');?>"> -->
        <!-- Theme style -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/AdminLTE.min.css');?>">
        <!-- AdminLTE Skins. Choose a skin from the css/skins
             folder instead of downloading all of them to reduce the load. -->
        <link rel="stylesheet" href="<?php echo site_url('resources/css/_all-skins.min.css');?>">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.css" rel="stylesheet">

    </head>
    
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <header class="main-header">
                <!-- Logo -->
                <a href="" class="logo">
                    <!-- mini logo for sidebar mini 50x50 pixels -->
                    <span class="logo-mini">WVG MP</span>
                    <!-- logo for regular state and mobile devices -->
                    <span class="logo-lg">WVG MP</span>
                </a>
                <!-- Header Navbar: style can be found in header.less -->
                <nav class="navbar navbar-static-top">
                    <!-- Sidebar toggle button-->
                    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </a>

                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                        <!-- User Account: style can be found in dropdown.less -->
                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <!-- <img src="<?php //echo site_url('resources/img/user2-160x160.jpg');?>" class="user-image" alt="User Image"> -->
                                    <span class="hidden-xs">usuario conectado: <?php  echo $this->session->userdata('nombre_usuario'); ?>  </span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- User image -->
                                    <li class="user-header">
                                        <!-- <img src="<?php //echo site_url('resources/img/user2-160x160.jpg');?>" class="img-circle" alt="User Image"> -->
                                        <i class="fa fa-user" style="font-size:60px;color:white;"></i>
                                        <p>
                                            <?php  echo $this->session->userdata('nombre_usuario'); ?> <br>
                                            <?php  echo $this->session->userdata('nombre_perfil'); ?> <br>
                                            <?php  //echo $this->session->userdata('id_cliente'); ?> <br>
                                            <?php  echo $this->session->userdata('email_usuario'); ?>
                                            <small>Todos los derechos reservados a WVG-DXAS</small>
                                        </p> 
                                        <!-- <p>
                                            UserAdmin - Web Developer
                                            <small>Member 01-09-2021</small>
                                        </p> -->
                                    </li>
                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <!-- <div class="pull-left">
                                            <a href="#" class="btn btn-default btn-flat">Profile</a>
                                        </div>
                                        <div class="pull-right">
                                            <a href="#" class="btn btn-default btn-flat">Sign out</a>
                                        </div> -->
                                        <div class="pull-right">
                                            <a href="<?php echo site_url('Auth/logout');?>" class="btn btn-default btn-flat">Cerrar Sesión</a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Left side column. contains the logo and sidebar -->
            <aside class="main-sidebar">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- Sidebar user panel -->
                    <div class="user-panel">
                         <div class="pull-left image">
                            <br><br>
                            <!-- <img src="<?php //echo site_url('resources/img/user2-160x160.jpg');?>" class="img-circle" alt="User Image"> -->
                        </div>  
                        <div class="pull-left info">
                            <p><?php echo $this->session->userdata('nombre_usuario'); ?></p>
                            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                        </div>
                    </div>
                    <!-- sidebar menu: : style can be found in sidebar.less -->


                    <?php if ($this->session->userdata('id_perfil')==1) { ?> 
                        <!--<p>SOY ADMIN</p> -->
                        
                        <ul class="sidebar-menu">
                        <li class="header">MENU NAVEGACIÓN</li>
                        <li>
                            <a href="<?php echo site_url();?>">
                                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                            </a>
                        </li>
                        
                     <li class="header">OPERACIONES</li> 
						
						<li>
                            <a href="#">
                                <i class="fa fa-clipboard"></i> <span>Mantención Faena</span>
                            </a>
                            <ul class="treeview-menu">
                                
								  <li class="active">
                                    <a href="<?php echo site_url('mantencion_faena/addproyecto');?>"><i class="fa fa-plus"></i> Agregar Proyecto Faena</a>
                                </li>
								
								<li>
                                    <a href="<?php echo site_url('mantencion_faena/index');?>"><i class="fa fa-list-ul"></i> Listado de Proyecto Faena</a>
                                </li>
                                
                                <li>
                                    <a href="<?php echo site_url('config_turno_mantencion/index');?>"><i class="fa fa-list-ul"></i> Listado de Turno por Faena</a>
                                </li>
                                
                                <!-- <li>
                                    <a href="<?php //echo site_url('bitacora_mantencion/index');?>"><i class="fa fa-list-ul"></i> Listado de Registro de Avance</a>
                                </li> -->
                              
							</ul>
                        </li>
                        
                        <!--
                        	<li>
                            <a href="#">
                                <i class="fa fa-briefcase"></i> <span>Bitacora Mantención</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php //echo site_url('bitacora_mantencion/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php //echo site_url('bitacora_mantencion/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li> -->
                        
                        <li class="header">MANTENEDORES</li>
                        
                        <li>
                            <a href="#">
                                <i class="fa fa-bank"></i> <span>Empresa Cliente</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('empresacliente/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('empresacliente/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
                        
                                                	<li>
                            <a href="#">
                                <i class="fa fa-user"></i> <span>Usuario</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('usuario/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('usuario/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
                        
                        	<li>
                            <a href="#">
                                <i class="fa fa-globe"></i> <span>Faena</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('faena/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('faena/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
                        
                        	<li>
                            <a href="#">
                                <i class="fa fa-desktop"></i> <span>Equipo</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('equipo/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('equipo/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
                        
                        	<li>
                            <a href="#">
                                <i class="fa fa-first-order"></i> <span>Componente Pieza Equipo</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('componentepiezaequipo/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('componentepiezaequipo/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
                        
						<li>
                            <a href="#">
                                <i class="fa fa-book"></i> <span>Actividad</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('actividad/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('actividad/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>

                        <li>
                            <a href="#">
                                <i class="fa fa-book"></i> <span>Categoria</span>
                            </a>
                            <ul class="treeview-menu">
                                <li class="active">
                                    <a href="<?php echo site_url('categoria/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url('categoria/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
                            </ul>
                        </li> 
                        
						
						<li>
                            <a href="#">
                                <i class="fa fa-dashboard"></i> <span>Tipo de Planta</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('planta/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('planta/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
						<li>
                            <a href="#">
                                <i class="fa fa-american-sign-language-interpreting"></i> <span>Responsable</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php echo site_url('responsable/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php echo site_url('responsable/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li>
					<!--	
						<li>
                            <a href="#">
                                <i class="fa fa-angellist"></i> <span>Turno</span>
                            </a>
                            <ul class="treeview-menu">
								<li class="active">
                                    <a href="<?php //echo site_url('turno/add');?>"><i class="fa fa-plus"></i> Agregar</a>
                                </li>
								<li>
                                    <a href="<?php //echo site_url('turno/index');?>"><i class="fa fa-list-ul"></i> Listado</a>
                                </li>
							</ul>
                        </li></p>-->
					
                    </ul>
                        
                        
                    <?php } else { ?>  
                    
                        <!--<p>SOY OTRO</p>-->
                        
                        <ul class="sidebar-menu">
                        <li class="header">MENU NAVEGACIÓN</li>
                        <li>
                            <a href="<?php echo site_url();?>">
                                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                            </a>
                        </li>
                        
               
                    </ul>
                        
                    <?php } ?>  


                    
                </section>
                <!-- /.sidebar -->
            </aside>

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                <!-- Main content -->
                <section class="content">
                    <?php                    
                    if(isset($_view) && $_view)
                        $this->load->view($_view);
                    ?>                    
                </section>
                <!-- /.content -->
            </div>
            <!-- /.content-wrapper -->
            <footer class="main-footer">
                <strong>Powered By <a href="http://www.consultoragrupodxas.com//">DXAS</a> </strong>
            </footer>

            <!-- Control Sidebar -->
            <aside class="control-sidebar control-sidebar-dark">
                <!-- Create the tabs -->
                <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
                    
                </ul>
                <!-- Tab panes -->
                <div class="tab-content">
                    <!-- Home tab content -->
                    <div class="tab-pane" id="control-sidebar-home-tab">

                    </div>
                    <!-- /.tab-pane -->
                    <!-- Stats tab content -->
                    <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
                    <!-- /.tab-pane -->
                    
                </div>
            </aside>
            <!-- /.control-sidebar -->
            <!-- Add the sidebar's background. This div must be placed
            immediately after the control sidebar -->
            <div class="control-sidebar-bg"></div>
        </div>
        <!-- ./wrapper -->

        <!-- jQuery 2.2.3 -->
        <script src="<?php echo site_url('resources/js/jquery-2.2.3.min.js');?>"></script>
        <!-- Bootstrap 3.3.6 -->
        <script src="<?php echo site_url('resources/js/bootstrap.min.js');?>"></script>
        <!-- FastClick -->
        <script src="<?php echo site_url('resources/js/fastclick.js');?>"></script>
        <!-- AdminLTE App -->
        <script src="<?php echo site_url('resources/js/app.min.js');?>"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="<?php echo site_url('resources/js/demo.js');?>"></script>
        <!-- DatePicker -->
        <script src="<?php echo site_url('resources/js/moment.js');?>"></script>
        <!-- <script src="<?php //echo site_url('resources/js/bootstrap-datetimepicker.min.js');?>"></script> -->
        <script src="<?php echo site_url('resources/js/global.js');?>"></script>
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
        
                 <!-- jQuery 2.2.3 -->
        <!--<script src="<?php echo site_url('resources/js/jquery-2.2.3.min.js');?>"></script>-->
        
        <script src="<?php echo site_url('resources/js/jqplot.canvasAxisLabelRenderer.js');?>"></script>
        <script src="<?php echo site_url('resources/js/jqplot.canvasTextRenderer.js');?>"></script>
        <script src="<?php echo site_url('resources/js/jquery.jqplot.min.js');?>"></script>
        <link rel="stylesheet" href="<?php echo site_url('resources/css/jquery.jqplot.css');?>">

 
<script type="text/javascript"> 
function deleteConfirm(url)
 {
    if(confirm('Quieres eliminar este registro ?'))
    {
        window.location.href=url;
    }
 }
</script>
      <script type="text/javascript">
         $(function () {
            $('#fecha_inicio').datetimepicker( {
                format: 'DD-MM-YYYY HH:mm'
            });
            $('#fecha_trabajo').datetimepicker({ 
                format: 'DD-MM-YYYY HH:mm'
            });
            $('#hora_fin').datetimepicker({
                 format: 'HH:mm'
            });
            
            $('#hora_trabajo').datetimepicker({
                 format: 'HH:mm'
            });
            
            
            /*$('#fecha_termino').datetimepicker( {
                format: 'DD-MM-YYYY hh:mm',
                useCurrent: false
            });
            $("#fecha_inicio").on("dp.change", function (e) {
                $('#fecha_termino').data("DateTimePicker").minDate(e.date);
            });
            $("#fecha_termino").on("dp.change", function (e) {
                $('#fecha_inicio').data("DateTimePicker").maxDate(e.date);
            });*/

            $('#id_actividad').change(function(){
                var valorCambiado =$(this).val();
                if((valorCambiado == '107')||(valorCambiado == '110')){
                    $('#myDIV').css('display','block'); 
                }
                else  
                {
                    $('#myDIV').css('display','none');
                }
            });

         });

      </script>



    </body>
</html>
