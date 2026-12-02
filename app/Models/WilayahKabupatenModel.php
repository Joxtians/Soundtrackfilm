<?php

namespace App\Models;

use CodeIgniter\Model;

class WilayahKabupatenModel extends Model
{
    protected $table            = 'dim_wilayah_kabupaten';
    protected $primaryKey       = 'id_kabupaten';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_kabupaten', 'nama_kabupaten_kota', 'id_provinsi'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_kabupaten'        => 'required|integer',
        'nama_kabupaten_kota' => 'required|max_length[21]',
        'id_provinsi'         => 'required|integer',
    ];

    protected $validationMessages = [
        'id_kabupaten' => [
            'required' => 'ID Kabupaten wajib diisi.',
            'integer'  => 'ID Kabupaten harus berupa angka.',
        ],
        'nama_kabupaten_kota' => [
            'required'   => 'Nama Kabupaten/Kota wajib diisi.',
            'max_length' => 'Nama Kabupaten/Kota maksimal 21 karakter.',
        ],
        'id_provinsi' => [
            'required' => 'ID Provinsi wajib diisi.',
            'integer'  => 'ID Provinsi harus berupa angka.',
        ],
    ];
}
