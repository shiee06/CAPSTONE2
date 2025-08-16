<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
	public function run(): void
	{
		app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

		$permissions = [
			'inventory.view','inventory.create','inventory.update','inventory.delete',
			'production.view','production.create','production.update','production.delete',
			'orders.view','orders.create','orders.update','orders.delete',
			'reports.view'
		];
		foreach ($permissions as $perm) {
			Permission::firstOrCreate(['name' => $perm]);
		}

		$admin = Role::firstOrCreate(['name' => 'Admin']);
		$staff = Role::firstOrCreate(['name' => 'Staff']);
		$customer = Role::firstOrCreate(['name' => 'Customer']);

		$admin->syncPermissions($permissions);
		$staff->syncPermissions([
			'inventory.view','inventory.create','inventory.update',
			'production.view','production.create','production.update',
			'orders.view','orders.create','orders.update','reports.view'
		]);
	}
}
