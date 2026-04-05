<?php

namespace Database\Seeders;

use App\Models\DomainsServer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DomainsServerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {  $domains = [
        [
            'name' => 'https://namaa-export.com/en',
            'start_date' => null,
            'expiration_date' => '2025-04-29',
            'domain_ownership' => 'yes',
            'domain_amount' => 25,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => null,
            'server_expiration' => '2025-04-29',
            'server_amount' => 240,
        ],
        [
            'name' => 'nadhra-co.com',
            'start_date' => '2024-07-30',
            'expiration_date' => '2025-07-25',
            'domain_ownership' => 'yes',
            'domain_amount' => null, // EGP (optional, adjust if needed)
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2025-07-25',
            'server_amount' => null, // EGP
        ],
        [
            'name' => 'https://koolen.com.sa/',
            'start_date' => null,
            'expiration_date' => '2025-04-01',
            'domain_ownership' => 'no',
            'domain_amount' => 25,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2025-08-01',
            'server_amount' => 400,
        ],
        [
            'name' => 'https://shaha.com.sa/',
            'start_date' => '2024-03-01',
            'expiration_date' => '2025-03-01',
            'domain_ownership' => 'yes',
            'domain_amount' => 25,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2025-03-01',
            'server_amount' => 240,
        ],
        [
            'name' => 'https://rightchoice-co.com/',
            'start_date' => null,
            'expiration_date' => '2025-07-01',
            'domain_ownership' => 'yes',
            'domain_amount' => 20,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2025-07-01',
            'server_amount' => 240,
        ],
        [
            'name' => 'mplfund.com',
            'start_date' => '2020-01-14',
            'expiration_date' => '2024-01-15',
            'domain_ownership' => 'yes',
            'domain_amount' => 24,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2024-01-15',
            'server_amount' => 240,
        ],
        [
            'name' => 'https://nogatours.com/',
            'start_date' => '2020-05-01',
            'expiration_date' => '2024-05-01',
            'domain_ownership' => 'no',
            'domain_amount' => 30,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2025-05-01',
            'server_amount' => 240,
        ],
        [
            'name' => 'mar-decor.com',
            'start_date' => '2018-08-09',
            'expiration_date' => '2024-08-01',
            'domain_ownership' => 'yes',
            'domain_amount' => 17,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2024-08-01',
            'server_amount' => 300,
        ],
        [
            'name' => 'dreamers-academy.com',
            'start_date' => '2018-09-24',
            'expiration_date' => '2024-09-24',
            'domain_ownership' => 'yes',
            'domain_amount' => 24,
            'phone' => null,
            'client_id' => null,
            'server_ownership' => 'yes',
            'server_expiration' => '2024-09-24',
            'server_amount' => 240,
        ],
    ];

        foreach ($domains as $domain) {
            DomainsServer::create($domain);
        }
    }
}
