<?php

class Menu extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Menu_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of menu
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('menu/index?');
        $config['total_rows'] = $this->Menu_model->get_all_menu_count();
        $this->pagination->initialize($config);

        $data['menu'] = $this->Menu_model->get_all_menu($params);
        
        $data['_view'] = 'menu/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new menu
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('referencia','Referencia','required|max_length[80]');
		$this->form_validation->set_rules('nombre_menu','Nombre Menu','required|max_length[80]');
		$this->form_validation->set_rules('id_perfil','Id Perfil','required|integer');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'id_perfil' => $this->input->post('id_perfil'),
				'referencia' => $this->input->post('referencia'),
				'nombre_menu' => $this->input->post('nombre_menu'),
            );
            
            $menu_id = $this->Menu_model->add_menu($params);
            redirect('menu/index');
        }
        else
        {
			$this->load->model('Perfil_model');
			$data['all_perfil'] = $this->Perfil_model->get_all_perfil();
            
            $data['_view'] = 'menu/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a menu
     */
    function edit($id_menu)
    {   
        // check if the menu exists before trying to edit it
        $data['menu'] = $this->Menu_model->get_menu($id_menu);
        
        if(isset($data['menu']['id_menu']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('referencia','Referencia','required|max_length[80]');
			$this->form_validation->set_rules('nombre_menu','Nombre Menu','required|max_length[80]');
			$this->form_validation->set_rules('id_perfil','Id Perfil','required|integer');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'id_perfil' => $this->input->post('id_perfil'),
					'referencia' => $this->input->post('referencia'),
					'nombre_menu' => $this->input->post('nombre_menu'),
                );

                $this->Menu_model->update_menu($id_menu,$params);            
                redirect('menu/index');
            }
            else
            {
				$this->load->model('Perfil_model');
				$data['all_perfil'] = $this->Perfil_model->get_all_perfil();

                $data['_view'] = 'menu/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The menu you are trying to edit does not exist.');
    } 

    /*
     * Deleting menu
     */
    function remove($id_menu)
    {
        $menu = $this->Menu_model->get_menu($id_menu);

        // check if the menu exists before trying to delete it
        if(isset($menu['id_menu']))
        {
            $this->Menu_model->delete_menu($id_menu);
            redirect('menu/index');
        }
        else
            show_error('The menu you are trying to delete does not exist.');
    }
    
}
