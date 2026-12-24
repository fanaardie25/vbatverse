<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AccountController extends Controller
{
    private const PASSWORD = ['string', 'min:12', 'max:72', 'confirmed'];

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', ...self::PASSWORD],
        ]);

        $data['email'] = Str::lower($data['email']);
        Auth::login(User::create($data));
        $request->session()->regenerate();

        return $this->afterLogin($request);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials + ['is_active' => true])) {
            return back()->onlyInput('email')->withErrors(['email' => 'Email atau kata sandi salah, atau akun tidak aktif.']);
        }
        $request->session()->regenerate();

        return $this->afterLogin($request);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $sensitive = $request->input('email') !== $user->email || $request->filled('password');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'password' => ['nullable', ...self::PASSWORD],
            'current_password' => [Rule::requiredIf($sensitive), 'nullable', 'string', 'current_password'],
        ]);

        DB::transaction(function () use ($data, $user, $sensitive) {
            $user->name = $data['name'];
            $user->email = Str::lower($data['email']);
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }
            if (filled($data['password'] ?? null)) {
                $user->password = $data['password'];
            }
            if ($sensitive) {
                $user->setRememberToken(Str::random(60));
                DB::table('password_reset_tokens')->where('email', $user->getOriginal('email'))->delete();
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }
            $user->save();
        });
        if ($sensitive) {
            $request->session()->regenerate(true);
        }

        return to_route('profile')->with('status', 'Profil berhasil diperbarui.');
    }

    public function forgot(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        try {
            DB::transaction(fn () => Password::sendResetLink($data + ['is_active' => true]));
        } catch (TransportExceptionInterface) {
            Log::warning('Pengiriman tautan reset gagal. Periksa sambungan layanan email.');
        }

        return back()->with('status', 'Jika akun aktif terdaftar, tautan akan dikirim ke email tersebut. Periksa kotak masuk dan folder spam.');
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('account.reset', ['token' => $token, 'email' => (string) $request->string('email')]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string'],
            'password' => ['required', ...self::PASSWORD],
        ]);

        $result = DB::transaction(function () use ($data) {
            DB::table('password_reset_tokens')->where('email', $data['email'])->lockForUpdate()->first();

            return Password::reset($data + ['is_active' => true], function (User $user, string $password) {
                $user->password = $password;
                $user->setRememberToken(Str::random(60));
                $user->save();
                DB::table('sessions')->where('user_id', $user->id)->delete();
                event(new PasswordReset($user));
            });
        }, 3);

        if ($result !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Tautan tidak valid atau kedaluwarsa. Minta tautan baru.']);
        }

        return to_route('login')->with('status', 'Kata sandi diperbarui. Silakan masuk.');
    }

    private function afterLogin(Request $request): RedirectResponse
    {
        $id = $request->session()->pull('entry_course');
        if ($id && $request->user()->role === 'student') {
            $course = Course::where('status', 'published')->find($id);
            if ($course) {
                return to_route('courses.show', $course->slug);
            }
        }

        return to_route('profile');
    }

    public function profile(Request $request): View
    {
        $student = $request->user();
        if ($student->isActiveAdmin()) {
            return view('account.profile');
        }

        $now = now();
        $periods = $student->subscriptions()->whereNull('revoked_at')->where('ends_at', '>', $now)
            ->with('subscriptionPlan')->orderBy('starts_at')->get();
        $period = $periods->first(fn ($item) => $item->starts_at->lte($now));
        $endsAt = $periods->last()?->ends_at;
        $courses = $student->enrollments()->withWhereHas('course', fn ($query) => $query->where('status', 'published'))
            ->latest('enrolled_at')->get();

        $bookmarks = $student->bookmarks()->with('lesson.chapter.course')->latest('id')->get()
            ->filter(fn ($item) => $student->can('learn', $item->lesson));

        $history = QuizAttempt::where('user_id', $student->id)->whereNotNull('submitted_at')
            ->latest('submitted_at')->latest('id')->paginate(10, ['*'], 'riwayat')->fragment('riwayat-kuis');

        return view('account.profile', compact('period', 'endsAt', 'courses', 'bookmarks', 'history'));
    }
}
