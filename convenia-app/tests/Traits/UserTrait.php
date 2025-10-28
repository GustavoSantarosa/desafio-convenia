<?php

declare(strict_types = 1);

namespace Tests\Traits;

use App\Models\User;
use RuntimeException;
use App\Models\Sector;

use App\Models\Customer;

use Illuminate\Http\Response;

use function Pest\Laravel\actingAs;

use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\Artisan;

trait UserTrait
{
    public function user(): User
    {
        /* Artisan::call('db:seed', [
            '--force' => true,
        ]); */

        $user = User::factory()->create([
            'email' => 'teste@hotmail.com',
            'password' => 'password',
        ]);

        auth()->setUser($user);

        actingAs(auth()->user());

        match (config('auth.defaults.guard')) {
            'jwt'  => $this->authJwt(),
            default    => throw new RuntimeException('Guard not implemented in tests: ' . config('auth.defaults.guard')),
        };

        return $user;
    }

    private function authJwt(string $token = '', string $secret = 'password'): void
    {
        if ($token === '') {
            $response = $this->postJson('/auth/v1/login', [
                'email'    => auth()->user()->email,
                'password' => $secret,
            ]);

            $response->assertStatus(Response::HTTP_OK);

            $token = $response->json('access_token');
        }

        Http::macro('withAuth', function () use ($token) {
            return Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ]);
        });
    }
}
