<?php

class Api extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    $this->load->model('Api_model'); 
  } 
 
  public function login()
  { 
    //header('Content-Type: application/json');

    $input = $request->getParsedBody();

            return "request: " . $input; 
 


   /* $login = array(
      'email' => $this->input->post('email'),
      'password' => $this->input->post('password'),  //md5($this->input->post('password')),
      //'device_token'=>$this->input->post('device_token')
    );
    if ($login['email'] == "") {
      $temp["response_code"] = "0";
      $temp["message"] = "Enter Data";
      $temp["status"] = "failure";
      $temp["data"] = $login;
      echo json_encode($temp);
    } else {
      $temp = array();
      $data = $this->Api_model->login_user($login['email'], $login['password']);
      if (!empty($data)) {
        $temp["response_code"] = "1";
        $temp["message"] = "user login success";
        $temp["status"] = "success";
        $temp["id_usuario"] = $data['id_usuario'];
        //   $temp["payment_status"]=$data['pstatus'];
        $temp["user_token"] = md5(uniqid(rand(), true));
        $temp["data"] = $login;
        echo json_encode($temp);
        //$this->db->where(array("email" => $login['email'], "password" => $login['password']));
        //$this->db->update('user', array('device_token' => $login['device_token']));
      } else {
        $temp["response_code"] = "0";
        $temp["message"] = "user login failure";
        $temp["status"] = "failure";
        $temp["id_usuario"] = "";
        $temp["user_token"] = md5(uniqid(rand(), true));
        $temp["data"] = $login;
        echo json_encode($temp);
     */
  } 


  function count_actividad()
  { 
    $data['total_rows'] = $this->Api_model->get_all_actividad_count();
    echo json_encode($data);
  } 

  function list_actividad()
  { 
    $data['actividad'] = $this->Api_model->get_all_actividad();
    echo json_encode($data);
  } 


}
