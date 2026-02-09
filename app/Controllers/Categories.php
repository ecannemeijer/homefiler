<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $userId = session()->get('id');
        $data = [
            'categories' => $this->categoryModel->where('user_id', $userId)->findAll(),
            'title'      => 'Manage Categories',
        ];

        return view('categories/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create New Category';

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = [
                'name' => [
                    'rules' => 'required|min_length[3]|max_length[50]|is_unique[categories.name,user_id,'.session()->get('id').']',
                    'errors' => [
                        'required'    => 'Category name is required.',
                        'min_length'  => 'Category name must be at least 3 characters long.',
                        'max_length'  => 'Category name cannot exceed 50 characters.',
                        'is_unique'   => 'This category name already exists for your account.',
                    ],
                ],
            ];

            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {
                $this->categoryModel->save([
                    'user_id' => session()->get('id'),
                    'name'    => $this->request->getPost('name'),
                ]);

                session()->setFlashdata('success', 'Category created successfully.');
                return redirect()->to('/categories');
            }
        }
        return view('categories/create', $data);
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category || $category['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Category not found or you do not have permission to edit it.');
            return redirect()->to('/categories');
        }

        $data = [
            'title'    => 'Edit Category',
            'category' => $category,
        ];

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = [
                'name' => [
                    'rules' => 'required|min_length[3]|max_length[50]|is_unique[categories.name,id,'.$id.',user_id,'.session()->get('id').']',
                    'errors' => [
                        'required'    => 'Category name is required.',
                        'min_length'  => 'Category name must be at least 3 characters long.',
                        'max_length'  => 'Category name cannot exceed 50 characters.',
                        'is_unique'   => 'This category name already exists for your account.',
                    ],
                ],
            ];

            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {
                $this->categoryModel->update($id, [
                    'name' => $this->request->getPost('name'),
                ]);

                session()->setFlashdata('success', 'Category updated successfully.');
                return redirect()->to('/categories');
            }
        }
        return view('categories/edit', $data);
    }

    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category || $category['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Category not found or you do not have permission to delete it.');
            return redirect()->to('/categories');
        }

        $this->categoryModel->delete($id);
        session()->setFlashdata('success', 'Category deleted successfully.');
        return redirect()->to('/categories');
    }
}
