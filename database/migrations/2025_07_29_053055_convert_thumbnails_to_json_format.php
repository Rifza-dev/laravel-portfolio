<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('projects')->get()->each(function ($project) {
            if (!empty($project->thumbnails) && is_string($project->thumbnails)) {
                // Convert old string to JSON string like: ["old_value"]
                $jsonValue = json_encode([$project->thumbnails]);
                DB::table('projects')->where('id', $project->id)->update([
                    'thumbnails' => $jsonValue
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::table('projects')->get()->each(function ($project) {
            $array = json_decode($project->thumbnails, true);
            if (is_array($array)) {
                DB::table('projects')->where('id', $project->id)->update([
                    'thumbnails' => $array[0] ?? null
                ]);
            }
        });
    }
};
