<?php

namespace App\Console\Commands;

use App\Models\DomainsServer;
use App\Models\User;
use App\Notifications\DomainExpirationNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendDomainExpirationNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:domain-expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notifications for domain expirations at specific intervals';

    /**
     * Execute the console command.
     */

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        //

        $notificationDays = [60, 45, 30, 20, 15, 10, 5, 4, 3, 2, 1];
        $today = Carbon::today();

        foreach ($notificationDays as $days) {
            $targetDate = $today->copy()->addDays($days);

            $domains = DomainsServer::whereDate('expiration_date', $targetDate)
                ->where('domain_ownership', 'yes')
                ->get();

            foreach ($domains as $domain) {
                $users = User::whereIn('id', [16, 15, 38, 51, 22, 37])->get();
                foreach ($users as $user) {
                    if ($user) {
                        $user->notify(new DomainExpirationNotification($domain, $days));
                        $this->info("Notification sent to {$user->email} for domain {$domain->name} (expires in $days days)");
                    }
                }
            }
        }
    }
}
