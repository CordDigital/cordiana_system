<?php

namespace App\Http\Controllers;

use App\Mail\InvoiceReminder;
use App\Models\Invoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Mail;

class CronController extends Controller
{
    //
    public function cron()
    {
        $today = Carbon::today();

        // Define intervals: 60 days, 45 days, 15 days before due_date
        $intervals = [60, 45, 15];

        foreach ($intervals as $daysBeforeDue) {
            $reminderDate = $today->copy()->addDays($daysBeforeDue);

            // Get invoices that match the reminder date
            $invoices = Invoice::whereDate('due_date', $reminderDate)
                ->where('status', 2) // Optional: Only unpaid invoices
                ->get();

            foreach ($invoices as $invoice) {
                $createdBy = User::find($invoice->created_by);
                $customer = User::find($invoice->customer_id);

                if ($createdBy) {
                    Mail::to($createdBy->email)->send(new InvoiceReminder($invoice, $daysBeforeDue));
                }
                if ($customer) {
                    Mail::to($customer->email)->send(new InvoiceReminder($invoice, $daysBeforeDue));
                }
            }
        }

    }

}
