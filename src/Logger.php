<?php

namespace PHX\Logger;

/**
 * Professional Logger for PHX Language
 * 
 * Features:
 * - Multiple log levels (DEBUG, INFO, SUCCESS, WARNING, ERROR, CRITICAL)
 * - File and console output
 * - Contextual logging with metadata
 * - Performance tracking
 * - Log rotation support
 * - Color-coded console output
 * - Structured logging
 * 
 * @version 2.0.0
 */
class Logger {
    // Log levels
    const DEBUG = 'DEBUG';
    const INFO = 'INFO';
    const SUCCESS = 'SUCCESS';
    const WARNING = 'WARNING';
    const ERROR = 'ERROR';
    const CRITICAL = 'CRITICAL';

    private string $name;
    private string $logDir = './logs';
    private bool $enableFileLogging = false;
    private bool $enableConsoleOutput = true;
    private bool $useColors = true;
    private array $context = [];
    private array $performanceMetrics = [];
    private string $dateFormat = 'Y-m-d H:i:s.u';

    // ANSI Color codes
    private const COLORS = [
        self::DEBUG => "\033[36m",      // Cyan
        self::INFO => "\033[34m",       // Blue
        self::SUCCESS => "\033[32m",    // Green
        self::WARNING => "\033[33m",    // Yellow
        self::ERROR => "\033[31m",      // Red
        self::CRITICAL => "\033[41m",   // Red background
    ];
    private const RESET = "\033[0m";

    /**
     * Initialize Logger
     * 
     * @param string $name Logger name/identifier
     * @param array $config Configuration options
     */
    public function __construct(string $name = 'PHX', array $config = []) {
        $this->name = $name;
        
        // Apply configuration
        $this->enableFileLogging = $config['file_logging'] ?? false;
        $this->enableConsoleOutput = $config['console'] ?? true;
        $this->useColors = $config['colors'] ?? true;
        $this->logDir = $config['log_dir'] ?? './logs';
        $this->dateFormat = $config['date_format'] ?? 'Y-m-d H:i:s.u';

        if ($this->enableFileLogging && !is_dir($this->logDir)) {
            @mkdir($this->logDir, 0755, true);
        }
    }

    /**
     * Set contextual data for logging
     * 
     * @param array $context Key-value pairs
     * @return self
     */
    public function setContext(array $context): self {
        $this->context = array_merge($this->context, $context);
        return $this;
    }

    /**
     * Clear contextual data
     * 
     * @return self
     */
    public function clearContext(): self {
        $this->context = [];
        return $this;
    }

    /**
     * Start performance tracking
     * 
     * @param string $label Performance label
     * @return self
     */
    public function startTimer(string $label): self {
        $this->performanceMetrics[$label] = microtime(true);
        return $this;
    }

    /**
     * End performance tracking and log duration
     * 
     * @param string $label Performance label
     * @param string $message Optional message
     * @return float Duration in milliseconds
     */
    public function endTimer(string $label, string $message = ''): float {
        if (!isset($this->performanceMetrics[$label])) {
            $this->warning("Timer '$label' was not started");
            return 0;
        }

        $duration = (microtime(true) - $this->performanceMetrics[$label]) * 1000;
        $msg = $message ? "$message - {$duration}ms" : "Execution time ({$label}): {$duration}ms";
        $this->info($msg);

        unset($this->performanceMetrics[$label]);
        return $duration;
    }

    /**
     * Log debug message
     */
    public function debug(string $msg, array $context = []): void {
        $this->log(self::DEBUG, $msg, $context);
    }

    /**
     * Log info message
     */
    public function info(string $msg, array $context = []): void {
        $this->log(self::INFO, $msg, $context);
    }

    /**
     * Log success message
     */
    public function success(string $msg, array $context = []): void {
        $this->log(self::SUCCESS, $msg, $context);
    }

    /**
     * Log warning message
     */
    public function warning(string $msg, array $context = []): void {
        $this->log(self::WARNING, $msg, $context);
    }

    /**
     * Log warning message (alias)
     */
    public function warn(string $msg, array $context = []): void {
        $this->warning($msg, $context);
    }

    /**
     * Log error message
     */
    public function error(string $msg, array $context = []): void {
        $this->log(self::ERROR, $msg, $context);
    }

    /**
     * Log critical message
     */
    public function critical(string $msg, array $context = []): void {
        $this->log(self::CRITICAL, $msg, $context);
    }

