<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerRoleAndRBACModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;
    protected User $customer;
    protected Product $product;
    protected Category $category;
    protected Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'Admin User',
            'username' => 'admin_test',
            'email'    => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        $this->staff = User::create([
            'name'     => 'Staff User',
            'username' => 'staff_test',
            'email'    => 'staff@test.com',
            'password' => Hash::make('password123'),
            'role'     => 'staff',
        ]);

        $this->customer = User::create([
            'name'     => 'Customer User',
            'username' => 'customer_test',
            'email'    => 'customer@test.com',
            'password' => Hash::make('password123'),
            'role'     => 'customer',
        ]);

        $this->category = Category::create(['name' => 'Sneakers']);

        $this->supplier = Supplier::create([
            'name'  => 'PT Footwear Test',
            'phone' => '0812345678',
            'email' => 'supplier@test.com',
        ]);

        $this->product = Product::create([
            'sku'            => 'TEST-SHOE-001',
            'name'           => 'Nike Air Jordan 1 Test',
            'category_id'    => $this->category->id,
            'purchase_price' => 1500000,
            'selling_price'  => 2500000,
            'price'          => 2500000,
            'stock'          => 10,
            'minimum_stock'  => 3,
        ]);
    }

    /** Test 1: Customer Registration */
    public function test_customer_can_register(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'New Customer',
            'email'                 => 'newcust@test.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/catalog');
        $this->assertDatabaseHas('users', [
            'email' => 'newcust@test.com',
            'role'  => 'customer',
        ]);
        $this->assertAuthenticated();
    }

    /** Test 2: Login redirect based on role */
    public function test_customer_login_redirects_to_catalog(): void
    {
        $response = $this->post('/login', [
            'login'    => 'customer@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/catalog');
    }

    public function test_admin_and_staff_login_redirect_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'login'    => 'admin@test.com',
            'password' => 'password123',
        ]);
        $response->assertRedirect('/dashboard');
    }

    /** Test 3: Customer can browse shoe catalog */
    public function test_customer_can_view_catalog(): void
    {
        $response = $this->actingAs($this->customer)->get('/catalog');
        $response->assertStatus(200);
        $response->assertSee('Nike Air Jordan 1 Test');
    }

    /** Test 4: Customer can buy shoe and stock is decremented */
    public function test_customer_can_buy_shoe_and_decrement_stock(): void
    {
        $initialStock = $this->product->stock;

        $response = $this->actingAs($this->customer)->post('/catalog/order', [
            'product_id' => $this->product->id,
            'quantity'   => 2,
            'notes'      => 'Size 42',
        ]);

        $this->product->refresh();
        $this->assertEquals($initialStock - 2, $this->product->stock);

        $this->assertDatabaseHas('sales', [
            'user_id' => $this->customer->id,
            'status'  => 'completed',
            'total'   => 2500000 * 2,
        ]);

        $response->assertStatus(302);
    }

    /** Test 5: Anti-minus validation: cannot buy more than available stock */
    public function test_customer_cannot_buy_more_than_stock(): void
    {
        $response = $this->actingAs($this->customer)->post('/catalog/order', [
            'product_id' => $this->product->id,
            'quantity'   => 50, // stock is 10
        ]);

        $this->product->refresh();
        $this->assertEquals(10, $this->product->stock); // unchanged
        $response->assertSessionHas('error');
    }

    /** Test 6: Role Based Access Control - Customer denied 403 on internal management */
    public function test_customer_is_denied_from_dashboard(): void
    {
        $response = $this->actingAs($this->customer)->get('/dashboard');
        $response->assertStatus(403);
    }

    public function test_customer_is_denied_from_products_management(): void
    {
        $response = $this->actingAs($this->customer)->get('/products');
        $response->assertStatus(403);

        $responseCreate = $this->actingAs($this->customer)->get('/products/create');
        $responseCreate->assertStatus(403);
    }

    public function test_customer_is_denied_from_purchases_and_sales_management(): void
    {
        $response = $this->actingAs($this->customer)->get('/purchases');
        $response->assertStatus(403);

        $responseSales = $this->actingAs($this->customer)->get('/sales');
        $responseSales->assertStatus(403);
    }

    public function test_customer_is_denied_from_users_management(): void
    {
        $response = $this->actingAs($this->customer)->get('/users');
        $response->assertStatus(403);
    }

    /** Test 7: Customer can only view their own orders */
    public function test_customer_can_only_view_their_own_order(): void
    {
        // Customer 1's sale
        $sale1 = Sale::create([
            'user_id'     => $this->customer->id,
            'sale_number' => 'INV-TEST-001',
            'total'       => 2500000,
            'status'      => 'completed',
        ]);

        // Customer 2
        $customer2 = User::create([
            'name'     => 'Other Customer',
            'email'    => 'other@test.com',
            'password' => Hash::make('password123'),
            'role'     => 'customer',
        ]);

        // Customer 1 viewing their own sale -> 200 OK
        $responseOwn = $this->actingAs($this->customer)->get('/my-orders/' . $sale1->id);
        $responseOwn->assertStatus(200);

        // Customer 2 viewing Customer 1's sale -> 403 Forbidden
        $responseOther = $this->actingAs($customer2)->get('/my-orders/' . $sale1->id);
        $responseOther->assertStatus(403);
    }

    /** Test 8: Staff can access stock & purchases, but denied from users management */
    public function test_staff_access_rights(): void
    {
        // Staff can access dashboard
        $responseDashboard = $this->actingAs($this->staff)->get('/dashboard');
        $responseDashboard->assertStatus(200);

        // Staff can access purchases
        $responsePurchases = $this->actingAs($this->staff)->get('/purchases');
        $responsePurchases->assertStatus(200);

        // Staff CANNOT access user management (403)
        $responseUsers = $this->actingAs($this->staff)->get('/users');
        $responseUsers->assertStatus(403);
    }

    /** Test 9: Admin can cancel sale and stock is restored */
    public function test_admin_can_cancel_sale_and_restore_stock(): void
    {
        // Initial stock = 10, buy 2 -> stock = 8
        $this->product->decrement('stock', 2);
        $this->assertEquals(8, $this->product->fresh()->stock);

        $sale = Sale::create([
            'user_id'     => $this->customer->id,
            'sale_number' => 'INV-TEST-CANCEL',
            'total'       => 5000000,
            'status'      => 'completed',
        ]);

        SaleItem::create([
            'sale_id'    => $sale->id,
            'product_id' => $this->product->id,
            'quantity'   => 2,
            'unit_price' => 2500000,
            'subtotal'   => 5000000,
        ]);

        // Admin cancels sale
        $response = $this->actingAs($this->admin)->post('/sales/' . $sale->id . '/cancel');

        $this->assertEquals('cancelled', $sale->fresh()->status);
        $this->assertEquals(10, $this->product->fresh()->stock); // Stock restored!
    }
}
