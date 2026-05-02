<?php

class Sub_menu extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Sub_menu_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of sub_menu
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('sub_menu/index?');
        $config['total_rows'] = $this->Sub_menu_model->get_all_sub_menu_count();
        $this->pagination->initialize($config);

        $data['sub_menu'] = $this->Sub_menu_model->get_all_sub_menu($params);
        
        $data['_view'] = 'sub_menu/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new sub_menu
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('referencia_sub_menu','Referencia Sub Menu','required|max_length[80]');
		$this->form_validation->set_rules('nombre_sub_menu','Nombre Sub Menu','required|max_length[26]');
		$this->form_validation->set_rules('tabla_system','Tabla System','required|integer');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'referencia_sub_menu' => $this->input->post('referencia_sub_menu'),
				'nombre_sub_menu' => $this->input->post('nombre_sub_menu'),
				'tabla_system' => $this->input->post('tabla_system'),
            );
            
            $sub_menu_id = $this->Sub_menu_model->add_sub_menu($params);
            redirect('sub_menu/index');
        }
        else
        {            
            $data['_view'] = 'sub_menu/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a sub_menu
     */
    function edit($id_sub_menu)
    {   
        // check if the sub_menu exists before trying to edit it
        $data['sub_menu'] = $this->Sub_menu_model->get_sub_menu($id_sub_menu);
        
        if(isset($data['sub_menu']['id_sub_menu']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('referencia_sub_menu','Referencia Sub Menu','required|max_length[80]');
			$this->form_validation->set_rules('nombre_sub_menu','Nombre Sub Menu','required|max_length[26]');
			$this->form_validation->set_rules('tabla_system','Tabla System','required|integer');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'referencia_sub_menu' => $this->input->post('referencia_sub_menu'),
					'nombre_sub_menu' => $this->input->post('nombre_sub_menu'),
					'tabla_system' => $this->input->post('tabla_system'),
                );

                $this->Sub_menu_model->update_sub_menu($id_sub_menu,$params);            
                redirect('sub_menu/index');
            }
            else
            {
                $data['_view'] = 'sub_menu/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The sub_menu you are trying to edit does not exist.');
    } 

    /*
     * Deleting sub_menu
     */
    function remove($id_sub_menu)
    {
        $sub_menu = $this->Sub_menu_model->get_sub_menu($id_sub_menu);

        // check if the sub_menu exists before trying to delete it
        if(isset($sub_menu['id_sub_menu']))
        {
            $this->Sub_menu_model->delete_sub_menu($id_sub_menu);
            redirect('sub_menu/index');
        }
        else
            show_error('The sub_menu you are trying to delete does not exist.');
    }
    
}
