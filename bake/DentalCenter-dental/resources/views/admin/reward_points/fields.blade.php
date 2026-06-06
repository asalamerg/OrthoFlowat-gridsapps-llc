<div class="row">

    <!-- name -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('name', __('reward_points.fields.name') . ' *') !!}
        {!! Form::text('name', null, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : '')]) !!}
        @error('name')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- points -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('points', __('reward_points.fields.points') . ' *') !!}
        {!! Form::number('points', null, ['class' => 'form-control' . ($errors->has('points') ? ' is-invalid' : '')]) !!}
        @error('points')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- type -->
    <div class="form-group col-sm-6 mb-3">
        {!! Form::label('type', __('reward_points.fields.type') . ' *') !!}
        {!! Form::select('type', [
    'earn' => __('reward_points.types.earn'),
    'redeem' => __('reward_points.types.redeem'),
    'adjustment' => __('reward_points.types.adjustment'),
], null, ['class' => 'form-control' . ($errors->has('type') ? ' is-invalid' : '')]) !!}
        @error('type')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- is_active -->
    <div class="form-group col-sm-6 mb-3">
        <div class="form-check mt-4">
            {!! Form::checkbox('is_active', 1, isset($rewardPoint) ? $rewardPoint->is_active : true, ['class' => 'form-check-input', 'id' => 'is_active']) !!}
            {!! Form::label('is_active', __('reward_points.fields.is_active'), ['class' => 'form-check-label']) !!}
        </div>
    </div>

    <!-- description -->
    <div class="form-group col-sm-12 mb-3">
        {!! Form::label('description', __('reward_points.fields.description')) !!}
        {!! Form::textarea('description', null, ['class' => 'form-control' . ($errors->has('description') ? ' is-invalid' : ''), 'rows' => 3]) !!}
        @error('description')
            <span class="invalid-feedback"><small class="text-danger">{{ $message }}</small></span>
        @enderror
    </div>

    <!-- Submit buttons -->
    <div class="form-group col-sm-12">
        <div class="btn-showcase">
            {!! Form::submit(__('lang.save'), ['class' => 'btn btn-primary']) !!}
            <input type="reset" class="btn btn-light" value="{{ __('lang.reset') }}">
            <a href="{{ route('reward-points.index') }}" class="btn btn-warning">{{ __('lang.cancel') }}</a>
        </div>
    </div>

</div>