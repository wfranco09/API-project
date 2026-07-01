<?php

/**
 * Limpia textos eliminando espacios y caracteres especiales HTML.
 */
function limpiarTexto($texto)
{
    return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
}

/**
 * Valida que un valor sea un número entero.
 */
function validarEntero($valor)
{
    return filter_var($valor, FILTER_VALIDATE_INT);
}

/**
 * Valida que un valor sea un número decimal.
 */
function validarDecimal($valor)
{
    return filter_var($valor, FILTER_VALIDATE_FLOAT);
}