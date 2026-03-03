# Log Handler Microservice

## Description
A microservice for collecting, validating, and asynchronously publishing logs from multiple agents via RabbitMQ message queue. Built with Symfony.

---

## Getting Started

1. **Start infrastructure with Docker Compose:**
   ```bash
   docker compose --env-file .env.dev up -d --build
   ```
   This will start the following services: Symfony, RabbitMQ, Nginx.

2. **Check API availability:**
   - The API is available at: `http://localhost/api/logs/ingest`

3. **Run tests:**
   ```bash
   APP_ENV=test vendor/bin/phpunit
   ```

---

## Example curl Requests for API Testing

### 1. Send a valid batch of logs
```bash
curl -X POST http://localhost/api/logs/ingest \
     -H "Content-Type: application/json" \
     -d '{
           "logs": [
             {
               "timestamp": "2026-03-03T10:30:45Z",
               "level": "error",
               "service": "auth-service",
               "message": "User authentication failed",
               "context": {"user_id": 123},
               "trace_id": "abc123def456"
             },
             {
               "timestamp": "2026-03-03T10:30:46Z",
               "level": "info",
               "service": "api-gateway",
               "message": "Request processed",
               "context": {"endpoint": "/api/users", "method": "GET", "response_time_ms": 145},
               "trace_id": "abc123def456"
             }
           ]
         }'
```

**Expected response:**
```json
{
  "status": "accepted",
  "batchId": "batch_...",
  "logsCount": 2
}
```

### 2. Validation error (invalid level)
```bash
curl -X POST http://localhost/api/logs/ingest \
     -H "Content-Type: application/json" \
     -d '{
           "logs": [
             {
               "timestamp": "2026-03-03T10:30:45Z",
               "level": "invalid",
               "service": "auth-service",
               "message": "User authentication failed"
             }
           ]
         }'
```

**Expected response:**
```json
{
  "status": "error",
  "errors": "The value you selected is not a valid choice."
}
```

---

## Notes
- Maximum 1000 logs per batch.
- All logs are published asynchronously to the RabbitMQ queue (`log.ingest`).
- To test the queue, use RabbitMQ Management UI: http://localhost:15672 (login/password: guest/guest).
- To run tests, make sure PHPUnit and Symfony test-pack are installed.
