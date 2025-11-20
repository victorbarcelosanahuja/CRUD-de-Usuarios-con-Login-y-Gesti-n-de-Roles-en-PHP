# Proyecto CRUD con Login y Gestión de Roles

Este proyecto es una práctica del módulo de **Programación en Entorno Servidor (DAW)** que consiste en una aplicación CRUD de usuarios con sistema de login y control de roles. Está desarrollado en **PHP** utilizando **sesiones** para la autenticación y un archivo **JSON** como almacenamiento de datos.

# Funcionalidad
El usuario **administrador** puede crear, editar y eliminar usuarios.  
El usuario **normal** solo puede visualizar la tabla de usuarios.

# Tecnologías utilizadas
La comunicación entre frontend y backend se realiza mediante **Fetch API** en JavaScript, enviando y recibiendo datos en formato JSON. El backend implementa validación de datos, control de acceso y manejo de errores.

# Objetivo educativo
Este repositorio sirve como ejercicio práctico para comprender autenticación con sesiones, gestión de roles, CRUD básico, manipulación de archivos JSON y comunicación cliente-servidor en PHP.


## ENCENDER Y APAGAR

- para encender y levantar el docker usamos: docker compose up -d 
- vamos a http://localhost:8080
- para cerrar: docker compose down