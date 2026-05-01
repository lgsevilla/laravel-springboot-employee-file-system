[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/RZUVJhIa)
# 📘 DWES06 - Tarea de Evaluación

## 📝 Descripción general

En esta tarea desarrollarás una arquitectura basada en **microservicios**, conectando tu aplicación principal en **Laravel** con un servicio **Spring Boot**. 

Este enfoque te permitirá dividir responsabilidades entre servicios independientes, cada uno potencialmente desarrollado con diferentes tecnologías. 

La arquitectura que vas a desarrollar es una versión simplificada de este esquema: 

![Arquitectura](./images/arquitectura.png)

> La imagen representa la web de un **e-Commerce** con una arquitectura basada en microservicios. 
> 
> En este esquema, las distintas funcionalidades de la aplicación se dividen en **servicios independientes** (cada uno con su API) y se consumen desde un [API Gateway](https://www.ibm.com/mx-es/think/topics/api-gateway).
> 
> En el ejemplo, un navegador web accede al sistema a través del API Gateway, que actúa como punto de entrada único. Su función es recibir las solicitudes del cliente y redirigirlas al microservicio correspondiente. Cada microservicio se encarga de una funcionalidad concreta de la aplicación y dispone de su propia base de datos.
> 
> Algunos de los servicios que aparecen en la imagen son:
> 
> - Servicio de **Cuentas**: gestiona la información y las operaciones relacionadas con los usuarios.
> 
> - Servicio de **Inventario**: controla el stock o disponibilidad de productos.
> 
> - Servicio de **Carrito**: administra los productos que el usuario añade a la compra.

En tu caso, partirás del proyecto realizado en la UD anterior complementándolo con un microservicio en Spring Boot.

Laravel actuará como aplicación principal y, además, asumirá el papel de API Gateway.

De esta manera: 

- Laravel: 
  
  - Centralizará todas las solicitudes como punto de entrada único. 
  
  - Resolverá las operaciones que formen parte de la lógica ya desarrollada en Laravel (el CRUD que ya tienes programado). 
  
  - Delegará en el microservicio las peticiones relativas a la nueva funcionalidad.

- Spring Boot
  
  - Procesará la solicitud que reciba de Laravel.

- El formato de intercambio de datos será JSON

## 🎯 Objetivos de aprendizaje

- Comprender los fundamentos de una arquitectura de microservicios y su integración con una aplicación web.
- Identificar una funcionalidad adecuada para desacoplarla de la aplicación principal e implementarla como microservicio.
- Diseñar un microservicio REST en Java con arquitectura MVC, definiendo su estructura, endpoints y responsabilidad dentro del sistema.
- Desarrollar el microservicio REST para que responda correctamente a las peticiones realizadas desde la aplicación Laravel.
- Integrar el microservicio con la aplicación Laravel mediante comunicación HTTP entre ambos sistemas.
- Evaluar el funcionamiento de la integración verificando que las peticiones, respuestas y flujo de datos se realizan correctamente.

## 🛠️ Ejercicios

### Ejercicio 1: Desarrollo del microservicio

**Objetivo**: Implementar un microservicio utilizando Spring Boot, que implemente al menos un endpoint y devuelva el resultado de la consulta. Este servicio debe ser de tipo [dummy](https://binariocero.com/que-es-un-servidor-dummy-y-para-que-sirve). Es decir, no tiene que tener lógica ni persistencia real de datos, se limitará a devolver respuestas predefinidas.

**Requisitos**:

- Definir la temática del servicio (libre). 

- Crear un proyecto en Java con Spring Boot. 

- Crear al menos un controlador y un modelo de datos. 

- Definir al menos un endpoint. 

- Definir la estructura de respuesta con un mensaje predefinido con la estructura trabajada en UDs anteriores. 

### Ejercicio 2: Conexión desde Laravel al microservicio

**Objetivo**: Conectar la aplicación Laravel con el microservicio Java y devolver el resultado de la consulta. 

**Requisitos:**

- Utilizar el cliente HTTP de Laravel para realizar las consultas al microservicio.

- Redirigir la respuesta del microservicio al cliente web. 

- Gestionar errores de conexión o respuestas incorrectas del microservicio. 

### Ejercicio 3: Funcionalidad Extra

**Objetivo**: Desarrollar la lógica y la persistencia de datos para la funcionalidad definida.

**Requisitos:**

- Añadir persistencia de datos para almacenar lo que solicite el cliente. 

- Implementar validaciones en los controladores. 

- Implementar gestión de errores en los controladores 
