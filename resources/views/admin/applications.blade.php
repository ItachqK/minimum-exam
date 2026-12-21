@extends('layouts.app')

@section('title', 'Все заявки')
@section('heading', 'Все заявки')

@section('content')
  @php
    $sortKey = $sort ?? 'id';
    $sortDir = $dir ?? 'desc';
    $sortLink = fn (string $key) => route('admin.applications', array_merge(request()->query(), [
        'sort' => $key,
        'dir' => ($sortKey === $key && $sortDir === 'asc') ? 'desc' : 'asc',
    ]));
  @endphp

  <form method="GET" action="{{ route('admin.applications') }}" class="form-inline mb-3">
    <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
      <option value="">Все статусы</option>
      @foreach ($statuses as $row)
        <option value="{{ $row->getKey() }}" @selected((string) $status === (string) $row->getKey())>{{ $row->title() }}</option>
      @endforeach
    </select>
    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm mr-2" placeholder="ФИО или логин">
    <button class="btn btn-sm btn-primary">Найти</button>
    <a href="{{ route('admin.applications') }}" class="btn btn-sm btn-default ml-2">Сбросить</a>
  </form>

  <div class="card">
    <div class="card-body table-responsive p-0">
      <table class="table table-hover text-nowrap">
        <thead>
          <tr>
            <th><a href="{{ $sortLink('id') }}">№</a></th>
            <th>Пользователь</th>
            <th>{{ config('site.labels.catalog') }}</th>
            <th><a href="{{ $sortLink('date') }}">{{ config('site.labels.date') }}</a></th>
            <th><a href="{{ $sortLink('status') }}">Статус</a></th>
            <th>Действие</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $item)
            @php($next = $item->nextStatus())
            <tr>
              <td>{{ $item->getKey() }}</td>
              <td>{{ $item->user?->name() }} <small class="text-muted">{{ $item->user?->loginName() }}</small></td>
              <td>{{ $item->catalogTitle() }}</td>
              <td>{{ $item->dateValue() }}</td>
              <td>{{ $item->statusTitle() }}</td>
              <td>
                @if ($next)
                  <form method="POST" action="{{ route('admin.status', $item) }}" class="form-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $next->getKey() }}">
                    <button class="btn btn-sm btn-success">→ {{ $next->title() }}</button>
                  </form>
                @else
                  <span class="text-muted">Финальный статус</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted p-4">Заявок пока нет</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $items->links('pagination::bootstrap-4') }}</div>
  </div>
@endsection
