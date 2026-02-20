<?php
use Illuminate\Support\Str;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('vehicules', function (Blueprint $table) {
        $table->string('image')->nullable()->after('couleur');
          $table->decimal('prix_journalier', 10, 2)->default(0)->after('image');
        //   $table->integer('prix_journalier')->after('image');  
    });
}

public function down()
{
    Schema::table('vehicules', function (Blueprint $table) {
        $table->dropColumn('image');
         $table->dropColumn('prix_journalier');
    });
}

};
