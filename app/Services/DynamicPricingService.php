<?php
namespace App\Services;
use Carbon\Carbon;

class  DynamicPricingService
{
    public function calculatePrice($base_price,$quantity,$expires_at)
    {
        $price = $base_price;

        if($quantity<10)
        {
            $price = $price * 1.3;
        }
        elseif($quantity >= 10 && $quantity <=50)
        {
            $price = $price * 1.10;
        }
        elseif($quantity > 100)
        {
            $price = $price * 0.80;
        }

        if($expires_at)
        {
            $now = Carbon::now();
            $diffInDays = $now->diffInDays($expires_at); 

            if($expires_at && $diffInDays <= 7 )
            {
                $price = $price * 0.75;
            }

        }
        

        return round($price,2);
    }
}