<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_fullname', 'action', 'description', 'ip_address'];

    // Timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // Dinonaktifkan karena log bersifat append-only

    /**
     * Helper static untuk mencatat aktivitas secara ringkas
     * 
     * @param string $action Aksi yang dilakukan (misal: login, logout, create, approved)
     * @param string $description Keterangan rinci aktivitas
     */
    public static function log($action, $description)
    {
        $session = session();
        $userFullname = $session->get('fullname') ?? 'Sistem';
        
        // Ambil IP address dari request service
        $request = \Config\Services::request();
        $ipAddress = $request->getIPAddress();
        
        $model = new self();
        $model->insert([
            'user_fullname' => $userFullname,
            'action'        => $action,
            'description'   => $description,
            'ip_address'    => $ipAddress,
        ]);
    }
}
