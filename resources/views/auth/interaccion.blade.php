<style>
    .cuentas-panel { width: min(100%, 33rem); margin: clamp(1.25rem, 5vw, 4rem) auto; }
    .cuentas-panel .card { padding: clamp(1.15rem, 4vw, 2.75rem); border-top: 3px solid var(--color-terracota-500); }
    .cuentas-panel h1 { font: 500 clamp(2rem, 4vw, 3rem)/1.08 var(--font-display); color: var(--color-terracota-700); letter-spacing: -.035em; }
    .cuentas-panel h2 { font-size: clamp(1.55rem, 3vw, 2rem); }
    .cuentas-panel form { display: grid; gap: 1rem; margin-top: 1.6rem; }
    .cuentas-panel .field input { min-height: 48px; min-width: 0; }
    .cuentas-panel .field label { font-size: .95rem; }
    .cuentas-panel .btn { margin-top: .35rem; min-height: 48px; }
    .cuentas-panel a, .cuentas-panel [data-clave] { color: var(--color-terracota-700); text-decoration: underline; text-underline-offset: .18em; }
    .cuentas-panel a:hover, .cuentas-panel [data-clave]:hover { color: var(--color-terracota-900); }
    .cuentas-clave { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: .4rem; }
    .cuentas-clave .field { display: contents; }
    .cuentas-clave label, .cuentas-clave .field-error, .cuentas-ayuda { grid-column: 1 / -1; }
    .cuentas-clave .field input { grid-column: 1 / -1; grid-row: 2; }
    .cuentas-clave:has([data-clave]:not([hidden])) input { padding-inline-end: 5rem; }
    .cuentas-clave [data-clave] { grid-column: 2; grid-row: 2; align-self: center; margin-right: .25rem; min-height: 44px; min-width: 4.25rem; font-size: .875rem; cursor: pointer; }
    .cuentas-ayuda { font-size: .9rem; }
    .cuentas-opciones, .cuentas-opciones label { display: flex; align-items: center; }
    .cuentas-opciones { justify-content: space-between; flex-wrap: wrap; gap: 0 1rem; }
    .cuentas-opciones label { min-height: 44px; gap: .55rem; cursor: pointer; }
    .cuentas-opciones input { width: 1.1rem; height: 1.1rem; accent-color: var(--color-terracota-700); }
    .cuentas-panel a { display: inline-flex; align-items: center; min-height: 44px; }
    .cuentas-pie { margin-top: 1.5rem; padding-top: .65rem; border-top: 1px solid var(--color-borde); }
    .cuentas-perfil { width: min(100%, 64rem); }
    .cuentas-columnas { display: grid; gap: 1.5rem; margin-top: 1.5rem; align-items: start; }
    @media (min-width: 52rem) {
        .cuentas-columnas { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: stretch; }
        .cuentas-columnas > .card, .cuentas-columnas form { display: flex; flex-direction: column; }
        .cuentas-columnas form { flex: 1; }
        .cuentas-columnas form > .btn { margin-top: auto; }
    }
    @media (min-width: 36rem) and (max-width: 51.99rem) { .cuentas-perfil { max-width: 36rem; } }
    .cuentas-editorial {
        width: min(100%, 66rem); display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: clamp(2rem, 8vw, 7rem); align-items: start;
    }
    .cuentas-intro { border-top: 1px solid var(--color-borde); padding-top: 1.25rem; }
    .cuentas-intro h1 { font-size: clamp(2.25rem, 4.8vw, 4rem); text-wrap: balance; }
    .cuentas-intro p { margin-top: .9rem; max-width: 38ch; overflow-wrap: anywhere; }
    .cuentas-foto { width: 100%; max-height: 16rem; object-fit: cover; object-position: center 52%; margin-top: 2rem; }
    .cuentas-editorial .card, .cuentas-perfil .card {
        padding: 1.25rem 0; border: 0; border-top: 1px solid var(--color-borde);
        border-radius: 0; background: transparent;
    }
    .cuentas-editorial form { margin-top: 0; }
    .cuentas-perfil .cuentas-columnas { gap: clamp(2rem, 6vw, 5rem); }
    @media (max-width: 47.99rem) {
        .cuentas-editorial { grid-template-columns: 1fr; max-width: 33rem; gap: 1.25rem; }
        .cuentas-intro { padding-top: .9rem; }
        .cuentas-foto { display: none; }
    }
</style>
<script>
    for (const toggle of document.querySelectorAll('[data-clave]')) {
        const field = document.getElementById(toggle.dataset.clave);
        if (!field) continue;
        toggle.hidden = false;
        toggle.addEventListener('click', () => {
            const show = field.type === 'password';
            field.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(show));
            toggle.textContent = show ? 'Ocultar' : 'Mostrar';
        });
    }
    for (const form of document.querySelectorAll('[data-cuenta-form]')) {
        const submit = form.querySelector('[type="submit"]');
        const label = submit.textContent;
        form.addEventListener('submit', (event) => {
            if (submit.disabled) { event.preventDefault(); return; }
            submit.disabled = true;
            submit.setAttribute('aria-busy', 'true');
            submit.textContent = 'Procesando…';
        });
        window.addEventListener('pageshow', () => {
            submit.disabled = false;
            submit.removeAttribute('aria-busy');
            submit.textContent = label;
        });
    }
</script>
