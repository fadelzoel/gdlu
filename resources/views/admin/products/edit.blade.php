@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="custom-container">
  <h1 class="fs-3 mb-6">Edit Product</h1>
  <div class="card card-lg">
    <div class="card-body">
      <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.products._form', ['product' => $product])
      </form>
    </div>
  </div>
</div>

<dialog id="confirmSave" class="border rounded p-4">
  <p>Simpan perubahan pada <strong>{{ $product->name }}</strong>?</p>
  <form method="dialog" class="d-flex gap-2 justify-content-end">
    <button class="btn btn-white" value="no">Batal</button>
    <button class="btn btn-primary" value="yes">Ya, simpan</button>
  </form>
</dialog>
@endsection

@push('scripts')
<script>
  (function () {
    var dialog = document.getElementById('confirmSave');
    var form = document.querySelector('form[enctype]');
    var confirmed = false;
    form.addEventListener('submit', function (e) {
      if (confirmed) return;
      e.preventDefault();
      dialog.returnValue = '';
      dialog.showModal();
    });
    dialog.addEventListener('close', function () {
      if (dialog.returnValue !== 'yes') return;
      confirmed = true;
      form.requestSubmit();
    });
  })();
</script>
@endpush
