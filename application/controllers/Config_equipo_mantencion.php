<?php

class Config_equipo_mantencion extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Config_equipo_mantencion_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of config_equipo_mantencion
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('config_equipo_mantencion/index?');
        $config['total_rows'] = $this->Config_equipo_mantencion_model->get_all_config_equipo_mantencion_count();
        $this->pagination->initialize($config);

        $data['config_equipo_mantencion'] = $this->Config_equipo_mantencion_model->get_all_config_equipo_mantencion($params);
        
        $data['_view'] = 'config_equipo_mantencion/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new config_equipo_mantencion
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('nombre_pieza_fictisia','Nombre Pieza Fictisia','required|max_length[45]');
		$this->form_validation->set_rules('cantidad_piezas_desmontar','Cantidad Piezas Desmontar','required|integer');
		$this->form_validation->set_rules('cantidad_piezas_montar','Cantidad Piezas Montar','required|integer');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'nombre_pieza_fictisia' => $this->input->post('nombre_pieza_fictisia'),
				'cantidad_piezas_desmontar' => $this->input->post('cantidad_piezas_desmontar'),
				'cantidad_piezas_montar' => $this->input->post('cantidad_piezas_montar'),
            );
            
            $config_equipo_mantencion_id = $this->Config_equipo_mantencion_model->add_config_equipo_mantencion($params);
            redirect('config_equipo_mantencion/index');
        }
        else
        {            
            $data['_view'] = 'config_equipo_mantencion/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a config_equipo_mantencion
     */
    function edit($Id_configequipo_mantencion)
    {   
        // check if the config_equipo_mantencion exists before trying to edit it
        $data['config_equipo_mantencion'] = $this->Config_equipo_mantencion_model->get_config_equipo_mantencion($Id_configequipo_mantencion);
        
        if(isset($data['config_equipo_mantencion']['Id_configequipo_mantencion']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('nombre_pieza_fictisia','Nombre Pieza Fictisia','required|max_length[45]');
			$this->form_validation->set_rules('cantidad_piezas_desmontar','Cantidad Piezas Desmontar','required|integer');
			$this->form_validation->set_rules('cantidad_piezas_montar','Cantidad Piezas Montar','required|integer');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'nombre_pieza_fictisia' => $this->input->post('nombre_pieza_fictisia'),
					'cantidad_piezas_desmontar' => $this->input->post('cantidad_piezas_desmontar'),
					'cantidad_piezas_montar' => $this->input->post('cantidad_piezas_montar'),
                );

                $this->Config_equipo_mantencion_model->update_config_equipo_mantencion($Id_configequipo_mantencion,$params);            
                redirect('config_equipo_mantencion/index');
            }
            else
            {
                $data['_view'] = 'config_equipo_mantencion/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The config_equipo_mantencion you are trying to edit does not exist.');
    } 

    /*
     * Deleting config_equipo_mantencion
     */
    function remove($Id_configequipo_mantencion)
    {
        $config_equipo_mantencion = $this->Config_equipo_mantencion_model->get_config_equipo_mantencion($Id_configequipo_mantencion);

        // check if the config_equipo_mantencion exists before trying to delete it
        if(isset($config_equipo_mantencion['Id_configequipo_mantencion']))
        {
            $this->Config_equipo_mantencion_model->delete_config_equipo_mantencion($Id_configequipo_mantencion);
            redirect('config_equipo_mantencion/index');
        }
        else
            show_error('The config_equipo_mantencion you are trying to delete does not exist.');
    }
    
}
