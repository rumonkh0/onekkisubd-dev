<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\BannerCategory;
use Toastr;
class BannerCategoryController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:banner-category-list|banner-category-create|banner-category-edit|banner-category-delete', ['only' => ['index','store']]);
         $this->middleware('permission:banner-category-create', ['only' => ['create','store']]);
         $this->middleware('permission:banner-category-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:banner-category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = BannerCategory::orderByRaw("FIELD(placement, 'hero_slider', 'hero_right_top', 'hero_right_bottom_left', 'hero_right_bottom_right', 'footer_top') = 0, FIELD(placement, 'hero_slider', 'hero_right_top', 'hero_right_bottom_left', 'hero_right_bottom_right', 'footer_top'), id ASC")->get();
        return view('backEnd.banner.category.index',compact('data'));
    }
    public function create()
    {
        $categories = BannerCategory::orderBy('id','DESC')->select('id','name','placement')->get();
        return view('backEnd.banner.category.create',compact('categories'));
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'placement' => ['required', Rule::in(array_keys(BannerCategory::PLACEMENTS))],
        ]);
        $input = $request->only(['name', 'placement']);
        $input['status'] = $request->status ? 1 : 0;
        BannerCategory::create($input);
        Toastr::success('Success','Data insert successfully');
        return redirect()->route('banner_category.index');
    }
    
    public function edit($id)
    {
        $edit_data = BannerCategory::findOrFail($id);
        return view('backEnd.banner.category.edit',compact('edit_data'));
    }
    
    public function update(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:banner_categories,id',
            'name' => 'required|string|max:255',
            'placement' => ['required', Rule::in(array_keys(BannerCategory::PLACEMENTS))],
        ]);
        $update_data = BannerCategory::findOrFail($request->id);
        $input = $request->only(['name', 'placement']);
        $input['status'] = $request->status?1:0;
        $update_data->update($input);

        Toastr::success('Success','Data update successfully');
        return redirect()->route('banner_category.index');
    }
 
    public function inactive(Request $request)
    {
        $inactive = BannerCategory::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = BannerCategory::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = BannerCategory::findOrFail($request->hidden_id);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
}
