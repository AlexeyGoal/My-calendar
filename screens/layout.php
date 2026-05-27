<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой календарь - Управление задачами</title>
    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        
        .header {
            background: white;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .header h1 {
            font-size: 24px;
            color: #333;
        }
        
        .btn-add {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        
        .btn-add:hover {
            background: #218838;
        }
        
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 12px;
            text-align: center;
        }
        
        .stat-card .count {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        
        .stat-card .label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        
        .filters {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .filter-btn {
            background: #f0f0f0;
            padding: 6px 12px;
            text-decoration: none;
            font-size: 13px;
            color: #333;
        }
        
        .filter-btn.active {
            background: #007bff;
            color: white;
        }
        
        .date-filter {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        
        .date-filter input {
            padding: 6px 10px;
            border: 1px solid #ddd;
        }
        
        .filter-submit {
            background: #007bff;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
        }
        
        
        .tasks-table {
            background: white;
            overflow: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        th {
            background: #f8f9fa;
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-weight: 600;
        }
        
        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .task-type {
            display: inline-block;
            padding: 3px 10px;
            font-size: 11px;
            color: white;
        }
        
        .task-title {
            color: #333;
            text-decoration: none;
        }
        
        .task-title:hover {
            text-decoration: underline;
        }
        
        .overdue {
            color: #dc3545;
            font-size: 11px;
            margin-left: 5px;
        }
        
        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        
        .actions a {
            text-decoration: none;
            padding: 4px 8px;
            font-size: 11px;
        }
        
        
        
        .empty-message {
            text-align: center;
            padding: 30px;
            color: #999;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 20px;
        }
        
        
        .form-container {
            background: white;
            padding: 20px;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .form-container h2 {
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 13px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            font-family: inherit;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 60px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-submit {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border: none;
            cursor: pointer;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            text-align: center;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }
        
        .error-message ul {
            margin: 5px 0 0 20px;
        }
        
        .btn-back {
            display: inline-block;
            margin-bottom: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }
        
        
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-calendar-alt"></i> Мой календарь</h1>
            <a href="/task/create" class="btn-add"><i class="fas fa-plus"></i> Новая задача</a>
        </div>
        
       
        
        <?php echo $content; ?>
    </div>
</body>
</html>