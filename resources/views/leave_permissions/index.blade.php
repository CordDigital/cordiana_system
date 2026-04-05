@extends('layouts.admin')

@section('page-title')
    {{__('Manage Leave')}}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Manage Leave Permission')}}</li>
@endsection

@section('action-btn')
    <div class="float-end">
        @can('create leave')
            <a href="#" data-size="lg" data-url="{{ route('leave_permission.create') }}" data-ajax-popup="true" data-bs-toggle="tooltip" title="{{__('Create')}}" data-title="{{__('Create Leave')}}" class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i>
            </a>
        @endcan
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table datatable">
                            <thead>
                            <tr>
                                @if(\Auth::user()->type!='Employee')
                                    <th>{{__('Employee')}}</th>
                                @endif
                                <th>{{__('Used Hours')}}</th>
                                <th>{{__('Remaining Hours')}}</th>
                                <th>{{__('Month')}}</th>
                                <th width="200px">{{__('Action')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($leave_permissions as $leave)
                                <tr>
                                    @if(\Auth::user()->type!='Employee')
                                        <td>{{ !empty($leave->employee) ? $leave->employee->name : '-'}}</td>
                                    @endif
                                    <td>{{ $leave->used_hours }}</td>
                                    <td>{{ $leave->remaining_hours }}</td>
                                    <td>{{ $leave->month }}</td>
                                    <td>
                                        <form action="{{ route('leave_permission.update', $leave->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                <input type="hidden" name="employee_id" value="{{ $leave->employee_id }}">
                                                <input type="number" class="form-control w-75" name="used_hours" step="0.5" min="0.5" max="{{ $leave->remaining_hours }}" required>
                                                <button type="submit" class="btn btn-sm btn-primary  w-25"><i class="fas fa-pencil-alt"></i></button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script-page')
    <script>
        $(document).on('change', '#employee_id', function () {
            var employee_id = $(this).val();

            $.ajax({
                url: '{{route('leave.jsoncount')}}',
                type: 'POST',
                data: {
                    "employee_id": employee_id, "_token": "{{ csrf_token() }}",
                },
                success: function (data) {

                }
            });
        });

    </script>
@endpush
