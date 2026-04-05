@extends('layouts.admin')

@section('page-title')
    {{$domain->name}} - {{ __('Domain Details') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{__('Dashboard')}}</a></li>
    <li class="breadcrumb-item active">{{$domain->name}}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="ti ti-globe text-primary"></i> {{__('Domain Information')}}</h5>
                    <form method="POST" action="{{ route('domains.renew', $domain->id) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">
                            <i class="ti ti-refresh"></i> {{__('Renew Domain')}}
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <x-info-card icon="ti-globe" title="Domain Name" :value="$domain->name" color="primary" />
                        </div>
                        <div class="col-md-2">
                            <x-info-card icon="ti-user" title="Domain Ownership" :value="$domain->domain_ownership" color="info" />
                        </div>
                        <div class="col-md-2">
                            <x-info-card icon="ti-calendar" title="Start Date" :value="$domain->start_date" color="warning" />
                        </div>
                        <div class="col-md-2">
                            <x-info-card icon="ti-alarm" title="Expiration Date" :value="$domain->expiration_date" color="{{ $domain->expiration_date < now() ? 'danger' : 'success' }}" />
                        </div>
                        <div class="col-md-2">
                            <x-info-card icon="ti-package" title="Domain Amount" :value="\Auth::user()->priceFormat($domain->domain_amount)" color="success" />
                        </div>
                    </div>

                    <div class="progress mt-4">
                        <div class="progress-bar bg-{{ $domain->expiration_date < now() ? 'danger' : 'info' }}" role="progressbar"
                             style="width: {{ $domain->expiration_date < now() ? '100' : now()->diffInDays($domain->expiration_date) / 30 * 100 }}%;height: 20px"
                             aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                            {{ $domain->expiration_date < now() ? __('Expired') : now()->diffInDays($domain->expiration_date).' Days Left' }}
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3">{{__('Renew Domain')}}</h5>
                    <form method="POST" action="{{ route('domains.renew', $domain->id) }}">
                        @csrf
                        <div class="form-group">
                            <label>{{__('Renewal Period (Months)')}}</label>
                            <input type="number" name="renewal_period" class="form-control" min="1" required>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">
                            <i class="ti ti-refresh"></i> {{__('Renew Now')}}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Server Information --}}
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5><i class="ti ti-server text-info"></i> {{__('Server Information')}}</h5>
                    <form method="POST" action="{{ route('domains.renew.server', $domain->id) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">
                            <i class="ti ti-refresh"></i> {{__('Renew Server')}}
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <x-info-card icon="ti-user" title="Server Ownership" :value="$domain->server_ownership" color="info" />
                        </div>
                        <div class="col-md-3">
                            <x-info-card icon="ti-alarm" title="Server Expiration" :value="$domain->server_expiration" color="{{ $domain->server_expiration < now() ? 'danger' : 'success' }}" />
                        </div>
                        <div class="col-md-3">
                            <x-info-card icon="ti-package" title="Server Amount" :value="\Auth::user()->priceFormat($domain->server_amount)" color="success" />
                        </div>
                    </div>

                    <div class="progress mt-4">
                        <div class="progress-bar bg-{{ $domain->server_expiration < now() ? 'danger' : 'info' }}" role="progressbar"
                             style="width: {{ $domain->server_expiration < now() ? '100' : now()->diffInDays($domain->server_expiration) / 30 * 100 }}%;height: 20px"
                             aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                            {{ $domain->server_expiration < now() ? __('Expired') : now()->diffInDays($domain->server_expiration).' Days Left' }}
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3">{{__('Renew Server')}}</h5>
                    <form method="POST" action="{{ route('domains.renew.server', $domain->id) }}">
                        @csrf
                        <div class="form-group">
                            <label>{{__('Renewal Period (Months)')}}</label>
                            <input type="number" name="renewal_period" class="form-control" min="1" required>
                        </div>
                        <button type="submit" class="btn btn-success mt-3">
                            <i class="ti ti-refresh"></i> {{__('Renew Now')}}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
