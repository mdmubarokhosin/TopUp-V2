public function up()
{
    Schema::create('spin_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        $table->foreignId('spin_item_id')->constrained()->onDelete('cascade');
        $table->string('reward_name'); 
        $table->timestamps(); 
    });
}