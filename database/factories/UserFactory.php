<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $nidn = (string) fake()->unique()->numerify('01########');

        return [
            'nama_lengkap' => fake('id_ID')->name(),
            'nidn' => $nidn,
            'username' => $nidn,
            'email' => fake()->unique()->safeEmail(),
            'program_studi' => 'Teknik Informatika',
            'jabatan_fungsional' => 'Lektor',
            'password' => static::$password ??= 'Rahasia#123',
            'role' => 'dosen',
            'aktif' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin', 'nidn' => null, 'username' => 'admin'.Str::random(5)]);
    }

    public function pimpinan(): static
    {
        return $this->state(fn () => ['role' => 'pimpinan', 'nidn' => null, 'username' => 'pim'.Str::random(5)]);
    }
}
