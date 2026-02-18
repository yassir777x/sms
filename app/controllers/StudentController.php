<?php
require_once "../core/Database.php";
Session::init() ; 
require_once "../app/models/StudentModel.php" ;
class StudentController {
    private $student_model ;
    public function __construct()
    {
        $this->student_model = new StudentModel() ;
    }

    public function dashboard() {
        $this->goToAuth() ;
        echo "<pre>" ;
            print_r($_SESSION) ;
        echo "</pre>";
    }

    public function goToAuth()
    {
        if (!Session::has('user_id') || Session::get('role') !== 'student') {
            header("Location: index.php?controller=auth&action=show");
            exit;
        }
    }

}