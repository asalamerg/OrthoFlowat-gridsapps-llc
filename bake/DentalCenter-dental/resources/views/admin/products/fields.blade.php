<div class="row">


    <div class="col-sm-12">
        <div class="row">
            <!-- title Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('title', __('products.fields.title') . '*') !!}
                {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('title'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('title') }}</small>
                    </span>
                @endif
            </div>

            <!-- current_price Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('current_price', __('products.fields.current_price')) !!}
                {!! Form::number('current_price', null, [
                    'class' => 'form-control' . ($errors->has('current_price') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('current_price'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('current_price') }}</small>
                    </span>
                @endif
            </div>

            <!-- previous_price Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('previous_price', __('products.fields.previous_price')) !!}
                {!! Form::number('previous_price', null, [
                    'class' => 'form-control' . ($errors->has('previous_price') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('previous_price'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('previous_price') }}</small>
                    </span>
                @endif
            </div>

            <!-- product_category_id Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('product_category_id', __('products.fields.product_category_id')) !!}
                {!! Form::select(
                    'product_category_id',
                    \App\Models\ProductCategory::listsTranslations('name')->pluck('name', 'id')->toArray(),
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('product_category_id') ? ' is-invalid ' : '')],
                ) !!}
                <!--  [\App\Models\productCategory::all('name')->pluck('name', 'id')->toArray()], -->
                @if ($errors->has('product_category_id'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('product_category_id') }}</small>

                    </span>
                @endif
            </div>

            <!-- summary Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('summary', __('products.fields.summary')) !!}
                {!! Form::textarea('summary', null, [
                    'class' => 'form-control' . ($errors->has('summary') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('summary'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('summary') }}</small>
                    </span>
                @endif
            </div>

            <!-- description Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('description', __('products.fields.description')) !!}
                {!! Form::textarea('description', null, [
                    'class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''),
                ]) !!}
                @if ($errors->has('description'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('description') }}</small>
                    </span>
                @endif
            </div>

            <!-- image Field -->
            <div class="form-group col-sm-6">
                <h2 class="">{{ trans('lang.choose_image') }}</h2>
                <div class="input-group">
                    <span class="input-group-btn">
                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                            class="btn btn-primary text-white lfm">
                            <i class="fa fa-image"></i> {{ trans('lang.choose') }}
                        </a>
                    </span>
                    {!! Form::text('images', null, [
                        'hidden' => 'hidden',
                        'id' => 'thumbnail',
                        'class' => 'form-control' . ($errors->has('images') ? ' is-invalid' : ''),
                    ]) !!}
                </div>
                <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            </div>

            <!-- status Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('categories.fields.status')) !!}
                <div class="custom-control custom-switch custom-control-inline">
                    {!! Form::hidden('status', 0) !!}
                    {!! Form::checkbox('status', 1, null, ['id' => 'customSwitch2', 'class' => 'custom-control-input']) !!}
                    <label class="custom-control-label" for="customSwitch2"></label>
                </div>
                @if ($errors->has('status'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('status') }}</small>

                    </span>
                @endif
            </div>

            <!-- Submit Field -->
            <div class="form-group col-sm-12 col-lg-12">
                <div class="btn-showcase">
                    {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
                    <input class="btn btn-light" type="reset" value="{{ ucfirst(__('lang.reset')) }}">
                    <a href="{{ route('products.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>
</div>
@push('css')
@endpush
@push('vendor-scripts')
    <script src="{{ asset('vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {
            prefix: route_prefix
        });
    </script>
@endpush
