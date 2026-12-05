<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-04 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_confirmed_subscription_shows_membership_and_validity_in_navigation_and_account(): void
    {
        $usuario = User::create([
            'name' => 'Torcedor Teste',
            'email' => 'torcedor@example.test',
            'password' => 'password',
            'cpf' => '12345678901',
            'telefone' => '81999999999',
            'data_nascimento' => '1990-01-01',
            'ativo' => true,
        ]);

        $this->actingAs($usuario)
            ->post(route('pagamento.confirmar', ['plano' => 'Prata']), ['metodo' => 'pix'])
            ->assertRedirect(route('socios.index'));

        $usuario->refresh();

        $this->assertSame('Prata', $usuario->plano);
        $this->assertSame('2026-12-04 10:00:00', $usuario->assinatura_iniciada_em->format('Y-m-d H:i:s'));
        $this->assertSame('2027-01-04 10:00:00', $usuario->assinatura_valida_ate->format('Y-m-d H:i:s'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Minha assinatura')
            ->assertDontSee('Quero ser sócio');

        $this->get(route('conta.show'))
            ->assertOk()
            ->assertSee('Ativa')
            ->assertSee('04/01/2027');
    }

    public function test_user_without_subscription_still_sees_the_membership_offer(): void
    {
        $usuario = User::create([
            'name' => 'Visitante Teste',
            'email' => 'visitante@example.test',
            'password' => 'password',
            'ativo' => true,
        ]);

        $this->actingAs($usuario)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Quero ser sócio')
            ->assertSee('Faça parte da torcida');
    }
}
