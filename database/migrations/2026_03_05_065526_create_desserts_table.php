<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desserts', function (Blueprint $table) {
            $table->id();                  //1
            $table->string('name');        //2 ชื่อขนม
            $table->string('category');    //3 ประเภท
            $table->text('description');   //4 รายละเอียด
            $table->decimal('price',8,2);  //5 ราคา
            $table->integer('stock');      //6 จำนวน
            $table->string('flavor');      //7 รสชาติ
            $table->string('size');        //8 ขนาด
            $table->integer('calories');   //9 แคลอรี่
            $table->boolean('is_available'); //10 มีขายไหม
            $table->string('image');       //11 รูปภาพ
            $table->date('production_date'); //12 วันที่ผลิต
            $table->date('expiry_date');   //13 วันหมดอายุ
            $table->string('origin');      //14 แหล่งที่มา
            $table->timestamps();          //15 created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desserts');
    }
};
