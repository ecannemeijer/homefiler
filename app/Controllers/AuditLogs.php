<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuditLogModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuditLogs extends BaseController
{
    protected $auditLogModel;

    public function __construct()
    {
        $this->auditLogModel = new AuditLogModel();
    }

    public function index()
    {
        $data = [
            'logs'  => $this->auditLogModel->select('audit_logs.*, users.username')
                                         ->join('users', 'users.id = audit_logs.user_id', 'left')
                                         ->orderBy('created_at', 'DESC')
                                         ->paginate(20),
            'pager' => $this->auditLogModel->pager,
            'title' => 'Audit Log',
        ];

        return view('audit_logs/index', $data);
    }
}
