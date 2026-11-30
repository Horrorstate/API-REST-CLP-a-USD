# API de Conversión de Moneda (CLP a USD)

API REST desarrollada con Laravel que convierte montos en pesos chilenos (CLP) a dólares estadounidenses (USD) teniendo en cuenta el manejo de errores. Todas las respuestas se entregan en formato JSON.

> Nota:la tasa de cambio es fija (950 CLP por cada 1 USD) y se utiliza exclusivamente para fines de esta tarea.

## Requisitos

- PHP 8.2 o superior
- Composer
- Git (opcional, para clonar el repositorio)

## Instalación

1. Clonar el repositorio con git (o descargar y descomprimir) y entrar a la carpeta:

    ```bash
    git clone https://github.com/Horrorstate/API-REST-CLP-a-USD
    cd API-REST-CLP-a-USD
    ```

2. Instalar las dependencias:

    ```bash
    composer install
    ```

3. Crear el archivo de entorno:

    ```bash
    cp .env.example .env
    ```

4. Generar la clave de la aplicación:

    ```bash
    php artisan key:generate
    ```

5. Ejecutar las migraciones (el proyecto usa SQLite por defecto, no se requiere configurar una base de datos externa):

    ````bash
    php artisan migrate
    ```.

## Ejecución

Levantar el servidor:

```bash
php artisan serve
```

La API quedará disponible en:

```
http://127.0.0.1:8000
```

Para verificar que las rutas están registradas:

```bash
php artisan route:list --path=api
```

## Documentación de endpoints

Todos los endpoints tienen el prefijo `/api` y responden en JSON.

### 1. Consultar la tasa de cambio

**`GET /api/exchange-rate`**

Devuelve la tasa de cambio utilizada por la API.

**Respuesta exitosa (200 OK):**

```json
{
    "moneda_origen": "CLP",
    "moneda_destino": "USD",
    "tasa": 950,
    "descripcion": "1 USD equivale a 950 CLP"
}
```

### 2. Convertir CLP a USD

**`POST /api/convert`**

Recibe un monto en pesos chilenos y devuelve su equivalente en dólares, redondeado a dos decimales.
Para ello, se deben cumplir las condiciones:

- El monto debe existir
- Debe ser mayor a 0 y menor a 100.000.001
- Debe ser un número entero

Ejemplo:

```json
{
    "monto": 19000
}
```

**Respuesta exitosa (200 OK):**

```json
{
    "monto_clp": 19000,
    "monto_usd": 20,
    "tasa": 950
}
```

Ejemplo con redondeo (`monto` = 1000):

```json
{
    "monto_clp": 1000,
    "monto_usd": 1.05,
    "tasa": 950
}
```

**Errores de validación (422 Unprocessable Entity):**

Cuando el campo `monto` falta, no es un entero, no es mayor que cero o supera el máximo permitido.
Ejemplo:
```json
{
    "message": "Se necesita un monto obligatorio.",
    "errors": {
        "monto": ["Se necesita un monto obligatorio."]
    }
}
```

Mensajes posibles para el campo 'monto':

- "Se necesita un monto obligatorio"
- "El monto debe ser un número"
- "El monto debe ser mayor que cero"
- "El monto debe ser menor que 100.000.001"
- "El monto debe ser un número entero"

## Probar la API

Puedes probar los endpoints con Postman, Thunder Client (extensión de VSCode) o curl.

Para este caso, se utilizó la extensión de VSCode: Thunder Client.

## Estructura relevante del proyecto

```
app/Http/Controllers/Api/ConversionController.php   # Lógica de la conversión y validaciones
routes/api.php                                       # Definición de las rutas de la API
```

## Tecnologías

- PHP 8.2+
- Laravel
- SQLite

Actividad realizada por HorrorState [Nicolás]
