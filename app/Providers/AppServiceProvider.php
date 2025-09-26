<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
   {   
        // $setting = Setting::firstOr(function(){
        //         return Setting::create([
        //             "name"=>"شركة AiTech",
        //             "description"=>"شركة AiTech للبرمجيات ",
        //             "address"=>"مصر-الجيزة-6_اكتوبر - الحصري",
        //             "phone"=>"01153135063",
        //             "email"=>"onlyoneallam@gmail.com",
        //             "facebook"=>"https://www.facebook.com/mohammed.allam.1610/",
        //             "instagram"=>"https://www.instagram.com/mohammed.allam.1610/",
        //             "tiktok"=>"https://www.tiktok.com/@muhammedallam07",
        //             "youtube"=>"https://www.youtube.com/channel/UCyzuclYSW6iFVXCYgoTJ-LA",
        //             "twitter"=>"https://twitter.com/MuhammedAl51446",
        //         ]);

        //     });
        //     view()->share('setting', $setting);
    }

}
