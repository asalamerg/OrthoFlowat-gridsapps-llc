<div class="row">


    <!-- title Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('title', __('events.fields.title').'*') !!}
        {!! Form::text('title', null, ['class' => 'form-control' . ($errors->has('title')?' is-invalid':'')  ]) !!}
        @if ($errors->has('title'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('title') }}</small>
         </span>
        @endif
    </div>



    <!-- date Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('date', __('events.fields.date')) !!}
        {!! Form::date('date', null, ['class' => 'form-control' . ($errors->has('date')?' is-invalid':'')  ]) !!}
        @if ($errors->has('date'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('date') }}</small>
         </span>
        @endif
    </div>

    <!-- time Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('time', __('events.fields.time')) !!}
        {!! Form::time('time', null, ['class' => 'form-control' . ($errors->has('time')?' is-invalid':'')  ]) !!}
        @if ($errors->has('time'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('time') }}</small>
         </span>
        @endif
    </div>

    <!-- ticket_cost Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('ticket_cost', __('events.fields.ticket_cost')) !!}
        {!! Form::number('ticket_cost', null, ['class' => 'form-control' . ($errors->has('ticket_cost')?' is-invalid':'')  ]) !!}
        @if ($errors->has('ticket_cost'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('ticket_cost') }}</small>
         </span>
        @endif
    </div>

    <!-- available_ticket_num Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('available_ticket_num', __('events.fields.available_ticket_num')) !!}
        {!! Form::number('available_ticket_num', null, ['class' => 'form-control' . ($errors->has('available_ticket_num')?' is-invalid':'')  ]) !!}
        @if ($errors->has('available_ticket_num'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('available_ticket_num') }}</small>
         </span>
        @endif
    </div>


    <!-- event_category_id Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('event_category_id', __('events.fields.event_category_id')) !!}
        {!! Form::select('event_category_id', \App\Models\EventCategory::listsTranslations('name')->pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('event_category_id')?' is-invalid ':'')]) !!}
        <!--  [\App\Models\EventCategory::all('name')->pluck('name', 'id')->toArray()], -->
        @if ($errors->has('event_category_id'))
            <span class="invalid-feedback">
                <small class="text-danger">{{ $errors->first('event_category_id') }}</small>

             </span>
        @endif
    </div>

    <!-- organizer Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('organizer', __('events.fields.organizer')) !!}
        {!! Form::text('organizer', null, ['class' => 'form-control' . ($errors->has('organizer')?' is-invalid':'')  ]) !!}
        @if ($errors->has('organizer'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('organizer') }}</small>
         </span>
        @endif
    </div>

    <!-- organizer_email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('organizer_email', __('events.fields.organizer_email')) !!}
        {!! Form::email('organizer_email', null, ['class' => 'form-control' . ($errors->has('organizer_email')?' is-invalid':'')  ]) !!}
        @if ($errors->has('organizer_email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('organizer_email') }}</small>
         </span>
        @endif
    </div>

    <!-- organizer_phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('organizer_phone', __('events.fields.organizer_phone')) !!}
        {!! Form::text('organizer_phone', null, ['class' => 'form-control' . ($errors->has('organizer_phone')?' is-invalid':'')  ]) !!}
        @if ($errors->has('organizer_phone'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('organizer_phone') }}</small>
         </span>
        @endif
    </div>

    <!-- organizer_website Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('organizer_website', __('events.fields.organizer_website')) !!}
        {!! Form::text('organizer_website', null, ['class' => 'form-control' . ($errors->has('organizer_website')?' is-invalid':'')  ]) !!}
        @if ($errors->has('organizer_website'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('organizer_website') }}</small>
         </span>
        @endif
    </div>

    <!-- venue Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('venue', __('events.fields.venue')) !!}
        {!! Form::text('venue', null, ['class' => 'form-control' . ($errors->has('venue')?' is-invalid':'')  ]) !!}
        @if ($errors->has('venue'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('venue') }}</small>
         </span>
        @endif
    </div>

    <!-- venue_location Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('venue_location', __('events.fields.venue_location')) !!}
        {!! Form::text('venue_location', null, ['class' => 'form-control' . ($errors->has('venue_location')?' is-invalid':'')  ]) !!}
        @if ($errors->has('venue_location'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('venue_location') }}</small>
         </span>
        @endif
    </div>

    <!-- venue_phone Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('venue_phone', __('events.fields.venue_phone')) !!}
        {!! Form::text('venue_phone', null, ['class' => 'form-control' . ($errors->has('venue_phone')?' is-invalid':'')  ]) !!}
        @if ($errors->has('venue_phone'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('venue_phone') }}</small>
         </span>
        @endif
    </div>


    <!-- image Field -->
    <div class="form-group col-sm-6">
        <h2 class="">{{trans('lang.choose_image')}}</h2>
        <div class="input-group">
                <span class="input-group-btn">
                <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary text-white lfm">
                <i class="fa fa-image"></i> {{trans('lang.choose')}}
                </a>
                </span>
                {!! Form::text('image', null, ['hidden'=>'hidden', 'id'=>'thumbnail','class' => 'form-control' . ($errors->has('image')?' is-invalid':'')  ]) !!}
            </div>
            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
    </div>

    <!-- content Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('content', __('events.fields.content')) !!}
        {!! Form::textarea('content', null, ['class' => 'form-control' . ($errors->has('content')?' is-invalid':'')  ]) !!}
        @if ($errors->has('content'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('content') }}</small>
         </span>
        @endif
    </div>

    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('events.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')

    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>


    <script>
        var route_prefix = "/admin/laravel-filemanager";
        $('#lfm').filemanager('image', {prefix: route_prefix});
    </script>

@endpush
