<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminDashboardApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Route::has('api.admin.dashboard')) {
            $this->markTestSkipped('This checkout does not register the admin API.');
        }
    }

    public function test_admin_web_pages_and_api_fragments_render(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $booking = Booking::factory()->paid()->create();
        $payment = Payment::whereBelongsTo($booking)->firstOrFail();
        $message = ContactMessage::factory()->create();

        $pages = [
            ['dashboard', 'dashboard'],
            ['wallet.index', 'wallet.index'],
            ['admin.Users', 'users.index'],
            ['bookings.index', 'bookings.index'],
            ['bookings.show', 'bookings.show', $booking],
            ['cancellations.index', 'cancellations.index'],
            ['messages.index', 'messages.index'],
            ['messages.show', 'messages.show', $message],
            ['reviews.index', 'reviews.index'],
            ['payments.index', 'payments.index'],
            ['payments.show', 'payments.show', $payment],
            ['admin-applications', 'applications.index'],
            ['refunds.index', 'refunds.index'],
            ['service-requests.index', 'service-requests.index'],
        ];

        foreach ($pages as $page) {
            [$web, $api, $model] = array_pad($page, 3, []);
            $this->get(route('admin.'.$web, $model))->assertOk()
                ->assertSee('data-admin-api-content', false);
            $response = $this->getJson(route('api.admin.'.$api, $model))->assertOk();
            $this->assertStringContainsString('admin-sidebar', $response->json('html'), $api);
            $this->assertStringNotContainsString('<!doctype html>', $response->json('html'), $api);
        }

        $this->getJson(route('api.admin.dashboard.activity', 'reviews'))->assertOk()->assertJsonStructure(['html', 'next']);
        $this->getJson(route('api.admin.dashboard.activity', 'refunds'))->assertOk()->assertJsonStructure(['html', 'next']);
    }

    public function test_admin_api_supports_search_and_admin_mutations(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create(['first_name' => 'UniqueName']);
        $message = ContactMessage::factory()->create();
        $booking = Booking::factory()->pending()->create();
        $this->actingAs($admin);

        $this->withHeader('Referer', route('admin.admin.Users'))
            ->getJson(route('api.admin.users.index', ['search' => 'UniqueName']))->assertOk()
            ->assertJsonPath('pagination.total', 1)->assertJsonPath('data.0.id', $customer->id)
            ->assertJsonMissingPath('data.0.password');
        $this->putJson(route('api.admin.users.toggle-status', $customer), ['status' => 'inactive'])->assertOk();
        $this->putJson(route('api.admin.users.toggle-status', $customer), ['status' => 'inactive'])->assertOk();
        $this->assertSame('inactive', $customer->fresh()->status);
        $this->putJson(route('api.admin.users.toggle-status', $admin), ['status' => 'inactive'])->assertUnprocessable();
        $this->putJson(route('api.admin.booking-settings.deposit'), ['deposit_percentage' => 25])->assertOk();
        $this->getJson(route('api.admin.bookings.index'))->assertOk()->assertJsonPath('depositPercentage', 25);
        $this->deleteJson(route('api.admin.bookings.destroy', $booking))->assertOk();
        $this->getJson(route('api.admin.bookings.show', $booking))->assertOk();
        $this->patchJson(route('api.admin.messages.update', $message))->assertOk();
        $this->patchJson(route('api.admin.messages.update', $message))->assertUnprocessable();
        $this->assertSame('reviewed', $message->fresh()->status);
    }

    public function test_overview_dialogs_paginate_only_entries_outside_the_preview(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        foreach (['reviews' => [Review::class, 'comment'], 'refunds' => [RefundRequest::class, 'reason']] as $type => [$model, $field]) {
            for ($i = 1; $i <= 13; $i++) {
                $model::factory()->create([$field => "Activity entry {$i}.", 'created_at' => now()->addMinutes($i)]);
            }

            $page = $this->getJson(route('api.admin.dashboard.activity', $type))->assertOk();
            $this->assertStringNotContainsString('Activity entry 13.', $page->json('html'));
            $this->assertStringNotContainsString('Activity entry 12.', $page->json('html'));
            $this->assertStringContainsString('Activity entry 11.', $page->json('html'));
            $this->assertStringNotContainsString('Activity entry 1.', $page->json('html'));
            $last = $this->getJson($page->json('next'))->assertOk()->assertJsonPath('next', null);
            $this->assertStringContainsString('Activity entry 1.', $last->json('html'));
        }
    }

    public function test_admin_api_rejects_guests_and_customers(): void
    {
        $this->getJson(route('api.admin.dashboard'))->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        $this->getJson(route('api.admin.dashboard'))->assertForbidden();
        $this->putJson(route('api.admin.booking-settings.deposit'), ['deposit_percentage' => 25])->assertForbidden();
    }
}
