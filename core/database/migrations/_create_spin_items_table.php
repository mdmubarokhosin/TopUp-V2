public function up()
{
    Schema::create('spin_items', function (Blueprint $table) {
        $table->id();
        $table->string('name'); 
        $table->string('type')->default('text'); 
        $table->decimal('value', 10, 2)->default(0); 
        $table->integer('probability'); 
        $table->string('bg_color')->default('#ffffff'); 
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}