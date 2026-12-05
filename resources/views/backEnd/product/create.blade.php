@extends('backEnd.layouts.master') @section('title', 'Product Create') @section('css')
<style>
    .increment_btn,
    .remove_btn {
        margin-top: -17px;
        margin-bottom: 10px;
    }

    #taka {
        padding: 6px;
        line-height: 35px;
    }
</style>
<link href="{{ asset('public/backEnd') }}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{ asset('public/backEnd') }}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet"
    type="text/css" />
@endsection @section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill">Manage</a>
                </div>
                <h4 class="page-title">Product Create</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('products.store') }}" onsubmit="return false;" class="row" data-parsley-validate="" enctype="multipart/form-data">
                        @csrf
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name') }}" id="name" required="" />
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group mb-3">
                                <label for="product_code" class="form-label">Product Code *</label>
                                <input type="text" class="form-control @error('product_code') is-invalid @enderror"
                                    name="product_code" value="{{ old('product_code') }}" id="product_code"
                                    required="" />
                                @error('product_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col-end -->
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="category_id" class="form-label">Categories *</label>
                                <select class="form-control select2 @error('category_id') is-invalid @enderror"
                                    name="category_id" value="{{ old('category_id') }}" id="category_id" required>
                                    <option value="">Select..</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="subcategory_id" class="form-label">SubCategories (Optional)</label>
                                <select class="form-control select2 @error('subcategory_id') is-invalid @enderror"
                                    id="subcategory_id" name="subcategory_id" data-placeholder="Choose ...">
                                    <optgroup>
                                        <option value="">Select..</option>
                                    </optgroup>
                                </select>
                                @error('subcategory_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="childcategory_id" class="form-label">Child Categories (Optional)</label>
                                <select class="form-control select2 @error('childcategory_id') is-invalid @enderror"
                                    id="childcategory_id" name="childcategory_id" data-placeholder="Choose ...">
                                    <optgroup>
                                        <option value="">Select..</option>
                                    </optgroup>
                                </select>
                                @error('childcategory_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->

                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="category_id" class="form-label">Brands</label>
                                <select id="brand_id"
                                    class="form-control select2 @error('brand_id') is-invalid @enderror"
                                    value="{{ old('brand_id') }}" name="brand_id">
                                    <option value="">Select..</option>
                                    @foreach ($brands as $value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label for="purchase_price" class="form-label">Purchase Price </label>
                                <input type="text" class="form-control @error('purchase_price') is-invalid @enderror"
                                    name="purchase_price" value="0" id="purchase_price" required />
                                @error('purchase_price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col-end -->
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label for="old_price" class="form-label">Regular Price (Old Price) *</label>
                                <input type="text" class="form-control @error('old_price') is-invalid @enderror"
                                    name="old_price" value="{{ old('old_price') }}" id="old_price" />
                                @error('old_price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col-end -->
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label for="single_discount" class="form-label">Discount (TK)</label>
                                <input type="number" step="any" min="0" class="form-control"
                                    name="discount" value="{{ old('discount', 0) }}" id="single_discount" placeholder="0" />
                            </div>
                        </div>
                        <!-- col-end -->
                        <div class="col-sm-3">
                            <div class="form-group mb-3">
                                <label for="new_price" class="form-label">Discounted Sale Price *</label>
                                <input type="text" class="form-control @error('new_price') is-invalid @enderror"
                                    name="new_price" value="{{ old('new_price') }}" id="new_price" required />
                                @error('new_price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col-end -->
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="stock" class="form-label">Stock * <span id="stock_auto_badge" class="badge bg-soft-info text-info d-none" style="font-size: 11px; font-weight: normal;"><i class="fa fa-calculator me-1"></i>Auto-summed from sizes</span></label>
                                <input type="text" class="form-control @error('stock') is-invalid @enderror"
                                    name="stock" value="{{ old('stock') }}" id="stock" />
                                @error('stock')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col-end -->

                        <div class="col-sm-4 mb-3">
                            <label for="image">Image *</label>

                            <div class="input-group control-group increment">
                                <input type="file" name="productimage" id="productimage"
                                    class="form-control @error('image') is-invalid @enderror" />

                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="productimage_preview_box" class="mt-2" style="display:none;">
                                <img id="productimage_preview_img" src="" style="max-width:120px;max-height:120px;border-radius:6px;border:1px solid #ced4da;padding:2px;" alt="Selected Image">
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="pro_unit" class="form-label">Product Unit (Optional)</label>
                                <input type="text" class="form-control @error('pro_unit') is-invalid @enderror"
                                    name="pro_unit" value="{{ old('pro_unit') }}" id="pro_unit" />
                                @error('pro_unit')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="pro_video" class="form-label">Product Video (Optional)</label>
                                <input type="text" class="form-control @error('pro_video') is-invalid @enderror"
                                    name="pro_video" value="{{ old('pro_video') }}" id="pro_video" />
                                @error('pro_video')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group mb-3">
                                <label for="pro_video" class="form-label">Product Type</label>
                                <select class="form-control" id="type" name="type">
                                    <option value="">Choose</option>
                                    <option value="0">Single</option>
                                    <option value="1">Varient</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-5 mb-3 ">
                            <div class="form-group">
                                <label for="">Short Description</label>
                                <textarea name="short_des" id="short_des" rows="3" class="summernote form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group mb-3">
                                <label for="prebooking" class="form-label">Partial Payment (Optional)</label>
                                <input type="text" class="form-control @error('prebooking') is-invalid @enderror"
                                    name="prebooking" value="{{ old('prebooking') }}" id="prebooking" />
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group"
                                style="padding: 10px;padding-top: 3px;margin:0;padding-bottom:3px;width:96%;margin-left: 8px;border-radius: 8px;padding-left: 0;margin-left: -0;">
                                <label class="fileContainer">
                                    <span style="font-size: 20px;">Slider
                                        image</span>
                                </label>
                                <br>
                                <button type="button" class="btn btn-danger d-block mb-2" style="background: red">
                                    <input type="file" onchange="prevPost_Img()" name="PostImage[]"
                                        id="PostImage" multiple>
                                </button>
                            </div>
                            <div class="file">
                                <div id="prevFile" style="width: 100%;float:left;background: lightgray;min-height:10px;border-radius:6px;padding:4px;"></div>
                            </div>
                        </div>

                        <div class="col-lg-12 mb-4">
                            <div class="card">
                                <div class="card-header p-0" id="headingOne">
                                    <h5 class="mb-0">
                                        <button type="button" id="collupshead" class="btn btn-link"
                                            data-bs-toggle="collapse" data-bs-target="#collapseVariant"
                                            aria-expanded="true" aria-controls="collapseOne">
                                            <h5 class="text-uppercase m-0">Product Variant<span
                                                    class="text-danger">*</span></h5>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseVariant" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordion">
                                    <div class="card-body p-0">
                                        <table id="mediaTable" style="width: 100% !important;"
                                            class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Color</th>
                                                    <th>Image</th>
                                                    <th>Choose File</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="5">
                                                        <select id="mediavariantID" style="width: 100%;">
                                                            <option value="">Select Product Variant</option>
                                                        </select>
                                                    </td>
                                                </tr>
                                            </tfoot>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 mb-4">
                            <div class="card">
                                <div class="card-header p-0" id="headingOne">
                                    <h5 class="mb-0">
                                        <button type="button" id="collupshead" class="btn btn-link"
                                            data-bs-toggle="collapse" data-bs-target="#collapseSize"
                                            aria-expanded="true" aria-controls="collapseOne">
                                            <h5 class="text-uppercase m-0">Product Size / Weight<span
                                                    class="text-danger">*</span></h5>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseSize" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordion">
                                    <div class="card-body p-0">
                                        <table id="sizeTable" style="width: 100% !important;"
                                            class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Size / Weight</th>
                                                    <th>Quantity</th>
                                                    <th>Regular Price</th>
                                                    <th>Discount</th>
                                                    <th>Discounted Sale Price</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    {{-- Pre-created sizes select2 dropdown (commented out for manual entry)
                                                    <td colspan="5">
                                                        <select id="sizevariantID" style="width: 100%;">
                                                            <option value="">Select Product Size / Weight
                                                            </option>
                                                        </select>
                                                    </td>
                                                    --}}
                                                    <td colspan="7" class="text-start p-2">
                                                        <button type="button" class="btn btn-primary btn-sm" id="addSizeRowBtn">
                                                            <i class="fa fa-plus"></i> Add Size / Weight Manually
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tfoot>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!--col end -->

                        <!--col end -->
                        <div class="col-sm-12 mb-3">
                            <div class="form-group">
                                <label for="description" class="form-label">Description *</label>
                                <textarea name="description" id="description" rows="6"
                                    class="summernote form-control @error('description') is-invalid @enderror" required></textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->

                        <!-- col end -->
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label for="status" class="d-block">Status</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" id="status" name="status" checked />
                                    <span class="slider round"></span>
                                </label>
                                @error('status')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label for="topsale" class="d-block">Flash Sales</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" id="topsale" name="topsale" />
                                    <span class="slider round"></span>
                                </label>
                                @error('topsale')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label for="feature_product" class="d-block">Top Trending</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" id="feature_product"
                                        name="feature_product" />
                                    <span class="slider round"></span>
                                </label>
                                @error('feature_product')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label for="deal_of_theday" class="d-block">Deal Of The Day</label>
                                <label class="switch">
                                    <input type="checkbox" value="1" id="deal_of_theday"
                                        name="deal_of_theday" />
                                    <span class="slider round"></span>
                                </label>
                                @error('deal_of_theday')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <!-- col end -->

                        <div>
                            <input type="button" id="submit" class="btn btn-success" value="Submit" />
                        </div>
                    </form>
                </div>
                <!-- end card-body-->
            </div>
            <!-- end card-->
        </div>
        <!-- end col-->
    </div>
</div>


@endsection

@section('script')
<script src="{{ asset('public/backEnd/') }}/assets/libs/parsleyjs/parsley.min.js"></script>
<script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-validation.init.js"></script>
<script src="{{ asset('public/backEnd/') }}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{ asset('public/backEnd/') }}/assets/js/pages/form-advanced.init.js"></script>
<!-- Plugins js -->
<script src="{{ asset('public/backEnd/') }}/assets/libs//summernote/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var token = $("input[name='_token']").val();

        $(document).on("click", "#submit", function() {
            var name = $("#name");
            var product_code = $("#product_code");
            var category_id = $("#category_id");
            var subcategory_id = $("#subcategory_id");
            var childcategory_id = $("#childcategory_id");
            var brand_id = $("#brand_id");
            var purchase_price = $("#purchase_price");
            var old_price = $("#old_price");
            var new_price = $("#new_price");
            var stock = $("#stock");
            var pro_unit = $("#pro_unit");
            var pro_video = $("#pro_video");
            var description = $("#description");
            var status = $("#status");
            var topsale = $("#topsale");
            var feature_product = $("#feature_product");
            var deal_of_theday = $("#deal_of_theday");
            var short_des = $("#short_des");
            var prebooking = $("#prebooking");
            var type = $("#type");


            if (name.val() == '') {
                toastr.error('Product Name Should Not Be Empty');
                name.css('border', '1px solid red');
                return;
            }
            name.css('border', '1px solid #ced4da');

            if (product_code.val() == '') {
                toastr.error('Product Code Should Not Be Empty');
                product_code.css('border', '1px solid red');
                return;
            }
            product_code.css('border', '1px solid #ced4da');

            if (category_id.val() == '') {
                toastr.error('Category Should Not Be Empty');
                category_id.closest('.form-group').css('border', '1px solid red');
                return;
            }
            category_id.closest('.form-group').css('border', '1px solid #ced4da');


            if (type.val() == '') {
                toastr.error('Type Should Not Be Empty');
                type.closest('.form-group').css('border', '1px solid red');
                return;
            }
            type.closest('.form-group').css('border', '1px solid #ced4da');


            if (stock.val() == '') {
                toastr.error('Stock Should Not Be Empty');
                stock.closest('.form-group').css('border', '1px solid red');
                return;
            }
            stock.closest('.form-group').css('border', '1px solid #ced4da');

            if (type.val() == 0) {

                var old_price = $("#old_price");
                var new_price = $("#new_price");

                if (old_price.val() == '') {
                    toastr.error('Old Price Should Not Be Empty');
                    old_price.closest('.form-group').css('border', '1px solid red');
                    return;
                }
                new_price.closest('.form-group').css('border', '1px solid #ced4da');
                if (new_price.val() == '') {
                    toastr.error('New Price Should Not Be Empty');
                    new_price.closest('.form-group').css('border', '1px solid red');
                    return;
                }
                new_price.closest('.form-group').css('border', '1px solid #ced4da');

            } else {
                var variant = [];
                var variantCount = 0;
                $("#mediaTable tbody tr").each(function(index, value) {
                    var currentRow = $(this);
                    var obj = {};
                    obj.mediaID = currentRow.find("#mediaID").val();
                    obj.color = currentRow.find("#color").val();
                    if (currentRow.find("#image")[0] && currentRow.find("#image")[0].files && currentRow.find("#image")[0].files[0]) {
                        obj.image = currentRow.find("#image")[0].files[0];
                    }
                    variant.push(obj);
                    variantCount++;
                });

                var size = [];
                var sizeCount = 0;
                $("#sizeTable tbody tr").each(function(index, value) {
                    var currentRow = $(this);
                    var obj = {};
                    obj.sizeID = currentRow.find("#sizeID").val();
                    obj.size = currentRow.find("#size").val();
                    obj.quantity = currentRow.find("#quantity").val();
                    obj.RegularPrice = currentRow.find("#RegularPrice").val();
                    obj.Discount = currentRow.find("#Discount").val();
                    size.push(obj);
                    sizeCount++;
                });

                if (variant.length === 0 && size.length === 0) {
                    toastr.error('Please add at least one Color or Size / Weight variant');
                    return;
                }

            }

            var formData = new FormData();

            formData.append('name', name.val());
            formData.append('product_code', product_code.val());
            formData.append('category_id', category_id.val());
            formData.append('subcategory_id', subcategory_id.val());
            formData.append('childcategory_id', childcategory_id.val());
            formData.append('brand_id', brand_id.val());
            formData.append('purchase_price', purchase_price.val());
            formData.append('old_price', old_price.val());
            formData.append('discount', $("#single_discount").val() || 0);
            formData.append('new_price', new_price.val());
            formData.append('stock', stock.val());
            formData.append('pro_unit', pro_unit.val());
            formData.append('pro_video', pro_video.val());
            var descVal = description.val();
            if ($('#description').summernote) {
                try {
                    var sCode = $('#description').summernote('code');
                    if (sCode && sCode !== '<p><br></p>') {
                        descVal = sCode;
                    }
                } catch(e) {}
            }
            formData.append('description', descVal);
            formData.append('status', status.is(':checked') ? 1 : 0);
            formData.append('topsale', topsale.is(':checked') ? 1 : 0);
            formData.append('feature_product', feature_product.is(':checked') ? 1 : 0);
            formData.append('deal_of_theday', deal_of_theday.is(':checked') ? 1 : 0);
            formData.append('type', type.val());
            var shortDesVal = short_des.val();
            if ($('#short_des').summernote) {
                try {
                    var sCodeShort = $('#short_des').summernote('code');
                    if (sCodeShort && sCodeShort !== '<p><br></p>') {
                        shortDesVal = sCodeShort;
                    }
                } catch(e) {}
            }
            formData.append('short_des', shortDesVal);
            formData.append('prebooking', prebooking.val());
            if ($('#productimage')[0] && $('#productimage')[0].files && $('#productimage')[0].files[0]) {
                formData.append('image', $('#productimage')[0].files[0]);
            }

            if (PostImages && PostImages.length > 0) {
                for (let i = 0; i < PostImages.length; i += 1) {
                    if (PostImages[i].file) {
                        formData.append('PostImage[]', PostImages[i].file);
                    }
                }
            } else {
                var fileList = $('#PostImage').get(0).files;
                if (fileList && fileList.length > 0) {
                    for (let i = 0; i < fileList.length; i += 1) {
                        formData.append('PostImage[]', fileList[i]);
                    }
                }
            }


            if (type.val() == 0) {

            } else {
                variant.forEach((item, index) => {
                    Object.entries(item).forEach(([key, value]) => {
                        if (value !== undefined) {
                            formData.append(`variant[${index}][${key}]`, value);
                        }
                    });
                });
                size.forEach((item, index) => {
                    Object.entries(item).forEach(([key, value]) => {
                        if (value !== undefined) {
                            formData.append(`size[${index}][${key}]`, value);
                        }
                    });
                });
            }

            formData.append('_token', token);
            var $submitBtn = $("#submit");
            $submitBtn.prop('disabled', true).val('Submitting...');

            $.ajax({
                type: "POST",
                url: '{{ route('products.store', [], false) }}',
                data: formData,
                contentType: false,
                processData: false,

                success: function(response) {
                    var data = typeof response === 'string' ? JSON.parse(response) : response;
                    if (data["status"] === "success") {
                        toastr.success(data["message"]);
                        window.location.href = "{{ route('products.index', [], false) }}";

                    } else {
                        toastr.error(data["message"]);
                        $submitBtn.prop('disabled', false).val('Submit');
                    }
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).val('Submit');
                    var errMsg = xhr.responseJSON?.message || (xhr.responseText && xhr.responseText.length < 200 ? xhr.responseText : ('Server error (' + xhr.status + ')'));
                    toastr.error('Error occurred while creating product. ' + errMsg);
                }
            });



        });


        $("#mediavariantID").select2({
            placeholder: "Select a Product Variant",
            templateResult: function(state) {
                if (!state.id) {
                    return state.text;
                }
                var $state = $(
                    '<span>' +
                    state.text +
                    "</span>"
                );
                return $state;
            },
            ajax: {
                type: 'GET',
                url: '/admin/product/color',
                processResults: function(data) {
                    var data = $.parseJSON(data);
                    return {
                        results: data.data
                    };
                }
            }
        }).trigger("change").on("select2:select", function(e) {
            $("#mediaTable tbody").append(
                "<tr>" +
                '<td><input type="text" id="mediaID" style="width:80px;border: none;color: black;" value="' +
                e.params.data.id + '" disabled></td>' +
                '<td><input type="text" name="color" id="color" style="width:80px;border: none;color: black;" value="' +
                e.params.data.text + '" disabled> </td>' +
                '<td><img src="" style="width:50px"></td>' +
                '<td><input type="file" id="image" class="form-control"></td>' +
                '<td><button type="button" class="btn btn-sm btn-danger delete-btn"><i class="fa fa-trash"></i></button></td>\n' +
                "</tr>"
            );
        });

        /* Pre-created select2 size selector (commented out for manual entry)
        $("#sizevariantID").select2({
            placeholder: "Select a Product Size",
            templateResult: function(state) {
                if (!state.id) {
                    return state.text;
                }
                var $state = $(
                    '<span>' +
                    state.text +
                    "</span>"
                );
                return $state;
            },
            ajax: {
                type: 'GET',
                url: '/admin/product/size-weight',
                processResults: function(data) {
                    var data = $.parseJSON(data);
                    return {
                        results: data.data
                    };
                }
            }
        }).trigger("change").on("select2:select", function(e) {
            $("#sizeTable tbody").append(
                "<tr>" +
                '<td><input type="text" id="sizeID" style="width:80px;border: none;color: black;" value="' +
                e.params.data.id + '" disabled></td>' +
                '<td><input type="text" name="size" id="size" style="width:80px;border: none;color: black;" value="' +
                e.params.data.text + '" disabled> </td>' +
                '<td><input type="text" name="quantity" id="quantity" class="form-control" style="width:100px;float:left;"> </td>' +
                '<td><input type="text" name="RegularPrice" id="RegularPrice" class="form-control" style="width:100px;float:left;">  <span id="taka">TK</span></td>' +
                '<td><input type="text" name="Discount" id="Discount" class="form-control" style="width:100px;float:left;"> <span id="taka">TK</span></td>' +
                '<td><button type="button" class="btn btn-sm btn-danger delete-btn"><i class="fa fa-trash"></i></button></td>\n' +
                "</tr>"
            );
        });
        */

        function syncStockFromSizes() {
            var ptype = $('#type').val();
            var rows = $('#sizeTable tbody tr');
            if (ptype == '1' || rows.length > 0) {
                var total = 0;
                rows.each(function() {
                    var q = parseFloat($(this).find('#quantity, input[name="quantity"]').val()) || 0;
                    total += q;
                });
                $('#stock').val(total).prop('readonly', true);
                $('#stock_auto_badge').removeClass('d-none');
            } else {
                $('#stock').prop('readonly', false);
                $('#stock_auto_badge').addClass('d-none');
            }
        }

        $('#type').on('change', syncStockFromSizes);
        $(document).on('input change', '#sizeTable input[name="quantity"], #sizeTable #quantity', syncStockFromSizes);

        function syncSingleFromDiscount() {
            var oldVal = parseFloat($('#old_price').val());
            var discVal = parseFloat($('#single_discount').val()) || 0;
            if (!isNaN(oldVal)) {
                $('#new_price').val(Math.max(0, oldVal - discVal));
            }
        }

        function syncSingleDiscountFromNewPrice() {
            var oldVal = parseFloat($('#old_price').val());
            var newVal = parseFloat($('#new_price').val());
            if (!isNaN(oldVal) && !isNaN(newVal)) {
                $('#single_discount').val(Math.max(0, oldVal - newVal));
            } else if (!isNaN(newVal)) {
                $('#single_discount').val(0);
            }
        }

        $('#single_discount').on('input change', syncSingleFromDiscount);
        $('#old_price').on('input change', function() {
            if ($('#single_discount').val() !== '') {
                syncSingleFromDiscount();
            } else {
                syncSingleDiscountFromNewPrice();
            }
        });
        $('#new_price').on('input change', syncSingleDiscountFromNewPrice);

        function syncRowSalePrice($row) {
            var reg = parseFloat($row.find('input[name="RegularPrice"]').val()) || 0;
            var disc = parseFloat($row.find('input[name="Discount"]').val()) || 0;
            $row.find('.sale-price-input').val(Math.max(0, reg - disc));
        }

        $(document).on('input change', '#sizeTable input[name="RegularPrice"], #sizeTable input[name="Discount"]', function() {
            syncRowSalePrice($(this).closest('tr'));
        });

        $(document).on('input change', '#sizeTable .sale-price-input', function() {
            var $row = $(this).closest('tr');
            var reg = parseFloat($row.find('input[name="RegularPrice"]').val()) || 0;
            var sale = parseFloat($(this).val()) || 0;
            $row.find('input[name="Discount"]').val(Math.max(0, reg - sale));
        });

        $("#addSizeRowBtn").on("click", function() {
            $("#sizeTable tbody").append(
                "<tr>" +
                '<td><input type="text" id="sizeID" style="width:50px;border:none;background:transparent;color:#666;" value="0" readonly></td>' +
                '<td><input type="text" name="size" id="size" class="form-control" placeholder="e.g. 500 gm / XL" style="min-width:120px;" required></td>' +
                '<td><input type="number" name="quantity" id="quantity" class="form-control" style="width:100px;float:left;" placeholder="Qty" value="1"></td>' +
                '<td><input type="number" name="RegularPrice" id="RegularPrice" class="form-control" style="width:100px;float:left;" placeholder="Price"><span id="taka">TK</span></td>' +
                '<td><input type="number" name="Discount" id="Discount" class="form-control" style="width:100px;float:left;" placeholder="0" value="0"><span id="taka">TK</span></td>' +
                '<td><input type="number" class="form-control sale-price-input" style="width:100px;float:left;" placeholder="Sale Price" value="0"><span id="taka">TK</span></td>' +
                '<td><button type="button" class="btn btn-sm btn-danger delete-btn"><i class="fa fa-trash"></i></button></td>\n' +
                "</tr>"
            );
            syncStockFromSizes();
        });

        $(document).on("click", ".delete-btn", function() {
            $(this).closest("tr").remove();
            syncStockFromSizes();
        });

        $('#productimage').on('change', function() {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#productimage_preview_img').attr('src', e.target.result);
                    $('#productimage_preview_box').show();
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                $('#productimage_preview_box').hide();
            }
        });

        $(document).on('change', '#mediaTable input[type="file"]', function() {
            var input = this;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                var imgElement = $(input).closest('tr').find('img');
                reader.onload = function(e) {
                    imgElement.attr('src', e.target.result).show();
                };
                reader.readAsDataURL(input.files[0]);
            }
        });

    });

    var PostImages = [];

    function prevPost_Img() {
        var PostImage = document.getElementById('PostImage').files;

        for (i = 0; i < PostImage.length; i++) {
            if (check_duplicate(PostImage[i].name)) {
                PostImages.push({
                    "name": PostImage[i].name,
                    "url": URL.createObjectURL(PostImage[i]),
                    "file": PostImage[i],
                });
            } else {
                alert(PostImage[i].name + 'is already added to your list');
            }
        }

        document.getElementById("prevFile").innerHTML = PostImage_show();

    }

    function check_duplicate(name) {
        var PostImage = true;
        if (PostImages.length > 0) {
            for (e = 0; e < PostImages.length; e++) {
                if (PostImages[e].name == name) {
                    PostImage = false;
                    break;
                }
            }
        }
        return PostImage;
    }

    function PostImage_show() {
        var PostImage = "";
        PostImages.forEach((i) => {
            PostImage += `<div class="postImg" style="width:25%;float:left;position:relative;">
                                <img src="` + i.url + `" alt="" id="previewImage" style="border-radius: 10px;width:100%;padding:5px;">
                                <span onclick="removeSelectedPostImage(` + PostImages.indexOf(i) + `)" style="position: absolute;right: 0;cursor: pointer;font-size: 31px;color: red;margin-top: -8px;margin-right: 8px;">&times</span>
                            </div>`;
        })
        return PostImage;
    }

    function removeSelectedPostImage(e) {
        PostImages.splice(e, 1);
        document.getElementById("prevFile").innerHTML = PostImage_show();
    }

    var editPostImages = [];

    function editprevPost_Img() {
        $('#viewprevFile').html('');
        var editPostImage = document.getElementById('editPostImage').files;

        for (i = 0; i < editPostImage.length; i++) {
            if (check_duplicate(editPostImage[i].name)) {
                editPostImages.push({
                    "name": editPostImage[i].name,
                    "url": URL.createObjectURL(editPostImage[i]),
                    "file": editPostImage[i],
                });
            } else {
                alert(editPostImage[i].name + 'is already added to your list');
            }
        }

        document.getElementById("editprevFile").innerHTML = editPostImage_show();

    }

    function check_duplicate(name) {
        var editPostImage = true;
        if (editPostImages.length > 0) {
            for (e = 0; e < editPostImages.length; e++) {
                if (editPostImages[e].name == name) {
                    editPostImage = false;
                    break;
                }
            }
        }
        return editPostImage;
    }

    function editPostImage_show() {
        var editPostImage = "";
        editPostImages.forEach((i) => {
            editPostImage += `<div class="postImg" style="width:25%;float:left;position:relative;">
                                <img src="` + i.url + `" alt="" id="previewImage" style="border-radius: 10px;width:100%;padding:5px;">
                                <span onclick="removeSelectededitPostImage(` + editPostImages.indexOf(i) + `)" style="position: absolute;right: 0;cursor: pointer;font-size: 31px;color: red;margin-top: -8px;margin-right: 8px;">&times</span>
                            </div>`;
        })
        return editPostImage;
    }

    function removeSelectededitPostImage(e) {
        editPostImages.splice(e, 1);
        document.getElementById("editprevFile").innerHTML = editPostImage_show();
    }
</script>

<script>
    $(".summernote").summernote({
        placeholder: "Enter Your Text Here",
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".btn-increment").click(function() {
            var html = $(".clone").html();
            $(".increment").after(html);
        });
        $("body").on("click", ".btn-danger", function() {
            $(this).parents(".control-group").remove();
        });

    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".increment_btn").click(function() {
            var html = $(".clone_price").html();
            $(".increment_price").after(html);
        });
        $("body").on("click", ".remove_btn", function() {
            $(this).parents(".increment_control").remove();
        });

        $("#category_id").select2();
        $("#subcategory_id").select2();
        $("#childcategory_id").select2();
    });

    // category to sub
    $("#category_id").on("change", function() {
        var ajaxId = $(this).val();
        if (ajaxId) {
            $.ajax({
                type: "GET",
                url: "/ajax-product-subcategory?category_id=" + ajaxId,
                success: function(res) {
                    if (res) {
                        $("#subcategory_id").empty();
                        $("#subcategory_id").append('<option value="0">Choose...</option>');
                        $.each(res, function(key, value) {
                            $("#subcategory_id").append('<option value="' + key + '">' +
                                value + "</option>");
                        });
                    } else {
                        $("#subcategory_id").empty();
                    }
                },
            });
        } else {
            $("#subcategory_id").empty();
        }
    });

    // subcategory to childcategory
    $("#subcategory_id").on("change", function() {
        var ajaxId = $(this).val();
        if (ajaxId) {
            $.ajax({
                type: "GET",
                url: "/ajax-product-childcategory?subcategory_id=" + ajaxId,
                success: function(res) {
                    if (res) {
                        $("#childcategory_id").empty();
                        $("#childcategory_id").append('<option value="0">Choose...</option>');
                        $.each(res, function(key, value) {
                            $("#childcategory_id").append('<option value="' + key + '">' +
                                value + "</option>");
                        });
                    } else {
                        $("#childcategory_id").empty();
                    }
                },
            });
        } else {
            $("#childcategory_id").empty();
        }
    });
</script>
@endsection
