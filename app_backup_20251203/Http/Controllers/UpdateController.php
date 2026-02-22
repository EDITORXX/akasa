<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

/**
 * UpdateController
 * 
 * Handles application updates via ZIP file upload.
 * Creates backups, validates updates, applies changes, and manages rollback.
 */
class UpdateController extends Controller
{
    /**
     * Show update form.
     */
    public function index()
    {
        return view('admin.update.index');
    }

    /**
     * Show preview form.
     */
    public function preview()
    {
        return view('admin.update.preview');
    }

    /**
     * Handle update preview (dry-run).
     */
    public function analyzePreview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'update_file' => 'required|file|mimes:zip|max:102400', // 100MB max
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $zipFile = $request->file('update_file');
            $preview = $this->analyzeUpdateZip($zipFile);

            return view('admin.update.preview', [
                'preview' => $preview,
                'filename' => $zipFile->getClientOriginalName(),
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['update_file' => 'Failed to analyze update: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Apply update.
     */
    public function apply(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'update_file' => 'required|file|mimes:zip|max:102400',
            'include_vendor' => 'boolean',
            'confirm' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $zipFile = $request->file('update_file');
            $includeVendor = $request->boolean('include_vendor', false);

            // Step 1: Create full backup
            $backupPath = $this->createBackup($includeVendor);

            // Step 2: Extract update ZIP
            $extractPath = $this->extractUpdateZip($zipFile);

            // Step 3: Validate extracted files
            $this->validateExtractedFiles($extractPath);

            // Step 4: Apply update (copy files)
            $filesChanged = $this->applyUpdate($extractPath, $includeVendor);

            // Step 5: Run composer dump-autoload if vendor not included
            if (!$includeVendor) {
                $this->runComposerDumpAutoload();
            }

            // Step 6: Run migrations if any
            $this->runMigrations();

            // Step 7: Clear caches
            $this->clearCaches();

            // Step 8: Write update log
            $this->writeUpdateLog([
                'timestamp' => now()->toDateTimeString(),
                'backup_path' => $backupPath,
                'files_changed' => count($filesChanged),
                'files' => $filesChanged,
                'include_vendor' => $includeVendor,
            ]);

            // Step 9: Cleanup temporary files
            File::deleteDirectory($extractPath);

            return redirect()->route('admin.update.index')
                ->with('success', 'Update applied successfully! ' . count($filesChanged) . ' files were updated. Backup stored at: ' . basename($backupPath));
        } catch (\Exception $e) {
            // Log error
            \Log::error('Update failed: ' . $e->getMessage());
            
            return back()->withErrors(['update' => 'Update failed: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Create full backup of application.
     */
    private function createBackup($includeVendor = false)
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $backupDir = storage_path('app/backups/' . $timestamp);
        File::makeDirectory($backupDir, 0755, true);

        // Backup database
        $this->backupDatabase($backupDir . '/database.sql');

        // Backup files
        $filesToBackup = [
            'app',
            'bootstrap',
            'config',
            'database',
            'public',
            'resources',
            'routes',
            '.env',
            'composer.json',
            'composer.lock',
            'package.json',
            'package-lock.json',
        ];

        if ($includeVendor) {
            $filesToBackup[] = 'vendor';
        }

        foreach ($filesToBackup as $item) {
            $sourcePath = base_path($item);
            if (File::exists($sourcePath)) {
                $destPath = $backupDir . '/' . $item;
                
                if (File::isDirectory($sourcePath)) {
                    File::copyDirectory($sourcePath, $destPath);
                } else {
                    File::copy($sourcePath, $destPath);
                }
            }
        }

        // Create backup info file
        File::put($backupDir . '/backup_info.json', json_encode([
            'timestamp' => $timestamp,
            'include_vendor' => $includeVendor,
            'app_version' => config('app.version', '1.0.0'),
            'laravel_version' => app()->version(),
        ], JSON_PRETTY_PRINT));

        return $backupDir;
    }

    /**
     * Backup database using mysqldump.
     */
    private function backupDatabase($outputFile)
    {
        try {
            $dbHost = config('database.connections.mysql.host', 'localhost');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username');
            $dbPass = config('database.connections.mysql.password');

            if (!$dbName) {
                return;
            }

            // Use mysqldump if available
            $command = sprintf(
                'mysqldump -h %s -u %s -p%s %s > %s 2>&1',
                escapeshellarg($dbHost),
                escapeshellarg($dbUser),
                escapeshellarg($dbPass),
                escapeshellarg($dbName),
                escapeshellarg($outputFile)
            );

            exec($command, $output, $returnVar);

            if ($returnVar !== 0 && !File::exists($outputFile)) {
                // Fallback: Use Laravel DB export
                $tables = DB::select('SHOW TABLES');
                $dbTables = [];
                foreach ($tables as $table) {
                    $dbTables[] = array_values((array)$table)[0];
                }

                $sql = "-- Database Backup\n";
                $sql .= "-- Generated: " . now()->toDateTimeString() . "\n\n";

                foreach ($dbTables as $table) {
                    $rows = DB::table($table)->get();
                    if ($rows->count() > 0) {
                        $sql .= "TRUNCATE TABLE `{$table}`;\n";
                        foreach ($rows as $row) {
                            $values = array_map(function($value) {
                                return is_null($value) ? 'NULL' : "'" . addslashes($value) . "'";
                            }, (array)$row);
                            $sql .= "INSERT INTO `{$table}` (`" . implode('`, `', array_keys((array)$row)) . "`) VALUES (" . implode(', ', $values) . ");\n";
                        }
                    }
                }

                File::put($outputFile, $sql);
            }
        } catch (\Exception $e) {
            \Log::warning('Database backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Extract update ZIP file.
     */
    private function extractUpdateZip($zipFile)
    {
        $extractPath = storage_path('app/temp/update_' . Str::random(10));
        File::makeDirectory($extractPath, 0755, true);

        $zip = new ZipArchive;
        if ($zip->open($zipFile->getRealPath()) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            throw new \Exception('Failed to extract ZIP file.');
        }

        return $extractPath;
    }

    /**
     * Validate extracted files (prevent path traversal).
     */
    private function validateExtractedFiles($extractPath)
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($extractPath),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relativePath = str_replace($extractPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
                
                // Prevent path traversal
                if (strpos($relativePath, '..') !== false) {
                    throw new \Exception('Invalid file path detected: ' . $relativePath);
                }
            }
        }
    }

    /**
     * Analyze update ZIP (dry-run mode).
     */
    private function analyzeUpdateZip($zipFile)
    {
        $tempPath = storage_path('app/temp/analyze_' . Str::random(10));
        File::makeDirectory($tempPath, 0755, true);

        $zip = new ZipArchive;
        $zip->open($zipFile->getRealPath());
        
        $files = [];
        $hasMigrations = false;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $filename = $zip->getNameIndex($i);
            
            // Skip directories
            if (substr($filename, -1) === '/') {
                continue;
            }

            // Check for migrations
            if (strpos($filename, 'database/migrations/') !== false) {
                $hasMigrations = true;
            }

            // Check if file exists in project
            $targetPath = base_path($filename);
            $exists = File::exists($targetPath);
            $isNew = !$exists;

            $files[] = [
                'path' => $filename,
                'exists' => $exists,
                'is_new' => $isNew,
                'size' => $zip->statIndex($i)['size'],
            ];
        }

        $zip->close();
        File::deleteDirectory($tempPath);

        return [
            'files' => $files,
            'total_files' => count($files),
            'new_files' => count(array_filter($files, fn($f) => $f['is_new'])),
            'updated_files' => count(array_filter($files, fn($f) => !$f['is_new'])),
            'has_migrations' => $hasMigrations,
        ];
    }

    /**
     * Apply update by copying files.
     */
    private function applyUpdate($extractPath, $includeVendor)
    {
        $filesChanged = [];
        
        // Find the actual project root in extracted files (might be in a subdirectory)
        $projectRoot = $this->findProjectRoot($extractPath);
        
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($projectRoot),
            RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relativePath = str_replace($projectRoot . DIRECTORY_SEPARATOR, '', $file->getPathname());
                
                // Skip vendor if not included
                if (!$includeVendor && strpos($relativePath, 'vendor/') === 0) {
                    continue;
                }

                // Skip certain files/directories
                $skipPatterns = [
                    '.git',
                    'node_modules',
                    'storage/logs',
                    'storage/app/backups',
                    'installed.lock',
                    '.env',
                    '.env.example',
                ];

                $shouldSkip = false;
                foreach ($skipPatterns as $pattern) {
                    if (strpos($relativePath, $pattern) !== false) {
                        $shouldSkip = true;
                        break;
                    }
                }

                if ($shouldSkip) {
                    continue;
                }

                $targetPath = base_path($relativePath);
                
                // Create directory if needed
                $targetDir = dirname($targetPath);
                if (!File::isDirectory($targetDir)) {
                    File::makeDirectory($targetDir, 0755, true);
                }

                // Copy file
                File::copy($file->getPathname(), $targetPath);
                $filesChanged[] = $relativePath;
            }
        }

        return $filesChanged;
    }

    /**
     * Find project root in extracted files.
     */
    private function findProjectRoot($extractPath)
    {
        // Check if app directory exists directly
        if (File::isDirectory($extractPath . '/app')) {
            return $extractPath;
        }

        // Check subdirectories
        $directories = File::directories($extractPath);
        foreach ($directories as $dir) {
            if (File::isDirectory($dir . '/app')) {
                return $dir;
            }
        }

        return $extractPath;
    }

    /**
     * Run composer dump-autoload.
     */
    private function runComposerDumpAutoload()
    {
        try {
            $command = 'composer dump-autoload --no-interaction --optimize';
            chdir(base_path());
            exec($command, $output, $returnVar);
            
            if ($returnVar !== 0) {
                \Log::warning('Composer dump-autoload failed. Please run manually: composer dump-autoload');
            }
        } catch (\Exception $e) {
            \Log::warning('Composer dump-autoload error: ' . $e->getMessage());
        }
    }

    /**
     * Run migrations.
     */
    private function runMigrations()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
        } catch (\Exception $e) {
            \Log::warning('Migration failed: ' . $e->getMessage());
            throw new \Exception('Migration failed. Please check your database connection and migrations.');
        }
    }

    /**
     * Clear application caches.
     */
    private function clearCaches()
    {
        try {
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
        } catch (\Exception $e) {
            \Log::warning('Cache clear warning: ' . $e->getMessage());
        }
    }

    /**
     * Write update log.
     */
    private function writeUpdateLog($data)
    {
        $logPath = storage_path('updates.log');
        $logEntry = [
            'date' => now()->toDateTimeString(),
            'action' => 'update_applied',
            'data' => $data,
        ];

        $logLine = json_encode($logEntry) . "\n";
        File::append($logPath, $logLine);
    }
}

