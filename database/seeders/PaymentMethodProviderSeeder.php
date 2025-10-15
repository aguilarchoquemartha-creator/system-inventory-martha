<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethodProvider;

class PaymentMethodProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            ['name' => 'Efectivo', 'description' => 'Pago en efectivo'],
            ['name' => 'Transferencia Bancaria', 'description' => 'Transferencia desde cuenta bancaria'],
            ['name' => 'Cheque', 'description' => 'Pago con cheque'],
            ['name' => 'Tarjeta de Crédito', 'description' => 'Pago con tarjeta de crédito'],
            ['name' => 'Tarjeta de Débito', 'description' => 'Pago con tarjeta de débito'],
            ['name' => 'Crédito Proveedor', 'description' => 'Crédito otorgado por el proveedor'],
            ['name' => 'Contra Entrega', 'description' => 'Pago contra entrega de mercancía'],
            ['name' => 'Letra de Cambio', 'description' => 'Pago mediante letra de cambio'],
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethodProvider::create($method);
        }
    }
}
