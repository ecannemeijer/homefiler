<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CategoryModel;

class RecycleBin extends BaseController
{
    protected $documentModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->categoryModel = new CategoryModel();
        helper(['form', 'url', 'number']);
    }

    public function index()
    {
        $userId = session()->get('id');
        
        // Fetch only soft-deleted documents
        $documents = $this->documentModel->onlyDeleted()->where('user_id', $userId)->findAll();
        $categories = $this->categoryModel->where('user_id', $userId)->findAll();

        $data = [
            'documents'  => $documents,
            'categories' => $categories,
            'title'      => 'Recycle Bin',
        ];

        return view('recycle_bin/index', $data);
    }

    public function restore($id)
    {
        // Find the document ensuring it's owned by the user and is deleted
        $document = $this->documentModel->onlyDeleted()->find($id);

        if (!$document || $document['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Document not found or access denied.');
            return redirect()->to('/recycle-bin');
        }

        // Restore the document
        $this->documentModel->update($id, ['deleted_at' => null]);
        
        session()->setFlashdata('success', 'Document restored successfully.');
        return redirect()->to('/recycle-bin');
    }

    public function delete($id)
    {
        // Find the document ensuring it's owned by the user and is deleted
        $document = $this->documentModel->onlyDeleted()->find($id);

        if (!$document || $document['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Document not found or access denied.');
            return redirect()->to('/recycle-bin');
        }

        // Permanently delete the file from storage
        $filepath = WRITEPATH . 'uploads/' . $document['user_id'] . '/' . $document['filename'];
        if (file_exists($filepath)) {
            unlink($filepath);
        }

        // Permanently delete the record from database (purge)
        $this->documentModel->delete($id, true);

        session()->setFlashdata('success', 'Document permanently deleted.');
        return redirect()->to('/recycle-bin');
    }
}
