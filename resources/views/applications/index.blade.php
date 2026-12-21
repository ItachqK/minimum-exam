@extends('layouts.app')

@section('title', 'Мои заявки')
@section('heading', 'Мои заявки')

@section('content')
  <div id="cabinetSlider" class="carousel slide cabinet-slider mb-4" data-ride="carousel" data-interval="3000">
    <ol class="carousel-indicators">
      @for ($i = 0; $i < 4; $i++)
        <li data-target="#cabinetSlider" data-slide-to="{{ $i }}" @class(['active' => $i === 0])></li>
      @endfor
    </ol>
    <div class="carousel-inner">
      @for ($i = 1; $i <= 4; $i++)
        <div class="carousel-item @if ($i === 1) active @endif">
          <img src="{{ asset("img/slides/slide-{$i}.png") }}" class="d-block w-100 cabinet-slide" alt="Слайд {{ $i }} из 4">
        </div>
      @endfor
    </div>
    <a class="carousel-control-prev" href="#cabinetSlider" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Назад</span>
    </a>
    <a class="carousel-control-next" href="#cabinetSlider" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Вперёд</span>
    </a>
  </div>

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title">Мои заявки</h3>
      <a href="{{ route('applications.create') }}" class="btn btn-primary btn-sm">Новая заявка</a>
    </div>
    <div class="card-body table-responsive p-0">
      <table class="table table-hover text-nowrap">
        <thead>
          <tr>
            <th>№</th>
            <th>{{ config('site.labels.catalog') }}</th>
            <th>{{ config('site.labels.date') }}</th>
            <th>Оплата</th>
            <th>Статус</th>
            <th>Отзыв</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($items as $item)
            <tr>
              <td>{{ $item->getKey() }}</td>
              <td>{{ $item->catalogTitle() }}</td>
              <td>{{ $item->dateValue() }}</td>
              <td>{{ $item->paymentValue() }}</td>
              <td>{{ $item->statusTitle() }}</td>
              <td>
                @if ($item->canReview())
                  <form method="POST" action="{{ route('applications.review', $item) }}" class="mt-2">
                    @csrf
                    <textarea name="text" rows="2" class="form-control form-control-sm mb-1"
                              placeholder="Ваш отзыв" required></textarea>
                    <button class="btn btn-primary btn-sm">Оставить отзыв</button>
                  </form>
                @elseif ($item->hasReview())
                  <span class="text-muted">Отзыв оставлен</span>
                @else
                  <span class="text-muted">После смены статуса</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted p-4">Записей пока нет</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $items->links('pagination::bootstrap-4') }}</div>
  </div>
@endsection
