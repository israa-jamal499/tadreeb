<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Training;
use App\Models\User;
use App\Support\Notify;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /** الأشخاص المسموح للمستخدم يراسلهم: المرتبطون معه بتدريب، والمنسق متاح للجميع */
    public static function contacts(User $u)
    {
        $ids = collect();
        $trainings = match ($u->role) {
            'student' => Training::where('student_id', $u->id)->with('company')->get(),
            'company' => Training::where('company_id', optional($u->company)->id)->get(),
            'supervisor' => Training::where('supervisor_id', $u->id)->get(),
            default => Training::with('company')->get(),
        };
        foreach ($trainings as $t) {
            $ids->push($t->student_id, $t->supervisor_id, optional($t->company)->user_id);
        }
        if ($u->role === 'admin') {
            $ids = $ids->merge(User::where('role', '!=', 'admin')->pluck('id'));
        } else {
            $ids = $ids->merge(User::where('role', 'admin')->pluck('id'));
        }
        // وأي شخص راسله سابقًا
        $ids = $ids->merge(Message::where('receiver_id', $u->id)->pluck('sender_id'));

        return User::whereIn('id', $ids->filter()->unique()->reject(fn ($id) => $id == $u->id))->orderBy('name')->get();
    }

    public function index(Request $request)
    {
        $me = $request->user();
        $contacts = self::contacts($me)->map(function ($c) use ($me) {
            $c->last = Message::where(fn ($q) => $q->where('sender_id', $me->id)->where('receiver_id', $c->id))
                ->orWhere(fn ($q) => $q->where('sender_id', $c->id)->where('receiver_id', $me->id))->latest()->first();
            $c->unread = Message::where('sender_id', $c->id)->where('receiver_id', $me->id)->whereNull('read_at')->count();

            return $c;
        })->sortByDesc(fn ($c) => optional($c->last)->created_at ?? '0');

        return view('messages.index', ['contacts' => $contacts, 'active' => null, 'thread' => collect()]);
    }

    public function show(Request $request, User $user)
    {
        $me = $request->user();
        abort_unless(self::contacts($me)->contains('id', $user->id), 403);

        Message::where('sender_id', $user->id)->where('receiver_id', $me->id)->whereNull('read_at')->update(['read_at' => now()]);
        $thread = Message::where(fn ($q) => $q->where('sender_id', $me->id)->where('receiver_id', $user->id))
            ->orWhere(fn ($q) => $q->where('sender_id', $user->id)->where('receiver_id', $me->id))->oldest()->get();

        $index = $this->index($request)->getData();

        return view('messages.index', ['contacts' => $index['contacts'], 'active' => $user, 'thread' => $thread]);
    }

    public function store(Request $request, User $user)
    {
        $me = $request->user();
        abort_unless(self::contacts($me)->contains('id', $user->id), 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']], [], ['body' => 'الرسالة']);

        Message::create(['sender_id' => $me->id, 'receiver_id' => $user->id, 'body' => $data['body']]);
        Notify::send($user, 'رسالة جديدة من ' . $me->name, mb_strimwidth($data['body'], 0, 80, '…'), route('messages.show', $me));

        return redirect()->route('messages.show', $user);
    }
}
