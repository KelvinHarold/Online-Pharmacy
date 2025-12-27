<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Role permissions
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            
            // Category permissions
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            
            // Medicine permissions
            'view medicines',
            'create medicines',
            'edit medicines',
            'delete medicines',
            
            // Order permissions
            'view orders',
            'edit orders',
            'delete orders',
            'approve orders',
            'cancel orders',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create Roles
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $customerRole = Role::create(['name' => 'customer', 'guard_name' => 'web']);

        // Assign all permissions to admin role
        $adminRole->syncPermissions(Permission::all());

        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@pharmacy.com',
            'password' => Hash::make('password'),
            'phone' => '+255123456789',
            'address' => 'Admin Street, Dar es Salaam',
            'gender' => 'male',
            'date_of_birth' => '1990-01-01',
        ]);
        $admin->assignRole($adminRole);

        // Create Sample Customer
        $customer = User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'phone' => '+255987654321',
            'address' => 'Customer Street, Dar es Salaam',
            'gender' => 'male',
            'date_of_birth' => '1995-05-15',
        ]);
        $customer->assignRole($customerRole);

        // Create Categories
        $categories = [
            [
                'name' => 'Antibiotics',
                'description' => 'Medicines that fight bacterial infections',
                'is_active' => true,
            ],
            [
                'name' => 'Painkillers',
                'description' => 'Medicines for pain relief',
                'is_active' => true,
            ],
            [
                'name' => 'Vitamins & Supplements',
                'description' => 'Nutritional supplements and vitamins',
                'is_active' => true,
            ],
            [
                'name' => 'First Aid',
                'description' => 'Medical supplies for first aid',
                'is_active' => true,
            ],
            [
                'name' => 'Cold & Flu',
                'description' => 'Medicines for cold and flu symptoms',
                'is_active' => true,
            ],
            [
                'name' => 'Skin Care',
                'description' => 'Medicines for skin conditions',
                'is_active' => true,
            ],
            [
                'name' => 'Digestive Health',
                'description' => 'Medicines for digestive issues',
                'is_active' => true,
            ],
            [
                'name' => 'Heart Health',
                'description' => 'Medicines for cardiovascular health',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Medicines
        $medicines = [
            [
                'category_id' => 1,
                'name' => 'Amoxicillin 500mg',
                'generic_name' => 'Amoxicillin',
                'manufacturer' => 'Medi Pharma',
                'description' => 'Broad-spectrum antibiotic for bacterial infections',
                'dosage' => 'Take one capsule every 8 hours for 7 days',
                'side_effects' => 'Nausea, diarrhea, rash',
                'precautions' => 'Take with food, complete full course',
                'price' => 15000.00,
                'stock_quantity' => 100,
                'minimum_stock' => 20,
                'requires_prescription' => true,
                'is_active' => true,
                'expiry_date' => '2025-12-31',
            ],
            [
                'category_id' => 2,
                'name' => 'Paracetamol 500mg',
                'generic_name' => 'Paracetamol',
                'manufacturer' => 'Health Care Ltd',
                'description' => 'Pain reliever and fever reducer',
                'dosage' => 'Take 1-2 tablets every 4-6 hours as needed',
                'side_effects' => 'Rare at recommended doses',
                'precautions' => 'Do not exceed 8 tablets in 24 hours',
                'price' => 2000.00,
                'stock_quantity' => 500,
                'minimum_stock' => 100,
                'requires_prescription' => false,
                'is_active' => true,
                'expiry_date' => '2026-06-30',
            ],
            [
                'category_id' => 3,
                'name' => 'Vitamin C 1000mg',
                'generic_name' => 'Ascorbic Acid',
                'manufacturer' => 'Nutri Plus',
                'description' => 'Immune system support and antioxidant',
                'dosage' => 'Take one tablet daily with meals',
                'side_effects' => 'Diarrhea in high doses',
                'precautions' => 'Store in cool dry place',
                'price' => 8000.00,
                'stock_quantity' => 200,
                'minimum_stock' => 50,
                'requires_prescription' => false,
                'is_active' => true,
                'expiry_date' => '2025-09-30',
            ],
            [
                'category_id' => 4,
                'name' => 'Bandage Roll',
                'generic_name' => 'Gauze Bandage',
                'manufacturer' => 'First Aid Co.',
                'description' => 'Sterile gauze bandage for wound dressing',
                'dosage' => 'As needed for wound care',
                'side_effects' => 'None',
                'precautions' => 'Keep sterile until use',
                'price' => 3000.00,
                'stock_quantity' => 150,
                'minimum_stock' => 30,
                'requires_prescription' => false,
                'is_active' => true,
                'expiry_date' => '2027-12-31',
            ],
            [
                'category_id' => 5,
                'name' => 'Cold & Flu Tablets',
                'generic_name' => 'Paracetamol, Phenylephrine, Chlorpheniramine',
                'manufacturer' => 'Cold Relief Inc.',
                'description' => 'Multi-symptom relief for cold and flu',
                'dosage' => 'Take 2 tablets every 6 hours',
                'side_effects' => 'Drowsiness, dry mouth',
                'precautions' => 'Do not operate machinery if drowsy',
                'price' => 5000.00,
                'stock_quantity' => 80,
                'minimum_stock' => 20,
                'requires_prescription' => false,
                'is_active' => true,
                'expiry_date' => '2025-08-31',
            ],
        ];

        foreach ($medicines as $medicine) {
            Medicine::create($medicine);
        }

        // Remove or comment out this line:
        // $this->call(OrderSeeder::class);
    }
}