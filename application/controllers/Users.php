<?php
class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Users_Model");
    }

    public function index(){
        $this->load->view("Users_view");
    }
    public function save(){
        //echo"Kayıt Formu İşlemi";
        //echo"<br>";
        //echo" Form Name: ".$this-> input->post("name");
        //echo"<br>";
        //echo"<br>";
        //echo" Form Surname: ".$this-> input->post("surname");
        //echo"<br>";
        //echo" Form E-Mail: ".$this-> input->post("email");
        //echo"<br>";
        //echo" Form  Password: ".$this-> input->post("password");
        $data = array(
            "name"    => $this->input->post("name"),
            "surname" => $this->input->post("surname"),
            "email"   => $this->input->post("email"),
            "password"=> $this->input->post("password")
        ); 

       // print_r($data);

        $insert = $this->Users_Model-> add($data);
        if($insert)
        {
            echo"Kayıt Başarılı";
        }else 
        {    
            echo"Kayıt Başarısız";
        }

    }
}

?>