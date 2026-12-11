<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Throwable;

class Handler extends ExceptionHandler
{
    // ...

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof ThrottleRequestsException) {
            return back()->with('error', '⚠️ لقد تجاوزت الحد المسموح به من المحاولات. يرجى الانتظار دقيقة.');
        }

        return parent::render($request, $exception);
    }
}
