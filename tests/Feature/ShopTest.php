<?php

namespace Tests\Feature;

use App\Models\Computer;
use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_computer_flow(): void
    {
        $this->post('/customers', ['first_name' => 'Ana', 'last_name' => 'Novak', 'phone' => '041 123 456'])
            ->assertRedirect();
        $customer = Customer::first();

        $this->post('/computers', [
            'customer_id' => $customer->id,
            'brand' => 'Lenovo',
            'model' => 'ThinkPad T14',
            'problem' => 'Ne prižge se.',
            'received_at' => '2026-12-10T10:00',
        ])->assertRedirect();
        $computer = Computer::first();
        $this->assertSame('in_progress', $computer->status());

        $this->get('/computers')->assertOk()->assertSee('ThinkPad T14')->assertSee('V delu');
        $this->get('/computers?status=completed')->assertOk()->assertDontSee('ThinkPad T14');
        $this->get('/computers?search=Novak')->assertOk()->assertSee('ThinkPad T14');
        $this->get("/computers/{$computer->id}")->assertOk()->assertSee('Ne prižge se.');
        $this->get("/computers/{$computer->id}/edit")->assertOk();
        $this->get("/computers/create?customer_id={$customer->id}")->assertOk();
        $this->get('/')->assertOk()->assertSee('ThinkPad T14');
        $this->get('/computers?search=' . $computer->number())->assertOk()->assertSee('ThinkPad T14');
        $this->get("/computers/{$computer->id}/receipt")->assertOk()->assertSee('Prevzemni list');
        $this->patch("/computers/{$computer->id}/complete")->assertRedirect();
        $this->assertSame('completed', $computer->fresh()->status());
        $this->patch("/computers/{$computer->id}/pick-up")->assertRedirect();
        $this->assertSame('picked_up', $computer->fresh()->status());
        $this->get('/customers')->assertOk()->assertSee('Novak');
        $this->get("/customers/{$customer->id}")->assertOk()->assertSee('ThinkPad T14');

        // prevzet brez dokončanja ni dovoljen
        $this->put("/computers/{$computer->id}", [
            'customer_id' => $customer->id, 'brand' => 'Lenovo', 'problem' => 'x',
            'received_at' => '2026-12-10T10:00', 'picked_up_at' => '2026-12-12T10:00',
        ])->assertSessionHasErrors('completed_at');

        // dokončan pred prejemom ni dovoljen
        $this->put("/computers/{$computer->id}", [
            'customer_id' => $customer->id, 'brand' => 'Lenovo', 'problem' => 'x',
            'received_at' => '2026-12-10T10:00', 'completed_at' => '2026-12-09T10:00',
        ])->assertSessionHasErrors('completed_at');

        $this->put("/computers/{$computer->id}", [
            'customer_id' => $customer->id, 'brand' => 'Lenovo', 'problem' => 'x', 'estimated_price' => '49.90',
            'received_at' => '2026-12-10T10:00', 'completed_at' => '2026-12-11T10:00', 'picked_up_at' => '2026-12-12T10:00',
        ])->assertSessionHasNoErrors();
        $this->assertSame('picked_up', $computer->fresh()->status());

        // dodatno popravilo
        $this->post("/computers/{$computer->id}/extra-repairs", ['description' => 'Namestitev Windows 11 Pro', 'price' => '60'])
            ->assertSessionHasNoErrors();
        $this->post("/computers/{$computer->id}/extra-repairs", ['description' => ''])
            ->assertSessionHasErrors(['description', 'price']);
        $this->assertEquals(109.90, $computer->fresh()->totalPrice());
        $this->get("/computers/{$computer->id}")->assertSee('Namestitev Windows 11 Pro')->assertSee('109,90 €');
        $this->get("/computers/{$computer->id}/edit")->assertSee('Namestitev Windows 11 Pro');
        $extra = $computer->extraRepairs()->first();
        $this->delete("/extra-repairs/{$extra->id}")->assertRedirect();
        $this->assertEquals(49.90, $computer->fresh()->totalPrice());

        $this->delete("/customers/{$customer->id}")->assertRedirect('/customers');
        $this->assertSoftDeleted($customer);
        $this->assertSoftDeleted($computer);
    }

    public function test_customer_can_be_company_or_person(): void
    {
        // brez imena in brez podjetja ne gre
        $this->post('/customers', ['phone' => '041 000 000'])
            ->assertSessionHasErrors(['first_name', 'last_name']);

        // samo podjetje je dovolj
        $this->post('/customers', ['company' => 'Arhitektura Kos d.o.o.', 'tax_number' => 'SI48213957'])
            ->assertSessionHasNoErrors();
        $company = Customer::first();
        $this->assertTrue($company->isCompany());
        $this->assertSame('Arhitektura Kos d.o.o.', $company->fullName());
        $this->get('/customers')->assertSee('Arhitektura Kos d.o.o.');
        $this->get("/customers/{$company->id}")->assertSee('SI48213957');
    }

    public function test_seeder_runs(): void
    {
        $this->seed();
        $this->assertSame(5, Customer::count());
        $this->get('/')->assertOk()->assertSee('ThinkSystem SR650 V3');
        $this->get('/computers')->assertOk();
    }
}
