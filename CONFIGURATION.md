# PHX Logger - Configuration Guide

## Configuration Options

The PHX Logger can be customized through configuration arrays passed to the constructor.

### Basic Configuration Template

```php
use PHX\Logger\Logger;

$config = [
    'file_logging' => true,          // Enable/disable file logging
    'console' => true,               // Enable/disable console output
    'colors' => true,                // Enable/disable ANSI colors
    'log_dir' => './logs',           // Directory for log files
    'date_format' => 'Y-m-d H:i:s.u', // PHP date format
];

$logger = new Logger('AppName', $config);
```

---

## Environment-Specific Configurations

### Development Environment

```php
// Maximum visibility with all features enabled
$devConfig = [
    'file_logging' => true,
    'console' => true,
    'colors' => true,
    'log_dir' => './logs/development',
    'date_format' => 'Y-m-d H:i:s.u',
];

$logger = new Logger('DevApp', $devConfig);

// All messages logged to both console and files
// Colors enabled for better readability
// High-resolution timestamps for debugging
```

### Production Environment

```php
// Optimized for performance and security
$prodConfig = [
    'file_logging' => true,
    'console' => false,  // Disable console to reduce overhead
    'colors' => false,   // No ANSI codes needed
    'log_dir' => '/var/log/phx-app',  // System log directory
    'date_format' => 'Y-m-d H:i:s',   // Standard format
];

$logger = new Logger('ProdApp', $prodConfig);

// Only file logging (persistent records)
// No console output (performance)
// Logs organized in system log directory
```

### Testing Environment

```php
// Minimal output, focused on results
$testConfig = [
    'file_logging' => false,  // Don't clutter test logs
    'console' => true,
    'colors' => true,
    'log_dir' => './tests/logs',
    'date_format' => 'Y-m-d H:i:s',
];

$logger = new Logger('TestApp', $testConfig);

// Console only for test visibility
// No file logging during tests
// Clean output for CI/CD systems
```

---

## Configuration Patterns

### Pattern 1: Automatic Environment Detection

```php
function createLogger(string $appName): Logger {
    $env = $_ENV['APP_ENV'] ?? 'development';
    
    $baseConfig = [
        'console' => true,
        'colors' => true,
    ];
    
    switch ($env) {
        case 'production':
            return new Logger($appName, array_merge($baseConfig, [
                'file_logging' => true,
                'console' => false,
                'colors' => false,
                'log_dir' => '/var/log/phx-app',
            ]));
            
        case 'staging':
            return new Logger($appName, array_merge($baseConfig, [
                'file_logging' => true,
                'log_dir' => './logs/staging',
            ]));
            
        default: // development
            return new Logger($appName, array_merge($baseConfig, [
                'file_logging' => true,
                'log_dir' => './logs/development',
                'date_format' => 'Y-m-d H:i:s.u',
            ]));
    }
}

$logger = createLogger('MyApp');
```

### Pattern 2: Configuration from File

Create a `config/logging.php`:

```php
<?php
return [
    'default' => $_ENV['LOG_LEVEL'] ?? 'info',
    
    'channels' => [
        'development' => [
            'file_logging' => true,
            'console' => true,
            'colors' => true,
            'log_dir' => './logs',
            'date_format' => 'Y-m-d H:i:s.u',
        ],
        'production' => [
            'file_logging' => true,
            'console' => false,
            'colors' => false,
            'log_dir' => '/var/log/phx',
        ],
    ],
];
?>
```

Usage:

```php
$config = require 'config/logging.php';
$env = $_ENV['APP_ENV'] ?? 'development';
$channelConfig = $config['channels'][$env];

$logger = new Logger('App', $channelConfig);
```

### Pattern 3: Singleton Logger Factory

```php
class LoggerFactory {
    private static array $instances = [];
    
    public static function create(string $name, string $env = 'development'): Logger {
        if (isset(self::$instances[$name])) {
            return self::$instances[$name];
        }
        
        $config = self::getConfigForEnv($env);
        $logger = new Logger($name, $config);
        
        self::$instances[$name] = $logger;
        return $logger;
    }
    
    private static function getConfigForEnv(string $env): array {
        $configs = [
            'development' => [
                'file_logging' => true,
                'console' => true,
                'colors' => true,
                'log_dir' => './logs',
            ],
            'production' => [
                'file_logging' => true,
                'console' => false,
                'log_dir' => '/var/log/phx-app',
            ],
        ];
        
        return $configs[$env] ?? $configs['development'];
    }
}

// Usage
$logger = LoggerFactory::create('App', 'production');
```

