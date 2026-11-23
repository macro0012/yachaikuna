<?php

namespace Database\Seeders;

use App\Models\Resource;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        $resources = [
            ['title' => 'Guía rápida de ecuaciones', 'subject' => 'Matemática', 'summary' => 'Pasos para resolver ecuaciones lineales y practicar con ejemplos.', 'content' => 'Despeja la variable aplicando la misma operación a ambos lados. Comprueba cada resultado reemplazando la variable en la ecuación original.', 'file_type' => 'Guía'],
            ['title' => 'Lee, comprende y responde', 'subject' => 'Comunicación', 'summary' => 'Estrategias para encontrar ideas principales y comprender un texto.', 'content' => 'Antes de leer, observa el título. Durante la lectura, identifica quién, qué, cuándo y por qué. Al terminar, explica la idea principal con tus propias palabras.', 'file_type' => 'Ficha'],
            ['title' => 'Everyday English', 'subject' => 'Inglés', 'summary' => 'Vocabulario cotidiano para ganar confianza al conversar.', 'content' => 'Practice greetings, introductions, asking for directions and talking about your daily routine. Try to use each new word in a sentence.', 'file_type' => 'Práctica'],
            ['title' => 'Movimiento en una página', 'subject' => 'Física', 'summary' => 'Distancia, tiempo y velocidad explicados con situaciones cotidianas.', 'content' => 'La velocidad promedio se calcula dividiendo la distancia recorrida entre el tiempo empleado: v = d / t. Revisa que las unidades sean compatibles.', 'file_type' => 'Resumen'],
            ['title' => 'Fracciones paso a paso', 'subject' => 'Matemática', 'summary' => 'Repasa operaciones básicas y comprueba cada respuesta.', 'content' => 'Para sumar fracciones con distinto denominador, encuentra un denominador común, convierte las fracciones equivalentes y suma los numeradores.', 'file_type' => 'Práctica'],
            ['title' => 'Elementos que nos rodean', 'subject' => 'Química', 'summary' => 'Una introducción visual a los elementos de la tabla periódica.', 'content' => 'Los elementos están organizados por número atómico. Busca en objetos cotidianos ejemplos de hierro, cobre, aluminio, carbono y oxígeno.', 'file_type' => 'Lectura'],
        ];

        foreach ($resources as $resource) {
            Resource::firstOrCreate(['title' => $resource['title']], $resource + ['is_published' => true]);
        }
    }
}
