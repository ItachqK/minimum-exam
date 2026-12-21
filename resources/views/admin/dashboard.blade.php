@extends('layouts.app')

@section('title', 'Дашборд')
@section('heading', 'Дашборд')

@section('content')
  <div class="row">
    <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
        <div class="inner"><h3>{{ $counts['all'] }}</h3><p>Всего заявок</p></div>
      </div>
    </div>
    @foreach ($statuses as $status)
      <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
          <div class="inner"><h3>{{ $counts[$status->getKey()] ?? 0 }}</h3><p>{{ $status->title() }}</p></div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">Последние заявки</h3></div>
    <div class="card-body table-responsive p-0">
      <table class="table table-hover">
        <thead><tr><th>№</th><th>Пользователь</th><th>{{ config('site.labels.catalog') }}</th><th>Статус</th></tr></thead>
        <tbody>
          @forelse ($latest as $item)
            <tr>
              <td>{{ $item->getKey() }}</td>
              <td>{{ $item->user?->name() }}</td>
              <td>{{ $item->catalogTitle() }}</td>
              <td>{{ $item->statusTitle() }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted p-4">Заявок пока нет</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
