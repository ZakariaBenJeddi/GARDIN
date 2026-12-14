<?php

namespace Tests\Feature;

use App\Models\SportMatch;
use App\Models\User;
use App\Services\GradinSchema;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/* Auth client/admin, réservation liée au client, PDF billet. */
class AuthAndTicketTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->resetGradinSchema();
    }

    /* Vide les tables métier puis recrée le schéma de démo. */
    private function resetGradinSchema(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach (['reservations', 'prices', 'matches', 'users', 'admins'] as $table) {
            DB::statement("DROP TABLE IF EXISTS {$table}");
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        GradinSchema::resetReadyFlag();
        GradinSchema::ensure();
    }

    public function test_client_register_requires_unique_email_and_min_password(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Sara',
            'email' => 'sara@example.ma',
            'password' => 'short',
        ])->assertStatus(400);

        $this->postJson('/api/auth/register', [
            'name' => 'Sara',
            'email' => 'sara@example.ma',
            'password' => 'motdepasse',
        ])->assertCreated()->assertJsonPath('user.email', 'sara@example.ma');

        $this->postJson('/api/auth/register', [
            'name' => 'Autre',
            'email' => 'sara@example.ma',
            'password' => 'motdepasse',
        ])->assertStatus(409);
    }

    public function test_admin_login_and_protected_match_create(): void
    {
        $this->postJson('/api/matches', [
            'home' => 'A', 'away' => 'B', 'when' => 'Demain', 'place' => 'Stade', 'sport' => 'football',
        ])->assertStatus(401);

        $login = $this->postJson('/api/admin/login', [
            'email' => 'admin@gradin.ma',
            'password' => 'Admin1234',
        ])->assertOk();

        $token = $login->json('token');
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/matches', [
                'home' => 'Wydad',
                'away' => 'Raja',
                'when' => 'Dimanche · 20:00',
                'place' => 'Stade Mohammed V · Casablanca',
                'sport' => 'football',
                'tag' => 'Derby',
            ])
            ->assertCreated();
    }

    public function test_client_can_book_and_download_pdf(): void
    {
        $register = $this->postJson('/api/auth/register', [
            'name' => 'Youssef',
            'email' => 'youssef@example.ma',
            'password' => 'motdepasse',
        ])->assertCreated();
        $token = $register->json('token');

        $matchId = SportMatch::query()->value('id');
        $this->assertNotEmpty($matchId);

        $book = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/matches/'.$matchId.'/reservations', [
                'standId' => 'nord',
                'sector' => '1',
                'block' => 'A',
                'row' => '3',
                'col' => '5',
                'vip' => false,
            ])
            ->assertCreated();

        $ticketId = $book->json('id');
        $this->assertSame('01', $book->json('sector'));
        $this->assertDatabaseHas('reservations', [
            'id' => $ticketId,
            'user_id' => User::query()->where('email', 'youssef@example.ma')->value('id'),
        ]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->get('/api/tickets/'.$ticketId.'/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
