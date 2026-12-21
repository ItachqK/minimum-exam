<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Catalog;
use App\Models\Status;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->applications()
            ->with(['catalog', 'status'])
            ->orderByDesc(config('site.application.key', 'id'))
            ->paginate(10);

        return view('applications.index', compact('items'));
    }

    public function create()
    {
        return view('applications.create', [
            'catalog' => Catalog::orderBy(config('site.catalog.title'))->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'catalog_id' => ['required', 'integer'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'payment' => ['required', 'in:' . implode(',', config('site.payments'))],
        ], ['date.after_or_equal' => 'Дата не может быть в прошлом.']);

        $first = Status::orderBy(config('site.status.key', 'id'))->first();

        $application = new Application();
        $application->{config('site.application.user_fk')} = $request->user()->getKey();
        $application->{config('site.application.catalog_fk')} = $data['catalog_id'];
        $application->{config('site.application.date')} = $data['date'];
        $application->{config('site.application.payment')} = $data['payment'];
        $application->{config('site.application.status_fk')} = $first?->getKey();
        $application->save();

        return redirect()->route('applications.index')->with('success', 'Заявка создана.');
    }
}
