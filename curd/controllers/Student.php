<?php
class Student extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Student_model');
        $this->load->helper('url');
    }

    public function index(){
        $data['students']=$this->Student_model->get_all();
        $this->load->view('student_list',$data);
    }

    public function create(){ $this->load->view('student_add'); }

    public function store(){
        $data=[
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'phone'=>$this->input->post('phone')
        ];
        $this->Student_model->insert($data);
        redirect('student');
    }

    public function edit($id){
        $data['student']=$this->Student_model->get_by_id($id);
        $this->load->view('student_edit',$data);
    }

    public function update($id){
        $data=[
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'phone'=>$this->input->post('phone')
        ];
        $this->Student_model->update($id,$data);
        redirect('student');
    }

    public function delete($id){
        $this->Student_model->delete($id);
        redirect('student');
    }
}
