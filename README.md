# moodle-local_evalua

Moodle plugin that connects Moodle with the Evalua continuous-assessment platform.
Evalua generates closed questions with AI from teaching material. The questions arrive in the course question bank as drafts.

Plugin `local` de Moodle que conecta Moodle con la plataforma **Evalua**.

Evalua genera con IA preguntas cerradas a partir del material del docente. Este plugin hace dos cosas:

1. **Envía material a Evalua.** Toma los archivos de la carpeta oculta «Fuente IA» de cada curso.
2. **Trae las preguntas generadas al banco de preguntas del curso** como **borrador**. El docente las revisa y las marca como «Lista» antes de usarlas en un cuestionario. La corrección la hace Moodle.

El plugin es delgado: no guarda datos personales y no envía información de usuarios.

- Licencia: GNU GPL v3 o posterior (ver [LICENSE](LICENSE)).
- Requiere Moodle 5.1 (`$plugin->requires = 2025100600`).
- Estado: **alpha**. Por ahora solo trae la configuración. La sincronización llega en los hitos M2 y M4 del plan de Evalua.

## Instalación

Copia el plugin en `public/local/evalua` de tu Moodle. Desde Moodle 5.1 los plugins van dentro de `public/`.
Luego entra como administrador o ejecuta:

```sh
php admin/cli/upgrade.php --non-interactive
```

Para configurarlo, ve a *Administración del sitio → Plugins → Plugins locales → Evalua*:

| Ajuste | Para qué |
|---|---|
| URL de Evalua | Dirección de la plataforma |
| Token de conexión | Lo emite Evalua para tu sitio e identifica a la institución |
| Nombre de la carpeta fuente | Por defecto «Fuente IA» |
| Activar la sincronización | Desactivada por defecto |

## Probar en local (Docker)

La carpeta `dev/` levanta un Moodle 5.1.1 con PostgreSQL 17 y monta este repositorio en `public/local/evalua`.

1. Crea `dev/.env` y define las dos contraseñas locales. `dev/.env` no se sube a Git.

   ```powershell
   Copy-Item dev/.env.example dev/.env
   ```

2. Construye y levanta los contenedores. La primera vez descarga Moodle 5.1.1.

   ```powershell
   docker compose -f dev/compose.yaml up -d --build
   ```

3. Instala Moodle. Si ya estaba instalado, el mismo comando instala o actualiza el plugin.

   ```powershell
   docker compose -f dev/compose.yaml exec moodle evalua-install
   ```

4. Abre <http://localhost:8085> y entra con el usuario `admin` y la contraseña de `dev/.env`.

## Estructura

| Archivo | Qué hay |
|---|---|
| `version.php` | Versión del plugin y versión mínima de Moodle |
| `settings.php` | Página de ajustes del administrador |
| `lang/en`, `lang/es` | Textos en inglés y español |
| `classes/privacy/provider.php` | Declaración de la API de privacidad: qué datos salen hacia Evalua |
| `dev/` | Moodle local en Docker para desarrollo |

Si el plugin se publica en el directorio de plugins de Moodle, el español se mueve a AMOS y `lang/` queda solo en inglés.
