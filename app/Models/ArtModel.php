<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtModel extends Model
{
    protected $table = 'artworks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'seniman', 'deskripsi', 'gambar'];
}