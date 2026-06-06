@foreach($schools as $school)
    <div class="form-group col-sm-6 col-lg-6 mb-3">

        {!! Form::label('school_classes_ids', $school->title .'( '.trans('EBook/school_classes.plural').' )') !!}

        {!! Form::select('school_classes_ids['.$school->id.'][]',\App\Models\EBook\SchoolClass::pluck($title_var,'id')->toArray(),null, array('placeholder' => '','multiple'=>'multiple','class' => 'form-control select2 select2-hidden-accessible','required'=>'required', 'ui-jp'=>"select2",'ui-options'=>"{theme: 'bootstrap'}" )) !!}
        @if ($errors->has('school_classes_ids['.$school->id.']'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('school_classes_ids['.$school->id.']') }}</small>

         </span>
        @endif


    </div>

@endforeach
