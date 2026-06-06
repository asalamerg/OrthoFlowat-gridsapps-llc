<div class="d-flex action-button">
    <a href="https://wa.me/{{ $beneficiary->phone ?? '' }}" target="_blank" class="btn btn-success btn-sm light m-1">
        <i class="fab fa-whatsapp"></i>
    </a>
    @can('update_beneficiaries')
        <a href="{{ route('beneficiaries.edit', $beneficiary->id) }}" class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_beneficiaries')
        <a href="javascript:void(0);" id="{{ $beneficiary->id }}" class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open([
            'route' => ['beneficiaries.destroy', $beneficiary->id],
            'method' => 'delete',
            'id' => 'Row' . $beneficiary->id,
        ]) !!}

        {!! Form::close() !!}
    @endcan
</div>
