<?php
require_once "../core/Database.php";
require_once "../core/Session.php";
class AdminModel
{
    private $database;
    public function __construct()
    {
        $this->database = new Database();
    }
    public function getPDO()
    {
        return $this->database->getConnection();
    }

    // * ==========
    // ? SCHOOL 
    // * ==========

    public function getSchoolById($id_school)
    {
        $sql = "SELECT * FROM school WHERE id_school = ?";
        return $this->database->fetch($sql, [$id_school]);
    }
    public function modifySchoolInfo($id, $name, $address, $phone, $email, $description)
    {
        $sql = <<<SQL
        UPDATE school
        SET school_name = ? ,
         school_address = ? , 
         school_tel = ? , 
         school_email = ? , 
         school_description = ?
        WHERE id_school = ?
        SQL;
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$name, $address, $phone, $email, $description, $id]);
    }

    // * ==========
    // ? ADMIN 
    // * ==========

    public function getAdminById($id_admin)
    {
        $sql = "SELECT * FROM admin WHERE id_admin = ?";
        return $this->database->fetch($sql, [$id_admin]);
    }

    public function modifyAdminInfo($id, $fullname, $age, $gender, $phone)
    {
        $sql = <<<SQL
        UPDATE admin
        SET admin_fullname = ? , admin_age = ? , admin_gender = ? , admin_phonenumber = ?
        WHERE id_admin = ?  
        SQL;
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$fullname, $age, $gender, $phone, $id]);
    }


    // * ==========
    // ? SUBJECTS 
    // * ==========


    public function getAllSubjects()
    {
        $sql = "SELECT * FROM subject WHERE id_school = ?";
        return $this->database->fetchAll($sql, [Session::get('school_id')]);
    }

    public function getSubjectByName($subject_name)
    {
        $sql = "SELECT * FROM subject WHERE subject_name = ? AND id_school = ?";
        return $this->database->fetch($sql, [$subject_name,  Session::get('school_id')]);
    }

    public function addSubject($subject_name)
    {
        $sql = "INSERT INTO subject (subject_name , id_school) VALUES (? , ?)";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$subject_name, Session::get('school_id')]);
    }

    public function removeSubject($subject_id)
    {
        $sql = "DELETE FROM subject WHERE id_subject = ? AND id_school = ?";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$subject_id, Session::get('school_id')]);
    }


    // * ==========
    // ? CLASS 
    // * ==========

    public function getClassByName($class_name)
    {
        $sql = "SELECT * FROM class WHERE class_name = ? AND id_school = ?";
        return $this->database->fetch($sql, [$class_name,  Session::get('school_id')]);
    }

    public function addClass($class_name)
    {
        $sql = "INSERT INTO class (class_name , id_school) VALUES (? , ?)";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$class_name, Session::get('school_id')]);
    }

    public function getAllClass()
    {
        $sql = "SELECT * FROM class WHERE id_school = ?";
        return $this->database->fetchAll($sql, [Session::get('school_id')]);
    }
    public function removeClass($class_id)
    {
        $sql = "DELETE FROM class WHERE id_class = ? AND id_school = ?";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$class_id, Session::get('school_id')]);
    }

    // * ==========
    // ? STUDENT 
    // * ==========

    public function getUserByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE user_email = ? AND id_school = ? ";
        return $this->database->fetch($sql, [$email, Session::get('school_id')]);
    }

    public function addStudent($data)
    {

        // * INSERT EMAIL AND PASSWORD IN USERS TABLE 
        $sql1 = "INSERT INTO users (user_email , user_password , user_type , id_school) VALUES (? , ? , 'student' , ?)";
        $stmt1 = $this->getPDO()->prepare($sql1);
        $stmt1->execute([$data['email'], $data['password'], Session::get('school_id')]);
        $user_id = $this->getPDO()->lastInsertId();


        $sql2 = "INSERT INTO student VALUES (null , ? , ? , ? , ? , ? , ? , ? , ?)";
        $stmt2 = $this->getPDO()->prepare($sql2);
        $stmt2->execute([$data['name'], $data['phone'], $data['address'], $data['birthday'], $data['gender'], $data['registration'], $user_id, Session::get('school_id')]);
        $studentId = $this->getPDO()->lastInsertId();

        foreach ($data['subjects'] as $subject) {
            $subjectId = $this->getSubjectByName($subject)['id_subject'];
            $sql3 = "INSERT INTO student_subject VALUES(? , ?)";
            $stmt3 = $this->getPDO()->prepare($sql3);
            $stmt3->execute([$studentId, $subjectId]);
        }
    }
    public function getAllStudents()
    {
        $sql1 = <<<SQL
        SELECT s.* , u.id_user,  u.user_email , u.user_password
        FROM student AS s 
        JOIN users AS u
        ON s.id_user = u.id_user
        WHERE u.id_school = ?
        SQL;
        $all_students = $this->database->fetchAll($sql1, [Session::get('school_id')]);
        foreach ($all_students as &$student) {
            $sql2 = <<<SQL
            SELECT subject.id_subject , subject.subject_name 
            FROM subject 
            JOIN student_subject
            ON subject.id_subject = student_subject.id_subject
            WHERE student_subject.id_student = ?
            SQL;
            $subjects = $this->database->fetchAll($sql2, [$student['id_student']]);
            $student['subjects'] = $subjects;
        }
        return $all_students;
    }

    public function deleteStudent($id_student)
    {
        $sql = "DELETE FROM users WHERE id_user = ? AND id_school = ?";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$id_student, Session::get('school_id')]);
    }

    public function getStudentByUserId($id_user)
    {
        $sql = <<<SQL
        SELECT s.* , u.user_email , u.user_password
        FROM student s 
        JOIN users u 
        ON s.id_user = u.id_user
        WHERE s.id_user = ? AND s.id_school = ? 
        SQL;
        $student = $this->database->fetch($sql, [$id_user, Session::get('school_id')]);

        $sql2 = <<<SQL
        SELECT s.id_subject , s.subject_name 
        FROM subject s 
        JOIN student_subject ss
        ON s.id_subject = ss.id_subject 
        WHERE ss.id_student = ?
        SQL;
        $studentSubjects = $this->database->fetchAll($sql2, [$student['id_student']]);
        $student['subjects'] = $studentSubjects;
        return $student;
    }

    public function modifyStudent($data)
    {
        $sql1 = <<<SQL
        UPDATE users
        SET user_email = ? , user_password = ? 
        WHERE id_user = ? AND id_school = ? 
        SQL;
        $stmt1 = $this->getPDO()->prepare($sql1);
        $stmt1->execute([$data['email'], $data['password'], $data['id_user'], Session::get('school_id')]);

        $sql2 = <<<SQL
        UPDATE student 
        SET student_name = ? , student_tel = ? , student_address = ? , student_birthday = ? , student_genre = ? , registration_date = ? 
        WHERE id_user = ? AND id_school = ? 
        SQL;
        $stmt2 = $this->getPDO()->prepare($sql2);
        $stmt2->execute([$data['name'], $data['phone'], $data['address'], $data['birthday'], $data['gender'], $data['registration'], $data['id_user'], Session::get('school_id')]);

        $studentId = $this->getStudentByUserId($data['id_user'])['id_student'];

        
        $sql_delete = "DELETE FROM student_subject WHERE id_student = ?";
        $stmtDel = $this->getPDO()->prepare($sql_delete);
        $stmtDel->execute([$studentId]);

        $sql3 = "INSERT INTO student_subject (id_student, id_subject) VALUES (?, ?)";
        $stmt3 = $this->getPDO()->prepare($sql3);
        foreach ($data['subjects'] as $subjectName) {
            $subject = $this->getSubjectByName($subjectName);
            if ($subject) {
                $stmt3->execute([$studentId, $subject['id_subject']]);
            }
        }
    }


    // * ==========
    // ? TEACHER 
    // * ==========

    public function addTeacher($data)
    {
        // * INSERT EMAIL AND PASSWORD IN USERS TABLE 
        $sql1 = "INSERT INTO users (user_email , user_password , user_type , id_school) VALUES (? , ? , 'teacher' , ?)";
        $stmt1 = $this->getPDO()->prepare($sql1);
        $stmt1->execute([$data['email'], $data['password'], Session::get('school_id')]);
        $user_id = $this->getPDO()->lastInsertId();


        $sql2 = "INSERT INTO teacher VALUES (null , ? , ? , ? , ? , ? , ? , ?)";
        $stmt2 = $this->getPDO()->prepare($sql2);
        $stmt2->execute([$data['name'], $data['birthday'], $data['phone'], $data['address'], $data['gender'], $user_id, Session::get('school_id')]);
    }

    public function  getAllTeachers()
    {
        $sql = <<<SQL
        SELECT t.* , u.id_user , u.user_email , u.user_password
        FROM teacher t 
        JOIN users u 
        ON t.id_user = u.id_user
        WHERE u.id_school = ?
        SQL;
        return $this->database->fetchAll($sql, [Session::get('school_id')]);
    }

    public function getTeacherByUserId($id_user)
    {
        $sql = <<<SQL
        SELECT t.*, u.user_email , u.user_password
        FROM teacher t 
        JOIN users u 
        ON t.id_user = u.id_user 
        WHERE t.id_user = ? AND t.id_school = ?
        SQL;
        return $this->database->fetch($sql , [$id_user , Session::get('school_id')]) ;
    }

    public function deleteTeacher($id_teacher)
    {
        $sql = "DELETE FROM users WHERE id_user = ? AND id_school = ?";
        $stmt = $this->getPDO()->prepare($sql);
        $stmt->execute([$id_teacher, Session::get('school_id')]);
    }

    public function  modifyTeacher($data) {
        $sql1 = <<<SQL
        UPDATE users 
        SET user_email = ? , user_password = ? 
        WHERE id_user = ? AND id_school = ? 
        SQL; 
        $stmt1 = $this->getPDO()->prepare($sql1) ;
        $stmt1->execute([$data['email'] , $data['password'] , $data['id_user'] , Session::get('school_id')]) ;


        $sql2 = <<<SQL
        UPDATE teacher 
        SET teacher_name = ? , teacher_birthday = ? , teacher_tel = ? , teacher_address = ? , teacher_genre = ? 
        WHERE id_user = ? AND id_school = ? 
        SQL;
        $stmt2 = $this->getPDO()->prepare($sql2);
        $stmt2->execute([$data['name'] , $data['birthday'] , $data['phone'] , $data['address'] , $data['gender'] , $data['id_user'] , Session::get('school_id')]) ;
    }


    // * ==========
    // ? ASSIGN SUBJECT 
    // * ==========

    public function assignSubject($id_subject , $id_class , $id_teacher) {
        $sql = <<<SQL
        INSERT INTO teacher_class_subject VALUES (? , ? , ?)
        SQL;
        $stmt = $this->getPDO()->prepare($sql) ;
        $stmt->execute([$id_teacher , $id_class , $id_subject]) ;
    }

    public function getAssignedSubject($id_subject, $id_class, $id_teacher) {
        $sql = <<<SQL
        SELECT *
        FROM teacher_class_subject 
        WHERE id_teacher = ? AND id_class = ? AND id_subject = ?
        SQL;
        return $this->database->fetch($sql , [$id_teacher, $id_class, $id_subject]) ;
    }

}

