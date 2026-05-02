<?php

class Herramienta extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Herramienta_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of herramienta
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('herramienta/index?');
        $config['total_rows'] = $this->Herramienta_model->get_all_herramienta_count();
        $this->pagination->initialize($config);

        $data['herramienta'] = $this->Herramienta_model->get_all_herramienta($params);
        
        $data['_view'] = 'herramienta/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new herramienta
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_herramienta','Nombre Herramienta','required|max_length[120]');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_herramienta' => $this->input->post('nombre_herramienta'),
            );
            
            $herramienta_id = $this->Herramienta_model->add_herramienta($params);
            redirect('herramienta/index');
        }
        else
        {            
            $data['_view'] = 'herramienta/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a herramienta
     */
    function edit($id_herramienta)
    {   
        // check if the herramienta exists before trying to edit it
        $data['herramienta'] = $this->Herramienta_model->get_herramienta($id_herramienta);
        
        if(isset($data['herramienta']['id_herramienta']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_herramienta','Nombre Herramienta','required|max_length[120]');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_herramienta' => $this->input->post('nombre_herramienta'),
                );

                $this->Herramienta_model->update_herramienta($id_herramienta,$params);            
                redirect('herramienta/index');
            }
            else
            {
                $data['_view'] = 'herramienta/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The herramienta you are trying to edit does not exist.');
    } 

    /*
     * Deleting herramienta
     */
    function remove($id_herramienta)
    {
        $herramienta = $this->Herramienta_model->get_herramienta($id_herramienta);

        // check if the herramienta exists before trying to delete it
        if(isset($herramienta['id_herramienta']))
        {
            $this->Herramienta_model->delete_herramienta($id_herramienta);
            redirect('herramienta/index');
        }
        else
            show_error('The herramienta you are trying to delete does not exist.');
    }
    
}
