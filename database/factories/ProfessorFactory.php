<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Professor;
use Faker\Factory as FakerFactory;

$factory->define(Professor::class, function (\Faker\Generator $faker) {
    return [
        'first_name' => $faker->firstNameMale,
        'last_name'  => $faker->lastName,
        'email'      => $faker->unique()->safeEmail,
        'photo_path' => 'images/placeholders/professor_avatar.png',
    ];
});
