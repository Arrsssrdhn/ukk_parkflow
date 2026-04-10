Schema::create('transaksi', function (Blueprint $table) {
    $table->id();
    $table->string('plat');
    $table->string('jenis');
    $table->time('jam_masuk');
    $table->time('jam_keluar')->nullable();
    $table->integer('durasi')->nullable();
    $table->integer('biaya')->nullable();
    $table->string('status')->default('aktif');
    $table->timestamps();
});