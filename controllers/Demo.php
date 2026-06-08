<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Demo extends CI_Controller
{
	public function __construct() {
		parent::__construct();
		 $this->load->model('Demo_model');
    }
	
	public function index(){
		$this->load->view('demo/demo');
	}
	
	public function addcategory(){
		
		$this->form_validation->set_rules('catcode','Category Code','trim|required|xss_clean');
		$this->form_validation->set_rules('catdesg','Category Designation','trim|required|xss_clean');
		$this->form_validation->set_rules('catname','Category Name','trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			
			echo validation_errors();
		} else
		{
			$catcode=$this->input->post('catcode');
			$catdesg=$this->input->post('catdesg');
			$catname=$this->input->post('catname');
			
			$data=array('catcode'=>$catcode,'catdesg'=>$catdesg,'catname'=>$catname);
			$res=$this->Demo_model->addcategory($data);
			
			echo json_encode($res);
		}
		
	}
	public function additem(){
		
		$this->form_validation->set_rules('itemcode','Item Code','trim|required|xss_clean');
		$this->form_validation->set_rules('itemname','Item Name','trim|required|xss_clean');
		$this->form_validation->set_rules('catname','Category Name','trim|required|xss_clean');
		if($this->form_validation->run()==FALSE){
			
			echo validation_errors();
		} else
		{
			$itemcode=$this->input->post('itemcode');
			$itemname=$this->input->post('itemname');
			$catname=$this->input->post('catname');
			
			$data=array('itemcode'=>$itemcode,'itemname'=>$itemname,'catname'=>$catname);
			$res=$this->Demo_model->additem($data);
			
			echo json_encode($res);
		}
		
	}
	public function update(){
		
		$tab=$this->input->post('tab');
		
		if($tab=='category')
		{
		$this->form_validation->set_rules('newcode','Category Code','trim|required|xss_clean');
		$this->form_validation->set_rules('newdesg','Category Designation','trim|required|xss_clean');
		$this->form_validation->set_rules('newname','Category Name','trim|required|xss_clean');
			if($this->form_validation->run()==FALSE)
			{
				echo validation_errors();
			}
			else{
				$catcode=$this->input->post('catcode');
				$catdesg=$this->input->post('catdesg');
				$catname=$this->input->post('catname');	
				$a=$this->input->post('newcode');
				$b=$this->input->post('newdesg');
				$c=$this->input->post('newname');
				$res=$this->Demo_model->update($catcode,$catdesg,$catname,$a,$b,$c,$tab);
			   echo json_encode($res);
			}
			
		}else{
			$this->form_validation->set_rules('newcode','Item Code','trim|required|xss_clean');
		$this->form_validation->set_rules('newdesg','Item Name','trim|required|xss_clean');
		$this->form_validation->set_rules('newname','Category Name','trim|required|xss_clean');
			if($this->form_validation->run()==FALSE)
			{
				echo validation_errors();
			}
			else{
				$itemcode=$this->input->post('itemcode');
				$itemname=$this->input->post('itemname');
				$catname=$this->input->post('catname');	
				$a=$this->input->post('newcode');
				$b=$this->input->post('newdesg');
				$c=$this->input->post('newname');
				$res=$this->Demo_model->update($itemcode,$itemname,$catname,$a,$b,$c,$tab);
			
			   echo json_encode($res);
			}
		}
		
		
		
	}
	public function del(){
		
		$tab=$this->input->post('tab');
		
		if($tab=='category')
		{
		
				$catcode=$this->input->post('catcode');
				$catdesg=$this->input->post('catdesg');
				$catname=$this->input->post('catname');	
				$res=$this->Demo_model->del($catcode,$catdesg,$catname,$tab);
			   echo json_encode($res);
			
			
		}else{
				$itemcode=$this->input->post('itemcode');
				$itemname=$this->input->post('itemname');
				$catname=$this->input->post('catname');	
				$res=$this->Demo_model->del($itemcode,$itemname,$catname,$tab);
			
			   echo json_encode($res);
			
		}
	}
	public function getcatlist(){
		 
		$res=$this->Demo_model->getcatlist();
		echo json_encode($res);
	}
	public function getitemlist(){
		 
		$res=$this->Demo_model->getitemlist();
		echo json_encode($res);
	}
}


?>