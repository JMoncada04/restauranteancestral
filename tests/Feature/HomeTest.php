<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function test_inicio_muestra_el_nombre_del_restaurante(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertSeeText('Restaurante Ancestral');
    }

    public function test_perfil_redirige_al_invitado_al_login(): void
    {
        $this->get('/perfil')->assertRedirect(route('login'));
    }
}
