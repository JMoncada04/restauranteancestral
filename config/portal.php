<?php

return [
    // Cantidad de mesas del restaurante (el cliente escribe su número de mesa).
    'mesas' => (int) env('PORTAL_MESAS', 30),
    // Límites del carrito.
    'max_cantidad' => 20,
    'max_lineas' => 30,
    // Solicitudes pendientes que un mismo cliente puede tener a la vez.
    'max_pendientes' => 3,
    'platillos_por_pagina' => 12,
    'moneda' => 'L',
];
