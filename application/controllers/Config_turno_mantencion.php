<?php

class Config_turno_mantencion extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Config_turno_mantencion_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of config_turno_mantencion
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('config_turno_mantencion/index?');
        $config['total_rows'] = $this->Config_turno_mantencion_model->get_all_config_turno_mantencion_count();
        $this->pagination->initialize($config);

        $data['config_turno_mantencion'] = $this->Config_turno_mantencion_model->get_all_config_turno_mantencion($params);
        
        $data['_view'] = 'config_turno_mantencion/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new config_turno_mantencion
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('cantidad_movimientos_porturno','Cantidad Movimientos Porturno','required|integer');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'id_mantencion' => $this->input->post('id_mantencion'),
				'Id_turno' => $this->input->post('Id_turno'),
				'cantidad_movimientos_porturno' => $this->input->post('cantidad_movimientos_porturno'),
            );
            
            $config_turno_mantencion_id = $this->Config_turno_mantencion_model->add_config_turno_mantencion($params);
            redirect('config_turno_mantencion/index');
        }
        else
        {
			$this->load->model('Mantencion_faena_model');
			$data['all_mantencion_faena'] = $this->Mantencion_faena_model->get_all_mantencion_faena();

			$this->load->model('Turno_model');
			$data['all_turno'] = $this->Turno_model->get_all_turno();
            
            $data['_view'] = 'config_turno_mantencion/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a config_turno_mantencion
     */
    function edit($idConfig_turno_Mantencion)
    {   
        // check if the config_turno_mantencion exists before trying to edit it
        $data['config_turno_mantencion'] = $this->Config_turno_mantencion_model->get_config_turno_mantencion($idConfig_turno_Mantencion);
        
        if(isset($data['config_turno_mantencion']['idconfig_turno_Mantencion']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('cantidad_movimientos_porturno','Cantidad Movimientos Porturno','required|integer');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'id_mantencion' => $this->input->post('id_mantencion'),
					'Id_turno' => $this->input->post('Id_turno'),
					'cantidad_movimientos_porturno' => $this->input->post('cantidad_movimientos_porturno'),
                );

                $this->Config_turno_mantencion_model->update_config_turno_mantencion($idConfig_turno_Mantencion,$params);            
                redirect('config_turno_mantencion/index');
            }
            else
            {
				$this->load->model('Mantencion_faena_model');
				$data['all_mantencion_faena'] = $this->Mantencion_faena_model->get_all_mantencion_faena();

				$this->load->model('Turno_model');
				$data['all_turno'] = $this->Turno_model->get_all_turno();

                $data['_view'] = 'config_turno_mantencion/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The config_turno_mantencion you are trying to edit does not exist.');
    } 

    /*
     * Deleting config_turno_mantencion
     */
    function remove($idConfig_turno_Mantencion)
    {
        $config_turno_mantencion = $this->Config_turno_mantencion_model->get_config_turno_mantencion($idConfig_turno_Mantencion);

        // check if the config_turno_mantencion exists before trying to delete it
        if(isset($config_turno_mantencion['idConfig_turno_Mantencion']))
        {
            $this->Config_turno_mantencion_model->delete_config_turno_mantencion($idConfig_turno_Mantencion);
            redirect('config_turno_mantencion/index');
        }
        else
            show_error('The config_turno_mantencion you are trying to delete does not exist.');
    }

    /*
     * addconfigturno a config_turno_mantencion
     */
    function addconfigturno($idConfig_turno_Mantencion)
    {   
        $this->load->library('form_validation');

        $this->form_validation->set_rules('cantidad_movimientos_porturno','Cantidad Movimientos Porturno','required|integer');
        
        if($this->form_validation->run())     
        {   
            $params = array(
                'id_mantencion' => $idConfig_turno_Mantencion, //$this->input->post('id_mantencion'),
                'Id_turno' => $this->input->post('Id_turno'), 
                'cantidad_movimientos_porturno' => $this->input->post('cantidad_movimientos_porturno'),
            );
            
            $config_turno_mantencion_id = $this->Config_turno_mantencion_model->add_config_turno_mantencion($params);
            redirect('config_turno_mantencion/index');
        }
        else
        {
            $data['id_mantencion'] = $idConfig_turno_Mantencion;

            $this->load->model('Mantencion_faena_model');
            $data['all_mantencion_faena'] = $this->Mantencion_faena_model->get_all_mantencion_faena();

            $this->load->model('Turno_model');
            $data['all_turno'] = $this->Turno_model->get_all_turno();
            
            $data['_view'] = 'config_turno_mantencion/addconfigturno';
            $this->load->view('layouts/main',$data);
        }
    } 
}
