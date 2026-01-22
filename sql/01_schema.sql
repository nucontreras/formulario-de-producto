-- =====================================
-- Tabla: bodega
-- =====================================
CREATE TABLE bodega (
    id SERIAL PRIMARY KEY,          -- ID autoincremental único para cada bodega.
    nombre VARCHAR(50) NOT NULL     -- Nombre de la bodega, obligatorio, máximo 50 caracteres.
);

-- =====================================
-- Tabla: sucursal
-- =====================================
CREATE TABLE sucursal (
    id SERIAL PRIMARY KEY,          -- ID autoincremental único para cada sucursal.
    bodega_id INT NOT NULL,         -- ID de la bodega a la que pertenece esta sucursal (obligatorio).
    nombre VARCHAR(50) NOT NULL,    -- Nombre de la sucursal, obligatorio.
    FOREIGN KEY (bodega_id) REFERENCES bodega(id)  -- Relación con la tabla bodega.
);

-- =====================================
-- Tabla: moneda
-- =====================================
CREATE TABLE moneda (
    id SERIAL PRIMARY KEY,          -- ID autoincremental único para cada moneda.
    nombre VARCHAR(20) NOT NULL     -- Nombre de la moneda (ej. USD, CLP), obligatorio.
);

-- =====================================
-- Tabla: producto
-- =====================================
CREATE TABLE producto (
    id SERIAL PRIMARY KEY,           -- ID autoincremental único para cada producto.
    codigo VARCHAR(15) UNIQUE NOT NULL, -- Código del producto, obligatorio y único.
    nombre VARCHAR(50) NOT NULL,     -- Nombre del producto, obligatorio.
    bodega_id INT NOT NULL,          -- ID de la bodega donde está el producto (obligatorio).
    sucursal_id INT NOT NULL,        -- ID de la sucursal donde está el producto (obligatorio).
    moneda_id INT NOT NULL,          -- ID de la moneda en que se vende el producto (obligatorio).
    precio NUMERIC(10,2) NOT NULL,  -- Precio del producto, hasta 10 dígitos con 2 decimales, obligatorio.
    materiales TEXT NOT NULL,        -- Lista de materiales del producto (texto separado por comas), obligatorio.
    descripcion TEXT NOT NULL,       -- Descripción del producto, obligatorio.
    FOREIGN KEY (bodega_id) REFERENCES bodega(id),    -- Relación con la tabla bodega.
    FOREIGN KEY (sucursal_id) REFERENCES sucursal(id),-- Relación con la tabla sucursal.
    FOREIGN KEY (moneda_id) REFERENCES moneda(id)     -- Relación con la tabla moneda.
);