<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\DynamicPricingService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(DynamicPricingService $dynamicPricingService)
    {
        $allProducts = Product::with('stocks')->get();

        $response = [];

        foreach($allProducts as $product)
        {

        // return response()->json([
        //     'success' => true,
        //     'data' => $product->stocks->sortBy('expires_at')->first()->expires_at
        // ]);
            $dynamicPrice = $dynamicPricingService->calculatePrice(
                $product->base_price,
                $product->stocks->sum('quantity'),
                $product->stocks->sortBy('expires_at')->first()?->expires_at
            );

            $response[] = [
                'id' => $product->id,
                'name' => $product->name,
                'base_price' => $product->base_price,
                'dynamic_price' => $dynamicPrice
            ];
        }
        
      
        return response()->json([
            'success' => true,
            'data' => $response, //Product::all()
        ]);
    }
}
