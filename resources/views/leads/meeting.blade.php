@if(isset($meeting))
    {{ Form::model($meeting, array('route' => array('leads.meeting.update', $lead->id, $meeting->id), 'method' => 'PUT')) }}
@else
    {{ Form::open(array('route' => ['leads.meeting.store',$lead->id])) }}
@endif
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
        <div class="col-12 form-group">
            {{ Form::label('time', __('Time'),['class'=>'form-label']) }} <small
                    class="font-weight-bold">{{ __(' (Format h:m:s i.e 00:35:20 means 35 Minutes and 20 Sec)') }}</small>
            @if(isset($meeting))
                {{ Form::datetimeLocal('time', null, array('class' => 'form-control' , 'disabled' => 'true')) }}
            @else
                {{ Form::datetimeLocal('time', null, array('class' => 'form-control' )) }}
            @endif
        </div>
        <div class="col-12 form-group">
            {{ Form::label('user_id', __('Assignee'),['class'=>'form-label']) }}
            @if(isset($meeting))
                <select name="user_id" id="user_id" class="form-control " required disabled>
                    @foreach($users as $user)
                        <option value="{{ $user->getLeadUser->id }}"
                                @if(isset($meeting->user_id) && $meeting->user_id == $user->getLeadUser->id) selected @endif>{{ $user->getLeadUser->name }}</option>
                    @endforeach
                </select>
            @else
                <select name="user_id" id="user_id" class="form-control " required>
                    @foreach($users as $user)
                        <option value="{{ $user->getLeadUser->id }}"
                                @if(isset($meeting->user_id) && $meeting->user_id == $user->getLeadUser->id) selected @endif>{{ $user->getLeadUser->name }}</option>
                    @endforeach
                </select>
            @endif
        </div>
        <div class="col-12 form-group">
            {{ Form::label('description', __('Description'),['class'=>'form-label']) }}
            {{ Form::textarea('description', null, array('class' => 'form-control', 'rows' => '4')) }}
        </div>
        <div class="col-12 form-group">
            {{ Form::label('meeting_result', __('Meeting Result'),['class'=>'form-label']) }}
            {{ Form::textarea('meeting_result', null, array('class' => 'summernote-simple','id'=>'summernote', 'rows' => '2')) }}

        </div>
    </div>
</div>
<div class="modal-footer">
    <input type="button" value="{{__('Cancel')}}" class="btn  btn-light" data-bs-dismiss="modal">
    @if(isset($meeting))
        <input type="submit" value="{{__('Update')}}" class="btn  btn-primary">
    @else
        <input type="submit" value="{{__('Add')}}" class="btn  btn-primary">
    @endif
</div>
{{Form::close()}}

