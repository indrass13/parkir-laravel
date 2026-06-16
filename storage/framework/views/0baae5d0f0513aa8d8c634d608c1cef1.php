<?php $__env->startSection('title', 'Vehicle Type'); ?>
<?php $__env->startSection('page_title', 'Vehicle Type'); ?>

<?php $__env->startSection('header_actions'); ?>
<li class="nav-item d-flex align-items-center">
  <a href="<?php echo e(route('vehicle-type.create')); ?>" class="btn btn-sm bg-gradient-primary mb-0 me-3 d-flex align-items-center">
    <i class="fas fa-plus me-1"></i> ADD NEW VEHICLE TYPE
  </a>
</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6>Vehicle Type <span class="text-primary">Data Table</span></h6>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">No.</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Vehicle Type</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">First Hour Charges</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Next Hourly Charges</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Max Cost Per Day</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $vehicleTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                  <td class="align-middle text-center text-sm">
                    <span class="text-secondary text-xs font-weight-bold"><?php echo e($index + 1); ?></span>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="mb-0 text-sm"><?php echo e(ucfirst($type->jenis)); ?></h6>
                      </div>
                    </div>
                  </td>
                  <td class="align-middle text-center text-sm">
                    <span class="text-secondary text-xs font-weight-bold">Rp <?php echo e(number_format($type->perjam_pertama, 0, ',', '.')); ?></span>
                  </td>
                  <td class="align-middle text-center text-sm">
                    <span class="text-secondary text-xs font-weight-bold">Rp <?php echo e(number_format($type->perjam_berikutnya, 0, ',', '.')); ?></span>
                  </td>
                  <td class="align-middle text-center text-sm">
                    <span class="text-secondary text-xs font-weight-bold">Rp <?php echo e(number_format($type->max_perhari, 0, ',', '.')); ?></span>
                  </td>
                </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                  <td colspan="5" class="text-center py-4">
                    <span class="text-secondary text-xs font-weight-bold">No vehicle types configured.</span>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if(session('success')): ?>
<script>
  window.addEventListener('load', function() {
    Swal.fire({
      title: 'Good Job',
      text: "<?php echo e(session('success')); ?>",
      icon: 'success',
      confirmButtonText: 'OK',
      customClass: {
        confirmButton: 'btn bg-gradient-primary'
      },
      buttonsStyling: false
    });
  });
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Indra\Downloads\Master_blank_Parkir (2) (1)\Master_blank_Parkir\parkir\resources\views/vehicle_type/index.blade.php ENDPATH**/ ?>