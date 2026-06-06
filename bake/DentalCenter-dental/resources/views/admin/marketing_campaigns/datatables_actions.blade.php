<div class="d-flex action-button">
    @can('update_marketing_campaigns')
        <a href="{{ route('marketing_campaigns.edit', $marketing_campaign->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_marketing_campaigns')

        <a href="javascript:void(0);" id="{{$marketing_campaign->id}}"
           class="me-2 btn btn-sm  light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open(['route' => ['marketing_campaigns.destroy', $marketing_campaign->id], 'method' => 'delete','id'=>'Row'.$marketing_campaign->id]) !!}

        {!! Form::close() !!}

    @endcan
</div>

