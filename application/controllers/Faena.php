<?php

class Faena extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Faena_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of faena
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('faena/index?');
        $config['total_rows'] = $this->Faena_model->get_all_faena_count();
        $this->pagination->initialize($config);

        $data['faena'] = $this->Faena_model->get_all_faena($params);
        
        $data['_view'] = 'faena/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new faena
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_faena','Nombre Faena','required|max_length[45]');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_faena' => $this->input->post('nombre_faena'),
            );
            
            $faena_id = $this->Faena_model->add_faena($params);
            redirect('faena/index');
        }
        else
        {            
            $data['_view'] = 'faena/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a faena
     */
    function edit($id_faena)
    {   
        // check if the faena exists before trying to edit it
        $data['faena'] = $this->Faena_model->get_faena($id_faena);
        
        if(isset($data['faena']['id_faena']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_faena','Nombre Faena','required|max_length[45]');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_faena' => $this->input->post('nombre_faena'),
                );

                $this->Faena_model->update_faena($id_faena,$params);            
                redirect('faena/index');
            }
            else
            {
                $data['_view'] = 'faena/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The faena you are trying to edit does not exist.');
    } 

    /*
     * Deleting faena
     */
    function remove($id_faena)
    {
        $faena = $this->Faena_model->get_faena($id_faena);

        // check if the faena exists before trying to delete it
        if(isset($faena['id_faena']))
        {
            $this->Faena_model->delete_faena($id_faena);
            redirect('faena/index');
        }
        else
            show_error('The faena you are trying to delete does not exist.');
    }
    
}
