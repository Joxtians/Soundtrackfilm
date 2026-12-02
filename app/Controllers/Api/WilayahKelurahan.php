<?php
namespace App\Controllers\Api;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\RESTful\ResourceController;

class WilayahKelurahan extends ResourceController
{
    protected $modelName = 'App\Models\WilayahKelurahanModel';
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

    // GET /api/wilayahkelurahan (opsional: ?q=kata_kunci)
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->groupStart()
                        ->like('nama_kelurahan', $q, 'both', null, true)
                        ->groupEnd();
        }

        $data = $this->model->orderBy('id_kelurahan', 'ASC')->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Daftar wilayah kelurahan',
            'total'   => count($data),
            'data'    => $data,
        ]);
    }

    // GET /api/wilayahkelurahan/{id}
    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (! $data) {
            return $this->failNotFound("Data kelurahan dengan id ($id) tidak ditemukan.");
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Detail wilayah kelurahan',
            'data'    => $data,
        ]);
    }

    // POST /api/wilayahkelurahan
    public function create()
    {
        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        if (! $this->model->insert($input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respondCreated([
            'status'  => 201,
            'message' => 'Data kelurahan berhasil ditambahkan.',
            'data'    => $this->model->find($this->model->getInsertID()),
        ]);
    }

    // PUT/PATCH /api/wilayahkelurahan/{id}
    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kelurahan dengan id ($id) tidak ditemukan.");
        }

        $input = $this->getInput();
        if ($input === null) {
            return $this->fail('Body request harus berupa JSON dan tidak boleh kosong.', 400);
        }

        // Skenario 8: cek id_kelurahan sudah dimiliki data lain -> 400
        if (isset($input['id_kelurahan']) && (int)$input['id_kelurahan'] !== (int)$id) {
            if ($this->model->find($input['id_kelurahan'])) {
                return $this->fail(['id_kelurahan' => 'ID Kelurahan sudah terdaftar pada data lain.'], 400);
            }
        }

        if (! $this->model->update($id, $input)) {
            return $this->fail($this->model->errors(), 400);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Data kelurahan berhasil diperbarui.',
            'data'    => $this->model->find($id),
        ]);
    }

    // DELETE /api/wilayahkelurahan/{id}
    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound("Data kelurahan dengan id ($id) tidak ditemukan.");
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'message' => "Data kelurahan dengan id ($id) berhasil dihapus.",
        ]);
    }
}
