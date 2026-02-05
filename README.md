# Examen Primera Evaluación - DWES - PARTE PRÁCTICA

**Puntuación: 10 puntos (70% de la nota total del examen)**

## Sistema de Gestión de Restaurante

### Contexto

Se te proporciona una base de datos MySQL llamada `restaurante.sql` que contiene información sobre un sistema de gestión de restaurante con las siguientes tablas:

- **camareros**: Personal del restaurante
- **platos**: Catálogo de platos disponibles en la carta
- **clientes**: Clientes registrados del restaurante
- **pedidos**: Registro de pedidos realizados por los clientes

### Cómo configurar el proyecto

Para las instrucciones detalladas de configuración (Docker, puertos, etc.), consulta el archivo `README_CONFIGURACION.md`.

---

## Tareas a realizar

### 1. Configuración inicial (0.5 puntos)

- [ ] Instalar composer.json con autoload PSR-4
- [ ] Verificar que todas las rutas funcionan, sinó crear las que falten.

### 2. Mapeo de entidades con Doctrine

#### 2.1. Entidad `Dish` (1 punto)

- [ ] Crear `src/Entity/Dish.php` con mapeo completo de la tabla `platos`
- [ ] Completar la relación bidireccional con Waiter
- [ ] Completar la relación bidireccional con Order

#### 2.2. Entidad `Order` (1 punto)

- [ ] Crear `src/Entity/Order.php` con mapeo completo de la tabla `pedidos`
- [ ] Completar la relación bidireccional con Dish
- [ ] Completar la relación bidireccional con Customer

### 3. Listar y ver detalle de un plato (1 punto)

- [ ] Crea una lista de platos donde poner nombre del plato y un link para el read (GET `/dishes`)
- [ ] Implementar vista de detalle de plato (GET `/dish/read/{id}`)
- [ ] Mostrar: nombre del plato, nombre del camarero y el número de pedidos confirmados

### 4. Editar stock disponible de un plato (1 punto)

- [ ] Implementar edición solo del stock (GET y POST `/dish/update/{id}`)
- [ ] Formulario pre-rellenado
- [ ] Validar stock > 0

### 5. Listar y cancelar un pedido (1 punto)

- [ ] Crear una lista de pedidos con fecha pedido y un link para cancelar (GET `/orders`)
- [ ] Implementar cancelación con confirmación (GET/POST `/order/cancel/{id}`)
- [ ] Mostrar pantalla de confirmación con datos del pedido
- [ ] Al confirmar: cambiar estado a 'cancelado'

### 6. Listar pedidos de hoy (1 punto)

- [ ] Implementar listado de pedidos del día (GET `/orders/today`)
- [ ] Filtrar: `fecha_entrega` = hoy y `estado` = 'confirmado' Tip: ```[
  'deliveryDate' => new DateTime(),
  'status' => 'confirmado'
  ]```
- [ ] Mostrar: cliente, plato, hora, cantidad, botón cancelar

### 7. Crear nuevo pedido con validación de stock (2 puntos)

- [ ] Formulario con: cliente, plato, fecha entrega, hora, cantidad, observaciones
- [ ] **VALIDACIÓN DE STOCK**: Verificar stock disponible antes de crear
- [ ] Si no hay stock: mostrar error y no crear
- [ ] Si hay stock: crear con estado 'confirmado'

### 8. Listar platos con disponibilidad de stock (1 punto)

- [ ] Modificar la tabla de platos para añadir: nombre, categoría, precio, tiempo preparación, stock, camarero, disponibilidad
- [ ] Calcular stock disponible (stock_disponible - pedidos confirmados)
- [ ] Determinar color según disponibilidad:
    - Verde: > 50% stock disponible
    - Amarillo: 20-50% stock disponible
    - Rojo: < 20% stock disponible

### 9. Gestión de errores (0.5 punto)

- [ ] Try-catch en operaciones de base de datos
- [ ] Validación de datos de formularios

---

## Avisos importantes

### ⚠️ Prohibición del uso de Inteligencia Artificial

**El uso de cualquier herramienta de IA (ChatGPT, GitHub Copilot, Claude, etc.) está TOTALMENTE PROHIBIDO.**

- Si se detecta código generado por IA, el examen se calificará automáticamente como **SUSPENSO (0 puntos)**.
- Se realizarán comprobaciones mediante entrevistas orales sobre el código entregado.
- Debes ser capaz de explicar cada línea de código que has escrito.

### ⚠️ Penalización por código no solicitado

- Si incluyes funcionalidades que **NO se han pedido** en el enunciado, se restará **-0.5 puntos**.
- Si copias y pegas código con partes innecesarias que no se usan, se restará **-0.5 puntos**.

---

## Entrega

### Formato de entrega

1. **Repositorio Git**
    - Cuando ya lo tengas hecho hacer solo 1 commit con la subida de todos los cambios

2. **Archivo ZIP**:
    - Descargar el zip del respositorio de GithubClassroom y subirlo a florida oberta.

---

## Recursos permitidos

Durante el examen puedes consultar:

- Apuntes y ejercicios del curso

**NO está permitido**:

- Uso de Internet para buscar soluciones completas
- Consultar con compañeros
- Uso de herramientas de IA

---

**¡Buena suerte!**
