<?php

namespace App\Exceptions;

use RuntimeException;

class AturanBisnisException extends RuntimeException
{
    public function __construct(string $message, public array $detail = [])
    {
        parent::__construct($message);
    }

    // Laravel memakai method ini untuk membuat respons: JSON untuk APK, redirect untuk web.
        public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json(['pesan' => $this->getMessage(), 'detail' => $this->detail], 422);
        }

        $baris = [$this->getMessage()];

        foreach ((array) $this->detail as $d) {
            $baris[] = is_array($d)
                ? '- ' . implode(', ', array_map(fn ($v) => is_scalar($v) ? $v : '', $d))
                : '- ' . $d;
        }

        return back()->withInput()->withErrors(['aturan' => $baris]);
    }
}