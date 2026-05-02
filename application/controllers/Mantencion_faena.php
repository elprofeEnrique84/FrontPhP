<?php

class Mantencion_faena extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Mantencion_faena_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of mantencion_faena
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('mantencion_faena/index?');
        $config['total_rows'] = $this->Mantencion_faena_model->get_all_mantencion_faena_count();
        $this->pagination->initialize($config);

        $data['mantencion_faena'] = $this->Mantencion_faena_model->get_all_mantencion_faena($params);
        
        $data['_view'] = 'mantencion_faena/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new mantencion_faena
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('id_equipo','Id Equipo','required|integer');
		$this->form_validation->set_rules('id_usuario','Id Usuario','required|integer');
		$this->form_validation->set_rules('id_tipo_planta','Id Planta','required|integer');
		$this->form_validation->set_rules('id_faena','Id Faena','required|integer');
		$this->form_validation->set_rules('nombre_mantencion','Nombre Mantencion','required|max_length[80]');
		$this->form_validation->set_rules('hora_mantencion_inicial','Hora Mantencion Inicial','required|numeric');
		$this->form_validation->set_rules('fecha_inicio','Fecha Inicio','required');
		$this->form_validation->set_rules('hora_inicio','Hora Inicio','required');
		$this->form_validation->set_rules('fecha_termino','Fecha Termino','required');
		$this->form_validation->set_rules('hora_termino','Hora Termino','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'id_equipo' => $this->input->post('id_equipo'),
				'id_usuario' => $this->input->post('id_usuario'),
				'id_tipo_planta' => $this->input->post('id_tipo_planta'),
				'id_faena' => $this->input->post('id_faena'),
				'nombre_mantencion' => $this->input->post('nombre_mantencion'),
				'hora_mantencion_inicial' => $this->input->post('hora_mantencion_inicial'),
				'fecha_inicio' => $this->input->post('fecha_inicio'),
				'hora_inicio' => $this->input->post('hora_inicio'),
				'fecha_termino' => $this->input->post('fecha_termino'),
				'hora_termino' => $this->input->post('hora_termino'),

            );
            
            $mantencion_faena_id = $this->Mantencion_faena_model->add_mantencion_faena($params);
            redirect('mantencion_faena/index');
        }
        else
        {
			$this->load->model('Equipo_model');
			$data['all_equipo'] = $this->Equipo_model->get_all_equipo();

			$this->load->model('Usuario_model');
			$data['all_usuario'] = $this->Usuario_model->get_all_usuario();

			$this->load->model('Estado_model');
			$data['all_estado'] = $this->Estado_model->get_all_estado();

			$this->load->model('Planta_model');
			$data['all_planta'] = $this->Planta_model->get_all_planta();

			$this->load->model('Faena_model');
			$data['all_faena'] = $this->Faena_model->get_all_faena();
            
            $data['_view'] = 'mantencion_faena/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a mantencion_faena
     */
    function edit($id_mantencion)
    {   
        // check if the mantencion_faena exists before trying to edit it
        $data['mantencion_faena'] = $this->Mantencion_faena_model->get_mantencion_faena($id_mantencion);
        
        if(isset($data['mantencion_faena']['id_mantencion']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('id_equipo','Id Equipo','required|integer');
			$this->form_validation->set_rules('id_usuario','Id Usuario','required|integer');
			$this->form_validation->set_rules('id_estado','Id Estado','required|integer');
			$this->form_validation->set_rules('id_tipo_planta','Id Planta','required|integer');
			$this->form_validation->set_rules('id_faena','Id Faena','required|integer');
			$this->form_validation->set_rules('nombre_mantencion','Nombre Mantencion','required|max_length[80]');
			$this->form_validation->set_rules('hora_mantencion_inicial','Hora Mantencion Inicial','required|numeric');
			$this->form_validation->set_rules('fecha_inicio','Fecha Inicio','required');
			$this->form_validation->set_rules('hora_inicio','Hora Inicio','required');
			$this->form_validation->set_rules('fecha_termino','Fecha Termino','required');
			$this->form_validation->set_rules('hora_termino','Hora Termino','required');
			$this->form_validation->set_rules('fecha_termino_proyeccion','Fecha Termino','required');
			$this->form_validation->set_rules('hora_termino_proyeccion','Hora Termino','required');
		
			if($this->form_validation->run())     
            {    
				$fecha_ini = explode("/", $this->input->post('fecha_inicio'));
				$fecha_termino = explode("/", $this->input->post('fecha_termino'));
				$fecha_termino_proyeccion = explode("/", $this->input->post('fecha_termino_proyeccion'));
				
				
				//echo "Fecha:". $this->input->post('fecha_inicio');
				//echo $fecha_ini[2].'-'.$fecha_ini[1].'-'.$fecha_ini[0];

                $params = array(
					'id_equipo' => $this->input->post('id_equipo'),
					'id_usuario' => $this->input->post('id_usuario'),
					'id_estado' => $this->input->post('id_estado'),
					'id_tipo_planta' => $this->input->post('id_tipo_planta'),
					'id_faena' => $this->input->post('id_faena'),
					'nombre_mantencion' => $this->input->post('nombre_mantencion'),
					'hora_mantencion_inicial' => $this->input->post('hora_mantencion_inicial'),
					'fecha_inicio' => $fecha_ini[2].'-'.$fecha_ini[1].'-'.$fecha_ini[0], //$this->input->post('fecha_inicio'),
					'hora_inicio' => $this->input->post('hora_inicio'),
					'fecha_termino' => $fecha_termino[2].'-'.$fecha_termino[1].'-'.$fecha_termino[0], //$this->input->post('fecha_termino'),
					'hora_termino' => $this->input->post('hora_termino'),
					'fecha_termino_proyeccion' => $fecha_termino_proyeccion[2].'-'.$fecha_termino_proyeccion[1].'-'.$fecha_termino_proyeccion[0],
					'hora_termino_proyeccion' => $this->input->post('hora_termino_proyeccion'),
                );

                $this->Mantencion_faena_model->update_mantencion_faena($id_mantencion,$params);
                redirect('mantencion_faena/index');
            }
            else
            {
				$this->load->model('Equipo_model');
				$data['all_equipo'] = $this->Equipo_model->get_all_equipo();

				$this->load->model('Usuario_model');
				$data['all_usuario'] = $this->Usuario_model->get_all_usuario();

				$this->load->model('Estado_model');
				$data['all_estado'] = $this->Estado_model->get_all_estado();

				$this->load->model('Planta_model');
				$data['all_planta'] = $this->Planta_model->get_all_planta();

				$this->load->model('Faena_model');
				$data['all_faena'] = $this->Faena_model->get_all_faena();

                $data['_view'] = 'mantencion_faena/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The mantencion_faena you are trying to edit does not exist.');
    } 

    /*
     * Deleting mantencion_faena
     */
    function remove($id_mantencion)
    {
        $mantencion_faena = $this->Mantencion_faena_model->get_mantencion_faena($id_mantencion);

        // check if the mantencion_faena exists before trying to delete it
        if(isset($mantencion_faena['id_mantencion']))
        {
            $this->Mantencion_faena_model->delete_mantencion_faena($id_mantencion);
            redirect('mantencion_faena/index');
        }
        else
            show_error('The mantencion_faena you are trying to delete does not exist.');
    }


    /*
     * addproyecto a new mantencion_faena
     */
    function addproyecto()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('id_equipo','Id Equipo','required|integer');
		$this->form_validation->set_rules('id_usuario','Id Usuario','required|integer');
		$this->form_validation->set_rules('id_tipo_planta','Id Planta','required|integer');
		$this->form_validation->set_rules('id_faena','Id Faena','required|integer');
		$this->form_validation->set_rules('nombre_mantencion','Nombre Mantencion','required|max_length[80]');
		$this->form_validation->set_rules('hora_mantencion_inicial','Hora Mantencion Inicial','required|numeric');
		$this->form_validation->set_rules('fecha_inicio','Fecha Inicio','required');
		//$this->form_validation->set_rules('hora_inicio','Hora Inicio','required');
		//$this->form_validation->set_rules('fecha_termino','Fecha Termino','required');
		//$this->form_validation->set_rules('hora_termino','Hora Termino','required');
		$this->form_validation->set_rules('cantidad_turnos','Cantidad de Equipos','required|numeric');
		
		if($this->form_validation->run())     
        {   
        	$fecha_ini = explode(" ", $this->input->post('fecha_inicio')); 

        	$fecha_fin_split = explode("-", $fecha_ini[0]);

        	$hora_mantencion_inicial = $this->input->post('hora_mantencion_inicial');
        	$start = $fecha_fin_split[2].'-'.$fecha_fin_split[1].'-'.$fecha_fin_split[0].' '.$fecha_ini[1];
    		$fecha_fin_hour = date('Y-m-d H:i',strtotime('+'.$hora_mantencion_inicial.' hour',strtotime($start)));

        	$fecha_fin = explode(" ", $fecha_fin_hour); 
 

            $params = array(
				'id_equipo' => $this->input->post('id_equipo'),
				'id_usuario' => $this->input->post('id_usuario'),
				'id_tipo_planta' => $this->input->post('id_tipo_planta'),
				'id_faena' => $this->input->post('id_faena'),
				'nombre_mantencion' => $this->input->post('nombre_mantencion'),
				'hora_mantencion_inicial' => $this->input->post('hora_mantencion_inicial'),
				'fecha_inicio' => $fecha_fin_split[2].'-'.$fecha_fin_split[1].'-'.$fecha_fin_split[0],  //$fecha_ini[0],
				'hora_inicio' => $fecha_ini[1],
				'fecha_termino' => $fecha_fin[0],
				'hora_termino' => $fecha_fin[1],
				'cantidad_turnos' => $this->input->post('cantidad_turnos'), 
				'fecha_termino_proyeccion' => $fecha_fin[0],
				'hora_termino_proyeccion' => $fecha_fin[1],
            );
            
            //$mantencion_faena_id = $this->Mantencion_faena_model->add_mantencion_faena($params);
            //redirect('mantencion_faena/index');

            //$data['all_equipo'] = $this->Mantencion_faena_model->get_all_addmantencion_equipo($this->input->post('id_equipo')); 

            //$data['paramsAddProyecto'] = $params;
            $this->session->unset_userdata('paramsAddProyecto');
            $this->session->unset_userdata('paramsEquipoProyecto');
            $this->session->set_userdata('paramsAddProyecto', $params);
            //$this->session->set_userdata('paramsAddProyecto', $params); 
            //$this->session->set_userdata($params);

            redirect('mantencion_faena/equipoproyecto');

            //$data['_view'] = 'mantencion_faena/equipoproyecto'; 
            //$this->load->view('layouts/main',$data);
        }
        else
        {
			$this->load->model('Equipo_model');
			$data['all_equipo'] = $this->Equipo_model->get_all_equipo();

			$this->load->model('Usuario_model');
			$data['all_usuario'] = $this->Usuario_model->get_all_usuario();

			$this->load->model('Estado_model');
			$data['all_estado'] = $this->Estado_model->get_all_estado();

			$this->load->model('Planta_model');
			$data['all_planta'] = $this->Planta_model->get_all_planta();

			$this->load->model('Faena_model');
			$data['all_faena'] = $this->Faena_model->get_all_faena();

			$data['_view'] = 'mantencion_faena/addproyecto';
			$this->load->view('layouts/main',$data);
        }
    }

    /*
     * equipoproyecto a new mantencion_faena
     */
    function equipoproyecto()
    {
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id_equipo','Id Equipo','required|integer');

        if($this->form_validation->run())     
        {   
        	$equipo = array();  

            foreach($this->input->post() as $key => $val)
			{ 
				//echo $key . ' :' .$val.'<br>'; 
				$item = explode("_", $key);

				/*if($item[0]=="checkm" && $key==true) {

					$id_equipo = $this->input->post('id_equipo'),
					$id_componente_pieza_equipo = $item[1], 
					$nombre_pieza_fictisia = $this->input->post('componente_'.$item[1]),
					$cantidad_piezas_desmontar = $this->input->post('desmontada_'.$item[1]), 
					$cantidad_piezas_montar = $this->input->post('montada_'.$item[1]),  

					array_push($equipo, array(  
			    		'id_equipo' => $id_equipo,
						'id_componente_pieza_equipo' => $id_componente_pieza_equipo, 
						'nombre_pieza_fictisia' => $nombre_pieza_fictisia,
						'cantidad_piezas_desmontar' => $cantidad_piezas_desmontar, 
						'cantidad_piezas_montar' => $cantidad_piezas_montar,  
			    	) ); 
				}*/

				if($item[0]=="checkm" && $key==true) {

					$id_equipo = $this->input->post('id_equipo');
					$id_componente_pieza_equipo = $item[1];
					$nombre_pieza_fictisia = $this->input->post('componentem_'.$item[1]);
					$cantidad_piezas_desmontar = '-1';  //$this->input->post('desmontada_'.$item[1]), 
					$cantidad_piezas_montar = $this->input->post('cantidadm_'.$item[1]); 

					array_push($equipo, array(  
			    		'id_equipo' => $id_equipo,
						'id_componente_pieza_equipo' => $id_componente_pieza_equipo, 
						'nombre_pieza_fictisia' => $nombre_pieza_fictisia,
						'cantidad_piezas_desmontar' => $cantidad_piezas_desmontar, 
						'cantidad_piezas_montar' => $cantidad_piezas_montar,  
			    	) ); 
				}
				if($item[0]=="checkd" && $key==true) {

					$id_equipo = $this->input->post('id_equipo');
					$id_componente_pieza_equipo = $item[1];
					$nombre_pieza_fictisia = $this->input->post('componented_'.$item[1]);
					$cantidad_piezas_desmontar = $this->input->post('cantidadd_'.$item[1]);
					$cantidad_piezas_montar = '-1'; //$this->input->post('montada_'.$item[1]),  

					array_push($equipo, array(  
			    		'id_equipo' => $id_equipo,
						'id_componente_pieza_equipo' => $id_componente_pieza_equipo, 
						'nombre_pieza_fictisia' => $nombre_pieza_fictisia,
						'cantidad_piezas_desmontar' => $cantidad_piezas_desmontar, 
						'cantidad_piezas_montar' => $cantidad_piezas_montar,  
			    	) ); 
				}
			} 

			//var_dump($equipo); 
			$this->session->unset_userdata('paramsEquipoProyecto');
			$this->session->set_userdata('paramsEquipoProyecto', $equipo);  

            redirect('mantencion_faena/turnoproyecto');


			//$data['paramsAddProyecto'] =  $this->input->post('paramsAddProyecto'); 
			//$data['paramsEquipoProyecto'] = $equipo;  

			//redirect('mantencion_faena/turnoproyecto');

			/*foreach($data['paramsEquipoProyecto'] as $key=>$value) {
				echo $key.$value['componente'];
			}*/

			//$data['paramsEquipoProyecto'] = $equipo;  

			 
			//echo $data['paramsAddProyecto'];
			 


			//$data['id_equipo'] = $data['paramsAddProyecto']['id_equipo'];  
			//$data['turnos'] = $data['paramsAddProyecto']['cantidad_turnos'];   
 
			//$data['_view'] = 'mantencion_faena/equipoproyecto';
			//$this->load->view('layouts/main',$data);
        }
        else
        {  
        	$data['paramsAddProyecto'] = $this->session->userdata('paramsAddProyecto');  
        	$data['paramsEquipoProyecto'] = $this->session->userdata('paramsEquipoProyecto')? $this->session->userdata('paramsEquipoProyecto') : null;  
        	//$this->session->all_userdata();
        	/*foreach($data['paramsAddProyecto'] as $key=>$value) {
				echo $key.' : '.$value.'<br>';
			}*/

        	$data['all_equipo'] = $this->Mantencion_faena_model->get_all_addmantencion_equipo($data['paramsAddProyecto']['id_equipo']); 

			$data['_view'] = 'mantencion_faena/equipoproyecto';
        	$this->load->view('layouts/main',$data); 
        } 		 
    }

    /*
     * turnoproyecto a new mantencion_faena
    */
    function turnoproyecto()
    { 
		$this->load->library('form_validation'); 
		$this->form_validation->set_rules('id_equipo','Id Equipo','required|integer');

		if($this->form_validation->run())     
		{  
			//Se agrega Mantencion Faena
			$paramsAddProyecto = $this->session->userdata('paramsAddProyecto');
			unset($paramsAddProyecto['cantidad_turnos']);
			$id_mantencion = $this->Mantencion_faena_model->add_mantencion_faena($paramsAddProyecto);
			$id_equipo = $paramsAddProyecto['id_equipo'];


			//Agregar Equipos
			$paramsEquipoProyecto = $this->session->userdata('paramsEquipoProyecto');
			$this->load->model('Config_equipo_mantencion_model');
			foreach($paramsEquipoProyecto as $valor)
			{ 
				$equipos = array(
					//'id_configequipo_mantencion' => $fecha_ini,
					'id_equipo' => $id_equipo,
					'id_componente_pieza_equipo' => $valor['id_componente_pieza_equipo'],
					'id_mantencion' => $id_mantencion,
					'nombre_pieza_fictisia' => $valor['nombre_pieza_fictisia'],
					'cantidad_piezas_desmontar' => $valor['cantidad_piezas_desmontar'],
					'cantidad_piezas_montar' => $valor['cantidad_piezas_montar']
	            );
	            $this->Config_equipo_mantencion_model->add_config_equipo_mantencion($equipos);
			}			
			

			//Agregar Turnos
			$this->load->model('Config_turno_mantencion_model');
			foreach($this->input->post() as $key => $valor)
			{
				$item = explode("_", $key);

				if($item[0]=="turno") {

					$turnos = array(
						//'idconfig_turno_Mantencion' => $valor['idconfig_turno_Mantencion'],
						'id_mantencion' => $id_mantencion,
						'Id_turno' => $item[1], 
						'cantidad_movimientos_porturno' => $this->input->post('turno_'.$item[1])
		            ); 

		            $this->Config_turno_mantencion_model->add_config_turno_mantencion($turnos); 
				}
				
			}

			$this->session->unset_userdata('paramsAddProyecto');
            $this->session->unset_userdata('paramsEquipoProyecto');

			redirect('mantencion_faena/addproyecto');
		}
		else
		{
			$data['paramsAddProyecto'] = $this->session->userdata('paramsAddProyecto');  //$this->session->all_userdata('paramsAddProyecto');
			$data['paramsEquipoProyecto'] = $this->session->userdata('paramsEquipoProyecto');  //$this->session->all_userdata('paramsEquipoProyecto'); 

			$data['_view'] = 'mantencion_faena/turnoproyecto';
			$this->load->view('layouts/main',$data); 
		} 		 
    }  

}
