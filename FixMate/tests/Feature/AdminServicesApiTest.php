<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminServicesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_api_requires_admin_access(): void
    {
        $url = $this->servicesUrl();
        $this->getJson($url)->assertUnauthorized();
        $this->actingAs(User::factory()->create())->getJson($url)->assertForbidden();
    }

    public function test_admin_can_manage_services_through_the_api(): void
    {
        $url = $this->servicesUrl();
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $category = Category::factory()->create();

        $this->get(route('admin.admin-services'))->assertOk()->assertSee('data-service-api=', false);
        $this->postJson($url, [])->assertUnprocessable()->assertJsonValidationErrors('image');

        $service = $this->post($url, [
            'name' => 'صيانة أبواب',
            'description' => 'إصلاح أبواب المنازل',
            'category_id' => $category->id,
            'image' => $this->fakeImage('door.png'),
        ], ['Accept' => 'application/json'])->assertCreated()->json('data');
        Storage::disk('public')->assertExists($service['image']);

        $this->getJson($url.'?'.http_build_query(['search' => 'أبواب']))
            ->assertOk()->assertJsonPath('data.0.id', $service['id'])->assertJsonStructure(['html']);

        $item = $url.'/'.$service['id'];
        $this->post($item, [
            '_method' => 'PUT',
            'name' => 'صيانة أبواب ونوافذ',
            'description' => 'إصلاح وتركيب',
            'category_id' => $category->id,
            'image' => $this->fakeImage('window.png'),
        ], ['Accept' => 'application/json'])->assertOk()
            ->assertJsonPath('data.name', 'صيانة أبواب ونوافذ');
        Storage::disk('public')->assertMissing($service['image']);

        for ($attempt = 0; $attempt < 2; $attempt++) {
            $this->putJson($item.'/status', ['is_active' => false])->assertOk();
        }

        $this->getJson($url.'?status=inactive')->assertJsonPath('data.0.id', $service['id']);
        $this->deleteJson($item)->assertNoContent();
        $this->getJson($url.'?status=inactive')->assertJsonCount(0, 'data');
    }

    public function test_search_explains_conflicting_filters_and_can_match_a_category_name(): void
    {
        $url = $this->servicesUrl();
        $this->actingAs(User::factory()->admin()->create());
        $electricity = Category::factory()->create(['name' => 'الكهرباء']);
        $cooling = Category::factory()->create(['name' => 'صيانة المكيفات']);
        $service = Service::factory()->for($cooling)->create(['name' => 'تنظيف فلاتر التبريد', 'is_active' => true]);
        $query = ['search' => 'صيانة المكيفات', 'status' => 'active'];

        $empty = $this->getJson($url.'?'.http_build_query($query + ['category_id' => $electricity->id]))
            ->assertOk()->assertJsonPath('total', 0);
        $this->assertStringContainsString('data-clear-service-filters', $empty->json('html'));

        $this->getJson($url.'?'.http_build_query($query))->assertOk()
            ->assertJsonPath('data.0.id', $service->id);
    }

    private function fakeImage(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    private function servicesUrl(): string
    {
        if (! Route::has('api.admin.services.index')) {
            $this->markTestSkipped('The admin services API is not registered in this checkout.');
        }

        return route('api.admin.services.index');
    }
}
