<?php

class Estado extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Estado_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of estado
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('estado/index?');
        $config['total_rows'] = $this->Estado_model->get_all_estado_count();
        $this->pagination->initialize($config);

        $data['estado'] = $this->Estado_model->get_all_estado($params);
        
        $data['_view'] = 'estado/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new estado
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_estado','Nombre Estado','required|max_length[60]');
		$this->form_validation->set_rules('descripcion_estado','Descripcion Estado','required|max_length[80]');
		$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'mca_habilitada' => $this->input->post('mca_habilitada'),
				'nombre_estado' => $this->input->post('nombre_estado'),
				'descripcion_estado' => $this->input->post('descripcion_estado'),
            );
            
            $estado_id = $this->Estado_model->add_estado($params);
            redirect('estado/index');
        }
        else
        {            
            $data['_view'] = 'estado/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a estado
     */
    function edit($id_estado)
    {   
        // check if the estado exists before trying to edit it
        $data['estado'] = $this->Estado_model->get_estado($id_estado);
        
        if(isset($data['estado']['id_estado']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_estado','Nombre Estado','required|max_length[60]');
			$this->form_validation->set_rules('descripcion_estado','Descripcion Estado','required|max_length[80]');
			$this->form_validation->set_rules('mca_habilitada','Mca Habilitada','required');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'mca_habilitada' => $this->input->post('mca_habilitada'),
					'nombre_estado' => $this->input->post('nombre_estado'),
					'descripcion_estado' => $this->input->post('descripcion_estado'),
                );

                $this->Estado_model->update_estado($id_estado,$params);            
                redirect('estado/index');
            }
            else
            {
                $data['_view'] = 'estado/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The estado you are trying to edit does not exist.');
    } 

    /*
     * Deleting estado
     */
    function remove($id_estado)
    {
        $estado = $this->Estado_model->get_estado($id_estado);

        // check if the estado exists before trying to delete it
        if(isset($estado['id_estado']))
        {
            $this->Estado_model->delete_estado($id_estado);
            redirect('estado/index');
        }
        else
            show_error('The estado you are trying to delete does not exist.');
    }
    
}
