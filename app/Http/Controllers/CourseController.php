<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\CartItem;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    /**
     * Show marketing/detail page for un-enrolled courses.
     */
    public function show(Tugas $course)
    {
        $user = Auth::user();

        // If user already owns it, redirect to the learning portal / cover page directly
        $enrolledIds = $user->getEnrolledCourseIds() ?? [];
        if (in_array($course->id, $enrolledIds)) {
            return redirect()->route('tryout.cover', $course->id)->with('info', 'Anda telah memiliki course ini.');
        }

        $totalSoal = $course->sesi->sum('jumlah_soal');
        return view('student.course_detail', compact('course', 'totalSoal'));
    }

    /**
     * Enroll student into a free course.
     * Paid courses must go through buyIntent().
     */
    public function enroll(Request $request, Tugas $course)
    {
        $user = Auth::user();

        // Guard: course must be active
        if (!$course->status) {
            return back()->with('error', 'Course ini tidak tersedia.');
        }

        // Guard: course must be free
        if (!$course->is_free) {
            return back()->with('error', 'Course ini berbayar. Silakan gunakan tombol Beli Course.');
        }

        // Guard: already enrolled
        $existing = CourseEnrollment::where('user_id', $user->id)
            ->where('tugas_id', $course->id)
            ->first();

        if ($existing) {
            return back()->with('info', 'Anda sudah terdaftar di course ini.');
        }

        DB::transaction(function () use ($user, $course) {
            CourseEnrollment::create([
                'user_id' => $user->id,
                'tugas_id' => $course->id,
                'payment_status' => 'free',
                'enrolled_at' => now(),
            ]);

            // Increment enrollment count
            $course->increment('enrollment_count');
        });

        return redirect()->route('home')
            ->with('success', "Berhasil mengambil course \"" . $course->judul . "\". Selamat belajar!");
    }

    /**
     * Initiate purchase for a paid course.
     * This is a placeholder — integrate payment gateway here.
     */
    public function buyIntent(Request $request, Tugas $course)
    {
        $user = Auth::user();

        // Guard: course must be active
        if (!$course->status) {
            return back()->with('error', 'Course ini tidak tersedia.');
        }

        // Guard: course must be paid
        if ($course->is_free) {
            return redirect()->route('course.enroll', $course->id)
                ->with('info', 'Course ini gratis! Langsung diambil.');
        }

        // Guard: already enrolled
        $existing = CourseEnrollment::where('user_id', $user->id)
            ->where('tugas_id', $course->id)
            ->whereIn('payment_status', ['paid', 'free'])
            ->first();

        if ($existing) {
            return back()->with('info', 'Anda sudah terdaftar di course ini.');
        }

        // Add to cart and redirect to checkout page with QRIS integration
        CartItem::firstOrCreate(['user_id' => $user->id, 'tugas_id' => $course->id]);
        return redirect()->route('checkout.index');
    }
}
