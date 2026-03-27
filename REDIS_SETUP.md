# Redis Installation Guide for Windows

## Issue
Redis server is not installed on your Windows system, which is required for the real-time features.

## Solutions

### Option 1: Install Redis on Windows (Recommended for Full Features)

1. **Download Redis for Windows**
   - Visit: https://github.com/tporadowski/redis/releases
   - Download the latest `.msi` installer (e.g., `Redis-x64-5.0.14.1.msi`)

2. **Install Redis**
   - Run the installer
   - Keep default settings
   - Check "Add to PATH" option
   - Redis will run as a Windows service automatically

3. **Verify Installation**
   ```cmd
   redis-cli ping
   ```
   Should return: `PONG`

4. **Update .env Configuration**
   ```env
   BROADCAST_CONNECTION=reverb
   CACHE_STORE=redis
   QUEUE_CONNECTION=redis
   REDIS_CLIENT=predis
   ```

5. **Clear Config and Test**
   ```cmd
   php artisan config:clear
   php artisan reverb:start
   ```

### Option 2: Use Database Instead of Redis (Current Configuration)

If you don't want to install Redis, the system has been configured to use database-based alternatives:

**Current Configuration:**
- ✅ Broadcasting: `log` (events logged to file instead of real-time)
- ✅ Caching: `database` (uses `cache` table)
- ✅ Queues: `database` (uses `jobs` table)

**Limitations:**
- No real-time WebSocket broadcasting (events only logged)
- Slower cache performance compared to Redis
- Less efficient queue processing

**To use this configuration:**
```cmd
# Start queue worker
php artisan queue:work database --tries=3

# Start application
php artisan serve
```

### Option 3: Use Docker Redis (Advanced)

If you have Docker Desktop installed:

```cmd
# Run Redis container
docker run -d -p 6379:6379 --name redis redis:latest

# Test connection
docker exec -it redis redis-cli ping
```

Then update `.env` to use Redis as shown in Option 1.

## Recommended Next Steps

**For Development (Quick Start):**
- Use Option 2 (database-based) - already configured
- API and core features will work
- Real-time features will be logged instead of broadcast

**For Production/Full Features:**
- Use Option 1 (install Redis for Windows)
- Enables true real-time WebSocket broadcasting
- Better performance for caching and queues

## Testing Without Redis

You can still test the API endpoints:

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"your@email.com\",\"password\":\"password\"}"

# Get students
curl -X GET http://localhost:8000/api/students \
  -H "Authorization: Bearer YOUR_TOKEN"
```

The system will work, but real-time updates won't be broadcast to connected clients.
