<?php

namespace Tests\Unit;

use App\Services\DynamicPricingService;
use Tests\TestCase;
use Carbon\Carbon;

class DynamicPricingServiceTest extends TestCase
{
    public function test_stock_less_than_10()
    {
        $service = new DynamicPricingService();

        $price = $service->calculatePrice(100,5,null);

        $this->assertEquals(130,$price);

    }

    public function test_stock_10_to_50()
    {
        $service = new DynamicPricingService();

        $price = $service->calculatePrice(100,20,null);

        $this->assertEquals(110,$price);

    }

    public function test_stock_above_100()
    {
        $service = new DynamicPricingService();

        $price = $service->calculatePrice(100,110,null);

        $this->assertEquals(80,$price);

    }

    public function test_stock_expiring()
    {
        $service = new DynamicPricingService();

        $now = Carbon::now()->addDays(2);
        $price = $service->calculatePrice(100,110,$now);

        $this->assertEquals(60,$price);

    }
}
