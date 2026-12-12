<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage_settings',
            'manage_modules',
            'manage_users',
            'manage_roles',
            'view_activity_logs',
            'manage_backups',
            'manage_cms',
            'manage_catalog',
            'manage_crm',
            'approve_ai_emails',
            'manage_bookings',
            'manage_quotes',
            'manage_proposals',
            'manage_contracts',
            'manage_projects',
            'manage_billing',
            'manage_expenses',
            'view_financial_reports',
            'manage_tickets',
            'manage_team_careers',
            'manage_ai_config',
            'manage_chatbot_kb',
            'manage_seo',
            'manage_marketing',
            'access_client_portal',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roleMap = [
            'super_admin' => $permissions,
            'admin' => array_values(array_diff($permissions, ['manage_backups'])),
            'sales' => [
                'manage_crm',
                'approve_ai_emails',
                'manage_bookings',
                'manage_quotes',
                'manage_proposals',
                'manage_contracts',
            ],
            'project_manager' => [
                'manage_projects',
                'manage_tickets',
                'manage_contracts',
            ],
            'support' => [
                'manage_tickets',
                'manage_chatbot_kb',
            ],
            'editor' => [
                'manage_cms',
                'manage_catalog',
                'manage_seo',
                'manage_marketing',
            ],
            'client' => [
                'access_client_portal',
            ],
        ];

        foreach ($roleMap as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }

        // Seed local development accounts only (documented in README for local use only).
        if (app()->environment(['local', 'testing'])) {
            $superAdmin = User::query()->updateOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Platform Administrator (Local Demo)',
                    'password' => Hash::make('Admin@12345'),
                    'company' => 'AI Implementation Studio',
                    'phone' => '+8801700000000',
                    'locale' => 'en',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $superAdmin->syncRoles(['super_admin']);

            $sales = User::query()->updateOrCreate(
                ['email' => 'sales@example.com'],
                [
                    'name' => 'Sales Consultant (Local Demo)',
                    'password' => Hash::make('Sales@12345'),
                    'company' => 'AI Implementation Studio',
                    'locale' => 'en',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $sales->syncRoles(['sales']);

            $client = User::query()->updateOrCreate(
                ['email' => 'client@example.com'],
                [
                    'name' => '[Sample] Enterprise Client',
                    'password' => Hash::make('Client@12345'),
                    'company' => '[Sample] Northstar Garments Ltd.',
                    'phone' => '+8801800000000',
                    'locale' => 'en',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $client->syncRoles(['client']);
        }
    }
}
