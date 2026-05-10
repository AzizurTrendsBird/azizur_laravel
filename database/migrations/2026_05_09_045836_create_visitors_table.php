<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();            
            $table->string('full_name', 100);
            $table->char('gender', 1);
            $table->text('purpose_of_visit');
            $table->longText('additional_notes');

            $table->integer('age'); // 4byte
            $table->tinyInteger('rating'); 
            $table->integer('total_visits'); 
            $table->decimal('entry_fee',8,2); 
            $table->float('temperature');

            $table->boolean('is_approved')->default(false);
            $table->boolean('is_registration_need')->default(0);

            $table->date('visit_date'); 
            $table->time('entry_time'); 
            $table->dateTime('exit_date_time');     
            $table->year('visit_year');

            $table->foreignId('user_id')->constrained();
            // $table->foreignId('department_id')->nullable()->constrained();   

            $table->json('details_about_visitors');
            $table->enum('status', ['pending', 'approved', 'rejected']);





            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::dropIfExists('visitors');

    }
};
