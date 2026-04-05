@extends('layouts.admin')

@section('page-title')
    {{ __('Edit Domain') }} - {{$domain->name}}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('domains.show', $domain->id) }}">{{ $domain->name }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="ti ti-pencil text-primary"></i> {{ __('Edit Domain Information') }}</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('domains.update', $domain->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">{{ __('Domain Name') }}</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $domain->name) }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">{{ __('Domain\'s Client') }}</label>
                                <select name="client_id" class="form-control" >
                                    <option value="">{{ __('Select Client') }}</option>
                                    @foreach($clients as $client)
                                        <option value="{{$client->id}}" {{ old('client_id') == $client->id ?'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">{{ __('Domain Ownership') }}</label>
                                <div class="form-check me-3">
                                    <select name="domain_ownership" class="form-control">
                                        <option value="Yes" {{ old('domain_ownership', $domain->domain_ownership) == 'Yes' ? 'selected' : '' }}>
                                            {{ __('Yes') }}
                                        </option>
                                        <option value="No" {{ old('domain_ownership', $domain->domain_ownership) == 'No' ? 'selected' : '' }}>
                                            {{ __('No') }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">{{ __('Domain Amount') }}</label>
                                <input type="number" name="domain_amount" class="form-control" value="{{ old('domain_amount', $domain->domain_amount) }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">{{ __('Start Date') }}</label>
                                <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $domain->start_date) }}" >
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">{{ __('Expiration Date') }}</label>
                                <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date', $domain->expiration_date) }}" required>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3"><i class="ti ti-server text-info"></i> {{ __('Edit Server Information') }}</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">{{ __('Server Ownership') }}</label>
                                <div class="form-check me-3">
                                    <select name="server_ownership" class="form-control">
                                        <option value="Yes" {{ old('domain_ownership', $domain->domain_ownership) == 'Yes' ? 'selected' : '' }}>
                                            {{ __('Yes') }}
                                        </option>
                                        <option value="No" {{ old('domain_ownership', $domain->domain_ownership) == 'No' ? 'selected' : '' }}>
                                            {{ __('No') }}
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="col-md-4">
                                <label class="form-label">{{ __('Server Amount') }}</label>
                                <input type="number" name="server_amount" class="form-control" value="{{ old('server_amount', $domain->server_amount) }}" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">{{ __('Server Expiration Date') }}</label>
                                <input type="date" name="server_expiration" class="form-control" value="{{ old('server_expiration', $domain->server_expiration) }}" required>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="{{ route('domains.show', $domain->id) }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left"></i> {{ __('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="ti ti-check"></i> {{ __('Save Changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
