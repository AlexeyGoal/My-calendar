<?php

require_once './config.php';

class Task {
    private $id;
    private $title;
    private $type_id;
    private $location;
    private $datetime;
    private $duration;
    private $comment;
    private $status;
    private $completed_at;
    private $created_at;
    private $updated_at;
    private $errors = [];
    
    private static $taskTypes = null;
    
    public function __construct($data = []) {
        if (!empty($data)) {
            $this->id = $data['id'] ?? null;
            $this->title = trim($data['title'] ?? '');
            $this->type_id = (int)($data['type_id'] ?? 0);
            $this->location = trim($data['location'] ?? '');
            $this->datetime = $data['datetime'] ?? null;
            $this->duration = $data['duration'] ?? null;
            $this->comment = trim($data['comment'] ?? '');
            $this->status = $data['status'] ?? 'pending';
            $this->completed_at = $data['completed_at'] ?? null;
            $this->created_at = $data['created_at'] ?? null;
            $this->updated_at = $data['updated_at'] ?? null;
        }
    }
    
    // Получить все типы задач
    public static function getTaskTypes() {
        if (self::$taskTypes === null) {
            $db = Database::getInstance();
            $stmt = $db->prepare("SELECT * FROM task_types ORDER BY sort_order, id");
            $stmt->execute();
            self::$taskTypes = $stmt->fetchAll();
        }
        return self::$taskTypes;
    }
    
    // Получить название типа по ID
    public static function getTypeNameById($id) {
    $types = self::getTaskTypes();
    foreach ($types as $type) {
        if ($type['id'] == $id) {
            return $type['name'];
        }
    }
    return '';
}
    
    
    public static function getTypeColorById($id) {
        $types = self::getTaskTypes();
        foreach ($types as $type) {
            if ($type['id'] == $id) {
                return $type['color'];
            }
        }
        return '#666';
    }
    
    
    public function validate() {
        $this->errors = [];
        
        if (empty($this->title)) {
            $this->errors[] = 'Тема задачи обязательна';
        } elseif (mb_strlen($this->title) < 3) {
            $this->errors[] = 'Тема должна содержать минимум 3 символа';
        }
        
        if ($this->type_id <= 0) {
            $this->errors[] = 'Выберите тип задачи';
        }
        
        if (empty($this->datetime)) {
            $this->errors[] = 'Дата и время обязательны';
        } elseif (!strtotime($this->datetime)) {
            $this->errors[] = 'Неверный формат даты и времени';
        }
        
        if ($this->duration && $this->duration <= 0) {
            $this->errors[] = 'Длительность должна быть положительным числом';
        }
        
        return empty($this->errors);
    }
    
    
    public function save() {
        if (!$this->validate()) {
            return false;
        }
        
        try {
            $db = Database::getInstance();
            
            if ($this->id) {
                
                $sql = "UPDATE tasks SET 
                        title = :title,
                        type_id = :type_id,
                        location = :location,
                        datetime = :datetime,
                        duration = :duration,
                        comment = :comment
                        WHERE id = :id";
                $stmt = $db->prepare($sql);
                return $stmt->execute([
                    ':title' => $this->title,
                    ':type_id' => $this->type_id,
                    ':location' => $this->location,
                    ':datetime' => $this->datetime,
                    ':duration' => $this->duration,
                    ':comment' => $this->comment,
                    ':id' => $this->id
                ]);
            } else {
                
                $sql = "INSERT INTO tasks (title, type_id, location, datetime, duration, comment, status) 
                        VALUES (:title, :type_id, :location, :datetime, :duration, :comment, 'pending')";
                $stmt = $db->prepare($sql);
                $result = $stmt->execute([
                    ':title' => $this->title,
                    ':type_id' => $this->type_id,
                    ':location' => $this->location,
                    ':datetime' => $this->datetime,
                    ':duration' => $this->duration,
                    ':comment' => $this->comment
                ]);
                
                if ($result) {
                    $this->id = $db->lastInsertId();
                    return true;
                }
                return false;
            }
        } catch (PDOException $e) {
            error_log("Ошибка сохранения задачи: " . $e->getMessage());
            $this->errors[] = "Ошибка базы данных";
            return false;
        }
    }
    
