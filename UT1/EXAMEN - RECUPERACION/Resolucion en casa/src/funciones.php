<?php

declare(strict_types=1);

function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

function etiqueta(int $id): string
{
    // B5. Usa el prefijo recibido como argumento local.
    return (string) $id;
}

function idDeConsulta(array $get): ?int
{
    $valor = $get['id'] ?? '';
    if (!is_string($valor) || !ctype_digit($valor)) {
        return null;
    }

    $id = (int) $valor;
    return $id > 0 && (string) $id === $valor ? $id : null;
}

function filtros(array $get): array
{
    // B1. Lee y normaliza los cuatro filtros.
    $categoriasValidas = ['foto, audio'];
    if ($get['categorias'] !== 'todas' || !in_array($get['categorias'], $categoriasValidas)) {
        $get['categorias'] = 'todas';
    }

    if ($get['q'])git 
        return ['categoria' => $get['categorias'], 'q' => '', 'solo' => '0', 'orden' => 'fecha'];
}

function estado(array $taller, DateTimeImmutable $hoy): string
{
    // B2. Combina la fecha de referencia y las plazas.
    return 'Próximo';
}

function diasParaCerrar(array $taller, DateTimeImmutable $hoy): ?int
{
    // B2. Devuelve los días restantes si el taller está abierto.
    return null;
}

function seleccionar(array $talleres, array $filtros, DateTimeImmutable $hoy): array
{
    // B2. Filtra, añade el estado y ordena.
    return [];
}

function resumen(array $filas): array
{
    // B4. Cuenta las filas por estado y prepara la lista reducida.
    return [
        'total' => 0,
        'porEstado' => ['Próximo' => 0, 'Abierto' => 0, 'Completo' => 0, 'Cerrado' => 0],
        'talleres' => [],
    ];
}
