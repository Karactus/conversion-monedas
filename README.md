# Conversor de Monedas - API REST

## Sobre el proyecto

Este proyecto consiste en una API REST desarrollada con Laravel y PHP, cuyo objetivo es realizar conversiones de pesos chilenos (CLP) a dólares estadounidenses (USD).

Para realizar los cálculos se utiliza una tasa de cambio fija de $950 CLP por cada dólar, tal como se solicita en la actividad.

La API cuenta con dos endpoints: uno para consultar la tasa de cambio y otro para realizar las conversiones. También incorpora validaciones para evitar que se ingresen montos incorrectos.

## Herramientas utilizadas

Para desarrollar este proyecto se utilizaron las siguientes herramientas:

- **PHP:** lenguaje utilizado para programar la aplicación.
- **Laravel 13:** framework utilizado para desarrollar la API.
- **Composer:** administrador de dependencias de PHP.
- **Postman:** herramienta utilizada para realizar y comprobar las solicitudes a la API.

## Cómo ejecutar el proyecto

Para probar la aplicación en otro computador, primero es necesario tener PHP y Composer instalados.

Una vez cumplidos esos requisitos, se pueden seguir estos pasos:

**1. Descargar el proyecto**

```bash
git clone https://github.com/Karactus/conversion-monedas.git
```

**2. Entrar a la carpeta del proyecto**

```bash
cd conversion-monedas
```

**3. Instalar las dependencias**

```bash
composer install
```

**4. Crear el archivo de configuración**

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

**5. Generar la clave de Laravel**

```bash
php artisan key:generate
```

**6. Iniciar el servidor**

```bash
php artisan serve
```

Una vez iniciado, la aplicación estará disponible en:

`http://127.0.0.1:8000`

No es necesario configurar una base de datos para utilizar esta API.

## Endpoints disponibles

La aplicación cuenta con dos endpoints para realizar las operaciones solicitadas.

### 1. Consultar la tasa de cambio

**Método:** GET

**Ruta:** `/api/exchange-rate`

Permite conocer la tasa de cambio que utiliza la aplicación.

**Ejemplo de respuesta:**

```json
{
    "success": true,
    "exchange_rate": 950,
    "base_currency": "CLP",
    "target_currency": "USD"
}
```

**Código HTTP:** 200 OK.

### 2. Convertir pesos chilenos a dólares

**Método:** POST

**Ruta:** `/api/convert`

Este endpoint recibe un monto en pesos chilenos y calcula su equivalente en dólares utilizando la tasa de cambio establecida.

Para realizar la solicitud se debe enviar un JSON con el campo `amount`.

**Ejemplo de solicitud:**

```json
{
    "amount": 19000
}
```

**Respuesta esperada:**

```json
{
    "success": true,
    "amount_clp": 19000,
    "amount_usd": 20,
    "exchange_rate": 950
}
```

**Código HTTP:** 200 OK.

El resultado de la conversión se redondea a dos decimales.

## Validaciones

Para evitar errores durante las conversiones, se implementaron las siguientes validaciones en el backend:

- El campo `amount` no puede quedar vacío.
- El valor ingresado debe ser numérico.
- El monto debe ser mayor a cero.
- Solo se permiten números enteros, ya que se trabaja con pesos chilenos.
- El monto máximo permitido es de $100.000.000 CLP.

Si alguno de estos requisitos no se cumple, la API devuelve un mensaje indicando el problema junto con el código HTTP 422 (Unprocessable Entity).

**Ejemplo de respuesta de error:**

```json
{
    "success": false,
    "message": "El monto debe ser mayor a cero."
}
```

## Pruebas realizadas

Para comprobar que la API funciona correctamente, se utilizaron solicitudes GET y POST mediante Postman.

Se probaron tanto conversiones válidas como distintos casos en los que los datos ingresados no cumplen las validaciones.

| Monto ingresado | Resultado | Código HTTP |
|---|---|---|
| 19000 | 20 USD | 200 |
| 1000 | 1.05 USD | 200 |
| 950 | 1 USD | 200 |
| 0 | Error de validación | 422 |
| -5000 | Error de validación | 422 |
| "hola" | Error de validación | 422 |
| 1500.50 | Error de validación | 422 |
| 100000001 | Error de validación | 422 |
| Campo ausente | Error de validación | 422 |

Todas las pruebas anteriores fueron realizadas utilizando Postman.

## Organización del proyecto

Para mantener el código ordenado, se separaron las rutas de la lógica encargada de procesar las solicitudes.

Los archivos principales utilizados fueron:

```text
conversion-monedas/
│
├── app/
│   └── Http/
│       └── Controllers/
│           └── ExchangeController.php
│
├── routes/
│   ├── api.php
│   └── web.php
│
├── composer.json
├── artisan
└── README.md
```

El archivo `api.php` contiene las rutas disponibles, mientras que `ExchangeController.php` se encarga de realizar las conversiones, validar los montos y entregar las respuestas correspondientes.

## Autor

Proyecto desarrollado de manera individual para la Tarea 4: API REST de conversión de monedas con Laravel.