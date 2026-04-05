{{ Form::model($lead, array('route' => array('leads.update', $lead->id), 'method' => 'PUT')) }}
<div class="modal-body">
    {{-- start for ai module--}}
    @php
        $plan= \App\Models\Utility::getChatGPTSettings();
    @endphp
    @if($plan->chatgpt == 1)
        <div class="text-end">
            <a href="#" data-size="md" class="btn  btn-primary btn-icon btn-sm" data-ajax-popup-over="true"
               data-url="{{ route('generate',['lead']) }}"
               data-bs-placement="top" data-title="{{ __('Generate content with AI') }}">
                <i class="fas fa-robot"></i> <span>{{__('Generate with AI')}}</span>
            </a>
        </div>
    @endif
    {{-- end for ai module--}}
    <div class="row">
        <div class="col-6 form-group">
            {{ Form::label('subject', __('Subject'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::text('subject', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('user_id', __('User'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::select('user_id', $users,null, array('class' => 'form-control select','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('name', __('Name'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::text('name', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('email', __('Email'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::email('email', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('phone', __('Phone'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::text('phone', null, array('class' => 'form-control','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            <!-- Add Phone Numbers -->
            {{ Form::label('phone', __('Additional Phones'),['class'=>'form-label']) }}
            <div id="phoneNumbersContainer" class="form-group">
                @if(old('phone_numbers') || $lead->phone_numbers)
                    @php
                        $phoneNumbers = old('phone_numbers') ?? json_decode($lead->phone_numbers, true);
                    @endphp
                    @foreach($phoneNumbers as $phone)
                        <div class="row align-items-center mb-2 phone-number-item">
                            <div class="col-9">
                                <input type="text" name="phone_numbers[]" value="{{ $phone }}"
                                       placeholder="Enter phone number" class="form-control"/>
                            </div>
                            <div class="col-3 text-end">
                                <button type="button" class="btn btn-danger remove-phone-btn">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="row align-items-center mb-2 phone-number-item">
                        <div class="col-9">
                            <input type="text" name="phone_numbers[]" placeholder="Enter phone number"
                                   class="form-control"/>
                        </div>
                        <div class="col-3 text-end">
                            <button type="button" class="btn btn-danger remove-phone-btn">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Add Button -->
            <div class="text-start mt-3">
                <button type="button" id="addPhoneNumberBtn" class="btn btn-primary">
                    <i class="fa fa-plus"></i>  </button>
            </div>
        </div>
        <div class="col-6 form-group">
            {{ Form::label('social_links', __('Links'),['class'=>'form-label']) }}
            <div id="socialLinksContainer" class="form-group">
                @if(old('social_links') || $lead->social_links)
                    @php
                        $socialLinks = old('social_links') ?? json_decode($lead->social_links, true);
                    @endphp
                    @foreach($socialLinks as $link)
                        <div class="row align-items-center mb-2 social-link-item">
                            <div class="col-9">
                                <input type="url" name="social_links[]" value="{{ $link }}"
                                       placeholder="Enter social link (e.g., https://example.com)" class="form-control"/>
                            </div>
                            <div class="col-3 text-end">
                                <button type="button" class="btn btn-danger remove-social-btn">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="row align-items-center mb-2 social-link-item">
                        <div class="col-9">
                            <input type="url" name="social_links[]" placeholder="Enter social link (e.g., https://example.com)"
                                   class="form-control"/>
                        </div>
                        <div class="col-3 text-end">
                            <button type="button" class="btn btn-danger remove-social-btn">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Add Button -->
            <div class="text-start mt-3">
                <button type="button" id="addSocialLinkBtn" class="btn btn-primary">
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </div>
        <div class="col-6 form-group">
            {{ Form::label('country', __('Country'),['class'=>'form-label']) }}
            {{ Form::text('country', $lead->crcountryeated_at, array('class' => 'form-control', 'placeholder' => __('Enter Country'))) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('pipeline_id', __('Pipeline'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::select('pipeline_id', $pipelines,null, array('class' => 'form-control select','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('stage_id', __('Stage'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::select('stage_id', [''=>__('Select Stage')],null, array('class' => 'form-control select','required'=>'required')) }}
        </div>
        <div class="col-6 form-group">
            {{ Form::label('date', __('Date'),['class'=>'form-label']) }}
            {{ Form::date('date', $lead->created_at, array('class' => 'form-control','required'=>'required' , 'placeholder' => __('Enter Date'))) }}
        </div>
        <div class="col-12 form-group">
            {{ Form::label('sources', __('Sources'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::select('sources[]', $sources,null, array('class' => 'form-control select2','id'=>'choices-multiple2','multiple'=>'')) }}
        </div>
        <div class="col-12 form-group">
            {{ Form::label('products', __('Products'),['class'=>'form-label']) }}<span class="text-danger">*</span>
            {{ Form::select('products[]', $products,null, array('class' => 'form-control select2','id'=>'choices-multiple1','multiple'=>'')) }}
        </div>

        <div class="col-12 form-group">
            {{ Form::label('rejection_reason', __('Rejection Reason'),['class'=>'form-label']) }}
            <select class="form-select" name="rejection_reason"
                    id="rejection_reason">
                <option value="">{{__('Select Rejection Reason')}}</option>
                <option value="Not Interested"
                        @if($lead->rejection_reason == 'Not Interested') selected @endif>{{__('Not Interested')}}</option>
                <option value="Inquiry"
                        @if($lead->rejection_reason == 'Inquiry') selected @endif>{{__('Inquiry')}}</option>
                <option value="Out Of Scope"
                        @if($lead->rejection_reason == 'Out Of Scope') selected @endif>{{__('Out Of Scope')}}</option>
                <option value="Price Issue"
                        @if($lead->rejection_reason == 'Price Issue') selected @endif>{{__('Price Issue')}}</option>
                <option value="Others"
                        @if($lead->rejection_reason == 'Others') selected @endif>{{__('Others')}}</option>
            </select>
        </div>
        <div class="col-12 form-group">
            {{ Form::label('notes', __('Notes'),['class'=>'form-label']) }}
            {{ Form::textarea('notes',null, array('class' => 'summernote-simple')) }}
        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{__('Update')}}" class="btn  btn-primary">
</div>

{{Form::close()}}


<script>
    var stage_id = '{{$lead->stage_id}}';

    $(document).ready(function () {
        var pipeline_id = $('[name=pipeline_id]').val();
        getStages(pipeline_id);
    });

    $(document).on("change", "#commonModal select[name=pipeline_id]", function () {
        var currVal = $(this).val();
        console.log('current val ', currVal);
        getStages(currVal);
    });

    function getStages(id) {
        $.ajax({
            url: '{{route('leads.json')}}',
            data: {pipeline_id: id, _token: $('meta[name="csrf-token"]').attr('content')},
            type: 'POST',
            success: function (data) {
                var stage_cnt = Object.keys(data).length;
                $("#stage_id").empty();
                if (stage_cnt > 0) {
                    $.each(data, function (key, data1) {
                        var select = '';
                        if (key == '{{ $lead->stage_id }}') {
                            select = 'selected';
                        }
                        $("#stage_id").append('<option value="' + key + '" ' + select + '>' + data1 + '</option>');
                    });
                }
                $("#stage_id").val(stage_id);
                $('#stage_id').select2({
                    placeholder: "{{__('Select Stage')}}"
                });
            }
        })
    }
</script>
<!-- JavaScript -->
<script>
    document.getElementById('addPhoneNumberBtn').addEventListener('click', function () {
        const container = document.getElementById('phoneNumbersContainer');
        const newPhoneDiv = document.createElement('div');
        newPhoneDiv.className = 'row align-items-center mb-2 phone-number-item';
        newPhoneDiv.innerHTML = `
            <div class="col-9">
                <input type="text" name="phone_numbers[]" placeholder="Enter phone number" class="form-control" />
            </div>
            <div class="col-3 text-end">
                <button type="button" class="btn btn-danger remove-phone-btn">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newPhoneDiv);
    });

    document.getElementById('phoneNumbersContainer').addEventListener('click', function (e) {
        if (e.target.closest('.remove-phone-btn')) {
            e.target.closest('.phone-number-item').remove();
        }
    });
</script>
<!-- JavaScript -->
<script>
    document.getElementById('addSocialLinkBtn').addEventListener('click', function () {
        const container = document.getElementById('socialLinksContainer');
        const newSocialDiv = document.createElement('div');
        newSocialDiv.className = 'row align-items-center mb-2 social-link-item';
        newSocialDiv.innerHTML = `
            <div class="col-9">
                <input type="url" name="social_links[]" placeholder="Enter social link (e.g., https://example.com)" class="form-control" />
            </div>
            <div class="col-3 text-end">
                <button type="button" class="btn btn-danger remove-social-btn">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newSocialDiv);
    });

    document.getElementById('socialLinksContainer').addEventListener('click', function (e) {
        if (e.target.closest('.remove-social-btn')) {
            e.target.closest('.social-link-item').remove();
        }
    });
</script>