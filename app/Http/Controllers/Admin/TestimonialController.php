<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::query()
            ->latest()
            ->paginate(12);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:300'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        Testimonial::create([
            'image_path' => $this->storeImage($request),
            'customer_name' => $data['customer_name'] ?? null,
            'caption' => $data['caption'] ?? null,
            'is_visible' => $request->boolean('is_visible', true),
        ]);

        return back()->with('success', 'Foto testimoni berhasil ditambahkan.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'caption' => ['nullable', 'string', 'max:300'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        $updateData = [
            'customer_name' => $data['customer_name'] ?? null,
            'caption' => $data['caption'] ?? null,
            'is_visible' => $request->boolean('is_visible'),
        ];

        if ($request->hasFile('image')) {
            $this->deleteImage($testimonial->image_path);
            $updateData['image_path'] = $this->storeImage($request);
        }

        $testimonial->update($updateData);

        return back()->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->deleteImage($testimonial->image_path);
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    private function storeImage(Request $request): string
    {
        $directory = public_path('uploads/testimonials');
        File::ensureDirectoryExists($directory);

        $file = $request->file('image');
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return 'uploads/testimonials/' . $fileName;
    }

    private function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        File::delete(public_path($path));
    }
}
