{{ Form::model(isset($discussion) ? $discussion : $lead, [
    'route' => isset($discussion)
        ? ['leads.discussion.update', $lead->id, $discussion->id]
        : ['leads.discussion.store', $lead->id],
    'method' => isset($discussion) ? 'PUT' : 'POST'
]) }}
<div class="modal-body">
    <div class="row">
        <!-- Comment Field -->
        <div class="col-12 form-group">
            {{ Form::label('comment', __('Message'), ['class' => 'form-label']) }}
            {{ Form::textarea('comment', isset($discussion) ? $discussion->comment : null, ['class' => 'form-control']) }}
        </div>

        <!-- Quotation Checkbox -->
        <div class="col-12 form-group mt-3">
            <div class="form-check">
                {{ Form::checkbox('quotation', '1', isset($discussion) && $discussion->quotation == 1, [
                    'class' => 'form-check-input',
                    'id' => 'quotationCheckbox',
                    'onclick' => 'toggleDeliveryDate()'
                ]) }}
                {{ Form::label('quotationCheckbox', __('Include Quotation'), ['class' => 'form-check-label']) }}
            </div>
        </div>

        <!-- Delivery Date-Time Picker -->
        <div class="col-12 form-group mt-3" id="deliveryDateContainer" style="{{ isset($discussion) && $discussion->quotation == 1 ? '' : 'display: none;' }}">
            {{ Form::label('delivery_date', __('Delivery Date and Time'), ['class' => 'form-label']) }}
            {{ Form::datetimeLocal('delivery_date', isset($discussion) ? $discussion->delivery_date : null, ['class' => 'form-control']) }}
        </div>
    </div>
</div>

<div class="modal-footer">
    <input type="button" value="{{ __('Cancel') }}" class="btn btn-light" data-bs-dismiss="modal">
    <input type="submit" value="{{ isset($discussion) ? __('Update') : __('Add') }}" class="btn btn-primary">
</div>
{{ Form::close() }}