---

## Advanced Configuration Scenarios

### Scenario 1: Large-Scale Application

```php
// Multiple loggers for different modules
$appLogger = new Logger('Application', [
    'file_logging' => true,
    'log_dir' => './logs/app',
    'console' => true,
]);

$dbLogger = new Logger('Database', [
    'file_logging' => true,
    'log_dir' => './logs/database',
    'console' => false,  // Only file for performance
]);

$apiLogger = new Logger('API', [
    'file_logging' => true,
    'log_dir' => './logs/api',
    'console' => true,
    'date_format' => 'Y-m-d H:i:s.u',  // High precision for API calls
]);
```

### Scenario 2: Microservices

```php
function createServiceLogger(string $serviceName, string $serviceVersion): Logger {
    return new Logger($serviceName, [
        'file_logging' => true,
        'log_dir' => "/var/log/services/$serviceName",
        'console' => true,  // For Docker/container logging
        'colors' => false,  // Not needed in container logs
        'date_format' => 'Y-m-d\TH:i:s.u\Z',  // ISO 8601 for log aggregation
    ]);
}

$authService = createServiceLogger('auth-service', '1.0.0');
$userService = createServiceLogger('user-service', '2.1.0');
```

### Scenario 3: High-Performance API

```php
// Minimal overhead configuration
$apiLogger = new Logger('API', [
    'file_logging' => true,
    'console' => false,  // Skip console for performance
    'colors' => false,   // Skip ANSI processing
    'log_dir' => '/var/log/api',
    'date_format' => 'Y-m-d H:i:s',  // Faster than microsecond precision
]);

// Use context for request tracking
$apiLogger->setContext([
    'api_version' => 'v2',
    'handler' => 'RequestHandler',
]);
```

---

## Configuration Options Reference

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `file_logging` | bool | `false` | Enable/disable file output |
| `console` | bool | `true` | Enable/disable console output |
| `colors` | bool | `true` | Enable/disable ANSI colors in console |
| `log_dir` | string | `./logs` | Directory path for log files |
| `date_format` | string | `Y-m-d H:i:s.u` | PHP date format for timestamps |

### Date Format Examples

```php
'Y-m-d H:i:s'           // 2026-06-26 14:23:45
'Y-m-d H:i:s.u'         // 2026-06-26 14:23:45.123456 (High precision)
'Y-m-d\TH:i:s\Z'        // 2026-06-26T14:23:45Z (ISO 8601)
'Y-m-d\TH:i:s.u\Z'      // 2026-06-26T14:23:45.123456Z (ISO 8601 with microseconds)
'd/m/Y H:i:s'           // 26/06/2026 14:23:45 (European format)
'm/d/Y h:i:s A'         // 06/26/2026 02:23:45 PM (US format)
```

---

## Performance Considerations

### Console Output Performance
- **Colors enabled**: Slight overhead for ANSI code processing
- **Console disabled**: Better performance (skip all console operations)

### File Logging Performance
- **File operations**: Use `FILE_APPEND | LOCK_EX` for thread-safe writes
- **Automatic rotation**: At 10MB per file
- **Directory structure**: Logs separated by level and date

### Optimization Tips

1. **Production**: Disable console output
   ```php
   'console' => false,  // Reduces I/O overhead
   ```

2. **High-volume logging**: Use dedicated log directory on fast disk
   ```php
   'log_dir' => '/mnt/fast-ssd/logs',
   ```

3. **Conditional logging**: Only enable file logging when needed
   ```php
   'file_logging' => $_ENV['LOG_TO_FILE'] === 'true',
   ```

---

## Best Practices

1. ✅ Use environment-specific configurations
2. ✅ Disable console in production
3. ✅ Use structured logging with context
4. ✅ Store logs in accessible directory with proper permissions
5. ✅ Monitor log file sizes
6. ✅ Implement log rotation strategy
7. ✅ Don't log sensitive information
8. ✅ Use appropriate log levels
9. ✅ Include request IDs in context for tracing
10. ✅ Test your logger configuration before deployment
