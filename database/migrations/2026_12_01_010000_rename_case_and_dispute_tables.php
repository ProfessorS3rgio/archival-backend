<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameTables([
            'accomplish_lists' => 'administrative_cases',
            'project_lists' => 'boundary_disputes',
        ]);
    }

    public function down(): void
    {
        $this->renameTables([
            'administrative_cases' => 'accomplish_lists',
            'boundary_disputes' => 'project_lists',
        ]);
    }

    private function renameTables(array $tables): void
    {
        // Check both pairs before making any changes to avoid a partial rename.
        foreach ($tables as $from => $to) {
            if (! Schema::hasTable($from) || Schema::hasTable($to)) {
                throw new RuntimeException("Cannot rename {$from} to {$to}: source must exist and destination must not exist.");
            }
        }

        foreach ($tables as $from => $to) {
            Schema::rename($from, $to);
        }
    }
};
