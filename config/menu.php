<?php

return [
    'dashboard' => [
        'label' => 'Dashboard',
        'url' => '#!',
        'icon' => 'ti ti-home',
        'submenus' => [
            [
                'label' => 'Accounting',
                'url' => '#',
                'visibility_conditions' => [
                    'userPlan' => 'account',
                    'gate' => 'show account dashboard',
                ],
                'submenus' => [
                    [
                        'label' => 'Overview',
                        'url' => function () {
                            return route('dashboard');
                        },
                        'visibility_conditions' => [
                        ],
                    ],
                    [
                        'label' => 'Reports',
                        'url' => '#',
                        'visibility_conditions' => [
                            'gate_multiple' => [
                                'income report', 'expense report', 'income vs expense report',
                                'tax report', 'loss & profit report', 'invoice report',
                                'bill report', 'stock report', 'manage transaction',
                                'statement report'
                            ],
                        ],
                        'submenus' => [
                            [
                                'label' => 'Account Statement',
                                'url' => function () {
                                    return route('report.account.statement');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'statement report',
                                ],
                            ],
                            [
                                'label' => 'Invoice Summary',
                                'url' => function () {
                                    return route('report.invoice.summary');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'invoice report',
                                ],
                            ],
                            [
                                'label' => 'Sales Report',
                                'url' => function () {
                                    return route('report.sales');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Receivables',
                                'url' => function () {
                                    return route('report.receivables');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Payables',
                                'url' => function () {
                                    return route('report.payables');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Bill Summary',
                                'url' => function () {
                                    return route('report.bill.summary');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'bill report',
                                ],
                            ],
                            [
                                'label' => 'Product Stock',
                                'url' => function () {
                                    return route('report.product.stock.report');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'stock report',
                                ],
                            ],
                            [
                                'label' => 'Cash Flow',
                                'url' => function () {
                                    return route('report.monthly.cashflow');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'loss & profit report',
                                ],
                            ],
                            [
                                'label' => 'Transaction',
                                'url' => function () {
                                    return route('transaction.index');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'manage transaction',
                                ],
                            ],
                            [
                                'label' => 'Income Summary',
                                'url' => function () {
                                    return route('report.income.summary');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'income report',
                                ],
                            ],
                            [
                                'label' => 'Expense Summary',
                                'url' => function () {
                                    return route('report.expense.summary');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'expense report',
                                ],
                            ],
                            [
                                'label' => 'Income VS Expense',
                                'url' => function () {
                                    return route('report.income.vs.expense.summary');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'income vs expense report',
                                ],
                            ],
                            [
                                'label' => 'Tax Summary',
                                'url' => function () {
                                    return route('report.tax.summary');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'tax report',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'HRM',
                'url' => '#',
                'visibility_conditions' => [
                    'userPlan' => 'hrm',
                    'gate' => 'show hrm dashboard',
                ],
                'submenus' => [
                    [
                        'label' => 'Overview',
                        'url' => function () {
                            return route('hrm.dashboard');
                        },
                        'visibility_conditions' => [],
                    ],
                    [
                        'label' => 'Reports',
                        'url' => '#',
                        'visibility_conditions' => [
                            'gate' => 'manage report',
                        ],
                        'submenus' => [
                            [
                                'label' => 'Payroll',
                                'url' => function () {
                                    return route('report.payroll');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Leave',
                                'url' => function () {
                                    return route('report.leave');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Monthly Attendance',
                                'url' => function () {
                                    return route('report.monthly.attendance');
                                },
                                'visibility_conditions' => [],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'CRM',
                'url' => '#',
                'visibility_conditions' => [
                    'userPlan' => 'crm',
                    'gate' => 'show crm dashboard',
                ],
                'submenus' => [
                    [
                        'label' => 'Overview',
                        'url' => function () {
                            return route('crm.dashboard');
                        },
                        'visibility_conditions' => [],
                    ],
                    [
                        'label' => 'Reports',
                        'url' => '#',
                        'visibility_conditions' => [],
                        'submenus' => [
                            [
                                'label' => 'Lead',
                                'url' => function () {
                                    return route('report.lead');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Deal',
                                'url' => function () {
                                    return route('report.deal');
                                },
                                'visibility_conditions' => [],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Project',
                'url' => function () {
                    return route('project.dashboard');
                },
                'visibility_conditions' => [
                    'userPlan' => 'project',
                    'gate' => 'show project dashboard',
                ],
            ],
            [
                'label' => 'POS',
                'url' => '#',
                'visibility_conditions' => [
                    'userPlan' => 'pos',
                    'gate' => 'show pos dashboard',
                ],
                'submenus' => [
                    [
                        'label' => 'Overview',
                        'url' => function () {
                            return route('pos.dashboard');
                        },
                        'visibility_conditions' => [],
                    ],
                    [
                        'label' => 'Reports',
                        'url' => '#',
                        'visibility_conditions' => [],
                        'submenus' => [
                            [
                                'label' => 'Warehouse Report',
                                'url' => function () {
                                    return route('report.warehouse');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'Purchase Daily/Monthly Report',
                                'url' => function () {
                                    return route('report.daily.purchase');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'POS Daily/Monthly Report',
                                'url' => function () {
                                    return route('report.daily.pos');
                                },
                                'visibility_conditions' => [],
                            ],
                            [
                                'label' => 'POS VS Purchase Report',
                                'url' => function () {
                                    return route('report.pos.vs.purchase');
                                },
                                'visibility_conditions' => [],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'hrm' => [
        'label' => 'HRM System',
        'url' => '#!',
        'icon' => 'ti ti-user',
        'visibility_conditions' => [
            'userPlan' => 'hrm',
            'gates' => ['manage employee', 'manage setsalary'],
        ],
        'submenus' => [
            [
                'label' => 'Employee Setup',
                'url' => function () {
                    return auth()->user()->type === 'Employee'
                        ? route('employee.show', \Illuminate\Support\Facades\Crypt::encrypt(\App\Models\Employee::where('user_id', auth()->user()->id)->first()->id))
                        : route('employee.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage employee',
                ],
            ],
            [
                'label' => 'Payroll Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage set salary', 'manage pay slip'],
                ],
                'submenus' => [
                    [
                        'label' => 'Set Salary',
                        'url' => function () {
                            return route('setsalary.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage set salary',
                        ],
                    ],
                    [
                        'label' => 'Payslip',
                        'url' => function () {
                            return route('payslip.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage pay slip',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Leave Management Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage leave', 'manage attendance'],
                ],
                'submenus' => [
                    [
                        'label' => 'Manage Leave',
                        'url' => function () {
                            return route('leave.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage leave',
                        ],
                    ],
                    [
                        'label' => 'Attendance',
                        'url' => function () {
                            return route('attendanceemployee.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage attendance',
                        ],
                        'submenus' => [
                            [
                                'label' => 'Mark Attendance',
                                'url' => function () {
                                    return route('attendanceemployee.index');
                                },
                            ],
                            [
                                'label' => 'Bulk Attendance',
                                'url' => function () {
                                    return route('attendanceemployee.bulkattendance');
                                },
                                'visibility_conditions' => [
                                    'gate' => 'create attendance',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Performance Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage indicator', 'manage appraisal', 'manage goal tracking'],
                ],
                'submenus' => [
                    [
                        'label' => 'Indicator',
                        'url' => function () {
                            return route('indicator.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage indicator',
                        ],
                    ],
                    [
                        'label' => 'Appraisal',
                        'url' => function () {
                            return route('appraisal.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage appraisal',
                        ],
                    ],
                    [
                        'label' => 'Goal Tracking',
                        'url' => function () {
                            return route('goaltracking.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage goal tracking',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Training Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage training', 'manage trainer', 'show training'],
                ],
                'submenus' => [
                    [
                        'label' => 'Training List',
                        'url' => function () {
                            return route('training.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage training',
                        ],
                    ],
                    [
                        'label' => 'Trainer',
                        'url' => function () {
                            return route('trainer.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage trainer',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Recruitment Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage job', 'create job', 'manage job application', 'manage custom question', 'show interview schedule', 'show career'],
                ],
                'submenus' => [
                    [
                        'label' => 'Jobs',
                        'url' => function () {
                            return route('job.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage job',
                        ],
                    ],
                    [
                        'label' => 'Job Create',
                        'url' => function () {
                            return route('job.create');
                        },
                        'visibility_conditions' => [
                            'gate' => 'create job',
                        ],
                    ],
                    [
                        'label' => 'Job Application',
                        'url' => function () {
                            return route('job-application.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage job application',
                        ],
                    ],
                    [
                        'label' => 'Job Candidate',
                        'url' => function () {
                            return route('job.application.candidate');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage job application',
                        ],
                    ],
                    [
                        'label' => 'Job On-boarding',
                        'url' => function () {
                            return route('job.on.board');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage job application',
                        ],
                    ],
                    [
                        'label' => 'Custom Question',
                        'url' => function () {
                            return route('custom-question.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage custom question',
                        ],
                    ],
                    [
                        'label' => 'Interview Schedule',
                        'url' => function () {
                            return route('interview-schedule.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'show interview schedule',
                        ],
                    ],
                    [
                        'label' => 'Career',
                        'url' => function () {
                            return route('career', [auth()->user()->creatorId(), app()->getLocale()]);
                        },
                        'visibility_conditions' => [
                            'gate' => 'show career',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'HR Admin Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage award', 'manage transfer', 'manage resignation', 'manage travel', 'manage promotion', 'manage complaint', 'manage warning', 'manage termination', 'manage announcement', 'manage holiday'],
                ],
                'submenus' => [
                    [
                        'label' => 'Award',
                        'url' => function () {
                            return route('award.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage award',
                        ],
                    ],
                    [
                        'label' => 'Transfer',
                        'url' => function () {
                            return route('transfer.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage transfer',
                        ],
                    ],
                    [
                        'label' => 'Resignation',
                        'url' => function () {
                            return route('resignation.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage resignation',
                        ],
                    ],
                    [
                        'label' => 'Trip',
                        'url' => function () {
                            return route('travel.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage travel',
                        ],
                    ],
                    [
                        'label' => 'Promotion',
                        'url' => function () {
                            return route('promotion.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage promotion',
                        ],
                    ],
                    [
                        'label' => 'Complaints',
                        'url' => function () {
                            return route('complaint.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage complaint',
                        ],
                    ],
                    [
                        'label' => 'Warning',
                        'url' => function () {
                            return route('warning.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage warning',
                        ],
                    ],
                    [
                        'label' => 'Termination',
                        'url' => function () {
                            return route('termination.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage termination',
                        ],
                    ],
                    [
                        'label' => 'Announcement',
                        'url' => function () {
                            return route('announcement.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage announcement',
                        ],
                    ],
                    [
                        'label' => 'Holidays',
                        'url' => function () {
                            return route('holiday.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage holiday',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Event Setup',
                'url' => function () {
                    return route('event.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage event',
                ],
            ],
            [
                'label' => 'Meeting',
                'url' => function () {
                    return route('meeting.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage meeting',
                ],
            ],
            [
                'label' => 'Employees Asset Setup',
                'url' => function () {
                    return route('account-assets.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage assets',
                ],
            ],
            [
                'label' => 'Document Setup',
                'url' => function () {
                    return route('document-upload.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage document',
                ],
            ],
            [
                'label' => 'Company Policy',
                'url' => function () {
                    return route('company-policy.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage company policy',
                ],
            ],
            [
                'label' => 'HRM System Setup',
                'url' => function () {
                    return route('branch.index');
                },
                'visibility_conditions' => [
                    'userRole' => ['company', 'HR'],
                ],
            ],
        ],
    ],

    'accounting' => [
        'label' => 'Accounting System',
        'url' => '#!',
        'icon' => 'ti ti-box',
        'visibility_conditions' => [
            'userPlan' => 'account',
            'gates' => [
                'manage customer', 'manage vender', 'manage proposal', 'manage bank account',
                'manage bank transfer', 'manage invoice', 'manage revenue', 'manage credit note',
                'manage bill', 'manage payment', 'manage debit note', 'manage chart of account',
                'manage journal entry', 'balance sheet report', 'ledger report', 'trial balance report',
            ],
        ],
        'submenus' => [
            [
                'label' => 'Banking',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage bank account', 'manage bank transfer'],
                ],
                'submenus' => [
                    [
                        'label' => 'Account',
                        'url' => function () {
                            return route('bank-account.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage bank account',
                        ],
                    ],
                    [
                        'label' => 'Transfer',
                        'url' => function () {
                            return route('bank-transfer.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage bank transfer',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Sales',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => [
                        'manage customer', 'manage proposal', 'manage invoice', 'manage revenue', 'manage credit note',
                    ],
                ],
                'submenus' => [
                    [
                        'label' => 'Customer',
                        'url' => function () {
                            return route('customer.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage customer',
                        ],
                    ],
                    [
                        'label' => 'Estimate',
                        'url' => function () {
                            return route('proposal.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage proposal',
                        ],
                    ],
                    [
                        'label' => 'Invoice',
                        'url' => function () {
                            return route('invoice.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage invoice',
                        ],
                    ],
                    [
                        'label' => 'Revenue',
                        'url' => function () {
                            return route('revenue.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage revenue',
                        ],
                    ],
                    [
                        'label' => 'Credit Note',
                        'url' => function () {
                            return route('credit.note');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage credit note',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Purchases',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage vender', 'manage bill', 'manage payment', 'manage debit note'],
                ],
                'submenus' => [
                    [
                        'label' => 'Supplier',
                        'url' => function () {
                            return route('vender.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage vender',
                        ],
                    ],
                    [
                        'label' => 'Bill',
                        'url' => function () {
                            return route('bill.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage bill',
                        ],
                    ],
                    [
                        'label' => 'Expense',
                        'url' => function () {
                            return route('expense.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage payment',
                        ],
                    ],
                    [
                        'label' => 'Payment',
                        'url' => function () {
                            return route('payment.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage payment',
                        ],
                    ],
                    [
                        'label' => 'Debit Note',
                        'url' => function () {
                            return route('debit.note');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage debit note',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Double Entry',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => [
                        'manage chart of account', 'manage journal entry', 'balance sheet report',
                        'ledger report', 'trial balance report',
                    ],
                ],
                'submenus' => [
                    [
                        'label' => 'Chart of Accounts',
                        'url' => function () {
                            return route('chart-of-account.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage chart of account',
                        ],
                    ],
                    [
                        'label' => 'Journal Account',
                        'url' => function () {
                            return route('journal-entry.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage journal entry',
                        ],
                    ],
                    [
                        'label' => 'Ledger Summary',
                        'url' => function () {
                            return route('report.ledger', 0);
                        },
                        'visibility_conditions' => [
                            'gate' => 'ledger report',
                        ],
                    ],
                    [
                        'label' => 'Balance Sheet',
                        'url' => function () {
                            return route('report.balance.sheet');
                        },
                        'visibility_conditions' => [
                            'gate' => 'balance sheet report',
                        ],
                    ],
                    [
                        'label' => 'Profit & Loss',
                        'url' => function () {
                            return route('report.profit.loss');
                        },
                        'visibility_conditions' => [],
                    ],
                    [
                        'label' => 'Trial Balance',
                        'url' => function () {
                            return route('trial.balance');
                        },
                        'visibility_conditions' => [
                            'gate' => 'trial balance report',
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Budget Planner',
                'url' => function () {
                    return route('budget.index');
                },
                'visibility_conditions' => [
                    'userRole' => 'company',
                ],
            ],
            [
                'label' => 'Financial Goal',
                'url' => function () {
                    return route('goal.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage goal',
                ],
            ],
            [
                'label' => 'Accounting Setup',
                'url' => function () {
                    return route('taxes.index');
                },
                'visibility_conditions' => [
                    'gates' => [
                        'manage constant tax', 'manage constant category', 'manage constant unit',
                        'manage constant payment method', 'manage constant custom field',
                    ],
                ],
            ],
            [
                'label' => 'Print Settings',
                'url' => function () {
                    return route('print.setting');
                },
                'visibility_conditions' => [
                    'gate' => 'manage print settings',
                ],
            ],
        ],
    ],
    'crm' => [
        'label' => 'CRM System',
        'url' => '#!',
        'icon' => 'ti ti-layers-difference',
        'visibility_conditions' => [
            'userPlan' => 'crm',
            'gates' => ['manage lead', 'manage deal', 'manage form builder', 'manage contract'],
        ],
        'submenus' => [
            [
                'label' => 'Leads',
                'url' => function () {
                    return route('leads.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage lead',
                ],
            ],
            [
                'label' => 'Deals',
                'url' => function () {
                    return route('deals.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage deal',
                ],
            ],
            [
                'label' => 'Form Builder',
                'url' => function () {
                    return route('form_builder.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage form builder',
                ],
            ],
            [
                'label' => 'Contract',
                'url' => function () {
                    return route('contract.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage contract',
                ],
            ],
            [
                'label' => 'CRM System Setup',
                'url' => function () {
                    return route('pipelines.index');
                },
                'visibility_conditions' => [
                    'gates' => ['manage lead stage', 'manage pipeline', 'manage source', 'manage label', 'manage stage'],
                ],
            ],
        ],
    ],
    'project' => [
        'label' => 'Project System',
        'url' => '#!',
        'icon' => 'ti ti-share',
        'visibility_conditions' => [
            'userPlan' => 'project',
            'gates' => ['manage project'],
        ],
        'submenus' => [
            [
                'label' => 'Projects',
                'url' => function () {
                    return route('projects.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage project',
                ],
            ],
            [
                'label' => 'Tasks',
                'url' => function () {
                    return route('taskBoard.view', 'list');
                },
                'visibility_conditions' => [
                    'gate' => 'manage project task',
                ],
            ],
            [
                'label' => 'Timesheet',
                'url' => function () {
                    return route('timesheet.list');
                },
                'visibility_conditions' => [
                    'gate' => 'manage timesheet',
                ],
            ],
            [
                'label' => 'Bug',
                'url' => function () {
                    return route('bugs.view', 'list');
                },
                'visibility_conditions' => [
                    'gate' => 'manage bug report',
                ],
            ],
            [
                'label' => 'Task Calendar',
                'url' => function () {
                    return route('task.calendar', ['all']);
                },
                'visibility_conditions' => [
                    'gate' => 'manage project task',
                ],
            ],
            [
                'label' => 'Tracker',
                'url' => function () {
                    return route('time.tracker');
                },
                'visibility_conditions' => [
                    'userTypeNot' => 'super admin',
                ],
            ],
            [
                'label' => 'Project Report',
                'url' => function () {
                    return route('project_report.index');
                },
                'visibility_conditions' => [
                    'userRoles' => ['company', 'Employee'],
                ],
            ],
            [
                'label' => 'Project System Setup',
                'url' => '#',
                'visibility_conditions' => [
                    'gates' => ['manage project task stage', 'manage bug status'],
                ],
                'submenus' => [
                    [
                        'label' => 'Project Task Stages',
                        'url' => function () {
                            return route('project-task-stages.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage project task stage',
                        ],
                    ],
                    [
                        'label' => 'Bug Status',
                        'url' => function () {
                            return route('bugstatus.index');
                        },
                        'visibility_conditions' => [
                            'gate' => 'manage bug status',
                        ],
                    ],
                ],
            ],
        ],
    ],
    'user_management' => [
        'label' => 'User Management',
        'url' => '#!',
        'icon' => 'ti ti-users',
        'visibility_conditions' => [
            'userTypeNot' => 'super admin',
            'gates' => ['manage user', 'manage role', 'manage client'],
        ],
        'submenus' => [
            [
                'label' => 'User',
                'url' => function () {
                    return route('users.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage user',
                ],
            ],
            [
                'label' => 'Role',
                'url' => function () {
                    return route('roles.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage role',
                ],
            ],
            [
                'label' => 'Client',
                'url' => function () {
                    return route('clients.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage client',
                ],
            ],
            [
                'label' => 'User Logs',
                'url' => function () {
                    return route('user.userlog');
                },
                'visibility_conditions' => [
                    'gate' => 'manage user',
                ],
            ],
        ],
    ],
    'products' => [
        'label' => 'Products System',
        'url' => '#!',
        'icon' => 'ti ti-shopping-cart',
        'visibility_conditions' => [
            'gates' => ['manage product & service'],
        ],
        'submenus' => [
            [
                'label' => 'Product & Services',
                'url' => function () {
                    return route('productservice.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage product & service',
                ],
            ],
            [
                'label' => 'Product Stock',
                'url' => function () {
                    return route('productstock.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage product & service',
                ],
            ],
        ],
    ],
    'pos' => [
        'label' => 'POS System',
        'url' => '#!',
        'icon' => 'ti ti-layers-difference',
        'visibility_conditions' => [
            'userPlan' => 'pos',
            'gates' => [
                'manage warehouse', 'manage purchase', 'manage pos', 'manage print settings',
            ],
        ],
        'submenus' => [
            [
                'label' => 'Warehouse',
                'url' => function () {
                    return route('warehouse.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage warehouse',
                ],
            ],
            [
                'label' => 'Purchase',
                'url' => function () {
                    return route('purchase.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage purchase',
                ],
            ],
            [
                'label' => 'Quotation',
                'url' => function () {
                    return route('quotation.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage quotation',
                ],
            ],
            [
                'label' => 'Add POS',
                'url' => function () {
                    return route('pos.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage pos',
                ],
            ],
            [
                'label' => 'POS',
                'url' => function () {
                    return route('pos.report');
                },
                'visibility_conditions' => [
                    'gate' => 'manage pos',
                ],
            ],
            [
                'label' => 'Transfer',
                'url' => function () {
                    return route('warehouse-transfer.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage warehouse',
                ],
            ],
            [
                'label' => 'Print Barcode',
                'url' => function () {
                    return route('pos.barcode');
                },
                'visibility_conditions' => [
                    'gate' => 'create barcode',
                ],
            ],
            [
                'label' => 'Print Settings',
                'url' => function () {
                    return route('pos.print.setting');
                },
                'visibility_conditions' => [
                    'gate' => 'manage pos',
                ],
            ],
        ],
    ],
    'support_system' => [
        'label' => 'Support System',
        'url' => function () {
            return route('support.index');
        },
        'icon' => 'ti ti-headphones',
        'visibility_conditions' => [
            'userTypeNot' => 'super admin',
        ],
    ],
    'zoom_meeting' => [
        'label' => 'Zoom Meeting',
        'url' => function () {
            return route('zoom-meeting.index');
        },
        'icon' => 'ti ti-user-check',
        'visibility_conditions' => [
            'userTypeNot' => 'super admin',
        ],
    ],
    'messenger' => [
        'label' => 'Messenger',
        'url' => function () {
            return url('chats');
        },
        'icon' => 'ti ti-message-circle',
        'visibility_conditions' => [
            'userTypeNot' => 'super admin',
        ],
    ],
    'notification_system' => [
        'label' => 'Notification Template',
        'url' => function () {
            return route('notification-templates.index');
        },
        'icon' => 'ti ti-notification',
        'visibility_conditions' => [
            'userType' => 'company',
        ],
    ],
    'system_setup' => [
        'label' => 'Settings',
        'url' => '#!',
        'icon' => 'ti ti-settings',
        'visibility_conditions' => [
            'userTypeNot' => 'super admin',
            'gates' => ['manage company plan', 'manage order', 'manage company settings'],
        ],
        'submenus' => [
            [
                'label' => 'System Settings',
                'url' => function () {
                    return route('settings');
                },
                'visibility_conditions' => [
                    'gate' => 'manage company settings',
                ],
            ],
            [
                'label' => 'Setup Subscription Plan',
                'url' => function () {
                    return route('plans.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage company plan',
                ],
            ],
            [
                'label' => 'Order',
                'url' => function () {
                    return route('order.index');
                },
                'visibility_conditions' => [
                    'gate' => 'manage order',
                    'userType' => 'company',
                ],
            ],
        ],
    ],
];

