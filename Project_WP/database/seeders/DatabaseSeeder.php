<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаём роль (необходима для внешнего ключа rl_ID в users)
        $role = Role::firstOrCreate(
            ['rl_ID' => 1],
            ['rl_name' => 'Student']
        );

        // 2. Создаём одного пользователя с ID = 1
        $user = User::firstOrCreate(
            ['id' => 1],
            [
                'name'     => 'Иван Иванов',
                'email'    => 'student@example.com',
                'password' => Hash::make('password123'),
                'rl_ID'    => $role->rl_ID,
            ]
        );

        // 3. Создаём один курс
        $course = Course::firstOrCreate(
            ['crs_ID' => 1],
            [
                'crs_title'       => 'Основы C и Linux',
                'crs_description' => 'Изучение компиляции GCC, работы с Makefile и системного программирования.',
            ]
        );

        // 4. Подписываем пользователя (id = 1) на созданный курс
        Enrollment::firstOrCreate(
            [
                'enr_user'   => $user->id,
                'enr_course' => $course->crs_ID,
            ],
            [
                'enr_date' => now(),
            ]
        );
    }
}