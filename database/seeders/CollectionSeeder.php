<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CollectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('collections')->insert([
            [
                'name' => 'Cortinados Blackout',
                'description' => 'Cortinados opacos de alta densidade que bloqueiam até 99% da luminosidade exterior e oferecem excelente isolamento térmico e acústico para quartos e salas.',
                'img' => '/img/colecoes/blackout.svg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Cortinados de Linho',
                'description' => 'Elegância natural com tecidos leves e translúcidos que filtram suavemente a luz do dia, trazendo frescura e sofisticação intemporal à decoração.',
                'img' => '/img/colecoes/linho.svg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Estores de Rolo',
                'description' => 'Soluções modernas e minimalistas de controlo solar, ideais para cozinhas, escritórios e espaços contemporâneos com fácil manutenção.',
                'img' => '/img/colecoes/estores.svg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Varões e Calhas',
                'description' => 'Estruturas resistentes em alumínio, aço escovado e madeira maciça, desenhadas para suportar desde tecidos leves até cortinados pesados com deslize silencioso.',
                'img' => '/img/colecoes/varoes.svg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Almofadas e Têxteis',
                'description' => 'Complementos decorativos em veludo, algodão e linho coordenáveis com os nossos cortinados, perfeitos para harmonizar qualquer divisão da casa.',
                'img' => '/img/colecoes/texteis.svg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
