# Sistema de subida de videos

Aplicación web enfocada en autenticación de usuarios y carga de archivos de video, con validación de tipo/tamaño y persistencia de metadatos en MySQL.

> Proyecto académico compacto. Ideal para demostrar un flujo backend concreto: login → validación → upload → registro en BD.

## Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Base de datos: MySQL (`video_upload_system`)
- Entorno: XAMPP

## Funcionalidades

- Login contra base de datos
- Subida de videos con validación MIME/tamaño
- Guardado de archivo en servidor y metadatos en MySQL
- Mensajes de error/éxito en UI
- Prepared statements (protección básica contra SQL injection)

## Estructura

```text
PRACTICA8/
├── index.html           # UI login + upload
├── login.php            # Autenticación
├── upload.php           # Manejo de subida
├── config.php           # Credenciales y límites
├── database_setup.sql   # Esquema y usuarios demo
└── uploads/             # Archivos subidos (no versionado)
```

## Instalación local

1. Copia el proyecto a `C:\xampp\htdocs\PRACTICA8`
2. Enciende Apache + MySQL
3. Importa `database_setup.sql` en phpMyAdmin
4. Revisa `config.php` (por defecto `root` sin contraseña)
5. Abre `http://localhost/PRACTICA8/index.html`

## Usuarios demo

| Usuario | Contraseña |
|---|---|
| admin | admin123 |
| usuario1 | password123 |
| test | test123 |

## Autor

**Alexis Aguilar Muñiz**  
GitHub: [maluzgarzab-glitch](https://github.com/maluzgarzab-glitch)

## Licencia

Proyecto académico / portafolio.
