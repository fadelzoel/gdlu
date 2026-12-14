@extends('admin.layouts.app')

@section('title', 'Deleted Items')

@section('content')
<div class="custom-container">
  @include('admin.partials.alerts')

  <div class="mb-6">
    <h1 class="fs-3 mb-1">Deleted Items</h1>
    <p class="text-secondary mb-0">Items removed from the dashboard. You can restore them here.</p>
  </div>

  <div class="card card-lg">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle text-nowrap mb-0">
          <thead>
            <tr>
              <th>Name</th>
              <th>Type</th>
              <th>Details</th>
              <th>Deleted by</th>
              <th>Deleted at</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($items as $item)
              <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->item_type === 'users' ? 'Admin User' : 'Product' }}</td>
                <td>
                  @if ($item->item_type === 'users')
                    {{ $item->data['email'] }}
                  @else
                    Size {{ $item->data['size'] }}, stock {{ $item->data['quantity'] }},
                    Rp{{ number_format($item->data['price'], 0, ',', '.') }}
                  @endif
                </td>
                <td>{{ $deleters[$item->deleted_by] ?? '-' }}</td>
                <td>{{ $item->deleted_at->format('d M Y H:i') }}</td>
                <td class="text-end">
                  <form action="{{ route('admin.deleted.restore', $item) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Restore this item?')">
                    @csrf
                    <button class="btn btn-sm btn-primary">Restore</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-secondary py-5">Nothing has been deleted.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-4">{{ $items->links() }}</div>
    </div>
  </div>
</div>
@endsection
