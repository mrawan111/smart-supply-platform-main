<?php
// app/Console/Commands/ProcessAutoIVOrders.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ProductAlert;
use App\Models\ProductInfo; // Your product_infos view model
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;

class ProcessAutoIVOrders extends Command
{
    protected $signature = 'autoiv:process-orders';
    protected $description = 'Process automatic orders based on Auto-IV product alerts';

    public function handle()
    {
        $this->info('Processing Auto-IV orders...');

        // Get all pending alerts that need to be processed
        $alerts = ProductAlert::where('status', 'pending')
            ->where('type', 'auto_iv') // Your alert type
            ->where('order_it', 0) // Not ordered yet
            ->where('by_what', 'automation')
            ->with(['user', 'product', 'branch', 'organization'])
            ->get();

        $processedCount = 0;
        $errorCount = 0;

        foreach ($alerts as $alert) {
            try {
                // Check if conditions are met
                if ($this->checkAlertConditions($alert)) {
                    // Create automatic order
                    $order = $this->createAutoOrder($alert);
                    
                    if ($order) {
                        // Update alert status
                        $alert->update([
                            'status' => 'processed',
                            'order_it' => 1,
                            'ordered_at' => now(),
                            'order_id' => $order->id,
                            'meta' => array_merge($alert->meta ?? [], [
                                'auto_order_created' => true,
                                'order_created_at' => now()->toDateTimeString(),
                                'order_number' => $order->order_number
                            ])
                        ]);
                        
                        $processedCount++;
                        $this->info("Order created for Alert ID: {$alert->id}");
                    }
                }
            } catch (\Exception $e) {
                $errorCount++;
                $this->error("Error processing Alert ID: {$alert->id} - " . $e->getMessage());
                
                // Log error in alert meta
                $alert->update([
                    'meta' => array_merge($alert->meta ?? [], [
                        'last_error' => $e->getMessage(),
                        'last_attempt' => now()->toDateTimeString(),
                        'attempt_count' => ($alert->meta['attempt_count'] ?? 0) + 1
                    ])
                ]);
            }
        }

        $this->info("Processing completed. Success: {$processedCount}, Errors: {$errorCount}");
        return 0;
    }

    private function checkAlertConditions(ProductAlert $alert): bool
    {
        // Get current product info from your view
        $productInfo = ProductInfo::where('product_id', $alert->product_id)
            ->where('branch_id', $alert->branch_id)
            ->where('organization_id', $alert->organization_id)
            ->first();

        if (!$productInfo) {
            throw new \Exception("Product info not found");
        }

        // Check stock condition (using your product_infos view fields)
        if ($alert->type === 'low_stock') {
            return $productInfo->stock_status === 'LOW_STOCK' 
                || $productInfo->stock_quantity <= $productInfo->stock_min_threshold;
        }

        // Check price condition
        if ($alert->type === 'price_drop') {
            $currentPrice = $productInfo->product_price;
            $currentDiscount = $productInfo->discount_percentage;
            
            return ($alert->price && $currentPrice <= $alert->price) 
                || ($alert->discount && $currentDiscount >= $alert->discount);
        }

        // Check out of stock condition
        if ($alert->type === 'out_of_stock') {
            return $productInfo->stock_status === 'OUT_OF_STOCK';
        }

        return false;
    }

    private function createAutoOrder(ProductAlert $alert)
    {
        // Generate unique order number
        $orderNumber = 'AUTO-IV-' . strtoupper(uniqid());
        
        // Calculate order details based on alert type
        $quantity = $this->calculateOrderQuantity($alert);
        
        // Create the order
        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $alert->user_id,
            'organization_id' => $alert->organization_id,
            'branch_id' => $alert->branch_id,
            'type' => 'auto_iv',
            'status' => 'pending',
            'total_amount' => $alert->price * $quantity,
            'subtotal' => $alert->price * $quantity,
            'tax_amount' => 0,
            'shipping_amount' => 0,
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
            'is_auto_order' => true,
            'auto_alert_id' => $alert->id,
            'notes' => 'Auto-generated order based on inventory alert',
            'meta' => [
                'created_from' => 'auto_iv',
                'alert_type' => $alert->type,
                'original_alert_price' => $alert->price,
                'original_alert_discount' => $alert->discount,
                'auto_processed_at' => now()->toDateTimeString()
            ]
        ]);

        // Create order item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $alert->product_id,
            'product_childern_id' => $alert->product_children_id ?? null,
            'quantity' => $quantity,
            'unit_price' => $alert->price,
            'total_price' => $alert->price * $quantity,
            'discount_percentage' => $alert->discount,
            'notes' => 'Auto-ordered based on alert conditions',
            'meta' => [
                'alert_id' => $alert->id,
                'alert_type' => $alert->type,
                'current_stock' => $alert->meta['current_stock'] ?? null,
                'threshold' => $alert->meta['threshold'] ?? null
            ]
        ]);

        return $order;
    }

    private function calculateOrderQuantity(ProductAlert $alert): int
    {
        // Default to alert quantity if set
        if ($alert->quantity && $alert->quantity > 0) {
            return $alert->quantity;
        }

        // Calculate based on alert type
        switch ($alert->type) {
            case 'low_stock':
                // Order enough to reach minimum threshold + buffer
                $currentStock = $alert->meta['current_stock'] ?? 0;
                $minThreshold = $alert->meta['threshold'] ?? 10;
                $buffer = 5; // Additional buffer
                return max(1, ($minThreshold + $buffer) - $currentStock);
                
            case 'out_of_stock':
                // Order default quantity for out of stock
                return $alert->meta['default_quantity'] ?? 10;
                
            default:
                return 1;
        }
    }
}