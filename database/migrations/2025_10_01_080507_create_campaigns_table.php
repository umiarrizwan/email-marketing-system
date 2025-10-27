<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');            // Campaign name, e.g. "October Deals"
            $table->string('subject');         // Email subject line
            $table->unsignedBigInteger('template_id')->nullable(); // Linked template
            $table->text('recipients')->nullable(); // Comma-separated recipient IDs or emails
            $table->enum('status', ['draft', 'scheduled', 'sent'])->default('draft');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('campaigns');
    }
};

