<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DocumentModel;
use App\Models\CategoryModel; // Import CategoryModel
use App\Models\TagModel; // Import TagModel
use CodeIgniter\Files\File;

class Documents extends BaseController
{
    protected $documentModel;
    protected $categoryModel; // Declare category model
    protected $tagModel; // Declare tag model

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->categoryModel = new CategoryModel(); // Initialize category model
        $this->tagModel = new TagModel(); // Initialize tag model
        helper(['form', 'url', 'audit']);
    }

    public function index()
    {
        $userId = session()->get('id');
        $db = \Config\Database::connect();

        $categoryFilter = $this->request->getGet('category_id');
        $searchQuery = $this->request->getGet('search');
        $tagFilter = $this->request->getGet('tag_id');

        $documentsQuery = $this->documentModel->where('user_id', $userId);

        if (!empty($categoryFilter) && is_numeric($categoryFilter)) {
            $documentsQuery->where('category_id', $categoryFilter);
        }

        if (!empty($tagFilter) && is_numeric($tagFilter)) {
            $documentsQuery->whereIn('id', function($builder) use ($tagFilter) {
                return $builder->select('document_id')->from('document_tags')->where('tag_id', $tagFilter);
            });
        }

        if (!empty($searchQuery)) {
            $documentsQuery->groupStart()
                           ->like('original_name', $searchQuery)
                           ->orLike('description', $searchQuery)
                           ->groupEnd();
        }

        $documents = $documentsQuery->paginate(10);

        // Fetch tags for each document
        foreach ($documents as &$doc) {
            $doc['tags'] = $db->table('document_tags')
                              ->select('tags.name, tags.id')
                              ->join('tags', 'tags.id = document_tags.tag_id')
                              ->where('document_id', $doc['id'])
                              ->get()->getResultArray();
        }

        $data = [
            'documents'        => $documents,
            'pager'            => $this->documentModel->pager,
            'title'            => 'My Documents',
            'categories'       => $this->categoryModel->where('user_id', $userId)->findAll(),
            'allTags'          => $this->tagModel->where('user_id', $userId)->findAll(),
            'selectedCategory' => $categoryFilter,
            'selectedTag'      => $tagFilter,
            'searchQuery'      => $searchQuery,
        ];

        return view('documents/index', $data);
    }

    public function upload()
    {
        $data['title'] = 'Upload Document';

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = [
                'document' => [
                    'rules' => 'uploaded[document]|max_size[document,20480]|ext_in[document,pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif,zip]',
                    'errors' => [
                        'uploaded' => 'Please select a file to upload.',
                        'max_size' => 'The file is too large (max 20MB).',
                        'ext_in'   => 'Only PDF, Word, Excel, Image, and ZIP files are allowed.',
                    ],
                ],
                'description' => [
                    'rules' => 'max_length[500]',
                    'errors' => [
                        'max_length' => 'Description cannot exceed 500 characters.',
                    ],
                ],
                'expiry_date' => [
                    'rules' => 'permit_empty|valid_date',
                ],
                'category_id' => [
                    'rules' => 'permit_empty|is_natural_no_zero',
                    'errors' => [
                        'is_natural_no_zero' => 'Invalid category selected.',
                    ],
                ],
            ];

            if (! $this->validate($rules)) {
                $data['validation'] = $this->validator;
            } else {
                $file = $this->request->getFile('document');
                if ($file->isValid() && ! $file->hasMoved()) {
                    $newName = $file->getRandomName(); // Rename file to prevent execution
                    $uploadPath = WRITEPATH . 'uploads/' . session()->get('id'); // Store files outside public folder, user-specific
                    
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }

                    $file->move($uploadPath, $newName);

                    $docData = [
                        'user_id'       => session()->get('id'),
                        'category_id'   => $this->request->getPost('category_id') ?: null,
                        'filename'      => $newName,
                        'original_name' => $file->getClientName(),
                        'file_type'     => $file->getClientMimeType(),
                        'file_size'     => $file->getSize(),
                        'description'   => $this->request->getPost('description'),
                        'expiry_date'   => $this->request->getPost('expiry_date') ?: null,
                    ];

                    $docId = $this->documentModel->insert($docData);
                    
                    // Process Tags
                    $tagsInput = $this->request->getPost('tags');
                    if (!empty($tagsInput)) {
                        $this->_updateDocTags($docId, $tagsInput);
                    }
                    
                    log_audit('Document Upload', 'Uploaded file: ' . $file->getClientName());

                    session()->setFlashdata('success', 'Document uploaded successfully.');
                    return redirect()->to('/documents');
                } else {
                    session()->setFlashdata('error', 'File upload failed.');
                }
            }
        }
        $data['categories'] = $this->categoryModel->where('user_id', session()->get('id'))->findAll();
        return view('documents/upload', $data);
    }

    public function edit($id)
    {
        $document = $this->documentModel->find($id);
        if (!$document || $document['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Document not found or you do not have permission to edit it.');
            return redirect()->to('/documents');
        }

        if (strtoupper($this->request->getMethod()) === 'POST') {
            $rules = [
                'description' => 'max_length[500]',
                'category_id' => 'permit_empty|is_natural_no_zero',
                'expiry_date' => 'permit_empty|valid_date',
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('validation', $this->validator);
            }

            $this->documentModel->update($id, [
                'description' => $this->request->getPost('description'),
                'category_id' => $this->request->getPost('category_id') ?: null,
                'expiry_date' => $this->request->getPost('expiry_date') ?: null,
            ]);

            // Update Tags
            $tagsInput = $this->request->getPost('tags');
            $this->_updateDocTags($id, $tagsInput);
            
            log_audit('Document Update', 'Updated metadata for file ID: ' . $id);

            session()->setFlashdata('success', 'Document updated successfully.');
            return redirect()->to('/documents');
        }
    }

    private function _updateDocTags($docId, $tagsInput)
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');

        // Clear existing tags for this doc
        $db->table('document_tags')->where('document_id', $docId)->delete();

        if (empty($tagsInput)) return;

        $tagsArray = array_map('trim', explode(',', $tagsInput));
        $tagsArray = array_unique(array_filter($tagsArray));

        foreach ($tagsArray as $tagName) {
            // Find or create tag
            $tag = $this->tagModel->where('user_id', $userId)->where('name', $tagName)->first();
            if (!$tag) {
                $tagId = $this->tagModel->insert(['user_id' => $userId, 'name' => $tagName]);
            } else {
                $tagId = $tag['id'];
            }

            // Link tag to doc
            $db->table('document_tags')->insert([
                'document_id' => $docId,
                'tag_id'      => $tagId
            ]);
        }
    }

    public function view($id)
    {
        $document = $this->documentModel->find($id);
        if (!$document || $document['user_id'] !== session()->get('id')) {
            return $this->response->setStatusCode(403)->setBody('Access denied.');
        }

        $filepath = WRITEPATH . 'uploads/' . $document['user_id'] . '/' . $document['filename'];

        if (file_exists($filepath)) {
            $mimeType = $document['file_type'];
            return $this->response
                ->setHeader('Content-Type', $mimeType)
                ->setHeader('Content-Disposition', 'inline; filename="' . $document['original_name'] . '"')
                ->setBody(file_get_contents($filepath));
        } else {
            return $this->response->setStatusCode(404)->setBody('File not found.');
        }
    }

    public function download($id)
    {
        $document = $this->documentModel->find($id);
        if (!$document || $document['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Access denied.');
            return redirect()->to('/documents');
        }

        $filepath = WRITEPATH . 'uploads/' . $document['user_id'] . '/' . $document['filename'];

        if (file_exists($filepath)) {
            return $this->response->download($filepath, null)->setFileName($document['original_name']);
        } else {
            session()->setFlashdata('error', 'File not found on server.');
            return redirect()->to('/documents');
        }
    }

    public function delete($id)
    {
        $document = $this->documentModel->find($id);
        if (!$document || $document['user_id'] !== session()->get('id')) {
            session()->setFlashdata('error', 'Document not found or access denied.');
            return redirect()->to('/documents');
        }

        // Soft delete the document
        $this->documentModel->delete($id);

        log_audit('Document Delete', 'Moved document to recycle bin: ' . $document['original_name']);

        session()->setFlashdata('success', 'Document moved to recycle bin.');
        return redirect()->to('/documents');
    }
}
