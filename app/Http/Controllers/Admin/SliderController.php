<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSliderRequest;
use App\Models\Slider;
use App\Support\AdminPagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(): View
    {
        return view('admin.sliders.index', [
            'sliders' => Slider::query()->orderBy('sort_order')->orderBy('id')->paginate(AdminPagination::perPage(15)),
        ]);
    }

    public function create(): View
    {
        return view('admin.sliders.form', ['slider' => new Slider]);
    }

    public function store(StoreSliderRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['desktop_image', 'mobile_image']);
        $paths = [];
        try {
            foreach (['desktop_image', 'mobile_image'] as $field) {
                $paths[] = $data[$field] = $this->storeImage($request->file($field));
            }
            Slider::query()->create($data);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($paths);
            throw $exception;
        }

        return redirect()->route('admin.sliders.index')->with('success', 'Slider created.');
    }

    public function edit(Slider $slider): View
    {
        return view('admin.sliders.form', compact('slider'));
    }

    public function update(StoreSliderRequest $request, Slider $slider): RedirectResponse
    {
        $data = $request->safe()->except(['desktop_image', 'mobile_image']);
        $newPaths = [];
        $oldPaths = [];
        try {
            foreach (['desktop_image', 'mobile_image'] as $field) {
                if ($request->file($field) instanceof UploadedFile) {
                    $oldPaths[] = $slider->{$field};
                    $newPaths[] = $data[$field] = $this->storeImage($request->file($field));
                }
            }
            $slider->update($data);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($newPaths);
            throw $exception;
        }
        Storage::disk('public')->delete($oldPaths);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated.');
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $paths = [$slider->desktop_image, $slider->mobile_image];
        $slider->delete();
        Storage::disk('public')->delete($paths);

        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('sliders', 'public');
        if (! is_string($path)) {
            abort(500, 'The slider image could not be stored.');
        }

        return $path;
    }
}
