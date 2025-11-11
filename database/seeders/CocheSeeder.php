<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CocheSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('coches')->insert([
    ['marca' => 'Toyota', 'modelo' => 'Corolla', 'precio' => 12000, 'year' => 2012],
    ['marca' => 'Honda', 'modelo' => 'Civic', 'precio' => 13000, 'year' => 2015],
    ['marca' => 'Ford', 'modelo' => 'Focus', 'precio' => 11000, 'year' => 2014],
    ['marca' => 'Chevrolet', 'modelo' => 'Cruze', 'precio' => 10500, 'year' => 2013],
    ['marca' => 'Nissan', 'modelo' => 'Sentra', 'precio' => 9800, 'year' => 2011],
    ['marca' => 'Volkswagen', 'modelo' => 'Golf', 'precio' => 15000, 'year' => 2017],
    ['marca' => 'Hyundai', 'modelo' => 'Elantra', 'precio' => 12500, 'year' => 2016],
    ['marca' => 'Kia', 'modelo' => 'Rio', 'precio' => 8900, 'year' => 2010],
    ['marca' => 'Mazda', 'modelo' => '3', 'precio' => 14000, 'year' => 2018],
    ['marca' => 'Subaru', 'modelo' => 'Impreza', 'precio' => 13500, 'year' => 2017],
    ['marca' => 'Peugeot', 'modelo' => '208', 'precio' => 9500, 'year' => 2013],
    ['marca' => 'Renault', 'modelo' => 'Clio', 'precio' => 8700, 'year' => 2012],
    ['marca' => 'Fiat', 'modelo' => 'Punto', 'precio' => 8000, 'year' => 2011],
    ['marca' => 'Seat', 'modelo' => 'Ibiza', 'precio' => 9200, 'year' => 2014],
    ['marca' => 'Opel', 'modelo' => 'Astra', 'precio' => 9700, 'year' => 2013],
    ['marca' => 'BMW', 'modelo' => '320i', 'precio' => 21000, 'year' => 2016],
    ['marca' => 'Mercedes-Benz', 'modelo' => 'C200', 'precio' => 23000, 'year' => 2017],
    ['marca' => 'Audi', 'modelo' => 'A3', 'precio' => 19000, 'year' => 2015],
    ['marca' => 'Volvo', 'modelo' => 'S40', 'precio' => 16000, 'year' => 2014],
    ['marca' => 'Citroen', 'modelo' => 'C4', 'precio' => 9400, 'year' => 2012],
]);

    }
}
