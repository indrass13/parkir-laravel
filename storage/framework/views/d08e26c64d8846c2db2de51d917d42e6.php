<?php $__env->startSection('title', 'Add Vehicle Type'); ?>
<?php $__env->startSection('page_title', 'Vehicle Type'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
  <div class="col-lg-8 col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <h6>Vehicle Type <span class="text-primary">Input Form</span></h6>
      </div>
      <div class="card-body">
        <form action="<?php echo e(route('vehicle-type.store')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          
          <div class="mb-3">
            <label for="jenis" class="form-label text-xs font-weight-bold text-uppercase">Vehicle Type</label>
            <select class="form-control <?php $__errorArgs = ['jenis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="jenis" name="jenis" required>
              <option value="">-- Select Type --</option>
              <option value="motorcycle" <?php echo e(old('jenis') == 'motorcycle' ? 'selected' : ''); ?>>Motorcycle</option>
              <option value="car" <?php echo e(old('jenis') == 'car' ? 'selected' : ''); ?>>Car</option>
              <option value="other" <?php echo e(old('jenis') == 'other' ? 'selected' : ''); ?>>Other</option>
            </select>
            <?php $__errorArgs = ['jenis'];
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
            <label for="perjam_pertama" class="form-label text-xs font-weight-bold text-uppercase">First Hour Charges</label>
            <input type="number" class="form-control <?php $__errorArgs = ['perjam_pertama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="perjam_pertama" name="perjam_pertama" value="<?php echo e(old('perjam_pertama', 0)); ?>" min="0" required>
            <?php $__errorArgs = ['perjam_pertama'];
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
            <label for="perjam_berikutnya" class="form-label text-xs font-weight-bold text-uppercase">Next Hourly Charges</label>
            <input type="number" class="form-control <?php $__errorArgs = ['perjam_berikutnya'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="perjam_berikutnya" name="perjam_berikutnya" value="<?php echo e(old('perjam_berikutnya', 0)); ?>" min="0" required>
            <?php $__errorArgs = ['perjam_berikutnya'];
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
            <label for="max_perhari" class="form-label text-xs font-weight-bold text-uppercase">Max Cost Per Day</label>
            <input type="number" class="form-control <?php $__errorArgs = ['max_perhari'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="max_perhari" name="max_perhari" value="<?php echo e(old('max_perhari', 0)); ?>" min="0" required>
            <?php $__errorArgs = ['max_perhari'];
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
            <a href="<?php echo e(route('vehicle-type.index')); ?>" class="btn btn-outline-secondary btn-sm mb-0">CANCEL</a>
            <button type="submit" class="btn bg-gradient-primary btn-sm mb-0" style="background-image: linear-gradient(310deg, #d63384 0%, #a1005c 100%);">SAVE VEHICLE TYPE</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Master_blank_Parkir\parkir\resources\views/vehicle_type/create.blade.php ENDPATH**/ ?>