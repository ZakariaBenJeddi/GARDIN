<?php

namespace Tests\Feature;

use App\Services\GradinSchema;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/* L'inscription doit créer la base manquante, ou dire clairement que MySQL est arrêté. */
class DatabaseAvailabilityTest extends TestCase
{
    private string $database;

    protected function setUp(): void
    {
        parent::setUp();
        $this->database = (string) config('database.connections.mysql.database');
    }

    protected function tearDown(): void
    {
        config(['database.connections.mysql.database' => $this->database]);
        config(['database.connections.mysql.port' => 3306]);
        DB::purge('mysql');
        GradinSchema::resetReadyFlag();
        GradinSchema::ensure();

        parent::tearDown();
    }

    public function test_register_creates_the_missing_mysql_database_and_returns_201(): void
    {
        $missing = 'gradin_missing_'.bin2hex(random_bytes(3));
        config(['database.connections.mysql.database' => $missing]);
        DB::purge('mysql');
        GradinSchema::resetReadyFlag();

        try {
            $this->postJson('/api/auth/register', [
                'name' => 'Lina',
                'email' => 'lina@example.ma',
                'password' => 'motdepasse',
            ])->assertCreated()->assertJsonPath('user.email', 'lina@example.ma');

            $this->assertSame(1, DB::table('users')->where('email', 'lina@example.ma')->count());
        } finally {
            config(['database.connections.mysql.database' => $this->database]);
            DB::purge('mysql');
            DB::statement('DROP DATABASE IF EXISTS `'.$missing.'`');
        }
    }

    public function test_register_returns_503_when_mysql_is_unreachable(): void
    {
        config(['database.connections.mysql.port' => 3399]);
        DB::purge('mysql');
        GradinSchema::resetReadyFlag();

        $this->postJson('/api/auth/register', [
            'name' => 'Lina',
            'email' => 'lina-down@example.ma',
            'password' => 'motdepasse',
        ])->assertStatus(503)->assertJsonPath(
            'error',
            'MySQL ne répond pas. Démarrez MySQL, puis rechargez la page.',
        );
    }
}
