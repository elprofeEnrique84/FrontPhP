<?php

class Turno extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Turno_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of turno
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('turno/index?');
        $config['total_rows'] = $this->Turno_model->get_all_turno_count();
        $this->pagination->initialize($config);

        $data['turno'] = $this->Turno_model->get_all_turno($params);
        
        $data['_view'] = 'turno/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new turno
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_turno','Nombre Turno','required|max_length[255]');
		$this->form_validation->set_rules('cantidad_equipo','Cantidad Equipo','required|integer');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_turno' => $this->input->post('nombre_turno'),
				'cantidad_equipo' => $this->input->post('cantidad_equipo'),
            );
            
            $turno_id = $this->Turno_model->add_turno($params);
            redirect('turno/index');
        }
        else
        {            
            $data['_view'] = 'turno/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a turno
     */
    function edit($id_turno)
    {   
        // check if the turno exists before trying to edit it
        $data['turno'] = $this->Turno_model->get_turno($id_turno);
        
        if(isset($data['turno']['id_turno']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_turno','Nombre Turno','required|max_length[255]');
			$this->form_validation->set_rules('cantidad_equipo','Cantidad Equipo','required|integer');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_turno' => $this->input->post('nombre_turno'),
					'cantidad_equipo' => $this->input->post('cantidad_equipo'),
                );

                $this->Turno_model->update_turno($id_turno,$params);            
                redirect('turno/index');
            }
            else
            {
                $data['_view'] = 'turno/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The turno you are trying to edit does not exist.');
    } 

    /*
     * Deleting turno
     */
    function remove($id_turno)
    {
        $turno = $this->Turno_model->get_turno($id_turno);

        // check if the turno exists before trying to delete it
        if(isset($turno['id_turno']))
        {
            $this->Turno_model->delete_turno($id_turno);
            redirect('turno/index');
        }
        else
            show_error('The turno you are trying to delete does not exist.');
    }
 
    
}
