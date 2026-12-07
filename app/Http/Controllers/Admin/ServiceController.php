<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()
            ->withCount(['orderItems as orders_count'])
            ->when($request->search, function ($query, string $keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'price' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeServiceImage($request);
        }

        unset($data['image']);

        Service::create($data);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'price' => ['required', 'numeric', 'min:0'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteServiceImage($service);
            $data['image_path'] = $this->storeServiceImage($request);
        }

        unset($data['image']);

        $service->update($data);

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        try {
            $service->delete();
        } catch (QueryException) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pada pesanan.');
        }

        $this->deleteServiceImage($service);

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    private function storeServiceImage(Request $request): string
    {
        $directory = public_path('uploads/services');
        File::ensureDirectoryExists($directory);

        $file = $request->file('image');
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $fileName);

        return 'uploads/services/' . $fileName;
    }

    private function deleteServiceImage(Service $service): void
    {
        if (! $service->image_path) {
            return;
        }

        $path = public_path($service->image_path);

        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
