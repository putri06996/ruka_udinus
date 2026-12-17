<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Ruang A1.01',
                'category' => 'Kelas',
                'building' => 'Gedung A',
                'floor' => 1,
                'capacity' => 40,
                'facilities' => [
                    'AC',
                    'Proyektor',
                    'Papan Tulis',
                    'Meja dan Kursi',
                ],
            ],
            [
                'name' => 'Lab. Komputer 1',
                'category' => 'Laboratorium',
                'building' => 'Gedung B',
                'floor' => 2,
                'capacity' => 30,
                'facilities' => [
                    'AC',
                    'Komputer',
                    'Proyektor',
                    'Internet',
                ],
            ],
            [
                'name' => 'Ruang Seminar',
                'category' => 'Seminar',
                'building' => 'Gedung A',
                'floor' => 3,
                'capacity' => 100,
                'facilities' => [
                    'AC',
                    'Proyektor',
                    'Sound System',
                    'Mikrofon',
                ],
            ],
            [
                'name' => 'Aula FTC',
                'category' => 'Aula',
                'building' => 'Gedung A',
                'floor' => 1,
                'capacity' => 200,
                'facilities' => [
                    'AC',
                    'Sound System',
                    'Proyektor',
                    'Panggung',
                ],
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}