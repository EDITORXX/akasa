<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * Installer Service
 * 
 * Handles installation process including system checks, database setup, and configuration.
 */
class InstallerService
{
    /**
     * Check system requirements.
     * 
     * @return array
     */
    public function checkSystemRequirements(): array
    {
        $requirements = [
            'php_version' => [
                'label' => 'PHP Version',
                'required' => '8.2.0',
                'current' => PHP_VERSION,
                'satisfied' => version_compare(PHP_VERSION, '8.2.0', '>='),
                'message' => version_compare(PHP_VERSION, '8.2.0', '>=') 
                    ? 'PHP version is compatible' 
                    : 'PHP 8.2 or higher is required',
            ],
            'extensions' => [],
            'permissions' => [],
            'overall' => true,
        ];

        // Check required PHP extensions
        $requiredExtensions = [
            'pdo' => 'PDO',
            'pdo_mysql' => 'PDO MySQL',
            'mbstring' => 'Multibyte String',
            'openssl' => 'OpenSSL',
            'fileinfo' => 'Fileinfo',
            'tokenizer' => 'Tokenizer',
            'json' => 'JSON',
            'ctype' => 'Ctype',
            'xml' => 'XML',
            'curl' => 'cURL',
            'zip' => 'ZIP',
        ];

        foreach ($requiredExtensions as $ext => $name) {
            $loaded = extension_loaded($ext);
            $requirements['extensions'][$ext] = [
                'label' => $name,
                'extension' => $ext,
                'satisfied' => $loaded,
                'message' => $loaded ? "{$name} extension is loaded" : "{$name} extension is missing",
            ];
            
            if (!$loaded) {
                $requirements['overall'] = false;
            }
        }

        // Check directory permissions
        $directories = [
            'storage' => [
                'path' => storage_path(),
                'label' => 'Storage Directory',
                'required' => true,
            ],
            'storage/app' => [
                'path' => storage_path('app'),
                'label' => 'Storage App Directory',
                'required' => true,
            ],
            'storage/framework' => [
                'path' => storage_path('framework'),
                'label' => 'Framework Storage',
                'required' => true,
            ],
            'storage/logs' => [
                'path' => storage_path('logs'),
                'label' => 'Logs Directory',
                'required' => true,
            ],
            'bootstrap/cache' => [
                'path' => base_path('bootstrap/cache'),
                'label' => 'Bootstrap Cache',
                'required' => true,
            ],
        ];

        foreach ($directories as $key => $dir) {
            $exists = is_dir($dir['path']);
            $writable = $exists && is_writable($dir['path']);
            
            // Try to create if doesn't exist
            if (!$exists) {
                @File::makeDirectory($dir['path'], 0755, true);
                $exists = is_dir($dir['path']);
                $writable = $exists && is_writable($dir['path']);
            }
            
            $satisfied = $exists && $writable;
            
            if (!$satisfied && $dir['required']) {
                $requirements['overall'] = false;
            }
            
            $requirements['permissions'][$key] = [
                'label' => $dir['label'],
                'path' => $dir['path'],
                'exists' => $exists,
                'writable' => $writable,
                'satisfied' => $satisfied,
                'message' => $satisfied 
                    ? "{$dir['label']} is writable" 
                    : ($exists ? "{$dir['label']} is not writable" : "{$dir['label']} does not exist"),
                'permission' => $exists ? substr(sprintf('%o', fileperms($dir['path'])), -4) : 'N/A',
            ];
        }

        // Check PHP version requirement
        if (!$requirements['php_version']['satisfied']) {
            $requirements['overall'] = false;
        }

        return $requirements;
    }

    /**
     * Test database connection.
     * 
     * @param array $config
     * @return bool
     * @throws \Exception
     */
    public function testDatabaseConnection(array $config): bool
    {
        try {
            $connection = @mysqli_connect(
                $config['host'],
                $config['username'],
                $config['password'] ?? '',
                $config['database']
            );

            if (!$connection) {
                throw new \Exception('Could not connect to database. Please check your credentials.');
            }

            mysqli_close($connection);
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Database connection failed: ' . $e->getMessage());
        }
    }

