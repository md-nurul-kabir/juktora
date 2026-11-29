<?php
namespace Database\Factories;
use App\Models\SitePage;
use Illuminate\Database\Eloquent\Factories\Factory;
class SitePageFactory extends Factory { protected $model=SitePage::class; public function definition(): array { return ['slug'=>'about','title'=>'About our sourcing team','subtitle'=>'Editable page introduction','hero_image'=>null,'body'=>'<p>We coordinate apparel sourcing and product development.</p>','sections'=>[],'meta_title'=>null,'meta_description'=>null]; } }
