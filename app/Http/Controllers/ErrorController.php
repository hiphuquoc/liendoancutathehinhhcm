<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class ErrorController extends Controller
{
    public static function error404(): Response
    {
        $request = request();
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response('Not Found', 404);
        }

        return response()
            ->view('errors.not-found', [], 404)
            ->header('X-Robots-Tag', 'noindex, follow');
    }
}
