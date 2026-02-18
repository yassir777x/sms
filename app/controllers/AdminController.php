<?php
require_once "../core/Session.php";
Session::init();

require_once "../app/models/AdminModel.php";

class AdminController
{
    private $admin_model;
    public function __construct()
    {
        $this->admin_model = new AdminModel();
    }

    // TODO : DASHBOARD

    public function dashboard()
    {
        $this->goToAuth();
        $all_students = $this->admin_model->getAllStudents() ;
        $all_teachers = $this->admin_model->getAllTeachers() ;
        $all_classes = $this->admin_model->getAllClass() ;
        $all_subjects = $this->admin_model->getAllSubjects() ;
        require "../app/views/admin/dashboard.php";
    }

    // TODO : STUDENT 

    public function addstudent()
    {
        $this->goToAuth();
        $student_errors = Session::get('student_errors') ?? [];
        $student_old = Session::get('student_old') ?? [];
        Session::remove('student_errors');
        Session::remove('student_old');
        require "../app/views/admin/addstudent.php";
    }

    public function addStudentHandling()
    {
        $student_errors = [];
        $student_old = [];

        $student_name = $this->sanitize('name');
        $student_phone = $this->sanitize('tel');
        $student_address = $this->sanitize('address');
        $student_birthday = $this->sanitize('birthday');
        $student_gender = $this->sanitize('gender');
        $student_registration = $this->sanitize('registration');
        $student_subjects = $_POST['subjects'] ?? [];
        $student_email = $this->sanitize('email');
        $student_password = $this->sanitize('password');

        if (empty($student_name)) {
            $student_errors['name_error'] = 'name required';
        }
        $student_old['student name'] = $student_name;

        if (empty($student_phone)) {
            $student_errors['phone_error'] = 'phone required';
        } else if (!preg_match('/^\+?\d{1,4}?[\s.-]?\(?\d{1,4}?\)?[\s.-]?\d{1,4}[\s.-]?\d{1,9}$/', $student_phone)) {
            $student_errors['phone_error'] = 'Enter valid phone number';
        }
        $student_old['student tel'] = $student_phone;

        if (empty($student_address)) {
            $student_errors['address_error'] = 'address required';
        }
        $student_old['student address'] = $student_address;

        if (empty($student_birthday)) {
            $student_errors['birthday_error'] = 'birthday required';
        } else if (!$this->validateDate($student_birthday)) {
            $student_errors['birthday_error'] = 'Enter Valid Date';
        }
        $student_old['student birthday'] = $student_birthday;

        $gender = ['male', 'female'];

        if (empty($student_gender) || !in_array($student_gender, $gender)) {
            $student_errors['gender_error'] = 'Select Gender';
        }
        $student_old['student gender'] = $student_gender;

        if (empty($student_registration)) {
            $student_errors['registration_error'] = 'registration date required';
        } else if (!$this->validateDate($student_registration)) {
            $student_errors['registration_error'] = 'Enter Valid Date';
        }
        $student_old['registration date'] = $student_registration;


        $valid_subjects = array_column($this->admin_model->getAllSubjects(), 'subject_name');
        if (empty($student_subjects)) {
            $student_errors['subjects_error'] = 'Select At least 1 subject';
        } else {
            foreach ($student_subjects as $subject) {
                if (!in_array($subject, $valid_subjects)) {
                    $student_errors['subjects_error'] = 'Invalid value detected';
                }
            }
        }

        $student_old['student subjects'] = $student_subjects;


        if (empty($student_email)) {
            $student_errors['email_error'] = 'email required';
        } else if (!filter_var($student_email, FILTER_VALIDATE_EMAIL)) {
            $student_errors['email_error'] = 'Email invalid . pattern : example@ex.ex';
        }

        $student_old['student email'] = $student_email;

        if (empty($student_password)) {
            $student_errors['password_error'] = 'password required';
        } else if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*?&])[A-Za-z0-9@$!%*?&]{8,}$/', $student_password)) {
            $student_errors['password_error'] = 'Password must be at least 8 characters and include a lowercase, uppercase, number, and special character.';
        }

        $student_old['student password'] = $student_password;

        if (empty($student_errors['email_error'])) {
            $studentByEmail = $this->admin_model->getUserByEmail($student_email);
            if ($studentByEmail) {
                $student_errors['email_error'] = 'This Email Already Exist';
            }
        }
        if (empty($student_errors)) {
            $student_password_hash = password_hash($student_password, PASSWORD_DEFAULT);
            $student_data = [
                'name' => $student_name,
                'phone' => $student_phone,
                'address' => $student_address,
                'birthday' => $student_birthday,
                'gender' => $student_gender,
                'registration' => $student_registration,
                'subjects' => $student_subjects,
                'email' => $student_email,
                'password' => $student_password_hash
            ];
            $this->admin_model->addStudent($student_data);
            header("Location: index.php?controller=admin&action=allstudents");
            exit;
        } else if (!empty($student_errors)) {
            Session::set("student_errors", $student_errors);
            Session::set("student_old", $student_old);
            header("Location: index.php?controller=admin&action=addstudent");
            exit;
        }
    }

    public function allstudents()
    {
        $this->goToAuth();
        $all_students = $this->admin_model->getAllStudents();
        require "../app/views/admin/allstudents.php";
    }

    public function deleteStudent()
    {
        if (isset($_GET['id_student'])) {
            $id_student = (int) $_GET['id_student'];
            $this->admin_model->deleteTeacher($id_student);
            header("Location: index.php?controller=admin&action=allstudents");
            exit;
        }
    }

    public function modifyStudent()
    {
        if (isset($_GET['id_student'])) {
            $id_student = (int) $_GET['id_student'];
            $student = $this->admin_model->getStudentByUserId($id_student);
            $old_fromdb = [
                'id_user' => $student['id_user'],
                'student name' => $student['student_name'],
                'student tel' => $student['student_tel'],
                'student address' => $student['student_address'],
                'student birthday' => $student['student_birthday'],
                'student gender' => $student['student_genre'],
                'registration date' => $student['registration_date'],
                'student email' => $student['user_email'],
                'student password' => '********',
                'student subjects' => array_column($student['subjects'], 'subject_name')
            ];
            $student_errors = Session::get('modifyStudentErrors') ?? [];
            $student_old = Session::get('modifyStudentOld') ?? $old_fromdb;
            Session::remove('modifyStudentErrors');
            Session::remove('modifyStudentOld');
            require "../app/views/admin/modifystudent.php";
        }
    }
    public function modifyStudentHandling()
    {
        $student_errors = [];
        $student_old = [];

        $student_name = $this->sanitize('name');
        $student_phone = $this->sanitize('tel');
        $student_address = $this->sanitize('address');
        $student_birthday = $this->sanitize('birthday');
        $student_gender = $this->sanitize('gender');
        $student_registration = $this->sanitize('registration');
        $student_subjects = $_POST['subjects'] ?? [];
        $student_email = $this->sanitize('email');
        $student_password = $this->sanitize('password');
        $id_student = $_GET['id_student'] ?? '';


        if (empty($student_name)) {
            $student_errors['name_error'] = 'name required';
        }
        $student_old['student name'] = $student_name;

        if (empty($student_phone)) {
            $student_errors['phone_error'] = 'phone required';
        } else if (!preg_match('/^\+?\d{1,4}?[\s.-]?\(?\d{1,4}?\)?[\s.-]?\d{1,4}[\s.-]?\d{1,9}$/', $student_phone)) {
            $student_errors['phone_error'] = 'Enter valid phone number';
        }
        $student_old['student tel'] = $student_phone;

        if (empty($student_address)) {
            $student_errors['address_error'] = 'address required';
        }
        $student_old['student address'] = $student_address;

        if (empty($student_birthday)) {
            $student_errors['birthday_error'] = 'birthday required';
        } else if (!$this->validateDate($student_birthday)) {
            $student_errors['birthday_error'] = 'Enter Valid Date';
        }
        $student_old['student birthday'] = $student_birthday;

        $gender = ['male', 'female'];

        if (empty($student_gender) || !in_array($student_gender, $gender)) {
            $student_errors['gender_error'] = 'Select Gender';
        }
        $student_old['student gender'] = $student_gender;

        if (empty($student_registration)) {
            $student_errors['registration_error'] = 'registration date required';
        } else if (!$this->validateDate($student_registration)) {
            $student_errors['registration_error'] = 'Enter Valid Date';
        }
        $student_old['registration date'] = $student_registration;


        $valid_subjects = array_column($this->admin_model->getAllSubjects(), 'subject_name');
        if (empty($student_subjects)) {
            $student_errors['subjects_error'] = 'Select At least 1 subject';
        } else {
            foreach ($student_subjects as $subject) {
                if (!in_array($subject, $valid_subjects)) {
                    $student_errors['subjects_error'] = 'Invalid value detected';
                }
            }
        }

        $student_old['student subjects'] = $student_subjects;


        if (empty($student_email)) {
            $student_errors['email_error'] = 'email required';
        } else if (!filter_var($student_email, FILTER_VALIDATE_EMAIL)) {
            $student_errors['email_error'] = 'Email invalid . pattern : example@ex.ex';
        }

        $student_old['student email'] = $student_email;

        if (empty($student_password)) {
            $student_errors['password_error'] = 'password required';
        } else if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*?&])[A-Za-z0-9@$!%*?&]{8,}$/', $student_password)) {
            $student_errors['password_error'] = 'Password must be at least 8 characters and include a lowercase, uppercase, number, and special character.';
        }

        $student_old['student password'] = $student_password;

        if (empty($student_errors['email_error'])) {
            $studentByEmail = $this->admin_model->getUserByEmail($student_email);
            if ($studentByEmail && $studentByEmail['id_user'] != $id_student) {
                $student_errors['email_error'] = 'This Email Already Exist';
            }
        }
        if (empty($student_errors)) {
            $student_password_hash = password_hash($student_password, PASSWORD_DEFAULT);
            $student_data = [
                'id_user' => $id_student,
                'name' => $student_name,
                'phone' => $student_phone,
                'address' => $student_address,
                'birthday' => $student_birthday,
                'gender' => $student_gender,
                'registration' => $student_registration,
                'subjects' => $student_subjects,
                'email' => $student_email,
                'password' => $student_password_hash
            ];
            $this->admin_model->modifyStudent($student_data);
            header("Location: index.php?controller=admin&action=allstudents");
            exit;
        } else if (!empty($student_errors)) {
            Session::set("modifyStudentErrors", $student_errors);
            Session::set("modifyStudentOld", $student_old);
            header("Location: index.php?controller=admin&action=modifystudent&id_student=" . $id_student);
            exit;
        }
    }


    // TODO : TEACHER

    public function addteacher()
    {
        $this->goToAuth();
        $teacher_errors = Session::get('teacher_errors') ?? [];
        $teacher_old = Session::get('teacher_old') ?? [];
        Session::remove('teacher_errors');
        Session::remove('teacher_old');
        require "../app/views/admin/addteacher.php";
    }

    public function addTeacherHandling()
    {
        $teacher_errors = [];
        $teacher_old = [];

        $teacher_name = $this->sanitize('name');
        $teacher_phone = $this->sanitize('tel');
        $teacher_address = $this->sanitize('address');
        $teacher_birthday = $this->sanitize('birthday');
        $teacher_gender = $this->sanitize('gender');
        $teacher_email = $this->sanitize('email');
        $teacher_password = $this->sanitize('password');

        if (empty($teacher_name)) {
            $teacher_errors['name_error'] = 'name required';
        }
        $teacher_old['teacher name'] = $teacher_name;

        if (empty($teacher_phone)) {
            $teacher_errors['phone_error'] = 'phone required';
        } else if (!preg_match('/^\+?\d{1,4}?[\s.-]?\(?\d{1,4}?\)?[\s.-]?\d{1,4}[\s.-]?\d{1,9}$/', $teacher_phone)) {
            $teacher_errors['phone_error'] = 'Enter valid phone number';
        }
        $teacher_old['teacher tel'] = $teacher_phone;

        if (empty($teacher_address)) {
            $teacher_errors['address_error'] = 'address required';
        }
        $teacher_old['teacher address'] = $teacher_address;

        if (empty($teacher_birthday)) {
            $teacher_errors['birthday_error'] = 'birthday required';
        } else if (!$this->validateDate($teacher_birthday)) {
            $teacher_errors['birthday_error'] = 'Enter Valid Date';
        }
        $teacher_old['teacher birthday'] = $teacher_birthday;

        $gender = ['male', 'female'];

        if (empty($teacher_gender) || !in_array($teacher_gender, $gender)) {
            $teacher_errors['gender_error'] = 'Select Gender';
        }
        $teacher_old['teacher gender'] = $teacher_gender;



        if (empty($teacher_email)) {
            $teacher_errors['email_error'] = 'email required';
        } else if (!filter_var($teacher_email, FILTER_VALIDATE_EMAIL)) {
            $teacher_errors['email_error'] = 'Email invalid . pattern : example@ex.ex';
        }

        $teacher_old['teacher email'] = $teacher_email;

        if (empty($teacher_password)) {
            $teacher_errors['password_error'] = 'password required';
        } else if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*?&])[A-Za-z0-9@$!%*?&]{8,}$/', $teacher_password)) {
            $teacher_errors['password_error'] = 'Password must be at least 8 characters and include a lowercase, uppercase, number, and special character.';
        }

        $teacher_old['teacher password'] = $teacher_password;

        if (empty($teacher_errors['email_error'])) {
            $teacherByEmail = $this->admin_model->getUserByEmail($teacher_email);
            if ($teacherByEmail) {
                $teacher_errors['email_error'] = 'This Email Already Exist';
            }
        }
        if (empty($teacher_errors)) {
            $teacher_password_hash = password_hash($teacher_password, PASSWORD_DEFAULT);
            $teacher_data = [
                'name' => $teacher_name,
                'phone' => $teacher_phone,
                'address' => $teacher_address,
                'birthday' => $teacher_birthday,
                'gender' => $teacher_gender,
                'email' => $teacher_email,
                'password' => $teacher_password_hash
            ];
            $this->admin_model->addTeacher($teacher_data);
            header("Location: index.php?controller=admin&action=allteachers");
            exit;
        } else if (!empty($teacher_errors)) {
            Session::set("teacher_errors", $teacher_errors);
            Session::set("teacher_old", $teacher_old);
            header("Location: index.php?controller=admin&action=addteacher");
            exit;
        }
    }

    public function allteachers()
    {
        $this->goToAuth();
        $all_teachers = $this->admin_model->getAllTeachers();
        require "../app/views/admin/allteachers.php";
    }

    public function deleteTeacher()
    {
        if (isset($_GET['id_teacher'])) {
            $id_teacher = (int) $_GET['id_teacher'];
            $this->admin_model->deleteStudent($id_teacher);
            header("Location: index.php?controller=admin&action=allteachers");
            exit;
        }
    }

    public function modifyTeacher()
    {
        if (isset($_GET['id_teacher'])) {
            $id_teacher = (int) $_GET['id_teacher'];
            $teacher = $this->admin_model->getTeacherByUserId($id_teacher);
            $old_fromdb = [
                'id_user' => $teacher['id_user'],
                'teacher name' => $teacher['teacher_name'],
                'teacher tel' => $teacher['teacher_tel'],
                'teacher address' => $teacher['teacher_address'],
                'teacher birthday' => $teacher['teacher_birthday'],
                'teacher gender' => $teacher['teacher_genre'],
                'teacher email' => $teacher['user_email'],
                'teacher password' => '********',
            ];
            $teacher_errors = Session::get('modifyTeacherErrors') ?? [];
            $teacher_old = Session::get('modifyTeacherOld') ?? $old_fromdb;
            Session::remove('modifyTeacherErrors');
            Session::remove('modifyTeacherOld');
            require "../app/views/admin/modifyteacher.php";
        }
    }

    public function modifyTeacherHandling()
    {
        $teacher_errors = [];
        $teacher_old = [];

        $teacher_name = $this->sanitize('name');
        $teacher_phone = $this->sanitize('tel');
        $teacher_address = $this->sanitize('address');
        $teacher_birthday = $this->sanitize('birthday');
        $teacher_gender = $this->sanitize('gender');
        $teacher_email = $this->sanitize('email');
        $teacher_password = $this->sanitize('password');
        $id_teacher = $_GET['id_teacher'] ?? '';


        if (empty($teacher_name)) {
            $teacher_errors['name_error'] = 'name required';
        }
        $teacher_old['teacher name'] = $teacher_name;

        if (empty($teacher_phone)) {
            $teacher_errors['phone_error'] = 'phone required';
        } else if (!preg_match('/^\+?\d{1,4}?[\s.-]?\(?\d{1,4}?\)?[\s.-]?\d{1,4}[\s.-]?\d{1,9}$/', $teacher_phone)) {
            $teacher_errors['phone_error'] = 'Enter valid phone number';
        }
        $teacher_old['teacher tel'] = $teacher_phone;

        if (empty($teacher_address)) {
            $teacher_errors['address_error'] = 'address required';
        }
        $teacher_old['teacher address'] = $teacher_address;

        if (empty($teacher_birthday)) {
            $teacher_errors['birthday_error'] = 'birthday required';
        } else if (!$this->validateDate($teacher_birthday)) {
            $teacher_errors['birthday_error'] = 'Enter Valid Date';
        }
        $teacher_old['teacher birthday'] = $teacher_birthday;

        $gender = ['male', 'female'];

        if (empty($teacher_gender) || !in_array($teacher_gender, $gender)) {
            $teacher_errors['gender_error'] = 'Select Gender';
        }
        $teacher_old['teacher gender'] = $teacher_gender;



        if (empty($teacher_email)) {
            $teacher_errors['email_error'] = 'email required';
        } else if (!filter_var($teacher_email, FILTER_VALIDATE_EMAIL)) {
            $teacher_errors['email_error'] = 'Email invalid . pattern : example@ex.ex';
        }

        $teacher_old['teacher email'] = $teacher_email;

        if (empty($teacher_password)) {
            $teacher_errors['password_error'] = 'password required';
        } else if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*?&])[A-Za-z0-9@$!%*?&]{8,}$/', $teacher_password)) {
            $teacher_errors['password_error'] = 'Password must be at least 8 characters and include a lowercase, uppercase, number, and special character.';
        }

        $teacher_old['teacher password'] = $teacher_password;

        if (empty($teacher_errors['email_error'])) {
            $teacherByEmail = $this->admin_model->getUserByEmail($teacher_email);
            if ($teacherByEmail && $teacherByEmail['id_user'] != $id_teacher) {
                $teacher_errors['email_error'] = 'This Email Already Exist';
            }
        }
        if (empty($teacher_errors)) {
            $teacher_password_hash = password_hash($teacher_password, PASSWORD_DEFAULT);
            $teacher_data = [
                'id_user' => $id_teacher,
                'name' => $teacher_name,
                'phone' => $teacher_phone,
                'address' => $teacher_address,
                'birthday' => $teacher_birthday,
                'gender' => $teacher_gender,
                'email' => $teacher_email,
                'password' => $teacher_password_hash
            ];
            $this->admin_model->modifyTeacher($teacher_data);
            header("Location: index.php?controller=admin&action=allteachers");
            exit;
        } else if (!empty($teacher_errors)) {
            Session::set("modifyTeacherErrors", $teacher_errors);
            Session::set("modifyTeacherOld", $teacher_old);
            header("Location: index.php?controller=admin&action=modifyteacher&id_teacher=" . $id_teacher);
            exit;
        }
    }

    // TODO : CLASS


    public function addclass()
    {
        $this->goToAuth();
        $class_error = Session::get('class_error');
        $class_old = Session::get('class_old');
        Session::remove('class_old');
        Session::remove('class_error');
        require "../app/views/admin/addclass.php";
    }

    public function addClassHandling()
    {
        $class_error = '';
        $class_old = '';
        $class_name = $this->sanitize('name');
        $class_name_db = $this->admin_model->getClassByName($class_name);
        if ($class_name_db) {
            $class_error = 'Class exist before';
            $class_old = $class_name;
        } else {
            $this->admin_model->addClass($class_name);
            $class_error = '';
        }
        if (isset($_POST['reset'])) {
            $class_old = '';
        }


        Session::set('class_old', $class_old);
        Session::set('class_error', $class_error);



        header("Location: index.php?controller=admin&action=addclass");
        exit;
    }

    public function allclasses()
    {
        $this->goToAuth();
        $all_classes = $this->admin_model->getAllClass();
        require "../app/views/admin/allclasses.php";
    }

    public function removeclass()
    {
        if (isset($_GET['delete_id'])) {
            $class_id = (int) $_GET['delete_id'];
            $this->admin_model->removeClass($class_id);
            header('Location: index.php?controller=admin&action=allclasses');
            exit;
        }
    }

    // TODO : SUBJECT


    public function addsubject()
    {
        $this->goToAuth();
        $subject_old = Session::get('subject_old');
        $subject_error = Session::get('subject_error');
        Session::remove('subject_old');
        Session::remove('subject_error');
        require "../app/views/admin/addsubject.php";
    }

    public function addsubjectHandling()
    {
        $subject_old = '';
        $subject_error = '';
        $subject_name = $this->sanitize('name');

        $subject_name_db = $this->admin_model->getSubjectByName($subject_name);

        if ($subject_name_db) {
            $subject_error = 'Subject exist before';
            $subject_old = $subject_name;
        } else {
            $this->admin_model->addSubject($subject_name);
            $subject_old = '';
        }


        if (isset($_POST['reset'])) {
            $subject_old = '';
        }

        Session::set('subject_old', $subject_old);
        Session::set('subject_error', $subject_error);



        header("Location: index.php?controller=admin&action=addsubject");
        exit;
    }


    public function allsubjects()
    {
        $this->goToAuth();
        $all_subjects = $this->admin_model->getAllSubjects();
        require "../app/views/admin/allsubjects.php";
    }

    public function removesubject()
    {
        if (isset($_GET['delete_id'])) {
            $subject_id = (int) $_GET['delete_id'];
            $this->admin_model->removeSubject($subject_id);
            header('Location: index.php?controller=admin&action=allsubjects');
            exit;
        }
    }

    // TODO : ASSIGN SUBJECT 

    public function assignsubject()
    {
        $this->goToAuth();

        $assign_subject_error = Session::get('assign_subject_error');
        // $assign_subject_old = Session::get('assign_subject_old');
        Session::remove('assign_subject_error');
        // Session::remove('assign_subject_old');
        require "../app/views/admin/assignsubject.php";
    }


    public function assignSubjectHandling()
    {
        $errors = [];

        $subject = $_POST['subject'] ?? '';
        $class = $_POST['class'] ?? '';
        $teacher = $_POST['teacher'] ?? '';

        if (empty($subject)) {
            $errors['subject_error'] = 'Please select a subject.';
        }
        if (empty($class)) {
            $errors['class_error'] = 'Please select a class.';
        }
        if (empty($teacher)) {
            $errors['teacher_error'] = 'Please select a teacher.';
        }

        if (empty($errors)) {
            $assignedSubject = $this->admin_model->getAssignedSubject($subject, $class, $teacher);

            if ($assignedSubject) {
                $errors['assign_error'] = 'This subject is already assigned to this teacher in this class.';
            } else {
                $this->admin_model->assignSubject($subject, $class, $teacher);
            }
        }

        if (!empty($errors)) {
            Session::set('assign_subject_error', $errors);
        }

        header("Location: index.php?controller=admin&action=assignsubject");
        exit;
    }


    // TODO : SCHOOL SETTINGS

    public function schoolsettings()
    {
        $this->goToAuth();
        $school = $this->admin_model->getSchoolById(Session::get('school_id'));
        $old_fromdb = [
            'school name' => $school['school_name'],
            'school address' => $school['school_address'],
            'school email' => $school['school_email'],
            'school phone' => $school['school_tel'],
            'school description' => $school['school_description']
        ];
        $errors = Session::get('school_errors') ?? [];
        $old = Session::get('school_old') ?? $old_fromdb;
        Session::remove('school_errors');
        Session::remove('school_old');
        require "../app/views/admin/schoolsettings.php";
    }

    public function schoolSettingsHandling()
    {
        $errors = [];
        $old = [];
        $id_school = Session::get('school_id');
        $school_name = $this->sanitize('name');
        $school_address = $this->sanitize('address');
        $school_phone = $this->sanitize('tel');
        $school_email = $this->sanitize('email');
        $school_description = $this->sanitize('description');

        if (empty($school_name)) {
            $errors['school_name_error'] = 'school name required';
        }
        $old['school name'] = $school_name;

        if (empty($school_address)) {
            $errors['school_address_error'] = 'school address required';
        }
        $old['school address'] = $school_address;

        if (empty($school_phone)) {
            $errors['school_phone_error'] = 'school phone required';
        } else if (!preg_match('/^\+?\d{1,4}?[\s.-]?\(?\d{1,4}?\)?[\s.-]?\d{1,4}[\s.-]?\d{1,9}$/', $school_phone)) {
            $errors['school_phone_error'] = 'Enter valid phone number ';
        }
        $old['school phone'] = $school_phone;

        if (empty($school_email)) {
            $errors['school_email_error'] = 'email required';
        } else if (!filter_var($school_email, FILTER_VALIDATE_EMAIL)) {
            $errors['school_email_error'] = 'Invalid email format. Example: example@example.com';
        }
        $old['school email'] = $school_email;

        if (empty($school_description)) {
            $errors['school_description_error'] = 'school description required';
        }
        $old['school description'] = $school_description;

        if (!empty($errors)) {
            Session::set('school_errors', $errors);
            Session::set('school_old', $old);
        } else {
            $this->admin_model->modifySchoolInfo($id_school, $school_name, $school_address, $school_phone, $school_email, $school_description);
        }
        header("Location: index.php?controller=admin&action=schoolsettings");
        exit;
    }


    // TODO : ADMIN SETTINGS

    public function adminsettings()
    {
        $this->goToAuth();
        $admin = $this->admin_model->getAdminById(Session::get("admin_id"));
        $old_fromdb = [
            'admin full name' => $admin['admin_fullname'],
            'admin phone number' => $admin['admin_phonenumber'],
            'admin age' => $admin['admin_age'],
            'admin gender' => $admin['admin_gender']
        ];
        $errors = Session::get('admin_errors') ?? [];
        $old = Session::get('admin_old') ?? $old_fromdb;
        Session::remove('admin_errors');
        Session::remove('admin_old');
        require "../app/views/admin/adminsettings.php";
    }

    public function adminSettingsHandling()
    {
        $errors = [];
        $old = [];
        $id_admin = Session::get('admin_id');
        $admin_fullname = $this->sanitize('fullname');
        $admin_phone = $this->sanitize('tel');
        $admin_age = $this->sanitize('age');
        $admin_gender = $_POST['gender'] ?? '';

        if (empty($admin_fullname)) {
            $errors['admin_fullname_error'] = 'full name required';
        }
        $old['admin full name'] = $admin_fullname;

        if (empty($admin_phone)) {
            $errors['admin_phone_error'] = 'admin phone required';
        } else if (!preg_match('/^\+?\d{1,4}?[\s.-]?\(?\d{1,4}?\)?[\s.-]?\d{1,4}[\s.-]?\d{1,9}$/', $admin_phone)) {
            $errors['admin_phone_error'] = 'Enter valid phone number ';
        }
        $old['admin phone number'] = $admin_phone;

        if (empty($admin_age)) {
            $errors['admin_age_error'] = 'admin age required';
        } else if ($admin_age <= 0) {
            $errors['admin_age_error'] = 'Enter valid age';
        }
        $old['admin age'] = $admin_age;

        if (empty($admin_gender) || !in_array($admin_gender, ['male', 'female'])) {
            $errors['admin_gender_error'] = 'select gender';
        }
        $old['admin gender'] = $admin_gender;

        if (!empty($errors)) {
            Session::set('admin_errors', $errors);
            Session::set('admin_old', $old);
        } else {
            $this->admin_model->modifyAdminInfo($id_admin, $admin_fullname, $admin_age, $admin_gender, $admin_phone);
        }

        header("Location: index.php?controller=admin&action=adminsettings");
        exit;
    }

    public function sanitize($field_name)
    {
        return htmlspecialchars($_POST[$field_name] ?? '');
    }

    public function validateDate($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    public function goToAuth()
    {
        if (!Session::has('user_id') || Session::get('role') !== 'admin') {
            header("Location: index.php?controller=auth&action=show");
            exit;
        }
    }
}
