<x-ui.input name="nombre_completo" label="Nombre completo" autocomplete="name" maxlength="150" :value="$cuenta->cliente->nombre_completo ?? null" required />
<x-ui.input name="email" label="Correo electrónico" type="email" autocomplete="email" maxlength="120" :value="$cuenta->email ?? null" required />
<x-ui.input name="telefono" label="Teléfono (opcional)" type="tel" autocomplete="tel" maxlength="30" :value="$cuenta->cliente->telefono ?? null" />
