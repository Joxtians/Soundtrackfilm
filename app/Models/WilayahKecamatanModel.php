<?php

namespace App\Models;

use CodeIgniter\Model;

class WilayahKecamatanModel extends Model
{
    protected $table            = 'dim_wilayah_kecamatan';
    protected $primaryKey       = 'id_kecamatan';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_kecamatan', 'nama_kecamatan', 'id_kabupaten'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_kecamatan'  => 'required|integer',
        'nama_kecamatan' => 'required|max_length[20]',
        'id_kabupaten'  => 'required|integer',
    ];

    protected $validationMessages = [
        'id_kecamatan' => [
            'required' => 'ID Kecamatan wajib diisi.',
            'integer'  => 'ID Kecamatan harus berupa angka.',
        ],
        'nama_kecamatan' => [
            'required'   => 'Nama Kecamatan wajib diisi.',
            'max_length' => 'Nama Kecamatan maksimal 20 karakter.',
        ],
        'id_kabupaten' => [
            'required' => 'ID Kabupaten wajib diisi.',
            'integer'  => 'ID Kabupaten harus berupa angka.',
        ],
    ];
}
