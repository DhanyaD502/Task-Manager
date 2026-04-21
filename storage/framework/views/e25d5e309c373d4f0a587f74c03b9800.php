<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
        }
        .card {
            border-radius: 15px;
        }
        .form-control, .form-select {
            border-radius: 10px;
        }
        .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 w-50">

        <h3 class="text-center mb-4">✏️ Edit Task</h3>

        <form action="<?php echo e(route('tasks.update', $task->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Title -->
            <div class="mb-3">
                <label class="form-label">Task Title</label>
                <input type="text" name="title" class="form-control"
                       value="<?php echo e($task->title); ?>" required>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"><?php echo e($task->description); ?></textarea>
            </div>

            <!-- Priority -->
            <div class="mb-3">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select">
                    <option value="Low" <?php echo e($task->priority == 'Low' ? 'selected' : ''); ?>>🟢 Low</option>
                    <option value="Medium" <?php echo e($task->priority == 'Medium' ? 'selected' : ''); ?>>🟡 Medium</option>
                    <option value="High" <?php echo e($task->priority == 'High' ? 'selected' : ''); ?>>🔴 High</option>
                </select>
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="is_completed" class="form-select">
                    <option value="0" <?php echo e(!$task->is_completed ? 'selected' : ''); ?>>⏳ Pending</option>
                    <option value="1" <?php echo e($task->is_completed ? 'selected' : ''); ?>>✅ Completed</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-between">
                <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-light">⬅ Back</a>
                <button class="btn btn-success">✔ Update Task</button>
            </div>

        </form>
    </div>
</div>

</body>
</html><?php /**PATH C:\Users\Dhanush\task-manager\resources\views/tasks/edit.blade.php ENDPATH**/ ?>