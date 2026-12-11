<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Label>
 */
class LabelFactory extends Factory
{
    // Categoria => producte => varietats (null = sense varietat)
    private const CATALOG = [
        'Fruites' => [
            'Taronja' => ['Navelina', 'Valencia Late'],
            'Caqui' => ['Rojo Brillante'],
            'Nespro' => ['Algerie'],
        ],
        'Verdures' => [
            'Carxofa' => ['Blanca de Tudela'],
            'Tomaca' => ['Valenciana', 'Muchamiel'],
            'Ceba' => ['Babosa'],
        ],
        'Fruits secs' => [
            'Ametla' => ['Marcona', 'Largueta'],
            'Avellana' => ['Negreta'],
            'Xufa' => null,
        ],
        'Llegums' => [
            'Garrofó' => ['Pintat', 'De la cella negra'],
            'Cigró' => ['Castellano', 'Pedrosillano'],
            'Llentilla' => ['Pardina', 'Castellana'],
        ],
    ];

    public function definition(): array
    {
        $categoryName = fake()->randomElement(array_keys(self::CATALOG));
        $product = fake()->randomElement(array_keys(self::CATALOG[$categoryName]));
        $variety = fake()->randomElement(self::CATALOG[$categoryName][$product]);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::where('name', $categoryName)->firstOrFail()->id,
            'product' => $product,
            'variety' => $variety,
            'net_weight_g' => fake()->randomElement([250, 500, 1000, 1500, 5000]),
            'caliber' => fake()->randomElement([null, '3', '4', '5']),
            'origin' => fake()->randomElement([
                'La Ribera (València)',
                'El Camp de Túria (València)',
                'La Safor (València)',
                'La Plana (Castelló)',
                'El Baix Segura (Alacant)',
            ]),
            'batch' => 'L' . fake()->numerify('####-###'),
            'packer' => fake()->randomElement([
                'Cooperativa Camp i Horta',
                'Fruits del Túria',
                'Envasats Mediterrani',
            ]),
            'product_code' => Str::upper(Str::substr($product, 0, 3)) . '-' . fake()->numerify('###'),
            'barcode' => fake()->ean13(),
            'packaged_at' => fake()->dateTimeBetween('-30 days')->format('Y-m-d'),
            'description' => sprintf(fake()->randomElement([
                '%s de collita pròpia, amb el punt just de maduresa.',
                '%s de proximitat, ideal per a consumir en família.',
                '%s: selecció manual i envasat el mateix dia de la collita.',
            ]), $product),
        ];
    }
}
