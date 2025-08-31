<?php
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $cats = Category::all();
        foreach ($cats as $c) {
            for ($j=1;$j<=8;$j++) {
                Product::updateOrCreate(['slug'=>'product-'.$c->id.'-'.$j], [
                    'name'=>'Product '.$c->id.'-'.$j,
                    'slug'=>'product-'.$c->id.'-'.$j,
                    'price'=>rand(100,900),
                    'description'=>'Description for product '.$c->id.'-'.$j,
                    'category_id'=>$c->id
                ]);
            }
        }
    }
}
