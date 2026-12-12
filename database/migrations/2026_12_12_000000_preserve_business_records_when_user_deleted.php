<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $userForeignKeys = [
        ['invoices', 'user_id'],
        ['pembelians', 'user_id'],
        ['finance_records', 'created_by'],
    ];

    public function up(): void
    {
        foreach ($this->userForeignKeys as [$tableName, $columnName]) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->dropForeign([$columnName]);
                $table->unsignedBigInteger($columnName)->nullable()->change();
                $table->foreign($columnName)->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->userForeignKeys as [$tableName, $columnName]) {
            if (DB::table($tableName)->whereNull($columnName)->exists()) {
                throw new \RuntimeException(
                    "Cannot restore the required {$tableName}.{$columnName} user reference while null records exist."
                );
            }
        }

        foreach ($this->userForeignKeys as [$tableName, $columnName]) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->dropForeign([$columnName]);
                $table->unsignedBigInteger($columnName)->nullable(false)->change();
                $table->foreign($columnName)->references('id')->on('users')->cascadeOnDelete();
            });
        }
    }
};
