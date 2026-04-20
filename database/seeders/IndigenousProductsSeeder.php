<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IndigenousProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure "Medicina Indígena" category exists
        $cat = Category::firstOrCreate(
            ['slug' => 'medicina-indigena'],
            [
                'name'        => 'Medicina Indígena',
                'description' => 'Productos de medicina tradicional indígena ASOMOHANES certificados',
                'is_active'   => true,
            ]
        );

        $products = [
            [
                'name'  => 'Salve Inca',
                'price' => 35000,
                'stock' => 50,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Producto de medicina indígena Pijao para prevención y tratamiento de COVID-19 y otras infecciones virales.\n\n" .
                           "DOSIS ADULTOS: 30 gotas en agua tibia, 3 veces al día.\n" .
                           "DOSIS NIÑOS (5-12 años): 15 gotas en agua tibia, 2 veces al día.\n" .
                           "Tomar preferiblemente en ayunas por las mañanas.",
            ],
            [
                'name'  => 'Uricosan',
                'price' => 38000,
                'stock' => 45,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Tratamiento natural para artritis, reumatismo y dolores musculares. Alivia la inflamación articular y el dolor crónico.\n\n" .
                           "DOSIS: 30 gotas disueltas en agua, 3 veces al día antes de las comidas.\n" .
                           "Uso continuado por mínimo 30 días para resultados óptimos.",
            ],
            [
                'name'  => 'Bronquisan',
                'price' => 32000,
                'stock' => 60,
                'unit'  => 'frasco 120ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Jarabe para infecciones respiratorias, asma, tos crónica y bronquitis. Descongestionante y expectorante natural.\n\n" .
                           "DOSIS ADULTOS: 2 cucharadas (30ml) cada 8 horas.\n" .
                           "DOSIS NIÑOS (5-12 años): 1 cucharadita (5ml) cada 8 horas.\n" .
                           "DOSIS BEBÉS (6m-4 años): media cucharadita cada 8 horas.\n" .
                           "Agitar bien antes de usar.",
            ],
            [
                'name'  => 'Glicemia Stop',
                'price' => 42000,
                'stock' => 40,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Regulador natural de glucosa en sangre para el control de la diabetes tipo 2. Formulado con plantas medicinales certificadas.\n\n" .
                           "DOSIS: 20 gotas en agua tibia, 2 veces al día (mañana y noche).\n" .
                           "No suspender el tratamiento médico convencional sin consultar a su médico.",
            ],
            [
                'name'  => 'Ajo Paisen',
                'price' => 28000,
                'stock' => 70,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Antiparasitario natural para el tratamiento de parásitos intestinales y lombrices.\n\n" .
                           "DOSIS ADULTOS: 30 gotas en agua en ayunas por 5 días consecutivos.\n" .
                           "DOSIS NIÑOS (5-12 años): 15 gotas en agua en ayunas por 5 días.\n" .
                           "DOSIS NIÑOS (2-4 años): 10 gotas en agua en ayunas por 3 días.\n\n" .
                           "CONTRAINDICACIONES: No usar en embarazadas. No combinar con anticoagulantes.\n" .
                           "Repetir tratamiento a los 15 días si es necesario.",
            ],
            [
                'name'  => 'UriPróst',
                'price' => 45000,
                'stock' => 35,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Tratamiento natural para inflamación de próstata e infecciones renales. Alivia síntomas urinarios y desinflamatorio del tracto urinario.\n\n" .
                           "DOSIS: 30 gotas en agua tibia, 3 veces al día.\n" .
                           "Tomar con suficiente agua durante el tratamiento (mínimo 2 litros diarios).",
            ],
            [
                'name'  => 'Cannabisan Gotas',
                'price' => 55000,
                'stock' => 30,
                'unit'  => 'frasco 30ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Gotas de cannabis medicinal para dolor óseo, insomnio y sistema nervioso. Efectivo para el manejo del dolor crónico y ansiedad.\n\n" .
                           "DOSIS: 30 a 40 gotas bajo la lengua, 3 veces al día.\n" .
                           "Para insomnio: tomar la última dosis 30 minutos antes de dormir.\n" .
                           "No conducir ni operar maquinaria pesada durante el tratamiento.",
            ],
            [
                'name'  => 'Tottufer',
                'price' => 30000,
                'stock' => 50,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Suplemento de medicina indígena Pijao para fortalecimiento del sistema inmune y recuperación de energía vital.\n\n" .
                           "DOSIS: 20 gotas en agua tibia, 2 veces al día.\n" .
                           "Recomendado para periodos de convalecencia y debilidad general.",
            ],
            [
                'name'  => 'Cardiosan',
                'price' => 48000,
                'stock' => 35,
                'unit'  => 'frasco 60ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Apoyo natural para la circulación sanguínea y el corazón. Elimina toxinas, colesterol y previene la formación de coágulos.\n\n" .
                           "DOSIS: 25 gotas en agua tibia, 3 veces al día.\n" .
                           "Tomar preferiblemente 30 minutos antes de las comidas.\n" .
                           "Consulte a su médico si toma anticoagulantes.",
            ],
            [
                'name'  => 'Cannabisan Crema',
                'price' => 40000,
                'stock' => 45,
                'unit'  => 'tubo 50g',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Crema tópica de cannabis medicinal para dolor localizado, inflamación y tratamiento de leishmaniasis cutánea.\n\n" .
                           "MODO DE USO: Aplicar una capa delgada sobre la zona afectada 2-3 veces al día.\n" .
                           "Para leishmaniasis: cubrir con apósito limpio después de aplicar.\n" .
                           "No aplicar sobre heridas abiertas o mucosas.",
            ],
            [
                'name'  => 'Nabisan',
                'price' => 52000,
                'stock' => 30,
                'unit'  => 'frasco 30ml',
                'brand' => 'ASOMOHANES',
                'rx'    => false,
                'desc'  => "Gotas para el sistema nervioso, insomnio y ansiedad. Calmante natural que restaura el equilibrio nervioso sin dependencia.\n\n" .
                           "DOSIS: 30 gotas bajo la lengua o en agua tibia, 2-3 veces al día.\n" .
                           "Para insomnio: tomar 40 gotas 20 minutos antes de acostarse.",
            ],
        ];

        foreach ($products as $p) {
            $slug = Str::slug($p['name']) . '-asomohanes';
            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id'           => $cat->id,
                    'name'                  => $p['name'],
                    'slug'                  => $slug,
                    'description'           => $p['desc'],
                    'price'                 => $p['price'],
                    'stock'                 => $p['stock'],
                    'unit'                  => $p['unit'],
                    'brand'                 => $p['brand'],
                    'requires_prescription' => $p['rx'],
                    'status'                => 'active',
                ]
            );
        }

        $this->command->info('✓ 11 productos ASOMOHANES creados/actualizados');
    }
}
