<?php

class Planta extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Planta_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of planta
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('planta/index?');
        $config['total_rows'] = $this->Planta_model->get_all_planta_count();
        $this->pagination->initialize($config);

        $data['planta'] = $this->Planta_model->get_all_planta($params);
        
        $data['_view'] = 'planta/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new planta
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('tipo_planta','Nombre Planta','required|max_length[120]');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'tipo_planta' => $this->input->post('tipo_planta'),
            );
            
            $planta_id = $this->Planta_model->add_planta($params);
            redirect('planta/index');
        }
        else
        {            
            $data['_view'] = 'planta/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a planta
     */
    function edit($id_tipo_planta)
    {   
        // check if the planta exists before trying to edit it
        $data['planta'] = $this->Planta_model->get_planta($id_tipo_planta);
        
        if(isset($data['planta']['id_tipo_planta']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('tipo_planta','Nombre Planta','required|max_length[120]');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'tipo_planta' => $this->input->post('tipo_planta'),
                );

                $this->Planta_model->update_planta($id_tipo_planta,$params);            
                redirect('planta/index');
            }
            else
            {
                $data['_view'] = 'planta/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The planta you are trying to edit does not exist.');
    } 

    /*
     * Deleting planta
     */
    function remove($id_tipo_planta)
    {
        $planta = $this->Planta_model->get_planta($id_tipo_planta);

        // check if the planta exists before trying to delete it
        if(isset($planta['id_tipo_planta']))
        {
            $this->Planta_model->delete_planta($id_tipo_planta);
            redirect('planta/index');
        }
        else
            show_error('The planta you are trying to delete does not exist.');
    }
    
}
