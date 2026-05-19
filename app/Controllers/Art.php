<?php 

namespace App\Controllers; 
use App\Models\ArtModel; 

class Art extends BaseController { 
    protected $artModel; 
    protected $uploadPath = 'uploads/artworks/'; 

    public function __construct() { 
        $this->artModel = new ArtModel(); 
    } 

    // Tampilkan Semua Koleksi
    public function index() { 
        $data['seni'] = $this->artModel->findAll(); 
        return view('art/index', $data); 
    } 

    // Halaman Form Tambah
    public function create() { 
        return view('art/create'); 
    } 

    // Proses Simpan
    public function save() { 
        $this->artModel->save([ 
            'judul'     => $this->request->getPost('title'), 
            'seniman'   => $this->request->getPost('artist'), 
            'deskripsi' => $this->request->getPost('desc'), 
            'gambar'    => $this->request->getPost('img_url') 
        ]); 
        return redirect()->to('/art')->with('success', 'Karya berhasil ditambahkan!'); 
    } 

    // Halaman Form Edit
    public function edit($id) { 
        $data['work'] = $this->artModel->find($id); 

        if (!$data['work']) { 
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Karya dengan ID $id tidak ditemukan."); 
        } 
        return view('art/edit', $data); 
    } 

    // Proses Update Data
    public function update($id) { 
        $this->artModel->update($id, [ 
            'judul'     => $this->request->getPost('title'), 
            'seniman'   => $this->request->getPost('artist'), 
            'deskripsi' => $this->request->getPost('desc'), 
            'gambar'    => $this->request->getPost('img_url') 
        ]); 
        return redirect()->to('/art')->with('success', 'Perubahan berhasil disimpan!'); 
    } 

    // Proses Delete
    public function delete($id) { 
        $this->artModel->delete($id); 
        return redirect()->to('/art')->with('success', 'Karya berhasil dihapus!'); 
    } 

    public function deleteAll() { 
        $this->artModel->truncate(); 
        return redirect()->to('/art')->with('success', 'Semua data telah dibersihkan!'); 
    } 
}