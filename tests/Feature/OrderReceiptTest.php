<?php

namespace Tests\Feature;

use App\Mail\OrderReceiptMail;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_sends_a_receipt_email(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'phone' => '09171234567',
            'address' => '123 Sample Street',
        ]);

        $category = Category::create([
            'name' => 'Rice Meals',
            'slug' => 'rice-meals',
            'description' => 'Rice meals',
            'is_featured' => true,
        ]);

        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Chicken Bowl',
            'slug' => 'chicken-bowl',
            'description' => 'Delicious lunch set',
            'price' => 199,
            'image_url' => 'https://example.com/chicken-bowl.jpg',
            'prep_time' => 15,
            'calories' => 650,
            'is_available' => true,
            'is_featured' => true,
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'cart' => [
                    $menuItem->id => [
                        'id' => $menuItem->id,
                        'name' => $menuItem->name,
                        'price' => 199,
                        'quantity' => 2,
                    ],
                ],
            ])
            ->post(route('checkout.store'), [
                'customer_name' => $user->name,
                'customer_email' => 'buyer@example.com',
                'customer_phone' => $user->phone,
                'delivery_address' => $user->address,
                'payment_method' => 'gcash',
                'notes' => 'Please include utensils.',
            ]);

        $order = Order::first();

        $response->assertRedirect(route('orders.show', $order));

        Mail::assertSent(OrderReceiptMail::class, function (OrderReceiptMail $mail) use ($order) {
            return $mail->hasTo('buyer@example.com') && $mail->order->is($order);
        });
    }

    public function test_customer_can_download_their_receipt_pdf(): void
    {
        $user = User::factory()->create();

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'FH-20260418-ABC123',
            'customer_name' => 'Receipt Tester',
            'customer_email' => 'receipt@example.com',
            'customer_phone' => '09170000000',
            'delivery_address' => 'Quezon City',
            'notes' => 'Leave at the gate.',
            'payment_method' => 'cash_on_delivery',
            'status' => 'pending',
            'subtotal' => 250,
            'delivery_fee' => 49,
            'total_amount' => 299,
            'ordered_at' => now(),
        ]);

        $order->items()->create([
            'item_name' => 'Burger Combo',
            'price' => 250,
            'quantity' => 1,
            'line_total' => 250,
        ]);

        $response = $this->actingAs($user)->get(route('orders.receipt', $order));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertDownload('FoodHub-'.$order->order_number.'-receipt.pdf');
        $this->assertStringContainsString('FoodHub Order Receipt', $response->streamedContent());
    }
}
