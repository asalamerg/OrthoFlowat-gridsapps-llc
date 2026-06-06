<div class="d-flex action-button">
   @can('update_request_quotes')
   <a hidden href="{{ route('request_quotes.edit', $request_quote->id) }}"
      class="btn btn-info btn-sm light  m-1">
      <i class="fa fa-edit"></i>
   </a>
   @endcan

</div>