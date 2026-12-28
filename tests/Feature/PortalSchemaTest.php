<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Registration;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_models_can_be_created_with_factories(): void
    {
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
        $this->assertTrue(User::factory()->editor()->create()->isEditor());
        $this->assertNotNull(News::factory()->create());
        $this->assertNotNull(Announcement::factory()->create());
        $this->assertNotNull(StudyProgram::factory()->create());
        $this->assertNotNull(Facility::factory()->create());
        $this->assertNotNull(SiteSetting::factory()->create());

        $webinar = Webinar::factory()->create();
        Registration::factory()->count(2)->for($webinar)->create();

        $this->assertCount(2, $webinar->fresh()->registrations);
    }

    public function test_registration_email_must_be_unique_per_webinar(): void
    {
        $webinar = Webinar::factory()->create();
        $otherWebinar = Webinar::factory()->create();

        Registration::factory()->for($webinar)->create([
            'email' => 'peserta@example.com',
        ]);

        Registration::factory()->for($otherWebinar)->create([
            'email' => 'peserta@example.com',
        ]);

        $duplicateRejected = false;

        try {
            Registration::factory()->for($webinar)->create([
                'email' => 'peserta@example.com',
            ]);
        } catch (QueryException) {
            $duplicateRejected = true;
        }

        $this->assertTrue($duplicateRejected);
        $this->assertDatabaseCount('registrations', 2);
    }
}