    /**
     * Log exception
     * 
     * @param \Throwable $exception
     * @param string $message Optional message prefix
     */
    public function exception(\Throwable $exception, string $message = ''): void {
        $context = [
            'exception' => get_class($exception),
            'code' => $exception->getCode(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
        ];

        $msg = $message ? "$message: " . $exception->getMessage() : $exception->getMessage();
        $this->error($msg, $context);
    }

    /**
     * Core logging method
     * 
     * @param string $level Log level
     * @param string $msg Message
     * @param array $context Additional context
     */
    private function log(string $level, string $msg, array $context = []): void {
        $timestamp = $this->getTimestamp();
        $contextData = array_merge($this->context, $context);
        
        // Format message
        $formatted = $this->formatMessage($level, $timestamp, $msg, $contextData);

        // Console output
        if ($this->enableConsoleOutput) {
            $this->outputConsole($level, $formatted);
        }

        // File output
        if ($this->enableFileLogging) {
            $this->outputFile($level, $formatted);
        }
    }

    /**
     * Format message with level, timestamp, and context
     */
    private function formatMessage(string $level, string $timestamp, string $msg, array $context): string {
        $formatted = "[$timestamp] [$level] [{$this->name}] $msg";

        if (!empty($context)) {
            $contextStr = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            $formatted .= " | Context: $contextStr";
        }

        return $formatted;
    }

    /**
     * Output to console with optional colors
     */
    private function outputConsole(string $level, string $message): void {
        if ($this->useColors && isset(self::COLORS[$level])) {
            echo self::COLORS[$level] . $message . self::RESET . "\n";
        } else {
            echo $message . "\n";
        }
    }

    /**
     * Output to file with rotation support
     */
    private function outputFile(string $level, string $message): void {
        $logFile = $this->getLogFilePath($level);
        
        // Create daily log files
        $directoryPath = dirname($logFile);
        if (!is_dir($directoryPath)) {
            @mkdir($directoryPath, 0755, true);
        }

        // Rotate logs if they exceed 10MB
        if (file_exists($logFile) && filesize($logFile) > 10485760) {
            $this->rotateLogFile($logFile);
        }

        file_put_contents($logFile, $message . "\n", FILE_APPEND | LOCK_EX);
    }

    /**
     * Get log file path
     */
    private function getLogFilePath(string $level): string {
        $date = date('Y-m-d');
        $logFile = $this->logDir . DIRECTORY_SEPARATOR . strtolower($level) . '_' . $date . '.log';
        return $logFile;
    }

    /**
     * Rotate log file when size limit exceeded
     */
    private function rotateLogFile(string $logFile): void {
        $timestamp = date('Y-m-d_H-i-s');
        $rotatedFile = $logFile . '.' . $timestamp . '.backup';
        @rename($logFile, $rotatedFile);
    }

    /**
     * Get formatted timestamp
     */
    private function getTimestamp(): string {
        return date($this->dateFormat);
    }

    /**
     * Get all logs from directory
     * 
     * @param string|null $level Filter by level
     * @return array
     */
    public function getLogs(?string $level = null): array {
        $logs = [];
        
        if (!is_dir($this->logDir)) {
            return $logs;
        }

        $pattern = $level ? strtolower($level) . '_*.log' : '*.log';
        $files = glob($this->logDir . DIRECTORY_SEPARATOR . $pattern);

        foreach ($files as $file) {
            $logs[basename($file)] = file_get_contents($file);
        }

        return $logs;
    }

    /**
     * Clear logs
     * 
     * @param string|null $level Clear specific level or all
     */
    public function clearLogs(?string $level = null): void {
        if (!is_dir($this->logDir)) {
            return;
        }

        $pattern = $level ? strtolower($level) . '_*.log' : '*.log';
        $files = glob($this->logDir . DIRECTORY_SEPARATOR . $pattern);

        foreach ($files as $file) {
            @unlink($file);
        }

        $this->success("Logs cleared" . ($level ? " (level: $level)" : ""));
    }

    /**
     * Get current configuration
     */
    public function getConfig(): array {
        return [
            'name' => $this->name,
            'file_logging' => $this->enableFileLogging,
            'console_output' => $this->enableConsoleOutput,
            'colors' => $this->useColors,
            'log_dir' => $this->logDir,
            'date_format' => $this->dateFormat,
        ];
    }
}
?>
