<?php

namespace Database\Factories;

use Alirezasedghi\LaravelImageFaker\ImageFaker;
use Alirezasedghi\LaravelImageFaker\Services\Picsum;
use App\Models\Categoria;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $imageFaker = new ImageFaker(new Picsum());
        $categorias=Categoria::all();
        return [
            'titulo'=>fake()->unique()->realText(60),
            'contenido'=>fake()->realText(250),
            'estado'=>fake()->randomElement(['Publicado', 'Borrador']),
            'categoria_id'=>$categorias->random()->id,
            'imagen'=>'/imagenes/'.basename($imageFaker->image(storage_path('app/public/imagenes'))),
        ];
    }
}
