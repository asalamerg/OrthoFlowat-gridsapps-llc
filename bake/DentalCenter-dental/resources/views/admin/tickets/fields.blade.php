<div class="row">


    <!-- subject Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('subject', __('tickets.fields.subject')) !!}
        {!! Form::text('subject', null, ['class' => 'form-control' . ($errors->has('subject')?' is-invalid':'')  ]) !!}
        @if ($errors->has('subject'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('subject') }}</small>
         </span>
        @endif
    </div>


    <!-- message Field -->
    <div class="form-group col-sm-12 col-lg-12 mb-3">
        {!! Form::label('message', __('tickets.fields.message')) !!}
        {!! Form::textarea('message', null, ['class' => 'form-control' . ($errors->has('message')?' is-invalid':'')  ]) !!}
        @if ($errors->has('message'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('message') }}</small>
         </span>
        @endif
    </div>

    <!-- user_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
    {!! Form::label('user_id', __('tickets.fields.user_id')) !!}
    {!! Form::select('user_id', \App\Models\User::pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('user_id')?' is-invalid ':'')]) !!}
    <!--   [\App\Models\User::all('name')->pluck('name', 'id')->toArray()] -->
        @if ($errors->has('user_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('user_id') }}</small>

             </span>
        @endif
    </div>

    <!-- status Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('status', __('tickets.fields.status')) !!}
        {!! Form::select('status', ['open'=>'Open','close'=>'Close'], null, ['class' => 'form-control default-select '. ($errors->has('status')?' is-invalid ':'')]) !!}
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
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('tickets.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
