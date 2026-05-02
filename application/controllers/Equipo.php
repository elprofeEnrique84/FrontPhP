<?php

class Equipo extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Equipo_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of equipo
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('equipo/index?');
        $config['total_rows'] = $this->Equipo_model->get_all_equipo_count();
        $this->pagination->initialize($config);

        $data['equipo'] = $this->Equipo_model->get_all_equipo($params);
        
        $data['_view'] = 'equipo/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new equipo
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_equipo','Nombre Equipo','required|max_length[80]');
		$this->form_validation->set_rules('descripcion','Descripcion','max_length[80]');
		$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'mca_habilitada' => $this->input->post('mca_habilitada'),
				'nombre_equipo' => $this->input->post('nombre_equipo'),
				'descripcion' => $this->input->post('descripcion'),
            );
            
            $equipo_id = $this->Equipo_model->add_equipo($params);
            redirect('equipo/index');
        }
        else
        {            
            $data['_view'] = 'equipo/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a equipo
     */
    function edit($id_equipo)
    {   
        // check if the equipo exists before trying to edit it
        $data['equipo'] = $this->Equipo_model->get_equipo($id_equipo);
        
        if(isset($data['equipo']['id_equipo']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_equipo','Nombre Equipo','required|max_length[80]');
			$this->form_validation->set_rules('descripcion','Descripcion','max_length[80]');
			$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'mca_habilitada' => $this->input->post('mca_habilitada'),
					'nombre_equipo' => $this->input->post('nombre_equipo'),
					'descripcion' => $this->input->post('descripcion'),
                );

                $this->Equipo_model->update_equipo($id_equipo,$params);            
                redirect('equipo/index');
            }
            else
            {
                $data['_view'] = 'equipo/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The equipo you are trying to edit does not exist.');
    } 

    /*
     * Deleting equipo
     */
    function remove($id_equipo)
    {
        $equipo = $this->Equipo_model->get_equipo($id_equipo);

        // check if the equipo exists before trying to delete it
        if(isset($equipo['id_equipo']))
        {
            $this->Equipo_model->delete_equipo($id_equipo);
            redirect('equipo/index');
        }
        else
            show_error('The equipo you are trying to delete does not exist.');
    }
    
}
