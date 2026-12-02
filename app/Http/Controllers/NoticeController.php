<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        return view('notices', ['notices' => Notice::where('user_id', $request->user()->id)->latest()->paginate(20)]);
    }

    public function open(Request $request, Notice $notice)
    {
        abort_unless($notice->user_id === $request->user()->id, 404);
        $notice->update(['read_at' => $notice->read_at ?? now()]);

        // نسمح فقط بروابط داخل المنصة
        $l = (string) $notice->link;
        $internal = str_starts_with($l, url('/') . '/') || (str_starts_with($l, '/') && ! str_starts_with($l, '//'));
        $link = $internal ? $l : route('notices.index');

        return redirect($link);
    }

    public function readAll(Request $request)
    {
        Notice::where('user_id', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return back();
    }
}
