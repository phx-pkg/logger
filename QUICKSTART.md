# PHX Logger - Quick Start Guide

Get up and running with PHX Logger in 5 minutes!

## Installation

```bash
# Via Composer
phx pkg add https://github.com/phx-pkg/logger


## Minimal Setup (30 seconds)

```php
<?php

// Create a logger
$logger = new Logger('MyApp');

// Start logging!
$logger->info('Hello World');
$logger->success('Everything works!');

// Output:
// [2026-06-26 14:23:45.123456] [INFO] [MyApp] Hello World
// [2026-06-26 14:23:45.234567] [SUCCESS] [MyApp] Everything works!
```

## Common Use Cases

### 1. Web Application (5 lines)

```php
$logger = new Logger('WebApp', [
    'file_logging' => true,
    'log_dir' => './logs',
]);

// Log requests
$logger->info('GET /api/users');
$logger->success('Response 200');
```

### 2. Database Operations (5 lines)

```php
$logger->startTimer('db_query');

// ... database operation ...

$logger->endTimer('db_query', 'User query completed');
```

### 3. Error Handling (3 lines)

```php
try {
    // code
} catch (\Exception $e) {
    $logger->exception($e, 'Critical error');
}
```

### 4. User Activity (4 lines)

```php
$logger->setContext(['user_id' => $userId]);
$logger->info('User action', ['action' => 'login']);
$logger->success('Login successful');
$logger->clearContext();
```

## Log Levels at a Glance

```php
$logger->debug('Detailed debug info');      // For debugging
$logger->info('General information');       // Normal events
$logger->success('Operation succeeded');    // Success! 🎉
$logger->warning('Be careful');             // Watch out ⚠️
$logger->error('Something went wrong');     // Error! ❌
$logger->critical('System failure');        // Critical! 🚨
```

## Output Examples

### Console Output
```
[2026-06-26 14:23:45.123456] [INFO] [MyApp] Application started
[2026-06-26 14:23:45.234567] [SUCCESS] [MyApp] Database connected
[2026-06-26 14:23:45.345678] [WARNING] [MyApp] Cache miss for key: user_123
[2026-06-26 14:23:45.456789] [ERROR] [MyApp] Failed to send email
```

### File Output
Logs are saved in separate files by level and date:
```
logs/
├── debug_2026-06-26.log
├── info_2026-06-26.log
├── success_2026-06-26.log
├── warning_2026-06-26.log
├── error_2026-06-26.log
└── critical_2026-06-26.log
```

## Configuration Presets

### Development (All Features)
```php
$logger = new Logger('DevApp', [
    'file_logging' => true,
    'console' => true,
    'colors' => true,
    'log_dir' => './logs',
    'date_format' => 'Y-m-d H:i:s.u',
]);
```

### Production (Optimized)
```php
$logger = new Logger('ProdApp', [
    'file_logging' => true,
    'console' => false,
    'colors' => false,
    'log_dir' => '/var/log/app',
    'date_format' => 'Y-m-d H:i:s',
]);
```

### Testing (Silent)
```php
$logger = new Logger('TestApp', [
    'file_logging' => false,
    'console' => false,
]);
```

## Real-World Example: API Endpoint

```php
<?php
 
class UserAPI {
    private Logger $logger;
    
    public function __construct() {
        $this->logger = new Logger('UserAPI', [
            'file_logging' => true,
            'log_dir' => './logs',
        ]);
    }
    
    public function getUser(int $id) {
        // Set request context
        $this->logger->setContext([
            'endpoint' => '/api/users/' . $id,
            'method' => 'GET',
        ]);
        
        $this->logger->info('Fetching user', ['user_id' => $id]);
        
        // Track performance
        $this->logger->startTimer('db_query');
        $user = $this->database->find('users', $id);
        $this->logger->endTimer('db_query', 'User retrieved');
        
        if (!$user) {
            $this->logger->warning('User not found', ['user_id' => $id]);
            return null;
        }
        
        $this->logger->success('User found', [
            'user_id' => $user['id'],
            'email' => $user['email'],
        ]);
        
        return $user;
    }
}

// Usage
$api = new UserAPI();
$user = $api->getUser(123);
```

**Output:**
```
[2026-06-26 14:23:45.123456] [INFO] [UserAPI] Fetching user | Context: {"endpoint":"/api/users/123","method":"GET","user_id":123}
[2026-06-26 14:23:45.234567] [INFO] [UserAPI] User retrieved - 45.2ms
[2026-06-26 14:23:45.345678] [SUCCESS] [UserAPI] User found | Context: {"endpoint":"/api/users/123","method":"GET","user_id":123,"email":"user@example.com"}
```

## Tips & Tricks

### Tip 1: Chain Methods
```php
$logger
    ->setContext(['user_id' => 123])
    ->info('User logged in')
    ->clearContext();
```

### Tip 2: Performance Tracking with Labels
```php
$logger->startTimer('checkout_process');

$logger->startTimer('payment');
// process payment...
$logger->endTimer('payment');

$logger->startTimer('order_creation');
// create order...
$logger->endTimer('order_creation');

$total = $logger->endTimer('checkout_process', 'Checkout completed');
```

### Tip 3: Get All Logs
```php
$allLogs = $logger->getLogs();
$errorLogs = $logger->getLogs(Logger::ERROR);

foreach ($errorLogs as $filename => $content) {
    echo $content;
}
```

### Tip 4: Clear Logs
```php
$logger->clearLogs();           // Clear all logs
$logger->clearLogs(Logger::ERROR);  // Clear only error logs
```

## Environment Variables

Set these in your `.env` file:

```bash
LOG_LEVEL=info
LOG_TO_FILE=true
LOG_DIR=./storage/logs
LOG_DATE_FORMAT=Y-m-d H:i:s.u
```

Usage:
```php
$logger = new Logger('App', [
    'file_logging' => $_ENV['LOG_TO_FILE'] === 'true',
    'log_dir' => $_ENV['LOG_DIR'] ?? './logs',
    'date_format' => $_ENV['LOG_DATE_FORMAT'] ?? 'Y-m-d H:i:s',
]);
```

## Troubleshooting

**Q: No logs appearing in console?**
A: Make sure `'console' => true` in your config.

**Q: Logs not saving to file?**
A: Check that `'file_logging' => true` and the log directory is writable:
```bash
chmod 755 ./logs
```

**Q: Colors look weird?**
A: Set `'colors' => false` if using a terminal that doesn't support ANSI.

**Q: Why is my script slow?**
A: Disable `'console'` output in production:
```php
'console' => false,
```

## Next Steps

1. ✅ Read the full [README.md](README.md)
2. ✅ Check out [CONFIGURATION.md](CONFIGURATION.md) for advanced options
3. ✅ Review [BEST-PRACTICES.md](BEST-PRACTICES.md) for patterns
4. ✅ Run [examples.php](examples.php) to see all features

## Support & Documentation

- **Full API**: See [README.md](README.md)
- **Configuration Guide**: See [CONFIGURATION.md](CONFIGURATION.md)
- **Best Practices**: See [BEST-PRACTICES.md](BEST-PRACTICES.md)
- **Code Examples**: See [examples.php](examples.php)

---

Happy logging! 🚀
