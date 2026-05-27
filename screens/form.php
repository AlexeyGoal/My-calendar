<?php

ob_start();

$isEdit = $isEdit ?? false;
$isView = ($_SERVER['REQUEST_URI'] ?? '') && strpos($_SERVER['REQUEST_URI'], '/task/view/') !== false;
$title = $isView ? 'Просмотр задачи' : ($isEdit ? 'Редактирование задачи' : 'Новая задача');
?>

<style>
    .form-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        max-width: 500px;
        margin: 0 auto;
    }
    
    .back-link {
        display: inline-block;
        margin-bottom: 15px;
        color: #3b82f6;
        text-decoration: none;
        font-size: 14px;
    }
    
    .back-link:hover {
        text-decoration: underline;
    }
    
    .form-card h2 {
        margin-bottom: 20px;
        font-size: 20px;
        color: #1e293b;
    }
    
    .field {
        margin-bottom: 15px;
    }
    
    .field label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        font-size: 13px;
        color: #334155;
    }
    
    .field input,
    .field select,
    .field textarea {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: inherit;
        font-size: 14px;
    }
    
    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: #3b82f6;
    }
    
    .field textarea {
        min-height: 70px;
        resize: vertical;
    }
    
    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }
    
    .btn-submit {
        background: #3b82f6;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
    }
    
    .btn-submit:hover {
        background: #2563eb;
    }
    
    .btn-cancel {
        background: #6c757d;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
    }
    
    .btn-cancel:hover {
        background: #5a6268;
    }
    
    .btn-edit {
        background: #3b82f6;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 6px;
        display: inline-block;
        font-size: 14px;
    }
    
    .btn-edit:hover {
        background: #2563eb;
    }
    
    .error-box {
        background: #fee2e2;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
        color: #dc2626;
        font-size: 13px;
    }
</style>

<div class="form-container">
    <a href="/" class="btn-back"><i class="fas fa-arrow-left"></i> На главную</a>
    
    <h2><i class="fas <?= $isView ? 'fa-eye' : ($isEdit ? 'fa-edit' : 'fa-plus') ?>"></i> <?= $title ?></h2>
    
    <?php if (!empty($errors)): ?>
        <div class="error-message">
            <strong><i class="fas fa-exclamation-triangle"></i> Пожалуйста, исправьте следующие ошибки:</strong>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <?php if ($isView && isset($task)): ?>
        <div class="task-info">
            <div class="task-info-item">
                <span class="task-info-label"><i class="fas fa-tag"></i> Тип:</span>
                <span class="task-type" style="background: <?= $task->getTypeColor() ?>; padding: 4px 12px; border-radius: 20px; color: white;">
                    <i class="fas <?= $taskTypes[array_search($task->getTypeId(), array_column($taskTypes, 'id'))]['icon'] ?? 'fa-tag' ?>"></i>
                    <?= htmlspecialchars($task->getTypeName()) ?>
                </span>
            </div>
            <div class="task-info-item">
                <span class="task-info-label"><i class="fas fa-calendar"></i> Статус:</span>
                <?php if ($task->getStatus() == 'completed'): ?>
                    <span style="color: #4CAF50;"><i class="fas fa-check-circle"></i> Выполнена</span>
                <?php elseif ($task->isOverdue()): ?>
                    <span style="color: #f44336;"><i class="fas fa-exclamation-circle"></i> Просрочена</span>
                <?php else: ?>
                    <span style="color: #2196F3;"><i class="fas fa-clock"></i> Ожидает выполнения</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?= $isEdit ? '/task/edit/' . ($task->getId() ?? $id) : '/task/create' ?>">
        <div class="form-group">
            <label><i class="fas fa-heading"></i> Тема задачи *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($formData['title'] ?? '') ?>" 
                   <?= $isView ? 'disabled' : '' ?> required>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-tag"></i> Тип *</label>
            <select name="type_id" <?= $isView ? 'disabled' : '' ?> required>
                <option value="">-- Выберите тип --</option>
                <?php foreach ($taskTypes as $type): ?>
                    <option value="<?= $type['id'] ?>" <?= (($formData['type_id'] ?? 0) == $type['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($type['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-location-dot"></i> Место</label>
            <input type="text" name="location" value="<?= htmlspecialchars($formData['location'] ?? '') ?>" 
                   placeholder="Например: Офис, Zoom, Дом..." <?= $isView ? 'disabled' : '' ?>>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-calendar-alt"></i> Дата и время *</label>
            <input type="datetime-local" name="datetime" 
                   value="<?= htmlspecialchars($formData['datetime'] ?? '') ?>" 
                   <?= $isView ? 'disabled' : '' ?> required>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-hourglass-half"></i> Длительность (минуты)</label>
            <input type="number" name="duration" value="<?= htmlspecialchars($formData['duration'] ?? '') ?>" 
                   placeholder="Например: 60, 90, 120" <?= $isView ? 'disabled' : '' ?>>
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-comment"></i> Комментарий</label>
            <textarea name="comment" placeholder="Дополнительная информация..." 
                      <?= $isView ? 'disabled' : '' ?>><?= htmlspecialchars($formData['comment'] ?? '') ?></textarea>
        </div>
        
        <?php if (!$isView): ?>
            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> <?= $isEdit ? 'Сохранить' : 'Добавить' ?>
                </button>
                <a href="/" class="btn-cancel">Отмена</a>
            </div>
        <?php else: ?>
            <div class="form-actions">
                <a href="/task/edit/<?= $task->getId() ?>" class="btn-submit" style="text-decoration: none;">
                    <i class="fas fa-edit"></i> Редактировать
                </a>
                <a href="/" class="btn-cancel">На главную</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>
