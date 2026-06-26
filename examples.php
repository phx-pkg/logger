<?php

/**
 * PHX Logger - Usage Examples
 * Demonstrates all features and best practices
 */

require_once __DIR__ . '/src/Logger.php';

use PHX\Logger\Logger;

echo "=== PHX Logger v2.0.0 - Usage Examples ===\n\n";

// ============================================
// Example 1: Basic Logging
// ============================================
echo "--- Example 1: Basic Logging ---\n";

$logger = new Logger('BasicApp');

$logger->debug('This is a debug message');
$logger->info('Application started successfully');
$logger->success('Operation completed');
$logger->warning('This is a warning');
$logger->error('An error occurred');
$logger->critical('Critical failure!');

echo "\n";

// ============================================
// Example 2: Logging with Context
// ============================================
echo "--- Example 2: Contextual Logging ---\n";

$logger = new Logger('ContextApp');

// Set persistent context
$logger->setContext([
    'user_id' => 42,
    'session_id' => 'sess_abc123',
    'environment' => 'development',
]);

$logger->info('User performed action', [
    'action' => 'create_post',
    'post_id' => 1001,
]);

$logger->success('Post created', [
    'title' => 'My First Post',
    'visibility' => 'public',
]);

// Update context
$logger->setContext(['action' => 'view_stats']);
$logger->info('Viewing analytics', [
    'date_range' => 'last_7_days',
    'metrics' => ['views', 'clicks', 'shares'],
]);

echo "\n";

// ============================================
// Example 3: Performance Tracking
// ============================================
echo "--- Example 3: Performance Tracking ---\n";

$logger = new Logger('PerfApp');

// Example 1: Query timing
$logger->startTimer('database_query');
usleep(250000); // Simulate 250ms query
$logger->endTimer('database_query', 'User query');

// Example 2: API call timing
$logger->startTimer('api_call');
usleep(150000); // Simulate 150ms API call
$duration = $logger->endTimer('api_call', 'External API call');
echo "Duration was: {$duration}ms\n";

// Example 3: Multiple timers
$logger->startTimer('batch_process');
for ($i = 0; $i < 3; $i++) {
    $logger->startTimer("item_$i");
    usleep(100000);
    $logger->endTimer("item_$i", "Processed item $i");
}
$logger->endTimer('batch_process', 'Batch processing');

echo "\n";

// ============================================
// Example 4: Exception Logging
// ============================================
echo "--- Example 4: Exception Logging ---\n";

$logger = new Logger('ExceptionApp');

try {
    throw new \Exception("Database connection failed", 1001);
} catch (\Exception $e) {
    $logger->exception($e, 'Database error');
}

try {
    $file = fopen('/invalid/path/file.txt', 'r');
} catch (\Exception $e) {
    $logger->exception($e);
}

echo "\n";

// ============================================
// Example 5: File Logging
// ============================================
echo "--- Example 5: File Logging Configuration ---\n";

$fileLogger = new Logger('FileApp', [
    'file_logging' => true,
    'log_dir' => './logs',
    'console' => true,
    'colors' => true,
    'date_format' => 'Y-m-d H:i:s.u',
]);

$fileLogger->setContext([
    'app_version' => '2.0.0',
    'php_version' => PHP_VERSION,
]);

$fileLogger->info('Application initialized with file logging');
$fileLogger->success('Configuration loaded');

echo "Logs will be written to: ./logs/\n";

echo "\n";

// ============================================
// Example 6: Advanced Usage - Web Request
// ============================================
echo "--- Example 6: Advanced - Web Request Simulation ---\n";

class RequestLogger {
    private Logger $logger;
    
    public function __construct() {
        $this->logger = new Logger('WebServer', [
            'file_logging' => true,
            'log_dir' => './logs',
            'console' => true,
        ]);
    }
    
    public function handleRequest(string $method, string $path, int $userId): void {
        $requestId = bin2hex(random_bytes(8));
        
        // Set request context
        $this->logger->setContext([
            'request_id' => $requestId,
            'user_id' => $userId,
            'method' => $method,
            'path' => $path,
            'timestamp' => date('Y-m-d H:i:s'),
        ]);
        
        $this->logger->info('Request received');
        
        // Simulate processing
        $this->logger->startTimer('request_processing');
        
        $this->logger->debug('Authenticating user');
        usleep(50000);
        
        $this->logger->debug('Validating request');
        usleep(30000);
        
        $this->logger->debug('Processing business logic');
        usleep(100000);
        
        $this->logger->endTimer('request_processing', 'Request processed');
        $this->logger->success('Response sent', ['status_code' => 200]);
        
        // Clear context for next request
        $this->logger->clearContext();
    }
}

$requestLogger = new RequestLogger();
$requestLogger->handleRequest('GET', '/api/users/123', 42);

echo "\n";

// ============================================
// Example 7: Configuration & Introspection
// ============================================
echo "--- Example 7: Configuration & Introspection ---\n";

$configLogger = new Logger('ConfigApp', [
    'file_logging' => false,
    'console' => true,
    'colors' => true,
    'log_dir' => './custom-logs',
]);

$config = $configLogger->getConfig();
echo "Current Configuration:\n";
foreach ($config as $key => $value) {
    $displayValue = is_bool($value) ? ($value ? 'true' : 'false') : $value;
    echo "  - $key: $displayValue\n";
}

echo "\n";

echo "=== Examples Completed ===\n";
echo "Check the ./logs directory for file logging output.\n";
