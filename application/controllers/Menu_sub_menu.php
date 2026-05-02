<?php

class Menu_sub_menu extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Menu_sub_menu_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of menu_sub_menu
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('menu_sub_menu/index?');
        $config['total_rows'] = $this->Menu_sub_menu_model->get_all_menu_sub_menu_count();
        $this->pagination->initialize($config);

        $data['menu_sub_menu'] = $this->Menu_sub_menu_model->get_all_menu_sub_menu($params);
        
        $data['_view'] = 'menu_sub_menu/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new menu_sub_menu
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('fecha_creacion','Fecha Creacion','required');
		$this->form_validation->set_rules('mca_habilitacion','Mca Habilitacion','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'mca_habilitacion' => $this->input->post('mca_habilitacion'),
				'fecha_creacion' => $this->input->post('fecha_creacion'),
            );
            
            $menu_sub_menu_id = $this->Menu_sub_menu_model->add_menu_sub_menu($params);
            redirect('menu_sub_menu/index');
        }
        else
        {            
            $data['_view'] = 'menu_sub_menu/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a menu_sub_menu
     */
    function edit($id_menu)
    {   
        // check if the menu_sub_menu exists before trying to edit it
        $data['menu_sub_menu'] = $this->Menu_sub_menu_model->get_menu_sub_menu($id_menu);
        
        if(isset($data['menu_sub_menu']['id_menu']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('fecha_creacion','Fecha Creacion','required');
			$this->form_validation->set_rules('mca_habilitacion','Mca Habilitacion','required');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'mca_habilitacion' => $this->input->post('mca_habilitacion'),
					'fecha_creacion' => $this->input->post('fecha_creacion'),
                );

                $this->Menu_sub_menu_model->update_menu_sub_menu($id_menu,$params);            
                redirect('menu_sub_menu/index');
            }
            else
            {
                $data['_view'] = 'menu_sub_menu/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The menu_sub_menu you are trying to edit does not exist.');
    } 

    /*
     * Deleting menu_sub_menu
     */
    function remove($id_menu)
    {
        $menu_sub_menu = $this->Menu_sub_menu_model->get_menu_sub_menu($id_menu);

        // check if the menu_sub_menu exists before trying to delete it
        if(isset($menu_sub_menu['id_menu']))
        {
            $this->Menu_sub_menu_model->delete_menu_sub_menu($id_menu);
            redirect('menu_sub_menu/index');
        }
        else
            show_error('The menu_sub_menu you are trying to delete does not exist.');
    }
    
}
