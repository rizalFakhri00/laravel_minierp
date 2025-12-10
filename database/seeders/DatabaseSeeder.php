<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use App\Models\Product;
use App\Models\JobTitle;
use App\Models\Supplier;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create(attributes: [
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $departments = [
            'IT',
            'Human Resources',
            'Finance',
            'Purchasing',
            'Warehouse',
            'Production',
            'Marketing',
            'Sales',
        ];

        foreach ($departments as $dept) {
            Department::create(['name' => $dept]);
        }

        $titles = ['Staff', 'Supervisor', 'Manager'];

        foreach ($titles as $title) {
            JobTitle::create(['name' => $title]);
        }

        $departments = Department::all();
        $titles = JobTitle::all();

        foreach ($departments as $dept) {

            // Staff (3 user)
            for ($i = 1; $i <= 3; $i++) {
                User::create([
                    'name' => "{$dept->name} Staff {$i}",
                    'email' => strtolower(str_replace(' ', '', $dept->name)).".staff{$i}@erp.com",
                    'password' => Hash::make('password'),
                    'department_id' => $dept->id,
                    'job_title_id' => $titles->where('name', 'Staff')->first()->id,
                ]);
            }

            // Supervisor (1 user)
            User::create([
                'name' => "{$dept->name} Supervisor",
                'email' => strtolower(str_replace(' ', '', $dept->name)).".supervisor@erp.com",
                'password' => Hash::make('password'),
                'department_id' => $dept->id,
                'job_title_id' => $titles->where('name', 'Supervisor')->first()->id,
            ]);

            // Manager (1 user)
            User::create([
                'name' => "{$dept->name} Manager",
                'email' => strtolower(str_replace(' ', '', $dept->name)).".manager@erp.com",
                'password' => Hash::make('password'),
                'department_id' => $dept->id,
                'job_title_id' => $titles->where('name', 'Manager')->first()->id,
            ]);
        }

        $items = [
            ['Laptop Lenovo Thinkpad', 'Laptop untuk staff IT', 'pcs'],
            ['Mouse Logitech', 'Mouse wireless', 'pcs'],
            ['Keyboard Mechanical', 'Keyboard kantor', 'pcs'],
            ['Kertas A4', 'ATK - kertas kantor', 'rim'],
            ['Pulpen Snowman', 'ATK - pulpen', 'box'],
            ['Printer Epson L3110', 'Printer kantor', 'pcs'],
            ['Flashdisk 32GB', 'Media penyimpanan data', 'pcs'],
            ['Monitor 24 Inch', 'Monitor kantor', 'pcs'],
            ['Meja Kerja', 'Peralatan kantor', 'pcs'],
            ['Kursi Kantor', 'Peralatan kantor', 'pcs'],
            ['Pallet Kayu', 'Keperluan gudang', 'pcs'],
            ['Handlift Manual', 'Warehouse equipment', 'pcs'],
            ['Bahan Baku Plastik', 'Material produksi', 'kg'],
            ['Bahan Pewarna', 'Material produksi', 'liter'],
            ['Banner Marketing', 'Media promosi', 'pcs'],
        ];

        foreach ($items as $item) {
            Item::create([
                'name' => $item[0],
                'description' => $item[1],
                'unit' => $item[2],
                'stock' => rand(10, 100),
            ]);
        }

        Supplier::insert([
            [
                'name'    => 'PT Sumber Makmur',
                'email'   => 'info@sumbermakmur.com',
                'phone'   => '081212341234',
                'address' => 'Jl. Merdeka No. 123, Jakarta',
            ],
            [
                'name'    => 'CV Berkah Abadi',
                'email'   => 'kontak@berkahabadi.id',
                'phone'   => '081234567890',
                'address' => 'Jl. Sudirman No. 45, Bandung',
            ],
            [
                'name'    => 'PT Teknologi Nusantara',
                'email'   => 'support@tekno-nusantara.co.id',
                'phone'   => '082112223333',
                'address' => 'Jl. Diponegoro No. 12, Surabaya',
            ],
        ]);

        
    }
}
