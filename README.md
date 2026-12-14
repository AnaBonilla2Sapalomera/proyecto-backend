# Projecte servidor

Aplicació PHP que s'executa amb Docker Compose. Docker aixeca PHP-FPM, Nginx, MariaDB i les eines Adminer i Mailpit.

## Carpetes principals

- `app/`: Codi PHP de l'aplicació, organitzat en controladors, models, serveis, utilitats i components comuns.
- `config/`: Configuració de la connexió a la base de dades i de l'enviament de correu, llegida des de les variables d'entorn.
- `database/`: Script SQL que MariaDB utilitza per inicialitzar la base de dades.
- `public/`: Punt d'entrada web (`index.php`) i fitxers públics, com ara fulls d'estil.
- `views/`: Plantilles PHP que generen les pàgines de l'aplicació.

## Requisits

- Docker amb Docker Compose.
- PHP i Composer instal·lats a l'equip per a instal·lar les dependències del projecte.

## Posada en marxa

Des de la carpeta del projecte:

1. Crea l'arxiu de l'entorn a partir de la plantilla:

   ```sh
   cp .env.example .env
   ```

   Revisa els valors de `.env` si necessites canviar la configuració. La plantilla ja conté els noms de servei i credencials que utilitza l'entorn local de Docker.

2. Instal·la manualment les dependències de Composer:

   ```sh
   composer install
   ```

3. Construeix i arranca els serveis:

   ```sh
   docker compose up -d --build
   ```

4. Obre l'aplicació en <http://localhost:8081>.

Per aturar els serveis, utilitza `docker compose down` després d'arrencar-los en segon pla.

## Usuari administrador per defecte

La base de dades inclou un usuari administrador per defecte:

Nom d'usuari: admin
Correu electrònic: admin@localhost.local
Contrasenya: Admin123!

## Eines incloses

- **Adminer**: Permet administrar la base de dades a <http://localhost:8082>. Selecciona el sistema **MySQL**, el servidor `mariadb` i utilitza l'usuari `root` i la contrasenya `root`, segons la configuració local de `.env.example`.
- **Mailpit**: Permet consultar els correus sortints de prova a <http://localhost:8083>. L'aplicació envia el correu al servei `mailpit` de Docker.

MariaDB carrega `database/pt04_ana_bonilla.sql` en inicialitzar per primera vegada el seu volum de dades. Si el volum ja conté una base inicialitzada, Docker no torna a importar automàticament aquest fitxer.
