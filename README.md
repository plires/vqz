# vqz / sitio

Sitio institucional de VAZQUEZ Obras & Servicios. PHP plano (sin framework ni
router: cada página de nivel raíz, ej. `contacto.php` o `aranguren-1061.php`,
se sirve directamente) + un bundle único de JS/CSS armado con Webpack.

## Estructura del repo

```
vqz/                    <- este repo (raíz servida como /vqz/*)
  clases/                DB (PDO), mail (PHPMailer), antispam
  includes/               partials compartidos (header, footer, GTM, config)
  includes/parts/          partials más chicos (ej. formulario de contacto)
  js/, css/, src/           frontend (entry point: src/index.js -> dist/bundle.js)
  php/                     validate-form.php (validación backend del form)
  docker/                  Dockerfile de PHP, config de nginx
  sql/                     schema.sql (estructura, versionado), migraciones y vqz.sql (dump real, gitignored)
../                    <- carpeta padre (NO es un repo git)
  .env                     variables de entorno reales (gitignored, fuera del repo)
  production.env           config de referencia de producción (fuera del repo)
```

**Por qué `.env` vive un nivel arriba de `vqz/`**: `includes/config.inc.php`
carga dotenv con `Dotenv::createImmutable(__DIR__ . '/../../')`, que resuelve
al padre de `vqz/`. En producción el repo es la raíz del sitio
(`https://vazquez.net/puan-888.php`), así que el `.env` queda fuera de lo que
se sirve por web. En local, nginx sirve la carpeta padre para poder montar el
`.env`, por eso la app queda bajo `/vqz/*`.

## Levantar el entorno local (Docker)

Requisito: Docker Desktop corriendo.

```bash
cd vqz
docker compose up -d --build   # primera vez (o tras cambiar el Dockerfile)
docker compose up -d           # las siguientes
```

Servicios:

| Servicio  | Qué es                          | Acceso                          |
|-----------|----------------------------------|----------------------------------|
| `nginx`   | web server (HTTP y HTTPS)        | http://localhost:8080/vqz/ · https://localhost:8443/vqz/ |
| `php`     | PHP 8.1-FPM (igual que prod)     | (no expuesto directamente)       |
| `db`      | MySQL 8.0                        | `localhost:3307` (host) / `db:3306` (entre contenedores) |
| `mailpit` | atrapa el correo saliente local  | UI: http://localhost:8025 · SMTP: `localhost:1025` |

### HTTPS local

`docker/nginx/certs/` (gitignored) tiene el certificado autofirmado para
`localhost`. Si no existe (clon nuevo, u otra máquina), generarlo antes de
levantar `nginx`:

```bash
mkdir -p docker/nginx/certs && cd docker/nginx/certs
openssl req -x509 -nodes -newkey rsa:2048 -days 825 \
  -keyout localhost.key -out localhost.crt \
  -subj "/CN=localhost" \
  -addext "subjectAltName=DNS:localhost,IP:127.0.0.1"
cd -
docker compose up -d nginx
```

