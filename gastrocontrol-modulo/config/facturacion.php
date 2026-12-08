<?php

return [
    // true: los precios del menú ya incluyen el ISV (lo habitual en restaurantes).
    'precios_incluyen_isv' => (bool) env('FACTURA_PRECIOS_INCLUYEN_ISV', true),
];
