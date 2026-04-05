@extends('layouts.admin')
@section('page-title')
    {{__('Manage Domains and Servers')}}
@endsection

@push('css-page')
    <link rel="stylesheet" href="{{asset('css/summernote/summernote-bs4.css')}}">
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
@endpush
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item">{{__('Domains And Servers')}}</li>
@endsection
@section('action-btn')
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">{{__('Domains & Servers Management')}}</h4>
                    <div class="card-title-desc">
                        <a href="{{ route('domains.create') }}" class="btn btn-primary"><i
                                    class="ti ti-plus"></i> {{__('Add Domain')}}</a>
                    </div>
                </div>
                <div class="card-body table-border-style">
                    <div class="table-responsive ">
                        <table id="lead-table" class="table datatable">
                            <thead>
                            <tr>
                                <th>{{__('Client Name')}}</th>
                                <th>{{__('Domain Name')}}</th>
                                <th>{{__('Domain Ownership')}}</th>
                                <th>{{__('Domain Start Date')}}</th>
                                <th>{{__('Domain Expiration Date')}}</th>
                                <th>{{__('Domain Amount')}}</th>
                                <th>{{__('Server Ownership')}}</th>
                                <th>{{__('Server Expiration Date')}}</th>
                                <th>{{__('Server Amount')}}</th>
                                <th>{{__('Actions')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($domains_servers as $domain_server)
                                <tr @if($domain_server->domain_ownership == 'no' || $domain_server->domain_ownership == 'No') style='opacity: 0.3' @endif>
                                    <td>{{ $domain_server->client?->name }}</td>
                                    <td>{{ $domain_server->name }}</td>
                                    <td>{{ $domain_server->domain_ownership }}</td>
                                    <td>{{ $domain_server->start_date }}</td>
                                    <td>{{ $domain_server->expiration_date }}</td>
                                    <td>{{ $domain_server->domain_amount }}</td>
                                    <td>{{ $domain_server->server_ownership }}</td>
                                    <td>{{ $domain_server->server_expiration }}</td>
                                    <td>{{ $domain_server->server_amount }}</td>
                                    <td>
                                        <div class="action-btn bg-warning ms-2">
                                            <a href="{{ route('domains.edit', $domain_server->id) }}"
                                               class=" btn btn-sm bs-pass-para">
                                                <i class="ti ti-pencil text-white"></i>
                                            </a>
                                        </div>
                                        <div class="action-btn bg-info ms-2">
                                            <a href="{{ route('domains.show', $domain_server->id) }}"
                                               class="mx-3 btn btn-sm d-inline-flex align-items-center"
                                               data-size="xl">
                                                <i class="ti ti-eye text-white"></i>
                                            </a>
                                        </div>
                                        <div class="action-btn bg-danger ms-2">
                                            {!! Form::open(['method' => 'DELETE', 'route' => ['domains.destroy', $domain_server->id],'id'=>'delete-form-'.$domain_server->id]) !!}
                                            <a href="#" class=" btn btn-sm  bs-pass-para"
                                               data-bs-toggle="tooltip" title="{{__('Delete')}}">
                                                <i class="ti ti-trash text-white"></i>
                                            </a>
                                        </div>
                                        {!! Form::close() !!}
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

