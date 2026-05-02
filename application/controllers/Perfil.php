<?php

class Perfil extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Perfil_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of perfil
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('perfil/index?');
        $config['total_rows'] = $this->Perfil_model->get_all_perfil_count();
        $this->pagination->initialize($config);

        $data['perfil'] = $this->Perfil_model->get_all_perfil($params);
        
        $data['_view'] = 'perfil/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new perfil
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_perfil','Nombre Perfil','required|max_length[80]');
		$this->form_validation->set_rules('descripcion','Descripcion','required|max_length[45]');
		$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'mca_habilitada' => $this->input->post('mca_habilitada'),
				'nombre_perfil' => $this->input->post('nombre_perfil'),
				'descripcion' => $this->input->post('descripcion'),
            );
            
            $perfil_id = $this->Perfil_model->add_perfil($params);
            redirect('perfil/index');
        }
        else
        {            
            $data['_view'] = 'perfil/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a perfil
     */
    function edit($id_perfil)
    {   
        // check if the perfil exists before trying to edit it
        $data['perfil'] = $this->Perfil_model->get_perfil($id_perfil);
        
        if(isset($data['perfil']['id_perfil']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_perfil','Nombre Perfil','required|max_length[80]');
			$this->form_validation->set_rules('descripcion','Descripcion','required|max_length[45]');
			$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'mca_habilitada' => $this->input->post('mca_habilitada'),
					'nombre_perfil' => $this->input->post('nombre_perfil'),
					'descripcion' => $this->input->post('descripcion'),
                );

                $this->Perfil_model->update_perfil($id_perfil,$params);            
                redirect('perfil/index');
            }
            else
            {
                $data['_view'] = 'perfil/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The perfil you are trying to edit does not exist.');
    } 

    /*
     * Deleting perfil
     */
    function remove($id_perfil)
    {
        $perfil = $this->Perfil_model->get_perfil($id_perfil);

        // check if the perfil exists before trying to delete it
        if(isset($perfil['id_perfil']))
        {
            $this->Perfil_model->delete_perfil($id_perfil);
            redirect('perfil/index');
        }
        else
            show_error('The perfil you are trying to delete does not exist.');
    }
    
}
