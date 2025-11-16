<?php

namespace App\Http\Controllers;
use App\Models\Captcha;
use Illuminate\Http\Request;

class CaptchaController extends Controller
{
    public function index()
    {
        $captchas = Captcha::latest()->orderBy('latter','ASC')->get();
        $letters = \App\Models\Captcha::selectRaw("LEFT(latter, 1) as first_char")
            ->distinct()
            ->pluck('first_char')
            ->filter()
            ->map(fn($c) => strtoupper($c))
            ->unique()
            ->sort(function ($a, $b) {
                $isLetterA = ctype_alpha($a);
                $isLetterB = ctype_alpha($b);
                if ($isLetterA && !$isLetterB) return -1;
                if (!$isLetterA && $isLetterB) return 1;
                return strcmp($a, $b);
            })
            ->values();
        return view('index')->with([
            'captchas' => $captchas,
            'letters'=>$letters
        ]);
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,gif|max:2048',
            'latter' => 'required|string|max:10',
            'case' => 'required|in:upper,lower,number',
        ]);
        $path = $request->file('image')->store('captchas', 'public');
        Captcha::create([
            'image' => $path,
            'latter' => $request->latter,
            'case' => $request->case,
        ]);
        return redirect()->route('captcha')->with('success', 'Captcha created successfully.');
    }
}
