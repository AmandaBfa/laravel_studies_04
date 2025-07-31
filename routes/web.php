<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Route::view('/','home');

Route::get('/mysql', function () {
    try {
        DB::connection('MyConnection')->getPdo();
        echo "Conexão com a base de dados: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        die("Não foi possível conectar com a base de dados. Erro:" . $e->getMessage());
    }
});

Route::get('/sqlite', function () {
    try {
        DB::connection()->getPdo();
        echo "Conexão com a base de dados: " . DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        die("Não foi possível conectar com a base de dados. Erro:" . $e->getMessage());
    }
});

Route::get('/mysql_test_two_databases', function () {
    try {
        // primeira
        DB::connection('mysql_users')->getPdo();
        echo "Sucesso: " . DB::connection('mysql_users')->getDatabaseName();
        echo '<br>';

        // segundo
        DB::connection('mysql_app')->getPdo();
        echo "Sucesso: " . DB::connection('mysql_app')->getDatabaseName();
        echo '<br>';
    } catch (\Exception $e) {

        die("ERRO:" . $e->getMessage());
    }
});
