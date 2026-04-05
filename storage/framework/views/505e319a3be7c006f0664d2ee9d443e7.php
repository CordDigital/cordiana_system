

<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Edit Domain')); ?> - <?php echo e($domain->name); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item"><a href="<?php echo e(route('domains.show', $domain->id)); ?>"><?php echo e($domain->name); ?></a></li>
    <li class="breadcrumb-item active"><?php echo e(__('Edit')); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="ti ti-pencil text-primary"></i> <?php echo e(__('Edit Domain Information')); ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('domains.update', $domain->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Domain Name')); ?></label>
                                <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $domain->name)); ?>" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Domain\'s Client')); ?></label>
                                <select name="client_id" class="form-control" >
                                    <option value=""><?php echo e(__('Select Client')); ?></option>
                                    <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($client->id); ?>" <?php echo e(old('client_id') == $client->id ?'selected' : ''); ?>>
                                            <?php echo e($client->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Domain Ownership')); ?></label>
                                <div class="form-check me-3">
                                    <select name="domain_ownership" class="form-control">
                                        <option value="Yes" <?php echo e(old('domain_ownership', $domain->domain_ownership) == 'Yes' ? 'selected' : ''); ?>>
                                            <?php echo e(__('Yes')); ?>

                                        </option>
                                        <option value="No" <?php echo e(old('domain_ownership', $domain->domain_ownership) == 'No' ? 'selected' : ''); ?>>
                                            <?php echo e(__('No')); ?>

                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Domain Amount')); ?></label>
                                <input type="number" name="domain_amount" class="form-control" value="<?php echo e(old('domain_amount', $domain->domain_amount)); ?>" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label"><?php echo e(__('Start Date')); ?></label>
                                <input type="date" name="start_date" class="form-control" value="<?php echo e(old('start_date', $domain->start_date)); ?>" >
                            </div>

                            <div class="col-md-3">
                                <label class="form-label"><?php echo e(__('Expiration Date')); ?></label>
                                <input type="date" name="expiration_date" class="form-control" value="<?php echo e(old('expiration_date', $domain->expiration_date)); ?>" required>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="ti ti-server text-info"></i> <?php echo e(__('Edit Server Information')); ?></h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Server Ownership')); ?></label>
                                <div class="form-check me-3">
                                    <select name="server_ownership" class="form-control">
                                        <option value="Yes" <?php echo e(old('domain_ownership', $domain->domain_ownership) == 'Yes' ? 'selected' : ''); ?>>
                                            <?php echo e(__('Yes')); ?>

                                        </option>
                                        <option value="No" <?php echo e(old('domain_ownership', $domain->domain_ownership) == 'No' ? 'selected' : ''); ?>>
                                            <?php echo e(__('No')); ?>

                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Server Amount')); ?></label>
                                <input type="number" name="server_amount" class="form-control" value="<?php echo e(old('server_amount', $domain->server_amount)); ?>" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label"><?php echo e(__('Server Expiration Date')); ?></label>
                                <input type="date" name="server_expiration" class="form-control" value="<?php echo e(old('server_expiration', $domain->server_expiration)); ?>" required>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="<?php echo e(route('domains.show', $domain->id)); ?>" class="btn btn-secondary">
                                <i class="ti ti-arrow-left"></i> <?php echo e(__('Cancel')); ?>

                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="ti ti-check"></i> <?php echo e(__('Save Changes')); ?>

                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/cordiana/public_html/resources/views/domains/edit.blade.php ENDPATH**/ ?>