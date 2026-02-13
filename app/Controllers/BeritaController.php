<?php

namespace App\Controllers;

use App\Models\BeritaModel;

class BeritaController extends BaseController
{
    protected $beritaModel;

    public function __construct()
    {
        $this->beritaModel = new BeritaModel();
    }

    // LIST BERITA
    public function index()
    {
        $data = [
            'berita' => $this->beritaModel->findAll()
        ];

        return view('berita/index', $data);
    }

    // DETAIL BERITA
    public function details($id = null)
    {
        if ($id === null) {
            return redirect()->to('/berita');
        }

        $berita = $this->beritaModel->find($id);

        if (!$berita) {
            return redirect()->to('/berita');
        }

        $data = [
            'berita' => $berita
        ];

        return view('berita/detail', $data);
    }
}
