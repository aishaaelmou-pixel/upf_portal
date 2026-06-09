<?php

/** @var \Illuminate\Database\Eloquent\Factory \$factory */

use App\Models\Student;
use Faker\Factory as FakerFactory;

$factory->define(Student::class, function (\Faker\Generator $faker) {
    return [
        'first_name' => $faker->firstNameMale,
        'last_name'  => $faker->lastName,
        'email'      => $faker->unique()->safeEmail,
        'photo_path' => 'images/placeholders/student_avatar.png',
    ];
});
