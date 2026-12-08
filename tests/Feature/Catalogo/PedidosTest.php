<?php

namespace Tests\Feature\Catalogo;

use Tests\TestCase;

class PedidosTest extends TestCase
{
    public function test_carrito_vacio_invita_a_ver_el_menu(): void
    {
        $this->withoutVite()->get('/carrito')
            ->assertOk()
            ->assertSeeText('Tu pedido está vacío');
    }

    public function test_mis_pedidos_redirige_al_invitado_al_login(): void
    {
        $this->get('/pedidos')->assertRedirect(route('login'));
    }

    public function test_enviar_pedido_exige_sesion(): void
    {
        $this->post('/pedidos', ['mesa' => 1])->assertRedirect(route('login'));
    }

    public function test_agregar_exige_un_platillo_valido(): void
    {
        $this->from('/menu')->post('/carrito', ['cantidad' => 1])
            ->assertRedirect('/menu')
            ->assertSessionHasErrors('id_platillo');
    }
}
