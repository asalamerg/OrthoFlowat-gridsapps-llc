<div class="d-flex action-button">
     @can('update_contacts')
        <a href="{{ route('contacts.edit', $contact->id) }}"
           class="btn btn-info btn-sm light  m-1">
            <i class="fa fa-edit"></i>
        </a>
     @endcan

</div>

