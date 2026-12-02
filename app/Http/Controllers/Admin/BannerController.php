<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BannerCategory;
use App\Models\Banner;
use Toastr;
use Image;
use File;
class BannerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:banner-list|banner-create|banner-edit|banner-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:banner-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:banner-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:banner-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = Banner::orderBy('id', 'DESC')->with('category')->get();
        return view('backEnd.banner.index', compact('data'));
    }
    public function create()
    {
        $categories = BannerCategory::orderByRaw("FIELD(placement, 'hero_slider', 'hero_right_top', 'hero_right_bottom_left', 'hero_right_bottom_right', 'footer_top') = 0, FIELD(placement, 'hero_slider', 'hero_right_top', 'hero_right_bottom_left', 'hero_right_bottom_right', 'footer_top'), id ASC")
            ->select('id', 'name', 'placement')
            ->get();
        return view('backEnd.banner.create', compact('categories'));
    }
    private const DEVICE_PREFIXES = [
        'image' => 'pc',
        'tablet_image' => 'tab',
        'mobile_image' => 'mob',
    ];

    /**
     * Handle optional responsive banner uploads without deleting existing files until DB write succeeds.
     *
     * @return array{paths: array<string, string|null>, uploaded: array<int, string>, old: array<int, string>}
     */
    private function processUploads(Request $request, ?Banner $existing = null): array
    {
        $paths = [];
        $uploaded = [];
        $old = [];

        foreach (self::DEVICE_PREFIXES as $field => $prefix) {
            if ($request->hasFile($field)) {
                $newPath = Banner::storeUploadedImage($request->file($field), $prefix);
                $paths[$field] = $newPath;
                $uploaded[] = $newPath;
                if ($existing && !empty($existing->$field)) {
                    $old[] = $existing->$field;
                }
            } else {
                $paths[$field] = $existing ? $existing->$field : null;
            }
        }

        return ['paths' => $paths, 'uploaded' => $uploaded, 'old' => $old];
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'link' => 'required|string',
            'category_id' => 'required|integer|exists:banner_categories,id',
            'image' => 'required|image',
            'tablet_image' => 'nullable|image',
            'mobile_image' => 'nullable|image',
        ]);

        $input = $request->only(['link', 'category_id']);
        $input['status'] = $request->status ? 1 : 0;

        $files = $this->processUploads($request);
        $input = array_merge($input, $files['paths']);

        try {
            Banner::create($input);
        } catch (\Throwable $e) {
            Banner::deleteUploadedFiles($files['uploaded']);
            throw $e;
        }

        Toastr::success('Success', 'Data insert successfully');
        return redirect()->route('banners.index');
    }

    public function edit($id)
    {
        $edit_data = Banner::findOrFail($id);
        $categories = BannerCategory::orderByRaw("FIELD(placement, 'hero_slider', 'hero_right_top', 'hero_right_bottom_left', 'hero_right_bottom_right', 'footer_top') = 0, FIELD(placement, 'hero_slider', 'hero_right_top', 'hero_right_bottom_left', 'hero_right_bottom_right', 'footer_top'), id ASC")
            ->select('id', 'name', 'placement')
            ->get();
        return view('backEnd.banner.edit', compact('edit_data', 'categories'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:banners,id',
            'link' => 'required|string',
            'category_id' => 'required|integer|exists:banner_categories,id',
            'image' => 'nullable|image',
            'tablet_image' => 'nullable|image',
            'mobile_image' => 'nullable|image',
        ]);

        $update_data = Banner::findOrFail($request->id);
        $input = $request->only(['link', 'category_id']);
        $input['status'] = $request->status ? 1 : 0;

        $files = $this->processUploads($request, $update_data);
        $input = array_merge($input, $files['paths']);

        try {
            $update_data->update($input);
        } catch (\Throwable $e) {
            Banner::deleteUploadedFiles($files['uploaded']);
            throw $e;
        }

        Banner::deleteUploadedFiles($files['old']);

        Toastr::success('Success', 'Data update successfully');
        return redirect()->route('banners.index');
    }

    public function inactive(Request $request)
    {
        $inactive = Banner::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = Banner::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $delete_data = Banner::findOrFail($request->hidden_id);
        $filesToDelete = [
            $delete_data->image,
            $delete_data->tablet_image,
            $delete_data->mobile_image,
        ];
        $delete_data->delete();
        Banner::deleteUploadedFiles($filesToDelete);

        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
}
