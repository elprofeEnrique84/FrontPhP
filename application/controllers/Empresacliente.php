<?php

class Empresacliente extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
         $this->load->library('pagination'); 
        $this->load->model('Empresacliente_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of empresacliente
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('empresacliente/index?');
        $config['total_rows'] = $this->Empresacliente_model->get_all_empresacliente_count();
        $this->pagination->initialize($config);

        $data['empresacliente'] = $this->Empresacliente_model->get_all_empresacliente($params);
        
        $data['_view'] = 'empresacliente/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new empresacliente
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_cliente','Nombre Empresacliente','required|max_length[120]');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_cliente' => $this->input->post('nombre_cliente'),
            );
            
            $empresacliente_id = $this->Empresacliente_model->add_empresacliente($params);
            redirect('empresacliente/index');
        }
        else
        {            
            $data['_view'] = 'empresacliente/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a empresacliente
     */
    function edit($id_cliente)
    {   
        // check if the empresacliente exists before trying to edit it
        $data['empresacliente'] = $this->Empresacliente_model->get_empresacliente($id_cliente);
        
        if(isset($data['empresacliente']['id_cliente']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_cliente','Nombre Empresacliente','required|max_length[120]');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_cliente' => $this->input->post('nombre_cliente'),
                );

                $this->Empresacliente_model->update_empresacliente($id_cliente,$params);            
                redirect('empresacliente/index');
            }
            else
            {
                $data['_view'] = 'empresacliente/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The empresacliente you are trying to edit does not exist.');
    } 

    /*
     * Deleting empresacliente
     */
    function remove($id_cliente)
    {
        $empresacliente = $this->Empresacliente_model->get_empresacliente($id_cliente);

        // check if the empresacliente exists before trying to delete it
        if(isset($empresacliente['id_cliente']))
        {
            $this->Empresacliente_model->delete_empresacliente($id_cliente);
            redirect('empresacliente/index');
        }
        else
            show_error('The empresacliente you are trying to delete does not exist.');
    }
    
}
