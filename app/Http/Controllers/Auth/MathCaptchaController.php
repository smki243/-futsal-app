<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MathCaptchaController extends Controller
{
    public function generate()
    {
        $types = ['add', 'sub', 'mul'];
        $type = $types[rand(0, 2)];
        
        $n1 = rand(1, 10);
        $n2 = rand(1, 10);
        
        switch($type) {
            case 'add':
                $result = $n1 + $n2;
                $question = "$n1 + $n2";
                break;
            case 'sub':
                $n1 = max($n1, $n2);
                $n2 = min($n1, $n2);
                $result = $n1 - $n2;
                $question = "$n1 - $n2";
                break;
            case 'mul':
                $n1 = rand(1, 5);
                $n2 = rand(1, 10);
                $result = $n1 * $n2;
                $question = "$n1 x $n2";
                break;
        }
        
        Session::put('captcha_result', $result);
        
        return response()->json([
            'question' => "Berapa $question?",
        ]);
    }
    
    public static function check($value)
    {
        $stored = Session::get('captcha_result');
        Session::forget('captcha_result'); // Use only once
        return $value == $stored;
    }
}
