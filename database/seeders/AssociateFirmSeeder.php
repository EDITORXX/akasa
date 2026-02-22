<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Broker;
use App\Models\BrokerEmployee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssociateFirmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();
        
        try {
            // Check if firm already exists
            $existingFirm = Broker::where('company_name', 'ABC Real Estate Associates')->first();
            if ($existingFirm) {
                $this->command->info('Firm already exists: ABC Real Estate Associates');
                $this->command->info('Firm ID: ' . $existingFirm->id);
                $this->command->info('Employees: ' . $existingFirm->employees()->count());
                
                // Check and create individual if not exists
                $existingIndividual = Broker::where('company_name', 'Rajesh Kumar - Individual Broker')->first();
                if (!$existingIndividual) {
                    $individual = Broker::create([
                        'registration_type' => 'individual',
                        'company_name' => 'Rajesh Kumar - Individual Broker',
                        'owner_name' => 'Rajesh Kumar',
                        'address' => '456 Residential Area, Sector 10, Noida',
                        'contact_number' => '9876543240',
                        'email' => 'rajesh.kumar@example.com',
                        'verification_status' => 'verified',
                        'status' => 'active',
                        'verified_by' => 1,
                        'verified_at' => now(),
                    ]);

                    $individualUser = User::firstOrCreate(
                        ['username' => 'rajesh_individual'],
                        [
                            'phone_number' => '9876543240',
                            'pin' => '1234',
                            'role' => 'broker',
                            'broker_id' => $individual->id,
                            'is_active' => true,
                        ]
                    );
                    
                    if ($individualUser->broker_id !== $individual->id) {
                        $individualUser->update(['broker_id' => $individual->id]);
                    }
                    
                    $individual->update(['user_id' => $individualUser->id]);
                    
                    $this->command->info('');
                    $this->command->info('Individual Broker created: ' . $individual->company_name);
                    $this->command->info('Individual User: ' . $individualUser->username . ' / PIN: 1234');
                } else {
                    $this->command->info('Individual broker already exists');
                }
                
                DB::commit();
                return;
            }
            
            // Create a firm broker
            $firm = Broker::create([
                'registration_type' => 'firm',
                'company_name' => 'ABC Real Estate Associates',
                'owner_name' => 'Rajesh Kumar',
                'address' => '123 Business Park, Sector 5, Noida',
                'contact_number' => '9876543210',
                'alternate_number' => '9876543211',
                'email' => 'abc.realestate@example.com',
                'account_details' => 'Account: 1234567890, IFSC: HDFC0001234',
                'gst' => '27ABCDE1234F1Z5',
                'rera_reg_no' => 'RERA/UP/2024/001234',
                'verification_status' => 'verified',
                'status' => 'active',
                'verified_by' => 1, // Assuming admin user ID is 1
                'verified_at' => now(),
            ]);

            // Create user account for the firm broker (check if exists)
            $firmUser = User::firstOrCreate(
                ['username' => 'abc_firm'],
                [
                    'phone_number' => '9876543210',
                    'pin' => '1234',
                    'role' => 'broker',
                    'broker_id' => $firm->id,
                    'is_active' => true,
                ]
            );
            
            // Update if user existed but broker_id was null
            if ($firmUser->broker_id !== $firm->id) {
                $firmUser->update(['broker_id' => $firm->id]);
            }

            // Update broker with user_id
            $firm->update(['user_id' => $firmUser->id]);

            // Create 2 employees for this firm
            $employees = [
                [
                    'employee_name' => 'Priya Sharma',
                    'employee_number' => '9876543220',
                    'email' => 'priya.sharma@abc.com',
                ],
                [
                    'employee_name' => 'Amit Patel',
                    'employee_number' => '9876543230',
                    'email' => 'amit.patel@abc.com',
                ],
            ];

            foreach ($employees as $index => $empData) {
                // Check if employee already exists
                $existingEmployee = BrokerEmployee::where('broker_id', $firm->id)
                    ->where('employee_number', $empData['employee_number'])
                    ->first();
                
                if (!$existingEmployee) {
                    $employee = BrokerEmployee::create([
                        'broker_id' => $firm->id,
                        'employee_name' => $empData['employee_name'],
                        'employee_number' => $empData['employee_number'],
                        'email' => $empData['email'],
                        'employee_pin' => '1234',
                        'status' => 'active',
                    ]);
                }
            }
            
            // Also create an Individual broker for testing (if not exists)
            $existingIndividual = Broker::where('company_name', 'Rajesh Kumar - Individual Broker')->first();
            if (!$existingIndividual) {
                $individual = Broker::create([
                    'registration_type' => 'individual',
                    'company_name' => 'Rajesh Kumar - Individual Broker',
                    'owner_name' => 'Rajesh Kumar',
                    'address' => '456 Residential Area, Sector 10, Noida',
                    'contact_number' => '9876543240',
                    'email' => 'rajesh.kumar@example.com',
                    'verification_status' => 'verified',
                    'status' => 'active',
                    'verified_by' => 1,
                    'verified_at' => now(),
                ]);

                $individualUser = User::firstOrCreate(
                    ['username' => 'rajesh_individual'],
                    [
                        'phone_number' => '9876543240',
                        'pin' => '1234',
                        'role' => 'broker',
                        'broker_id' => $individual->id,
                        'is_active' => true,
                    ]
                );
                
                if ($individualUser->broker_id !== $individual->id) {
                    $individualUser->update(['broker_id' => $individual->id]);
                }
                
                $individual->update(['user_id' => $individualUser->id]);
                
                $this->command->info('');
                $this->command->info('Individual Broker created: ' . $individual->company_name);
                $this->command->info('Individual User: ' . $individualUser->username . ' / PIN: 1234');
            }

            DB::commit();
            
            $this->command->info('Associate Firm created successfully!');
            $this->command->info('Firm: ' . $firm->company_name);
            $this->command->info('Firm User: ' . $firmUser->username . ' / PIN: 1234');
            $this->command->info('Employees created: ' . count($employees));
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Error creating associate firm: ' . $e->getMessage());
            throw $e;
        }
    }
}
