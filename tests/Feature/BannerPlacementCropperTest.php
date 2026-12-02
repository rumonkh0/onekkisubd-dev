<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\BannerCategory;
use App\Models\GeneralSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BannerPlacementCropperTest extends TestCase
{
    use DatabaseTransactions;

    protected ?User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::first();
    }

    public function test_general_setting_edit_renders_cropper_assets_and_slot_inputs(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }
        $gs = GeneralSetting::first();
        if (!$gs) {
            $this->markTestSkipped('No general setting found');
        }

        $response = $this->actingAs($this->admin)->get(route('settings.edit', $gs->id));

        $response->assertStatus(200);
        $response->assertSee('cropper.min.css');
        $response->assertSee('cropper.min.js');
        $response->assertSee('id="bannerCropperModal"', false);
        $response->assertSee('data-placement="hero_slider"', false);
        $response->assertSee('data-placement="hero_right_top"', false);
        $response->assertSee('data-placement="hero_right_bottom_left"', false);
        $response->assertSee('data-placement="hero_right_bottom_right"', false);
        $response->assertSee('"hero_slider":', false);
        $response->assertSee('"w":1080,"h":640', false);
    }

    public function test_banner_create_and_edit_render_cropper_with_placement_source(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $createRes = $this->actingAs($this->admin)->get(route('banners.create'));
        $createRes->assertStatus(200);
        $createRes->assertSee('cropper.min.css');
        $createRes->assertSee('cropper.min.js');
        $createRes->assertSee('id="bannerCropperModal"', false);
        $createRes->assertSee('data-placement-source="#category_id"', false);
        $createRes->assertSee('data-placement="hero_right_top"', false);

        $banner = Banner::first();
        if ($banner) {
            $editRes = $this->actingAs($this->admin)->get(route('banners.edit', $banner->id));
            $editRes->assertStatus(200);
            $editRes->assertSee('id="bannerCropperModal"', false);
            $editRes->assertSee('data-placement-source="#category_id"', false);
            $editRes->assertSee('data-existing-src=', false);
        }
    }

    public function test_banner_category_store_requires_and_persists_placement(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $missingPlacement = $this->actingAs($this->admin)->post(route('banner_category.store'), [
            'name' => 'No Placement Test',
            'status' => 1,
        ]);
        $missingPlacement->assertSessionHasErrors('placement');

        $valid = $this->actingAs($this->admin)->post(route('banner_category.store'), [
            'name' => 'Test Promo Bottom Left Category',
            'placement' => 'hero_right_bottom_left',
            'status' => 1,
        ]);
        $valid->assertRedirect(route('banner_category.index'));

        $this->assertDatabaseHas('banner_categories', [
            'name' => 'Test Promo Bottom Left Category',
            'placement' => 'hero_right_bottom_left',
        ]);
    }

    public function test_banner_store_accepts_cropped_responsive_uploads(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $category = BannerCategory::where('placement', 'hero_right_top')->first();
        if (!$category) {
            $category = BannerCategory::create([
                'name' => 'Right Top Test',
                'placement' => 'hero_right_top',
                'status' => 1,
            ]);
        }

        $pcFile = UploadedFile::fake()->image('cropped-pc.jpg', 770, 312);
        $tabFile = UploadedFile::fake()->image('cropped-tab.jpg', 960, 366);
        $mobFile = UploadedFile::fake()->image('cropped-mob.jpg', 750, 286);

        $createdBanner = null;
        try {
            $res = $this->actingAs($this->admin)->post(route('banners.store'), [
                'link' => 'https://onekkisubd.com/shop',
                'category_id' => $category->id,
                'status' => 1,
                'image' => $pcFile,
                'tablet_image' => $tabFile,
                'mobile_image' => $mobFile,
            ]);

            $res->assertRedirect(route('banners.index'));

            $createdBanner = Banner::where('category_id', $category->id)
                ->where('link', 'https://onekkisubd.com/shop')
                ->latest('id')
                ->first();

            $this->assertNotNull($createdBanner);
            $this->assertNotEmpty($createdBanner->image);
            $this->assertNotEmpty($createdBanner->tablet_image);
            $this->assertNotEmpty($createdBanner->mobile_image);
        } finally {
            if ($createdBanner) {
                foreach (['image', 'tablet_image', 'mobile_image'] as $col) {
                    if ($createdBanner->$col && File::exists(base_path($createdBanner->$col))) {
                        File::delete(base_path($createdBanner->$col));
                    }
                }
            }
        }
    }

    public function test_banner_store_and_update_support_long_links_and_safe_filenames(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $category = BannerCategory::first() ?: BannerCategory::create([
            'name' => 'Long Link Test Category',
            'placement' => 'hero_slider',
            'status' => 1,
        ]);

        $longUrl = 'https://onekkisubd.com/product/royal-organic-green-tea-%E0%A6%B0%E0%A7%9F%E0%A7%8D%E0%A6%AF%E0%A6%BE%E0%A6%B2-%E0%A6%85%E0%A6%B0%E0%A7%8D%E0%A6%97%E0%A6%BE%E0%A6%A8%E0%A6%BF%E0%A6%95-%E0%A6%97%E0%A7%8D%E0%A6%B0%E0%A7%80%E0%A6%A8-%E0%A6%9F%E0%A6%BF?utm_source=facebook&utm_medium=banner&utm_campaign=winter_organic_offer_2026&fbclid=IwAR0123456789abcdefghijklmnopqrstuvwxyz';
        $this->assertGreaterThan(255, strlen($longUrl));

        $longFileName = str_repeat('royal#tea?banner_', 15) . 'image.png';
        $pcFile = UploadedFile::fake()->image($longFileName, 1080, 640);
        $replacementFile = UploadedFile::fake()->image('updated-pc-banner.png', 1080, 640);

        $banner = null;
        $pathsToCleanup = [];
        try {
            $storeRes = $this->actingAs($this->admin)->post(route('banners.store'), [
                'link' => $longUrl,
                'category_id' => $category->id,
                'image' => $pcFile, // status omitted -> inactive banner should still succeed
            ]);
            $storeRes->assertRedirect(route('banners.index'));

            $banner = Banner::where('category_id', $category->id)->latest('id')->first();
            $this->assertNotNull($banner);
            $this->assertSame($longUrl, $banner->link);
            $this->assertSame(0, (int) $banner->status);
            $this->assertLessThanOrEqual(255, strlen($banner->image));
            $this->assertStringNotContainsString('#', $banner->image);
            $this->assertStringNotContainsString('?', $banner->image);
            $pathsToCleanup[] = $banner->image;

            $evenLongerUrl = $longUrl . '&ref=' . str_repeat('a', 120);
            $updateRes = $this->actingAs($this->admin)->post(route('banners.update'), [
                'id' => $banner->id,
                'link' => $evenLongerUrl,
                'category_id' => $category->id,
                'status' => 1,
                'image' => $replacementFile,
            ]);
            $updateRes->assertRedirect(route('banners.index'));

            $banner->refresh();
            $this->assertSame($evenLongerUrl, $banner->link);
            $this->assertSame(1, (int) $banner->status);
            $pathsToCleanup[] = $banner->image;
            $this->assertFalse(File::exists(base_path($pathsToCleanup[0])));
            $this->assertTrue(File::exists(base_path($banner->image)));
        } finally {
            foreach ($pathsToCleanup as $path) {
                if ($path && File::exists(base_path($path))) {
                    File::delete(base_path($path));
                }
            }
        }
    }

    public function test_banner_validation_rejects_missing_category_and_non_images(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $notImage = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $res = $this->actingAs($this->admin)->post(route('banners.store'), [
            'link' => 'https://onekkisubd.com/shop',
            'image' => $notImage,
        ]);

        $res->assertSessionHasErrors(['category_id', 'image']);
    }

    public function test_banner_category_store_allows_inactive_status_and_validates_placement(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $res = $this->actingAs($this->admin)->post(route('banner_category.store'), [
            'name' => 'Inactive Banner Category Test',
            'placement' => 'footer_top',
        ]);
        $res->assertRedirect(route('banner_category.index'));

        $this->assertDatabaseHas('banner_categories', [
            'name' => 'Inactive Banner Category Test',
            'placement' => 'footer_top',
            'status' => 0,
        ]);

        $invalid = $this->actingAs($this->admin)->post(route('banner_category.store'), [
            'name' => 'Invalid Placement Test',
            'placement' => 'unknown_slot',
        ]);
        $invalid->assertSessionHasErrors('placement');
    }

    public function test_settings_update_supports_long_hero_banner_links(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }
        $gs = GeneralSetting::first();
        if (!$gs) {
            $this->markTestSkipped('No general setting found');
        }

        $category = BannerCategory::where('placement', 'hero_slider')->first() ?: BannerCategory::create([
            'name' => 'Hero Slider Test',
            'placement' => 'hero_slider',
            'status' => 1,
        ]);

        $longUrl = 'https://onekkisubd.com/product/' . str_repeat('green-tea-', 30);
        $slideImg = UploadedFile::fake()->image('hero-slide.png', 1080, 640);
        $createdSlide = null;

        try {
            $res = $this->actingAs($this->admin)->post(route('settings.update'), [
                'id' => $gs->id,
                'name' => $gs->name,
                'status' => $gs->status ? 1 : 0,
                'new_hero_slides' => [
                    0 => [
                        'link' => $longUrl,
                        'status' => 1,
                        'image' => $slideImg,
                    ],
                ],
            ]);

            $res->assertRedirect(route('settings.index'));

            $createdSlide = Banner::where('category_id', $category->id)
                ->where('link', $longUrl)
                ->latest('id')
                ->first();

            $this->assertNotNull($createdSlide);
            $this->assertSame($longUrl, $createdSlide->link);
        } finally {
            if ($createdSlide && $createdSlide->image && File::exists(base_path($createdSlide->image))) {
                File::delete(base_path($createdSlide->image));
            }
        }
    }

    public function test_banner_create_and_cropper_render_without_dead_switchery_script(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $createRes = $this->actingAs($this->admin)->get(route('banners.create'));
        $createRes->assertStatus(200);
        $createRes->assertDontSee("document.querySelector('.js-switch')", false);
        $createRes->assertSee("state.status === 'cropped' && matched", false);

        $catCreateRes = $this->actingAs($this->admin)->get(route('banner_category.create'));
        $catCreateRes->assertStatus(200);
        $catCreateRes->assertDontSee("document.querySelector('.js-switch')", false);
    }

    public function test_banner_destroy_removes_files_and_missing_id_returns_404(): void
    {
        if (!$this->admin) {
            $this->markTestSkipped('No admin user found');
        }

        $category = BannerCategory::first() ?: BannerCategory::create([
            'name' => 'Destroy Test Category',
            'placement' => 'hero_slider',
            'status' => 1,
        ]);

        $pcFile = UploadedFile::fake()->image('destroy-pc.png', 1080, 640);
        $mobFile = UploadedFile::fake()->image('destroy-mob.png', 750, 480);

        $banner = null;
        $paths = [];
        try {
            $this->actingAs($this->admin)->post(route('banners.store'), [
                'link' => 'https://onekkisubd.com/shop',
                'category_id' => $category->id,
                'status' => 1,
                'image' => $pcFile,
                'mobile_image' => $mobFile,
            ])->assertRedirect(route('banners.index'));

            $banner = Banner::where('category_id', $category->id)->latest('id')->first();
            $this->assertNotNull($banner);
            $paths = [$banner->image, $banner->mobile_image];
            $this->assertTrue(File::exists(base_path($banner->image)));
            $this->assertTrue(File::exists(base_path($banner->mobile_image)));

            $this->actingAs($this->admin)->post(route('banners.destroy'), [
                'hidden_id' => $banner->id,
            ])->assertRedirect();

            $this->assertDatabaseMissing('banners', ['id' => $banner->id]);
            $this->assertFalse(File::exists(base_path($paths[0])));
            $this->assertFalse(File::exists(base_path($paths[1])));

            $this->actingAs($this->admin)->get(route('banners.edit', 999999))->assertStatus(404);
        } finally {
            foreach ($paths as $path) {
                if ($path && File::exists(base_path($path))) {
                    File::delete(base_path($path));
                }
            }
        }
    }
}
