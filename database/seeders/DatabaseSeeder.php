<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Client;

class DatabaseSeeder extends Seeder
{
    public function run(){
        User::factory()->create([
            'name'=>'Admin','email'=>'admin@example.com','password'=>bcrypt('password'),'role'=>'admin'
        ]);
        User::factory()->create([
            'name'=>'Vendeur','email'=>'vendeur@example.com','password'=>bcrypt('password'),'role'=>'vendeur'
        ]);

        $cat = Category::create(['name'=>'Smartphones','description'=>'Téléphones mobiles','user_id'=>1]);
        Product::create(['marque'=>'Poco','modele'=>'X5','price'=>120000,'stock'=>10,'category_id'=>$cat->id]);
        Product::create(['marque'=>'Samsung','modele'=>'A14','price'=>90000,'stock'=>8,'category_id'=>$cat->id]);

        Client::create(['name'=>'Client Test','email'=>'client@example.com','phone'=>'679000000','loyaltyPoints'=>0]);
    }
}
