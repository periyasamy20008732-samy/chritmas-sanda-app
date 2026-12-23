<?php

namespace Tests\Feature;

use App\Mail\SandaSelected;
use App\Models\Sanda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SandaSelectionVisibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_login_sees_select_sanda_but_not_view_sanda(): void
    {
        $user = User::factory()->create([
            'employee_code' => 'EMP001',
            'password' => 'password',
        ]);
        User::factory()->create(['employee_code' => 'EMP002']);

        $this->post('/login', [
            'employee_code' => 'EMP001',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Select Sanda')
            ->assertDontSee('View Sanda');
    }

    public function test_user_with_a_selection_sees_view_and_cannot_select_again(): void
    {
        $user = User::factory()->create(['employee_code' => 'EMP001']);
        $employee = User::factory()->create(['employee_code' => 'EMP002']);
        Sanda::create([
            'user_id' => $user->id,
            'employee_id' => $employee->id,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('View Sanda')
            ->assertDontSee('Select Sanda');

        $this->get(route('sanda.select'))
            ->assertRedirect(route('sanda.view'));

        $this->post(route('sanda.store'), ['employee_id' => $employee->id])
            ->assertRedirect(route('sanda.view'));

        $this->assertSame(1, Sanda::where('user_id', $user->id)->count());
    }

    public function test_selecting_a_sanda_sends_notification_email(): void
    {
        Mail::fake();

        $user = User::factory()->create(['employee_code' => 'EMP001']);
        $employee = User::factory()->create([
            'employee_code' => 'EMP002',
            'email' => 'employee@example.com',
        ]);

        $this->actingAs($user)
            ->post(route('sanda.store'), ['employee_id' => $employee->id])
            ->assertRedirect(route('sanda.view'))
            ->assertSessionHas('success');

        Mail::assertSent(SandaSelected::class, function (SandaSelected $mail) use ($employee) {
            return $mail->hasTo($employee->email);
        });
    }
}
