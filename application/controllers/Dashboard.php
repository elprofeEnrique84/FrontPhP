<?php

class Dashboard extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Dashboard_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    }

    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('dashboard?');
        $config['total_rows'] = $this->Dashboard_model->get_all_mantencion_faena_count();  
        $this->pagination->initialize($config);

        $data['mantencion_faena'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));
        $data['mantencion_faena_atrasados'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard_atrasados($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));
        $data['mantencion_faena_desviados'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard_desviados($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil')); 
        $data['mantencion_faena_planificados'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard_planificados($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));
        
        if($this->session->userdata('logged_in') == TRUE){
            $data['_view'] = 'dashboard';
            $this->load->view('layouts/main',$data);
        }else{
            redirect('Auth/login'); 
        }
    } 




    function index_OLD()
    {
        //$data['_view'] = 'dashboard';
        //$this->load->view('layouts/main',$data);
 
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0; 
        
        //$config = $this->config->item('pagination');
        
        $config['total_rows'] = $this->Dashboard_model->get_all_mantencion_faena_count();  


        $data['mantencion_faena'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));
        $data['mantencion_faena_atrasados'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard_atrasados($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));
        $data['mantencion_faena_desviados'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard_desviados($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));

        $data['mantencion_faena_planificados'] = $this->Dashboard_model->get_all_mantencion_faena_dashboard_planificados($params, $this->session->userdata('id_cliente'), $this->session->userdata('id_perfil'));

        $this->pagination->initialize($config);
        

        if($this->session->userdata('logged_in') == TRUE){
            $data['_view'] = 'dashboard';
            $this->load->view('layouts/main',$data);
        }else{
            redirect('Auth/login'); 
        }
    }
}
