<?php

require_once "../app/models/AdminModel.php" ;

$adminModel = new AdminModel();
$all_subjects = $adminModel->getAllSubjects();
$filtredSubjectArray = array_map(function ($subject) {
    return [
        'id' => $subject['id_subject'],
        'name' => $subject['subject_name']
    ];
}, $all_subjects);

$all_classes = $adminModel->getAllClass() ;
$filtredClassArray = array_map(function ($class) {
    return [
        'id' => $class['id_class'],
        'name' => $class['class_name']
    ];
}, $all_classes);

$all_teachers = $adminModel->getAllTeachers() ;
$filtredTeacherArray = array_map(function ($teacher) {
    return [
        'id' => $teacher['id_teacher'],
        'name' => $teacher['teacher_name']
    ];
}, $all_teachers);


$forms = [
    'student' => [
        'student_name' => [
            'label' => 'student name',
            'for' => 'name',
            'placeholder' => 'Enter Name',
            'type' => 'text',
            'error' => 'name_error'
        ],
        'student_tel' => [
            'label' => 'student tel',
            'for' => 'tel',
            'placeholder' => 'Enter Student Tel',
            'type' => 'number',
            'error' => 'phone_error'
        ],
        'student_address' => [
            'label' => 'student address',
            'for' => 'address',
            'placeholder' => 'Enter address',
            'type' => 'text',
            'error' => 'address_error'
        ],
        'student_birthday' => [
            'label' => 'student birthday',
            'for' => 'birthday',
            'placeholder' => null,
            'type' => 'date',
            'error' => 'birthday_error'
        ],
        'student_gender' => [
            'label' => 'student gender',
            'for' => 'gender',
            'placeholder' => 'Select gender',
            'type' => 'select',
            'options' => ['male', 'female'],
            'error' => 'gender_error'
        ],
        'student_registration' => [
            'label' => 'registration date',
            'for' => 'registration',
            'placeholder' => null,
            'type' => 'date',
            'error' => 'registration_error'
        ],
        'student_subjects' => [
            'label' => 'student subjects',
            'type' => 'checkbox',
            'checkboxes' => $all_subjects,
            'error' => 'subjects_error'
        ],
        'student_email' => [
            'label' => 'student email',
            'for' => 'email',
            'placeholder' => 'Enter Student Email',
            'type' => 'text',
            'error' => 'email_error'
        ],
        'student_password' => [
            'label' => 'student password',
            'for' => 'password',
            'placeholder' => 'Enter Student Password',
            'type' => 'text',
            'error' => 'password_error'
        ],
    ],
    'teacher' => [
        'teacher_name' => [
            'label' => 'teacher name',
            'for' => 'name',
            'placeholder' => 'Enter Name',
            'type' => 'text',
            'error' => 'name_error'
        ],
        'teacher_tel' => [
            'label' => 'teacher tel',
            'for' => 'tel',
            'placeholder' => 'Enter phone',
            'type' => 'number',
            'error' => 'phone_error'
        ],
        'teacher_birthday' => [
            'label' => 'teacher birthday',
            'for' => 'birthday',
            'placeholder' => null,
            'type' => 'date',
            'error' => 'birthday_error'
        ],
        'teacher_address' => [
            'label' => 'teacher address',
            'for' => 'address',
            'placeholder' => 'Enter address',
            'type' => 'text',
            'error' => 'address_error'
            
        ],
        'teacher_gender' => [
            'label' => 'teacher gender',
            'for' => 'gender',
            'placeholder' => 'Select gender',
            'type' => 'select',
            'options' => ['male', 'female'],
            'error' => 'gender_error'
        ],
        
        'teacher_email' => [
            'label' => 'teacher email',
            'for' => 'email',
            'placeholder' => 'Enter Email',
            'type' => 'email',
            'error' => 'email_error'

        ],
        'teacher_password' => [
            'label' => 'teacher password',
            'for' => 'password',
            'placeholder' => 'Enter password',
            'type' => 'text',
            'error' => 'password_error'
        ]
    ],
    'class' => [
        'class_name' => [
            'label' => 'class name',
            'for' => 'name',
            'placeholder' => 'Enter Class Name',
            'type' => 'text',
        ]
    ],
    'subject' => [
        'subject_name' => [
            'label' => 'subject name',
            'for' => 'name',
            'placeholder' => 'Enter Subject Name',
            'type' => 'text',
        ],
    ],
    'assign_subject' => [
        'subject_name' => [
            'label' => 'select subject' ,
            'for' => 'subject',
            'placeholder' => 'Select Subject' ,
            'type' => 'select',
            'options' => $filtredSubjectArray,
            'error' => 'subject_error'
        ],
        'subject_class' => [
            'label' => 'select class' ,
            'for' => 'class',
            'placeholder' => 'Select class' ,
            'type' => 'select',
            'options' => $filtredClassArray ,
            'error' => 'class_error'
        ],
        'subject_teacher' => [
            'label' => 'select teacher' ,
            'for' => 'teacher',
            'placeholder' => 'Select teacher' ,
            'type' => 'select',
            'options' => $filtredTeacherArray ,
            'error' => 'teacher_error'
        ],
    ],
    'school' => [
        'school_name' => [
            'label' => 'school name',
            'for' => 'name',
            'placeholder' => 'Enter Name',
            'type' => 'text',
            'error' => 'school_name_error' 
        ],
        'school_address' => [
            'label' => 'school address',
            'for' => 'address',
            'placeholder' => 'Enter Address',
            'type' => 'text',
            'error' => 'school_address_error' 
        ],
        'school_tel' => [
            'label' => 'school phone',
            'for' => 'tel',
            'placeholder' => 'Enter School Phone',
            'type' => 'number',
            'error' => 'school_phone_error' 
        ],
        'school_email' => [
            'label' => 'school email',
            'for' => 'email',
            'placeholder' => 'Enter School Email',
            'type' => 'email',
            'error' => 'school_email_error' 
        ],
        'school_description' => [
            'label' => 'school description',
            'for' => 'description',
            'placeholder' => 'Enter School Description',
            'type' => 'text',
            'error' => 'school_description_error' 
        ],
    ],
    'admin' => [
        'admin_fullname' => [
            'label' => 'admin full name',
            'for' => 'fullname',
            'placeholder' => 'Enter Your full name',
            'type' => 'text',
            'error' => 'admin_fullname_error'
        ],
        'admin_age' => [
            'label' => 'admin age',
            'for' => 'age',
            'placeholder' => 'Enter Your age',
            'type' => 'number',
            'error' => 'admin_age_error'
        ],
        'admin_gender' => [
            'label' => 'admin gender',
            'for' => 'gender',
            'placeholder' => 'Select gender',
            'type' => 'select',
            'options' => ['male', 'female'],
            'error' => 'admin_gender_error'
        ],
        'admin_phone_number' => [
            'label' => 'admin phone number',
            'for' => 'tel',
            'placeholder' => 'Enter phone number',
            'type' => 'number',
            'error' => 'admin_phone_error'
        ],
    ]
];