    // отметить как выполненную
    public function complete() {
        try {
            $db = Database::getInstance();
            $sql = "UPDATE tasks SET status = 'completed', completed_at = NOW() WHERE id = :id";
            $stmt = $db->prepare($sql);
            return $stmt->execute([':id' => $this->id]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    // получить все задачи с фильтрацией
    public static function getTasks($filter = 'pending', $date = null) {
        try {
            $db = Database::getInstance();
            $sql = "SELECT t.*, tt.name as type_name, tt.color as type_color 
                    FROM tasks t 
                    LEFT JOIN task_types tt ON t.type_id = tt.id 
                    WHERE 1=1";
            $params = [];
            
            // фильтр по статусу
            if ($filter === 'pending') {
                $sql .= " AND t.status = 'pending' AND t.datetime >= NOW()";
            } elseif ($filter === 'overdue') {
                $sql .= " AND t.status = 'pending' AND t.datetime < NOW()";
            } elseif ($filter === 'completed') {
                $sql .= " AND t.status = 'completed'";
            } elseif ($filter === 'today') {
                $sql .= " AND DATE(t.datetime) = CURDATE() AND t.status != 'completed'";
            } elseif ($filter === 'tomorrow') {
                $sql .= " AND DATE(t.datetime) = DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND t.status != 'completed'";
            } elseif ($filter === 'week') {
                $sql .= " AND WEEK(t.datetime) = WEEK(CURDATE()) AND YEAR(t.datetime) = YEAR(CURDATE()) AND t.status != 'completed'";
            } elseif ($filter === 'next_week') {
                $sql .= " AND WEEK(t.datetime) = WEEK(CURDATE()) + 1 AND YEAR(t.datetime) = YEAR(CURDATE()) AND t.status != 'completed'";
            } elseif ($filter === 'date' && $date) {
                $sql .= " AND DATE(t.datetime) = :date";
                $params[':date'] = $date;
            }
            
            $sql .= " ORDER BY t.datetime ASC";
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $results = $stmt->fetchAll();
            
            $tasks = [];
            foreach ($results as $row) {
                $tasks[] = new self($row);
            }
            return $tasks;
        } catch (PDOException $e) {
            error_log("Ошибка получения задач: " . $e->getMessage());
            return [];
        }
    }
    
    
    public static function getById($id) {
        try {
            $db = Database::getInstance();
            $sql = "SELECT t.*, tt.name as type_name, tt.color as type_color 
                    FROM tasks t 
                    LEFT JOIN task_types tt ON t.type_id = tt.id 
                    WHERE t.id = :id";
            $stmt = $db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            
            if ($row) {
                return new self($row);
            }
            return null;
        } catch (PDOException $e) {
            return null;
        }
    }
    
    
    public static function deleteById($id) {
        try {
            $db = Database::getInstance();
            $sql = "DELETE FROM tasks WHERE id = :id";
            $stmt = $db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    
    public static function getStats() {
        try {
            $db = Database::getInstance();
            $stats = [];
            
            $queries = [
                'total_pending' => "SELECT COUNT(*) as count FROM tasks WHERE status = 'pending' AND datetime >= NOW()",
                'total_overdue' => "SELECT COUNT(*) as count FROM tasks WHERE status = 'pending' AND datetime < NOW()",
                'total_completed' => "SELECT COUNT(*) as count FROM tasks WHERE status = 'completed'",
                'today' => "SELECT COUNT(*) as count FROM tasks WHERE DATE(datetime) = CURDATE() AND status != 'completed'",
                'tomorrow' => "SELECT COUNT(*) as count FROM tasks WHERE DATE(datetime) = DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND status != 'completed'"
            ];
            
            foreach ($queries as $key => $query) {
                $stmt = $db->prepare($query);
                $stmt->execute();
                $stats[$key] = $stmt->fetch()['count'];
            }
            
            return $stats;
        } catch (PDOException $e) {
            return [];
        }
    }
    
    
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getTypeId() { return $this->type_id; }
    public function getTypeName() { return self::getTypeNameById($this->type_id); }
    public function getTypeColor() { return self::getTypeColorById($this->type_id); }
    public function getLocation() { return $this->location; }
    public function getDatetime() { return $this->datetime; }
    public function getFormattedDatetime() { return date('d.m.Y H:i', strtotime($this->datetime)); }
    public function getDuration() { return $this->duration; }
    public function getFormattedDuration() { 
        if (!$this->duration) return '—';
        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;
        if ($hours > 0) return $hours . ' ч ' . ($minutes > 0 ? $minutes . ' мин' : '');
        return $minutes . ' мин';
    }
    public function getComment() { return $this->comment; }
    public function getStatus() { return $this->status; }
    public function isOverdue() { return $this->status === 'pending' && strtotime($this->datetime) < time(); }
    public function getErrors() { return $this->errors; }
}