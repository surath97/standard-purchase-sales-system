<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Home extends MY_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('common_model');
		$this->load->model('Expencesss_chart_model');
		$this->load->model('Income_chart_model');
		$this->from = '2000-01-01';
        $this->to = date('Y-m-d');
	}

	public function index()
	{
		$year = date("Y");
		$month = date("m");
		$year2 = $year + 1;

		if ($month >= 4) {
			$year = date("Y");
			$year2 = $year + 1;
		} else {
			$year = date("Y");
			$year2 = $year;
			$year = $year - 1;
		}



		// $data['data1'] = $this->common_model->getDashData1($year, $year2);
		// $data['data2'] = $this->common_model->getMonthlyIncome($year, $year2);
		// $data['data3'] = $this->common_model->getMonthlyExpence($year, $year2);
		// $data['data4'] = $this->common_model->getMonthlyExpenses($year, $year2);
		$data['year'] = $year;
		$data['year2'] = $year2;

		$this->load->view('template/header', $data);
		$this->load->view('template/navigation');
		$this->load->view('dashbord');
		$this->load->view('template/footer');
	}

	function submitForm()
	{

		// $data = print_r($this->input->post(), true);
        // echo '<pre>';
        // echo $data;
        // echo '</pre>';
        // exit();

		$from = $this->input->post('from_md_txt');
		$to = $this->input->post('to_md_txt');
		$year = $this->input->post("year_md_txt");

		if ($year == "this") {

			$this->Dashboard();
		}
		if ($year == "last") {
			$year = ((float)date("Y")) - 1;
			$year2 = $year + 1;

			$this->Dashboard($year);
		}
	}

	public function Dashboard($yearNew = "")
	{
		// $this->load->model("Average_cost_model");
        // $this->Average_cost_model->get_report();


		if(empty($yearNew)){
			$yearNew=date("Y");
		}

		$monthFY=$this->common_model->get_financial_year();
		$month=date("m");
		$year2=$yearNew+1;

		if($monthFY=="1"){
			if(empty($yearNew)){
				$yearNew=date("Y");
			}
			$year2=$yearNew;
			if(($monthFY-1)<=0){
				$month2 =   12;
			}else{
				$month2 =   ($monthFY-1);
			}
		}else{
			if($month>=$monthFY){

				if(empty($yearNew)){
					$yearNew=date("Y");
				}
				$year2=$yearNew+1;
			}else{

				if(empty($yearNew)){
					$yearNew=date("Y");
				}
				$year2=$yearNew;
				$yearNew=$yearNew-1;
			}
			if(($monthFY-1)<=0){
				$month2 =   12;
			}else{
				$month2 =   ($monthFY-1);
			}
		}
		$yearNew1   =   $yearNew."-".str_pad($monthFY,2,"0",STR_PAD_LEFT)."-01";
		$yearNew2   =   $year2."-".str_pad($month2,2,"0",STR_PAD_LEFT)."-31";

		$data['data1']=$this->common_model->getDashData1($yearNew1,$yearNew2);
		$data['data2']=$this->common_model->getMonthlyIncome($yearNew1,$yearNew2);
		$data['data3']=$this->common_model->getMonthlyExpence($yearNew1,$yearNew2);
		$data['data4']=$this->common_model->getMonthlyExpenses($yearNew1,$yearNew2);

		$data['year']=$yearNew;
		$data['year2']=$year2;

		$data['finyear1']=$yearNew1;
		$data['finyear2']=$yearNew2;
		$data['year_md_txt']=$this->input->post("year_md_txt");

		// $data = print_r($data, true);
		// echo '<pre>';
		// echo $data;
		// echo '</pre>';
		// exit();

		$this->load->view('template/header', $data);
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/dashbord');
		$this->load->view('template/footer');
	}

	public function Sales()
	{

		$this->load->view('template/header');
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/sales');
		$this->load->view('template/footer');
	}

	public function Inventory()
	{

		$this->load->view('template/header');
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/inventory');
		$this->load->view('template/footer');
	}
	public function Purchasing()
	{

		$this->load->view('template/header');
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/purchasing');
		$this->load->view('template/footer');
	}
	public function Accounting()
	{

		$this->load->view('template/header');
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/accounting');
		$this->load->view('template/footer');
	}
	public function Expenses_old()
	{

		$this->load->view('template/header');
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/expenses');
		$this->load->view('template/footer');
	}
	
	public function Expenses()
	{
		$data['from'] = $this->from;
        $data['to'] = $this->to;
        $data['dates'] = 'All';

		$data['from2'] = $this->from;
        $data['to2'] = $this->to;
        $data['dates2'] = 'All';

		$data['from3'] = $this->from;
        $data['to3'] = $this->to;
        $data['dates3'] = 'All';

		$data['from4'] = $this->from;
        $data['to4'] = $this->to;
        $data['dates4'] = 'All';


		$this->load->view('template/header',$data);
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/expenses');
		$this->load->view('template/footer');
	}
	
	public function Income()
	{
		$data['from'] = $this->from;
        $data['to'] = $this->to;
        $data['dates'] = 'All';

		$data['from2'] = $this->from;
        $data['to2'] = $this->to;
        $data['dates2'] = 'All';

		$data['from3'] = $this->from;
        $data['to3'] = $this->to;
        $data['dates3'] = 'All';

		$data['from4'] = $this->from;
        $data['to4'] = $this->to;
        $data['dates4'] = 'All';


		$this->load->view('template/header',$data);
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/income');
		$this->load->view('template/footer');
	}
	public function Bank()
	{

		$this->load->view('template/header');
		$this->load->view('template/navigation');
		$this->load->view('HomePanel/bank');
		$this->load->view('template/footer');
	}

	function getchartdata(){
        $result =   $this->Expencesss_chart_model->getchartdata();

        echo json_encode($result);
    }
	
	function get_customer_expencess_total(){
        $result =   $this->Expencesss_chart_model->get_customer_expencess_total();

        echo json_encode($result);
    }
	
	function get_shipment_expencess_total(){
        $result =   $this->Expencesss_chart_model->get_shipment_expencess_total();

        echo json_encode($result);
    }
	
	function get_rep_expencess_total(){
        $result =   $this->Expencesss_chart_model->get_rep_expencess_total();

        echo json_encode($result);
    }
	function get_class_expencess_total(){
        $result =   $this->Expencesss_chart_model->get_class_expencess_total();

        echo json_encode($result);
    }

	function get_site_expencess_total(){
        $result =   $this->Expencesss_chart_model->get_site_expencess_total();

        echo json_encode($result);
    }

	//---------------get income data-------------------------------------


	function getchartdata_income(){
        $result =   $this->Income_chart_model->getchartdata_income();

        echo json_encode($result);
    }
	
	function get_customer_income_total(){
        $result =   $this->Income_chart_model->get_customer_income_total();

        echo json_encode($result);
    }
	
	function get_shipment_income_total(){
        $result =   $this->Income_chart_model->get_shipment_income_total();

        echo json_encode($result);
    }
	
	function get_rep_income_total(){
        $result =   $this->Income_chart_model->get_rep_income_total();

        echo json_encode($result);
    }
	function get_class_income_total(){
        $result =   $this->Income_chart_model->get_class_income_total();

        echo json_encode($result);
    }

	function get_site_income_total(){
        $result =   $this->Income_chart_model->get_site_income_total();

        echo json_encode($result);
    }
}
