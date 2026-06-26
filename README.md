# PHX Logger - Professional Development Logger

Enterprise-grade logging solution for the PHX framework with structured logging, performance tracking, and advanced file management.

## Features

✨ **Multiple Log Levels** - DEBUG, INFO, SUCCESS, WARNING, ERROR, CRITICAL  
📝 **Structured Logging** - Add contextual metadata to every log message  
⚡ **Performance Tracking** - Built-in performance monitoring and timing  
💾 **File Output** - Automatic file logging with rotation support  
🎨 **Color-Coded Console** - ANSI color support for enhanced readability  
🔄 **Log Rotation** - Automatic rotation when logs exceed 10MB  
🐛 **Exception Logging** - Dedicated method for logging exceptions with full stack traces  
⚙️ **Highly Configurable** - Fine-tune every aspect of logging behavior

## Installation

```bash
phx pkg add https://github.com/phx-pkg/logger
```

Or manually include the logger in your project:

```php
require_once 'phx_package/phx/logger/src/Logger.php';
```

## Quick Start

### Basic Usage

```php

// Initialize logger
$logger = new Logger('MyApp');

// Log messages at different levels
$logger->info('Application started');
$logger->success('Database connection established');
$logger->warning('Cache miss detected');
$logger->error('Failed to process request');
$logger->debug('Debugging information');
$logger->critical('System failure');
```

### With File Logging

```php
$logger = new Logger('MyApp', [
    'file_logging' => true,
    'log_dir' => './storage/logs',
    'console' => true,
]);

$logger->info('This will be logged to file and console');
```

### Contextual Logging

```php
// Set persistent context
$logger->setContext([
    'user_id' => 123,
    'request_id' => 'abc-def-123',
    'environment' => 'production',
]);

// Log with additional context
$logger->info('User action performed', [
    'action' => 'login',
    'ip' => '192.168.1.1',
    'timestamp' => time(),
]);

// Clear context when done
$logger->clearContext();
```

### Performance Tracking

```php
// Start tracking
$logger->startTimer('database_query');

// ... perform operations ...

// End tracking and log duration
$duration = $logger->endTimer('database_query', 'Database query completed');
// Output: [2026-06-26 14:23:45] [INFO] [MyApp] Database query completed - 125.5ms
```

### Exception Logging

```php
try {
    // ... code that might throw ...
} catch (\Exception $e) {
    $logger->exception($e, 'Critical operation failed');
    // Logs exception type, code, file, line, and full stack trace
}
```

## Advanced Configuration

```php
$config = [
    'file_logging' => true,        // Enable file logging
    'console' => true,              // Enable console output
    'colors' => true,               // Enable ANSI colors
    'log_dir' => './logs',          // Log directory
    'date_format' => 'Y-m-d H:i:s.u', // Timestamp format
];

$logger = new Logger('AppName', $config);
```

## Log Levels

| Level | Color | Use Case |
|-------|-------|----------|
| **DEBUG** | Cyan | Detailed debugging information |
| **INFO** | Blue | General informational messages |
| **SUCCESS** | Green | Successful operations |
| **WARNING** | Yellow | Warning conditions |
| **ERROR** | Red | Error conditions |
| **CRITICAL** | Red BG | Critical system failures |

## API Reference

### Core Methods

#### `__construct(string $name, array $config = [])`
Initialize logger with optional configuration.

#### `info(string $msg, array $context = []): void`
Log an info message.

#### `success(string $msg, array $context = []): void`
Log a success message.

#### `warning(string $msg, array $context = []): void`
Log a warning message.

#### `error(string $msg, array $context = []): void`
Log an error message.

#### `critical(string $msg, array $context = []): void`
Log a critical message.

#### `debug(string $msg, array $context = []): void`
Log a debug message.

#### `exception(\Throwable $exception, string $message = ''): void`
Log an exception with full details.

### Context Management

#### `setContext(array $context): self`
Set persistent contextual data.

#### `clearContext(): self`
Clear all contextual data.

### Performance Tracking

#### `startTimer(string $label): self`
Start performance tracking.

#### `endTimer(string $label, string $message = ''): float`
End performance tracking and return duration in milliseconds.

### Log Management

#### `getLogs(?string $level = null): array`
Retrieve all logs or logs from a specific level.

#### `clearLogs(?string $level = null): void`
Clear all logs or logs from a specific level.

#### `getConfig(): array`
Get current logger configuration.

## Log File Format

Logs are organized by level and date:
```
logs/
├── debug_2026-06-26.log
├── info_2026-06-26.log
├── success_2026-06-26.log
├── warning_2026-06-26.log
├── error_2026-06-26.log
└── critical_2026-06-26.log
```

Each log entry includes:
- Timestamp
- Log level
- Logger name
- Message
- Context (if provided)

**Example log entry:**
```
[2026-06-26 14:23:45.123456] [INFO] [MyApp] User logged in | Context: {"user_id":123,"ip":"192.168.1.1"}
```

## Best Practices

1. **Use appropriate log levels** - Choose the correct level for your message
2. **Add context** - Include relevant data to help with debugging
3. **Use performance tracking** - Monitor critical operations
4. **Enable file logging in production** - Keep permanent records
5. **Rotate logs regularly** - Automatic rotation handles this at 10MB
6. **Clear old logs** - Use `clearLogs()` to manage storage
7. **Don't log sensitive data** - Exclude passwords, tokens, and personal information

## Example Use Cases

### Web Application Logging

```php
$logger = new Logger('WebApp', [
    'file_logging' => true,
    'log_dir' => './storage/logs',
]);

$logger->setContext(['request_id' => uniqid()]);

$logger->info('Request received', [
    'method' => $_SERVER['REQUEST_METHOD'],
    'path' => $_SERVER['REQUEST_URI'],
]);

// ... process request ...

$logger->success('Response sent', ['status_code' => 200]);
```

### Database Operations

```php
$logger->startTimer('db_migration');
// ... run migrations ...
$logger->endTimer('db_migration', 'Database migrations completed');
```

### Error Handling

```php
try {
    // ... code ...
} catch (\PDOException $e) {
    $logger->exception($e, 'Database error occurred');
    // Response to user...
}
```

## Changelog

### v2.0.0 (Current)
- Added structured logging with context support
- Added performance tracking with timers
- Added exception logging with stack traces
- Added file logging with automatic rotation
- Added color-coded console output
- Improved configuration options
- Enhanced documentation
- Professional API design

### v1.0.0
- Basic logging (info, success, warn, error)

## License

MIT License - See LICENSE file for details

## Support

For issues, suggestions, or contributions, please visit the PHX Framework repository.

---

**PHX Logger v2.0.0** - Built for professional development
