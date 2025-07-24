<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use App\Models\User;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Course/Index', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Course/Create', [
            'categories' => Category::select('id', 'name')->get(),
            'users' => User::select('id', 'name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'level' => 'required|in:beginner,intermediate,advanced',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'status' => 'required|in:draft,published',
            'demo' => 'nullable|url|max:255',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = $this->uploadAndHashImage($request->file('image'));
        }

        $slug = $this->generateUniqueSlug($validated['title']);

        Course::create([
            ...$validated,
            'slug' => $slug,
            'image' => $imageName,
            'demo' => $request->input('demo'),
        ]);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->load(['user', 'category']);

        $modules = Module::where('course_id', $course->id)
            ->with(['lessons' => fn($q) => $q->orderBy('order')])
            ->paginate(10);

        $modules->getCollection()->transform(fn($module) => [
            ...$module->toArray(),
            'lessons' => $module->lessons ?? [],
        ]);

        return Inertia::render('Admin/Course/Show', [
            'course' => $course,
            'modules' => $modules,
        ]);
    }

    public function edit(Course $course)
    {
        $course->load(['user', 'category']);

        return Inertia::render('Admin/Course/Edit', [
            'course' => $course,
            'categories' => Category::select('id', 'name')->get(),
            'users' => User::select('id', 'name')->get(),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'level' => 'required|in:beginner,intermediate,advanced',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'status' => 'required|in:draft,published',
            'demo' => 'nullable|url|max:255',
        ]);

        // Ambil nama file asli dari database
        $imageName = $course->getOriginal('image');

        // HANYA update image jika ada file baru
        if ($request->hasFile('image')) {
            // Hapus file lama jika ada
            if ($imageName) {
                $this->deleteImageFile($imageName);
            }

            $imageName = $this->uploadAndHashImage($request->file('image'));
        }

        $slug = $this->generateUniqueSlug($validated['title'], $course->id);

        // Siapkan data untuk update
        $updateData = [
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'level' => $validated['level'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'],
            'status' => $validated['status'],
            'slug' => $slug,
            'demo' => $request->input('demo'),
        ];

        // HANYA tambahkan image jika ada perubahan
        if ($request->hasFile('image')) {
            $updateData['image'] = $imageName;
        }

        $course->update($updateData);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        if ($course->image) {
            $this->deleteImageFile($course->image);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil dihapus.');
    }

    /**
     * Upload image dan return hashed filename
     */
    private function uploadAndHashImage($file): string
    {
        // Generate nama file dengan hash
        $extension = $file->getClientOriginalExtension();
        $hashedName = hash('sha256', $file->getClientOriginalName() . time()) . '.' . $extension;

        // Upload file dengan nama yang sudah di-hash ke folder course
        $file->storeAs('course', $hashedName, 'public');

        // Return hanya nama file (karena accessor akan handle URL)
        return $hashedName;
    }

    /**
     * Hapus file berdasarkan filename
     */
    private function deleteImageFile(string $filename): void
    {
        // Hapus file dari storage/course/
        if (Storage::disk('public')->exists('course/' . $filename)) {
            Storage::disk('public')->delete('course/' . $filename);
        }
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        $query = Course::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $count++;
            $query = Course::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return $slug;
    }
}
