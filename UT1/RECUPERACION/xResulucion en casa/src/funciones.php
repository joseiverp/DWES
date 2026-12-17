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

function texto(array $get, string $clave): string
{
    $valor = $get[$clave] ?? '';

    if (!is_string($valor)) {
        return '';
    }
    return mb_strtolower(trim($valor));
}

function filtros(array $get): array
{
    // B1. Lee y normaliza los cuatro filtros.
    $categoria = texto($get, 'categoria');
    $q = texto($get, 'q');
    $solo = texto($get, 'solo');
    $orden = texto($get, 'orden');

    $categoriasValidas = ['foto', 'audio'];

    if (!in_array($categoria, $categoriasValidas, true)) {
        $categoria = 'todas';
    }
    $solo = $solo === '1' ? $solo : '0';
    $orden = $orden === 'precio' ? $orden : 'fecha';

    return ['categoria' => $categoria, 'q' => $q, 'solo' => $solo, 'orden' => $orden];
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
        return 'Cerrado';
    }
    return $taller['plazas'] === 0 ? 'Completo' : 'Abierto';
}

function diasParaCerrar(array $taller, DateTimeImmutable $hoy): ?int
{

    // B2. Devuelve los días restantes si el taller está abierto.
    $estado = estado($taller, $hoy);

    if ($estado !== 'Abierto') {
        return null;
    }
    $hasta = dia($taller['hasta']);

    $dias = $hoy->diff($hasta)->days;
    return $dias;
}

function vaAntes(array $a, array $b, string $orden): bool
{

    if ($orden === 'fecha') {
        if ($a['fecha'] !== $b['fecha']) {
            return $a['fecha'] < $b['fecha'];
        }
        if ($a['precio'] !== $b['precio']) {
            return $a['precio'] < $b['precio'];
        }
    }

    if ($orden === 'precio') {
        if ($a['precio'] !== $b['precio']) {
            return $a['precio'] < $b['precio'];
        }
        if ($a['fecha'] !== $b['fecha']) {
            return $a['fecha'] < $b['fecha'];
        }
    }
    return $a['id'] < $b['id'];
}

function seleccionar(array $talleres, array $filtros, DateTimeImmutable $hoy): array
{
    // B2. Filtra, añade el estado y ordena.

    $orden = $filtros['orden'];

    $categoria = $filtros['categoria'];
    $q = $filtros['q'];
    $solo = $filtros['solo'];

    $seleccionados = [];

    foreach ($talleres as $taller) {

        $estado = estado($taller, $hoy);

        if (
            ($categoria === 'todas' || $taller['categoria'] === $categoria)
            &&
            ($q === '' || str_contains(mb_strtolower($taller['titulo']), $q) || str_contains(mb_strtolower($taller['sala']), $q))
            &&
            ($solo === '0' || $estado === 'Abierto')

        ) {
            $taller['estado'] = $estado;
            $seleccionados[] = $taller;
        }
    }

    $total = count($seleccionados);
    for ($i = 0; $i < $total - 1; $i++) {
        for ($j = 0; $j < $total - 1 - $i; $j++) {

            if (vaAntes($seleccionados[$j + 1], $seleccionados[$j], $orden)) {
                $aux = $seleccionados[$j];
                $seleccionados[$j] = $seleccionados[$j + 1];
                $seleccionados[$j + 1] = $aux;
            }
        }
    }

    return $seleccionados;
}


function resumen(array $filas): array
{
    // B4. Cuenta las filas por estado y prepara la lista reducida.
    $porEstado = ['Próximo' => 0, 'Abierto' => 0, 'Completo' => 0, 'Cerrado' => 0];
    $talleres = [];

    foreach ($filas as $fila) {
        $porEstado[$fila['estado']]++;

        $talleres[] = [
            'id' => $fila['id'],
            'titulo' => $fila['titulo'],
            'estado' => $fila['estado'],
        ];
    }

    return [
        'total' => count($filas),
        'porEstado' => $porEstado,
        'talleres' => $talleres,
    ];
}
