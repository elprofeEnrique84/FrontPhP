<?php 
 
class Categoria extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Categoria_model');

        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    }  

    /*
     * Listing of categoria
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('categoria/index?');
        $config['total_rows'] = $this->Categoria_model->get_all_categoria_count();
        $this->pagination->initialize($config);

        $data['categoria'] = $this->Categoria_model->get_all_categoria($params);
        
        $data['_view'] = 'categoria/index';
        $this->load->view('layouts/main',$data);
    } 

    /*
     * Adding a new categoria
     */
    function add()
    {   
        $this->load->library('form_validation');

        $this->form_validation->set_rules('nombre_categoria','Nombre Categoria','required');
        
        if($this->form_validation->run())     
        {   
            $params = array(
                'nombre_categoria' => $this->input->post('nombre_categoria'),
            );
            
            $categoria_id = $this->Categoria_model->add_categoria($params);
            redirect('categoria/index');
        }
        else
        {            
            $data['_view'] = 'categoria/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a categoria
     */
    function edit($id_categoria)
    {   
        // check if the categoria exists before trying to edit it
        $data['categoria'] = $this->Categoria_model->get_categoria($id_categoria);
        
        if(isset($data['categoria']['id_categoria']))
        {
            $this->load->library('form_validation');

            $this->form_validation->set_rules('nombre_categoria','Nombre Categoria','required');
        
            if($this->form_validation->run())     
            {   
                $params = array(
                    'nombre_categoria' => $this->input->post('nombre_categoria'),
                );

                $this->Categoria_model->update_categoria($id_categoria,$params);            
                redirect('categoria/index');
            }
            else
            {
                $data['_view'] = 'categoria/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The categoria you are trying to edit does not exist.');
    } 

    /*
     * Deleting categoria
     */
    function remove($id_categoria)
    {
        $categoria = $this->Categoria_model->get_categoria($id_categoria);

        // check if the categoria exists before trying to delete it
        if(isset($categoria['id_categoria']))
        {
            $this->Categoria_model->delete_categoria($id_categoria);
            redirect('categoria/index');
        }
        else
            show_error('The categoria you are trying to delete does not exist.');
    }
    
}