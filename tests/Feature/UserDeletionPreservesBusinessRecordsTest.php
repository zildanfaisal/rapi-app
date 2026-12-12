<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

test('deleting a user preserves their business records', function () {
    $user = User::factory()->create();

    $customerId = DB::table('customers')->insertGetId([
        'nama_customer' => 'Test Customer',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $supplierId = DB::table('suppliers')->insertGetId([
        'nama_supplier' => 'Test Supplier',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $invoiceId = DB::table('invoices')->insertGetId([
        'invoice_number' => 'INV-121226-TEST1',
        'customer_id' => $customerId,
        'user_id' => $user->id,
        'tanggal_invoice' => '2026-12-12',
        'tanggal_jatuh_tempo' => '2026-12-12',
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $paymentId = DB::table('pembayaran_invoices')->insertGetId([
        'invoice_id' => $invoiceId,
        'user_id' => $user->id,
        'jumlah_bayar' => 100,
        'tanggal_bayar' => '2026-12-12',
        'metode_pembayaran' => 'tunai',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $purchaseId = DB::table('pembelians')->insertGetId([
        'invoice_number' => 'PUR-121226-TEST1',
        'supplier_id' => $supplierId,
        'user_id' => $user->id,
        'tanggal_pembelian' => '2026-12-12',
        'grand_total' => 100,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $financeRecordId = DB::table('finance_records')->insertGetId([
        'tanggal' => '2026-12-12',
        'tipe' => 'income',
        'kategori' => 'Test',
        'jumlah' => 100,
        'created_by' => $user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $user->delete();

    $this->assertDatabaseHas('invoices', ['id' => $invoiceId, 'user_id' => null]);
    $this->assertDatabaseHas('pembayaran_invoices', ['id' => $paymentId, 'user_id' => null]);
    $this->assertDatabaseHas('pembelians', ['id' => $purchaseId, 'user_id' => null]);
    $this->assertDatabaseHas('finance_records', ['id' => $financeRecordId, 'created_by' => null]);
});
