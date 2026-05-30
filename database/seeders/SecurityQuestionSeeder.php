<?php

namespace Database\Seeders;

use App\Models\SecurityQuestion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SecurityQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            '¿Cuál es el nombre de tu mascota favorita?',
            '¿En qué ciudad naciste?',
            '¿Cuál es el nombre de tu mejor amigo de la infancia?',
            '¿Cuál fue tu primera escuela?',
            '¿Cuál es tu película favorita?',
            '¿Cuál fue el nombre de tu primer novio/a?',
            '¿Cuál es el nombre de tu madre?',
            '¿Cuál es tu comida favorita?',
            '¿En qué año compraste tu primer coche?',
            '¿Cuál es tu color favorito?',
        ];

        foreach ($questions as $question) {
            SecurityQuestion::create([
                'question' => $question,
                'is_active' => true,
            ]);
        }
    }
}
