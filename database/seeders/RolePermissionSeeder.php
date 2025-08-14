<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            // Général
            'view dashboard',

            // Gestion des utilisateurs
            'view users', 'create users', 'edit users', 'delete users',

            // Étudiants
            'view students', 'create students', 'edit students', 'delete students',

            // Paiements
            'view payments', 'create payments', 'edit payments', 'validate payments',

            // Frais académiques
            'view fees', 'create fees', 'edit fees', 'delete fees',

            // Dépenses administratives
            'view expenses', 'create expenses', 'approve expenses', 'delete expenses',

            // Budgets
            'view budgets', 'create budgets', 'edit budgets',

            // Notifications
            'view notifications', 'send notifications',

            // Rapports
            'generate reports',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Rôles
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $comptable = Role::create(['name' => 'comptable']);
        $comptable->givePermissionTo([
            'view dashboard',
            'view payments', 'create payments', 'validate payments',
            'view fees',
            'view expenses', 'create expenses',
            'view budgets',
            'generate reports',
        ]);

        $enseignant = Role::create(['name' => 'enseignant']);
        $enseignant->givePermissionTo([
            'view dashboard',
            'view students',
        ]);

        $etudiant = Role::create(['name' => 'etudiant']);
        $etudiant->givePermissionTo([
            'view dashboard',
        ]);
    }
}
