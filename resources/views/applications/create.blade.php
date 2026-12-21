@extends('layouts.app')

@section('title', 'Новая заявка')
@section('heading', 'Новая заявка')

@section('content')
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('applications.store') }}">
        @csrf
        <div class="form-group">
          <label for="catalog_id">{{ config('site.labels.catalog') }}</label>
          <select id="catalog_id" name="catalog_id" class="form-control @error('catalog_id') is-invalid @enderror">
            @foreach ($catalog as $row)
              <option value="{{ $row->getKey() }}" @selected(old('catalog_id') == $row->getKey())>{{ $row->title() }}</option>
            @endforeach
          </select>
          @error('catalog_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="date">{{ config('site.labels.date') }}</label>
          <input type="date" id="date" name="date" value="{{ old('date') }}"
                 class="form-control @error('date') is-invalid @enderror">
          @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
          <label for="payment">Способ оплаты</label>
          <select id="payment" name="payment" class="form-control @error('payment') is-invalid @enderror">
            @foreach (config('site.payments') as $option)
              <option value="{{ $option }}" @selected(old('payment') === $option)>{{ $option }}</option>
            @endforeach
          </select>
          @error('payment') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Отправить</button>
        <a href="{{ route('applications.index') }}" class="btn btn-default">Отмена</a>
      </form>
    </div>
  </div>
@endsection
