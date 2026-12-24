<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. The CV row gets starting text, edited from the admin panel.
     */
    public function up(): void
    {
        Schema::table('cvs', function (Blueprint $table) {
            $table->text('footer_credit')->nullable();
            $table->text('footer_disclaimer')->nullable();
        });

        DB::table('cvs')->update([
            'footer_credit' => '<p>Built with <a href="https://laravel.com">Laravel</a> and <a href="https://filamentphp.com">Filament</a>, '
                .'with help from <a href="https://claude.com">Claude</a>. '
                .'Set in <a href="https://fonts.bunny.net/family/instrument-sans">Instrument Sans</a> '
                .'and <a href="https://github.com/microsoft/cascadia-code">Cascadia Mono</a>.</p>',
            'footer_disclaimer' => '<p>Opinions in notes are my own, not those of any employer. '
                .'Project details are shared with permission, and some are simplified or anonymised. '
                .'Product names and logos in screenshots belong to their owners. '
                .'Code samples are provided as-is, without warranty.</p>',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cvs', function (Blueprint $table) {
            $table->dropColumn(['footer_credit', 'footer_disclaimer']);
        });
    }
};
