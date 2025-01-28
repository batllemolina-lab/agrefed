<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table)
        {
            $table->id('project_id');
            $table->string('project_code', 100);
            $table->string('project_name', 255);
            $table->string('company_name', 255);
            $table->string('contact_person', 255);
            $table->string('contact_email', 255);
            $table->integer('division_id');
            $table->tinyInteger('status')->default(1);
            $table->integer('technical_id');
            $table->timestamps('offer_expiration_date', 0)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('projects');
    }

}
