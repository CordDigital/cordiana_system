
<?php $__env->startSection('page-title'); ?>
    <?php echo e(__('Manage Domains and Servers')); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('css-page'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/summernote/summernote-bs4.css')); ?>">
    <style>
        span.relative.inline-flex.items-center.px-2.py-2.text-sm.font-medium.text-gray-500.bg-white.border.border-gray-300.cursor-default.rounded-l-md.leading-5 {
            display: none;
        }

        svg.w-5.h-5 {
            display: none;
        }

        .choices__list--dropdown {
            width: 200px !important;
        }
    </style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
    <li class="breadcrumb-item"><?php echo e(__('Domains And Servers')); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('action-btn'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title"><?php echo e(__('Domains & Servers Management')); ?></h4>
                    <div class="card-title-desc">
                        <a href="<?php echo e(route('domains.create')); ?>" class="btn btn-primary"><i
                                    class="ti ti-plus"></i> <?php echo e(__('Add Domain')); ?></a>
                    </div>
                </div>
                <div class="card-body table-border-style">
                    <div class="table-responsive ">
                        <table id="lead-table" class="table datatable">
                            <thead>
                            <tr>
                                <th><?php echo e(__('Client Name')); ?></th>
                                <th><?php echo e(__('Domain Name')); ?></th>
                                <th><?php echo e(__('Domain Ownership')); ?></th>
                                <th><?php echo e(__('Domain Start Date')); ?></th>
                                <th><?php echo e(__('Domain Expiration Date')); ?></th>
                                <th><?php echo e(__('Domain Amount')); ?></th>
                                <th><?php echo e(__('Server Ownership')); ?></th>
                                <th><?php echo e(__('Server Expiration Date')); ?></th>
                                <th><?php echo e(__('Server Amount')); ?></th>
                                <th><?php echo e(__('Actions')); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__currentLoopData = $domains_servers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domain_server): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr <?php if($domain_server->domain_ownership == 'no' || $domain_server->domain_ownership == 'No'): ?> style='opacity: 0.3' <?php endif; ?>>
                                    <td><?php echo e($domain_server->client?->name); ?></td>
                                    <td><?php echo e($domain_server->name); ?></td>
                                    <td><?php echo e($domain_server->domain_ownership); ?></td>
                                    <td><?php echo e($domain_server->start_date); ?></td>
                                    <td><?php echo e($domain_server->expiration_date); ?></td>
                                    <td><?php echo e($domain_server->domain_amount); ?></td>
                                    <td><?php echo e($domain_server->server_ownership); ?></td>
                                    <td><?php echo e($domain_server->server_expiration); ?></td>
                                    <td><?php echo e($domain_server->server_amount); ?></td>
                                    <td>
                                        <div class="action-btn bg-warning ms-2">
                                            <a href="<?php echo e(route('domains.edit', $domain_server->id)); ?>"
                                               class=" btn btn-sm bs-pass-para">
                                                <i class="ti ti-pencil text-white"></i>
                                            </a>
                                        </div>
                                        <div class="action-btn bg-info ms-2">
                                            <a href="<?php echo e(route('domains.show', $domain_server->id)); ?>"
                                               class="mx-3 btn btn-sm d-inline-flex align-items-center"
                                               data-size="xl">
                                                <i class="ti ti-eye text-white"></i>
                                            </a>
                                        </div>
                                        <div class="action-btn bg-danger ms-2">
                                            <?php echo Form::open(['method' => 'DELETE', 'route' => ['domains.destroy', $domain_server->id],'id'=>'delete-form-'.$domain_server->id]); ?>

                                            <a href="#" class=" btn btn-sm  bs-pass-para"
                                               data-bs-toggle="tooltip" title="<?php echo e(__('Delete')); ?>">
                                                <i class="ti ti-trash text-white"></i>
                                            </a>
                                        </div>
                                        <?php echo Form::close(); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/cordiana/public_html/resources/views/domains/list.blade.php ENDPATH**/ ?>