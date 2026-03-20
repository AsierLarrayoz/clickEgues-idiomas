<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function update($lang)
    {
        if (in_array($lang, ['es', 'eu'])) {
            Session::put('locale', $lang);
        }

        return back();
    }
}
