<?php
function badgeEstado(string $estado): string
{
    $mapa = [
        'abierto' => 'bg-danger',
        'en_proceso' => 'bg-warning text-dark',
        'cerrado' => 'bg-success',
    ];
    $clase = $mapa[$estado] ?? 'bg-secondary';
    $label = match ($estado) {
        'abierto' => 'Abierto',
        'en_proceso' => 'En Proceso',
        'cerrado' => 'Cerrado',
        default => $estado,
    };
    return "<span class=\"badge $clase\">$label</span>";
}

function badgePrioridad(string $prioridad): string
{
    $mapa = [
        'baja' => 'bg-info text-dark',
        'media' => 'bg-primary',
        'alta' => 'bg-orange',
        'urgente' => 'bg-danger',
    ];
    $clase = $mapa[$prioridad] ?? 'bg-secondary';
    return "<span class=\"badge $clase\">" . ucfirst($prioridad) . "</span>";
}
