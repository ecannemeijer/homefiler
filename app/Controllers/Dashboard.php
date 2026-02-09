<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DocumentModel; // Import DocumentModel
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    protected $documentModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
    }

    public function index()
    {
        $userId = session()->get('id');

        $totalDocuments = $this->documentModel->where('user_id', $userId)->countAllResults();
        $storageUsedBytes = $this->documentModel->selectSum('file_size')->where('user_id', $userId)->first()['file_size'] ?? 0;
        $storageUsedMB = round($storageUsedBytes / (1024 * 1024), 2);

        // Count expiring documents (next 30 days)
        $today = date('Y-m-d');
        $nextMonth = date('Y-m-d', strtotime('+30 days'));
        $expiringSoon = $this->documentModel->where('user_id', $userId)
                                            ->where('expiry_date >=', $today)
                                            ->where('expiry_date <=', $nextMonth)
                                            ->countAllResults();

        $data['username']       = session()->get('username');
        $data['totalDocuments'] = $totalDocuments;
        $data['storageUsedMB']  = $storageUsedMB;
        $data['expiringSoon']   = $expiringSoon;
        $data['title']          = 'Dashboard';

        // Chart Data: Storage by Category
        $db = \Config\Database::connect();
        $chartQuery = $db->table('documents')
                         ->select('categories.name as category, SUM(file_size) as total_size')
                         ->join('categories', 'categories.id = documents.category_id', 'left')
                         ->where('documents.user_id', $userId)
                         ->where('documents.deleted_at', null)
                         ->groupBy('documents.category_id')
                         ->get()->getResultArray();

        $chartLabels = [];
        $chartValues = [];
        foreach ($chartQuery as $row) {
            $chartLabels[] = $row['category'] ?? 'Uncategorized';
            $chartValues[] = round($row['total_size'] / (1024 * 1024), 2);
        }

        $data['chartLabels'] = $chartLabels;
        $data['chartValues'] = $chartValues;

        return view('dashboard/index', $data);
    }
}
