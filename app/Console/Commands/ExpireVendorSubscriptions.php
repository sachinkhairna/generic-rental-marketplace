<?php

namespace App\Console\Commands;

use App\Services\SubscriptionService;
use Illuminate\Console\Command;

class ExpireVendorSubscriptions extends Command
{
    protected $signature = 'subscriptions:expire';

    protected $description = 'Mark expired vendor subscriptions and 3-day free trials as expired';

    public function handle(SubscriptionService $subscriptionService): int
    {
        $count = $subscriptionService->expireOverdue();
        $this->info("Expired {$count} overdue vendor subscription(s).");

        return self::SUCCESS;
    }
}
