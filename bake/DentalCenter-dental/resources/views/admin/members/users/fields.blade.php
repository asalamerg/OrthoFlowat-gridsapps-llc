<div class="row">


    <!-- name Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('name', __('admins.fields.name').'*') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name')?' is-invalid':'')  ]) !!}
        @if ($errors->has('name'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('name') }}</small>
         </span>
        @endif
    </div>

    <!-- email Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('email', __('admins.fields.email').'*') !!}
        {!! Form::email('email', null, ['class' => 'form-control' . ($errors->has('email')?' is-invalid':'')  ]) !!}
        @if ($errors->has('email'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('email') }}</small>
         </span>
        @endif
    </div>

    <!-- password Field -->
    <div class="form-group col-sm-6 col-lg-6 mb-3">
        {!! Form::label('password', __('admins.fields.password').'*') !!}
        {!! Form::password('password', ['class' => 'form-control' . ($errors->has('password')?' is-invalid':'')  ]) !!}
        @if ($errors->has('password'))
            <span class="invalid-feedback">
              <small class="text-danger">{{ $errors->first('password') }}</small>
         </span>
        @endif
    </div>


    <!-- role_id Field -->
{{--    <div class="form-group col-sm-6 col-lg-6 mb-3">--}}
{{--        {!! Form::label('role_id', __('admins.fields.role')) !!}--}}
{{--        {!! Form::select('role_id',\App\Models\Role::listsTranslations('name')->pluck('name', 'id')->toArray(), null, ['class' => 'form-control default-select '. ($errors->has('role_id')?' is-invalid ':'')]) !!}--}}
{{--   <!--   [\App\Models\Role::all('display_name')->pluck('display_name', 'id')->toArray()] -->--}}
{{--        @if ($errors->has('role_id'))--}}
{{--            <span class="invalid-feedback">--}}
{{--                <small class="text-danger">{{ $errors->first('role_id') }}</small>--}}

{{--             </span>--}}
{{--        @endif--}}
{{--    </div>--}}

    <div class="col-12">
        <div class="table-responsive border rounded my-3">
            <h6 class="py-2 mx-1 mb-0 font-medium-2">
                <i class="font-medium-3 mr-25 feather icon-lock"></i>
                <span class="align-middle">{{ucfirst(__('admins.permissions'))}}</span>
            </h6>
            <table class="table table-striped table-borderless">
                <thead class="thead-light">
                <tr>
                    <th>{{ucfirst(__('admins.module'))}}</th>
                    @foreach($mapPermission as $p => $perm)
                        <th>{{ucfirst(__('admins.'.$perm))}}</th>
                    @endforeach

                </tr>
                </thead>

                <tbody>
                @forelse($modules as $module => $value)
                    <tr>
                        <td><b>{{ucfirst(__('admins.'.$module))}}</b></td>
                        @foreach($mapPermission as $p => $perm)
                            @if(collect(explode(',', $value))->contains($p) )
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input"
                                               id="{{$perm}}_{{$module}}"
                                               value="{{$perm.'_'.$module}}"
                                               {{ (is_array(old('permissions',$user_permissions)) && in_array($perm.'_'.$module, old('permissions',$user_permissions))) ? ' checked' : '' }}
                                               name="permissions[]"/>
                                        <label class="custom-control-label"
                                               for="{{$perm}}_{{$module}}"></label>
                                    </div>
                                </td>
                            @else
                                <td></td>
                            @endif
                        @endforeach
                    </tr>
                @empty
                @endforelse

                </tbody>
            </table>
        </div>
        @error('permissions')
        <small class="text-danger"> {{$message}}</small>
        @enderror
    </div>


    <!-- Submit Field -->
    <div class="form-group col-sm-12 col-lg-12">
        <div class="btn-showcase">
            {!! Form::submit(ucfirst(__('lang.save')), ['class' => 'btn btn-primary']) !!}
            <input class="btn btn-light" type="reset" value="{{ucfirst(__('lang.reset'))}}">
            <a href="{{ route('admins.index') }}" class="btn btn-warning">@lang('lang.cancel')</a>
        </div>
    </div>

</div>
@push('css')
@endpush
@push('vendor-scripts')


@endpush
