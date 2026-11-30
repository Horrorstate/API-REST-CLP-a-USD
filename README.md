# API de Conversión de Moneda (CLP a USD)

API REST desarrollada con Laravel que convierte montos en pesos chilenos (CLP) a dólares estadounidenses (USD), aplicando lógica de negocio, validación de datos y manejo de errores. Todas las respuestas se entregan en formato JSON.

>Nota:la tasa de cambio es fija (950 CLP por cada 1 USD) y se utiliza exclusivamente para fines de esta tarea.

## Requisitos

- PHP 8.2 o superior
- Composer
- Git (opcional, para clonar el repositorio)

## Instalación

1. Clonar el repositorio con git (o descargar y descomprimir) y entrar a la carpeta:

   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd <CARPETA_DEL_PROYECTO>
   ```

2. Instala las dependencias:

   ```bash
   composer install
   ```

3. Crea el archivo de entorno:

   ```bash
   cp .env.example .env
   ```

   En Windows (PowerShell o CMD):

   ```bash
   copy .env.example .env
   ```

4. Genera la clave de la aplicación:

   ```bash
   php artisan key:generate
   ```

5. Ejecuta las migraciones (el proyecto usa SQLite por defecto, no requiere configurar una base de datos externa):

   ```bash
   php artisan migrate
   ```

   Si Laravel pregunta por crear el archivo `database/database.sqlite`, responde **yes**.

## Ejecución

Levanta el servidor de desarrollo:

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

Todos los endpoints tienen el prefijo `/api` y responden en JSON. Se recomienda enviar el header `Accept: application/json`.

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

**Headers:**

| Header | Valor |
|---|---|
| Accept | application/json |
| Content-Type | application/json |

**Body (JSON):**

| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| monto | entero | Sí | Debe ser un número entero mayor que 0 |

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

Cuando el campo `monto` falta, no es un entero o no es mayor que cero.

```json
{
  "message": "El monto es obligatorio.",
  "errors": {
    "monto": [
      "El monto es obligatorio."
    ]
  }
}
```

Mensajes posibles para el campo `monto`:

| Caso | Mensaje |
|---|---|
| Campo ausente | El monto es obligatorio. |
| Valor no entero (por ejemplo `"hola"` o `1500.5`) | El monto debe ser un número entero. |
| Valor menor o igual a cero | El monto debe ser mayor que cero. |

### Otros errores

**Ruta inexistente (404 Not Found):**

```json
{
  "message": "La ruta solicitada no existe."
}
```

### Resumen de códigos HTTP

| Código | Significado | Cuándo ocurre |
|---|---|---|
| 200 | OK | Consulta o conversión exitosa |
| 404 | Not Found | La ruta solicitada no existe |
| 422 | Unprocessable Entity | Los datos enviados no superan la validación |

## Probar la API

Puedes probar los endpoints con Postman, Thunder Client (extensión de VSCode) o curl.

Ejemplo con curl:

```bash
curl http://127.0.0.1:8000/api/exchange-rate

curl -X POST http://127.0.0.1:8000/api/convert \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"monto": 19000}'
```

## Estructura relevante del proyecto

```
app/Http/Controllers/Api/ConversionController.php   # Lógica de la conversión y validaciones
routes/api.php                                       # Definición de las rutas de la API
bootstrap/app.php                                    # Manejo de errores en formato JSON
```

## Tecnologías

- PHP 8.2+
- Laravel
- SQLite