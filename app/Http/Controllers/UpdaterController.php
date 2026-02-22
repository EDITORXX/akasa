<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Services\InstallerService;

/**
 * Updater Controller
 * 
 * Handles system updates for future versions.
 * Allows uploading ZIP file and updating the system safely.
 */
class UpdaterController extends Controller
{
    protected $installerService;

    public function __construct(InstallerService $installerService)
    {
        $this->middleware(function ($request, $next) {
            // Only Super Admin can access updater
            $user = auth()->user();
            if (!$user || !$user->isSuperAdmin()) {
                abort(403, 'Access denied. Super Admin access required.');
            }
            return $next($request);
        });

        $this->installerService = $installerService;
    }

    /**
     * Show updater page.
     */
    public function index()
    {
        $currentVersion = $this->getCurrentVersion();
        $updateHistory = $this->getUpdateHistory();

        return view('admin.updater.index', [
            'currentVersion' => $currentVersion,
            'updateHistory' => $updateHistory,
        ]);
    }

    /**
     * Handle update upload and process.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'update_file' => 'required|file|mimes:zip|max:102400', // Max 100MB
            'backup_database' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Step 1: Create database backup if requested
            if ($request->has('backup_database')) {
                $this->createDatabaseBackup();
            }

            // Step 2: Upload and extract update file
            $updatePath = $this->uploadAndExtractUpdate($request->file('update_file'));

            // Step 3: Validate update files
            $this->validateUpdateFiles($updatePath);

            // Step 4: Backup current files
            $this->backupCurrentFiles();

            // Step 5: Apply update files
            $this->applyUpdateFiles($updatePath);

            // Step 6: Run migrations
            Artisan::call('migrate', ['--force' => true]);

            // Step 7: Clear caches
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');

            // Step 8: Record update in history
            $this->recordUpdate($request->file('update_file')->getClientOriginalName());

            // Step 9: Clean up temporary files
            File::deleteDirectory($updatePath);

            return redirect()->route('updater.index')
                ->with('success', 'System updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Update failed: ' . $e->getMessage());
            
            return back()->withErrors(['update' => 'Update failed: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Create database backup.
     */
    protected function createDatabaseBackup()
    {
        try {
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            $backupDir = storage_path('app/backups');
            if (!File::isDirectory($backupDir)) {
                File::makeDirectory($backupDir, 0755, true);
            }

            $backupFile = $backupDir . '/backup_' . date('Y-m-d_H-i-s') . '.sql';
            
            $command = sprintf(
                'mysqldump --host=%s --user=%s --password=%s %s > %s',
                escapeshellarg($host),
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($database),
                escapeshellarg($backupFile)
            );

            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                throw new \Exception('Database backup failed');
            }

            return $backupFile;
        } catch (\Exception $e) {
            \Log::warning('Database backup failed: ' . $e->getMessage());
            throw new \Exception('Could not create database backup: ' . $e->getMessage());
        }
    }

    /**
     * Upload and extract update file.
     */
    protected function uploadAndExtractUpdate($file)
    {
        try {
            $uploadDir = storage_path('app/updates');
            if (!File::isDirectory($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            // Store uploaded file
            $zipPath = $file->storeAs('updates', 'update_' . time() . '.zip');

            // Extract ZIP file
            $extractPath = storage_path('app/updates/extracted_' . time());
            File::makeDirectory($extractPath, 0755, true);

            $zip = new \ZipArchive();
            if ($zip->open(storage_path('app/' . $zipPath)) === TRUE) {
                $zip->extractTo($extractPath);
                $zip->close();
            } else {
                throw new \Exception('Could not extract update file');
            }

            // Delete ZIP file
            File::delete(storage_path('app/' . $zipPath));

            return $extractPath;
        } catch (\Exception $e) {
            throw new \Exception('Failed to upload and extract update: ' . $e->getMessage());
        }
    }

    /**
     * Validate update files.
     */
    protected function validateUpdateFiles($updatePath)
    {
        // Check for critical files
        $requiredFiles = [
            'app',
            'config',
            'database/migrations',
            'public',
        ];

        foreach ($requiredFiles as $file) {
            if (!File::exists($updatePath . '/' . $file)) {
                throw new \Exception("Update package is missing required directory: {$file}");
            }
        }

        return true;
    }

    /**
     * Backup current files.
     */
    protected function backupCurrentFiles()
    {
        try {
            $backupDir = storage_path('app/backups/files_' . date('Y-m-d_H-i-s'));
            File::makeDirectory($backupDir, 0755, true);

            // Backup critical directories
            $directoriesToBackup = [
                'app' => base_path('app'),
                'config' => base_path('config'),
                'database' => base_path('database'),
                'public' => base_path('public'),
                'resources' => base_path('resources'),
            ];

            foreach ($directoriesToBackup as $name => $source) {
                if (File::isDirectory($source)) {
                    File::copyDirectory($source, $backupDir . '/' . $name);
                }
            }

            return $backupDir;
        } catch (\Exception $e) {
            \Log::warning('File backup failed: ' . $e->getMessage());
            // Don't throw - file backup is not critical
        }
    }

    /**
     * Apply update files.
     */
    protected function applyUpdateFiles($updatePath)
    {
        try {
            // Copy updated files
            $directoriesToUpdate = [
                'app' => base_path('app'),
                'config' => base_path('config'),
                'database' => base_path('database'),
                'public' => base_path('public'),
                'resources' => base_path('resources'),
            ];

            foreach ($directoriesToUpdate as $name => $target) {
                $source = $updatePath . '/' . $name;
                
                if (File::isDirectory($source)) {
                    // Copy files recursively
                    File::copyDirectory($source, $target, true);
                }
            }

            return true;
        } catch (\Exception $e) {
            throw new \Exception('Failed to apply update files: ' . $e->getMessage());
        }
    }

    /**
     * Record update in history.
     */
    protected function recordUpdate($filename)
    {
        try {
            $historyFile = storage_path('app/update_history.json');
            
            $history = [];
            if (File::exists($historyFile)) {
                $history = json_decode(File::get($historyFile), true) ?? [];
            }

            $history[] = [
                'filename' => $filename,
                'version' => $this->getCurrentVersion(),
                'updated_at' => now()->toDateTimeString(),
                'updated_by' => auth()->user()->id,
            ];

            File::put($historyFile, json_encode($history, JSON_PRETTY_PRINT));
        } catch (\Exception $e) {
            \Log::warning('Failed to record update history: ' . $e->getMessage());
        }
    }

    /**
     * Get current version.
     */
    protected function getCurrentVersion(): string
    {
        // Try to get version from composer.json
        try {
            $composer = json_decode(File::get(base_path('composer.json')), true);
            return $composer['version'] ?? '1.0.0';
        } catch (\Exception $e) {
            return '1.0.0';
        }
    }

    /**
     * Get update history.
     */
    protected function getUpdateHistory(): array
    {
        try {
            $historyFile = storage_path('app/update_history.json');
            
            if (File::exists($historyFile)) {
                return json_decode(File::get($historyFile), true) ?? [];
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
    }
}
