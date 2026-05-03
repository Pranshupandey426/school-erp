

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Notice</h5>
        </div>

        <div class="card-body">
            <form action="<?php echo e(route('notices.update', $notice->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="<?php echo e($notice->title); ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo e($notice->description); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sent By</label>
                    <input type="text" name="sent_by" value="<?php echo e($notice->sent_by); ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Change PDF</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <?php if($notice->image): ?>
                <div class="mb-3">
                    <label>Current Image:</label><br>
                    <img src="<?php echo e(asset('storage/'.$notice->image)); ?>" width="120" class="rounded">
                </div>
                <?php endif; ?>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-success px-4">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/notices/edit.blade.php ENDPATH**/ ?>