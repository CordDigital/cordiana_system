<?php echo e(Form::open(array('url' => 'leads'))); ?>

<div class="modal-body">
    
    <?php
        $plan= \App\Models\Utility::getChatGPTSettings();
    ?>
    <?php if($plan->chatgpt == 1): ?>
    <div class="text-end">
        <a href="#" data-size="md" class="btn  btn-primary btn-icon btn-sm" data-ajax-popup-over="true" data-url="<?php echo e(route('generate',['lead'])); ?>"
           data-bs-placement="top" data-title="<?php echo e(__('Generate content with AI')); ?>">
            <i class="fas fa-robot"></i> <span><?php echo e(__('Generate with AI')); ?></span>
        </a>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-6 form-group">
            <?php echo e(Form::label('subject', __('company name'),['class'=>'form-label'])); ?>

            <?php echo e(Form::text('subject', null, array('class' => 'form-control','required'=>'required' , 'placeholder'=>__('Enter Subject')))); ?>

        </div>
        <div class="col-6 form-group">
            <?php echo e(Form::label('user_id', __('User'),['class'=>'form-label'])); ?>

            <?php echo e(Form::select('user_id', $users,null, array('class' => 'form-control select','required'=>'required'))); ?>

            <?php if(count($users) == 1): ?>
                <div class="text-muted text-xs">
                    <?php echo e(__('Please create new users')); ?> <a href="<?php echo e(route('users.index')); ?>"><?php echo e(__('here')); ?></a>.
                </div>
            <?php endif; ?>
        </div>
        <div class="col-6 form-group">
            <?php echo e(Form::label('name', __('Name'),['class'=>'form-label'])); ?>

            <?php echo e(Form::text('name', null, array('class' => 'form-control','required'=>'required' , 'placeholder' => __('Enter Name')))); ?>

        </div>
        <div class="col-6 form-group">
            <?php echo e(Form::label('email', __('Email'),['class'=>'form-label'])); ?>

            <?php echo e(Form::text('email', null, array('class' => 'form-control','required'=>'required' , 'placeholder' => __('Enter email')))); ?>

        </div>
       <div class="col-6 form-group">
    <?php echo e(Form::label('phone', __('Phone'), ['class' => 'form-label'])); ?>


    <div class="input-group">
        
        <select id="phone_code" name="phone_code" class="form-select" style="max-width: 100px;">
            <?php $__currentLoopData = phone_country_codes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($code); ?>"><?php echo e($code); ?> <?php echo e($country); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        
        <?php echo e(Form::text('phone', null, [
            'class' => 'form-control',
            'id' => 'phone_display',
            'required' => 'required',
            'placeholder' => __('Enter Phone')
        ])); ?>

    </div>
</div>


        <div class="col-6 form-group">
    <?php echo e(Form::label('country', __('Country'), ['class'=>'form-label'])); ?>

    <?php echo e(Form::select('country', phone_country_codes(), null, [
        'class' => 'form-control select2',
        'placeholder' => __('Select Country'),
        'required' => 'required'
    ])); ?>

</div>

        <div class="col-6 form-group">
            <?php echo e(Form::label('date', __('Date'),['class'=>'form-label'])); ?>

            <?php echo e(Form::date('date', null, array('class' => 'form-control','required'=>'required' , 'placeholder' => __('Enter Date'), 'pattern' => "\d{4}-\d{2}-\d{2}"))); ?>

        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" value="<?php echo e(__('Cancel')); ?>" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="<?php echo e(__('Create')); ?>" class="btn  btn-primary">
</div>

<?php echo e(Form::close()); ?><?php /**PATH /home/cordiana/public_html/resources/views/leads/create.blade.php ENDPATH**/ ?>