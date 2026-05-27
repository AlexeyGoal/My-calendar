<?php

require_once './task.php';

class TaskController {
    private $action;
    private $params;
    
    public function __construct($action, $params = []) {
        $this->action = $action;
        $this->params = $params;
    }
    
    public function run() {
        switch ($this->action) {
            case 'create':
                return $this->create();
            case 'edit':
                return $this->edit();
            case 'complete':
                return $this->complete();
            case 'delete':
                return $this->delete();
            case 'view':
                return $this->view();
            case 'filter':
                return $this->filter();
            default:
                return $this->index();
        }
    }
    
    private function index() {
        $filter = $_GET['filter'] ?? 'pending';
        $date = $_GET['date'] ?? null;
        
        $tasks = Task::getTasks($filter, $date);
        $stats = Task::getStats();
        $taskTypes = Task::getTaskTypes();
        $currentFilter = $filter;
        
        ob_start();
        include __DIR__ . '/screens/index.php';
        return ob_get_clean();
    }
    
    private function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $task = new Task($_POST);
            
            if ($task->save()) {
                header('Location: /?success=created');
                exit;
            } else {
                $errors = $task->getErrors();
                $formData = $_POST;
                $taskTypes = Task::getTaskTypes();
                
                ob_start();
                include __DIR__ . '/screens/form.php';
                return ob_get_clean();
            }
        }
        
        $formData = [];
        $errors = [];
        $taskTypes = Task::getTaskTypes();
        
        ob_start();
        include __DIR__ . '/screens/form.php';
        return ob_get_clean();
    }
    
    private function edit() {
        $id = $this->params['id'] ?? null;
        if (!$id) {
            header('Location: /');
            exit;
        }
        
        $task = Task::getById($id);
        if (!$task) {
            header('Location: /');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $updatedTask = new Task(array_merge($_POST, ['id' => $id]));
            
            if ($updatedTask->save()) {
                header('Location: /?success=updated');
                exit;
            } else {
                $errors = $updatedTask->getErrors();
                $formData = $_POST;
                $task = $updatedTask;
            }
        } else {
            $formData = [
                'title' => $task->getTitle(),
                'type_id' => $task->getTypeId(),
                'location' => $task->getLocation(),
                'datetime' => $task->getDatetime(),
                'duration' => $task->getDuration(),
                'comment' => $task->getComment()
            ];
            $errors = [];
        }
        
        $taskTypes = Task::getTaskTypes();
        $isEdit = true;
        
        ob_start();
        include __DIR__ . '/screens/form.php';
        return ob_get_clean();
    }
    
    private function complete() {
        $id = $this->params['id'] ?? null;
        if ($id) {
            $task = Task::getById($id);
            if ($task && $task->getStatus() === 'pending') {
                $task->complete();
            }
        }
        header('Location: /');
        exit;
    }
    
    private function delete() {
        $id = $this->params['id'] ?? null;
        if ($id) {
            Task::deleteById($id);
        }
        header('Location: /');
        exit;
    }
    
    private function view() {
        $id = $this->params['id'] ?? null;
        if (!$id) {
            header('Location: /');
            exit;
        }
        
        $task = Task::getById($id);
        if (!$task) {
            header('Location: /');
            exit;
        }
        
        $taskTypes = Task::getTaskTypes();
        
        ob_start();
        include __DIR__ . '/screens/form.php';
        return ob_get_clean();
    }
    
    private function filter() {
        $filter = $_GET['filter'] ?? 'pending';
        $date = $_GET['date'] ?? null;
        header("Location: /?filter={$filter}" . ($date ? "&date={$date}" : ""));
        exit;
    }
}