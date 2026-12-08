@extends('layouts.app')
@section('title', 'Masuk admin')
@section('content')
<h1 class="h1s">Masuk admin kelurahan</h1>
<form class="card form narrow" method="post" action="{{ route('admin.login.post') }}">
    @csrf
    <label>Kata sandi
        <input type="password" name="password" required autocomplete="current-password">
        @error('password')<span class="err">{{ $message }}</span>@enderror
    </label>
    <button class="btn" type="submit">Masuk</button>
</form>
@endsection
