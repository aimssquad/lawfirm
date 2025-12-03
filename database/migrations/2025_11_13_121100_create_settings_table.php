<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, email, number, boolean, json
            $table->string('group')->default('general'); // general, mail, firm, appearance
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('settings')->insert([
            // Firm Information
            ['key' => 'firm_name', 'value' => 'Law Firm Management', 'type' => 'text', 'group' => 'firm', 'description' => 'Firm Name', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'firm_logo', 'value' => null, 'type' => 'image', 'group' => 'firm', 'description' => 'Firm Logo', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'firm_address', 'value' => null, 'type' => 'text', 'group' => 'firm', 'description' => 'Firm Address', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'firm_phone', 'value' => null, 'type' => 'text', 'group' => 'firm', 'description' => 'Firm Phone', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'firm_email', 'value' => null, 'type' => 'email', 'group' => 'firm', 'description' => 'Firm Email', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'firm_website', 'value' => null, 'type' => 'text', 'group' => 'firm', 'description' => 'Firm Website', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'firm_tax_id', 'value' => null, 'type' => 'text', 'group' => 'firm', 'description' => 'Tax ID', 'created_at' => now(), 'updated_at' => now()],

            // Mail Settings
            ['key' => 'mail_from_name', 'value' => 'Law Firm Management', 'type' => 'text', 'group' => 'mail', 'description' => 'Mail From Name', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'mail_from_email', 'value' => 'noreply@lawfirm.com', 'type' => 'email', 'group' => 'mail', 'description' => 'Mail From Email', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'mail_signature', 'value' => 'Best Regards,\nLaw Firm Management Team', 'type' => 'text', 'group' => 'mail', 'description' => 'Email Signature', 'created_at' => now(), 'updated_at' => now()],

            // Email Templates
            ['key' => 'bill_email_subject', 'value' => 'Invoice #{bill_number} from {firm_name}', 'type' => 'text', 'group' => 'mail', 'description' => 'Bill Email Subject Template', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'bill_email_template', 'value' => 'default', 'type' => 'text', 'group' => 'mail', 'description' => 'Bill Email Template', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'task_reminder_subject', 'value' => 'Task Reminder: {task_title}', 'type' => 'text', 'group' => 'mail', 'description' => 'Task Reminder Subject', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'event_reminder_subject', 'value' => 'Event Reminder: {event_title}', 'type' => 'text', 'group' => 'mail', 'description' => 'Event Reminder Subject', 'created_at' => now(), 'updated_at' => now()],

            // Appearance
            ['key' => 'primary_color', 'value' => '#2563eb', 'type' => 'text', 'group' => 'appearance', 'description' => 'Primary Color', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'secondary_color', 'value' => '#64748b', 'type' => 'text', 'group' => 'appearance', 'description' => 'Secondary Color', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
