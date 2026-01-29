<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class User extends BaseController
{
    public function index()
    {
        return view('users/index');
    }
    public function fetch()
    {
        $model = new UserModel();
        return $this->response->setJSON([
            'data' => $model->findAll()
        ]);
    }

    public function store()
    {
        $model = new UserModel();
        $model->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);
        return response()->setJSON(['status' => true]);
    }

    public function delete($id)
    {
        (new UserModel())->delete($id);
        return response()->setJSON(['status' => true]);
    }
}
