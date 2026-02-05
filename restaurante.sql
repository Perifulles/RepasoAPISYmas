-- Datos de prueba adaptados a tu estructura de BD
-- Tablas: waiter, customer, dish, order
    use PRex;

-- Insertar camareros (waiter)
INSERT INTO waiter (name, surname, dni, phone, email, contract_date, turn, active) VALUES
                                                                                       ('Carlos', 'Martínez López', '12345678A', '666111222', 'carlos@restaurante.com', '2022-03-15', 'mañana', 1),
                                                                                       ('Laura', 'García Fernández', '23456789B', '666222333', 'laura@restaurante.com', '2021-06-20', 'tarde', 1),
                                                                                       ('Miguel', 'Rodríguez Sánchez', '34567890C', '666555666', 'miguel@restaurante.com', '2023-01-10', 'mañana', 1),
                                                                                       ('Ana', 'Pérez Gómez', '45678901D', '666777888', 'ana@restaurante.com', '2020-09-05', 'tarde', 1),
                                                                                       ('Javier', 'López Ruiz', '56789012E', '666999000', 'javier@restaurante.com', '2022-11-30', 'noche', 0);

-- Insertar clientes (customer)
INSERT INTO customer (name, surname, dni, phone, email, register_date, vip) VALUES
                                                                                ('Juan', 'Gómez Ruiz', '11111111A', '677111222', 'juan@email.com', '2023-01-15', 0),
                                                                                ('María', 'Sánchez Torres', '22222222B', '677222333', 'maria@email.com', '2023-02-20', 1),
                                                                                ('Pedro', 'Fernández Díaz', '33333333C', '677333444', 'pedro@email.com', '2023-03-10', 0),
                                                                                ('Lucía', 'Martín Álvarez', '44444444D', '677444555', 'lucia@email.com', '2023-04-05', 1),
                                                                                ('David', 'Jiménez Castro', '55555555E', '677555666', 'david@email.com', '2023-05-12', 0),
                                                                                ('Carmen', 'Moreno Vega', '66666666F', '677666777', 'carmen@email.com', '2023-06-18', 0),
                                                                                ('Alberto', 'Romero Ortiz', '77777777G', '677777888', 'alberto@email.com', '2023-07-22', 1),
                                                                                ('Isabel', 'Navarro Gil', '88888888H', '677888999', 'isabel@email.com', '2023-08-30', 0);

-- Insertar platos (dish)
INSERT INTO dish (name, description, price, category, allergens, prep_time, available_stock, waiter_id) VALUES
                                                                                                            ('Ensalada César', 'Lechuga romana, pollo, parmesano, picatostes y salsa césar', 8.50, 'Entrantes', 'gluten, lácteos, huevo', 10, 15, 1),
                                                                                                            ('Gazpacho andaluz', 'Sopa fría de tomate con verduras frescas', 6.00, 'Entrantes', NULL, 5, 20, 2),
                                                                                                            ('Croquetas de jamón', '8 unidades de croquetas caseras de jamón ibérico', 9.00, 'Entrantes', 'gluten, lácteos', 15, 12, 1),
                                                                                                            ('Paella valenciana', 'Arroz con pollo, conejo, judías y garrofó', 14.00, 'Principales', NULL, 35, 8, 3),
                                                                                                            ('Lubina a la sal', 'Lubina fresca cocinada en costra de sal', 18.50, 'Principales', 'pescado', 25, 6, 4),
                                                                                                            ('Entrecot de ternera', 'Entrecot de 300g con patatas y pimientos', 22.00, 'Principales', NULL, 20, 10, 1),
                                                                                                            ('Pizza Margherita', 'Pizza con tomate, mozzarella y albahaca', 11.00, 'Principales', 'gluten, lácteos', 15, 18, 2),
                                                                                                            ('Risotto de setas', 'Arroz cremoso con setas de temporada', 13.50, 'Principales', 'lácteos', 25, 2, 3),
                                                                                                            ('Tarta de queso', 'Tarta de queso casera con base de galleta', 5.50, 'Postres', 'gluten, lácteos, huevo', 5, 25, 4),
                                                                                                            ('Flan de huevo', 'Flan tradicional con caramelo', 4.00, 'Postres', 'huevo, lácteos', 5, 30, 1),
                                                                                                            ('Brownie de chocolate', 'Brownie con helado de vainilla', 6.00, 'Postres', 'gluten, lácteos, huevo, frutos secos', 8, 14, 2),
                                                                                                            ('Tiramisu', 'Postre italiano de café y mascarpone', 6.50, 'Postres', 'gluten, lácteos, huevo', 10, 5, 3);

-- Insertar pedidos (order)
-- NOTA: "order" es palabra reservada en SQL, puede que necesites usar `order` con backticks
INSERT INTO `order` (customer_id, dish_id, waiter_id, order_date, delivery_date, quantity, status, observations) VALUES
                                                                                                                     (1, 1, 1, '2025-11-15 12:30:00', '2025-11-15 13:00:00', 1, 'servido', NULL),
                                                                                                                     (1, 4, 1, '2025-11-15 12:30:00', '2025-11-15 13:30:00', 1, 'servido', 'Sin conejo'),
                                                                                                                     (2, 2, 2, '2025-11-15 13:00:00', '2025-11-15 13:30:00', 2, 'servido', NULL),
                                                                                                                     (2, 6, 2, '2025-11-15 13:00:00', '2025-11-15 14:00:00', 2, 'servido', 'Poco hecho'),
                                                                                                                     (3, 3, 3, '2025-11-17 12:00:00', '2025-11-17 12:30:00', 1, 'confirmado', NULL),
                                                                                                                     (3, 7, 3, '2025-11-17 12:00:00', '2025-11-17 13:00:00', 3, 'preparando', NULL),
                                                                                                                     (4, 2, 1, '2025-11-17 13:00:00', '2025-11-17 13:30:00', 1, 'confirmado', NULL),
                                                                                                                     (4, 5, 1, '2025-11-17 13:00:00', '2025-11-17 14:00:00', 1, 'confirmado', NULL),
                                                                                                                     (5, 7, 4, '2025-11-17 14:30:00', '2025-11-17 15:00:00', 2, 'cancelado', 'Cliente canceló'),
                                                                                                                     (6, 9, 2, '2025-11-21 13:00:00', NULL, 3, 'confirmado', NULL),
                                                                                                                     (7, 10, 3, '2025-11-21 14:00:00', NULL, 2, 'confirmado', NULL),
                                                                                                                     (8, 11, 4, '2025-11-21 15:00:00', NULL, 1, 'confirmado', NULL);
