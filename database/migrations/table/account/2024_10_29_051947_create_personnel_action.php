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
        Schema::create('personnel_action', function (Blueprint $table) {
            $table->id();
            $table->string('refferenceno', 150)->nullable();
            $table->integer('requestor')->nullable();
            $table->integer('userid')->index('idx_educational_userid')->nullable();
            $table->string('empname')->nullable();
            $table->integer('site')->nullable();
            $table->integer('unittype')->nullable();
            $table->date('effectivedate')->nullable();
            $table->string('empactiontaken', 150)->nullable();
            $table->string('currentdeptname', 150)->nullable();
            $table->string('newdeptname', 150)->nullable();
            $table->integer('newiddept')->nullable();
            $table->string('currentdeptmanager', 150)->nullable();
            $table->string('newdeptmanager', 150)->nullable();
            $table->integer('newidmngr')->nullable();
            $table->string('currentimmediatesupervisor', 150)->nullable();
            $table->string('newimmediatesupervisor', 150)->nullable();
            $table->integer('newidsuperior')->nullable();
            $table->string('currentsection', 150)->nullable();
            $table->string('newsection', 150)->nullable();
            $table->integer('newidsection')->nullable();
            $table->string('currentempstatus', 150)->nullable();
            $table->string('newempstatus', 150)->nullable();
            $table->integer('newidempstatus')->nullable();
            $table->string('currentjobcode', 150)->nullable();
            $table->string('newjobcode', 150)->nullable();
            $table->string('currentjoblevel', 150)->nullable();
            $table->string('newjoblevel', 150)->nullable();
            $table->integer('newidlvl')->nullable();
            $table->string('currentpositiontitle', 150)->nullable();
            $table->string('newpositiontitle', 150)->nullable();
            $table->integer('newidpositiontitle')->nullable();
            $table->string('currentpaygroup', 150)->nullable();
            $table->string('newpaygroup', 150)->nullable();
            $table->integer('newidpaygrp')->nullable();
            $table->string('currentlabortype')->nullable();
            $table->string('newlabortype', 150)->nullable();
            $table->integer('newidlabor')->nullable();
            $table->string('currentbasepay', 150)->nullable();
            $table->string('newbasepay', 150)->nullable();
            $table->string('currentriceallowance', 150)->nullable();
            $table->string('newriceallowance', 150)->nullable();
            $table->string('currentclothingallowance', 150)->nullable();
            $table->string('newclothingallowance', 150)->nullable();
            $table->string('currentlaundryallowance', 150)->nullable();
            $table->string('newlaundryallowance', 150)->nullable();
            $table->string('currenttotalcashcomp', 150)->nullable();
            $table->string('newtotalcashcomp', 150)->nullable();
            $table->text('remarks')->nullable();
            $table->string('createdby', 150)->nullable();
            $table->integer('idstatus')->nullable()->default(3)->comment('Approved = 1, Disapprove = 2, Pending = 3');
            $table->date('date_approve')->nullable();
            $table->date('date_created')->nullable();
            $table->time('time_created')->nullable();
            $table->string('approver1', 50)->nullable();
            $table->date('approver1_date')->nullable();
            $table->time('approver1_time')->nullable();
            $table->integer('approver1_status')->nullable();
            $table->string('approver2', 50)->nullable();
            $table->date('approver2_date')->nullable();
            $table->time('approver2_time')->nullable();
            $table->integer('approver2_status')->nullable();
            $table->string('approver3', 50)->nullable();
            $table->date('approver3_date')->nullable();
            $table->time('approver3_time')->nullable();
            $table->integer('approver3_status')->nullable();
            $table->string('approver4', 50)->nullable();
            $table->date('approver4_date')->nullable();
            $table->time('approver4_time')->nullable();
            $table->integer('approver4_status')->nullable();
            $table->string('approver5', 50)->nullable();
            $table->date('approver5_date')->nullable();
            $table->time('approver5_time')->nullable();
            $table->integer('approver5_status')->nullable();
            $table->string('approver6', 50)->nullable();
            $table->date('approver6_date')->nullable();
            $table->time('approver6_time')->nullable();
            $table->integer('approver6_status')->nullable();
            $table->string('approver7', 50)->nullable();
            $table->date('approver7_date')->nullable();
            $table->time('approver7_time')->nullable();
            $table->integer('approver7_status')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('pay_date')->nullable();
            $table->string('jobdescfile', 50)->nullable();
            $table->string('jobdescdoc', 50)->nullable()->default(0);
            $table->string('perfapprfile', 50)->nullable();
            $table->string('perfapprdoc', 50)->nullable()->default(0);
            $table->string('promfile', 50)->nullable();
            $table->string('promdoc', 50)->nullable()->default(0);
            $table->integer('iscancel')->nullable()->default(0);
            $table->text('reason')->nullable();
            $table->integer('201update')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_action');
    }
};
