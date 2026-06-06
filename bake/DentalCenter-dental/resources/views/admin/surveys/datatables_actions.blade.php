<div class="d-flex action-button">
    @can('update_surveys')
    <a href="{{ route('surveys.edit', $survey->id) }}"
       class="btn btn-info btn-sm light m-1" title="{{ __('lang.edit') }}">
        <i class="fa fa-edit"></i>
    </a>
    @endcan

    @can('read_survey_responses')
    <a href="{{ route('surveys.responses.index', $survey->id) }}"
       class="btn btn-primary btn-sm light m-1" title="{{ __('surveys.responses') }}">
        <i class="fa fa-list"></i>
    </a>
    @endcan

    @can('read_surveys')
    <a href="{{ route('surveys.analytics', $survey->id) }}"
       class="btn btn-success btn-sm light m-1" title="{{ __('surveys.analytics') }}">
        <i class="fa fa-chart-bar"></i>
    </a>
    @endcan

    @can('create_surveys')
    <a href="{{ route('surveys.clone', $survey->id) }}"
       class="btn btn-warning btn-sm light m-1" title="{{ __('lang.clone') }}">
        <i class="fa fa-copy"></i>
    </a>
    @endcan

    @can('delete_surveys')
    <a href="javascript:void(0);" id="{{ $survey->id }}"
       class="me-2 btn btn-sm light btn-danger m-1 remove_record" title="{{ __('lang.delete') }}">
        <i class="fa fa-trash"></i>
    </a>

    {!! Form::open(['route' => ['surveys.destroy', $survey->id], 'method' => 'delete', 'id' => 'Row' . $survey->id]) !!}
    {!! Form::close() !!}
    @endcan
</div>
