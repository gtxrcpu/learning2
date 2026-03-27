<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index(Request $request)
    {
        $query = Tugas::with(['institusi'])
            ->where('tipe', 'latihan');

        // Search
        if ($search = $request->get('search')) {
            $query->where('judul', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', (bool) $request->status);
        }

        // Filter by price type
        if ($request->has('price_type')) {
            if ($request->price_type === 'free') {
                $query->where('is_free', true);
            } elseif ($request->price_type === 'paid') {
                $query->where('is_free', false);
            }
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'name_asc' => $query->orderBy('judul'),
            'name_desc' => $query->orderByDesc('judul'),
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $courses = $query->paginate(15)->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Show form for creating a new course.
     */
    public function create()
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'durasi' => 'nullable|integer|min:1|max:9999',
            'is_free' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'discount_start' => 'nullable|date',
            'discount_end' => 'nullable|date|after_or_equal:discount_start',
            'coupon_code' => 'nullable|string|max:50|unique:coupons,code',
            'coupon_value' => 'nullable|integer|min:1|max:100',
            'status' => 'required|boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ], [
            'judul.required' => 'Nama course wajib diisi.',
            'judul.max' => 'Nama course maksimal 255 karakter.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'durasi.min' => 'Durasi minimal 1 menit.',
            'cover_image.image' => 'File harus berupa gambar.',
            'cover_image.max' => 'Ukuran gambar maksimal 2MB.',
            'waktu_selesai.after_or_equal' => 'Waktu selesai harus setelah atau sama dengan waktu mulai.',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['tipe'] = 'latihan';

        // If free, set price to null
        if ($validated['is_free']) {
            $validated['price'] = null;
        }

        // Handle cover upload
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $course = Tugas::create($validated);

        // Create default sesi
        \App\Models\Sesi::create([
            'tugas_id' => $course->id,
            'nama' => 'Sesi 1',
            'jumlah_soal' => 0,
        ]);

        // Handle Coupon Creation
        if (!empty($request->coupon_code) && !empty($request->coupon_value)) {
            \App\Models\Coupon::create([
                'code' => strtoupper($request->coupon_code),
                'type' => 'percentage',
                'value' => $request->coupon_value,
                'tugas_id' => $course->id,
                'is_active' => true,
            ]);
        }

        return redirect()->route('admin.courses.index')
            ->with('success', "Course \"{$course->judul}\" berhasil dibuat!");
    }

    /**
     * Show the form for editing a course.
     */
    public function edit(string $id)
    {
        $course = Tugas::with(['sesi'])->findOrFail($id);
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, string $id)
    {
        $course = Tugas::findOrFail($id);
        $coupon = $course->coupons()->first();
        $couponIdRule = $coupon ? ',' . $coupon->id : '';

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'waktu_mulai' => 'nullable|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
            'durasi' => 'nullable|integer|min:1|max:9999',
            'is_free' => 'required|boolean',
            'price' => 'nullable|numeric|min:0',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'discount_start' => 'nullable|date',
            'discount_end' => 'nullable|date|after_or_equal:discount_start',
            'coupon_code' => 'nullable|string|max:50|unique:coupons,code' . $couponIdRule,
            'coupon_value' => 'nullable|integer|min:1|max:100',
            'status' => 'required|boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ], [
            'judul.required' => 'Nama course wajib diisi.',
            'judul.max' => 'Nama course maksimal 255 karakter.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'durasi.min' => 'Durasi minimal 1 menit.',
            'cover_image.image' => 'File harus berupa gambar.',
            'cover_image.max' => 'Ukuran gambar maksimal 2MB.',
            'waktu_selesai.after_or_equal' => 'Waktu selesai harus setelah atau sama dengan waktu mulai.',
        ]);

        // If free, set price to null
        if ($validated['is_free']) {
            $validated['price'] = null;
        }

        // Handle cover upload
        if ($request->hasFile('cover_image')) {
            if ($course->cover_image && Storage::disk('public')->exists($course->cover_image)) {
                Storage::disk('public')->delete($course->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $course->update($validated);

        // Handle Coupon Updates
        if (!empty($validated['coupon_code']) && !empty($validated['coupon_value'])) {
            if ($coupon) {
                $coupon->update([
                    'code' => strtoupper($validated['coupon_code']),
                    'value' => $validated['coupon_value'],
                ]);
            } else {
                \App\Models\Coupon::create([
                    'code' => strtoupper($validated['coupon_code']),
                    'type' => 'percentage',
                    'value' => $validated['coupon_value'],
                    'tugas_id' => $course->id,
                    'is_active' => true,
                ]);
            }
        } elseif ($coupon) {
            // Delete the coupon if inputs were cleared
            $coupon->delete();
        }

        return redirect()->route('admin.courses.edit', $course->id)
            ->with('success', 'Course berhasil diperbarui!');
    }

    /**
     * Remove the specified course.
     */
    public function destroy(string $id)
    {
        $course = Tugas::findOrFail($id);

        if ($course->cover_image && Storage::disk('public')->exists($course->cover_image)) {
            Storage::disk('public')->delete($course->cover_image);
        }

        $judul = $course->judul;
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', "Course \"{$judul}\" berhasil dihapus!");
    }

    /**
     * Toggle active/inactive status via AJAX.
     */
    public function toggleStatus(string $id)
    {
        $course = Tugas::findOrFail($id);
        $course->update(['status' => !$course->status]);

        return response()->json([
            'success' => true,
            'status' => $course->status,
            'message' => $course->status ? 'Course diaktifkan.' : 'Course dinonaktifkan.',
        ]);
    }

    /**
     * Delete cover image only.
     */
    public function deleteCover(string $id)
    {
        $course = Tugas::findOrFail($id);

        if ($course->cover_image && Storage::disk('public')->exists($course->cover_image)) {
            Storage::disk('public')->delete($course->cover_image);
            $course->update(['cover_image' => null]);
            return response()->json(['success' => true, 'message' => 'Cover berhasil dihapus.']);
        }

        return response()->json(['success' => false, 'message' => 'Cover tidak ditemukan.'], 404);
    }
}
