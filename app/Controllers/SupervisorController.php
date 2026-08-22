<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProjectModel;
use App\Models\SurveyModel;
use App\Models\ActivityLogModel;

class SupervisorController extends BaseController
{
    public function index()
    {
        $session = session();
        $currentRole = $session->get('current_role');

        // Proteksi Akses
        if ($currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini hanya untuk Supervisor.');
        }

        $userModel = new UserModel();
        $projectModel = new ProjectModel();
        $surveyModel = new SurveyModel();
        $activityLogModel = new ActivityLogModel();

        $managementSection = (string)($this->request->getGet('m') ?? 'reset');
        if ($this->request->getGet('page_super_logs') !== null) {
            $managementSection = 'logs';
        }
        $allowedSections = ['reset', 'create', 'accounts', 'logs'];
        if (!in_array($managementSection, $allowedSections, true)) {
            $managementSection = 'reset';
        }

        // 1. Ambil daftar semua pengguna terdaftar
        $subordinates = $userModel->orderBy('role', 'ASC')
            ->orderBy('fullname', 'ASC')
            ->findAll();

        // 2. Evaluasi Kinerja Surveyor (LEFT JOIN dari tabel users ke surveys agar mendeteksi inaktif)
        $db = \Config\Database::connect();
        $surveyorStats = $db->table('users')
            ->select('users.fullname as surveyor_name, 
                                      COUNT(surveys.id) as total_surveys, 
                                      SUM(CASE WHEN surveys.status = "Approved" THEN 1 ELSE 0 END) as approved_count,
                                      SUM(CASE WHEN surveys.status = "Rejected" THEN 1 ELSE 0 END) as rejected_count,
                                      SUM(CASE WHEN surveys.status = "Pending" THEN 1 ELSE 0 END) as pending_count')
            ->join('surveys', 'surveys.surveyor_name = users.fullname', 'left')
            ->where('users.role', 'surveyor')
            ->groupBy('users.fullname')
            ->orderBy('total_surveys', 'DESC')
            ->get()
            ->getResultArray();

        // 3. Evaluasi Kinerja QC (LEFT JOIN dari tabel users ke activity_logs agar mendeteksi QC inaktif)
        $qcLogs = $db->table('users')
            ->select('users.fullname as user_fullname, COUNT(activity_logs.id) as total_actions')
            ->join('activity_logs', 'activity_logs.user_fullname = users.fullname AND activity_logs.action IN ("approved", "rejected")', 'left')
            ->where('users.role', 'qc')
            ->groupBy('users.fullname')
            ->orderBy('total_actions', 'DESC')
            ->get()
            ->getResultArray();

        // 4. Kemajuan Proyek (Progress detail per Proyek)
        $projects = $projectModel->orderBy('project_id', 'ASC')->findAll();
        $projectProgress = [];
        foreach ($projects as $proj) {
            $stats = $surveyModel->select('COUNT(id) as total,
                                          SUM(CASE WHEN status = "Approved" THEN 1 ELSE 0 END) as approved,
                                          SUM(CASE WHEN status = "Pending" THEN 1 ELSE 0 END) as pending,
                                          SUM(CASE WHEN status = "Rejected" THEN 1 ELSE 0 END) as rejected')
                ->where('project_id', $proj['id'])
                ->first();

            $totalSurveys = (int)($stats['total'] ?? 0);
            $approved = (int)($stats['approved'] ?? 0);

            // Hitung persentase penyelesaian proyek sederhana berdasarkan porsi data yang disetujui (Approved)
            $percentage = $totalSurveys > 0 ? round(($approved / $totalSurveys) * 100) : 0;

            $projectProgress[] = [
                'id'           => $proj['id'],
                'project_code' => $proj['project_id'],
                'project_name' => $proj['project_name'],
                'total'        => $totalSurveys,
                'approved'     => $approved,
                'pending'      => (int)($stats['pending'] ?? 0),
                'rejected'     => (int)($stats['rejected'] ?? 0),
                'percentage'   => $percentage
            ];
        }

        $activityLogTotal = (int)((new ActivityLogModel())->countAllResults());

        // 5. Audit Trail Terbaru (hanya saat dibutuhkan agar halaman tidak berat)
        $activityLogs = [];
        $pager = null;
        if ($managementSection === 'logs') {
            $activityLogs = $activityLogModel->orderBy('created_at', 'DESC')->paginate(15, 'super_logs');
            $pager = $activityLogModel->pager;
        }

        // 6. Hitung Metrik SLA (Service Level Agreement) Verifikasi QC
        $reviewedSurveys = $surveyModel->whereIn('status', ['Approved', 'Rejected'])->findAll();
        $totalTimeDiff = 0;
        $reviewedCount = 0;
        foreach ($reviewedSurveys as $srv) {
            $createdTime = strtotime($srv['created_at']);
            $updatedTime = strtotime($srv['updated_at']);
            if ($updatedTime > $createdTime) {
                $totalTimeDiff += ($updatedTime - $createdTime);
                $reviewedCount++;
            }
        }
        $avgSlaHours = 0;
        if ($reviewedCount > 0) {
            $avgSlaHours = round(($totalTimeDiff / $reviewedCount) / 3600, 1); // dalam jam
        }

        $passwordResetRequests = [];
        if ($managementSection === 'reset') {
            $requestLogs = (new ActivityLogModel())->where('action', 'request_password_reset')->orderBy('created_at', 'DESC')->findAll(60);
            $resetLogs = (new ActivityLogModel())->where('action', 'reset_password')->orderBy('created_at', 'DESC')->findAll(200);

            $lastResetAtByUsername = [];
            foreach ($resetLogs as $log) {
                $desc = (string)($log['description'] ?? '');
                $needle = 'Reset password untuk username:';
                $pos = strpos($desc, $needle);
                if ($pos === false) {
                    continue;
                }
                $username = trim(substr($desc, $pos + strlen($needle)));
                if ($username === '') {
                    continue;
                }
                $createdAt = (string)($log['created_at'] ?? '');
                if (!isset($lastResetAtByUsername[$username]) || $createdAt > $lastResetAtByUsername[$username]) {
                    $lastResetAtByUsername[$username] = $createdAt;
                }
            }

            $latestRequestByUsername = [];
            foreach ($requestLogs as $log) {
                $desc = (string)($log['description'] ?? '');
                $needle = 'Permintaan reset password untuk username:';
                $pos = strpos($desc, $needle);
                if ($pos === false) {
                    continue;
                }
                $username = trim(substr($desc, $pos + strlen($needle)));
                if ($username === '') {
                    continue;
                }
                if (!isset($latestRequestByUsername[$username])) {
                    $latestRequestByUsername[$username] = $log;
                }
            }

            $requestedUsernames = array_keys($latestRequestByUsername);
            $usersByUsername = [];
            if (!empty($requestedUsernames)) {
                $users = $userModel->whereIn('username', $requestedUsernames)->findAll();
                foreach ($users as $u) {
                    $usersByUsername[$u['username']] = $u;
                }
            }

            foreach ($latestRequestByUsername as $username => $log) {
                $requestAt = (string)($log['created_at'] ?? '');
                $lastResetAt = (string)($lastResetAtByUsername[$username] ?? '');
                if ($lastResetAt !== '' && $lastResetAt >= $requestAt) {
                    continue;
                }

                $user = $usersByUsername[$username] ?? null;
                $passwordResetRequests[] = [
                    'username' => $username,
                    'fullname' => is_array($user) ? ($user['fullname'] ?? null) : null,
                    'role' => is_array($user) ? ($user['role'] ?? null) : null,
                    'requested_at' => $requestAt,
                    'ip_address' => $log['ip_address'] ?? null,
                ];
            }
        }

        return view('supervisor/dashboard', [
            'title'           => 'Dashboard Supervisor',
            'subordinates'    => $subordinates,
            'surveyorStats'   => $surveyorStats,
            'qcLogs'          => $qcLogs,
            'projectProgress' => $projectProgress,
            'activityLogs'    => $activityLogs,
            'pager'           => $pager,
            'activityLogTotal' => $activityLogTotal,
            'avgSlaHours'     => $avgSlaHours,
            'passwordResetRequests' => $passwordResetRequests,
            'management_section' => $managementSection,
            'cRole'           => $currentRole,
            'cSurveyor'       => $session->get('fullname')
        ]);
    }

    public function storeUser()
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        // Validasi Form
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
            'fullname' => 'required|min_length[3]|max_length[255]',
            'role'     => 'required|in_list[qc,surveyor,supervisor]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/supervisor/dashboard?m=create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $fullname = $this->request->getPost('fullname');
        $username = $this->request->getPost('username');
        $role     = $this->request->getPost('role');
        $password = $this->request->getPost('password');

        $userId = $userModel->insert([
            'username' => $username,
            'fullname' => $fullname,
            'role'     => $role,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        if ($userId) {
            // Log audit trail
            ActivityLogModel::log('create_user', "Supervisor menambahkan akun baru: {$fullname} ({$role})");
            return redirect()->to('/supervisor/dashboard?m=create')->with('success', "Akun baru {$fullname} ({$role}) berhasil didaftarkan.");
        }

        return redirect()->to('/supervisor/dashboard?m=create')->withInput()->with('error', 'Gagal mendaftarkan akun baru.');
    }

    public function resetUserPassword()
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'new_password' => 'required|min_length[6]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/supervisor/dashboard?m=reset')->withInput()->with('reset_errors', $this->validator->getErrors());
        }

        $username = (string)$this->request->getPost('username');
        $newPassword = (string)$this->request->getPost('new_password');

        $userModel = new UserModel();
        $target = $userModel->where('username', $username)->first();
        if (!$target) {
            return redirect()->to('/supervisor/dashboard?m=reset')->withInput()->with('reset_errors', ['username' => 'Username tidak ditemukan.']);
        }

        $updated = $userModel->update($target['id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        if (!$updated) {
            return redirect()->to('/supervisor/dashboard?m=reset')->withInput()->with('reset_errors', ['new_password' => 'Gagal mereset password. Silakan coba lagi.']);
        }

        ActivityLogModel::log('reset_password', 'Reset password untuk username: ' . $username);

        return redirect()->to('/supervisor/dashboard?m=reset')->with('reset_success', 'Password untuk ' . $username . ' berhasil direset.');
    }

    public function updateUser(int $id)
    {
        $session = session();
        $currentRole = $session->get('current_role');

        if ($currentRole !== 'supervisor') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('/supervisor/dashboard?m=accounts')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'username' => "required|min_length[3]|max_length[100]|is_unique[users.username,id,{$id}]",
            'fullname' => 'required|min_length[3]|max_length[255]',
            'role'     => 'required|in_list[qc,surveyor,supervisor]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/supervisor/dashboard?m=accounts')->withInput()->with('errors', $this->validator->getErrors());
        }

        $fullname = trim((string)$this->request->getPost('fullname'));
        $username = trim((string)$this->request->getPost('username'));
        $role     = $this->request->getPost('role');

        $userModel->update($id, [
            'fullname' => $fullname,
            'username' => $username,
            'role'     => $role,
        ]);

        if ($session->get('username') === $user['username']) {
            $session->set('username', $username);
            $session->set('fullname', $fullname);
        }

        ActivityLogModel::log('update_user', "Supervisor memperbarui akun: {$user['fullname']} (@{$user['username']}) menjadi {$fullname} (@{$username}) [{$role}]");

        return redirect()->to('/supervisor/dashboard?m=accounts')->with('success', "Akun @{$username} berhasil diperbarui.");
    }
}
