<div class="row">

    <div class="col-sm-12">
        <div class="row">
            <!-- question Field -->
            <div class="form-group col-sm-6   mb-3">
                {!! Form::label('question', __('faqs.fields.question') . '*') !!}
                {!! Form::text('question', null, ['class' => 'form-control' . ($errors->has('question') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('question'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('question') }}</small>
                    </span>
                @endif
            </div>
            <!-- order Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('order', __('faqs.fields.order') . '*') !!}
                {!! Form::number('order', null, ['class' => 'form-control' . ($errors->has('order') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('order'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('order') }}</small>
                    </span>
                @endif
            </div>

            <!-- category Field -->
            <div class="form-group col-sm-6 col-lg-6 mb-3">
                {!! Form::label('category', __('services.fields.category')) !!}
                {!! Form::select(
                    'category_id',
                    \App\Models\Category::listsTranslations('name')->pluck('name', 'id')->toArray(),
                    null,
                    ['class' => 'form-control default-select ' . ($errors->has('category_id') ? ' is-invalid ' : '')],
                ) !!}
                {{-- [\App\Models\Category::all('name')->pluck('name', 'id')->toArray()] --}}
                @if ($errors->has('category_id'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('category_id') }}</small>

                    </span>
                @endif
            </div>


            <!-- answer Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('answer', __('faqs.fields.answer')) !!}
                {!! Form::textarea('answer', null, ['class' => 'form-control' . ($errors->has('answer') ? ' is-invalid' : '')]) !!}
                @if ($errors->has('answer'))
                    <span class="invalid-feedback">
                        <small class="text-danger">{{ $errors->first('answer') }}</small>
                    </span>
                @endif
            </div>
            <!-- status Field -->
            <div class="form-group col-sm-6 mb-3">
                {!! Form::label('status', __('faqs.fields.status')) !!}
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
                    <a href="{{ route('faqs.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
                </div>
            </div>

        </div>
    </div>
    

</div>
@push('css')
@endpush
@push('vendor-scripts')
@endpush
