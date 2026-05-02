<?php

class Bitacora_mantencion extends CI_Controller{
  function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->model('Bitacora_mantencion_model');
    if($this->session->userdata('logged_in') !== TRUE){
      redirect('Auth/login'); 
    }
  } 

    /*
     * Listing of bitacora_mantencion
     */
    function index()
    {
      $params['limit'] = RECORDS_PER_PAGE; 
      $params['offset'] = ($this->input->get('per_page')) ? $this->input->get('per_page') : 0;

      $config = $this->config->item('pagination');
      $config['base_url'] = site_url('bitacora_mantencion/index?');
      $config['total_rows'] = $this->Bitacora_mantencion_model->get_all_bitacora_mantencion_count();
      $this->pagination->initialize($config);

      $data['bitacora_mantencion'] = $this->Bitacora_mantencion_model->get_all_bitacora_mantencion($params);

      $data['_view'] = 'bitacora_mantencion/index';
      $this->load->view('layouts/main',$data);
    }

    /*
     * Adding a new bitacora_mantencion
     */
    function add()
    {   
      $this->load->library('form_validation');

      $this->form_validation->set_rules('fecha_proceso','Fecha Proceso','required');
      $this->form_validation->set_rules('fecha_trabajo','Fecha Trabajo','required');
      $this->form_validation->set_rules('hora_trabajo','Hora Trabajo','required');
      $this->form_validation->set_rules('cantidad_piezas_desmontar_real','Cantidad Piezas Desmontar Real','integer');
      $this->form_validation->set_rules('cantidad_piezas_montar_real','Cantidad Piezas Montar Real','integer');
      $this->form_validation->set_rules('comentario_trabajo','Comentario Trabajo','required|max_length[120]');

      if($this->form_validation->run()) 
      {   
        $params = array(
          'id_configequipo_mantencion' => $this->input->post('id_configequipo_mantencion'),
          'id_responsable' => $this->input->post('id_responsable'),
          'id_actividad' => $this->input->post('id_actividad'),
          'idconfig_turno_mantencion' => $this->input->post('idconfig_turno_mantencion'),
          'fecha_proceso' => $this->input->post('fecha_proceso'),
          'fecha_trabajo' => $this->input->post('fecha_trabajo'),
          'hora_trabajo' => $this->input->post('hora_trabajo'),
          'cantidad_piezas_desmontar_real' => $this->input->post('cantidad_piezas_desmontar_real'),
          'cantidad_piezas_montar_real' => $this->input->post('cantidad_piezas_montar_real'),
          'comentario_trabajo' => $this->input->post('comentario_trabajo'),
          'id_mantencion' => $this->input->post('id_mantencion'),
          'id_usuario' => $this->session->userdata('id_usuario'),
        );

        $bitacora_mantencion_id = $this->Bitacora_mantencion_model->add_bitacora_mantencion($params);
        redirect('bitacora_mantencion/index');
      }
      else
      {
       $this->load->model('Config_equipo_mantencion_model');
       $data['all_config_equipo_mantencion'] = $this->Config_equipo_mantencion_model->get_all_config_equipo_mantencion();

       $this->load->model('Responsable_model');
       $data['all_responsable'] = $this->Responsable_model->get_all_responsable();

       $this->load->model('Actividad_model');
       $data['all_actividad'] = $this->Actividad_model->get_all_actividad();

       $this->load->model('Config_turno_mantencion_model');
       $data['all_config_turno_mantencion'] = $this->Config_turno_mantencion_model->get_all_config_turno_mantencion();

       $data['_view'] = 'bitacora_mantencion/add';
       $this->load->view('layouts/main',$data);
     }
   }  

    /*
     * Editing a bitacora_mantencion
     */
    function edit($id_mantencion_faena, $id_folio)
    {   
        // check if the bitacora_mantencion exists before trying to edit it
      $data['bitacora_mantencion'] = $this->Bitacora_mantencion_model->get_bitacora_mantencion($id_folio);

      $data['id_mantencion_faena'] = $id_mantencion_faena;

      if(isset($data['bitacora_mantencion']['id_folio']))
      {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('hora_trabajo','Hora Trabajo','required');
        $this->form_validation->set_rules('hora_fin','Hora Trabajo','required');
        $this->form_validation->set_rules('cantidad_piezas_desmontar_real','Cantidad Piezas Desmontar Real','integer');
        $this->form_validation->set_rules('cantidad_piezas_montar_real','Cantidad Piezas Montar Real','integer');
        $this->form_validation->set_rules('comentario_trabajo','Comentario Trabajo','required|max_length[120]');

        if($this->form_validation->run())     
        {   

          $id_actividad = $this->input->post('id_actividad');

          if($id_actividad == '107' || $id_actividad == '110') 
          {
            $cantidad_piezas_desmontar_real = $this->input->post('cantidad_piezas_desmontar_real');
            $cantidad_piezas_montar_real = $this->input->post('cantidad_piezas_montar_real');

            if($cantidad_piezas_desmontar_real == '' || $cantidad_piezas_desmontar_real == '0') $cantidad_piezas_desmontar_real=-1;
            if($cantidad_piezas_montar_real == '' || $cantidad_piezas_montar_real == '0') $cantidad_piezas_montar_real=-1;
              

            $params = array(
             'id_configequipo_mantencion' => $this->input->post('id_configequipo_mantencion'),
             'id_responsable' => $this->input->post('id_responsable'),
             'id_actividad' => $this->input->post('id_actividad'),
             'idconfig_turno_mantencion' => $this->input->post('idconfig_turno_mantencion'),
             'hora_trabajo' => $this->input->post('hora_trabajo'),
             'hora_fin' => $this->input->post('hora_fin'),
             'cantidad_piezas_desmontar_real' => $cantidad_piezas_desmontar_real,
             'cantidad_piezas_montar_real' => $cantidad_piezas_montar_real,
             'comentario_trabajo' => $this->input->post('comentario_trabajo'),
             'id_usuario' => $this->session->userdata('id_usuario'),
            );
          } else {
            $params = array(
             'id_configequipo_mantencion' => $this->input->post('id_configequipo_mantencion'),
             'id_responsable' => $this->input->post('id_responsable'),
             'id_actividad' => $this->input->post('id_actividad'),
             'idconfig_turno_mantencion' => $this->input->post('idconfig_turno_mantencion'),
             'hora_trabajo' => $this->input->post('hora_trabajo'),
             'hora_fin' => $this->input->post('hora_fin'),
             'cantidad_piezas_desmontar_real' => '-1',
             'cantidad_piezas_montar_real' => '-1',
             'comentario_trabajo' => $this->input->post('comentario_trabajo'),
             'id_usuario' => $this->session->userdata('id_usuario'),
            );
          }
          

          $this->Bitacora_mantencion_model->update_bitacora_mantencion($id_folio,$params);            
                //redirect('bitacora_mantencion/index');
          redirect('resumen_mantencion/view/'.$id_mantencion_faena);
                //redirect($_SERVER['HTTP_REFERER']);
        }
        else
        {
          $this->load->model('Config_equipo_mantencion_model');
				$data['all_config_equipo_mantencion'] = $this->Config_equipo_mantencion_model->get_all_config_equipo_mantencion_bitacora($id_mantencion_faena);  //$this->Config_equipo_mantencion_model->get_all_config_equipo_mantencion();

				$this->load->model('Responsable_model');
				$data['all_responsable'] = $this->Responsable_model->get_all_responsable();

				$this->load->model('Actividad_model');
				$data['all_actividad'] = $this->Actividad_model->get_all_actividad();

				// $this->load->model('Herramienta_model');
				// $data['all_herramienta'] = $this->Herramienta_model->get_all_herramienta();

				$this->load->model('Config_turno_mantencion_model');
				$data['all_config_turno_mantencion'] = $this->Config_turno_mantencion_model->get_all_config_turno_bitacora($id_mantencion_faena);  //$this->Config_turno_mantencion_model->get_all_config_turno_mantencion();

        $data['_view'] = 'bitacora_mantencion/edit';
        $this->load->view('layouts/main',$data);
      }
    }
    else
      show_error('The bitacora_mantencion you are trying to edit does not exist.');
  } 

    /*
     * Deleting bitacora_mantencion
     */
    function remove($id_folio)
    {
      $bitacora_mantencion = $this->Bitacora_mantencion_model->get_bitacora_mantencion($id_folio);

        // check if the bitacora_mantencion exists before trying to delete it
      if(isset($bitacora_mantencion['id_folio']))
      {
        $this->Bitacora_mantencion_model->delete_bitacora_mantencion($id_folio);
        redirect('bitacora_mantencion/index');
      }
      else
        show_error('The bitacora_mantencion you are trying to delete does not exist.');
    }

    function remove_dashboard($id_mantencion_faena,$id_folio)
    {
      $bitacora_mantencion = $this->Bitacora_mantencion_model->get_bitacora_mantencion($id_folio);

        // check if the bitacora_mantencion exists before trying to delete it
      if(isset($bitacora_mantencion['id_folio']))
      {
        $this->Bitacora_mantencion_model->delete_bitacora_mantencion($id_folio);
        redirect('resumen_mantencion/view/'.$id_mantencion_faena);
      }
      else
        show_error('The bitacora_mantencion you are trying to delete does not exist.');
    }



    /*
     * registro a new bitacora_mantencion
     */
    function registro($id_folio)
    {
      $data['id_folio'] = $id_folio;

      $this->load->library('form_validation');

        //$this->form_validation->set_rules('fecha_proceso','Fecha Proceso','required');
      $this->form_validation->set_rules('hora_trabajo','Hora Inicio','required');
      $this->form_validation->set_rules('hora_fin','Hora Fin','required');
        //$this->form_validation->set_rules('cantidad_piezas_desmontar_real','Cantidad Piezas Desmontar Real','integer');
        //$this->form_validation->set_rules('cantidad_piezas_montar_real','Cantidad Piezas Montar Real','integer');
      $this->form_validation->set_rules('comentario_trabajo','Comentario Trabajo','required|max_length[255]');

      if($this->form_validation->run()) {

        $fecha_trabajo = explode(" ", $this->input->post('fecha_trabajo')); 
        $fecha_trabajo_split = explode("-", $fecha_trabajo[0]);  

        $id_actividad = $this->input->post('id_actividad');

        if($id_actividad == '107' || $id_actividad == '110') {

          foreach($this->input->post() as $key => $val)
          {
            $item = explode("_", $key);

            if(($item[0]=="equipo") || ($item[0]=="equipob")) {
              $montar = ($this->input->post('equipoh_'.$item[1]) == "-1") ? "-1" : $this->input->post('equipo_'.$item[1]); 
              $botada = ($this->input->post('equipohb_'.$item[1]) == "-1") ? "-1" : $this->input->post('equipob_'.$item[1]);

              $params = array(
                            'id_configequipo_mantencion' => $item[1],   //$this->input->post('idconfig_turno_mantencion'),
                            'id_responsable' => $this->input->post('id_responsable'),
                            'id_actividad' => $this->input->post('id_actividad'),
                            'idconfig_turno_mantencion' => $this->input->post('idconfig_turno_mantencion'),
                            //'fecha_proceso' => 
                            //'fecha_trabajo' => $fecha_trabajo_split[2].'-'.$fecha_trabajo_split[1].'-'.$fecha_trabajo_split[0],
                            //'hora_trabajo' => $fecha_trabajo[1],
                            'hora_trabajo' => $this->input->post('hora_trabajo'),
                            'hora_fin' => $this->input->post('hora_fin'),
                            'comentario_trabajo' => $this->input->post('comentario_trabajo'),
                            'cantidad_piezas_desmontar_real' => $botada,
                            'cantidad_piezas_montar_real' => $montar,
                            'id_categoria' => $this->input->post('id_categoria'),
                            'id_mantencion' => $id_folio,
                            'id_usuario' => $this->session->userdata('id_usuario'),
                          ); 

              $bitacora_mantencion_id = $this->Bitacora_mantencion_model->add_bitacora_mantencion($params);
            } 
          }

        } else {

          foreach($this->input->post() as $key => $val)
          {
            $item = explode("_", $key); 

            if($item[0]=="equipo") {
              $params = array(
                            'id_configequipo_mantencion' => $item[1],   //$this->input->post('idconfig_turno_mantencion'),
                            'id_responsable' => $this->input->post('id_responsable'),
                            'id_actividad' => $this->input->post('id_actividad'),
                            'idconfig_turno_mantencion' => $this->input->post('idconfig_turno_mantencion'),
                            //'fecha_proceso' => 
                            //'fecha_trabajo' => $fecha_trabajo_split[2].'-'.$fecha_trabajo_split[1].'-'.$fecha_trabajo_split[0],
                            'hora_trabajo' => $this->input->post('hora_trabajo'),
                            'hora_fin' => $this->input->post('hora_fin'),
                            'comentario_trabajo' => $this->input->post('comentario_trabajo'),
                            'cantidad_piezas_desmontar_real' => '-1',
                            'cantidad_piezas_montar_real' => '-1',
                            'id_categoria' => $this->input->post('id_categoria'),
                            'id_mantencion' => $id_folio,
                            'id_usuario' => $this->session->userdata('id_usuario'),
                          ); 

              $bitacora_mantencion_id = $this->Bitacora_mantencion_model->add_bitacora_mantencion($params);
              break;
              echo '<script>alert("Creado correctamente");</script>';

            } 
          }
          
/*
                $params = array(
                    'id_configequipo_mantencion' => $this->input->post('idconfig_turno_mantencion'),
                    'id_responsable' => $this->input->post('id_responsable'),
                    'id_actividad' => $this->input->post('id_actividad'),
                    'idconfig_turno_mantencion' => $this->input->post('idconfig_turno_mantencion'),
                    //'fecha_proceso' => date_time_set()
                    //'fecha_trabajo' => $fecha_trabajo_split[2].'-'.$fecha_trabajo_split[1].'-'.$fecha_trabajo_split[0],
                    'hora_trabajo' => $this->input->post('hora_trabajo'), //$fecha_trabajo[1],
                    'hora_fin' => $this->input->post('hora_fin'),
                    'comentario_trabajo' => $this->input->post('comentario_trabajo'),
                    //'cantidad_piezas_desmontar_real' => $item[1],
                    //'cantidad_piezas_montar_real' => $item[1],
                    'id_categoria' => $this->input->post('id_categoria'),
                );

                $bitacora_mantencion_id = $this->Bitacora_mantencion_model->add_bitacora_mantencion($params);*/

              }

              //redirect('bitacora_mantencion/index');
              // echo '<script>alert("Region already added");</script>';
              redirect('bitacora_mantencion/registro/'.$id_folio);
              
        }
        else
        {  
          $data['bitacora_hora_fin'] = $this->Bitacora_mantencion_model->get_hora_fin_bitacora_mantencion($id_folio); 

          $this->load->model('Config_turno_mantencion_model');
          $data['all_config_turno_mantencion'] = $this->Config_turno_mantencion_model->get_all_config_turno_bitacora($id_folio);

          $this->load->model('Responsable_model');
          $data['all_responsable'] = $this->Responsable_model->get_all_responsable();

          $this->load->model('Actividad_model');
          $data['all_actividad'] = $this->Actividad_model->get_all_actividad();

          $this->load->model('Categoria_model');
          $data['all_categoria'] = $this->Categoria_model->get_all_categoria();

          $this->load->model('Config_equipo_mantencion_model');
          $data['all_config_equipo_mantencion'] = $this->Config_equipo_mantencion_model->get_all_config_equipo_mantencion_bitacora($id_folio); 

          $data['_view'] = 'bitacora_mantencion/registro';
          $this->load->view('layouts/main',$data);
        }

      } 

    }
