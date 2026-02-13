<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MahasiswaController extends BaseController
{
    public function index()
    {
        // Data mahasiswa dalam bentuk array
        $data['mahasiswa'] = [
            [
                'nim' => '2001010001',
                'nama' => 'Khanza Haura',
                'jurusan' => 'Teknik Informatika',
                'semester' => 6
            ],
            [
                'nim' => '2001010002',
                'nama' => 'Kurnia Alif',
                'jurusan' => 'Sistem Informasi',
                'semester' => 4
            ],
            [
                'nim' => '2001010003',
                'nama' => 'Sity Rahmawati',
                'jurusan' => 'Teknik Informatika',
                'semester' => 6
            ],
            [
                'nim' => '2001010004',
                'nama' => 'Apransiska',
                'jurusan' => 'Manajemen Informatika',
                'semester' => 2
            ],
            [
                'nim' => '2001010005',
                'nama' => 'Riri Marlen',
                'jurusan' => 'Teknik Komputer',
                'semester' => 8
            ]
        ];

        return view('mahasiswaView', $data);
    }
}