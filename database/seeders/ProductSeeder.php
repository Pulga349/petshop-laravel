<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure categories exist
        $this->call(CategorySeeder::class);

        // Build category ID map
        $categoryIds = [];
        foreach (['Alimento', 'Accesorios', 'Higiene', 'Otros'] as $name) {
            $cat = DB::table('categories')->where('name', $name)->first();
            $categoryIds[$name] = $cat->id;
        }

        $products = [
            // --- Alimento ---
            ['name' => 'Salmón Premium Sin Granos', 'sku' => 'DG-SL-001', 'category_key' => 'Alimento', 'description' => 'Fórmula rica en proteína de salmón para perros adultos.', 'purchase_price' => 32.50, 'sale_price' => 54.99, 'supplier_name' => 'Royal Canine Global'],
            ['name' => 'Fórmula Cachorro Pollo y Arroz', 'sku' => 'DG-CH-002', 'category_key' => 'Alimento', 'description' => 'Nutrición completa para cachorros en crecimiento.', 'purchase_price' => 28.00, 'sale_price' => 48.00, 'supplier_name' => 'Royal Canine Global'],
            ['name' => 'Fórmula Senior Light', 'sku' => 'DG-SE-003', 'category_key' => 'Alimento', 'description' => 'Baja en calorías para perros mayores con poca actividad.', 'purchase_price' => 30.00, 'sale_price' => 52.00, 'supplier_name' => 'Royal Canine Global'],
            ['name' => 'Alimento Indoor para Gatos', 'sku' => 'CT-IN-010', 'category_key' => 'Alimento', 'description' => 'Controla las bolas de pelo en gatos de interior.', 'purchase_price' => 25.00, 'sale_price' => 42.00, 'supplier_name' => 'PetFood Argentina'],
            ['name' => 'Crecimiento Gatito', 'sku' => 'CT-KT-011', 'category_key' => 'Alimento', 'description' => 'Fórmula de alta energía para gatitos.', 'purchase_price' => 27.00, 'sale_price' => 45.00, 'supplier_name' => 'PetFood Argentina'],
            ['name' => 'Hígado Liofilizado Orgánico', 'sku' => 'TR-OR-088', 'category_key' => 'Alimento', 'description' => 'Premios de hígado vacuno 100% natural.', 'purchase_price' => 18.00, 'sale_price' => 32.50, 'supplier_name' => 'Veterinaria del Litoral'],
            ['name' => 'Snacks Dentales Medianos', 'sku' => 'TR-DN-089', 'category_key' => 'Alimento', 'description' => 'Premios masticables para la higiene dental.', 'purchase_price' => 8.00, 'sale_price' => 15.00, 'supplier_name' => 'Natural Pet Treats'],
            ['name' => 'Pavo Sin Granos', 'sku' => 'DG-TK-004', 'category_key' => 'Alimento', 'description' => 'Fórmula de pavo con batata para digestión sensible.', 'purchase_price' => 35.00, 'sale_price' => 59.99, 'supplier_name' => 'BioPet Nutrition'],
            ['name' => 'Mix Pescado y Verduras', 'sku' => 'DG-FV-005', 'category_key' => 'Alimento', 'description' => 'Balanceado de pescado y vegetales para perros activos.', 'purchase_price' => 29.00, 'sale_price' => 49.00, 'supplier_name' => 'Mascotas del Sur'],
            ['name' => 'Aceite de Pescado Omega-3', 'sku' => 'HL-OM-009', 'category_key' => 'Alimento', 'description' => 'Aceite puro de pescado para piel y pelaje.', 'purchase_price' => 22.00, 'sale_price' => 42.00, 'supplier_name' => 'Nordic Fish Oils'],
            ['name' => 'Suplemento Articulaciones', 'sku' => 'HL-HJ-010', 'category_key' => 'Alimento', 'description' => 'Condroitina y glucosamina para movilidad.', 'purchase_price' => 19.00, 'sale_price' => 36.00, 'supplier_name' => 'VetPharma International'],
            ['name' => 'Probiótico Digestivo', 'sku' => 'HL-PR-011', 'category_key' => 'Alimento', 'description' => 'Probiótico diario para la salud digestiva.', 'purchase_price' => 16.00, 'sale_price' => 30.00, 'supplier_name' => 'Farmavet Express'],
            ['name' => 'Premios Calmantes', 'sku' => 'HL-CM-012', 'category_key' => 'Alimento', 'description' => 'Snacks naturales para momentos de ansiedad.', 'purchase_price' => 14.00, 'sale_price' => 26.00, 'supplier_name' => 'VetPharma International'],
            ['name' => 'Snacks de Pollo Natural', 'sku' => 'TR-PL-090', 'category_key' => 'Alimento', 'description' => 'Tiras de pollo deshidratado sin conservantes.', 'purchase_price' => 9.00, 'sale_price' => 18.00, 'supplier_name' => 'Natural Pet Treats'],

            // --- Accesorios ---
            ['name' => 'Cama Ortopédica Confort', 'sku' => 'BD-OR-042', 'category_key' => 'Accesorios', 'description' => 'Espuma viscoelástica para razas grandes.', 'purchase_price' => 45.00, 'sale_price' => 89.00, 'supplier_name' => 'Premium Pet Accessories'],
            ['name' => 'Collar Reflectivo de Seguridad', 'sku' => 'CL-RF-012', 'category_key' => 'Accesorios', 'description' => 'Alta visibilidad para paseos nocturnos.', 'purchase_price' => 12.00, 'sale_price' => 24.99, 'supplier_name' => 'Premium Pet Accessories'],
            ['name' => 'Correa de Nylon Ajustable 1.8m', 'sku' => 'LS-NY-020', 'category_key' => 'Accesorios', 'description' => 'Correa resistente con mango acolchado.', 'purchase_price' => 8.00, 'sale_price' => 16.50, 'supplier_name' => 'Collar & Correa Co.'],
            ['name' => 'Set de Comederos de Acero', 'sku' => 'BW-SS-030', 'category_key' => 'Accesorios', 'description' => 'Comederos antideslizantes de acero inoxidable.', 'purchase_price' => 15.00, 'sale_price' => 28.00, 'supplier_name' => 'Premium Pet Accessories'],
            ['name' => 'Cama Deluxe Espuma Viscoelástica', 'sku' => 'BD-MF-043', 'category_key' => 'Accesorios', 'description' => 'Cama premium con funda desmontable y lavable.', 'purchase_price' => 55.00, 'sale_price' => 99.00, 'supplier_name' => 'CamaPet Deluxe'],
            ['name' => 'Bolso Transportador de Viaje', 'sku' => 'TC-BG-050', 'category_key' => 'Accesorios', 'description' => 'Aprobado por aerolíneas para viajar con tu mascota.', 'purchase_price' => 35.00, 'sale_price' => 65.00, 'supplier_name' => 'Accesorios Patagónicos'],
            ['name' => 'Correa Retráctil Pro 5m', 'sku' => 'LS-RT-021', 'category_key' => 'Accesorios', 'description' => 'Correa retráctil con freno y bloqueo.', 'purchase_price' => 18.00, 'sale_price' => 34.99, 'supplier_name' => 'DogWalk Essentials'],
            ['name' => 'Arnés Antitirones', 'sku' => 'AR-AT-051', 'category_key' => 'Accesorios', 'description' => 'Arnés acolchado que evita tirones del cuello.', 'purchase_price' => 16.00, 'sale_price' => 32.00, 'supplier_name' => 'Accesorios Patagónicos'],

            // --- Higiene ---
            ['name' => 'Kit de Higiene Dental', 'sku' => 'HY-DN-005', 'category_key' => 'Higiene', 'description' => 'Kit profesional de cepillo y pasta dental.', 'purchase_price' => 15.40, 'sale_price' => 29.99, 'supplier_name' => 'Higiene & Salud Pro'],
            ['name' => 'Shampoo Hipoalergénico 500ml', 'sku' => 'HY-SH-021', 'category_key' => 'Higiene', 'description' => 'Fórmula suave para pieles sensibles.', 'purchase_price' => 8.50, 'sale_price' => 18.00, 'supplier_name' => 'Higiene & Salud Pro'],
            ['name' => 'Toallitas Húmedas x100', 'sku' => 'HY-WP-022', 'category_key' => 'Higiene', 'description' => 'Toallitas sin alcohol para uso diario.', 'purchase_price' => 5.00, 'sale_price' => 12.00, 'supplier_name' => 'Grooming Pro Supplies'],
            ['name' => 'Shampoo Antipulgas y Garrapatas', 'sku' => 'HY-FT-023', 'category_key' => 'Higiene', 'description' => 'Repelente natural de pulgas y garrapatas.', 'purchase_price' => 10.00, 'sale_price' => 22.00, 'supplier_name' => 'PetClean Solutions'],
            ['name' => 'Solución Limpiadora de Oídos', 'sku' => 'HY-EC-024', 'category_key' => 'Higiene', 'description' => 'Fórmula recomendada por veterinarios.', 'purchase_price' => 7.50, 'sale_price' => 16.00, 'supplier_name' => 'Grooming Pro Supplies'],
            ['name' => 'Spray Desodorizante', 'sku' => 'HY-DS-025', 'category_key' => 'Higiene', 'description' => 'Neutraliza olores por largas horas.', 'purchase_price' => 6.00, 'sale_price' => 14.00, 'supplier_name' => 'PetClean Solutions'],
            ['name' => 'Cepillo Deslanador', 'sku' => 'HY-CD-026', 'category_key' => 'Higiene', 'description' => 'Remueve el pelo suelto sin dañar la piel.', 'purchase_price' => 9.00, 'sale_price' => 19.99, 'supplier_name' => 'Grooming Pro Supplies'],
            ['name' => 'Arena Sanitaria Aglomerante 10kg', 'sku' => 'HY-AR-027', 'category_key' => 'Higiene', 'description' => 'Aglomerante de alta absorción con control de olores.', 'purchase_price' => 7.00, 'sale_price' => 14.50, 'supplier_name' => 'PetClean Solutions'],

            // --- Juguetes ---
            ['name' => 'Pelota de Goma Resistente', 'sku' => 'JG-RB-060', 'category_key' => 'Otros', 'description' => 'Goma duradera para mordedores fuertes.', 'purchase_price' => 7.00, 'sale_price' => 15.00, 'supplier_name' => 'JuguetePet SA'],
            ['name' => 'Juguete de Soga', 'sku' => 'JG-RT-061', 'category_key' => 'Otros', 'description' => 'Soga de algodón trenzada para tirar.', 'purchase_price' => 5.00, 'sale_price' => 11.00, 'supplier_name' => 'JuguetePet SA'],
            ['name' => 'Dispensador Interactivo de Premios', 'sku' => 'JG-TD-062', 'category_key' => 'Otros', 'description' => 'Juguete rompecabezas que libera premios.', 'purchase_price' => 12.00, 'sale_price' => 24.00, 'supplier_name' => 'JuguetePet SA'],
            ['name' => 'Pato de Peluche con Sonido', 'sku' => 'JG-PL-063', 'category_key' => 'Otros', 'description' => 'Peluche suave con chirrido incorporado.', 'purchase_price' => 6.00, 'sale_price' => 13.50, 'supplier_name' => 'JuguetePet SA'],
            ['name' => 'Frisbee Flotante', 'sku' => 'JG-FR-064', 'category_key' => 'Otros', 'description' => 'Disco flotante para jugar al aire libre.', 'purchase_price' => 8.00, 'sale_price' => 17.00, 'supplier_name' => 'JuguetePet SA'],

            // --- Acuarios ---
            ['name' => 'Filtro para Acuario 20L', 'sku' => 'AQ-FL-070', 'category_key' => 'Otros', 'description' => 'Filtro colgante para acuarios de 20 litros.', 'purchase_price' => 25.00, 'sale_price' => 45.00, 'supplier_name' => 'AquaPet Supply'],
            ['name' => 'Lámpara LED para Acuario', 'sku' => 'AQ-LT-071', 'category_key' => 'Otros', 'description' => 'Luz LED de espectro completo para plantas.', 'purchase_price' => 30.00, 'sale_price' => 55.00, 'supplier_name' => 'AquaPet Supply'],
            ['name' => 'Alimento en Escamas para Peces', 'sku' => 'AQ-FF-072', 'category_key' => 'Otros', 'description' => 'Escamas nutritivas para peces tropicales.', 'purchase_price' => 4.00, 'sale_price' => 9.00, 'supplier_name' => 'AquaPet Supply'],

            // --- Exóticos ---
            ['name' => 'Rueda Silenciosa para Hámster', 'sku' => 'EX-HW-080', 'category_key' => 'Otros', 'description' => 'Rueda de giro silencioso para roedores.', 'purchase_price' => 10.00, 'sale_price' => 20.00, 'supplier_name' => 'Exotic Pets World'],
            ['name' => 'Lámpara Térmica para Reptiles 100W', 'sku' => 'EX-HL-081', 'category_key' => 'Otros', 'description' => 'Lámpara de calor para terrarios.', 'purchase_price' => 18.00, 'sale_price' => 35.00, 'supplier_name' => 'Exotic Pets World'],
            ['name' => 'Mezcla de Semillas para Aves', 'sku' => 'EX-BS-082', 'category_key' => 'Otros', 'description' => 'Mezcla premium para aves pequeñas.', 'purchase_price' => 6.00, 'sale_price' => 13.00, 'supplier_name' => 'Exotic Pets World'],
        ];

        foreach ($products as $pData) {
            $supplier = Supplier::where('name', $pData['supplier_name'])->firstOrFail();
            $categoryId = $categoryIds[$pData['category_key']] ?? $categoryIds['Otros'];

            Product::create([
                'name' => $pData['name'],
                'sku' => $pData['sku'],
                'category_id' => $categoryId,
                'category_type' => Category::class,
                'description' => $pData['description'],
                'purchase_price' => $pData['purchase_price'],
                'sale_price' => $pData['sale_price'],
                // The opening stock is set at the end of the demo seed so the
                // final stock matches purchases and sales.
                'initial_stock' => 0,
                'supplier_id' => $supplier->id,
            ]);
        }
    }
}
