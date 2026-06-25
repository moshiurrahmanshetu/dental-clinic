<?php
/**
 * Base Model
 * 
 * Provides common functionality for all models
 */

namespace App\Models;

use PDO;
use PDOException;

abstract class Model
{
    /**
     * @var PDO
     */
    protected static PDO $db;

    /**
     * @var string
     */
    protected string $table;

    /**
     * @var string
     */
    protected string $primaryKey = 'id';

    /**
     * @var array
     */
    protected array $fillable = [];

    /**
     * @var array
     */
    protected array $hidden = [];

    /**
     * @var array
     */
    protected array $casts = [];

    /**
     * Initialize database connection
     *
     * @return void
     */
    protected static function initDb(): void
    {
        if (!isset(self::$db)) {
            $config = require CONFIG_PATH . '/database.php';
            $connection = $config['connections'][$config['default']];
            
            $dsn = sprintf(
                '%s:host=%s;port=%s;dbname=%s;charset=%s',
                $connection['driver'],
                $connection['host'],
                $connection['port'],
                $connection['database'],
                $connection['charset']
            );

            self::$db = new PDO(
                $dsn,
                $connection['username'],
                $connection['password'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }
    }

    /**
     * Get database connection
     *
     * @return PDO
     */
    protected static function db(): PDO
    {
        self::initDb();
        return self::$db;
    }

    /**
     * Get table name
     *
     * @return string
     */
    public function getTable(): string
    {
        return $this->table;
    }

    /**
     * Get primary key
     *
     * @return string
     */
    public function getPrimaryKey(): string
    {
        return $this->primaryKey;
    }

    /**
     * Find record by ID
     *
     * @param int $id
     * @return static|null
     */
    public static function find(int $id): ?static
    {
        $instance = new static();
        $sql = sprintf(
            'SELECT * FROM %s WHERE %s = ? LIMIT 1',
            $instance->table,
            $instance->primaryKey
        );
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        
        if (!$result) {
            return null;
        }
        
        // Hydrate the instance with the result
        foreach ($result as $key => $value) {
            $instance->$key = $value;
        }
        
        return $instance;
    }

    /**
     * Get all records
     *
     * @param array $conditions
     * @param string $orderBy
     * @param string $order
     * @param int $limit
     * @return array
     */
    public static function all(array $conditions = [], string $orderBy = '', string $order = 'ASC', int $limit = 0): array
    {
        $instance = new static();
        $sql = sprintf('SELECT * FROM %s', $instance->table);
        
        $params = [];
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = sprintf('%s = ?', $column);
                $params[] = $value;
            }
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        if (empty($orderBy)) {
            $orderBy = $instance->primaryKey;
        }
        
        $sql .= sprintf(' ORDER BY %s %s', $orderBy, $order);
        
        if ($limit > 0) {
            $sql .= sprintf(' LIMIT %d', $limit);
        }
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
        
        // Hydrate each result as a model instance
        $models = [];
        foreach ($results as $result) {
            $model = new static();
            foreach ($result as $key => $value) {
                $model->$key = $value;
            }
            $models[] = $model;
        }
        
        return $models;
    }

    /**
     * Create new record
     *
     * @param array $data
     * @return int|false
     */
    public static function create(array $data): int|false
    {
        $instance = new static();
        $filtered = array_intersect_key($data, array_flip($instance->fillable));
        
        if (empty($filtered)) {
            return false;
        }
        
        $columns = array_keys($filtered);
        $placeholders = array_fill(0, count($columns), '?');
        
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $instance->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute(array_values($filtered));
        
        return (int) self::db()->lastInsertId();
    }

    /**
     * Update record
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function update(int $id, array $data): bool
    {
        $instance = new static();
        $filtered = array_intersect_key($data, array_flip($instance->fillable));
        
        if (empty($filtered)) {
            return false;
        }
        
        $set = [];
        foreach (array_keys($filtered) as $column) {
            $set[] = sprintf('%s = ?', $column);
        }
        
        $sql = sprintf(
            'UPDATE %s SET %s WHERE %s = ?',
            $instance->table,
            implode(', ', $set),
            $instance->primaryKey
        );
        
        $params = array_merge(array_values($filtered), [$id]);
        
        $stmt = self::db()->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete record
     *
     * @param int $id
     * @return bool
     */
    public static function delete(int $id): bool
    {
        $instance = new static();
        $sql = sprintf(
            'DELETE FROM %s WHERE %s = ?',
            $instance->table,
            $instance->primaryKey
        );
        
        $stmt = self::db()->prepare($sql);
        return $stmt->execute([$id]);
    }

    /**
     * Query with custom SQL (SQL injection protected via prepared statements)
     *
     * @param string $sql
     * @param array $params
     * @return array
     */
    public static function query(string $sql, array $params = []): array
    {
        // Validate SQL to prevent injection attempts
        if (self::containsSqlInjection($sql)) {
            throw new \PDOException('Potential SQL injection detected');
        }
        
        // Sanitize parameters
        $sanitizedParams = self::sanitizeQueryParams($params);
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($sanitizedParams);
        return $stmt->fetchAll();
    }

    /**
     * Check for SQL injection patterns
     *
     * @param string $sql
     * @return bool
     */
    private static function containsSqlInjection(string $sql): bool
    {
        // Only block truly dangerous injection patterns
        // Allow legitimate SELECT, INSERT, UPDATE, DELETE queries used by the application
        $injectionPatterns = [
            // UNION SELECT attacks (when not in legitimate context)
            '/\bunion\s+select\b/i',
            // SQL comments (often used in injection)
            '/--/',
            '/\/\*/',
            '/\*\//',
            // Stacked queries (semicolon at end indicates injection attempt)
            '/;\s*(drop|alter|create|truncate|exec|execute)\b/i',
            // Dangerous stored procedures
            '/\b(xp_|sp_)cmdshell\b/i',
            '/\b(xp_|sp_)exec\b/i',
            // Time-based injection
            '/\b(waitfor\s+delay)\b/i',
            '/\b(sleep\s*\()\b/i',
            // Dangerous DDL statements
            '/\b(drop\s+(table|database|schema))\b/i',
            '/\b(truncate\s+(table|database))\b/i',
            '/\b(alter\s+(table|database))\b/i',
            // EXEC/EXECUTE with dynamic SQL (dangerous)
            '/\b(exec|execute)\s*\(\s*@/i',
        ];

        foreach ($injectionPatterns as $pattern) {
            if (preg_match($pattern, $sql)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Sanitize query parameters
     *
     * @param array $params
     * @return array
     */
    private static function sanitizeQueryParams(array $params): array
    {
        $sanitized = [];
        foreach ($params as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeQueryParams($value);
            } elseif (is_string($value)) {
                // Remove null bytes and trim
                $sanitized[$key] = trim(str_replace("\0", '', $value));
            } else {
                $sanitized[$key] = $value;
            }
        }
        return $sanitized;
    }

    /**
     * Get first record matching conditions
     *
     * @param array $conditions
     * @return static|null
     */
    public static function first(array $conditions): ?static
    {
        $results = self::all($conditions, limit: 1);
        return $results[0] ?? null;
    }

    /**
     * Count records
     *
     * @param array $conditions
     * @return int
     */
    public static function count(array $conditions = []): int
    {
        $instance = new static();
        $sql = sprintf('SELECT COUNT(*) as count FROM %s', $instance->table);
        
        $params = [];
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = sprintf('%s = ?', $column);
                $params[] = $value;
            }
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return (int) $result->count;
    }

    /**
     * Begin transaction
     *
     * @return bool
     */
    public static function beginTransaction(): bool
    {
        return self::db()->beginTransaction();
    }

    /**
     * Commit transaction
     *
     * @return bool
     */
    public static function commit(): bool
    {
        return self::db()->commit();
    }

    /**
     * Rollback transaction
     *
     * @return bool
     */
    public static function rollback(): bool
    {
        return self::db()->rollBack();
    }

    /**
     * Cast attribute value
     *
     * @param string $key
     * @param mixed $value
     * @return mixed
     */
    protected function castAttribute(string $key, mixed $value): mixed
    {
        if (!isset($this->casts[$key])) {
            return $value;
        }

        switch ($this->casts[$key]) {
            case 'int':
            case 'integer':
                return (int) $value;
            case 'float':
            case 'double':
                return (float) $value;
            case 'bool':
            case 'boolean':
                return (bool) $value;
            case 'array':
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    /**
     * Has one relationship
     *
     * @param string $related
     * @param string $foreignKey
     * @return mixed|null
     */
    protected function hasOne(string $related, string $foreignKey): mixed
    {
        $relatedModel = new $related();
        return $relatedModel::first([$foreignKey => $this->{$this->primaryKey}]);
    }

    /**
     * Has many relationship
     *
     * @param string $related
     * @param string $foreignKey
     * @return array
     */
    protected function hasMany(string $related, string $foreignKey): array
    {
        $relatedModel = new $related();
        return $relatedModel::all([$foreignKey => $this->{$this->primaryKey}]);
    }

    /**
     * Belongs to relationship
     *
     * @param string $related
     * @param string $foreignKey
     * @return mixed|null
     */
    protected function belongsTo(string $related, string $foreignKey): mixed
    {
        $relatedModel = new $related();
        return $relatedModel::find($this->{$foreignKey});
    }
}
