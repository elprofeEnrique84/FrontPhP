<?php

class Componentepiezaequipo extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Componentepiezaequipo_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of componentepiezaequipo
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('componentepiezaequipo/index?');
        $config['total_rows'] = $this->Componentepiezaequipo_model->get_all_componentepiezaequipo_count();
        $this->pagination->initialize($config);

        $data['componentepiezaequipo'] = $this->Componentepiezaequipo_model->get_all_componentepiezaequipo($params);
        
        $data['_view'] = 'componentepiezaequipo/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new componentepiezaequipo
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('id_equipo','Id Equipo','required');
		$this->form_validation->set_rules('idubicacion_equipo','Id Ubicacion','required');
		$this->form_validation->set_rules('nombre_componente','Nombre Compenente','required|max_length[45]');
		$this->form_validation->set_rules('cantidad_piezas','Cantidad Piezas','required|integer');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'id_equipo' => $this->input->post('id_equipo'),
				'idubicacion_equipo' => $this->input->post('idubicacion_equipo'),
				'nombre_componente' => $this->input->post('nombre_componente'),
				'cantidad_piezas' => $this->input->post('cantidad_piezas'),
            );
            
            $componentepiezaequipo_id = $this->Componentepiezaequipo_model->add_componentepiezaequipo($params);
            redirect('componentepiezaequipo/index');
        }
        else
        {
			$this->load->model('Equipo_model');
			$data['all_equipo'] = $this->Equipo_model->get_all_equipo();
			
			$this->load->model('Ubicacion_model');
			$data['all_ubicacion'] = $this->Ubicacion_model->get_all_ubicacion();
            
            $data['_view'] = 'componentepiezaequipo/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a componentepiezaequipo
     */
    function edit($id_componente_pieza_equipo)
    {   
        // check if the componentepiezaequipo exists before trying to edit it
        $data['componentepiezaequipo'] = $this->Componentepiezaequipo_model->get_componentepiezaequipo($id_componente_pieza_equipo);
        
        if(isset($data['componentepiezaequipo']['id_componente_pieza_equipo']))
        {
            $this->load->library('form_validation');

		    $this->form_validation->set_rules('id_equipo','Id Equipo','required');
		    $this->form_validation->set_rules('idubicacion_equipo','Id Ubicacion','required');
		    $this->form_validation->set_rules('nombre_componente','Nombre Compenente','required|max_length[45]');
		    $this->form_validation->set_rules('cantidad_piezas','Cantidad Piezas','required|integer');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'id_equipo' => $this->input->post('id_equipo'),
				    'idubicacion_equipo' => $this->input->post('idubicacion_equipo'),
				    'nombre_componente' => $this->input->post('nombre_componente'),
			    	'cantidad_piezas' => $this->input->post('cantidad_piezas'),
                );

                $this->Componentepiezaequipo_model->update_componentepiezaequipo($id_componente_pieza_equipo,$params);            
                redirect('componentepiezaequipo/index');
            }
            else
            {
				$this->load->model('Equipo_model');
				$data['all_equipo'] = $this->Equipo_model->get_all_equipo();
				
				$this->load->model('Ubicacion_model');
			    $data['all_ubicacion'] = $this->Ubicacion_model->get_all_ubicacion();

                $data['_view'] = 'componentepiezaequipo/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The componentepiezaequipo you are trying to edit does not exist.');
    } 

    /*
     * Deleting componentepiezaequipo
     */
    function remove($id_componente_pieza_equipo)
    {
        $componentepiezaequipo = $this->Componentepiezaequipo_model->get_componentepiezaequipo($id_componente_pieza_equipo);

        // check if the componentepiezaequipo exists before trying to delete it
        if(isset($componentepiezaequipo['id_componente_pieza_equipo']))
        {
            $this->Componentepiezaequipo_model->delete_componentepiezaequipo($id_componente_pieza_equipo);
            redirect('componentepiezaequipo/index');
        }
        else
            show_error('The componentepiezaequipo you are trying to delete does not exist.');
    }
    
}
