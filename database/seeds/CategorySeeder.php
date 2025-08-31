<?php
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        for ($i=1;$i<=3;$i++) {
            Category::updateOrCreate(['slug'=>'category-'.$i], ['name'=>'Category '.$i,'slug'=>'category-'.$i]);
        }
    }
}
