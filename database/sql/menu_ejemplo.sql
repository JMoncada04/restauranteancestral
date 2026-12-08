-- Datos de ejemplo para probar el menú. Importa SOLO en una base de pruebas
-- o si las tablas categorias_menu y platillos están vacías.
SET NAMES utf8mb4;

INSERT INTO categorias_menu (nombre, orden) VALUES
    ('Entradas', 1), ('Platos fuertes', 2), ('Sopas', 3), ('Postres', 4), ('Bebidas', 5);

INSERT INTO platillos (id_categoria, nombre, descripcion, precio, tasa_isv) VALUES
    (1, 'Baleadas sencillas', 'Tortilla de harina con frijoles, queso y mantequilla.', 45.00, 15.00),
    (1, 'Tajadas con carne', 'Plátano frito con carne desmenuzada y repollo.', 95.00, 15.00),
    (2, 'Plato típico', 'Carne asada, frijoles, plátano frito, queso y tortilla.', 185.00, 15.00),
    (2, 'Pollo chuco', 'Pollo frito sobre tajadas con salsa y repollo.', 130.00, 15.00),
    (3, 'Sopa de caracol', 'Caracol en leche de coco con yuca y plátano.', 160.00, 15.00),
    (3, 'Sopa de mondongo', 'Tradicional con verduras y chile.', 150.00, 15.00),
    (4, 'Requesón con miel', 'Postre tradicional.', 55.00, 15.00),
    (5, 'Horchata', 'Vaso de 12 oz.', 35.00, 15.00),
    (5, 'Cerveza nacional', 'Botella de 355 ml.', 60.00, 18.00);
