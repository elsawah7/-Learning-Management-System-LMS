<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request; // عشان نقدر نضيف الماكروز على الـ Request
use Illuminate\Support\Facades\URL; // للوصول لعناوين URL
use Illuminate\Support\Facades\Log; // لتسجيل أي رسائل في الـ log

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // هنا ممكن تسجل أي service bindings أو singletons
        // دلوقتي فاضي، ما بنعملش حاجة هنا
    }

    public function boot()
    {
        // تعريف macro جديد على Request اسمه hasValidSignature
        // ده نفس اللي موجود في Laravel أصلاً، لكن بنضيفه هنا عشان نتجنب خطأ "Too few arguments"
        Request::macro('hasValidSignature', function (bool $absolute = true) {

            // تسجيل رسالة في الـ log عشان نتأكد إن الماكرو بيتنفذ فعلاً
            Log::info('hasValidSignature called with absolute: ' . $absolute);

            /** @var \Illuminate\Http\Request $this */
            // $this هنا عبارة عن Request الحالي

            $route = $this->route(); // استدعاء الـ route المرتبط بالـ request

            if (!$route) {
                // لو ما فيش route مرتبط بالـ request، نرجع false
                return false;
            }

            $key = config('app.key'); // المفتاح السري للتطبيق، بيستخدم في توليد التوقيع
            $url = $absolute ? URL::full() : URL::path(); // نحصل على URL كامل أو جزئي حسب المتغير $absolute
            $signature = $this->query('signature'); // نجيب قيمة الـ signature من الـ query parameter

            // نتحقق من صحة التوقيع: نقارن بين قيمة الـ signature والهاش المحسوب
            return $signature === hash_hmac('sha256', $url, $key);
        });
    }
}
