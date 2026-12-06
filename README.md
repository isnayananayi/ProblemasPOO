# Práctica de Programación Orientada a Objetos en PHP

*Estudiante:* Isnayana Hernandez 
*Cédula:* 8-1044-359
*Fecha:* viernes 2 de octubre del 2026

# Descripción del laboratorio
Esta práctica consiste en resolver cinco problemas utilizando únicamente PHP, con el propósito de aplicar los conceptos de la Programación Orientada a Objetos (POO): clases, objetos, atributos, métodos y miembros estáticos. 

## Estructura del proyecto

```
├── problema1.php
├── problema2_1.php
├── problema2_2.php
├── problema3.php
├── problema4.php
├── problema5.php
├── capturas/
└── README.md
```

# Detalles del laboratorio

## Problema 1:

<img width="323" height="111" alt="Captura de pantalla 2026-10-10 235347" src="https://github.com/user-attachments/assets/f5342b6f-e8ee-4e9c-b972-4b1a10c2e107" />



## Problema 2.1: Uso de `self::`
**Descripción:** Se invoca un método estático con `self::miFuncion();`. `self::` hace referencia a la clase donde fue **escrito** el código, por lo que siempre ejecuta el método de esa clase, aunque se llame desde una clase hija.

**Resultado:**

<img width="339" height="74" alt="Captura de pantalla 2026-10-10 235433" src="https://github.com/user-attachments/assets/9faec6a9-405e-4460-8c87-d22c30ebaa3a" />

## Problema 2.2: Uso de `static::`
**Descripción:** Se cambia la llamada por `static::miFuncion();`. `static::` usa *late static binding*: resuelve la clase que fue **llamada en tiempo de ejecución**, por lo que ejecuta el método de la clase hija si existe. Por lo cual el resultado que nos da es B

**Resultado:**

<img width="350" height="70" alt="Captura de pantalla 2026-10-10 235544" src="https://github.com/user-attachments/assets/19b8f7b2-c36e-4f2f-95a7-be8ccbd5b81d" />


## Problema 3: 

<img width="761" height="136" alt="image" src="https://github.com/user-attachments/assets/0b6ac640-015b-4c10-a9aa-5aaf923b7618" />

## Problema 4:

<img width="343" height="104" alt="image" src="https://github.com/user-attachments/assets/72874e3a-ab62-49c9-a8ea-e8e4e9fb40bc" />


## Problema 5: 

<img width="308" height="362" alt="image" src="https://github.com/user-attachments/assets/2891896f-f202-4948-90e5-3cb8f4ca3391" />

# Análisis de los resultados
Los resultados muestran la aplicación de los conceptos de POO en PHP.

# Controles utilizados

- Clases y objetos (`class`, `new`)
- Atributos y métodos (`public`, `private`, `protected`)
- Métodos estáticos y operador `::` (`self::`, `static::`)
- [Herencia (`extends`), constructores (`__construct`), etc., según los uses]
- Estructuras de control: [`if`, `for`, `foreach`, etc.]