    /**
     * Create database if it doesn't exist.
     * 
     * @param array $config
     * @return bool
     */
    public function createDatabaseIfNotExists(array $config): bool
    {
        try {
            // Connect to MySQL server (without database)
            $connection = @mysqli_connect(
                $config['host'],
                $config['username'],
                $config['password'] ?? ''
            );

            if ($connection) {
                // Check if database exists
                $result = mysqli_query($connection, "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . mysqli_real_escape_string($connection, $config['database']) . "'");
                
                if (mysqli_num_rows($result) == 0) {
                    // Database doesn't exist, try to create it
                    mysqli_query($connection, "CREATE DATABASE IF NOT EXISTS `" . mysqli_real_escape_string($connection, $config['database']) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                }
                
                mysqli_close($connection);
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            // Ignore database creation errors (user might not have CREATE privilege)
            return false;
        }
    }

    /**
     * Generate .env file.
     * 
     * @param array $config
     * @return bool
     */
    public function generateEnvFile(array $config): bool
    {
        $envPath = base_path('.env');
        $envExamplePath = base_path('.env.example');
        
        // If .env doesn't exist, copy from .env.example or create minimal
        if (!File::exists($envPath)) {
            if (File::exists($envExamplePath)) {
                File::copy($envExamplePath, $envPath);
            } else {
                // Create minimal .env file
                File::put($envPath, $this->getDefaultEnvContent());
            }
        }

        // Read .env file
        $envContent = File::get($envPath);
        
        // Prepare updates
        $envUpdates = [
            'APP_NAME' => '"' . addslashes($config['app_name']) . '"',
            'APP_ENV' => 'production',
            'APP_DEBUG' => 'false',
            'APP_URL' => $config['app_url'] ?? 'http://localhost',
            'APP_TIMEZONE' => $config['app_timezone'] ?? 'UTC',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $config['db_host'],
            'DB_PORT' => $config['db_port'] ?? '3306',
            'DB_DATABASE' => $config['db_name'],
            'DB_USERNAME' => $config['db_user'],
            'DB_PASSWORD' => $config['db_password'] ? '"' . addslashes($config['db_password']) . '"' : '',
        ];

        // Add mail configuration if provided
        if (isset($config['mail_host'])) {
            $envUpdates['MAIL_MAILER'] = $config['mail_mailer'] ?? 'smtp';
            $envUpdates['MAIL_HOST'] = $config['mail_host'];
            $envUpdates['MAIL_PORT'] = $config['mail_port'] ?? '587';
            $envUpdates['MAIL_USERNAME'] = $config['mail_username'] ?? '';
            $envUpdates['MAIL_PASSWORD'] = $config['mail_password'] ? '"' . addslashes($config['mail_password']) . '"' : '';
            $envUpdates['MAIL_ENCRYPTION'] = $config['mail_encryption'] ?? 'tls';
            $envUpdates['MAIL_FROM_ADDRESS'] = $config['mail_from_address'] ?? $config['app_name'] ?? 'noreply@example.com';
            $envUpdates['MAIL_FROM_NAME'] = '"' . addslashes($config['app_name'] ?? 'Akasa Group') . '"';
        }

        // Update or add each setting
        foreach ($envUpdates as $key => $value) {
            // Replace existing or add new
            if (preg_match("/^{$key}=.*$/m", $envContent)) {
                $envContent = preg_replace("/^{$key}=.*$/m", "{$key}={$value}", $envContent);
            } else {
                $envContent .= "\n{$key}={$value}";
            }
        }

        // Write updated .env file
        File::put($envPath, $envContent);
        
        return true;
    }

    /**
     * Get default .env content.
     * 
     * @return string
     */
    protected function getDefaultEnvContent(): string
    {
        return <<<ENV
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
ENV;
    }

    /**
     * Run database migrations.
     * 
     * @return bool
     * @throws \Exception
     */
    public function runMigrations(): bool
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Migration failed: ' . $e->getMessage());
        }
    }

    /**
     * Run database seeders.
     * 
     * @return bool
     * @throws \Exception
     */
    public function runSeeders(): bool
    {
        try {
            Artisan::call('db:seed', ['--force' => true]);
            return true;
        } catch (\Exception $e) {
            throw new \Exception('Seeding failed: ' . $e->getMessage());
        }
    }

    /**
     * Create admin user.
     * 
     * @param array $adminData
     * @return User
     */
    public function createAdminUser(array $adminData): User
    {
        // Check if Super Admin already exists (from seeder)
        $existingSuperAdmin = User::where('role', 'super_admin')->first();
        
        if ($existingSuperAdmin) {
            // Update with installer-provided credentials
            $existingSuperAdmin->update([
                'name' => $adminData['name'],
                'username' => $adminData['username'] ?? 'superadmin',
                'email' => $adminData['email'],
                'pin' => $adminData['password'], // PIN (plain text as per system design)
                'phone_number' => $adminData['phone'] ?? '9999999999',
                'is_active' => true,
            ]);
            return $existingSuperAdmin;
        }

        // Create new Super Admin user
        $superAdmin = User::create([
            'name' => $adminData['name'],
            'username' => $adminData['username'] ?? 'superadmin',
            'email' => $adminData['email'],
            'pin' => $adminData['password'], // PIN (plain text as per system design)
            'phone_number' => $adminData['phone'] ?? '9999999999',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        return $superAdmin;
    }

    /**
     * Upload logo.
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @return string|null
     */
    public function uploadLogo($file): ?string
    {
        try {
            // Create logo directory if not exists
            if (!Storage::exists('public/logo')) {
                Storage::makeDirectory('public/logo');
            }

            // Delete existing logo
            Storage::delete(Storage::files('public/logo'));

            // Store new logo
            $logoPath = $file->store('public/logo');
            $logoUrl = Storage::url($logoPath);

            // Save to settings table if exists
            if (\Schema::hasTable('general_settings')) {
                DB::table('general_settings')->updateOrInsert(
                    ['key' => 'logo_path'],
                    ['value' => $logoUrl, 'updated_at' => now()]
                );
            }

            return $logoUrl;
        } catch (\Exception $e) {
            \Log::warning('Logo upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create installation lock file.
     * 
     * @return bool
     */
    public function createLockFile(): bool
    {
        try {
            File::put(storage_path('installed.lock'), now()->toDateTimeString());
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Clear and cache configuration.
     * 
     * @return void
     */
    public function optimizeApplication(): void
    {
        try {
            // Clear config cache to load new .env
            if (File::exists(base_path('bootstrap/cache/config.php'))) {
                File::delete(base_path('bootstrap/cache/config.php'));
            }

            // Generate application key
            Artisan::call('key:generate', ['--force' => true]);

            // Create storage link
            Artisan::call('storage:link');

            // Clear all caches
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
        } catch (\Exception $e) {
            \Log::warning('Optimization failed: ' . $e->getMessage());
        }
    }

    /**
     * Fix directory permissions.
     * 
     * @return void
     */
    public function fixPermissions(): void
    {
        $directories = [
            storage_path(),
            storage_path('app'),
            storage_path('app/public'),
            storage_path('framework'),
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            storage_path('logs'),
            base_path('bootstrap/cache'),
        ];

        foreach ($directories as $directory) {
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            @chmod($directory, 0755);
        }
    }
}
