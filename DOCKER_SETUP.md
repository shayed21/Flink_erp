# Docker Setup Guide for ERP Application

This guide explains how to run the ERP application using Docker containers.

## Prerequisites

- Docker Desktop installed and running
- Docker Compose (included with Docker Desktop)
- At least 2GB of free disk space

## Quick Start

1. **Clone the repository:**
   ```bash
   git clone https://github.com/shayed21/Flink_erp.git
   cd Flink_erp
   ```

2. **Start the application:**
   ```bash
   docker compose up -d
   ```

3. **Access the application:**
   - Open your browser and go to: `http://localhost:8092`
   - Login credentials:
     - **Username:** `admin` (or mobile: `01897715426`)
     - **Password:** `7855`

## Architecture

The application runs in two Docker containers:

### 1. App Container (`erp_app`)
- **Base Image:** `php:7.4-apache`
- **Port:** 8092 (host) → 80 (container)
- **PHP Extensions:**
  - GD (image processing)
  - MySQLi, PDO, PDO_MySQL (database)
  - Intl (internationalization)
  - Mbstring (multibyte string)
  - Zip (file compression)

### 2. Database Container (`erp_db`)
- **Image:** `mysql:5.7`
- **Internal network only** (not exposed to host)
- **Database:** `inflames_demo_erp`
- **Credentials:**
  - Username: `inflames_demo_erp`
  - Password: `inflames_demo_erp!@#4`

## Configuration

### Database Configuration

The database credentials are set via environment variables in `docker-compose.yml`:

```yaml
environment:
  DB_HOST: db
  DB_DATABASE: inflames_demo_erp
  DB_USERNAME: inflames_demo_erp
  DB_PASSWORD: inflames_demo_erp!@#4
```

The application reads these from `application/config/database.php`.

### Session Storage

Sessions are stored in `application/sessions/` directory with write permissions.

## Docker Commands

### Start containers (detached mode):
```bash
docker compose up -d
```

### Stop containers:
```bash
docker compose down
```

### View logs:
```bash
# All logs
docker compose logs

# App logs only
docker logs erp_app

# Database logs only
docker logs erp_db

# Follow logs in real-time
docker logs -f erp_app
```

### Restart containers:
```bash
docker compose restart
```

### Rebuild containers after code changes:
```bash
docker compose up -d --build
```

### Remove containers and volumes (clean slate):
```bash
docker compose down -v
```

## Database Import

The database is automatically initialized from `inflames_demo_erp.sql` on first run.

To manually import the database:

1. **Copy SQL file into container:**
   ```bash
   docker cp inflames_demo_erp.sql erp_db:/tmp/
   ```

2. **Import into MySQL:**
   ```bash
   docker exec -i erp_db mysql -u inflames_demo_erp -pinflames_demo_erp!@#4 inflames_demo_erp < inflames_demo_erp.sql
   ```

## Troubleshooting

### Port Already in Use

If port 8092 is already in use, edit `docker-compose.yml`:

```yaml
services:
  app:
    ports:
      - "8093:80"  # Change to different port
```

### Database Connection Issues

Check if containers are running:
```bash
docker ps
```

Verify database connectivity:
```bash
docker exec erp_app ping -c 3 db
```

### Permission Issues

If you encounter permission errors:
```bash
docker exec erp_app chown -R www-data:www-data /var/www/html
docker exec erp_app chmod -R 755 /var/www/html
docker exec erp_app chmod 777 /var/www/html/application/sessions
```

### MySQL strict mode errors

The application SQL queries have been fixed for MySQL 5.7's `ONLY_FULL_GROUP_BY` mode. If you encounter similar errors, they can be fixed in `application/models/Prime_model.php`.

### Container won't start

Check logs for errors:
```bash
docker logs erp_app
docker logs erp_db
```

## Development Workflow

### Making Code Changes

1. Edit files locally
2. Rebuild and restart:
   ```bash
   docker compose up -d --build
   ```

### Accessing Container Shell

To debug inside the container:
```bash
# App container bash
docker exec -it erp_app bash

# Database container bash
docker exec -it erp_db bash

# MySQL client
docker exec -it erp_db mysql -u inflames_demo_erp -pinflames_demo_erp!@#4 inflames_demo_erp
```

## File Structure

```
.
├── Dockerfile                      # PHP-Apache image configuration
├── docker-compose.yml              # Multi-container orchestration
├── application/
│   ├── config/
│   │   ├── database.php           # Database config (env-aware)
│   │   └── config.php             # Session config
│   ├── sessions/                  # Session files (auto-created)
│   └── models/
│       └── Prime_model.php        # Fixed SQL queries
├── inflames_demo_erp.sql          # Database schema and data
└── DOCKER_SETUP.md                # This file
```

## Production Considerations

For production deployment:

1. **Change default passwords** in `docker-compose.yml`
2. **Use environment files** for secrets:
   ```bash
   # Create .env file
   DB_PASSWORD=your_secure_password
   ```

3. **Enable SSL/HTTPS** with a reverse proxy (nginx/traefik)

4. **Set up database backups:**
   ```bash
   docker exec erp_db mysqldump -u root -p inflames_demo_erp > backup.sql
   ```

5. **Use persistent volumes** for uploads:
   ```yaml
   volumes:
     - ./upload:/var/www/html/upload
   ```

6. **Monitor logs** and set up log rotation

## Support

For issues or questions:
- GitHub: https://github.com/shayed21/Flink_erp
- Create an issue with error logs and steps to reproduce

## Version History

- **v1.0** - Initial Docker setup with PHP 7.4 and MySQL 5.7
  - Fixed session storage issues
  - Fixed MySQL strict mode SQL compatibility
  - Port 8092 configuration
