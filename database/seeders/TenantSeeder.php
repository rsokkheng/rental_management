<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'phone' => '012-345-6789', 'id_number' => 'ID001', 'gender' => 'female', 'occupation' => 'Teacher', 'address' => '123 Main St, City'],
            ['name' => 'Bob Smith', 'email' => 'bob@example.com', 'phone' => '012-987-6543', 'id_number' => 'ID002', 'gender' => 'male', 'occupation' => 'Engineer', 'address' => '456 Oak Ave, Town'],
            ['name' => 'Carol White', 'email' => 'carol@example.com', 'phone' => '013-111-2222', 'id_number' => 'ID003', 'gender' => 'female', 'occupation' => 'Nurse', 'address' => '789 Pine Rd, Village'],
        ];

        foreach ($tenants as $tenant) {
            Tenant::create($tenant);
        }
    }
}
