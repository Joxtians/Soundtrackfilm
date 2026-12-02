<?php

namespace App\Models;

use CodeIgniter\Model;

class KelompokUsiaModel extends Model
{
    protected $table            = 'dim_kelompok_usia';
    protected $primaryKey       = 'id_usia';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_usia', 'rentang_usia'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'id_usia'      => 'required|integer',
        'rentang_usia' => 'required|max_length[8]',
    ];

    protected $validationMessages = [
        'id_usia' => [
            'required' => 'ID Usia wajib diisi.',
            'integer'  => 'ID Usia harus berupa angka.',
        ],
        'rentang_usia' => [
            'required'   => 'Rentang Usia wajib diisi.',
            'max_length' => 'Rentang Usia maksimal 8 karakter.',
        ],
    ];
}
