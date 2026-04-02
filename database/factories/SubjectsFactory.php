<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subjects>
 */
class SubjectsFactory extends Factory
{
    public array $subject = ['Comsci', 'Itelect', 'Intech'];
    public array $day     = ['m', 't', 'w', 'th', 'f', 's'];

    public function definition(): array
    {
        $sub = fake()->randomElement($this->subject);

        return [
            'name' => $sub . rand(1000, 4999),
            'day'  => fake()->randomElement($this->day),
            'time' => $this->getRandomTimeRange(),
            'room' => $sub . ' Lab Room',
        ];
    }

    private function getRandomTimeRange(): string
    {
        $start = rand(7, 17);
        return $start . ':00-' . ($start + 2) . ':00';
    }
}
