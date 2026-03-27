<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BundleController extends Controller
{
    public function index(Request $request)
    {
        $query = Bundle::with('courses');

        if ($search = $request->get('search')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', (bool) $request->status);
        }

        $bundles = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bundles.index', compact('bundles'));
    }

    public function create()
    {
        $courses = Tugas::where('status', true)
            ->where('is_free', false)
            ->whereNotNull('price')
            ->orderBy('judul')
            ->get();

        return view('admin.bundles.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
            'discount_percent' => 'required|integer|min:0|max:100',
            'valid_start' => 'nullable|date',
            'valid_end' => 'nullable|date|after_or_equal:valid_start',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'course_ids' => 'required|array|min:2',
            'course_ids.*' => 'exists:tugas,id',
        ], [
            'nama.required' => 'Nama bundle wajib diisi.',
            'course_ids.required' => 'Pilih minimal 2 course untuk bundle.',
            'course_ids.min' => 'Bundle harus terdiri dari minimal 2 course.',
            'discount_percent.min' => 'Diskon tidak boleh kurang dari 0%.',
            'discount_percent.max' => 'Diskon tidak boleh lebih dari 100%.',
            'cover_image.max' => 'Ukuran cover maksimal 2MB.',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('bundles', 'public');
        }

        $validated['user_id'] = Auth::id();

        // Calculate harga_normal (sum of selected paid courses)
        $selectedCourses = Tugas::whereIn('id', $request->course_ids)->where('is_free', false)->get();
        $harga_normal = $selectedCourses->sum('price');
        $discount = (int) $request->discount_percent;
        $harga_bundle = round($harga_normal * (1 - $discount / 100), 2);

        $validated['harga_normal'] = $harga_normal;
        $validated['harga_bundle'] = $harga_bundle;
        $validated['discount_percent'] = $discount;

        $bundle = Bundle::create($validated);

        // Attach courses
        $courseIds = $request->course_ids;
        $syncData = [];
        foreach (array_values($courseIds) as $idx => $id) {
            $syncData[$id] = ['urutan' => $idx + 1];
        }
        $bundle->courses()->sync($syncData);

        return redirect()->route('admin.bundles.index')
            ->with('success', "Bundle \"{$bundle->nama}\" berhasil dibuat!");
    }

    public function edit(string $id)
    {
        $bundle = Bundle::with('courses')->findOrFail($id);
        $courses = Tugas::where('status', true)
            ->where('is_free', false)
            ->whereNotNull('price')
            ->orderBy('judul')
            ->get();

        return view('admin.bundles.edit', compact('bundle', 'courses'));
    }

    public function update(Request $request, string $id)
    {
        $bundle = Bundle::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
            'discount_percent' => 'required|integer|min:0|max:100',
            'valid_start' => 'nullable|date',
            'valid_end' => 'nullable|date|after_or_equal:valid_start',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'course_ids' => 'required|array|min:2',
            'course_ids.*' => 'exists:tugas,id',
        ], [
            'nama.required' => 'Nama bundle wajib diisi.',
            'course_ids.required' => 'Pilih minimal 2 course untuk bundle.',
            'course_ids.min' => 'Bundle harus terdiri dari minimal 2 course.',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($bundle->cover_image && Storage::disk('public')->exists($bundle->cover_image)) {
                Storage::disk('public')->delete($bundle->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('bundles', 'public');
        }

        $selectedCourses = Tugas::whereIn('id', $request->course_ids)->where('is_free', false)->get();
        $harga_normal = $selectedCourses->sum('price');
        $discount = (int) $request->discount_percent;
        $validated['harga_normal'] = $harga_normal;
        $validated['harga_bundle'] = round($harga_normal * (1 - $discount / 100), 2);
        $validated['discount_percent'] = $discount;

        $bundle->update($validated);

        $courseIds = $request->course_ids;
        $syncData = [];
        foreach (array_values($courseIds) as $idx => $id) {
            $syncData[$id] = ['urutan' => $idx + 1];
        }
        $bundle->courses()->sync($syncData);

        return redirect()->route('admin.bundles.edit', $bundle->id)
            ->with('success', 'Bundle berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $bundle = Bundle::findOrFail($id);

        if ($bundle->cover_image && Storage::disk('public')->exists($bundle->cover_image)) {
            Storage::disk('public')->delete($bundle->cover_image);
        }

        $nama = $bundle->nama;
        $bundle->delete();

        return redirect()->route('admin.bundles.index')
            ->with('success', "Bundle \"{$nama}\" berhasil dihapus!");
    }

    public function toggleStatus(string $id)
    {
        $bundle = Bundle::findOrFail($id);
        $bundle->update(['status' => !$bundle->status]);

        return response()->json([
            'success' => true,
            'status' => $bundle->status,
            'message' => $bundle->status ? 'Bundle diaktifkan.' : 'Bundle dinonaktifkan.',
        ]);
    }

    /**
     * AJAX: recalculate preview prices given selected course IDs and discount %.
     */
    public function previewPrice(Request $request)
    {
        $courseIds = $request->input('course_ids', []);
        $discount = min(100, max(0, (int) $request->input('discount_percent', 0)));

        $total = Tugas::whereIn('id', $courseIds)->where('is_free', false)->sum('price');
        $bundlePrice = round((float) $total * (1 - $discount / 100), 2);
        $savings = (float) $total - $bundlePrice;

        return response()->json([
            'harga_normal' => $total,
            'harga_bundle' => $bundlePrice,
            'savings' => $savings,
            'formatted_normal' => 'Rp ' . number_format((float) $total, 0, ',', '.'),
            'formatted_bundle' => 'Rp ' . number_format($bundlePrice, 0, ',', '.'),
            'formatted_savings' => 'Rp ' . number_format($savings, 0, ',', '.'),
        ]);
    }
}
