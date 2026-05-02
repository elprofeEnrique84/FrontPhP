<?php

class Responsable extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Responsable_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of responsable
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('responsable/index?');
        $config['total_rows'] = $this->Responsable_model->get_all_responsable_count();
        $this->pagination->initialize($config);

        $data['responsable'] = $this->Responsable_model->get_all_responsable($params);
        
        $data['_view'] = 'responsable/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new responsable
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_responsable','Nombre Responsable','required|max_length[255]');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_responsable' => $this->input->post('nombre_responsable'),
            );
            
            $responsable_id = $this->Responsable_model->add_responsable($params);
            redirect('responsable/index');
        }
        else
        {            
            $data['_view'] = 'responsable/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a responsable
     */
    function edit($id_responsable)
    {   
        // check if the responsable exists before trying to edit it
        $data['responsable'] = $this->Responsable_model->get_responsable($id_responsable);
        
        if(isset($data['responsable']['id_responsable']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_responsable','Nombre Responsable','required|max_length[255]');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_responsable' => $this->input->post('nombre_responsable'),
                );

                $this->Responsable_model->update_responsable($id_responsable,$params);            
                redirect('responsable/index');
            }
            else
            {
                $data['_view'] = 'responsable/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The responsable you are trying to edit does not exist.');
    } 

    /*
     * Deleting responsable
     */
    function remove($id_responsable)
    {
        $responsable = $this->Responsable_model->get_responsable($id_responsable);

        // check if the responsable exists before trying to delete it
        if(isset($responsable['id_responsable']))
        {
            $this->Responsable_model->delete_responsable($id_responsable);
            redirect('responsable/index');
        }
        else
            show_error('The responsable you are trying to delete does not exist.');
    }
    
}
