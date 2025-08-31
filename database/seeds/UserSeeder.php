<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        \App\User::updateOrCreate(['email'=>'admin@example.com'], [
            'name'=>'Admin','password'=>Hash::make('secret123')
        ]);
    }
}
