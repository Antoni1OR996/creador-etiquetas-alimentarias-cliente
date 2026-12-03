<?php

use Illuminate\Support\Facades\Route;

$labels = [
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

//Muestra la página principal de etiquetas enviadas como un array
Route::get('/', function () use ($labels) {
    return view('home', ['labels' => $labels]);
})->name('home');

/*Crea una vista individual de cada etiqueta.
 * @param string $id Identificador individual de cada etiqueta
 * @param array $labels Colección de etiquetas introducida manualmente
 * @Return Vista individual de cada etiqueta.
 */
Route::get('/etiquetes/{id}', function (string $id) use ($labels) {
    $label = collect($labels)->firstWhere('id', (int) $id); //Convierte id a int y busca el primer id que coincide con la coleccion sino exite =null

    //Devuelve un 404 si el id no corresponde con ningún label
    if ($label === null) {
        abort(404);
    }

    return view('labels.show', ['label' => $label]);//Devuelve la vista
})->whereNumber('id')->name('labels.show');//Restringe los parámetros a cifras. Si la URL no encaja Laravel responde con un 404

Route::view('/accedir', 'auth.login')->name('login');

Route::view('/registre', 'auth.register')->name('register');

Route::prefix('panell')->name('panel.')->group(function () use ($labels) {
    Route::redirect('/', 'panell/etiquetes')->name('index');

    Route::get('/etiquetes', function () use ($labels){
        return view('panel.labels.index', ['labels' => $labels]);
    })->name('labels.index');
});
