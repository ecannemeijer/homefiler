<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'users' => $this->userModel->findAll(),
            'title' => 'User Management',
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = [
                'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
                'email'    => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
                'password_confirm' => 'required|matches[password]',
            ];

            $errors = [
                'password' => [
                    'regex_match' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&).',
                ],
                'password_confirm' => [
                    'matches' => 'Password confirmation does not match.',
                ]
            ];

            if (!$this->validate($rules, $errors)) {
                return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
            }

            $this->userModel->save([
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            ]);

            session()->setFlashdata('success', 'User created successfully.');
            return redirect()->to('/users');
        }
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            session()->setFlashdata('error', 'User not found.');
            return redirect()->to('/users');
        }

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = [
                'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
                'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
            ];

            $errors = [];

            if ($this->request->getPost('password')) {
                $rules['password'] = 'min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]';
                $rules['password_confirm'] = 'matches[password]';
                
                $errors = [
                    'password' => [
                        'regex_match' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character (@$!%*?&).',
                    ],
                    'password_confirm' => [
                        'matches' => 'Password confirmation does not match.',
                    ]
                ];
            }

            if (!$this->validate($rules, $errors)) {
                return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
            }

            $data = [
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
            ];

            if ($this->request->getPost('password')) {
                $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }

            $this->userModel->update($id, $data);

            session()->setFlashdata('success', 'User updated successfully.');
            return redirect()->to('/users');
        }
    }

    public function delete($id)
    {
        if (session()->get('id') == $id) {
            session()->setFlashdata('error', 'You cannot delete your own account.');
            return redirect()->to('/users');
        }

        $this->userModel->delete($id);
        session()->setFlashdata('success', 'User deleted successfully.');
        return redirect()->to('/users');
    }
}
