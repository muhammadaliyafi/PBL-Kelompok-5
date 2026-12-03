<?php

namespace Tests\Feature;

use App\Models\User;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleSsoIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function mockGoogleUser(string $id, string $name, string $email): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->id = $id;
        $abstractUser->name = $name;
        $abstractUser->email = $email;

        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_redirect_ke_halaman_oauth_google(): void
    {
        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get('/auth/google');

        $response->assertStatus(302);
        $response->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_callback_google_menolak_email_non_politala(): void
    {
        $this->mockGoogleUser('google-999', 'Pengguna Umum', 'user.umum@gmail.com');

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'Akses ditolak! Silakan gunakan email resmi kampus Politala.');
        $this->assertGuest();
    }

    public function test_callback_google_mahasiswa_baru_otomatis_registrasi_dan_pisah_nim(): void
    {
        $this->mockGoogleUser(
            'google-mhs-052',
            '2501301052 MUHAMMAD ALI YAFI',
            'muhammad.ali@mhs.politala.ac.id'
        );

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'google_id' => 'google-mhs-052',
            'email'     => 'muhammad.ali@mhs.politala.ac.id',
            'nim'       => '2501301052',
            'nama'      => 'Muhammad Ali Yafi',
            'role'      => 'mahasiswa',
        ]);
    }

    public function test_callback_google_sinkronisasi_akun_lama_dan_redirect_sesuai_role(): void
    {
        $existingUser = User::create([
            'nama'     => 'Admin Gugus TA Politala',
            'email'    => 'gugusta@politala.ac.id',
            'role'     => 'admin',
            'nim'      => '199001012020121001',
            'password' => bcrypt('password123'),
        ]);

        $this->mockGoogleUser(
            'google-gugus-001',
            'Admin Gugus TA Politala',
            'gugusta@politala.ac.id'
        );

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('gugusta.dashboard'));
        $this->assertAuthenticatedAs($existingUser);

        $this->assertDatabaseHas('users', [
            'id'        => $existingUser->id,
            'google_id' => 'google-gugus-001',
            'role'      => 'admin',
        ]);
    }

    public function test_callback_google_menangani_exception_dengan_aman(): void
    {
        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andThrow(new Exception('Invalid OAuth State'));

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }
}
