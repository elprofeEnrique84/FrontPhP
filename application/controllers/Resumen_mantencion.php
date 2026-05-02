<?php

class Resumen_mantencion extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->dbutil();
        $this->load->model('Resumen_mantencion_model');
        if($this->session->userdata('logged_in') !== TRUE){
            redirect('Auth/login'); 
        }
    } 

    /*
     * Listing of resumen_mantencion
     */
    function index()
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        
        $config = $this->config->item('pagination');
        $config['base_url'] = site_url('resumen_mantencion/index?');
        $config['total_rows'] = $this->Resumen_mantencion_model->get_all_resumen_mantencion_count();
        $this->pagination->initialize($config);

        $data['resumen_mantencion'] = $this->Resumen_mantencion_model->get_all_resumen_mantencion($params);
        
        $data['_view'] = 'resumen_mantencion/index';
        $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new resumen_mantencion
     */
    function add()
    {   
        $this->load->library('form_validation');

		$this->form_validation->set_rules('id_mantencion','Id Mantencion','required|integer');
		$this->form_validation->set_rules('fecha_inicio','Fecha Inicio','required');
		$this->form_validation->set_rules('fecha_termino','Fecha Termino','required');
		$this->form_validation->set_rules('horas_proyecto','Horas Proyecto','required|numeric');
		$this->form_validation->set_rules('horas_muerta','Horas Muerta','required|numeric');
		$this->form_validation->set_rules('porcentaje_avance','Porcentaje Avance','required|numeric');
		$this->form_validation->set_rules('porcentaje_faltante','Porcentaje Faltante','required|numeric');
		
		if($this->form_validation->run())     
        {   
            $params = array(
				'id_mantencion' => $this->input->post('id_mantencion'),
				'fecha_inicio' => $this->input->post('fecha_inicio'),
				'fecha_termino' => $this->input->post('fecha_termino'),
				'horas_proyecto' => $this->input->post('horas_proyecto'),
				'horas_muerta' => $this->input->post('horas_muerta'),
				'porcentaje_avance' => $this->input->post('porcentaje_avance'),
				'porcentaje_faltante' => $this->input->post('porcentaje_faltante'),
            );
            
            $resumen_mantencion_id = $this->Resumen_mantencion_model->add_resumen_mantencion($params);
            redirect('resumen_mantencion/index');
        }
        else
        {
			$this->load->model('Mantencion_faena_model');
			$data['all_mantencion_faena'] = $this->Mantencion_faena_model->get_all_mantencion_faena();
            
            $data['_view'] = 'resumen_mantencion/add';
            $this->load->view('layouts/main',$data);
        }
    }  

    /*
     * Editing a resumen_mantencion
     */
    function edit($id_mantencion_faena)
    {   
        // check if the resumen_mantencion exists before trying to edit it
        $data['resumen_mantencion'] = $this->Resumen_mantencion_model->get_resumen_mantencion($id_mantencion_faena);
        
        if(isset($data['resumen_mantencion']['id_mantencion_faena']))
        {
            $this->load->library('form_validation');

			$this->form_validation->set_rules('id_mantencion','Id Mantencion','required|integer');
			$this->form_validation->set_rules('fecha_inicio','Fecha Inicio','required');
			$this->form_validation->set_rules('fecha_termino','Fecha Termino','required');
			$this->form_validation->set_rules('horas_proyecto','Horas Proyecto','required|numeric');
			$this->form_validation->set_rules('horas_muerta','Horas Muerta','required|numeric');
			$this->form_validation->set_rules('porcentaje_avance','Porcentaje Avance','required|numeric');
			$this->form_validation->set_rules('porcentaje_faltante','Porcentaje Faltante','required|numeric');
		
			if($this->form_validation->run())     
            {   
                $params = array(
					'id_mantencion' => $this->input->post('id_mantencion'),
					'fecha_inicio' => $this->input->post('fecha_inicio'),
					'fecha_termino' => $this->input->post('fecha_termino'),
					'horas_proyecto' => $this->input->post('horas_proyecto'),
					'horas_muerta' => $this->input->post('horas_muerta'),
					'porcentaje_avance' => $this->input->post('porcentaje_avance'),
					'porcentaje_faltante' => $this->input->post('porcentaje_faltante'),
                );

                $this->Resumen_mantencion_model->update_resumen_mantencion($id_mantencion_faena,$params);            
                redirect('resumen_mantencion/index');
            }
            else
            {
				$this->load->model('Mantencion_faena_model');
				$data['all_mantencion_faena'] = $this->Mantencion_faena_model->get_all_mantencion_faena();

                $data['_view'] = 'resumen_mantencion/edit';
                $this->load->view('layouts/main',$data);
            }
        }
        else
            show_error('The resumen_mantencion you are trying to edit does not exist.');
    } 

    /*
     * Deleting resumen_mantencion
     */
    function remove($id_mantencion_faena)
    {
        $resumen_mantencion = $this->Resumen_mantencion_model->get_resumen_mantencion($id_mantencion_faena);

        // check if the resumen_mantencion exists before trying to delete it
        if(isset($resumen_mantencion['id_mantencion_faena']))
        {
            $this->Resumen_mantencion_model->delete_resumen_mantencion($id_mantencion_faena);
            redirect('resumen_mantencion/index');
        }
        else
            show_error('The resumen_mantencion you are trying to delete does not exist.');
    }
    
    /*
     * Autor: Egonzalez
     */
    function view($id_mantencion_faena)
    {
        $params['limit'] = RECORDS_PER_PAGE; 
        $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;
        //$config['total_rows'] = $this->Resumen_mantencion_model->get_all_view_mantencion();
        
        $config = $this->config->item('pagination');
        $this->pagination->initialize($config);

        $data['id_mantencion_faena'] = $id_mantencion_faena;
        
        $data['resumen_mantencion_2'] = $this->Resumen_mantencion_model->get_all_view_mantencion($id_mantencion_faena);
        /*Desmontaje    : 10-01-2021*/
        $data['resumen_componente_desmontaje'] = $this->Resumen_mantencion_model->get_all_view_mantencion_componentes_desmontaje($id_mantencion_faena);
        /*Montaje       : 11-01-2021*/
        $data['resumen_componente_montaje'] = $this->Resumen_mantencion_model->get_all_view_mantencion_componentes_montaje($id_mantencion_faena);
        
        /*Me falta modificar para el grafico*/
        
        $data['resumen_turno'] = $this->Resumen_mantencion_model->get_all_view_mantencion_turnos($id_mantencion_faena);
        $data['resumen_turno2'] = $this->Resumen_mantencion_model->get_all_view_mantencion_turnos2($id_mantencion_faena);
        
        
        /*Arreglado Turno Completo : 11-01-2021*/
        $data['resumen_turno_completo'] = $this->Resumen_mantencion_model->get_all_view_mantencion_turnos_completo($id_mantencion_faena);
        
        $data['resumen_avance'] = $this->Resumen_mantencion_model->get_all_view_mantencion_detalle_avance($id_mantencion_faena);
        /*12-01-2021: Ultimo Turno */
        $data['ultimo_turno'] = $this->Resumen_mantencion_model->get_all_view_ultimo_turno($id_mantencion_faena);
         
        
        // echo "Colocar Resumen del Proyecto en F(Id_Mantencion)"."Este es el proyecto: ".$id_mantencion_faena;
        
        $data['_view'] = 'resumen_mantencion/index';
        $this->load->view('layouts/main',$data);
    }
    
    
    
    
    /*
     * Deleting resumen_mantencion
     */
    function extract_files_mantenciones($id_mantencion_faena)
    {
    
        $data = $this->Resumen_mantencion_model->get_all_view_mantencion_detalle_excel($id_mantencion_faena);

        $filename = 'Myfaena_al_'.date('Ymd').'.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
 
        // file creation
        $file = fopen('php://output', 'w');
 
        $header = array("id_registro_avance","nombre_mantencion","fecha_inicio","fecha_termino","Id_Turno","nombre_actividad","fecha_ingreso_avance","hora_trabajo","hora_fin","horas_actividad","nombre_faena","nombre_equipo","nombre_real","nombre_pieza_fictisia","nombre_categoria","comentario_trabajo","cantidad_piezas_desmontar_real","cantidad_piezas_desmontar_real");
        fputcsv($file, $header);
 
        foreach ($data as $line){
            
            fputcsv($file,array($line['id_registro_avance'],$line['nombre_mantencion'],$line['fecha_inicio'],$line['fecha_termino'],$line['Id_Turno'],$line['nombre_actividad'],$line['fecha_ingreso_avance'],$line['hora_trabajo'],$line['hora_fin'],$line['horas_actividad'],$line['nombre_faena'],$line['nombre_equipo'],$line['nombre_real'],$line['nombre_pieza_fictisia'],$line['nombre_categoria'],$line['comentario_trabajo'],$line['cantidad_piezas_desmontar_real'],$line['cantidad_piezas_desmontar_real']));
        }
 
        fclose($file);
        exit;

        }
    
}
