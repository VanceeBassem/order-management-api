<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\Models\User;

class PaymentTest extends TestCase
{
  /**
   * A basic feature test example.
   */
  public function test_example(): void
  {
    $response = $this->get('/');

    $response->assertStatus(200);
  }
  public function test_payment_only_for_confirmed_orders()
  {
    $user = User::factory()->create();

    $order = Order::factory()->create([
      'user_id' => $user->id,
      'status' => 'pending',
    ]);

    $response = $this
      ->actingAs($user, 'api')
      ->postJson('/api/payments', [
        'order_id' => $order->id,
        'payment_method' => 'credit_card',
      ]);

    $response->assertStatus(422)
      ->assertJson([
        'message' => 'Payments only allowed for confirmed orders'
      ]);
  }
}
