
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * The original NITA migration already creates levy_amount.
     * No rename is required.
     */
    public function up(): void
    {
        //
    }

    /**
     * Nothing needs to be reversed because up() makes no changes.
     */
    public function down(): void
    {
        //
    }
};
