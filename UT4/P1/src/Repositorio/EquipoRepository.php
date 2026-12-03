<?php

final class EquipoRepository {

    public function buscarPorId(int $id): ?Equipo {

        $sql =
        'SELECT e.id, e.nombre AS equipo nombre, e.categoria_codigo,
            c.nombre AS categoria_nombre, u.nombre AS ubicacion_nombre, e.observaciones
        FROM equipos AS e
        JOIN categorias AS c ON c.codigo = e.categorita_codigo
        JOIN ubicaciones AS u ON u.id = e.ubicacion_id
        WHERE e.id = :id'

        $stmt = $this->pdo->prepare($sql);
        $stmt = execute(['id' => $id]);
        $equipo = $stmt
    }
}