<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use App\Services\InstallerService;

/**
 * Installer Controller
 * 
 * Handles step-by-step installation wizard with 6 steps:
 * 1. System Requirements Check
 * 2. Database Configuration
 * 3. App Configuration
 * 4. Mail Configuration
 * 5. Logo Upload
 * 6. Installation
 */
class InstallerController extends Controller
{
    protected $installerService;

    public function __construct(InstallerService $installerService)
    {
        $this->installerService = $installerService;
    }

    /**
     * Show installation wizard - Step 1: System Requirements
     */
    public function index()
    {
        // Check if already installed
        if (File::exists(storage_path('installed.lock'))) {
            return redirect()->route('login')
                ->with('error', 'Application is already installed.');
        }

        $requirements = $this->installerService->checkSystemRequirements();

        return view('installer.wizard', [
            'step' => 1,
            'requirements' => $requirements,
        ]);
    }

    /**
     * Show specific step in wizard.
     */
    public function step(Request $request, $step)
    {
        // Check if already installed
        if (File::exists(storage_path('installed.lock'))) {
            return redirect()->route('login')
                ->with('error', 'Application is already installed.');
        }

        $step = (int)$step;
        
        if ($step < 1 || $step > 6) {
            return redirect()->route('installer.index');
        }

        // For step 1, show requirements check
        if ($step === 1) {
            $requirements = $this->installerService->checkSystemRequirements();
            
            if (!$requirements['overall']) {
                return view('installer.wizard', [
                    'step' => 1,
                    'requirements' => $requirements,
                ]);
            }
        }

        return view('installer.wizard', [
            'step' => $step,
            'requirements' => $step === 1 ? $this->installerService->checkSystemRequirements() : null,
        ]);
    }

    /**
     * Validate step data.
     */
    public function validateStep(Request $request, $step)
    {
        $step = (int)$step;
        
        switch ($step) {
            case 2: // Database Configuration
                return $this->validateDatabaseConfig($request);
            case 3: // App Configuration
                return $this->validateAppConfig($request);
            case 4: // Mail Configuration
                return $this->validateMailConfig($request);
            case 5: // Logo Upload (optional)
                return response()->json(['valid' => true]);
            default:
                return response()->json(['valid' => false, 'message' => 'Invalid step']);
        }
    }

