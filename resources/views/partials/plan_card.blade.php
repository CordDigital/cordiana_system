    <div class="card price-card price-1 wow animate__fadeInUp" data-wow-delay="0.2s"
         style="
                    visibility: visible;
                    animation-delay: 0.2s;
                    animation-name: fadeInUp;
                    ">
        <div class="card-body">
            <span class="price-badge bg-primary">{{ $plan->name }}</span>
            @if (\Auth::user()->type == 'company' && \Auth::user()->plan == $plan->id)
                <div class="d-flex flex-row-reverse m-0 p-0 active-tag">
                                 <span class=" align-items-right">
                                     <i class="f-10 lh-1 fas fa-circle text-primary"></i>
                                     <span class="ms-2">{{ __('Active') }}</span>
                                 </span>
                </div>
            @endif
            @if (\Auth::user()->type == 'super admin' && $plan->price > 0)
                <div class="d-flex flex-row-reverse m-0 p-0 active-tag">
                    <div class="form-check form-switch custom-switch-v1 float-end">
                        <input type="checkbox" name="plan_disable"
                               class="form-check-input input-primary is_disable" value="1"
                               data-id='{{ $plan->id }}'
                               data-name="{{ __('plan') }}"
                            {{ $plan->is_disable == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="plan_disable"></label>
                    </div>
                </div>
            @endif
            <h1 class="mb-4 f-w-600 ">
                {{ isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$' }}{{ number_format($plan->price) }}
                <small class="text-sm">/{{ __(\App\Models\Plan::$arrDuration[$plan->duration]) }}</small>
            </h1>
            <p class="mb-0">
                {{ __('Free Trial Days : ') . __($plan->trial_days ? $plan->trial_days : 0) }}<br/>
            </p>

            <div class="row ">
                <div class="col-6">
                    <ul class="list-unstyled my-5">
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->max_users == -1 ? __('Unlimited') : $plan->max_users }}
                            {{ __('Users') }}</li>
                        <li class="text-wrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->max_customers == -1 ? __('Unlimited') : $plan->max_customers }}
                            {{ __('Customers') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->max_venders == -1 ? __('Unlimited') : $plan->max_venders }}
                            {{ __('Vendors') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->max_clients == -1 ? __('Unlimited') : $plan->max_clients }}
                            {{ __('Clients') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->storage_limit == -1 ? __('Unlimited') : $plan->storage_limit . ' MB'}}
                            {{ __('Storage') }}</li>
                    </ul>
                </div>
                <div class="col-6">
                    <ul class="list-unstyled my-5">
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->account == 1 ? __('Enable') : __('Disable') }}
                            {{ __('Account') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->crm == 1 ? __('Enable') : __('Disable') }}
                            {{ __('CRM') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->hrm == 1 ? __('Enable') : __('Disable') }}
                            {{ __('HRM') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->project == 1 ? __('Enable') : __('Disable') }}
                            {{ __('Project') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->pos == 1 ? __('Enable') : __('Disable') }}
                            {{ __('POS') }}</li>
                        <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                    class="text-primary ti ti-circle-plus"></i></span>{{ $plan->chatgpt == 1 ? __('Enable') : __('Disable') }}
                            {{ __('Chat GPT') }}</li>

                    </ul>
                </div>
            </div>

            @if (\Auth::user()->type == 'super admin')
                <div class="row align-items-center">
                    <div class="col-3"></div>
                    <div class="col-2 me-3">
                        <a title="{{ __('Edit Plan') }}" href="#" class="btn btn-primary btn-icon m-1"
                           data-url="{{ route('plans.edit', $plan->id) }}" data-ajax-popup="true"
                           data-title="{{ __('Edit Plan') }}" data-size="lg" data-toggle="tooltip"
                           data-original-title="{{ __('Edit') }}">
                            <i class="ti ti-edit"></i>
                        </a>
                    </div>
                    @if($plan->price > 0)
                        <div class="col-3">
                            {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'route' => ['plans.destroy', $plan->id],
                                                            'id' => 'delete-form-' . $plan->id,
                                                        ]) !!}
                            <a href="#!" class="bs-pass-para btn btn-danger btn-icon m-1">
                                <i class="ti ti-trash"></i>
                            </a>
                            {!! Form::close() !!}
                        </div>
                    @endif
                    <div class="col-3"></div>
                </div>

            @endif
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
                        $admin_payment_setting['is_yookassa_enabled'] == 'on' ||
                        $admin_payment_setting['is_midtrans_enabled'] == 'on' ||
                        $admin_payment_setting['is_xendit_enabled'] == 'on')
                    @if (\Auth::user()->type != 'super admin')
                        @if (
                            $plan->price > 0 &&
                                \Auth::user()->trial_plan == 0 &&
                                \Auth::user()->plan != $plan->id && $plan->trial == 1)
                            \Auth::user()->trial_expire_date > date('Y-m-d'))
                            <a href="{{ route('plan.trial', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}"
                               class="btn btn-lg btn-primary btn-icon m-1">{{ __('Start Free Trial') }}</a>
                        @endif
                        @if ($plan->id != \Auth::user()->plan)
                            @if ($plan->price > 0)
                                <a href="{{ route('stripe', $plan->id) }}"
                                   class="btn btn-lg btn-primary btn-icon m-1">{{ __('Buy Plan') }}</a>
                            @endif
                        @endif
                        @if ($plan->id != 1 && $plan->id != \Auth::user()->plan)
                            @if (\Auth::user()->requested_plan != $plan->id)
                                <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                   class="btn btn-lg btn-primary btn-icon m-1"
                                   data-title="{{ __('Send Request') }}" data-bs-toggle="tooltip"
                                   title="{{ __('Send Request') }}">
                                    <span class="btn-inner--icon"><i class="ti ti-corner-up-right"></i></span>
                                </a>
                            @else
                                <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                   class="btn btn-danger btn-icon m-1"
                                   data-title="{{ __('`Cancle Request') }}" data-bs-toggle="tooltip"
                                   title="{{ __('Cancle Request') }}">
                                    <span class="btn-inner--icon"><i class="ti ti-x"></i></span>
                                </a>
                            @endif
                        @endif
                    @endif
                @endif
            @endif

            @if (\Auth::user()->type == 'company' && \Auth::user()->trial_expire_date)
                @if (\Auth::user()->type == 'company' && \Auth::user()->trial_plan == $plan->id)
                    <p class="display-total-time mb-0">
                        {{ __('Plan Trial Expired : ') }}
                        {{ !empty(\Auth::user()->trial_expire_date) ? \Auth::user()->dateFormat(\Auth::user()->trial_expire_date) : 'lifetime' }}
                    </p>
                @endif
            @else
                @if (\Auth::user()->type == 'company' && \Auth::user()->plan == $plan->id)
                    <p class="display-total-time mb-0">
                        {{ __('Plan Expired : ') }}
                        {{ !empty(\Auth::user()->plan_expire_date) ? \Auth::user()->dateFormat(\Auth::user()->plan_expire_date) : 'lifetime' }}
                    </p>
                @endif
            @endif

        </div>
    </div>
