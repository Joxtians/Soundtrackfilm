<?php
namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class KelompokUsia extends ResourceController
{
    protected $modelName = 'App\Models\KelompokUsiaModel';
    protected $format    = 'json';

    private function getInput(): ?array
    {
        try {
            $input = $this->request->getJSON(true);
        } catch (HTTPException $e) {
            return null;
        }
        return empty($input) ? null : $input;
    }

    // GET /api/kelompokusia (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->groupStart()
                        ->like('rentang_usia', $q, 'both', null, true)
                        ->groupEnd();
        }

        $data = $this->model->orderBy('id_usia', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar kelompok usia',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/kelompokusia/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Data kelompok usia dengan id ($id) tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail kelompok usia',
            'data'    => $data,
        ]);
    }

    // POST /api/kelompokusia
    public function create()
    {
        // Skenario 11: body kosong atau JSON rusak -> 400
        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 5: data tidak valid -> 400
        if (! $this->model->insert($input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Data kelompok usia berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    // PUT/PATCH /api/kelompokusia/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kelompok usia dengan id ($id) tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 8: cek id_usia sudah dimiliki data lain -> 400
        if (isset($input['id_usia']) && (int)$input['id_usia'] !== (int)$id) {
            if ($this->model->find($input['id_usia'])) {
                return $this->fail(['id_usia' => 'ID Usia sudah terdaftar pada data lain.'], 400);
            }
        }

        if (! $this->model->update($id, $input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data kelompok usia berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/kelompokusia/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kelompok usia dengan id ($id) tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Data kelompok usia dengan id ($id) berhasil dihapus.",
        ]);
    }
}
