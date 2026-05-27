<?php

ob_start();
?>

<div class="stats">
    <div class="stat-card">
        <i class="fas fa-tasks" style="color: #667eea;"></i>
        <div class="count"><?= $stats['total_pending'] ?? 0 ?></div>
        <div class="label">Текущие задачи</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-exclamation-triangle" style="color: #f44336;"></i>
        <div class="count"><?= $stats['total_overdue'] ?? 0 ?></div>
        <div class="label">Просроченные</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-check-circle" style="color: #4CAF50;"></i>
        <div class="count"><?= $stats['total_completed'] ?? 0 ?></div>
        <div class="label">Выполненные</div>
    </div>
    
</div>

<div class="filters">
    <h3><i class="fas fa-filter"></i> Фильтр задач</h3>
    <div class="filter-buttons">
        <a href="/?filter=pending" class="filter-btn <?= $currentFilter == 'pending' ? 'active' : '' ?>">
            <i class="fas fa-list"></i> Текущие
        </a>
        <a href="/?filter=overdue" class="filter-btn <?= $currentFilter == 'overdue' ? 'active' : '' ?>">
            <i class="fas fa-clock"></i> Просроченные
        </a>
        <a href="/?filter=completed" class="filter-btn <?= $currentFilter == 'completed' ? 'active' : '' ?>">
            <i class="fas fa-check"></i> Выполненные
        </a>
        
    </div>
    <div class="date-filter">
        <form action="/task/filter" method="GET">
            <input type="hidden" name="filter" value="date">
            <input type="date" name="date" id="date-filter">
            <button type="submit" class="filter-submit">Показать</button>
        </form>
    </div>
</div>

<div class="tasks-table">
    <table>
        <thead>
            <tr>
                <th>Тип</th>
                <th>Задача</th>
                <th>Место</th>
                <th>Дата и время</th>
                <th>Длительность</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tasks)): ?>
                <tr>
                    <td colspan="6" class="empty-message">
                        <i class="fas fa-calendar-check" style="font-size: 40px; margin-bottom: 10px; display: block;"></i>
                        Нет задач в выбранной категории
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td>
                            <span class="task-type" style="background: <?= $task->getTypeColor() ?>">
                                <i class="fas <?= $taskTypes[array_search($task->getTypeId(), array_column($taskTypes, 'id'))]['icon'] ?? 'fa-tag' ?>"></i>
                                <?= htmlspecialchars($task->getTypeName()) ?>
                            </span>
                        </td>
                        <td>
                            <a href="/task/view/<?= $task->getId() ?>" class="task-title">
                                <?= htmlspecialchars($task->getTitle()) ?>
                                <?php if ($task->isOverdue()): ?>
                                    <span class="overdue">(Просрочена!)</span>
                                <?php endif; ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($task->getLocation() ?: '—') ?></td>
                        <td><?= $task->getFormattedDatetime() ?></td>
                        <td><?= $task->getFormattedDuration() ?></td>
                        <td class="actions">
                            <?php if ($task->getStatus() !== 'completed'): ?>
                                <a href="/task/complete/<?= $task->getId() ?>" class="btn-complete" onclick="return confirm('Отметить как выполненную?')">
                                    <i class="fas fa-check"></i> Готово
                                </a>
                            <?php endif; ?>
                            <a href="/task/edit/<?= $task->getId() ?>" class="btn-edit">
                                <i class="fas fa-edit"></i>✏️
                            </a>
                            <a href="/task/delete/<?= $task->getId() ?>" class="btn-delete" onclick="return confirm('Удалить задачу?')">
                                <i class="fas fa-trash"></i>🗑️
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>