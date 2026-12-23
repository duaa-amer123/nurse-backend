<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (DB::table('categories')->count() === 0) {
            foreach (['Fundamentals', 'Medical Surgical', 'Pediatrics', 'Pharmacology'] as $name) {
                $row
