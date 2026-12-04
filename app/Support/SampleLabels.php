<?php

namespace App\Support;

class SampleLabels
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'id' => 1,
                'product' => 'Taronja',
                'variety' => 'Navelina',
                'category' => 'Fruites',
                'author' => 'Marta Ferrer',
                'date' => '12/10/2026',
                'description' => 'Taronges collides a l\'arbre, dolces i amb molt de suc.',
            ],
            [
                'id' => 2,
                'product' => 'Carxofa',
                'variety' => 'Blanca de Tudela',
                'category' => 'Verdures',
                'author' => 'Pau Climent',
                'date' => '08/10/2026',
                'description' => 'Carxofes tendres, <em>ideals per a l\'arròs al forn</em>.',
            ],
            [
                'id' => 3,
                'product' => 'Ametla',
                'variety' => null,
                'category' => 'Fruits secs',
                'author' => 'Laia Sanchis',
                'date' => '03/10/2026',
                'description' => 'Ametles cruades amb pell, envasades en lots xicotets.',
            ],
        ];
    }

    public static function find(int $id): ?array
    {
        return collect(self::all())->firstWhere('id', $id);
    }
}
