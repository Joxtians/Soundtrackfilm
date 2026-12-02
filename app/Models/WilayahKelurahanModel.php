<?php

namespace App\Models;

use CodeIgniter\Model;

class WilayahKelurahanModel extends Model
{
    protected $table            = 'dim_wilayah_kelurahan';
    protected $primaryKey       = 'id_kelurahan';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_kelurahan', 'nama_kelurahan', 'id_kecamatan'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_kelurahan'  => 'required|integer',
        'nama_kelurahan' => 'required|max_length[25]',
        'id_kecamatan'  => 'required|integer',
    ];

    protected $validationMessages = [
        'id_kelurahan' => [
            'required' => 'ID Kelurahan wajib diisi.',
            'integer'  => 'ID Kelurahan harus berupa angka.',
        ],
        'nama_kelurahan' => [
            'required'   => 'Nama Kelurahan wajib diisi.',
            'max_length' => 'Nama Kelurahan maksimal 25 karakter.',
        ],
        'id_kecamatan' => [
            'required' => 'ID Kecamatan wajib diisi.',
            'integer'  => 'ID Kecamatan harus berupa angka.',
        ],
    ];
}
