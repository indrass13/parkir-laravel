<?php $__env->startSection('title', 'Edit Location'); ?>
<?php $__env->startSection('page_title', 'Location'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
  <div class="col-lg-8 col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <h6>Location <span class="text-primary">Edit Form</span></h6>
      </div>
      <div class="card-body">
        <form action="<?php echo e(route('location.update', $location->id)); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <?php echo method_field('PUT'); ?>
          
          <div class="mb-3">
            <label for="location_name" class="form-label text-xs font-weight-bold text-uppercase">Location Name</label>
            <input type="text" class="form-control <?php $__errorArgs = ['location_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="location_name" name="location_name" value="<?php echo e(old('location_name', $location->location_name)); ?>" placeholder="e.g. Gedung A" required>
            <?php $__errorArgs = ['location_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback text-xs"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="mb-3">
            <label for="max_motorcycle" class="form-label text-xs font-weight-bold text-uppercase">Max Motorcycle</label>
            <input type="number" class="form-control <?php $__errorArgs = ['max_motorcycle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="max_motorcycle" name="max_motorcycle" value="<?php echo e(old('max_motorcycle', $location->max_motorcycle)); ?>" min="0" required>
            <?php $__errorArgs = ['max_motorcycle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback text-xs"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="mb-3">
            <label for="max_car" class="form-label text-xs font-weight-bold text-uppercase">Max Car</label>
            <input type="number" class="form-control <?php $__errorArgs = ['max_car'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="max_car" name="max_car" value="<?php echo e(old('max_car', $location->max_car)); ?>" min="0" required>
            <?php $__errorArgs = ['max_car'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback text-xs"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="mb-4">
            <label for="max_other" class="form-label text-xs font-weight-bold text-uppercase">Max Truck/Dual/Other</label>
            <input type="number" class="form-control <?php $__errorArgs = ['max_other'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="max_other" name="max_other" value="<?php echo e(old('max_other', $location->max_other)); ?>" min="0" required>
            <?php $__errorArgs = ['max_other'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <div class="invalid-feedback text-xs"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="<?php echo e(route('location.index')); ?>" class="btn btn-outline-secondary btn-sm mb-0">CANCEL</a>
            <button type="submit" class="btn bg-gradient-primary btn-sm mb-0" style="background-image: linear-gradient(310deg, #d63384 0%, #a1005c 100%);">SAVE LOCATION</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Master_blank_Parkir\parkir\resources\views/location/edit.blade.php ENDPATH**/ ?>