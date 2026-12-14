@extends('admin.layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="custom-container">
  @include('admin.partials.alerts')
  @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

  <h1 class="fs-3 mb-6">Profil Saya</h1>
  <form method="POST" action="{{ route('admin.profile.update') }}" class="card card-lg">
    @csrf
    @method('PUT')
    <div class="card-body d-grid gap-3">
      <div><label class="form-label" for="name">Nama</label>
        <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control" required></div>
      <div><label class="form-label" for="current_password">Password lama</label>
        <input type="password" id="current_password" name="current_password" class="form-control"></div>
      <div><label class="form-label" for="password">Password baru (kosongkan jika tetap)</label>
        <input type="password" id="password" name="password" class="form-control"></div>
      <div><label class="form-label" for="password_confirmation">Ulangi password baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"></div>
      <div><button class="btn btn-primary">Simpan</button></div>
    </div>
  </form>
</div>
@endsection
