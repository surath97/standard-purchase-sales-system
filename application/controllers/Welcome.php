<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */

	function __construct(){

		parent::__construct();
		$this->load->model('common_model');
		$this->load->model('User_diagnosis_model');
	}

	
	public function index(){

		// $result = $this->db->query("SELECT * FROM useracc")->result();


		if ($this->session->userdata('user')) {
            $this->dashbord();
        } else {

            $data['logged_users'] = $this->User_diagnosis_model->loaduserList();
            $this->load->view('template/login_pageNew',$data);
        }

	}

	public function newLogin(){

        $this->load->view('template/login_pageNew');
    }

	public function login(){

        $this->load->library('form_validation');

        $this->form_validation->set_rules('username', 'User Name', 'required');
        $this->form_validation->set_rules('password', ' Password', 'required');

        if ($this->form_validation->run()) {

            $user_name = $this->input->post('username');
            $password = $this->input->post('password');

            $result = $this->common_model->check_user($user_name, $password);

            $this->load->model("Security_model");


            if ($result) {
            
                $_SESSION['time'] = time();
                $result2 = $this->common_model->validate_user($user_name);

                if ($result2 or $user_name == 'super admin') {

                    $this->common_model->login_log($user_name);
                    $this->Security_model->set_login_time($user_name);

                    if (!empty($_SESSION['new'])) {
                        $url_new    =   $_SESSION['new'];
                        $_SESSION['new'] = "";
                        redirect($url_new);
                    } else {
                        $this->dashbord();
                    }

                } else {
                    $this->session->set_flashdata('message', 'user_already_logged');
                    $this->index();
                }
            
            } else {
                $this->session->set_flashdata('message', 'invalied_user');
                $this->index();
            }
        
        } else {
            $this->index();
        }
    }


    function dashbord(){

        redirect('home');
    }


    function logout(){

        $sess_array = $this->session->userdata('session_user_data');


        $this->load->model("Security_model");

        $username    =    $_SESSION['session_user_data']['userName'];

        $this->Security_model->remove_login_time($username);

        if (isset($sess_array)) {
            $this->session->unset_userdata('session_user_data');
        }
        if (isset($_SESSION['auth_admin'])) {
            unset($_SESSION['auth_admin']);
        }
        if (isset($_SESSION['auth_ip'])) {
            unset($_SESSION['auth_ip']);
        }
        if (isset($_SESSION['auth_con'])) {
            unset($_SESSION['auth_con']);
        }
        if (isset($_SESSION['auth_con2'])) {
            unset($_SESSION['auth_con2']);
        }
        $this->index();
    }


}
