<?php

namespace App\Models;

use CodeIgniter\Model;

class WilayahProvinsiModel extends Model
{
    protected $table            = 'dim_wilayah_provinsi';
    protected $primaryKey       = 'id_provinsi';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_provinsi', 'nama_provinsi'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_provinsi'   => 'required|integer',
        'nama_provinsi' => 'required|max_length[23]',
    ];

    protected $validationMessages = [
        'id_provinsi' => [
            'required' => 'ID Provinsi wajib diisi.',
            'integer'  => 'ID Provinsi harus berupa angka.',
        ],
        'nama_provinsi' => [
            'required'   => 'Nama Provinsi wajib diisi.',
            'max_length' => 'Nama Provinsi maksimal 23 karakter.',
        ],
    ];
}
