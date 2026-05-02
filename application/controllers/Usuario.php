<?php

class Usuario extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Usuario_model');

        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    }

    /*
     * Listing of usuario
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('usuario/index?');
        $config['total_rows'] = $this->Usuario_model->get_all_usuario_count();
        $this->pagination->initialize($config);

        $data['usuario'] = $this->Usuario_model->get_all_usuario($params);
        
        $data['_view'] = 'usuario/index';
        $this->load->view('layouts/main',$data);
    } 


    /*function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
      
        $config['base_url'] = site_url('usuario/index?');
        $config['total_rows'] = $this->Usuario_model->get_all_usuario_count();
        $config['per_page'] = 5; 
        $this->pagination->initialize($config);

        $data['usuario'] = $this->Usuario_model->get_all_usuario($params);
        
        $data['_view'] = 'usuario/index';
        $this->load->view('layouts/main',$data);
    }*/

    /*
     * Adding a new usuario
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('password','Password','required|max_length[80]');
		$this->form_validation->set_rules('id_perfil','Id Perfil','required|integer');
		$this->form_validation->set_rules('nombre_usuario','Nombre Usuario','required|max_length[80]');
		//$this->form_validation->set_rules('fecha_ingreso','Fecha Ingreso','required');
		$this->form_validation->set_rules('area','Area','required|max_length[80]');
		$this->form_validation->set_rules('id_cliente','Id Cliente','required|integer');
		$this->form_validation->set_rules('email_usuario','Email Usuario','required|max_length[80]|valid_email');
		$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'id_perfil' => $this->input->post('id_perfil'),
				'mca_habilitada' => $this->input->post('mca_habilitada'),
				'password' => md5($this->input->post('password')),
				'nombre_usuario' => $this->input->post('nombre_usuario'),
				//'fecha_ingreso' => $this->input->post('fecha_ingreso'),
				'area' => $this->input->post('area'),
				'id_cliente' => $this->input->post('id_cliente'),
				'email_usuario' => $this->input->post('email_usuario'),
            );
            
            $usuario_id = $this->Usuario_model->add_usuario($params);
            redirect('usuario/index');
        }
        else
        {
			$this->load->model('Perfil_model');
			$data['all_perfil'] = $this->Perfil_model->get_all_perfil();
            
            $this->load->model('Empresacliente_model');
			$data['all_cliente'] = $this->Empresacliente_model->get_all_empresacliente();
            
            $data['_view'] = 'usuario/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a usuario
     */
    function edit($id_usuario)
    {   
        // check if the usuario exists before trying to edit it
        $data['usuario'] = $this->Usuario_model->get_usuario($id_usuario);
        
        if(isset($data['usuario']['id_usuario']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('password','Password','required|max_length[80]');
			$this->form_validation->set_rules('id_perfil','Id Perfil','required|integer');
			$this->form_validation->set_rules('nombre_usuario','Nombre Usuario','required|max_length[80]');
			//$this->form_validation->set_rules('fecha_ingreso','Fecha Ingreso','required');
			$this->form_validation->set_rules('area','Area','required|max_length[80]');
			$this->form_validation->set_rules('id_cliente','Id Cliente','required|integer');
			$this->form_validation->set_rules('email_usuario','Email Usuario','required|max_length[80]|valid_email');
			$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
			if($this->form_validation->run())     
            {   
                if ($this->input->post('cambiar_pwd') == 1 ) { 
                    $params = array(
                    'id_perfil' => $this->input->post('id_perfil'),
                    'mca_habilitada' => $this->input->post('mca_habilitada'),
                    'password' => md5($this->input->post('password')),
                    'nombre_usuario' => $this->input->post('nombre_usuario'),
                    //'fecha_ingreso' => $this->input->post('fecha_ingreso'),
                    'area' => $this->input->post('area'),
                    'id_cliente' => $this->input->post('id_cliente'),
                    'email_usuario' => $this->input->post('email_usuario'),
                    );
                } else {
                    $params = array(
                        'id_perfil' => $this->input->post('id_perfil'),
                        'mca_habilitada' => $this->input->post('mca_habilitada'),
                        //'password' => $this->input->post('password'),
                        'nombre_usuario' => $this->input->post('nombre_usuario'),
                        //'fecha_ingreso' => $this->input->post('fecha_ingreso'),
                        'area' => $this->input->post('area'),
                        'id_cliente' => $this->input->post('id_cliente'),
                        'email_usuario' => $this->input->post('email_usuario'),
                    );
                }
                
                $this->Usuario_model->update_usuario($id_usuario,$params);            
                redirect('usuario/index');
            }
            else
            {
				$this->load->model('Perfil_model');
				$data['all_perfil'] = $this->Perfil_model->get_all_perfil();
				
				$this->load->model('Empresacliente_model');
				$data['all_cliente'] = $this->Empresacliente_model->get_all_empresacliente();
				
			    $data['_view'] = 'usuario/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The usuario you are trying to edit does not exist.');
    } 

    /*
     * Deleting usuario
     */
    function remove($id_usuario)
    {
        $usuario = $this->Usuario_model->get_usuario($id_usuario);

        // check if the usuario exists before trying to delete it
        if(isset($usuario['id_usuario']))
        {
            $this->Usuario_model->delete_usuario($id_usuario);
            redirect('usuario/index');
        }
        else
            show_error('The usuario you are trying to delete does not exist.');
    }
    
}
