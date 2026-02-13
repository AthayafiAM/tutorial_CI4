<?php
namespace App\Controllers;

use CodeIgniter\Controller;


class StudentController extends Controller
{
// Fake data (no database)
private $students = [
[
'name' => 'Budi Santoso',
'major' => 'Informatika',
'nim' => '2210001'
],
[
'name' => 'Siti Aminah',
'major' => 'Sistem Informasi',
'nim' => '2210002'
],
[
'name' => 'Andi Wijaya',
'major' => 'Teknik Komputer',
'nim' => '2210003'
]
];


public function index()
{
// Ambil data dari session jika ada
$session = session();
$students = $session->get('students');


if (!$students) {
$students = $this->students;
$session->set('students', $students);
}


return view('students/index', [
'students' => $students
]);
}


public function add()
{
return view('students/add');
}


public function save()
{
$session = session();
$students = $session->get('students');


$newStudent = [
'name' => $this->request->getPost('name'),
'major' => $this->request->getPost('major'),
'nim' => $this->request->getPost('nim')
];


$students[] = $newStudent;
$session->set('students', $students);


return redirect()->to('/students');
}
public function card()
{
$session = session();
$students = $session->get('students');


if (!$students) {
$students = $this->students;
$session->set('students', $students);
}


return view('students/card', [
'students' => $students
]);
}
}

