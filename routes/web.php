<?php

foreach (['cuentas', 'catalogo', 'solicitudes', 'pagos'] as $modulo) {
    $archivo = __DIR__.'/'.$modulo.'.php';

    if (file_exists($archivo)) {
        require $archivo;
    }
}
