<!-- Descomentá la línea de abajo cuando subas tu banner a docs/banner-readme.webp -->
![Colegio Mayor Universitario de Córdoba](docs/banner-readme.webp)

# Colegio Mayor Universitario de Córdoba — Sitio Web

Sitio web oficial del Colegio Mayor Universitario de Córdoba (CMUC), institución educativa sin fines de lucro fundada en la década del 50 por el monseñor Eladio Bordagaray.

🌐 **Sitio en vivo:** [https://colegiomayorcba.com.ar](https://colegiomayorcba.com.ar)

## 🏛️ Acerca del Proyecto

Presenta la historia, vida comunitaria y documentos institucionales del CMUC, regido bajo tres pilares fundamentales:

- **Estudio**
- **Colaboración**
- **Integración**

## 🚀 Tecnologías Utilizadas

- **Backend:** PHP puro (sin frameworks ni compilación)
- **Frontend:** HTML5, CSS3, JavaScript (Bootstrap 4 en proceso de migración a CSS moderno)
- **Iconos:** Font Awesome
- **Email:** PHPMailer vía SMTP (Gmail)
- **Hosting:** Ferozo (DonWeb)

## 🧩 Cómo Funciona

El sitio está organizado de forma modular para que **actualizar contenido no requiera tocar código HTML ni PHP**:

1. **`index.php`** es el punto de entrada y carga `templates/home.php`.
2. **`templates/home.php`** actúa como ensamblador: lee los datos desde **`data/content.php`** y pega en orden cada bloque visual de `templates/layout/` y `templates/sections/`.
3. **El formulario de contacto** envía los datos por AJAX (`static/assets/mail/quick_contact.js`) hacia `static/assets/mail/send_message.php`, que despacha el correo usando PHPMailer (`vendor/`).

## 📁 Estructura del Proyecto

```text
cmuc-website/
├── index.php                     # Punto de entrada (carga templates/home.php)
├── composer.json / vendor/       # Dependencias de PHPMailer (no modificar)
├── data/
│   └── content.php               # ★ Textos, fotos, PDFs, links y redes del sitio
├── templates/
│   ├── home.php                  # Ensambla las secciones en orden
│   ├── layout/                   # Estructura fija: head.php, navbar.php, footer.php
│   └── sections/                 # Secciones: hero.php, galerias.php, colegio.php, contacto.php
├── static/
│   ├── fondo.webp                # Imagen de portada
│   ├── css/                      # Hojas de estilo
│   ├── js/                       # Scripts de interacción
│   ├── img/                      # Fotos (.webp) y logos (.png)
│   └── assets/                   # PDFs institucionales y backend de correo
│       └── mail/
│           ├── config.sample.php # Plantilla de credenciales SMTP
│           ├── quick_contact.js  # Lógica frontend del modal de contacto
│           └── send_message.php  # Envío de emails con PHPMailer
└── docs/                         # Recursos de documentación (ej. banner del README)
```

## 🛠️ Instalación y Ejecución Local

### Prerrequisitos
- PHP 8.x (compatible desde PHP 7.4+)
- Composer (solo si necesitás reinstalar `vendor/`)

### Levantar el sitio en tu computadora

```bash
git clone [https://github.com/tu-usuario/cmuc-website.git](https://github.com/tu-usuario/cmuc-website.git)
cd cmuc-website
php -S localhost:8000
```

Abrí [http://localhost:8000](http://localhost:8000) en tu navegador.

### Configurar el envío de emails (opcional en local)

1. Habilitá la verificación en 2 pasos en la cuenta de Google y generá una **Contraseña de aplicación** (*App Password*).
2. Copiá `static/assets/mail/config.sample.php` a `static/assets/mail/config.php` (este archivo está ignorado por Git).
3. Completá `EMAIL_USER` y `EMAIL_PASSWORD` con tus credenciales.

### Despliegue en Producción (Ferozo)
Ver instrucciones detalladas en `README_FEROZO.md`.

## 🎨 Guía Rápida de Mantenimiento

### Cambiar textos, PDFs, redes o WhatsApp
Editá directamente **`data/content.php`**. No hace falta tocar ningún archivo de `templates/`.

### Agregar una foto nueva (ej. nueva camada)
1. Convertí la imagen a **`.webp`** (ancho máximo `1600px`, calidad `80%`, peso ideal `< 250 KB`).
2. Guardala en `static/img/cmuc/camadas/` (o `casa/` / `eventos/`).
3. Agregá una línea en el array correspondiente dentro de `data/content.php`:
   ```php
   ['src' => '/static/img/cmuc/camadas/CAMADA2026.webp', 'alt' => 'Camada 2026'],
   ```

### Reordenar o editar secciones
- **Orden de las secciones:** mové las líneas `require` en `templates/home.php`.
- **Estructura HTML de una sección:** editá el archivo puntual en `templates/sections/` o `templates/layout/`.
- **Estilos visuales:** editá `static/css/styles.css`.

## 🤝 Contribuir

1. Creá una rama desde `redesign` o `main` (`git checkout -b tipo/descripcion`).
2. Probá los cambios en `http://localhost:8000` verificando que no haya errores ni `404`.
3. Hacé commit, push y abrí un Pull Request.

## 📄 Licencia

Este proyecto está bajo la Licencia MIT — ver el archivo [LICENSE](LICENSE) para más detalles.

## 👥 Contacto

**Colegio Mayor Universitario de Córdoba**
- **Email:** colegiomayorcba@gmail.com
- **Facebook:** [@colegiomayorcba](https://www.facebook.com/colegiomayorcba/)
- **Instagram:** [@cmuc.cordoba](https://www.instagram.com/cmuc.cordoba/)
- **Ubicación:** Laprida 30/37, Nueva Córdoba, Córdoba

## 🙏 Reconocimientos

- Padre Eladio Bordagaray — Fundador del CMUC
- Departamento de Redes y Cultura — Desarrollo y mantenimiento

---

*"No te conformes con ser bueno, ¡Sé santo!" — Padre Eladio Bordagaray*