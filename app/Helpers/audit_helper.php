<?php

use App\Models\AuditLogModel;

if (!function_exists('log_audit')) {
    function log_audit($action, $details = null)
    {
        $auditLogModel = new AuditLogModel();
        
        $userId = session()->get('id');
        $ipAddress = service('request')->getIPAddress();

        $auditLogModel->save([
            'user_id'    => $userId,
            'action'     => $action,
            'details'    => $details,
            'ip_address' => $ipAddress,
        ]);
    }
}
