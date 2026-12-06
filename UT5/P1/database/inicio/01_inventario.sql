BEGIN;
SET LOCAL client_encoding = 'UTF8';

-- TODO 01. Crear las tablas categorias, ubicaciones y equipos según el enunciado.
CREATE TABLE IF NOT EXISTS categorias (
    codigo TEXT PRIMARY KEY CHECK (btrim(codigo) <> ''),
    nombre TEXT NOT NULL CHECK (btrim(nombre) <> '')
);

CREATE TABLE IF NOT EXISTS ubicaciones (
    id INTEGER PRIMARY KEY CHECK (id > 0),
    nombre TEXT NOT NULL CHECK (btrim(nombre) <> '')
);

CREATE TABLE IF NOT EXISTS equipos (
    id INTEGER PRIMARY KEY CHECK (id > 0),
    nombre TEXT NOT NULL CHECK (btrim(nombre) <> ''),
    categoria_codigo TEXT NOT NULL,
    ubicacion_id INTEGER NOT NULL,
    observaciones TEXT NOT NULL,
    CONSTRAINT fk_equipos_categoria
        FOREIGN KEY (categoria_codigo) REFERENCES categorias (codigo),
    CONSTRAINT fk_equipos_ubicacion
        FOREIGN KEY (ubicacion_id) REFERENCES ubicaciones (id)
);

-- TODO 02. Insertar las categorías, las ubicaciones y los equipos indicados en el enunciado.
INSERT INTO categorias (codigo, nombre)
VALUES
    ('audio', 'Audio'),
    ('proyeccion', 'Proyección'),
    ('informatica', 'Informática')
ON CONFLICT (codigo) DO NOTHING;

INSERT INTO ubicaciones (id, nombre)
VALUES
    (1, 'Armario A1'),
    (2, 'Aula 2.4')
ON CONFLICT (id) DO NOTHING;

INSERT INTO equipos (id, nombre, categoria_codigo, ubicacion_id, observaciones)
VALUES
    (7, 'Altavoz portátil', 'audio', 1, 'Revisar el cable de carga.'),
    (12, 'Micrófono de mano', 'audio', 1, 'Cambiar las pilas de repuesto.'),
    (21, 'Proyector del aula', 'proyeccion', 2, 'Limpiar el filtro.')
ON CONFLICT (id) DO NOTHING;

COMMIT;
