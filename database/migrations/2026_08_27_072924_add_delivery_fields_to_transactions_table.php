<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {

            $table->enum('delivery_method', [
                'pickup',
                'delivery'
            ])->default('pickup')->after('status');

            $table->string('recipient_name')
                ->nullable()
                ->after('delivery_method');

            $table->string('recipient_phone')
                ->nullable()
                ->after('recipient_name');

            $table->text('delivery_address')
                ->nullable()
                ->after('recipient_phone');

            $table->string('delivery_district')
                ->nullable()
                ->after('delivery_address');

            $table->string('delivery_city')
                ->nullable()
                ->after('delivery_district');

            $table->string('postal_code')
                ->nullable()
                ->after('delivery_city');

            $table->decimal('shipping_cost', 12, 2)
                ->default(0)
                ->after('postal_code');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {

            $table->dropColumn([
                'delivery_method',
                'recipient_name',
                'recipient_phone',
                'delivery_address',
                'delivery_district',
                'delivery_city',
                'postal_code',
                'shipping_cost',
            ]);

        });
    }
};