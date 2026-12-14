<?php

use Illuminate\Database\Migrations\Migration;

// This duplicate migration file was empty and caused a class-not-found error during migration resolution.
// We convert it into an anonymous no-op migration to preserve ordering without duplicating schema changes.
return new class extends Migration {
	public function up(): void
	{
		// No operation. Real columns are added by 2025_07_25_000003_add_mobile_payment_fields_to_payments_table.php
	}

	public function down(): void
	{
		// No operation.
	}
};

