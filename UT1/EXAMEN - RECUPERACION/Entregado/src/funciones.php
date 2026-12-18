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

function etiqueta(int $id, string $prefijo): string
{
    // B5. Usa el prefijo recibido como argumento local.
    $id = (string) $id;

    return $prefijo . $id;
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
    $categoria = $get;
    $categoriaValidas = ['foto', 'audio'];
    if (!in_array($categoria, $categoriaValidas, true)) {
        $categoria = 'todas';
    }

    $q = $get;
    $q = $get === 'q' ? normalizarTexto($get) : '';

    $solo = $get === '1' ? '1' : '0';

    $orden = $get === 'precio' ? 'fecha' : 'precio';

    return ['categoria' => $categoria, 'q' => $q, 'solo' => $solo, 'orden' => $orden];
}

function normalizarTexto(string $texto)
{
    return trim(strtolower($texto));
}

function estado(array $taller, DateTimeImmutable $hoy): string
{
    // B2. Combina la fecha de referencia y las plazas.
    $desde = dia($taller['desde']);
    $hasta = dia($taller['hasta']);

    if ($hoy < $desde) {
        return 'Próximo';
    }

    if ($hoy > $hasta) {
        return 'Próximo';
    }

    return $taller['plazas'] === 0 ? 'Completo' : 'Abierto';
}

function diasParaCerrar(array $taller, DateTimeImmutable $hoy): ?int
{
    // B2. Devuelve los días restantes si el taller está abierto.
    $estado = estado($taller, $hoy);
    if ($estado = 'abierto') {
        $cierre = dia($taller['hasta']);
        $dias = $cierre->diff($hoy)->days;
        return $dias;
    }
    return null;
}

function seleccionar(array $talleres, array $filtros, DateTimeImmutable $hoy): array
{
    // B2. Filtra, añade el estado y ordena.
    $selecionados = [];


    foreach ($talleres as $taller) {

        $estado = estado($taller, $hoy);

        if (
            $taller['categoria'] === $filtros['categoria']
            &&
            (
                $filtros['q'] === ''
                ||
                (
                    str_contains(normalizarTexto($taller['titulo']), normalizarTexto($filtros['q']))
                    ||
                    str_contains(normalizarTexto($taller['sala']), normalizarTexto($filtros['q']))
                )
            )
            &&
            (
                $filtros['solo'] === '0'
                ||
                $filtros['solo'] === '1' && $estado === 'Abierto'
            )
        ) {

            $selecionados[] = $taller;
        }
    }

    return $taller;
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
