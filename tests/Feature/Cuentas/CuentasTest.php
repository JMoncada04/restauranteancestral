<?php

namespace Tests\Feature\Cuentas;

use App\Models\Cliente;
use App\Models\CuentaCliente;
use App\Notifications\RestablecerContrasena;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class CuentasTest extends TestCase
{
    use DatabaseTransactions;

    private const CLAVE = 'Una clave de prueba 42';

    private function datos(): array
    {
        return [
            'nombre_completo' => 'Cliente de prueba',
            'telefono' => '+504 2222-0000',
            'email' => Str::uuid().'@example.test',
            'password' => self::CLAVE,
            'password_confirmation' => self::CLAVE,
        ];
    }

    private function cuenta(): CuentaCliente
    {
        $datos = $this->datos();
        $cliente = Cliente::create(['nombre_completo' => $datos['nombre_completo'], 'email' => $datos['email']]);
        $cuenta = new CuentaCliente(['email' => $datos['email']]);
        $cuenta->cliente()->associate($cliente);
        $cuenta->password_hash = Hash::make(self::CLAVE);
        $cuenta->saveOrFail();
        return $cuenta;
    }

    public function test_registro_crea_dos_filas_y_no_vincula_el_cliente_del_cajero(): void
    {
        $datos = $this->datos();
        $previo = Cliente::create(['nombre_completo' => 'Cliente de caja', 'email' => $datos['email']]);
        $this->post(route('registro.store'), array_merge($datos, ['email' => ' '.strtoupper($datos['email']).' ']))
            ->assertRedirect(route('home'))->assertSessionHas('success');
        $cuenta = CuentaCliente::where('email', $datos['email'])->sole();
        $this->assertAuthenticatedAs($cuenta, 'cliente');
        $this->assertTrue($cuenta->cliente->isNot($previo));
        $this->assertSame($datos['email'], $cuenta->cliente->email);
        $this->assertNull($cuenta->cliente->dni_rtn);
        $this->assertNotSame(self::CLAVE, $cuenta->password_hash);
        $this->assertSame('bcrypt', password_get_info($cuenta->password_hash)['algoName']);
        $this->assertTrue(Hash::check(self::CLAVE, $cuenta->password_hash));
    }

    public function test_fallo_al_guardar_cuenta_revierte_el_cliente(): void
    {
        $datos = $this->datos();
        CuentaCliente::creating(fn () => throw new RuntimeException('Fallo simulado de la segunda escritura'));
        $this->withoutExceptionHandling();
        try {
            $this->post(route('registro.store'), $datos);
            $this->fail('Debía fallar la segunda escritura');
        } catch (RuntimeException $error) {
            $this->assertSame('Fallo simulado de la segunda escritura', $error->getMessage());
        }
        $this->assertDatabaseMissing('clientes', ['email' => $datos['email']]);
        $this->assertDatabaseMissing('cuentas_cliente', ['email' => $datos['email']]);
    }

    public function test_registro_rechaza_correo_repetido(): void
    {
        $cuenta = $this->cuenta();
        $this->post(route('registro.store'), array_merge($this->datos(), ['email' => strtoupper($cuenta->email)]))
            ->assertSessionHasErrors('email');
        $this->assertSame(1, Cliente::where('email', $cuenta->email)->count());
    }

    public function test_login_recordado_y_logout(): void
    {
        $c = $this->cuenta();
        $this->withSession(['url.intended' => route('perfil')])
            ->post(route('login.store'), ['email' => $c->email, 'password' => self::CLAVE, 'remember' => 1])
            ->assertRedirect(route('perfil'))->assertCookie(Auth::guard('cliente')->getRecallerName());
        $this->assertAuthenticatedAs($c, 'cliente');
        $this->get(route('login'))->assertRedirect(route('home'));
        $this->get(route('registro'))->assertRedirect(route('home'));
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest('cliente');
    }

    public function test_destino_externo_se_descarta(): void
    {
        $c = $this->cuenta();
        $this->withSession(['url.intended' => 'https://example.org/'])
            ->post(route('login.store'), ['email' => $c->email, 'password' => self::CLAVE])
            ->assertRedirect(route('home'));
    }

    public function test_error_generico_y_bloqueo_al_sexto_intento(): void
    {
        $cuenta = $this->cuenta();
        $envio = fn ($email) => $this->post(route('login.store'), ['email' => $email, 'password' => 'incorrecta']);
        $envio($this->datos()['email'])->assertSessionHasErrors(['email' => __('auth.failed')]);
        for ($i = 0; $i < 5; $i++) {
            $envio($cuenta->email)->assertSessionHasErrors(['email' => __('auth.failed')]);
        }
        $this->post(route('login.store'), ['email' => $cuenta->email, 'password' => self::CLAVE])
            ->assertSessionHasErrors('email');
        $this->assertStringContainsString('segundos', session('errors')->first('email'));
        $this->assertGuest('cliente');
        $this->travel(61)->seconds();
        $this->post(route('login.store'), ['email' => $cuenta->email, 'password' => self::CLAVE])
            ->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($cuenta, 'cliente');
    }

    public function test_perfil_protegido_y_actualiza_solo_al_titular(): void
    {
        $this->get(route('perfil'))->assertRedirect(route('login'));
        $propia = $this->cuenta();
        $otra = $this->cuenta();
        $datos = [
            'nombre_completo' => 'Nombre actualizado', 'telefono' => '1234', 'email' => $this->datos()['email'],
            'id_cliente' => $otra->id_cliente, 'id_cuenta' => $otra->getKey(),
        ];
        $this->actingAs($propia, 'cliente')->put(route('perfil.update'), $datos)->assertSessionHasNoErrors();
        $this->assertSame($datos['email'], $propia->fresh()->email);
        $this->assertSame($datos['email'], $propia->fresh()->cliente->email);
        $this->assertSame($datos['nombre_completo'], $propia->fresh()->cliente->nombre_completo);
        $this->assertSame($otra->email, $otra->fresh()->email);
        $this->assertSame($otra->email, $otra->fresh()->cliente->email);
        $this->put(route('perfil.update'), array_merge($datos, ['email' => $otra->email]))->assertSessionHasErrors('email');
        $this->put(route('perfil.update'), $datos)->assertSessionHasNoErrors();
    }

    public function test_cambio_de_clave_exige_la_actual(): void
    {
        $c = $this->cuenta();
        $datos = ['current_password' => 'incorrecta', 'password' => 'Otra clave 42', 'password_confirmation' => 'Otra clave 42'];
        $this->actingAs($c, 'cliente')->put(route('perfil.password'), $datos)->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check(self::CLAVE, $c->fresh()->password_hash));
        $datos['current_password'] = self::CLAVE;
        $this->put(route('perfil.password'), $datos)->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check($datos['password'], $c->fresh()->password_hash));
    }

    private function solicitarToken(CuentaCliente $c): string
    {
        Notification::fake();
        $this->post(route('password.email'), ['email' => $this->datos()['email']])
            ->assertSessionHas('status', __('passwords.sent'));
        $this->post(route('password.email'), ['email' => $c->email])->assertSessionHas('status', __('passwords.sent'));
        Notification::assertSentTo($c, RestablecerContrasena::class);
        return Notification::sent($c, RestablecerContrasena::class)->sole()->token;
    }

    private function resetear(CuentaCliente $c, string $token)
    {
        return $this->post(route('password.update'), [
            'email' => $c->email, 'token' => $token,
            'password' => 'Nueva clave 2026', 'password_confirmation' => 'Nueva clave 2026',
        ]);
    }

    public function test_recuperacion_de_un_solo_uso_invalida_recordarme(): void
    {
        $c = $this->cuenta();
        $c->setRememberToken(Str::random(60));
        $c->save();
        $token = $this->solicitarToken($c);
        $this->resetear($c, $token)->assertRedirect(route('login'))->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('Nueva clave 2026', $c->fresh()->password_hash));
        $this->assertNotSame($c->remember_token, $c->fresh()->remember_token);
        $this->assertGuest('cliente');
        $this->resetear($c, $token)->assertSessionHasErrors('email');
    }

    public function test_recuperacion_expira_a_los_60_minutos(): void
    {
        $c = $this->cuenta();
        $token = $this->solicitarToken($c);
        $this->travel(60)->minutes();
        $this->travel(1)->seconds();
        $this->resetear($c, $token)->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check(self::CLAVE, $c->fresh()->password_hash));
    }
}