    /**
     * Validate database configuration.
     */
    protected function validateDatabaseConfig(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'db_host' => 'required|string|max:255',
            'db_port' => 'nullable|integer|min:1|max:65535',
            'db_name' => 'required|string|max:255',
            'db_user' => 'required|string|max:255',
            'db_password' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Test database connection
        try {
            $this->installerService->testDatabaseConnection([
                'host' => $request->db_host,
                'port' => $request->db_port ?? 3306,
                'database' => $request->db_name,
                'username' => $request->db_user,
                'password' => $request->db_password,
            ]);

            // Try to create database if not exists
            $this->installerService->createDatabaseIfNotExists([
                'host' => $request->db_host,
                'username' => $request->db_user,
                'password' => $request->db_password,
                'database' => $request->db_name,
            ]);

            return response()->json(['valid' => true, 'message' => 'Database connection successful']);
        } catch (\Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Validate app configuration.
     */
    protected function validateAppConfig(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url|max:255',
            'app_timezone' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * Validate mail configuration.
     */
    protected function validateMailConfig(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mail_mailer' => 'required|string|in:smtp,sendmail,mailgun,ses,postmark',
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string|in:tls,ssl',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * Handle final installation.
     */
    public function install(Request $request)
    {
        // Check if already installed
        if (File::exists(storage_path('installed.lock'))) {
            return redirect()->route('login')
                ->with('error', 'Application is already installed.');
        }

        // Validate all required fields
        $validator = Validator::make($request->all(), [
            // Database
            'db_host' => 'required|string|max:255',
            'db_port' => 'nullable|integer|min:1|max:65535',
            'db_name' => 'required|string|max:255',
            'db_user' => 'required|string|max:255',
            'db_password' => 'nullable|string',
            
            // App
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url|max:255',
            'app_timezone' => 'nullable|string|max:50',
            
            // Admin
            'admin_name' => 'required|string|max:255',
            'admin_username' => 'nullable|string|max:255',
            'admin_email' => 'required|email|max:255',
            'admin_phone' => 'nullable|string|max:20',
            'admin_password' => 'required|string|min:8',
            
            // Mail
            'mail_mailer' => 'required|string|in:smtp,sendmail,mailgun,ses,postmark',
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string|in:tls,ssl',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
            
            // Logo (optional)
            'logo' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Step 1: Test database connection
            $this->installerService->testDatabaseConnection([
                'host' => $request->db_host,
                'port' => $request->db_port ?? 3306,
                'database' => $request->db_name,
                'username' => $request->db_user,
                'password' => $request->db_password,
            ]);

            // Step 2: Create database if not exists
            $this->installerService->createDatabaseIfNotExists([
                'host' => $request->db_host,
                'username' => $request->db_user,
                'password' => $request->db_password,
                'database' => $request->db_name,
            ]);

            // Step 3: Generate .env file
            $this->installerService->generateEnvFile([
                'app_name' => $request->app_name,
                'app_url' => $request->app_url,
                'app_timezone' => $request->app_timezone ?? 'UTC',
                'db_host' => $request->db_host,
                'db_port' => $request->db_port ?? 3306,
                'db_name' => $request->db_name,
                'db_user' => $request->db_user,
                'db_password' => $request->db_password,
                'mail_mailer' => $request->mail_mailer,
                'mail_host' => $request->mail_host,
                'mail_port' => $request->mail_port,
                'mail_username' => $request->mail_username,
                'mail_password' => $request->mail_password,
                'mail_encryption' => $request->mail_encryption,
                'mail_from_address' => $request->mail_from_address,
            ]);

            // Step 4: Optimize application (clear cache, generate key, etc.)
            $this->installerService->optimizeApplication();

            // Step 5: Run migrations
            $this->installerService->runMigrations();

            // Step 6: Run seeders
            $this->installerService->runSeeders();

            // Step 7: Create admin user
            $this->installerService->createAdminUser([
                'name' => $request->admin_name,
                'username' => $request->admin_username ?? 'superadmin',
                'email' => $request->admin_email,
                'phone' => $request->admin_phone ?? '9999999999',
                'password' => $request->admin_password,
            ]);

            // Step 8: Upload logo if provided
            if ($request->hasFile('logo')) {
                $this->installerService->uploadLogo($request->file('logo'));
            }

            // Step 9: Fix permissions
            $this->installerService->fixPermissions();

            // Step 10: Create installation lock file
            $this->installerService->createLockFile();

            // Step 11: Cache config for performance
            try {
                \Illuminate\Support\Facades\Artisan::call('config:cache');
            } catch (\Exception $e) {
                // Ignore config cache errors
            }

            return redirect()->route('login')
                ->with('success', 'Installation completed successfully! You can now login with your admin credentials.');
        } catch (\Exception $e) {
            // Log error but don't expose sensitive details
            \Log::error('Installation failed: ' . $e->getMessage());
            
            return back()->withErrors(['installation' => 'Installation failed: ' . $this->getSafeErrorMessage($e)])
                ->withInput();
        }
    }

    /**
     * Get safe error message (hide sensitive information).
     */
    protected function getSafeErrorMessage(\Exception $e): string
    {
        $message = $e->getMessage();
        
        // Hide database credentials
        $message = preg_replace('/password\s*[:=]\s*\S+/i', 'password=***', $message);
        $message = preg_replace('/DB_PASSWORD\s*[:=]\s*\S+/i', 'DB_PASSWORD=***', $message);
        
        return $message;
    }
}