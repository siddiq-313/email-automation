<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Recipient;
use App\Models\SenderEmail;
use App\Services\CampaignPreparationService;
use App\Services\CsvImportService;
use App\Mail\CampaignMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailAutomationTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_identifies_email_column_header()
    {
        $campaign = Campaign::create([
            'name' => 'Test Campaign',
            'subject' => 'Hello {email}',
            'body' => 'Welcome {email} to our service!',
            'interval_minutes' => 5,
        ]);

        SenderEmail::create([
            'name' => 'Sender 1',
            'email' => 'sender1@example.com',
            'app_password' => 'secret_app_pass',
            'is_active' => true,
        ]);

        $csvContent = "name,email\nJohn Doe,john@example.com\nJane Doe,jane@example.com\n";
        $file = UploadedFile::fake()->createWithContent('recipients.csv', $csvContent);

        $importService = app(CsvImportService::class);
        $importService->import($file, $campaign);

        $this->assertDatabaseHas('recipients', ['email' => 'john@example.com']);
        $this->assertDatabaseHas('recipients', ['email' => 'jane@example.com']);
        $this->assertEquals(2, $campaign->fresh()->total_recipients);
    }

    public function test_csv_import_without_headers_defaults_to_first_column()
    {
        $campaign = Campaign::create([
            'name' => 'Test Campaign 2',
            'subject' => 'Hello',
            'body' => 'Body',
            'interval_minutes' => 5,
        ]);

        SenderEmail::create([
            'name' => 'Sender 1',
            'email' => 'sender1@example.com',
            'app_password' => 'secret_app_pass',
            'is_active' => true,
        ]);

        $csvContent = "first@example.com\nsecond@example.com\n";
        $file = UploadedFile::fake()->createWithContent('recipients.csv', $csvContent);

        $importService = app(CsvImportService::class);
        $importService->import($file, $campaign);

        $this->assertDatabaseHas('recipients', ['email' => 'first@example.com']);
        $this->assertDatabaseHas('recipients', ['email' => 'second@example.com']);
    }

    public function test_campaign_preparation_calculates_incremental_scheduled_at()
    {
        $campaign = Campaign::create([
            'name' => 'Test Campaign',
            'subject' => 'Hello',
            'body' => 'Body',
            'interval_minutes' => 10,
        ]);

        $sender = SenderEmail::create([
            'name' => 'Sender 1',
            'email' => 'sender1@example.com',
            'app_password' => 'secret_app_pass',
            'is_active' => true,
        ]);

        $r1 = Recipient::create([
            'campaign_id' => $campaign->id,
            'email' => 'john@example.com',
            'sender_email_id' => $sender->id,
            'status' => 'pending',
        ]);

        $r2 = Recipient::create([
            'campaign_id' => $campaign->id,
            'email' => 'jane@example.com',
            'sender_email_id' => $sender->id,
            'status' => 'pending',
        ]);

        $prepService = app(CampaignPreparationService::class);
        $prepService->prepare($campaign);

        $r1 = $r1->fresh();
        $r2 = $r2->fresh();

        $this->assertNotNull($r1->scheduled_at);
        $this->assertNotNull($r2->scheduled_at);
        
        $diffInMinutes = abs($r1->scheduled_at->diffInMinutes($r2->scheduled_at));
        $this->assertEquals(10, $diffInMinutes);
    }

    public function test_campaign_mail_placeholder_replacement()
    {
        $campaign = Campaign::create([
            'name' => 'Test Campaign',
            'subject' => 'Hello {email}',
            'body' => 'Welcome {email} to our service!',
            'interval_minutes' => 5,
        ]);

        $recipient = new Recipient([
            'email' => 'recipient@example.com',
        ]);

        $mailable = new CampaignMail($campaign, $recipient);
        $mailable->build();

        $this->assertEquals('Hello recipient@example.com', $mailable->subject);
        $this->assertEquals('Welcome recipient@example.com to our service!', $mailable->viewData['body']);
    }
}
