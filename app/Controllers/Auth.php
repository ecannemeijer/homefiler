<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; // Import the UserModel

class Auth extends BaseController
{
    public function login()
    {
        // If user is already logged in, redirect to dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        helper(['form']);
        $data = [];

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = $this->_getValidationRules();

            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {
                $model = new UserModel();
                $username = $this->request->getPost('username');
                $password = $this->request->getPost('password');

                $user = $model->where('username', $username)->first();

                if ($user && password_verify($password, $user['password'])) {
                    $this->_setSession($user);
                    helper('audit');
                    log_audit('Login', 'User logged in successfully.');
                    session()->setFlashdata('success', 'Welcome back, ' . $user['username'] . '!');
                    return redirect()->to('/dashboard');
                } else {
                    session()->setFlashdata('error', 'Invalid username or password.');
                    return redirect()->back()->withInput();
                }
            }
        }
        return view('auth/login', $data);
    }

    public function logout()
    {
        helper('audit');
        if (session()->get('isLoggedIn')) {
            log_audit('Logout', 'User logged out.');
        }
        session()->destroy();
        session()->setFlashdata('success', 'You have been successfully logged out.');
        return redirect()->to('/login');
    }

    private function _setSession($user)
    {
        $sessionData = [
            'id'         => $user['id'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'isLoggedIn' => true,
        ];
        session()->set($sessionData);
    }

    private function _getValidationRules()
    {
        return [
            'username' => [
                'rules'  => 'required|min_length[3]|max_length[50]',
                'errors' => [
                    'required'   => 'Username is required.',
                    'min_length' => 'Username must be at least 3 characters long.',
                    'max_length' => 'Username cannot exceed 50 characters.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]|max_length[255]',
                'errors' => [
                    'required'   => 'Password is required.',
                    'min_length' => 'Password must be at least 8 characters long.',
                    'max_length' => 'Password cannot exceed 255 characters.',
                ],
            ],
        ];
    }
}
