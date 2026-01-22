-- =========================
-- DATOS INICIALES
-- =========================

INSERT INTO bodega (nombre) VALUES
('Bodega Central'),
('Bodega Norte'),
('Bodega Sur');

INSERT INTO sucursal (bodega_id, nombre) VALUES
(1, 'Sucursal Centro 1'),
(1, 'Sucursal Centro 2'),
(2, 'Sucursal Norte 1'),
(2, 'Sucursal Norte 2'),
(3, 'Sucursal Sur 1');

INSERT INTO moneda (nombre) VALUES
('CLP'),
('USD'),
('EUR');