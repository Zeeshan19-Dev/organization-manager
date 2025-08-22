# Laravel Sail Setup & Usage Guide

## Overview
Laravel Sail provides a Docker-based development environment for Laravel applications. This guide covers the setup, configuration, and usage of Sail for the Multi-Organization Contacts and Notes Application.

## 🚀 **Quick Start**

### 1. **Start Sail Services**
```bash
# Start all services
./sail up

# Start in background
./sail up -d

# Start specific services only
./sail up mysql redis
```

### 2. **Stop Sail Services**
```bash
# Stop all services
./sail down

# Stop and remove volumes
./sail down -v
```

### 3. **Access the Application**
- **Web Application**: http://localhost
- **Vite Dev Server**: http://localhost:5173
- **MySQL**: localhost:3306
- **Redis**: localhost:6379
- **Mailpit**: http://localhost:8025

## 🐳 **Available Services**

### **Core Services**
- **laravel.test**: PHP 8.4 + Nginx web server
- **mysql**: MySQL 8.0 database
- **redis**: Redis cache and session storage
- **mailpit**: Email testing and preview
- **selenium**: Browser automation for testing

### **Service Ports**
| Service | Port | Description |
|---------|------|-------------|
| Web App | 80 | Main application |
| Vite | 5173 | Frontend dev server |
| MySQL | 3306 | Database |
| Redis | 6379 | Cache/Sessions |
| Mailpit | 8025 | Email dashboard |
| Selenium | 4444 | Browser testing |

## ⚙️ **Configuration**

### **Environment Variables**
The `sail.env` file contains Sail-specific configurations:
- Database connection settings
- Redis configuration
- Mail settings
- Xdebug configuration

### **Docker Compose**
The `docker-compose.yml` file defines:
- Service configurations
- Port mappings
- Volume mounts
- Network settings
- Health checks

## 🛠️ **Common Commands**

### **Application Commands**
```bash
# Run Artisan commands
./sail artisan migrate
./sail artisan db:seed
./sail artisan test

# Run Composer commands
./sail composer install
./sail composer update

# Run NPM commands
./sail npm install
./sail npm run dev
./sail npm run build
```

### **Service Management**
```bash
# View running services
./sail ps

# View service logs
./sail logs
./sail logs mysql
./sail logs redis

# Execute commands in containers
./sail shell
./sail mysql
./sail redis
```

### **Database Operations**
```bash
# Access MySQL
./sail mysql

# Run migrations
./sail artisan migrate

# Seed database
./sail artisan db:seed

# Reset database
./sail artisan migrate:fresh --seed
```

## 🔧 **Development Workflow**

### **1. Initial Setup**
```bash
# Copy environment file
cp sail.env .env

# Generate application key
./sail artisan key:generate

# Install dependencies
./sail composer install
./sail npm install

# Run migrations and seeders
./sail artisan migrate:fresh --seed

# Build frontend assets
./sail npm run build
```

### **2. Daily Development**
```bash
# Start services
./sail up -d

# Run tests
./sail test

# Watch for changes
./sail npm run dev

# Stop services when done
./sail down
```

### **3. Testing with Sail**
```bash
# Run all tests
./sail test

# Run specific test
./sail test --filter=ContactModelTest

# Run tests with coverage
./sail test --coverage

# Run browser tests
./sail test --browser
```

## 📊 **Performance & Optimization**

### **Development Optimizations**
- **Xdebug**: Disabled by default for performance
- **Volume Mounts**: Optimized for development
- **Health Checks**: Ensure services are ready
- **Resource Limits**: Configured for development machines

### **Production Considerations**
- **Environment**: Use production `.env` file
- **Debugging**: Disable Xdebug in production
- **Caching**: Enable Redis for production
- **Monitoring**: Add health check endpoints

## 🚨 **Troubleshooting**

### **Common Issues**

#### **Port Conflicts**
```bash
# Check what's using a port
lsof -i :80
lsof -i :3306

# Use different ports in .env
APP_PORT=8080
FORWARD_DB_PORT=3307
```

#### **Permission Issues**
```bash
# Fix file permissions
sudo chown -R $USER:$USER .
chmod +x sail
```

#### **Service Won't Start**
```bash
# Check Docker status
docker --version
docker-compose --version

# Rebuild containers
./sail build --no-cache

# Check logs
./sail logs
```

#### **Database Connection Issues**
```bash
# Check MySQL status
./sail ps mysql

# Restart MySQL
./sail restart mysql

# Check MySQL logs
./sail logs mysql
```

### **Reset Everything**
```bash
# Complete reset
./sail down -v
./sail build --no-cache
./sail up -d
./sail artisan migrate:fresh --seed
```

## 🔒 **Security Considerations**

### **Development Environment**
- **Database**: Uses default credentials (change for production)
- **Ports**: Exposed to localhost only
- **Volumes**: Mounted for development convenience
- **Xdebug**: Disabled by default

### **Production Deployment**
- **Environment**: Use production `.env` file
- **Credentials**: Change all default passwords
- **Ports**: Restrict access to necessary ports only
- **Volumes**: Use production-appropriate storage

## 📚 **Additional Resources**

### **Official Documentation**
- [Laravel Sail Documentation](https://laravel.com/docs/sail)
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)

### **Useful Commands Reference**
```bash
# Development
./sail up -d          # Start services
./sail down           # Stop services
./sail restart        # Restart services
./sail ps             # Show status
./sail logs           # Show logs

# Application
./sail artisan        # Run Artisan
./sail composer       # Run Composer
./sail npm            # Run NPM
./sail test           # Run tests

# Services
./sail mysql          # MySQL shell
./sail redis          # Redis CLI
./sail shell          # Application shell
```

## 🎯 **Best Practices**

### **Development**
1. **Always use Sail commands** instead of direct PHP/Composer/NPM
2. **Keep services running** during development sessions
3. **Use volume mounts** for code changes (no rebuild needed)
4. **Monitor logs** for debugging issues

### **Team Collaboration**
1. **Commit Sail configuration** to version control
2. **Document environment setup** for team members
3. **Use consistent port configurations** across team
4. **Share Sail environment file** template

### **Performance**
1. **Use background mode** (`-d` flag) for long sessions
2. **Monitor resource usage** with `docker stats`
3. **Clean up unused containers** regularly
4. **Optimize volume mounts** for your workflow

---

**Happy Sailing! 🚢**