El navegador va a marcar el certificado como no confiable (es autofirmado) —
hay que aceptar la advertencia una vez. Sirve, entre otras cosas, para
probar embeds de YouTube sin el ruido de consola ("Failed to execute
'postMessage' on 'DOMWindow'...") que aparece cuando la página padre es
HTTP y el iframe HTTPS — un mismatch de protocolo bien documentado en
varias librerías de embeds de YouTube, cosmético, que no ocurre en
producción (donde todo corre sobre HTTPS).

### `.env`

No se versiona ni se puede escribir automáticamente (está protegido). Copiar
la plantilla y ajustar a mano:

```bash
cp vqz/docker/env.docker.example ../.env
```

Valores clave para que la app hable con los contenedores:

```
DSN="mysql:host=db;dbname=vqz_2022;charset=utf8;port=3306"
DB_USER="vqz"
DB_PASS="vqz_local"
ENVIRONMENT="local"
```

`BASE` (la URL que usan las redirecciones del formulario y los mails) se
calcula sola a partir de dónde está el repo dentro del document root: `/vqz/`
en local y `/` en producción (el sitio está en la raíz de `vazquez.net`). Si
algún servidor la calcula mal, se puede forzar con `APP_BASE_PATH="/"` en el
`.env`.

### Base de datos

El dump `sql/vqz.sql` se importa **automáticamente** la primera vez que se
crea el volumen de `db` (vía `docker-entrypoint-initdb.d`).

**El dump real no se versiona:** tiene las consultas reales del formulario
(nombres, emails, teléfonos) y el repo es público. Se pasa por fuera de git.
Si no lo tenés, copiá la estructura vacía para que la base arranque igual:

```bash
cp sql/schema.sql sql/vqz.sql
```

`sql/schema.sql` es solo la estructura de las tablas (sin datos) y ya incluye
las columnas de consentimiento, así que sobre una base creada con ese archivo
no hace falta correr la migración `2026-12-03-add-consent-columns-to-contacts.sql`.

Si ya existía el volumen y hace falta reimportar:

```bash
docker compose down -v db   # borra el volumen de datos de MySQL
docker compose up -d db     # vuelve a importar el dump
```

Consultas manuales:

```bash
docker compose exec -T db mysql -uvqz -pvqz_local vqz_2022 -e "SHOW TABLES;"
```

### Dependencias de la app (composer / npm)

```bash
docker compose exec php composer install
npm install && npm run build   # build de assets, corre en el host (no en Docker)
```

`webpack.config.js` **no procesa CSS** (la regla de `css-loader` está
comentada) — todo el CSS del sitio se linkea con `<link>` directo en cada
página, no se importa desde JS.

### Correo saliente (Mailpit)

`ENVIRONMENT=local` hace que `PHPMailer` use `isSendmail()` en vez de SMTP
(ver `clases/app.php`). El contenedor `php` tiene `msmtp` instalado y
`sendmail_path` apuntando a él (`docker/php/Dockerfile`, `docker/php/msmtprc`),
así que ese `sendmail` local en realidad reenvía todo a Mailpit. Cualquier
mail que mande la app en local aparece en http://localhost:8025 — no sale a
internet.

### Antispam / reCAPTCHA

El form de contacto tiene reCAPTCHA v3 real (claves de prod) y un rate
limit propio (`clases/AntiSpam.php`, tabla `spam_attempts`, 5 intentos/hora
por IP por default). Testing automatizado (curl, headless) puede chocar con
ambos controles — para probar el flujo de consentimiento del form sin
pelear con reCAPTCHA, es más simple invocar
`RepoContactsSQL::saveContactFormContactInBDD()` directo con un script PHP
dentro del contenedor.

## Cumplimiento GDPR / cookies

Implementado: banner de cookies, páginas legales (con contenido de
**ejemplo**, pendiente el contenido real del cliente), checkbox de
consentimiento en el form de contacto + registro en DB, y bloqueo de
GTM/Analytics y de embeds de terceros hasta que el usuario da consentimiento.

### Categorías de consentimiento

Definidas en `js/cookieConsent.js` (librería
[`vanilla-cookieconsent`](https://github.com/orestbida/cookieconsent) v3,
modo `opt-in`). No cambiar estos tres nombres sin actualizar todos los
archivos que los usan:

- **`necessary`** — siempre activa, no se puede desactivar.
- **`analytics`** — Google Tag Manager / GA4.
- **`embeds`** — iframes de YouTube y Google Maps.

API que usa el resto del código:

```js
import * as CookieConsent from 'vanilla-cookieconsent'

CookieConsent.acceptedCategory('analytics')  // boolean
CookieConsent.acceptCategory('embeds')       // acepta esa categoría puntual
CookieConsent.showPreferences()              // reabre el panel

window.addEventListener('cc:consent', () => { /* reaccionar a un cambio */ })
```

El evento `cc:consent` lo dispara `js/cookieConsent.js` (no la librería) en
`onConsent`/`onChange`, para desacoplar los módulos que reaccionan a
cambios de consentimiento (`js/consentEmbeds.js`) de la configuración misma
del banner.

### GTM / Google Analytics (Consent Mode v2)

GTM **no se carga** (no hay request a `googletagmanager.com`) hasta que la
categoría `analytics` está aceptada. Mecanismo (`includes/tag_manager_head.php`):

1. Antes que nada se define `window.gtag` y se encola
   `gtag('consent','default',{...todo denied...})` — esto no hace red ni
   setea cookies, solo dejaba el estado por si GTM llegara a cargar.
2. El snippet de GTM queda envuelto en `window.loadGtmIfConsented()`, sin
   ejecutarse solo.
3. `js/cookieConsent.js` (`syncAnalyticsConsentMode`) llama a
   `loadGtmIfConsented()` cuando `analytics` está aceptada (al aceptar, o al
   cargar una página si ya estaba aceptada de antes), y a
   `gtag('consent','update',...)` para mantener sincronizado el estado.

El `<noscript>` fallback de GTM (`includes/tag_manager_body.php`) se
**eliminó a propósito**: no hay forma de condicionarlo al consentimiento
(si el visitante tiene JS deshabilitado, tampoco puede correr el banner
para dar o negar consentimiento), así que la única opción compatible con
"no cargar sin consentimiento" es no cargarlo para esos visitantes.

**Estado del contenedor GTM-KHNBVLP** (revisado 2026-07-20): una sola
etiqueta, GA4, nativa de Google — respeta Consent Mode v2 automáticamente,
sin necesidad de configurar activadores de consentimiento a mano. No hay
pendientes de este lado.

### YouTube / Google Maps

13 iframes (2 YouTube, 11 Maps) reemplazados por placeholders
(`.consent-embed-placeholder`, ver `js/consentEmbeds.js`) que muestran un
botón "Aceptar y ver contenido" y solo insertan el iframe real cuando la
categoría `embeds` está aceptada. YouTube usa `youtube-nocookie.com`.

### Formulario de contacto

Checkbox obligatorio (sin premarcar) + validación frontend (Bootstrap
`needs-validation`) y backend (`php/validate-form.php`). Al guardar el
contacto se registran `consent_accepted_at` (timestamp) y `consent_ip`
(prioriza `X-Forwarded-For`, cae a `REMOTE_ADDR`) en la tabla `contacts`
(`clases/repoContactsSQL.php`).

Esas dos columnas no están en el dump local. Si faltan, ningún envío del
formulario se guarda ni se manda. La migración está en
`sql/2026-12-03-add-consent-columns-to-contacts.sql` (incluye la consulta para
verificar antes si ya existen y el rollback).

El formulario tiene un desplegable **obligatorio** de propiedad, con las
propiedades disponibles agrupadas por país y la opción "Consulta general". La
lista vive en un solo lugar, `includes/form-properties.php`
(`FORM_PROPERTY_GROUPS`), y la usan el desplegable, la validación del servidor
(solo acepta valores de la lista) y los mails. En la página de una propiedad
el desplegable viene preseleccionado con esa propiedad. **Al sumar o quitar una
propiedad del menú (`includes/header.php`), actualizar también esa lista**: la
clave es el nombre del archivo sin `.php`.

La propiedad elegida va en el asunto y el cuerpo del mail al cliente, en el
mail de agradecimiento al usuario y en la columna `origin` de `contacts`. El
mail al cliente además muestra la página desde donde se envió y su URL. Si se
agrega una página nueva con formulario que no es una propiedad, sumarla al mapa
`$formOriginPages` de `includes/parts/formulario.php`.

Después de enviar, `php/validate-form.php` redirige al inicio con **códigos**
en la URL (`?errors=phone_invalid`, `?msg_contacto=1`), nunca con texto ni
datos serializados. `includes/form-messages.php` traduce esos códigos a los
textos fijos de `FORM_ERROR_MESSAGES` (los códigos desconocidos se ignoran) y
todo valor que vuelve al formulario se imprime con `formEscape()`. Para un
error nuevo: agregar su código y texto a `FORM_ERROR_MESSAGES` y usar el código
en `validate-form.php`. No volver a usar `serialize`/`unserialize` ni imprimir
`$_GET` sin escapar.

### Pendiente

- Contenido real de Aviso Legal / Política de Privacidad / Política de
  Cookies (hoy son placeholders con estructura pero texto de ejemplo).

## Deploy a producción (FTP)

No hay deploy automático: los cambios se suben a mano por FTP con FileZilla.
Producción se sirve en la raíz de `https://vazquez.net/`; en el FTP la carpeta
del sitio es `/www.vazquez.net` (sitio guardado en FileZilla como `vqz`, con
la contraseña guardada en el cliente: nunca va al repo).

### 1. Elegir qué subir

El tag `produccion` marca el último commit que está en producción. Listar lo
que cambió desde ahí:

```bash
git diff --name-status produccion..HEAD
```

**Se suben:** páginas `.php`, `includes/`, `clases/`, `php/`, `css/`, `js/`,
`pdf/`, y de `img/` y `videos/` solo los archivos nuevos o modificados.

**No se suben nunca:** `README.md`, `.gitignore`, `.engram/`, `docker/`,
`docker-compose.yml`, `sql/` (las migraciones se ejecutan en la base, no por
FTP), `example.env`, `node_modules/`. Tampoco `dist/bundle.js` salvo que haya
cambiado JS y se haya generado con `npm run build` (no `npm run dev`).

Si hay migraciones nuevas en `sql/`, ejecutarlas en la base de producción
**antes** de subir el código que las necesita.

Archivos que dependen entre sí se suben en la misma tanda (por ejemplo
`includes/config.inc.php` requiere `includes/form-messages.php`: si llega uno
sin el otro, todas las páginas fallan).

### 2. Backup de lo que se va a reemplazar

Antes de pisar nada, bajar del servidor una copia de las carpetas que contienen
los archivos a subir. Sirve para volver atrás si algo sale mal.

1. Crear una carpeta local para el backup con la fecha, por ejemplo
   `~/Desktop/backup temporal/vqz-antes-deploy-AAAA-MM-DD/`.
2. En FileZilla, panel local: esa carpeta. Panel remoto: `/www.vazquez.net`.
3. Ordenar la lista remota por **Filename** (las carpetas quedan arriba),
   seleccionar con Cmd+clic las carpetas involucradas (por ejemplo `includes`,
   `php`, `clases`, `css`) → clic derecho → **Download**.
4. Para subcarpetas (por ejemplo `img/email`), crear la misma estructura en el
   backup (`img/`), entrar a `/www.vazquez.net/img` y bajar `email` ahí.
5. Confirmar en "Successful transfers" que no haya fallidas.

Después, comparar cada archivo a subir contra su versión en `produccion`. Si el
del servidor es distinto, alguien lo editó directo en producción: revisarlo
antes de sobrescribirlo.

```bash
B="$HOME/Desktop/backup temporal/vqz-antes-deploy-AAAA-MM-DD"
for f in $(git diff --name-only produccion..HEAD); do
  [ -f "$B/$f" ] || { echo "nuevo: $f"; continue; }
  git show produccion:"$f" | cmp -s - "$B/$f" && echo "OK: $f" || echo "DISTINTO: $f"
done
```

(README, `.engram/` y demás archivos que no se suben aparecen como "nuevo";
se ignoran.)

**Para revertir:** subir con FileZilla las carpetas del backup sobre
`/www.vazquez.net`, de la misma forma que una subida normal.

### 3. Armar la carpeta de subida

Copiar desde lo commiteado (no desde el working tree) solo los archivos
elegidos, con su estructura de carpetas:

```bash
rm -rf /tmp/vqz-ftp && mkdir -p /tmp/vqz-ftp
git archive HEAD archivo1.php includes/archivo2.php css/archivo3.css | tar -x -C /tmp/vqz-ftp
find /tmp/vqz-ftp -type f | sort   # revisar que estén exactamente los esperados
```

### 4. Subir con FileZilla

1. Conectar al sitio `vqz` desde el Site Manager.
2. Panel remoto: `/www.vazquez.net`. Confirmar que es la carpeta correcta
   comparando el tamaño de algún archivo (por ejemplo `index.php`) con el
   backup.
3. Panel local: la carpeta de subida (`/tmp/vqz-ftp`).
4. Seleccionar todo el contenido del panel local (sin `..`) → clic derecho →
   **Upload**. FileZilla fusiona las carpetas con las del servidor.
5. En "Target file already exists": **Overwrite**, tildar "Always use this
   action" y "Apply to current queue only".
6. Confirmar en "Successful transfers" que estén todos y que "Failed
   transfers" esté vacío.

### 5. Verificar en producción

El servidor cachea el PHP compilado (OPcache): los cambios en archivos `.php`
pueden tardar hasta ~1 minuto en verse. Si justo después de subir el sitio
sigue respondiendo como antes, esperar un minuto antes de suponer que falló.

- Que las páginas tocadas respondan 200 y muestren el cambio.
- Que los estáticos subidos sean idénticos a los del repo:

```bash
curl -s https://vazquez.net/css/archivo.css | cmp - css/archivo.css && echo IGUAL
```

- Si se tocó el formulario: hacer un envío de prueba real y confirmar que
  llega el mail y que la redirección vuelve al inicio sin error.

Por último, mover el tag `produccion` al commit que quedó subido y publicarlo:

```bash
git tag -fa produccion -m "Código en producción (vazquez.net) al AAAA-MM-DD" HEAD
git push -f origin produccion
```
