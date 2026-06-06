<div class="d-flex action-button">
    @can('update_reward_points')
        <a href="{{ route('reward-points.edit', $rewardPoint->id) }}" class="btn btn-info btn-sm light m-1">
            <i class="fa fa-edit"></i>
        </a>
    @endcan
    @can('delete_reward_points')
        <a href="javascript:void(0);" id="{{ $rewardPoint->id }}"
            class="me-2 btn btn-sm light btn-danger m-1 remove_record">
            <i class="fa fa-trash"></i>
        </a>

        {!! Form::open([
            'route' => ['reward-points.destroy', $rewardPoint->id],
            'method' => 'delete',
            'id' => 'Row' . $rewardPoint->id,
        ]) !!}
        {!! Form::close() !!}
    @endcan
</div>