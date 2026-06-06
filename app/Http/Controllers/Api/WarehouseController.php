<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WarehouseController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Warehouse::all()
        ]);
    }

    public function report($id)
    {
        $warehouse = Warehouse::with('stocks.product')->find($id);

        // return response()->json([
        //     'success' => true,
        //     'data' => $warehouse
        // ]);

        $products = [];
        $total_qty = 0;
        foreach($warehouse->stocks as $stock)
        { 
            $now = Carbon::now();
            $diffInDays = $now->diffInDays($stock->expires_at); 

            $expire = "";
            if($stock->expires_at && $diffInDays <= 7 )
            {
                $expire = "Expire within the next 7 days";
            }

            $products[] = [
                'product_id' => $stock->product->id,
                'product_name' => $stock->product->name,
                'quantity' => $stock->quantity,
                'near_expiry' => $expire
            ];

            $total_qty = $total_qty + $stock->quantity;
        }

        return response()->json([
            'WarehouseID' => $warehouse->id,
            'WarehouseName' => $warehouse->name,
            'Products' => $products,
            'TotalQuantity' => $total_qty
        ]);
    }

    
}
