<?php
namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class JenisKelamin extends ResourceController
{
    // Mengarahkan ke model yang baru saja Anda buat
    protected $modelName = 'App\Models\JenisKelaminModel';
    protected $format    = 'json';

    // Membaca body JSON, mengembalikan null jika kosong atau format JSON salah
    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON(true);
        } catch (HTTPException $e) {
            return null;
        }
        return empty($input) ? null : $input;
    }

    // GET /api/jeniskelamin (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->groupStart()
                        ->like('jenis_kelamin', $q, 'both', null, true) // ILIKE (tidak case-sensitive)
                        ->groupEnd();
        }

        $data = $this->model->orderBy('id_jenis_kelamin', 'ASC')->findAll();
        
        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar jenis kelamin',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/jeniskelamin/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);
        
        if (! $data) {
            return $this->failNotFound("Data jenis kelamin dengan id ($id) tidak ditemukan.");
        }
        
        return $this->respond([
            'status'  => 200,
            'message' => 'Detail jenis kelamin',
            'data'    => $data,
        ]);
    }

    // POST /api/jeniskelamin
    public function create()
    {
        // Skenario 11: body kosong atau JSON rusak -> 400
        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 5: data tidak valid (validasi gagal) -> 400
        if (! $this->model->insert($input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Data jenis kelamin berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID())
        ]);
    }

    // PUT/PATCH /api/jeniskelamin/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data jenis kelamin dengan id ($id) tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 8: cek apakah id_jenis_kelamin di body sudah dimiliki data lain -> 400
        if (isset($input['id_jenis_kelamin']) && (int)$input['id_jenis_kelamin'] !== (int)$id) {
            $existing = $this->model->find($input['id_jenis_kelamin']);
            if ($existing) {
                return $this->fail([
                    'id_jenis_kelamin' => 'ID Jenis Kelamin sudah terdaftar pada data lain.'
                ], 400);
            }
        }

        if (! $this->model->update($id, $input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data jenis kelamin berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/jeniskelamin/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data jenis kelamin dengan id ($id) tidak ditemukan.");
        }

        $this->model->delete($id);
        
        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Data jenis kelamin dengan id ($id) berhasil dihapus."
        ]);
    }
}