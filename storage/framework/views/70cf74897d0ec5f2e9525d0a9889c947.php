<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">Task Manager</h2>

    <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary mb-3">+ Add Task</a>

    <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <h5 class="card-title"><?php echo e($task->title); ?></h5>
                <p class="card-text"><?php echo e($task->description); ?></p>

                <!-- Priority Badge -->
                <span class="badge 
                    <?php if($task->priority == 'High'): ?> bg-danger 
                    <?php elseif($task->priority == 'Medium'): ?> bg-warning 
                    <?php else: ?> bg-success 
                    <?php endif; ?>">
                    <?php echo e($task->priority); ?>

                </span>

                <!-- Status -->
                <?php if($task->is_completed): ?>
                    <span class="badge bg-success">Completed</span>
                <?php else: ?>
                    <span class="badge bg-secondary">⏳Pending</span>
                <?php endif; ?>

                <div class="mt-3">

                    <!-- Complete Button -->
                    <?php if(!$task->is_completed): ?>
                        <form action="<?php echo e(route('tasks.update', $task->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="is_completed" value="1">
                            <button class="btn btn-success btn-sm">Complete</button>
                        </form>
                    <?php endif; ?>

                    <!-- Edit -->
                    <a href="<?php echo e(route('tasks.edit', $task->id)); ?>" class="btn btn-warning btn-sm">Edit</a>

                    <!-- Delete -->
                    <form action="<?php echo e(route('tasks.destroy', $task->id)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>

                </div>

            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

</body>
</html><?php /**PATH C:\Users\Dhanush\task-manager\resources\views/tasks/index.blade.php ENDPATH**/ ?>