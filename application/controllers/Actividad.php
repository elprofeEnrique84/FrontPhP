<?php

class Actividad extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Actividad_model');

        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of actividad
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('actividad/index?');
        $config['total_rows'] = $this->Actividad_model->get_all_actividad_count();
        $this->pagination->initialize($config);

        $data['actividad'] = $this->Actividad_model->get_all_actividad($params);
        
        $data['_view'] = 'actividad/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new actividad
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_actividad','Nombre Actividad','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_actividad' => $this->input->post('nombre_actividad'),
            );
            
            $actividad_id = $this->Actividad_model->add_actividad($params);
            redirect('actividad/index');
        }
        else
        {            
            $data['_view'] = 'actividad/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a actividad
     */
    function edit($id_actividad)
    {   
        // check if the actividad exists before trying to edit it
        $data['actividad'] = $this->Actividad_model->get_actividad($id_actividad);
        
        if(isset($data['actividad']['id_actividad']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_actividad','Nombre Actividad','required');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_actividad' => $this->input->post('nombre_actividad'),
                );

                $this->Actividad_model->update_actividad($id_actividad,$params);            
                redirect('actividad/index');
            }
            else
            {
                $data['_view'] = 'actividad/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The actividad you are trying to edit does not exist.');
    } 

    /*
     * Deleting actividad
     */
    function remove($id_actividad)
    {
        $actividad = $this->Actividad_model->get_actividad($id_actividad);

        // check if the actividad exists before trying to delete it
        if(isset($actividad['id_actividad']))
        {
            $this->Actividad_model->delete_actividad($id_actividad);
            redirect('actividad/index');
        }
        else
            show_error('The actividad you are trying to delete does not exist.');
    }
    
}
