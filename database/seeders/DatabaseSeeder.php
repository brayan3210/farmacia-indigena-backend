<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Roles ---
        $adminRole = Role::create(['name' => 'Administrador', 'slug' => 'admin']);
        $clientRole = Role::create(['name' => 'Cliente', 'slug' => 'client']);

        // --- Admin user ---
        $admin = User::create([
            'role_id' => $adminRole->id,
            'name'     => 'Administrador',
            'email'    => 'admin@medicinalindigena.com',
            'password' => Hash::make('admin123'),
        ]);
        Profile::create([
            'user_id'   => $admin->id,
            'community' => 'Sistema',
            'phone'     => '3000000000',
        ]);

        // --- Demo client ---
        $client = User::create([
            'role_id' => $clientRole->id,
            'name'    => 'María Quispe',
            'email'   => 'maria@cliente.com',
            'password' => Hash::make('cliente123'),
        ]);
        Profile::create([
            'user_id'   => $client->id,
            'community' => 'Comunidad Wayuu',
            'phone'     => '3001234567',
            'address'   => 'Ranchería La Guajira',
        ]);

        // --- Categories ---
        $categories = [
            ['name' => 'Analgésicos',         'description' => 'Medicamentos para el dolor'],
            ['name' => 'Antiinfecciosos',      'description' => 'Antibióticos y antimicóticos'],
            ['name' => 'Vitaminas y Minerales','description' => 'Suplementos nutricionales'],
            ['name' => 'Antiparasitarios',     'description' => 'Tratamiento de parásitos'],
            ['name' => 'Respiratorio',         'description' => 'Tos, gripa y asma'],
            ['name' => 'Dermatología',         'description' => 'Cremas y tratamientos de piel'],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[] = Category::create([
                'name'        => $cat['name'],
                'slug'        => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active'   => true,
            ]);
        }

        // --- Products ---
        $products = [
            ['cat' => 0, 'name' => 'Acetaminofén 500mg',       'price' => 3500,  'stock' => 200, 'brand' => 'Genfar',    'unit' => 'caja x 10'],
            ['cat' => 0, 'name' => 'Ibuprofeno 400mg',          'price' => 4200,  'stock' => 150, 'brand' => 'Lafrancol', 'unit' => 'caja x 20'],
            ['cat' => 0, 'name' => 'Diclofenaco 50mg',          'price' => 5800,  'stock' => 120, 'brand' => 'Pfizer',    'unit' => 'caja x 10'],
            ['cat' => 1, 'name' => 'Amoxicilina 500mg',         'price' => 12000, 'stock' => 80,  'brand' => 'Genfar',    'unit' => 'caja x 12', 'rx' => true],
            ['cat' => 1, 'name' => 'Metronidazol 500mg',        'price' => 8500,  'stock' => 90,  'brand' => 'Lafrancol', 'unit' => 'caja x 10', 'rx' => true],
            ['cat' => 1, 'name' => 'Clotrimazol crema 1%',      'price' => 9200,  'stock' => 60,  'brand' => 'Lafrancol', 'unit' => 'tubo 20g'],
            ['cat' => 2, 'name' => 'Vitamina C 500mg',          'price' => 6500,  'stock' => 300, 'brand' => 'Centrum',   'unit' => 'frasco x 30'],
            ['cat' => 2, 'name' => 'Complejo B',                'price' => 7800,  'stock' => 250, 'brand' => 'Genfar',    'unit' => 'caja x 30'],
            ['cat' => 2, 'name' => 'Calcio + Vitamina D3',      'price' => 11000, 'stock' => 100, 'brand' => 'Centrum',   'unit' => 'frasco x 60'],
            ['cat' => 3, 'name' => 'Albendazol 400mg',          'price' => 4500,  'stock' => 180, 'brand' => 'Genfar',    'unit' => 'tableta'],
            ['cat' => 3, 'name' => 'Mebendazol 100mg',          'price' => 3800,  'stock' => 160, 'brand' => 'Lafrancol', 'unit' => 'caja x 6'],
            ['cat' => 4, 'name' => 'Loratadina 10mg',           'price' => 4000,  'stock' => 200, 'brand' => 'Genfar',    'unit' => 'caja x 10'],
            ['cat' => 4, 'name' => 'Bromhexina jarabe',         'price' => 8900,  'stock' => 80,  'brand' => 'Lafrancol', 'unit' => 'frasco 120ml'],
            ['cat' => 4, 'name' => 'Salbutamol inhalador',      'price' => 22000, 'stock' => 40,  'brand' => 'GSK',       'unit' => '100mcg/dosis', 'rx' => true],
            ['cat' => 5, 'name' => 'Hidrocortisona crema 1%',   'price' => 7500,  'stock' => 70,  'brand' => 'Genfar',    'unit' => 'tubo 30g'],
            ['cat' => 5, 'name' => 'Óxido de Zinc crema',       'price' => 6000,  'stock' => 90,  'brand' => 'Lafrancol', 'unit' => 'tubo 60g'],
        ];

        foreach ($products as $p) {
            $product = Product::create([
                'category_id'           => $catModels[$p['cat']]->id,
                'name'                  => $p['name'],
                'slug'                  => Str::slug($p['name']),
                'price'                 => $p['price'],
                'stock'                 => $p['stock'],
                'brand'                 => $p['brand'],
                'unit'                  => $p['unit'],
                'requires_prescription' => $p['rx'] ?? false,
                'status'                => 'active',
                'description'           => "Medicamento de calidad: {$p['name']}. Consulte a su médico antes de usarlo.",
            ]);

            InventoryMovement::create([
                'product_id'  => $product->id,
                'user_id'     => $admin->id,
                'type'        => 'entry',
                'quantity'    => $p['stock'],
                'stock_before'=> 0,
                'stock_after' => $p['stock'],
                'reason'      => 'Stock inicial',
            ]);
        }
    }
}
