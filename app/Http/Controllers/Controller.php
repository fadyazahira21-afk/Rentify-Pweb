<?php
 
namespace App\Http\Controllers;
 
abstract class Controller
{
    // Pola yang sama dengan authorizeOwner() pada Modul III,
    // tetapi yang diperiksa adalah role pengguna.
    protected function authorizeAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdmin(),
            403,
            'Akses khusus admin.'
        );
    }
}
