
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contribution_information_data', function (Blueprint $table) {
            $table->enum('information_type', [
                'ADD_INFORMATION',
                'ADD_SOURCES',
                'SUGGEST_CORRECTION',
                'ADD_VISUAL_MATERIALS',
            ])->default('ADD_INFORMATION')
              ->after('contribution_id');
        });
    }

    public function down(): void
    {
        Schema::table('contribution_information_data', function (Blueprint $table) {
            $table->dropColumn('information_type');
        });
    }
};
