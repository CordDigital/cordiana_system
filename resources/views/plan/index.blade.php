@extends('layouts.admin')
@php
    $dir = asset(Storage::url('uploads/plan'));
@endphp
@section('page-title')
    {{ __('Manage Plan') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Plan') }}</li>
@endsection
@section('action-btn')
    <div class="float-end">
        @can('create plan')
            @if (isset($admin_payment_setting) && !empty($admin_payment_setting))
                @if (
                    $admin_payment_setting['is_manually_payment_enabled'] == 'on' ||
                        $admin_payment_setting['is_bank_transfer_enabled'] == 'on' ||
                        $admin_payment_setting['is_stripe_enabled'] == 'on' ||
                        $admin_payment_setting['is_paypal_enabled'] == 'on' ||
                        $admin_payment_setting['is_paystack_enabled'] == 'on' ||
                        $admin_payment_setting['is_flutterwave_enabled'] == 'on' ||
                        $admin_payment_setting['is_razorpay_enabled'] == 'on' ||
                        $admin_payment_setting['is_mercado_enabled'] == 'on' ||
                        $admin_payment_setting['is_paytm_enabled'] == 'on' ||
                        $admin_payment_setting['is_mollie_enabled'] == 'on' ||
                        $admin_payment_setting['is_skrill_enabled'] == 'on' ||
                        $admin_payment_setting['is_coingate_enabled'] == 'on' ||
                        $admin_payment_setting['is_paymentwall_enabled'] == 'on' ||
                        $admin_payment_setting['is_toyyibpay_enabled'] == 'on' ||
                        $admin_payment_setting['is_payfast_enabled'] == 'on' ||
                        $admin_payment_setting['is_iyzipay_enabled'] == 'on' ||
                        $admin_payment_setting['is_sspay_enabled'] == 'on' ||
                        $admin_payment_setting['is_paytab_enabled'] == 'on' ||
                        $admin_payment_setting['is_benefit_enabled'] == 'on' ||
                        $admin_payment_setting['is_cashfree_enabled'] == 'on' ||
                        $admin_payment_setting['is_aamarpay_enabled'] == 'on' ||
                        $admin_payment_setting['is_paytr_enabled'] == 'on' ||
                        $admin_payment_setting['is_yookassa_enabled'] == 'on')
                    <a href="#" data-size="lg" data-url="{{ route('plans.create') }}" data-ajax-popup="true"
                        data-bs-toggle="tooltip" title="{{ __('Create') }}" data-title="{{ __('Create New Plan') }}"
                        class="btn btn-sm btn-primary">
                        <i class="ti ti-plus"></i>
                    </a>
                @endif
            @endif
        @endcan
    </div>
@endsection

@section('content')
    <div class="row">
        <ul class="nav nav-tabs mb-3" id="categoryTabs" role="tablist">
            @foreach($plans as $category => $subCats)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                            id="tab-{{ \Str::slug($category) }}-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#tab-{{ \Str::slug($category) }}"
                            type="button" role="tab">
                        {{ $category }}
                    </button>
                </li>
            @endforeach
        </ul>
        <div class="tab-content" id="categoryTabContent">
            @foreach($plans as $category => $subCats)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                     id="tab-{{ \Str::slug($category) }}" role="tabpanel">

                    {{-- Sub-category Tabs --}}
                    <ul class="nav nav-pills mb-3" id="subcatTabs-{{ \Str::slug($category) }}" role="tablist">
                        @foreach($subCats as $subCat => $plans)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                        id="subtab-{{ \Str::slug($category . '-' . $subCat) }}-tab"
                                        data-bs-toggle="pill"
                                        data-bs-target="#subtab-{{ \Str::slug($category . '-' . $subCat) }}"
                                        type="button" role="tab">
                                    {{ $subCat }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content">
                        @foreach($subCats as $subCat => $plans)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                 id="subtab-{{ \Str::slug($category . '-' . $subCat) }}" role="tabpanel">

                                <div class="row">
                                    @foreach ($plans as $plan)
                                        <div class="col-md-3">
                                            {{-- DROP YOUR EXISTING PLAN CARD HERE --}}
                                            @include('partials.plan_card', ['plan' => $plan])
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach
        </div>


    </div>
@endsection

@push('script-page')
    <script>
        $(document).on('change', '#trial', function() {
            if ($(this).is(':checked')) {
                $('.plan_div').removeClass('d-none');
                $('#trial_days').attr("required", true);

            } else {
                $('.plan_div').addClass('d-none');
                $('#trial_days').removeAttr("required");
            }
        });
    </script>

    <script>
        $(document).on("click", ".is_disable", function() {

        var id = $(this).attr('data-id');
        var is_disable = ($(this).is(':checked')) ? $(this).val() : 0;

        $.ajax({
            url: '{{ route('plan.disable') }}',
            type: 'POST',
            data: {
                "is_disable": is_disable,
                "id": id,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                if (data.success) {
                    show_toastr('success', data.success);
                } else {
                    show_toastr('error', data.error);

                }

            }
        });
    });
</script>
@endpush
