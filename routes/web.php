<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    $digimon = [
        ['mon' => 'Agumon', 'type' => 'Reptile', 'level' => 'Rookie', 'img' => 'agumon.png'],
        ['mon' => 'Veemon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'veemon.png'],
        ['mon' => 'Guilmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'guilmon.png'],
        ['mon' => 'Shoutmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'shoutmon.png'],
    ];

    return view('home', ['home_digimon' => $digimon]);
})->name('home');

Route::get('/chi-siamo', function () {
    $users = [
        ['name' => 'Tai', 'surname' => 'Kamiya', 'digimon' => 'Agumon'],
        ['name' => 'Davis', 'surname' => 'Motomiya', 'digimon' => 'Veemon'],
        ['name' => 'Takato', 'surname' => 'Matsuki', 'digimon' => 'Guilmon'],
        ['name' => 'Taiki', 'surname' => 'Kudou', 'digimon' => 'Shoutmon'],
    ];
    return view('chi-siamo', ['users'=>$users]);

})->name('chisiamo');

Route::get('/chi-siamo/dettagli/{name}', function ($name) {
    $users = [
        'Tai' => ['name' => 'Tai', 'surname' => 'Kamiya', 'digimon' => 'Agumon'],
        'Davis' => ['name' => 'Davis', 'surname' => 'Motomiya', 'digimon' => 'Veemon'],
        'Takato' => ['name' => 'Takato', 'surname' => 'Matsuki', 'digimon' => 'Guilmon'],
        'Taiki' => ['name' => 'Taiki', 'surname' => 'Kudou', 'digimon' => 'Shoutmon'],
    ];

    foreach ($users as $user) {
        if ($name === $user['name']) {
            return view('chi-siamo-dettagli', ['user' => $user]);
        }
    }
})->name('chisiamodettagli');

Route::get('/servizi', function () {

    return view('servizi');
    
});

Route::get('/digidex', function () {

    $digimon = [
        ['mon' => 'Agumon', 'type' => 'Reptile', 'level' => 'Rookie', 'img' => 'agumon.png'],
        ['mon' => 'Veemon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'veemon.png'],
        ['mon' => 'Guilmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'guilmon.png'],
        ['mon' => 'Shoutmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'shoutmon.png'],
    ];
    return view('digimon.digidex', ['digidex'=>$digimon]);
})->name('digimon.list');

Route::get('/digimon/dettagli/{mon}', function ($mon) {
    $digimons = [
        ['mon' => 'Agumon', 'type' => 'Reptile', 'level' => 'Rookie', 'img' => 'agumon.png'],
        ['mon' => 'Veemon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'veemon.png'],
        ['mon' => 'Guilmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'guilmon.png'],
        ['mon' => 'Shoutmon', 'type' => 'Dragon', 'level' => 'Rookie', 'img' => 'shoutmon.png'],
    ];
    foreach ($digimons as $singolo_digimon) {
        
        if ($mon === $singolo_digimon['mon']) {
            
            return view('digimon.digimon-dettagli', ['digimon' => $singolo_digimon]);
        }
    }
    

})->name('digimon.dettagli');
