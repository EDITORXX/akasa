<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Customer;
use App\Models\Broker;
use App\Models\ActivityLog;
use App\Models\SupportAccessConfiguration;
use App\Models\RoleAccessConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Super Admin Dashboard Controller
 * 
 * Comprehensive dashboard for Super Admin with full system access and control.
 */
class SuperAdminDashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user || !$user->isSuperAdmin()) {
                abort(403, 'Access denied. Super Admin access required.');
            }
            return $next($request);
        });
    }

    /**
     * Display Super Admin dashboard.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Get date filter from request
        $dateFilter = $this->getDateFilter($request);
        
        // Get comprehensive system statistics
        $stats = $this->getSystemStatistics($dateFilter);
        
        // Get user management statistics
        $userStats = $this->getUserStatistics();
        
        // Get support access status
        $supportAccess = $this->getSupportAccessStatus();
        
        // Get role access overview
        $roleAccess = $this->getRoleAccessOverview();
        
        // Get recent admin actions
        $recentActions = $this->getRecentAdminActions(10);
        
        // Get system health checks
        $systemHealth = $this->getSystemHealth();
        
        // Get activity logs summary
        $activitySummary = $this->getActivitySummary($dateFilter);
        
        // Get security alerts
        $securityAlerts = $this->getSecurityAlerts();

        return view('admin.super-admin-dashboard', [
            'user' => $user,
            'stats' => $stats,
            'userStats' => $userStats,
            'supportAccess' => $supportAccess,
            'roleAccess' => $roleAccess,
            'recentActions' => $recentActions,
            'systemHealth' => $systemHealth,
            'activitySummary' => $activitySummary,
            'securityAlerts' => $securityAlerts,
            'dateFilter' => $dateFilter,
        ]);
    }

    /**
     * Get date filter parameters from request.
     * 
     * @param Request $request
     * @return array ['start_date', 'end_date']
     */
    protected function getDateFilter(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $now = now();
        
        switch ($filter) {
            case 'week':
                return [
                    'start_date' => $now->copy()->startOfWeek()->format('Y-m-d'),
                    'end_date' => $now->copy()->endOfWeek()->format('Y-m-d'),
                ];
            case 'month':
                return [
                    'start_date' => $now->copy()->startOfMonth()->format('Y-m-d'),
                    'end_date' => $now->copy()->endOfMonth()->format('Y-m-d'),
                ];
            case 'year':
                return [
                    'start_date' => $now->copy()->startOfYear()->format('Y-m-d'),
                    'end_date' => $now->copy()->endOfYear()->format('Y-m-d'),
                ];
            case 'custom':
                // Validate date format before using in queries
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                
                // Validate date format (Y-m-d) using Carbon/DateTime
                $validStartDate = null;
                $validEndDate = null;
                
                if ($startDate) {
                    try {
                        $date = \Carbon\Carbon::createFromFormat('Y-m-d', $startDate);
                        $validStartDate = $date->format('Y-m-d');
                    } catch (\Exception $e) {
                        // Invalid date format, ignore and use null
                        $validStartDate = null;
                    }
                }
                
                if ($endDate) {
                    try {
                        $date = \Carbon\Carbon::createFromFormat('Y-m-d', $endDate);
                        $validEndDate = $date->format('Y-m-d');
                    } catch (\Exception $e) {
                        // Invalid date format, ignore and use null
                        $validEndDate = null;
                    }
                }
                
                return [
                    'start_date' => $validStartDate,
                    'end_date' => $validEndDate,
                ];
            default:
                return [
                    'start_date' => null,
                    'end_date' => null,
                ];
        }
    }

    /**
     * Get comprehensive system statistics.
     * 
     * @param array $dateFilter
     * @return array
     */
    protected function getSystemStatistics(array $dateFilter = [])
    {
        $baseQuery = Customer::query();
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $baseQuery->whereDate('created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $baseQuery->whereDate('created_at', '<=', $dateFilter['end_date']);
        }

        return [
            'total_leads' => (clone $baseQuery)->count(),
            'total_customers' => (clone $baseQuery)->distinct('id')->count(),
            'total_brokers' => Broker::count(),
            'total_broker_employees' => DB::table('broker_employees')->count(),
            'verified_brokers' => Broker::where('verification_status', 'verified')->count(),
            'pending_brokers' => Broker::where('verification_status', 'pending')->count(),
            'locked_leads' => (clone $baseQuery)
                ->whereNotNull('lockin_end')
                ->where('lockin_end', '>', now())
                ->where(function($q) {
                    $q->whereNull('is_force_unlocked')
                      ->orWhere('is_force_unlocked', false);
                })
                ->count(),
            'duplicate_leads' => (clone $baseQuery)->where('is_duplicate', true)->count(),
            'total_visits' => (clone $baseQuery)->whereNotNull('visit_date')->count(),
            'completed_leads' => (clone $baseQuery)->where('status', 'completed')->count(),
            'won_leads' => (clone $baseQuery)->where('status', 'won')->count(),
            'lost_leads' => (clone $baseQuery)->where('status', 'lost')->count(),
        ];
    }

    /**
     * Get user management statistics.
     * 
     * @return array
     */
    protected function getUserStatistics()
    {
        return [
            'total_users' => User::count(),
            'super_admins' => User::where('role', 'super_admin')->count(),
            'admins' => User::where('role', 'admin')->count(),
            'managers' => User::where('role', 'manager')->count(),
            'crm_users' => User::where('role', 'crm')->count(),
            'support_users' => User::where('role', 'support')->count(),
            'brokers' => User::where('role', 'broker')->count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
        ];
    }

    /**
     * Get support access status.
     * 
     * @return array|null
     */
    protected function getSupportAccessStatus()
    {
        $config = SupportAccessConfiguration::first();
        
        if (!$config) {
            return null;
        }

        $now = now();
        $isActive = $config->is_enabled && 
                   (!$config->start_date || $now->gte($config->start_date)) &&
                   (!$config->end_date || $now->lte($config->end_date));

        $remainingDays = null;
        if ($isActive && $config->end_date) {
            $remainingDays = max(0, now()->diffInDays($config->end_date, false));
        }

        return [
            'is_enabled' => $config->is_enabled,
            'is_active' => $isActive,
            'start_date' => $config->start_date,
            'end_date' => $config->end_date,
            'remaining_days' => $remainingDays,
            'allowed_modules' => $config->allowed_modules ?? [],
            'enabled_by' => $config->enabledBy,
            'last_updated' => $config->last_updated_at ?? $config->updated_at,
        ];
    }

    /**
     * Get role access overview.
     * 
     * @return array
     */
    protected function getRoleAccessOverview()
    {
        $roles = ['admin', 'manager', 'crm', 'broker', 'support'];
        $overview = [];
        
        foreach ($roles as $role) {
            $config = RoleAccessConfiguration::getForRole($role);
            $overview[$role] = [
                'login_enabled' => $config->login_enabled,
                'allowed_modules' => $config->allowed_modules ?? [],
                'user_count' => User::where('role', $role)->count(),
                'active_users' => User::where('role', $role)->where('is_active', true)->count(),
            ];
        }
        
        return $overview;
    }

    /**
     * Get recent admin actions.
     * 
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    protected function getRecentAdminActions(int $limit = 10)
    {
        $adminUserIds = User::whereIn('role', ['super_admin', 'admin'])->pluck('id');
        
        return ActivityLog::whereIn('user_id', $adminUserIds)
            ->orWhere('action_type', 'like', '%admin%')
            ->orWhere('action_type', 'like', '%system%')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get system health checks.
     * 
     * @return array
     */
    protected function getSystemHealth()
    {
        return [
            'database_connection' => $this->checkDatabaseConnection(),
            'migrations_status' => $this->checkMigrationsStatus(),
            'cache_status' => $this->checkCacheStatus(),
            'storage_writable' => $this->checkStorageWritable(),
            'queue_status' => $this->checkQueueStatus(),
        ];
    }

    /**
     * Check database connection.
     * 
     * @return array
     */
    protected function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'ok', 'message' => 'Connected'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Connection failed'];
        }
    }

    /**
     * Check migrations status.
     * 
     * @return array
     */
    protected function checkMigrationsStatus()
    {
        try {
            $migrations = DB::table('migrations')->count();
            return ['status' => 'ok', 'message' => "$migrations migrations run"];
        } catch (\Exception $e) {
            return ['status' => 'warning', 'message' => 'Unable to check'];
        }
    }

    /**
     * Check cache status.
     * 
     * @return array
     */
    protected function checkCacheStatus()
    {
        try {
            cache()->put('health_check', 'ok', 1);
            $value = cache()->get('health_check');
            return ['status' => $value === 'ok' ? 'ok' : 'warning', 'message' => 'Cache operational'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Cache not working'];
        }
    }

    /**
     * Check if storage is writable.
     * 
     * @return array
     */
    protected function checkStorageWritable()
    {
        $storagePath = storage_path();
        $isWritable = is_writable($storagePath);
        return [
            'status' => $isWritable ? 'ok' : 'error',
            'message' => $isWritable ? 'Writable' : 'Not writable'
        ];
    }

    /**
     * Check queue status.
     * 
     * @return array
     */
    protected function checkQueueStatus()
    {
        // Basic check - in production, you might want to check queue workers
        return ['status' => 'ok', 'message' => 'Queue system available'];
    }

    /**
     * Get activity logs summary.
     * 
     * @param array $dateFilter
     * @return array
     */
    protected function getActivitySummary(array $dateFilter = [])
    {
        $query = ActivityLog::query();
        
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('created_at', '<=', $dateFilter['end_date']);
        }

        return [
            'total_logs' => (clone $query)->count(),
            'today_logs' => ActivityLog::whereDate('created_at', today())->count(),
            'by_action_type' => (clone $query)
                ->select('action_type', DB::raw('count(*) as count'))
                ->groupBy('action_type')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->pluck('count', 'action_type')
                ->toArray(),
        ];
    }

    /**
     * Get security alerts.
     * 
     * @return array
     */
    protected function getSecurityAlerts()
    {
        $alerts = [];
        
        // Check for failed login attempts in last 24 hours
        $recentFailedLogins = ActivityLog::where('action_type', 'failed_login')
            ->where('created_at', '>=', now()->subHours(24))
            ->count();
        
        if ($recentFailedLogins > 50) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'High Failed Login Attempts',
                'message' => "$recentFailedLogins failed login attempts in last 24 hours",
                'action' => route('admin.activity-logs.index', ['action_type' => 'failed_login']),
            ];
        }
        
        // Check for inactive Super Admin accounts
        $inactiveSuperAdmins = User::where('role', 'super_admin')
            ->where('is_active', false)
            ->count();
        
        if ($inactiveSuperAdmins > 0) {
            $alerts[] = [
                'type' => 'info',
                'title' => 'Inactive Super Admin Accounts',
                'message' => "$inactiveSuperAdmins Super Admin account(s) are inactive",
                'action' => route('admin.users.index', ['role' => 'super_admin']),
            ];
        }
        
        // Check for expired support access
        $expiredSupport = SupportAccessConfiguration::where('is_enabled', true)
            ->where('end_date', '<', now())
            ->exists();
        
        if ($expiredSupport) {
            $alerts[] = [
                'type' => 'warning',
                'title' => 'Expired Support Access',
                'message' => 'Support access has expired but is still enabled',
                'action' => route('admin.support-access.index'),
            ];
        }

        return $alerts;
    }

    /**
     * Create a database backup.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function backupDatabase(Request $request)
    {
        try {
            $user = auth()->user();
            
            // Get database configuration
            $config = config('database.connections.mysql');
            $database = $config['database'];
            $username = $config['username'];
            $password = $config['password'];
            $host = $config['host'];
            $port = $config['port'] ?? 3306;
            
            // Create backups directory if it doesn't exist
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            
            // Generate backup filename with timestamp
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "akasha_crm_backup_{$timestamp}.sql";
            $filePath = $backupDir . '/' . $filename;
            
            // Build mysqldump command
            $command = sprintf(
                'mysqldump --host=%s --port=%s --user=%s --password=%s %s > %s 2>&1',
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($filePath)
            );
            
            // Execute backup command
            $output = [];
            $returnVar = 0;
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0 || !file_exists($filePath)) {
                // Try alternative method if mysqldump fails (using Laravel's DB facade)
                $this->createBackupUsingPHP($filePath);
            }
            
            // Verify backup file exists and has content
            if (!file_exists($filePath) || filesize($filePath) === 0) {
                throw new \Exception('Backup file was not created or is empty.');
            }
            
            // Log the backup activity
            if (class_exists(\App\Services\ActivityLogService::class)) {
                $activityLog = app(\App\Services\ActivityLogService::class);
                $activityLog->log(
                    'database_backup',
                    "Database backup created: {$filename} (" . $this->formatBytes(filesize($filePath)) . ")",
                    'System',
                    null,
                    null,
                    null,
                    ['filename' => $filename, 'file_size' => filesize($filePath), 'file_path' => $filePath],
                    'success',
                    null,
                    $user->id
                );
            }
            
            // If download requested, return file download response
            if ($request->get('download') === '1') {
                return response()->download($filePath, $filename, [
                    'Content-Type' => 'application/sql',
                ])->deleteFileAfterSend(false);
            }
            
            return back()->with('success', "Database backup created successfully: {$filename} (" . $this->formatBytes(filesize($filePath)) . ")");
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create database backup: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Create backup using PHP (fallback method).
     * 
     * @param string $filePath
     * @return void
     */
    protected function createBackupUsingPHP(string $filePath)
    {
        $config = config('database.connections.mysql');
        $database = $config['database'];
        
        $fp = fopen($filePath, 'w');
        
        // Write header
        fwrite($fp, "-- Akasa Group Database Backup\n");
        fwrite($fp, "-- Generated: " . now()->format('Y-m-d H:i:s') . "\n");
        fwrite($fp, "-- Database: {$database}\n\n");
        fwrite($fp, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
        fwrite($fp, "SET FOREIGN_KEY_CHECKS = 0;\n");
        fwrite($fp, "START TRANSACTION;\n");
        fwrite($fp, "SET time_zone = \"+00:00\";\n\n");
        
        // Get all tables
        $tables = DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_' . $database;
        
        foreach ($tables as $table) {
            $tableName = $table->$tableKey;
            $this->exportTable($fp, $tableName);
        }
        
        // Write footer
        fwrite($fp, "\nCOMMIT;\n");
        fwrite($fp, "SET FOREIGN_KEY_CHECKS = 1;\n");
        
        fclose($fp);
    }
    
    /**
     * Export a single table to backup file.
     * 
     * @param resource $fp
     * @param string $tableName
     * @return void
     */
    protected function exportTable($fp, string $tableName)
    {
        // Get table structure
        $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
        $createTableSql = $createTable[0]->{'Create Table'};
        
        fwrite($fp, "\n-- Table structure for table `{$tableName}`\n");
        fwrite($fp, "DROP TABLE IF EXISTS `{$tableName}`;\n");
        fwrite($fp, $createTableSql . ";\n\n");
        
        // Get table data
        $rows = DB::table($tableName)->get();
        
        if ($rows->count() > 0) {
            fwrite($fp, "-- Dumping data for table `{$tableName}`\n");
            
            $chunks = $rows->chunk(100);
            foreach ($chunks as $chunk) {
                $values = [];
                foreach ($chunk as $row) {
                    $rowValues = [];
                    foreach ((array)$row as $value) {
                        if ($value === null) {
                            $rowValues[] = 'NULL';
                        } else {
                            $rowValues[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $values[] = '(' . implode(',', $rowValues) . ')';
                }
                
                $columns = implode('`, `', array_keys((array)$chunk->first()));
                fwrite($fp, "INSERT INTO `{$tableName}` (`{$columns}`) VALUES\n");
                fwrite($fp, implode(",\n", $values) . ";\n\n");
            }
        }
    }
    
    /**
     * List database backups.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function listBackups()
    {
        $backupDir = storage_path('app/backups');
        
        if (!file_exists($backupDir)) {
            return response()->json(['backups' => []]);
        }
        
        $files = glob($backupDir . '/akasha_crm_backup_*.sql');
        $backups = [];
        
        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'size' => $this->formatBytes(filesize($file)),
                'size_bytes' => filesize($file),
                'created_at' => date('Y-m-d H:i:s', filemtime($file)),
                'download_url' => route('super-admin.database-backup.download', ['filename' => basename($file)]),
                'delete_url' => route('super-admin.database-backup.delete', ['filename' => basename($file)]),
            ];
        }
        
        // Sort by creation date (newest first)
        usort($backups, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return response()->json(['backups' => $backups]);
    }
    
    /**
     * Download a database backup.
     * 
     * @param string $filename
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function downloadBackup(string $filename)
    {
        // Security: Only allow backup files
        if (!preg_match('/^akasha_crm_backup_.*\.sql$/', $filename)) {
            abort(403, 'Invalid backup filename');
        }
        
        $filePath = storage_path('app/backups/' . $filename);
        
        if (!file_exists($filePath)) {
            return back()->withErrors(['error' => 'Backup file not found']);
        }
        
        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/sql',
        ]);
    }
    
    /**
     * Delete a database backup.
     * 
     * @param Request $request
     * @param string $filename
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function deleteBackup(Request $request, string $filename)
    {
        // Security: Only allow backup files
        if (!preg_match('/^akasha_crm_backup_.*\.sql$/', $filename)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid backup filename'], 403);
            }
            abort(403, 'Invalid backup filename');
        }
        
        $filePath = storage_path('app/backups/' . $filename);
        
        if (file_exists($filePath)) {
            unlink($filePath);
            
            // Log deletion
            if (class_exists(\App\Services\ActivityLogService::class)) {
                $activityLog = app(\App\Services\ActivityLogService::class);
                $activityLog->log(
                    'database_backup_deleted',
                    "Database backup deleted: {$filename}",
                    'System',
                    null,
                    null,
                    null,
                    ['filename' => $filename],
                    'success',
                    null,
                    auth()->id()
                );
            }
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => "Backup file deleted: {$filename}"]);
            }
            
            return back()->with('success', "Backup file deleted: {$filename}");
        }
        
        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => 'Backup file not found'], 404);
        }
        
        return back()->withErrors(['error' => 'Backup file not found']);
    }
    
    /**
     * Format bytes to human readable format.
     * 
     * @param int $bytes
     * @return string
     */
    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
